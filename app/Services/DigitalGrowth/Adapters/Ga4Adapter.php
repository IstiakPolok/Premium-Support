<?php

namespace App\Services\DigitalGrowth\Adapters;

use Illuminate\Support\Str;

class Ga4Adapter extends AbstractReadOnlyDigitalGrowthAdapter
{
    public function import(array $sites = []): array
    {
        if ($notReady = $this->readyForImport()) {
            return $this->unavailableSnapshot('GA4 read-only credentials are not fully configured.', ['readiness' => $notReady]);
        }

        $propertyId = (string) $this->config('property_id', '');
        $endpoint = rtrim((string) $this->config('base_url', 'https://analyticsdata.googleapis.com/v1beta'), '/')
            . '/properties/' . $propertyId . ':runReport';

        try {
            $response = $this->request()->post($endpoint, [
                'dateRanges' => [[
                    'startDate' => now()->subDays((int) $this->config('lookback_days', 28))->toDateString(),
                    'endDate' => 'yesterday',
                ]],
                'dimensions' => [
                    ['name' => 'pagePath'],
                    ['name' => 'sessionDefaultChannelGroup'],
                ],
                'metrics' => [
                    ['name' => 'activeUsers'],
                    ['name' => 'sessions'],
                    ['name' => 'conversions'],
                    ['name' => 'eventCount'],
                ],
                'limit' => (string) $this->config('row_limit', 25),
            ]);
        } catch (\Throwable $exception) {
            return $this->unavailableSnapshot(Str::limit($exception->getMessage(), 300, ''));
        }

        if (!$response->successful()) {
            return $this->unavailableSnapshot('GA4 Data API returned status ' . $response->status() . '.');
        }

        $rows = collect((array) data_get($response->json(), 'rows', []))
            ->map(fn (array $row): array => [
                'page_path' => (string) data_get($row, 'dimensionValues.0.value', ''),
                'channel_group' => (string) data_get($row, 'dimensionValues.1.value', ''),
                'active_users' => (int) data_get($row, 'metricValues.0.value', 0),
                'sessions' => (int) data_get($row, 'metricValues.1.value', 0),
                'conversions' => (float) data_get($row, 'metricValues.2.value', 0),
                'event_count' => (int) data_get($row, 'metricValues.3.value', 0),
            ])
            ->values()
            ->all();

        return [
            'source' => $this->key(),
            'label' => $this->label(),
            'status' => 'imported',
            'property_id' => $propertyId,
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'imported_at' => now()->toIso8601String(),
            'summary' => [
                'rows' => count($rows),
                'sessions' => array_sum(array_column($rows, 'sessions')),
                'conversions' => array_sum(array_column($rows, 'conversions')),
            ],
            'rows' => $rows,
        ];
    }
}
