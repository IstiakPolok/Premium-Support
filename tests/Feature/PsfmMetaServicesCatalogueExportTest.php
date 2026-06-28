<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PsfmMetaServicesCatalogueExportTest extends TestCase
{
    public function test_meta_services_export_preserves_feed_urls_and_filters_to_approved_services(): void
    {
        $directory = storage_path('framework/testing/meta-services-export-' . uniqid());
        File::ensureDirectoryExists($directory);

        $source = $directory . DIRECTORY_SEPARATOR . 'feed.csv';
        $approval = $directory . DIRECTORY_SEPARATOR . 'approval.csv';
        $output = $directory . DIRECTORY_SEPARATOR . 'export.csv';
        $manifest = $directory . DIRECTORY_SEPARATOR . 'manifest.json';

        $this->writeCsv($source, [
            ['id', 'title', 'description', 'availability', 'condition', 'price', 'link', 'image_link', 'brand', 'custom_label_0'],
            ['psfm-approved-service', 'Approved Service', 'Commercial support for Saudi clients.', 'in stock', 'new', '1.00 SAR', 'https://www.premium-sa.com/service', 'https://www.premium-sa.com/media/team/default.jpg', 'Premium Support Facility Management Ltd.', 'Old label'],
            ['psfm-draft-service', 'Draft Service', 'Draft support.', 'in stock', 'new', '1.00 SAR', 'https://www.premium-sa.com/service', 'https://www.premium-sa.com/media/team/default.jpg', 'Premium Support Facility Management Ltd.', 'Old label'],
        ]);

        $this->writeCsv($approval, [
            ['service_name', 'description', 'website_link', 'brand', 'condition', 'availability', 'status', 'content_id', 'pricing_note'],
            ['Approved Service', 'Approved service copy.', 'https://www.premium-sa.com/services', 'Premium Support Facility Management Ltd.', 'new', 'in stock', 'active', 'psfm-approved-service', 'Quotation-based service; no fixed public price.'],
            ['Draft Service', 'Draft service copy.', 'https://www.premium-sa.com/services', 'Premium Support Facility Management Ltd.', 'new', 'in stock', 'draft', 'psfm-draft-service', 'Quotation-based service; no fixed public price.'],
        ]);

        $this->artisan('psfm:meta-services-export', [
            '--source' => $source,
            '--approval-source' => $approval,
            '--output' => $output,
            '--manifest' => $manifest,
        ])->assertExitCode(0);

        $rows = array_map('str_getcsv', file($output));

        $this->assertCount(2, $rows);
        $this->assertSame('psfm-approved-service', $rows[1][0]);
        $this->assertSame('https://www.premium-sa.com/service', $rows[1][6]);
        $this->assertStringContainsString('Quotation enquiry only', $rows[1][2]);
        $this->assertSame('Quotation-based PSFM service; final price confirmed after scope review.', $rows[1][9]);
        $this->assertFileExists($manifest);
    }

    /**
     * @param array<int,array<int,string>> $rows
     */
    private function writeCsv(string $path, array $rows): void
    {
        $handle = fopen($path, 'wb');
        $this->assertIsResource($handle);

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        fclose($handle);
    }
}
