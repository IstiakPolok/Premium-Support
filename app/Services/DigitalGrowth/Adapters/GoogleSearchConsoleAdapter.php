<?php

namespace App\Services\DigitalGrowth\Adapters;

use Illuminate\Support\Str;

class GoogleSearchConsoleAdapter extends AbstractReadOnlyDigitalGrowthAdapter
{
    public function import(array $sites = []): array
    {
        if ($notReady = $this->readyForImport()) {
            return $this->unavailableSnapshot('Google Search Console read-only credentials are not fully configured.', ['readiness' => $notReady]);
        }

        $siteUrl = (string) $this->config('site_url', $sites[0] ?? '');
        if ($siteUrl === '') {
            return $this->unavailableSnapshot('No Search Console site URL was configured.');
        }

        $endpoint = rtrim((string) $this->config('base_url', 'https://searchconsole.googleapis.com/webmasters/v3'), '/')
            . '/sites/' . rawurlencode($siteUrl) . '/searchAnalytics/query';

        try {
            $response = $this->request()->post($endpoint, [
                'startDate' => now()->subDays((int) $this->config('lookback_days', 28))->toDateString(),
                'endDate' => now()->subDay()->toDateString(),
                'dimensions' => ['query', 'page'],
                'rowLimit' => (int) $this->config('row_limit', 25),
            ]);
        } catch (\Throwable $exception) {
            return $this->unavailableSnapshot(Str::limit($exception->getMessage(), 300, ''));
        }

        if (!$response->successful()) {
            return $this->unavailableSnapshot('Search Console API returned status ' . $response->status() . '.');
        }

        $rows = collect((array) data_get($response->json(), 'rows', []))
            ->map(fn (array $row): array => [
                'query' => (string) data_get($row, 'keys.0', ''),
                'page' => (string) data_get($row, 'keys.1', ''),
                'clicks' => (int) data_get($row, 'clicks', 0),
                'impressions' => (int) data_get($row, 'impressions', 0),
                'ctr' => (float) data_get($row, 'ctr', 0),
                'position' => (float) data_get($row, 'position', 0),
            ])
            ->values()
            ->all();

        return [
            'source' => $this->key(),
            'label' => $this->label(),
            'status' => 'imported',
            'site_url' => $siteUrl,
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'imported_at' => now()->toIso8601String(),
            'summary' => [
                'rows' => count($rows),
                'clicks' => array_sum(array_column($rows, 'clicks')),
                'impressions' => array_sum(array_column($rows, 'impressions')),
            ],
            'rows' => $rows,
        ];
    }
}
