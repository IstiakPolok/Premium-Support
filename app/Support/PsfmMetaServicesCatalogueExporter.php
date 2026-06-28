<?php

namespace App\Support;

use InvalidArgumentException;
use RuntimeException;

class PsfmMetaServicesCatalogueExporter
{
    public const DEFAULT_FEED_SOURCE = 'docs/meta-psfm-services-catalogue-feed-ready-2026-06-21.csv';

    public const DEFAULT_APPROVAL_SOURCE = 'docs/meta-psfm-services-catalogue-draft-2026-06-21.csv';

    public const DEFAULT_OUTPUT = 'storage/app/meta/psfm-services-catalogue-feed.csv';

    public const DEFAULT_MANIFEST = 'storage/app/meta/psfm-services-catalogue-feed.manifest.json';

    private const META_COLUMNS = [
        'id',
        'title',
        'description',
        'availability',
        'condition',
        'price',
        'link',
        'image_link',
        'brand',
        'custom_label_0',
    ];

    private const QUOTATION_NOTE = 'Quotation enquiry only; final scope, availability, schedule, and pricing are confirmed after PSFM review.';

    private const CUSTOM_LABEL = 'Quotation-based PSFM service; final price confirmed after scope review.';

    /**
     * @return array{
     *     source:string,
     *     approval_source:string,
     *     output:string,
     *     manifest:string,
     *     exported_count:int,
     *     skipped_count:int,
     *     approved_count:int,
     *     warnings:array<int,string>,
     *     source_sha256:string,
     *     approval_sha256:string,
     *     output_sha256:string
     * }
     */
    public function export(?string $source = null, ?string $approvalSource = null, ?string $output = null, ?string $manifest = null): array
    {
        $sourcePath = $this->resolvePath($source ?: self::DEFAULT_FEED_SOURCE);
        $approvalPath = $this->resolvePath($approvalSource ?: self::DEFAULT_APPROVAL_SOURCE);
        $outputPath = $this->resolvePath($output ?: self::DEFAULT_OUTPUT);
        $manifestPath = $this->resolvePath($manifest ?: self::DEFAULT_MANIFEST);

        $feedRows = $this->readCsv($sourcePath, self::META_COLUMNS);
        $approvalRows = $this->readCsv($approvalPath, ['service_name', 'description', 'website_link', 'status', 'content_id']);
        $approved = $this->approvedServices($approvalRows);

        $seen = [];
        $warnings = [];
        $exportRows = [];

        foreach ($feedRows as $row) {
            $id = trim((string) ($row['id'] ?? ''));

            if ($id === '') {
                throw new RuntimeException('A Meta feed row is missing an id.');
            }

            if (isset($seen[$id])) {
                throw new RuntimeException("Duplicate Meta feed id found: {$id}");
            }

            $seen[$id] = true;

            if (! isset($approved[$id])) {
                $warnings[] = "Skipped {$id}: not marked active in the approval CSV.";
                continue;
            }

            $row = $this->normalizeFeedRow($row, $approved[$id]);
            $this->validateFeedRow($row);
            $exportRows[] = $row;
        }

        foreach (array_keys($approved) as $id) {
            if (! isset($seen[$id])) {
                throw new RuntimeException("Approved service {$id} is missing from the Meta feed source CSV.");
            }
        }

        if ($exportRows === []) {
            throw new RuntimeException('No approved PSFM services were exported.');
        }

        $this->ensureDirectoryExists(dirname($outputPath));
        $this->ensureDirectoryExists(dirname($manifestPath));

        $this->writeCsv($outputPath, self::META_COLUMNS, $exportRows);

        $report = [
            'source' => $sourcePath,
            'approval_source' => $approvalPath,
            'output' => $outputPath,
            'manifest' => $manifestPath,
            'exported_count' => count($exportRows),
            'skipped_count' => count($feedRows) - count($exportRows),
            'approved_count' => count($approved),
            'warnings' => $warnings,
            'source_sha256' => hash_file('sha256', $sourcePath),
            'approval_sha256' => hash_file('sha256', $approvalPath),
            'output_sha256' => hash_file('sha256', $outputPath),
        ];

        file_put_contents($manifestPath, json_encode([
            'generated_at' => date(DATE_ATOM),
            'purpose' => 'Local PSFM quotation-based Meta services catalogue export. Replaces Coupler.io dependency for this approved service feed.',
            'meta_columns' => self::META_COLUMNS,
            'quotation_note' => self::QUOTATION_NOTE,
            'report' => $report,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL);

        return $report;
    }

    /**
     * @param array<int,array<string,string>> $rows
     * @return array<string,array<string,string>>
     */
    private function approvedServices(array $rows): array
    {
        $approved = [];

        foreach ($rows as $row) {
            $status = strtolower(trim((string) ($row['status'] ?? '')));

            if (! in_array($status, ['active', 'approved'], true)) {
                continue;
            }

            $id = trim((string) ($row['content_id'] ?? ''));

            if ($id === '') {
                throw new RuntimeException('An approved service row is missing content_id.');
            }

            if (isset($approved[$id])) {
                throw new RuntimeException("Duplicate approved service content_id found: {$id}");
            }

            $approved[$id] = $row;
        }

        return $approved;
    }

    /**
     * @param array<string,string> $row
     * @param array<string,string> $approvalRow
     * @return array<string,string>
     */
    private function normalizeFeedRow(array $row, array $approvalRow): array
    {
        $normalized = [];

        foreach (self::META_COLUMNS as $column) {
            $normalized[$column] = $this->clean((string) ($row[$column] ?? ''));
        }

        if ($normalized['description'] === '') {
            $normalized['description'] = $this->clean((string) ($approvalRow['description'] ?? ''));
        }

        $normalized['description'] = $this->withQuotationNote($normalized['description']);
        $normalized['availability'] = $normalized['availability'] ?: 'in stock';
        $normalized['condition'] = $normalized['condition'] ?: 'new';
        $normalized['price'] = $normalized['price'] ?: '1.00 SAR';
        $normalized['brand'] = $normalized['brand'] ?: 'Premium Support Facility Management Ltd.';
        $normalized['custom_label_0'] = self::CUSTOM_LABEL;

        return $normalized;
    }

    /**
     * @param array<string,string> $row
     */
    private function validateFeedRow(array $row): void
    {
        foreach (self::META_COLUMNS as $column) {
            if (($row[$column] ?? '') === '') {
                throw new RuntimeException("Meta feed row {$row['id']} is missing {$column}.");
            }
        }

        if (! str_starts_with($row['link'], 'https://www.premium-sa.com/')) {
            throw new RuntimeException("Meta feed row {$row['id']} has a non-PSFM link: {$row['link']}");
        }

        if (! str_starts_with($row['image_link'], 'https://www.premium-sa.com/')) {
            throw new RuntimeException("Meta feed row {$row['id']} has a non-PSFM image link: {$row['image_link']}");
        }

        if (! str_contains(strtolower($row['price']), 'sar')) {
            throw new RuntimeException("Meta feed row {$row['id']} price must include SAR for Meta compatibility.");
        }

        if (! str_contains(strtolower($row['description']), 'quotation enquiry only')) {
            throw new RuntimeException("Meta feed row {$row['id']} must clearly state quotation enquiry positioning.");
        }

        $mediaPath = $this->localPathFromPremiumUrl($row['image_link']);

        if ($mediaPath !== null && ! file_exists($mediaPath)) {
            throw new RuntimeException("Meta feed row {$row['id']} image does not exist locally: {$mediaPath}");
        }
    }

    private function withQuotationNote(string $description): string
    {
        $description = $this->clean($description);

        if (str_contains(strtolower($description), 'quotation enquiry only')) {
            return $description;
        }

        return trim($description . ' ' . self::QUOTATION_NOTE);
    }

    private function clean(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    private function resolvePath(string $path): string
    {
        if (preg_match('/^[A-Za-z]:[\/\\\\]/', $path) || str_starts_with($path, '/') || str_starts_with($path, '\\\\')) {
            return $path;
        }

        return base_path($path);
    }

    private function localPathFromPremiumUrl(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return null;
        }

        $relative = ltrim($path, '/');

        if (! str_starts_with($relative, 'media/')) {
            return null;
        }

        return base_path(str_replace('/', DIRECTORY_SEPARATOR, $relative));
    }

    /**
     * @param array<int,string> $requiredColumns
     * @return array<int,array<string,string>>
     */
    private function readCsv(string $path, array $requiredColumns): array
    {
        if (! file_exists($path)) {
            throw new InvalidArgumentException("CSV source does not exist: {$path}");
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException("Unable to open CSV source: {$path}");
        }

        $header = fgetcsv($handle);

        if (! is_array($header)) {
            fclose($handle);
            throw new RuntimeException("CSV source has no header: {$path}");
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(fn ($column) => trim((string) $column), $header);
        $missing = array_values(array_diff($requiredColumns, $header));

        if ($missing !== []) {
            fclose($handle);
            throw new RuntimeException("CSV source {$path} is missing required columns: " . implode(', ', $missing));
        }

        $rows = [];

        while (($values = fgetcsv($handle)) !== false) {
            if ($values === [null] || $values === []) {
                continue;
            }

            $row = [];

            foreach ($header as $index => $column) {
                $row[$column] = (string) ($values[$index] ?? '');
            }

            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    /**
     * @param array<int,string> $columns
     * @param array<int,array<string,string>> $rows
     */
    private function writeCsv(string $path, array $columns, array $rows): void
    {
        $handle = fopen($path, 'wb');

        if ($handle === false) {
            throw new RuntimeException("Unable to write Meta feed export: {$path}");
        }

        fputcsv($handle, $columns);

        foreach ($rows as $row) {
            fputcsv($handle, array_map(fn ($column) => $row[$column] ?? '', $columns));
        }

        fclose($handle);
    }

    private function ensureDirectoryExists(string $path): void
    {
        if (is_dir($path)) {
            return;
        }

        if (! mkdir($path, 0775, true) && ! is_dir($path)) {
            throw new RuntimeException("Unable to create directory: {$path}");
        }
    }
}
