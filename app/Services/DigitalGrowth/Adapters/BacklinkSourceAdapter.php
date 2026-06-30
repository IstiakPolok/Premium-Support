<?php

namespace App\Services\DigitalGrowth\Adapters;

use Illuminate\Support\Str;

class BacklinkSourceAdapter extends AbstractReadOnlyDigitalGrowthAdapter
{
    public function import(array $sites = []): array
    {
        if ($notReady = $this->readyForImport()) {
            return $this->unavailableSnapshot('Backlink source credentials are not fully configured.', ['readiness' => $notReady]);
        }

        $target = (string) $this->config('target', $sites[0] ?? '');
        if ($target === '') {
            return $this->unavailableSnapshot('No backlink target domain was configured.');
        }

        try {
            $response = $this->request()->get((string) $this->config('endpoint'), [
                (string) $this->config('target_param', 'target') => $target,
                'limit' => (int) $this->config('row_limit', 25),
            ]);
        } catch (\Throwable $exception) {
            return $this->unavailableSnapshot(Str::limit($exception->getMessage(), 300, ''));
        }

        if (!$response->successful()) {
            return $this->unavailableSnapshot('Backlink provider returned status ' . $response->status() . '.');
        }

        $rows = $this->rowsFromPayload($response->json());

        return [
            'source' => $this->key(),
            'label' => $this->label(),
            'status' => 'imported',
            'provider' => (string) $this->config('provider', 'custom'),
            'target' => $target,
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
            ->take((int) $this->config('row_limit', 25))
            ->map(fn (array $row): array => [
                'source_url' => (string) data_get($row, 'source_url', data_get($row, 'url', '')),
                'target_url' => (string) data_get($row, 'target_url', ''),
                'anchor' => (string) data_get($row, 'anchor', ''),
                'authority' => data_get($row, 'authority', data_get($row, 'domain_rating')),
                'first_seen' => data_get($row, 'first_seen'),
            ])
            ->values()
            ->all();
    }
}
