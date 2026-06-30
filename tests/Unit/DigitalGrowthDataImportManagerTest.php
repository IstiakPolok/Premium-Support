<?php

namespace Tests\Unit;

use App\Services\DigitalGrowth\DigitalGrowthDataImportManager;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DigitalGrowthDataImportManagerTest extends TestCase
{
    public function test_sources_report_read_only_readiness_without_live_imports(): void
    {
        config([
            'psfm_ai.data_imports.live_import_enabled' => false,
            'psfm_ai.data_imports.sources.gsc.enabled' => true,
            'psfm_ai.data_imports.sources.gsc.required_env' => ['PSFM_GSC_READONLY_ACCESS_TOKEN', 'PSFM_GSC_SITE_URL'],
            'psfm_ai.data_imports.sources.gsc.required_values' => [
                'PSFM_GSC_READONLY_ACCESS_TOKEN' => null,
                'PSFM_GSC_SITE_URL' => 'https://www.premium-sa.com/',
            ],
        ]);

        $manager = app(DigitalGrowthDataImportManager::class);
        $snapshots = $manager->importSnapshots(['https://www.premium-sa.com']);
        $gsc = collect($manager->readiness())->firstWhere('key', 'gsc');

        $this->assertFalse($snapshots['enabled']);
        $this->assertTrue($snapshots['read_only']);
        $this->assertSame([], $snapshots['snapshots']);
        $this->assertSame('partial', $gsc['status']);
        $this->assertSame(['PSFM_GSC_READONLY_ACCESS_TOKEN'], $gsc['missing_env']);
        $this->assertStringContainsString('Read-only', $gsc['write_policy']);
        $this->assertStringContainsString('approval', $gsc['write_policy']);
    }

    public function test_pagespeed_adapter_imports_only_read_only_snapshot_when_enabled(): void
    {
        Http::fake([
            'www.googleapis.com/pagespeedonline/*' => Http::response([
                'lighthouseResult' => [
                    'categories' => [
                        'performance' => ['score' => 0.82],
                        'seo' => ['score' => 0.91],
                        'accessibility' => ['score' => 0.77],
                        'best-practices' => ['score' => 0.88],
                    ],
                ],
            ]),
        ]);

        config([
            'psfm_ai.data_imports.live_import_enabled' => true,
            'psfm_ai.data_imports.sources.pagespeed.enabled' => true,
            'psfm_ai.data_imports.sources.pagespeed.required_env' => [],
            'psfm_ai.data_imports.sources.pagespeed.required_values' => [],
            'psfm_ai.data_imports.sources.pagespeed.endpoint' => 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed',
            'psfm_ai.data_imports.sources.pagespeed.strategy' => 'mobile',
            'psfm_ai.data_imports.sources.pagespeed.site_limit' => 1,
        ]);

        $snapshot = app(DigitalGrowthDataImportManager::class)
            ->importSnapshots(['https://www.premium-sa.com']);

        $pageSpeed = $snapshot['snapshots']['pagespeed'];

        $this->assertTrue($snapshot['enabled']);
        $this->assertTrue($pageSpeed['read_only']);
        $this->assertSame('imported', $pageSpeed['status']);
        $this->assertSame(82, $pageSpeed['rows'][0]['performance']);
        $this->assertSame(91, $pageSpeed['rows'][0]['seo']);
        $this->assertStringContainsString('approval', $pageSpeed['write_policy']);
    }
}
