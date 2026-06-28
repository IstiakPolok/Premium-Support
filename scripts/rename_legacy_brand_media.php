<?php

use App\Support\Branding;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$apply = in_array('--apply', $argv, true);
$brandToken = Branding::fileToken();
$legacyBrandToken = implode('', ['app', 'up', 'next']);
$timestamp = date('YmdHis');
$reportPath = storage_path("logs/legacy-brand-media-{$timestamp}-" . ($apply ? 'apply' : 'dry-run') . '.json');

$targets = [
    ['table' => 'services', 'column' => 'image', 'dir' => 'media/service'],
    ['table' => 'blogs', 'column' => 'image', 'dir' => 'media/blog'],
    ['table' => 'banners', 'column' => 'image', 'dir' => 'media/banner'],
    ['table' => 'reviews', 'column' => 'image', 'dir' => 'media/review'],
    ['table' => 'website_infos', 'column' => 'image', 'dir' => 'media/about'],
    ['table' => 'website_seos', 'column' => 'image', 'dir' => 'media/about'],
    ['table' => 'admins', 'column' => 'avatar', 'dir' => 'media/admin'],
    ['table' => 'users', 'column' => 'avatar', 'dir' => 'media/profile', 'missing_fallback' => 'default-user.png'],
    ['table' => 'logos', 'column' => 'favicon', 'dir' => 'media/logo'],
    ['table' => 'logos', 'column' => 'frontlogo', 'dir' => 'media/logo'],
    ['table' => 'logos', 'column' => 'backlogo', 'dir' => 'media/logo'],
];

$summary = [
    'mode' => $apply ? 'apply' : 'dry-run',
    'brand_token' => $brandToken,
    'generated_at' => date(DATE_ATOM),
    'totals' => [
        'checked' => 0,
        'updated' => 0,
        'skipped' => 0,
        'conflicts' => 0,
        'missing' => 0,
        'errors' => 0,
    ],
    'items' => [],
];

foreach ($targets as $target) {
    $rows = DB::table($target['table'])
        ->select('id', $target['column'])
        ->where($target['column'], 'like', '%' . $legacyBrandToken . '%')
        ->orderBy('id')
        ->get();

    foreach ($rows as $row) {
        $summary['totals']['checked']++;

        $oldValue = (string) $row->{$target['column']};
        $newValue = preg_replace('/' . preg_quote($legacyBrandToken, '/') . '/i', $brandToken, $oldValue) ?? $oldValue;
        $oldPath = base_path($target['dir'] . '/' . $oldValue);
        $newPath = base_path($target['dir'] . '/' . $newValue);

        $fallbackValue = $target['missing_fallback'] ?? null;
        $fallbackPath = $fallbackValue ? base_path($target['dir'] . '/' . $fallbackValue) : null;

        $item = [
            'table' => $target['table'],
            'column' => $target['column'],
            'id' => $row->id,
            'old' => $oldValue,
            'new' => $newValue,
            'old_exists' => is_file($oldPath),
            'new_exists' => is_file($newPath),
            'fallback' => $fallbackValue,
            'status' => 'pending',
        ];

        if ($newValue === $oldValue) {
            $item['status'] = 'skipped_same_name';
            $summary['totals']['skipped']++;
            $summary['items'][] = $item;
            continue;
        }

        if (!$apply) {
            if (!$item['old_exists'] && !$item['new_exists']) {
                if ($fallbackValue && $fallbackPath && is_file($fallbackPath)) {
                    $item['status'] = 'would_update_to_fallback';
                    $item['new'] = $fallbackValue;
                    $summary['totals']['updated']++;
                } else {
                    $item['status'] = 'missing_file';
                    $summary['totals']['missing']++;
                }
            } elseif ($item['old_exists'] && $item['new_exists']) {
                $item['status'] = 'conflict_new_exists';
                $summary['totals']['conflicts']++;
            } else {
                $item['status'] = 'would_update';
                $summary['totals']['updated']++;
            }

            $summary['items'][] = $item;
            continue;
        }

        try {
            if (!$item['old_exists'] && !$item['new_exists']) {
                if ($fallbackValue && $fallbackPath && is_file($fallbackPath)) {
                    DB::beginTransaction();
                    DB::table($target['table'])
                        ->where('id', $row->id)
                        ->update([$target['column'] => $fallbackValue]);
                    DB::commit();

                    $item['new'] = $fallbackValue;
                    $item['status'] = 'db_updated_to_fallback';
                    $summary['totals']['updated']++;
                    $summary['items'][] = $item;
                    continue;
                }

                $item['status'] = 'missing_file';
                $summary['totals']['missing']++;
                $summary['items'][] = $item;
                continue;
            }

            if ($item['old_exists'] && $item['new_exists']) {
                $item['status'] = 'conflict_new_exists';
                $summary['totals']['conflicts']++;
                $summary['items'][] = $item;
                continue;
            }

            DB::beginTransaction();

            $renamed = false;
            if ($item['old_exists']) {
                if (!@rename($oldPath, $newPath)) {
                    throw new RuntimeException('rename_failed');
                }
                $renamed = true;
            }

            DB::table($target['table'])
                ->where('id', $row->id)
                ->update([$target['column'] => $newValue]);

            DB::commit();

            $item['status'] = $renamed ? 'renamed_and_updated' : 'db_updated_existing_new_file';
            $summary['totals']['updated']++;
        } catch (Throwable $e) {
            DB::rollBack();

            if (isset($renamed) && $renamed && is_file($newPath) && !is_file($oldPath)) {
                @rename($newPath, $oldPath);
            }

            $item['status'] = 'error';
            $item['error'] = $e->getMessage();
            $summary['totals']['errors']++;
        }

        $summary['items'][] = $item;
    }
}

if (!is_dir(dirname($reportPath))) {
    mkdir(dirname($reportPath), 0775, true);
}

file_put_contents(
    $reportPath,
    json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
);

echo json_encode([
    'mode' => $summary['mode'],
    'brand_token' => $brandToken,
    'report' => $reportPath,
    'totals' => $summary['totals'],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;
