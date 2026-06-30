<?php

namespace App\Services;

use App\Models\CopyrightMonitorResult;
use App\Support\CopyrightMonitorAlertMailer;
use App\Support\CopyrightPageParser;
use App\Support\CopyrightSimilarityAnalyzer;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CopyrightMonitorService
{
    public function __construct(
        private readonly CopyrightPageParser $parser,
        private readonly CopyrightSimilarityAnalyzer $analyzer,
        private readonly CopyrightAiClassifier $aiClassifier,
    ) {
    }

    public function run(?string $targetUrl = null, ?string $sourceUrl = null): array
    {
        if ($targetUrl) {
            $sourceUrl = $sourceUrl ?: $this->sourceUrls()[0];

            return [
                'mode' => 'manual_target',
                'created' => [$this->compareAndStore($sourceUrl, $targetUrl)],
                'errors' => [],
                'searched_urls' => [$targetUrl],
            ];
        }

        $created = [];
        $errors = [];
        $searchedUrls = [];

        foreach ($this->sourceUrls() as $sourcePageUrl) {
            try {
                $sourceSnapshot = $this->parser->fetch($sourcePageUrl);
                $queries = $this->queriesFromSnapshot($sourceSnapshot);
            } catch (\Throwable $exception) {
                $errors[] = "Source parse failed for {$sourcePageUrl}: {$exception->getMessage()}";
                continue;
            }

            foreach ($queries as $query) {
                foreach ($this->search($query) as $candidateUrl) {
                    if ($this->shouldSkipUrl($candidateUrl)) {
                        continue;
                    }

                    $searchedUrls[] = $candidateUrl;

                    try {
                        $created[] = $this->compareAndStore($sourcePageUrl, $candidateUrl, $sourceSnapshot);
                    } catch (\Throwable $exception) {
                        $errors[] = Str::limit("{$candidateUrl}: {$exception->getMessage()}", 400, '');
                        Log::warning('Copyright monitor comparison failed', [
                            'source_url' => $sourcePageUrl,
                            'target_url' => $candidateUrl,
                            'message' => $exception->getMessage(),
                        ]);
                    }

                    if (count(array_unique($searchedUrls)) >= (int) config('copyright_monitor.max_scan_targets', 12)) {
                        break 3;
                    }
                }
            }
        }

        return [
            'mode' => 'discovery',
            'created' => $created,
            'errors' => $errors,
            'searched_urls' => array_values(array_unique($searchedUrls)),
        ];
    }

    public function compareAndStore(string $sourceUrl, string $targetUrl, ?array $sourceSnapshot = null): CopyrightMonitorResult
    {
        $sourceSnapshot ??= $this->parser->fetch($sourceUrl);
        $targetSnapshot = $this->parser->fetch($targetUrl);
        $comparison = $this->analyzer->compare($sourceSnapshot, $targetSnapshot);
        $aiClassification = $this->aiClassifier->classify($sourceSnapshot, $targetSnapshot, $comparison);
        $final = $this->mergeClassification($comparison, $aiClassification);
        $canonicalTargetUrl = $this->canonicalUrl($targetUrl);
        $canonicalSourceUrl = $this->canonicalUrl($sourceUrl);
        $existing = CopyrightMonitorResult::where('target_url', $canonicalTargetUrl)
            ->where('source_url', $canonicalSourceUrl)
            ->first();
        $nextStatus = $existing && in_array($existing->status, ['reviewed', 'ignored'], true)
            ? $existing->status
            : (in_array($final['risk_level'], ['high_similarity', 'likely_copy'], true) ? 'action_needed' : 'new');

        $result = CopyrightMonitorResult::updateOrCreate(
            [
                'target_url' => $canonicalTargetUrl,
                'source_url' => $canonicalSourceUrl,
            ],
            [
                'similarity_score' => $final['similarity_score'],
                'risk_level' => $final['risk_level'],
                'matched_content' => $final['matched_content'],
                'matched_headings' => $comparison['matched_headings'],
                'matched_layout_notes' => $final['matched_layout_notes'],
                'recommended_action' => $final['recommended_action'],
                'status' => $nextStatus,
                'scan_payload' => [
                    'source_snapshot' => Arr::only($sourceSnapshot, ['title', 'meta_description', 'headings', 'ctas', 'image_alt_text', 'structure']),
                    'target_snapshot' => Arr::only($targetSnapshot, ['title', 'meta_description', 'headings', 'ctas', 'image_alt_text', 'structure']),
                    'rules_based_scores' => $comparison['component_scores'] ?? [],
                    'ai_classification' => $aiClassification,
                    'ai_failure' => $aiClassification ? null : $this->aiClassifier->lastFailure(),
                ],
            ]
        );

        if (!$result->alert_sent_at) {
            CopyrightMonitorAlertMailer::sendHighRiskAlert($result);
        }

        return $result->fresh();
    }

    public function createManualResult(array $data): CopyrightMonitorResult
    {
        $score = max(0, min(100, (int) ($data['similarityScore'] ?? $data['similarity_score'] ?? 0)));
        $riskLevel = (string) ($data['riskLevel'] ?? $data['risk_level'] ?? $this->analyzer->riskLevel($score));

        if (!in_array($riskLevel, CopyrightMonitorResult::RISK_LEVELS, true)) {
            $riskLevel = $this->analyzer->riskLevel($score);
        }

        $result = CopyrightMonitorResult::create([
            'target_url' => $this->canonicalUrl((string) ($data['targetUrl'] ?? $data['target_url'])),
            'source_url' => $this->canonicalUrl((string) ($data['sourceUrl'] ?? $data['source_url'])),
            'similarity_score' => $score,
            'risk_level' => $riskLevel,
            'matched_content' => Arr::wrap($data['matchedContent'] ?? $data['matched_content'] ?? []),
            'matched_headings' => Arr::wrap($data['matchedHeadings'] ?? $data['matched_headings'] ?? []),
            'matched_layout_notes' => (string) ($data['matchedLayoutNotes'] ?? $data['matched_layout_notes'] ?? ''),
            'recommended_action' => (string) ($data['recommendedAction'] ?? $data['recommended_action'] ?? ''),
            'status' => (string) ($data['status'] ?? 'new'),
            'scan_payload' => ['manual_save' => true],
        ]);

        CopyrightMonitorAlertMailer::sendHighRiskAlert($result);

        return $result->fresh();
    }

    private function mergeClassification(array $comparison, ?array $aiClassification): array
    {
        if (!$aiClassification) {
            return [
                'similarity_score' => (int) $comparison['similarity_score'],
                'risk_level' => $comparison['risk_level'],
                'matched_content' => $comparison['matched_content'],
                'matched_layout_notes' => $comparison['matched_layout_notes'],
                'recommended_action' => $comparison['recommended_action'],
            ];
        }

        $score = max((int) $comparison['similarity_score'], (int) $aiClassification['similarity_score']);
        $riskLevel = $score >= 75 && in_array($aiClassification['similarity_level'], ['safe', 'low_similarity', 'medium_similarity'], true)
            ? $comparison['risk_level']
            : $aiClassification['similarity_level'];

        return [
            'similarity_score' => $score,
            'risk_level' => $riskLevel,
            'matched_content' => array_values(array_filter(array_merge(
                (array) $comparison['matched_content'],
                (array) $aiClassification['matched_content']
            ))),
            'matched_layout_notes' => trim(($aiClassification['matched_layout_notes'] ?: $comparison['matched_layout_notes']) . "\n" . ($aiClassification['risk_reason'] ?? '')),
            'recommended_action' => $aiClassification['recommended_action'] ?: $comparison['recommended_action'],
        ];
    }

    private function sourceUrls(): array
    {
        $bases = collect(config('copyright_monitor.source_urls', []))
            ->push(config('copyright_monitor.source_url'))
            ->map(fn ($url) => rtrim((string) $url, '/'))
            ->filter()
            ->unique()
            ->values();

        return $bases
            ->flatMap(function ($base) {
                return collect(config('copyright_monitor.source_paths', ['/']))
                    ->map(fn ($path) => $base . '/' . ltrim((string) $path, '/'))
                    ->map(fn ($url) => rtrim($url, '/') ?: $base);
            })
            ->unique()
            ->values()
            ->all();
    }

    private function queriesFromSnapshot(array $snapshot): array
    {
        $phrases = collect(array_merge(
            Arr::wrap($snapshot['headings'] ?? []),
            Arr::wrap($snapshot['paragraphs'] ?? []),
            Arr::wrap($snapshot['ctas'] ?? [])
        ))
            ->map(fn ($text) => trim((string) $text))
            ->filter(fn ($text) => Str::length($text) >= 35 && Str::length($text) <= 130)
            ->reject(fn ($text) => Str::contains(Str::lower($text), ['premium support facility management', 'psfm']))
            ->take(5)
            ->map(fn ($text) => '"' . $text . '"')
            ->values();

        if ($phrases->isEmpty()) {
            $phrases->push('"' . Str::limit((string) ($snapshot['title'] ?? 'facility management Saudi Arabia'), 110, '') . '"');
        }

        return $phrases->all();
    }

    private function search(string $query): array
    {
        $provider = Str::lower((string) config('copyright_monitor.search_provider', 'disabled'));
        $apiKey = $this->searchApiKey($provider);

        if ($provider === 'disabled' || $apiKey === '') {
            return [];
        }

        try {
            $results = match ($provider) {
                'serpapi' => $this->searchSerpApi($query, $apiKey),
                'bing' => $this->searchBing($query, $apiKey),
                'google' => $this->searchGoogleCustomSearch($query, $apiKey),
                default => [],
            };
        } catch (\Throwable $exception) {
            Log::warning('Copyright monitor search failed', [
                'provider' => $provider,
                'query' => $query,
                'message' => $exception->getMessage(),
            ]);

            return [];
        }

        return collect($results)
            ->map(fn ($url) => $this->canonicalUrl((string) $url))
            ->filter()
            ->unique()
            ->take((int) config('copyright_monitor.max_results_per_query', 5))
            ->values()
            ->all();
    }

    private function searchSerpApi(string $query, string $apiKey): array
    {
        $json = Http::timeout((int) config('copyright_monitor.request_timeout', 12))
            ->get('https://serpapi.com/search.json', [
                'engine' => 'google',
                'q' => $query,
                'api_key' => $apiKey,
                'num' => config('copyright_monitor.max_results_per_query', 5),
            ])
            ->json();

        return collect($json['organic_results'] ?? [])->pluck('link')->filter()->all();
    }

    private function searchBing(string $query, string $apiKey): array
    {
        $json = Http::withHeaders(['Ocp-Apim-Subscription-Key' => $apiKey])
            ->timeout((int) config('copyright_monitor.request_timeout', 12))
            ->get('https://api.bing.microsoft.com/v7.0/search', ['q' => $query, 'count' => config('copyright_monitor.max_results_per_query', 5)])
            ->json();

        return collect(data_get($json, 'webPages.value', []))->pluck('url')->filter()->all();
    }

    private function searchGoogleCustomSearch(string $query, string $apiKey): array
    {
        $cx = (string) config('copyright_monitor.google_cse_id');

        if ($cx === '') {
            return [];
        }

        $json = Http::timeout((int) config('copyright_monitor.request_timeout', 12))
            ->get('https://www.googleapis.com/customsearch/v1', [
                'key' => $apiKey,
                'cx' => $cx,
                'q' => $query,
                'num' => min(10, (int) config('copyright_monitor.max_results_per_query', 5)),
            ])
            ->json();

        return collect($json['items'] ?? [])->pluck('link')->filter()->all();
    }

    private function shouldSkipUrl(string $url): bool
    {
        $targetHost = parse_url($url, PHP_URL_HOST);

        if (!$targetHost) {
            return true;
        }

        $targetHost = Str::lower($targetHost);

        return $this->sourceHosts()
            ->contains(fn ($sourceHost) => $targetHost === $sourceHost || Str::endsWith($targetHost, '.' . $sourceHost));
    }

    private function searchApiKey(string $provider): string
    {
        return (string) (config("copyright_monitor.search_keys.{$provider}") ?: config('copyright_monitor.search_api_key'));
    }

    private function sourceHosts()
    {
        return collect(config('copyright_monitor.source_urls', []))
            ->push(config('copyright_monitor.source_url'))
            ->map(fn ($url) => Str::lower((string) parse_url((string) $url, PHP_URL_HOST)))
            ->filter()
            ->unique()
            ->values();
    }

    private function canonicalUrl(string $url): string
    {
        $url = trim($url);

        if ($url === '') {
            return '';
        }

        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        return rtrim($url, '/');
    }
}
