<?php

namespace Tests\Unit;

use App\Support\IntegrationReadiness;
use Tests\TestCase;

class IntegrationReadinessTest extends TestCase
{
    public function test_it_reports_missing_partial_and_configured_tools_without_exposing_secret_values(): void
    {
        config([
            'psfm_integrations.tools' => [
                'configured_tool' => [
                    'label' => 'Configured Tool',
                    'required_env' => ['CONFIGURED_SECRET'],
                    'required_values' => ['CONFIGURED_SECRET' => 'secret-value'],
                ],
                'missing_tool' => [
                    'label' => 'Missing Tool',
                    'required_env' => ['MISSING_SECRET'],
                    'required_values' => ['MISSING_SECRET' => null],
                ],
                'partial_tool' => [
                    'label' => 'Partial Tool',
                    'required_env' => ['PARTIAL_ONE', 'PARTIAL_TWO'],
                    'required_values' => ['PARTIAL_ONE' => 'present', 'PARTIAL_TWO' => null],
                ],
                'review_only_tool' => [
                    'label' => 'Review Only Tool',
                    'required_env' => [],
                    'required_values' => [],
                ],
            ],
        ]);

        $items = app(IntegrationReadiness::class)->all();

        $this->assertSame('configured', $items[0]['status']);
        $this->assertSame('missing', $items[1]['status']);
        $this->assertSame('Planning only', $items[1]['status_label']);
        $this->assertSame('error', $items[2]['status']);
        $this->assertSame('Setup review', $items[2]['status_label']);
        $this->assertSame(['PARTIAL_TWO'], $items[2]['missing_env']);
        $this->assertSame('configured', $items[3]['status']);
        $this->assertSame('Review ready', $items[3]['status_label']);
        $this->assertStringNotContainsString('Missing', implode(' ', array_column($items, 'status_label')));
        $this->assertStringNotContainsString('secret-value', json_encode($items, JSON_UNESCAPED_SLASHES));
    }
}
