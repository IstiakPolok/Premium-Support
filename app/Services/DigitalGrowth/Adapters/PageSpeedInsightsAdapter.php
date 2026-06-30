<?php

namespace App\Services\DigitalGrowth\Adapters;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class PageSpeedInsightsAdapter extends AbstractReadOnlyDigitalGrowthAdapter
{
    public function import(array $sites = []): array
    {
        if ($notReady = $this->readyForImport()) {
            return $this->unavailableSnapshot('PageSpeed Insights source is not enabled.', ['readiness' => $notReady]);
        }

        $sites = array_slice(array_values(array_filter($sites)), 0, (int) $this->config('site_limit', 3));
        if ($sites === []) {
            return $this->unavailableSnapshot('No site URLs were provided for PageSpeed import.');
        }

        $rows = [];
        foreach ($sites as $site) {
            $query = [
                'url' => $site,
                'strategy' => (string) $this->config('strategy', 'mobile'),
                'category' => ['performance', 'seo', 'accessibility', 'best-practices'],
            ];

            if (filled($this->config('api_key'))) {
                $query['key'] = (string) $this->config('api_key');
            }

            try {
                $response = $this->request()->get((string) $this->config('endpoint', 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed'), $query);
            } catch (\Throwable $exception) {
                $rows[] = ['url' => $site, 'status' => 'error', 'message' => Str::limit($exception->getMessage(), 220, '')];
                continue;
            }

            if (!$response->successful()) {
                $rows[] = ['url' => $site, 'status' => 'error', 'message' => 'PageSpeed returned status ' . $response->status() . '.'];
                continue;
            }

            $json = $response->json();
            $categories = (array) data_get($json, 'lighthouseResult.categories', []);
            $rows[] = [
                'url' => $site,
                'status' => 'imported',
                'strategy' => (string) $this->config('strategy', 'mobile'),
                'performance' => $this->score(Arr::get($categories, 'performance.score')),
                'seo' => $this->score(Arr::get($categories, 'seo.score')),
                'accessibility' => $this->score(Arr::get($categories, 'accessibility.score')),
                'best_practices' => $this->score(Arr::get($categories, 'best-practices.score')),
            ];
        }

        return [
            'source' => $this->key(),
            'label' => $this->label(),
            'status' => 'imported',
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'imported_at' => now()->toIso8601String(),
            'summary' => [
                'rows' => count($rows),
                'successful_rows' => count(array_filter($rows, fn (array $row): bool => ($row['status'] ?? null) === 'imported')),
            ],
            'rows' => $rows,
        ];
    }

    private function score(mixed $value): ?int
    {
        return is_numeric($value) ? (int) round(((float) $value) * 100) : null;
    }
}
