<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class CopyrightAiClassifier
{
    public function __construct(private readonly OpenAiResponsesClient $openAi)
    {
    }

    public function classify(array $sourceSnapshot, array $targetSnapshot, array $comparison): ?array
    {
        if (blank(config('psfm_ai.api_key'))) {
            return null;
        }

        $schema = [
            'type' => 'object',
            'additionalProperties' => false,
            'properties' => [
                'website_url' => ['type' => 'string'],
                'similarity_level' => [
                    'type' => 'string',
                    'enum' => ['safe', 'low_similarity', 'medium_similarity', 'high_similarity', 'likely_copy'],
                ],
                'similarity_score' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 100],
                'matched_content' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
                'matched_layout_notes' => ['type' => 'string'],
                'risk_reason' => ['type' => 'string'],
                'recommended_action' => ['type' => 'string'],
            ],
            'required' => [
                'website_url',
                'similarity_level',
                'similarity_score',
                'matched_content',
                'matched_layout_notes',
                'risk_reason',
                'recommended_action',
            ],
        ];

        $sourceBrief = $this->brief($sourceSnapshot);
        $targetBrief = $this->brief($targetSnapshot);

        $payload = $this->openAi->create([
            'model' => config('psfm_ai.models.copyright', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'You classify website similarity for PSFM. Return JSON only. Do not make formal claims. Use "potentially copied" or "similar"; avoid accusatory or definitive violation language.',
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'instruction' => 'Compare the source website page against the suspicious target page. Consider text, headings, CTAs, service descriptions, layout flow, and PSFM-specific wording. Return JSON only.',
                        'source_page' => $sourceBrief,
                        'target_page' => $targetBrief,
                        'rules_based_comparison' => $comparison,
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
            ],
            'text' => $this->openAi->jsonSchemaTextFormat('psfm_copyright_similarity_classification', $schema),
            'max_output_tokens' => 700,
        ], (string) config('psfm_ai.reasoning_effort', 'low'), [
            'workflow' => 'copyright_similarity_classification',
            'timeout' => config('psfm_ai.structured.timeout', config('psfm_ai.timeout', 12)),
            'prompt_cache_key' => 'psfm-copyright-classifier-v1',
        ]);

        $structured = is_array($payload) ? $this->openAi->structuredOutput($payload) : null;

        if (!is_array($structured)) {
            return null;
        }

        return [
            'website_url' => (string) ($structured['website_url'] ?? $targetSnapshot['url'] ?? ''),
            'similarity_level' => $this->riskLevel((string) ($structured['similarity_level'] ?? $comparison['risk_level'])),
            'similarity_score' => max(0, min(100, (int) ($structured['similarity_score'] ?? $comparison['similarity_score']))),
            'matched_content' => array_values(array_filter(Arr::wrap($structured['matched_content'] ?? []), 'is_string')),
            'matched_layout_notes' => Str::limit((string) ($structured['matched_layout_notes'] ?? ''), 2000, ''),
            'risk_reason' => Str::limit((string) ($structured['risk_reason'] ?? ''), 1000, ''),
            'recommended_action' => Str::limit((string) ($structured['recommended_action'] ?? ''), 1200, ''),
        ];
    }

    public function lastFailure(): ?array
    {
        return $this->openAi->lastFailure();
    }

    private function brief(array $snapshot): array
    {
        return [
            'url' => $snapshot['url'] ?? '',
            'title' => $snapshot['title'] ?? '',
            'meta_description' => $snapshot['meta_description'] ?? '',
            'headings' => array_slice((array) ($snapshot['headings'] ?? []), 0, 12),
            'paragraphs' => array_slice((array) ($snapshot['paragraphs'] ?? []), 0, 18),
            'ctas' => array_slice((array) ($snapshot['ctas'] ?? []), 0, 12),
            'image_alt_text' => array_slice((array) ($snapshot['image_alt_text'] ?? []), 0, 12),
            'structure' => array_slice((array) ($snapshot['structure'] ?? []), 0, 80),
        ];
    }

    private function riskLevel(string $riskLevel): string
    {
        return in_array($riskLevel, \App\Models\CopyrightMonitorResult::RISK_LEVELS, true) ? $riskLevel : 'safe';
    }
}
