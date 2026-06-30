<?php

namespace App\Services\DigitalGrowth;

use App\Services\DigitalGrowth\Adapters\BacklinkSourceAdapter;
use App\Services\DigitalGrowth\Adapters\DigitalGrowthDataAdapter;
use App\Services\DigitalGrowth\Adapters\Ga4Adapter;
use App\Services\DigitalGrowth\Adapters\GoogleSearchConsoleAdapter;
use App\Services\DigitalGrowth\Adapters\KeywordSourceAdapter;
use App\Services\DigitalGrowth\Adapters\PageSpeedInsightsAdapter;

class DigitalGrowthDataImportManager
{
    /** @return array<string, DigitalGrowthDataAdapter> */
    public function adapters(): array
    {
        return [
            'gsc' => new GoogleSearchConsoleAdapter('gsc'),
            'ga4' => new Ga4Adapter('ga4'),
            'pagespeed' => new PageSpeedInsightsAdapter('pagespeed'),
            'backlink' => new BacklinkSourceAdapter('backlink'),
            'keyword' => new KeywordSourceAdapter('keyword'),
        ];
    }

    public function readiness(): array
    {
        return collect($this->adapters())
            ->map(fn (DigitalGrowthDataAdapter $adapter): array => $adapter->readiness())
            ->values()
            ->all();
    }

    public function readinessSnapshot(): array
    {
        return [
            'enabled' => (bool) config('psfm_ai.data_imports.live_import_enabled', false),
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'message' => 'Dashboard readiness only. Live provider pulls run only from the explicit read-only audit workflow.',
            'sources' => $this->readiness(),
            'snapshots' => [],
        ];
    }

    public function importSnapshots(array $sites = []): array
    {
        if (!config('psfm_ai.data_imports.live_import_enabled', false)) {
            return [
                'enabled' => false,
                'read_only' => true,
                'write_policy' => $this->writePolicy(),
                'message' => 'Live data imports are disabled. Configure sources and enable PSFM_DIGITAL_GROWTH_IMPORT_LIVE for read-only pulls.',
                'sources' => $this->readiness(),
                'snapshots' => [],
            ];
        }

        return [
            'enabled' => true,
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'sources' => $this->readiness(),
            'snapshots' => collect($this->adapters())
                ->mapWithKeys(fn (DigitalGrowthDataAdapter $adapter, string $key): array => [$key => $adapter->import($sites)])
                ->all(),
        ];
    }

    private function writePolicy(): string
    {
        return 'Read-only import only. Any write, sync, publish, outreach, CMS, SEO, CRM, or external account action requires separate approval.';
    }
}
