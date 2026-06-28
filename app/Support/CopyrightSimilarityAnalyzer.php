<?php

namespace App\Support;

use Illuminate\Support\Str;

class CopyrightSimilarityAnalyzer
{
    public function compare(array $source, array $target): array
    {
        $sourceText = $this->normalize((string) ($source['content_text'] ?? ''));
        $targetText = $this->normalize((string) ($target['content_text'] ?? ''));

        $textScore = $this->tokenSimilarity($sourceText, $targetText);
        $headingScore = $this->listSimilarity($source['headings'] ?? [], $target['headings'] ?? []);
        $ctaScore = $this->listSimilarity($source['ctas'] ?? [], $target['ctas'] ?? []);
        $layoutScore = $this->sequenceSimilarity($source['structure'] ?? [], $target['structure'] ?? []);
        $score = (int) round(($textScore * 0.45) + ($headingScore * 0.25) + ($ctaScore * 0.15) + ($layoutScore * 0.15));

        $matchedContent = $this->matchedPhrases(
            array_merge((array) ($source['paragraphs'] ?? []), (array) ($source['ctas'] ?? [])),
            array_merge((array) ($target['paragraphs'] ?? []), (array) ($target['ctas'] ?? []))
        );
        $matchedHeadings = $this->matchedPhrases((array) ($source['headings'] ?? []), (array) ($target['headings'] ?? []), 70);

        if ($matchedContent !== []) {
            $score = max($score, min(100, 70 + (count($matchedContent) * 4)));
        }

        return [
            'similarity_score' => min(100, $score),
            'risk_level' => $this->riskLevel($score),
            'matched_content' => array_slice($matchedContent, 0, 12),
            'matched_headings' => array_slice($matchedHeadings, 0, 12),
            'matched_layout_notes' => $this->layoutNotes($layoutScore, $source, $target),
            'recommended_action' => $this->recommendedAction($score),
            'component_scores' => [
                'text' => $textScore,
                'headings' => $headingScore,
                'ctas' => $ctaScore,
                'layout' => $layoutScore,
            ],
        ];
    }

    public function riskLevel(int $score): string
    {
        return match (true) {
            $score >= 90 => 'likely_copy',
            $score >= 75 => 'high_similarity',
            $score >= 55 => 'medium_similarity',
            $score >= 30 => 'low_similarity',
            default => 'safe',
        };
    }

    private function tokenSimilarity(string $source, string $target): int
    {
        $sourceTokens = $this->tokens($source);
        $targetTokens = $this->tokens($target);

        if ($sourceTokens === [] || $targetTokens === []) {
            return 0;
        }

        $intersection = count(array_intersect($sourceTokens, $targetTokens));
        $union = count(array_unique(array_merge($sourceTokens, $targetTokens)));

        return $union > 0 ? (int) round(($intersection / $union) * 100) : 0;
    }

    private function listSimilarity(array $sourceItems, array $targetItems): int
    {
        $source = $this->normalize(implode(' ', $sourceItems));
        $target = $this->normalize(implode(' ', $targetItems));

        return $this->tokenSimilarity($source, $target);
    }

    private function sequenceSimilarity(array $source, array $target): int
    {
        $source = implode(' ', array_slice($source, 0, 120));
        $target = implode(' ', array_slice($target, 0, 120));

        if ($source === '' || $target === '') {
            return 0;
        }

        similar_text($source, $target, $percent);

        return (int) round($percent);
    }

    private function matchedPhrases(array $sourceItems, array $targetItems, int $minimumLength = 90): array
    {
        $matches = [];

        foreach ($sourceItems as $sourceText) {
            $sourceText = trim((string) $sourceText);

            if (Str::length($sourceText) < 20) {
                continue;
            }

            foreach ($targetItems as $targetText) {
                $targetText = trim((string) $targetText);

                if (Str::length($targetText) < 20) {
                    continue;
                }

                $sourceNorm = $this->normalize($sourceText);
                $targetNorm = $this->normalize($targetText);
                similar_text($sourceNorm, $targetNorm, $percent);

                if ($percent >= $minimumLength || Str::contains($targetNorm, $sourceNorm) || Str::contains($sourceNorm, $targetNorm)) {
                    $matches[] = [
                        'source' => Str::limit($sourceText, 260, ''),
                        'target' => Str::limit($targetText, 260, ''),
                        'match_percent' => (int) round($percent),
                    ];
                    break;
                }
            }
        }

        return array_values($matches);
    }

    private function layoutNotes(int $layoutScore, array $source, array $target): string
    {
        $sourceFlow = implode(' > ', array_slice((array) ($source['structure'] ?? []), 0, 18));
        $targetFlow = implode(' > ', array_slice((array) ($target['structure'] ?? []), 0, 18));

        return "Layout flow similarity: {$layoutScore}%. Source flow: {$sourceFlow}. Target flow: {$targetFlow}.";
    }

    private function recommendedAction(int $score): string
    {
        return match (true) {
            $score >= 90 => 'Potentially copied page. Review evidence, capture screenshots, and prepare a professional takedown or clarification request after management review.',
            $score >= 75 => 'High similarity detected. Review matched wording and layout before deciding whether to contact the website owner or hosting provider.',
            $score >= 55 => 'Medium similarity detected. Keep under observation and manually review whether the content is generic industry wording or PSFM-specific copy.',
            $score >= 30 => 'Low similarity. No immediate action required unless repeated across several pages.',
            default => 'Safe. No action required.',
        };
    }

    private function tokens(string $text): array
    {
        $words = preg_split('/[^a-z0-9]+/i', $this->normalize($text)) ?: [];
        $stopWords = ['the', 'and', 'for', 'with', 'from', 'that', 'this', 'your', 'our', 'are', 'you', 'in', 'on', 'to', 'of', 'a', 'an'];

        return collect($words)
            ->filter(fn ($word) => strlen($word) >= 3 && !in_array($word, $stopWords, true))
            ->unique()
            ->values()
            ->all();
    }

    private function normalize(string $text): string
    {
        $text = Str::lower(strip_tags($text));
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }
}
