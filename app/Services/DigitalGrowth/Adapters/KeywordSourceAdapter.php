<?php

namespace App\Services\DigitalGrowth\Adapters;

use Illuminate\Support\Str;

class KeywordSourceAdapter extends AbstractReadOnlyDigitalGrowthAdapter
{
    public function import(array $sites = []): array
    {
        if ($notReady = $this->readyForImport()) {
            return $this->unavailableSnapshot('Keyword source credentials are not fully configured.', ['readiness' => $notReady]);
        }

        $seedKeywords = array_values(array_filter((array) $this->config('seed_keywords', [])));

        try {
            $response = $this->request()->get((string) $this->config('endpoint'), [
                (string) $this->config('keywords_param', 'keywords') => implode(',', $seedKeywords),
                'country' => (string) $this->config('country', 'SA'),
                'limit' => (int) $this->config('row_limit', 50),
            ]);
        } catch (\Throwable $exception) {
            return $this->unavailableSnapshot(Str::limit($exception->getMessage(), 300, ''));
        }

        if (!$response->successful()) {
            return $this->unavailableSnapshot('Keyword provider returned status ' . $response->status() . '.');
        }

        $rows = $this->rowsFromPayload($response->json());

        return [
            'source' => $this->key(),
            'label' => $this->label(),
            'status' => 'imported',
            'provider' => (string) $this->config('provider', 'custom'),
            'country' => (string) $this->config('country', 'SA'),
            'seed_keywords' => $seedKeywords,
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'imported_at' => now()->toIso8601String(),
            'summary' => ['rows' => count($rows)],
            'rows' => $rows,
        ];
    }

    private function rowsFromPayload(mixed $payload): array
    {
        $rows = data_get($payload, (string) $this->config('rows_path', 'rows'), $payload);

        return collect(is_array($rows) ? $rows : [])
            ->take((int) $this->config('row_limit', 50))
            ->map(fn (array $row): array => [
                'keyword' => (string) data_get($row, 'keyword', data_get($row, 'query', '')),
                'volume' => data_get($row, 'volume', data_get($row, 'search_volume')),
                'difficulty' => data_get($row, 'difficulty', data_get($row, 'keyword_difficulty')),
                'intent' => data_get($row, 'intent'),
                'cpc' => data_get($row, 'cpc'),
            ])
            ->values()
            ->all();
    }
}
