<?php

use App\Support\PsfmMetaServicesCatalogueExporter;

if (! function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = dirname(__DIR__);

        return $path === '' ? $base : $base . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    }
}

require_once base_path('app/Support/PsfmMetaServicesCatalogueExporter.php');

$options = getopt('', [
    'source::',
    'approval-source::',
    'output::',
    'manifest::',
    'fail-on-warning',
]);

$exporter = new PsfmMetaServicesCatalogueExporter();

try {
    $report = $exporter->export(
        $options['source'] ?? null,
        $options['approval-source'] ?? null,
        $options['output'] ?? null,
        $options['manifest'] ?? null
    );
} catch (Throwable $exception) {
    fwrite(STDERR, 'PSFM Meta services catalogue export failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}

fwrite(STDOUT, 'PSFM Meta services catalogue export completed.' . PHP_EOL);
fwrite(STDOUT, 'Approved services exported: ' . $report['exported_count'] . PHP_EOL);
fwrite(STDOUT, 'Output CSV: ' . $report['output'] . PHP_EOL);
fwrite(STDOUT, 'Manifest: ' . $report['manifest'] . PHP_EOL);
fwrite(STDOUT, 'Output SHA-256: ' . $report['output_sha256'] . PHP_EOL);

foreach ($report['warnings'] as $warning) {
    fwrite(STDERR, 'Warning: ' . $warning . PHP_EOL);
}

exit(isset($options['fail-on-warning']) && $report['warnings'] !== [] ? 1 : 0);
