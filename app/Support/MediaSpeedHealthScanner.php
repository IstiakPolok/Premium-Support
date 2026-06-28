<?php

namespace App\Support;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Client;
use App\Models\Logo;
use App\Models\Project;
use App\Models\PsfmMediaAsset;
use App\Models\PsfmMediaAssetUsage;
use App\Models\PsfmMediaAuditIssue;
use App\Models\PsfmMediaAuditRun;
use App\Models\Review;
use App\Models\Service;
use App\Models\Team;
use App\Models\WebsiteInfo;
use App\Models\WebsiteSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class MediaSpeedHealthScanner
{
    private const LARGE_ASSET_BYTES = 450000;
    private const SPEED_RISK_BYTES = 900000;
    private const UNUSED_ASSET_LIMIT = 2000;
    private const PROTECTED_MEDIA_BASENAMES = [
        'backlogo.png',
        'default.png',
        'favicon.ico',
        'favicon.png',
        'frontlogo.png',
        'frontlogo-optimized.png',
        'logo.png',
    ];

    public function run(string $scanType = 'full'): PsfmMediaAuditRun
    {
        $run = PsfmMediaAuditRun::create([
            'scan_type' => $scanType,
            'status' => 'running',
            'started_at' => now(),
        ]);

        $assets = $this->inventoryAssets();
        $usageCount = $this->scanCmsUsage($run);
        $duplicateCount = $this->detectDuplicates($run);
        $largeAssetCount = $this->detectLargeAssets($run);
        $this->detectUnusedAssets($run);

        $missingCount = PsfmMediaAuditIssue::where('psfm_media_audit_run_id', $run->id)
            ->whereIn('issue_type', ['Missing Image', 'Broken Image'])
            ->count();

        $run->update([
            'status' => 'completed',
            'pages_checked' => $usageCount,
            'assets_checked' => $assets->count(),
            'issues_found' => $run->issues()->count(),
            'duplicates_found' => $duplicateCount,
            'missing_images_found' => $missingCount,
            'large_assets_found' => $largeAssetCount,
            'summary' => $this->summaryPayload($run),
            'finished_at' => now(),
        ]);

        return $run->fresh();
    }

    public function optimizeCandidates(int $limit = 25): array
    {
        $limit = max(1, min($limit, 100));
        $created = 0;
        $skipped = 0;
        $errors = [];

        PsfmMediaAsset::query()
            ->where('file_size', '>=', self::LARGE_ASSET_BYTES)
            ->whereIn('extension', ['jpg', 'jpeg', 'png'])
            ->where('asset_type', 'image')
            ->orderByDesc('file_size')
            ->limit($limit)
            ->get()
            ->each(function (PsfmMediaAsset $asset) use (&$created, &$skipped, &$errors) {
                $source = base_path($asset->file_path);
                $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $source);

                if (!File::exists($source) || !$webp) {
                    $skipped++;
                    return;
                }

                if (File::exists($webp)) {
                    $asset->update(['optimization_status' => 'webp_variant_ready']);
                    $skipped++;
                    return;
                }

                if (!function_exists('imagewebp')) {
                    $asset->update(['optimization_status' => 'needs_server_webp_support']);
                    $skipped++;
                    return;
                }

                $extension = strtolower((string) $asset->extension);
                $resource = match ($extension) {
                    'png' => function_exists('imagecreatefrompng') ? @imagecreatefrompng($source) : false,
                    default => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($source) : false,
                };

                if (!$resource) {
                    $asset->update(['optimization_status' => 'optimization_failed']);
                    $errors[] = $asset->file_path;
                    return;
                }

                if (@imagewebp($resource, $webp, 82)) {
                    $created++;
                    $asset->update(['optimization_status' => 'webp_variant_ready']);
                    $this->registerFile($webp, 'generated_webp_variant');
                } else {
                    $asset->update(['optimization_status' => 'optimization_failed']);
                    $errors[] = $asset->file_path;
                }

                imagedestroy($resource);
            });

        return compact('created', 'skipped', 'errors');
    }

    public function reportRows(?PsfmMediaAuditRun $run = null): array
    {
        $query = PsfmMediaAuditIssue::with('asset')
            ->when($run, fn ($query) => $query->where('psfm_media_audit_run_id', $run->id))
            ->latest();

        return $query->limit(2000)->get()->map(fn (PsfmMediaAuditIssue $issue) => [
            'Page URL' => $issue->page_url,
            'Issue Type' => $issue->issue_type,
            'Affected Section' => $issue->affected_section,
            'Current Problem' => $issue->current_problem,
            'Business Impact' => $issue->business_impact,
            'SEO Impact' => $issue->seo_impact,
            'Recommended Fix' => $issue->recommended_fix,
            'Existing Asset to Reuse' => $issue->existing_asset_to_reuse,
            'New Asset Needed' => $issue->new_asset_needed ? 'Yes' : 'No',
            'Duplicate Risk' => $issue->duplicate_risk,
            'Approval Required' => $issue->approval_required ? 'Yes' : 'No',
            'Assigned Agent / Developer' => $issue->assigned_agent,
            'Priority' => $issue->priority,
            'Recheck Status' => $issue->recheck_status,
        ])->all();
    }

    private function inventoryAssets(): Collection
    {
        $paths = collect([base_path('media'), public_path('media')])
            ->filter(fn (string $path) => File::isDirectory($path))
            ->unique()
            ->values();

        $assets = collect();

        foreach ($paths as $path) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($files as $file) {
                if (!$file->isFile() || !$this->isImagePath($file->getPathname())) {
                    continue;
                }

                $assets->push($this->registerFile($file->getPathname(), 'media_scan'));
            }
        }

        return $assets->filter();
    }

    private function scanCmsUsage(PsfmMediaAuditRun $run): int
    {
        $count = 0;

        foreach ($this->usageSources() as $source) {
            $modelClass = $source['model'];

            if (!Schema::hasTable((new $modelClass)->getTable())) {
                continue;
            }

            $modelClass::query()->select('*')->chunk(100, function ($items) use ($source, $run, &$count) {
                foreach ($items as $item) {
                    foreach ($source['fields'] as $field => $directory) {
                        if (!array_key_exists($field, $item->getAttributes())) {
                            continue;
                        }

                        $value = trim((string) ($item->{$field} ?? ''));

                        if ($value === '') {
                            continue;
                        }

                        $count++;
                        $this->recordUsage($run, $item, $field, $directory, $value, $source);
                    }
                }
            });
        }

        return $count;
    }

    private function detectDuplicates(PsfmMediaAuditRun $run): int
    {
        $duplicateCount = 0;

        PsfmMediaAsset::query()
            ->whereNotNull('sha256')
            ->where('asset_type', 'image')
            ->where('optimization_status', '!=', 'responsive_variant')
            ->get()
            ->groupBy('sha256')
            ->filter(fn (Collection $group) => $group->count() > 1)
            ->each(function (Collection $group) use ($run, &$duplicateCount) {
                $canonical = $group->sortBy('file_size')->first();

                $group->where('id', '!=', $canonical->id)->each(function (PsfmMediaAsset $asset) use ($run, $canonical, &$duplicateCount) {
                    $asset->update([
                        'duplicate_status' => 'exact_duplicate',
                        'duplicate_of_id' => $canonical->id,
                    ]);
                    $duplicateCount++;

                    $this->issue($run, [
                        'psfm_media_asset_id' => $asset->id,
                        'page_url' => $this->firstUsageUrl($asset),
                        'issue_type' => 'Duplicate File',
                        'affected_section' => 'Media Library',
                        'current_problem' => "Exact duplicate image file detected: {$asset->file_path}.",
                        'business_impact' => 'Duplicate media increases storage clutter and makes content governance harder for the PSFM team.',
                        'seo_impact' => 'Duplicate heavy files can slow pages if the larger copy is used.',
                        'recommended_fix' => 'Review usage and reuse the approved canonical asset before archiving duplicate copies.',
                        'existing_asset_to_reuse' => $canonical->file_path,
                        'duplicate_risk' => 'High',
                        'approval_required' => true,
                        'priority' => $asset->file_size > self::LARGE_ASSET_BYTES ? 'High' : 'Medium',
                        'status' => 'Needs Approval',
                        'recheck_status' => 'Needs Approval',
                    ]);
                });
            });

        return $duplicateCount;
    }

    private function detectLargeAssets(PsfmMediaAuditRun $run): int
    {
        $count = 0;

        PsfmMediaAsset::query()
            ->where('file_size', '>=', self::LARGE_ASSET_BYTES)
            ->where('asset_type', 'image')
            ->where('optimization_status', '!=', 'responsive_variant')
            ->get()
            ->each(function (PsfmMediaAsset $asset) use ($run, &$count) {
                $count++;
                $pageUrl = $this->firstUsageUrl($asset);
                $priority = $asset->file_size >= self::SPEED_RISK_BYTES ? 'High' : 'Medium';

                $this->issue($run, [
                    'psfm_media_asset_id' => $asset->id,
                    'page_url' => $pageUrl,
                    'issue_type' => $asset->file_size >= self::SPEED_RISK_BYTES ? 'Speed' : 'Large Asset',
                    'affected_section' => 'Image asset',
                    'current_problem' => $asset->file_path . ' is ' . number_format($asset->file_size / 1024, 1) . ' KB.',
                    'business_impact' => 'Large images can slow mobile users before they reach contact, WhatsApp, or quotation CTAs.',
                    'seo_impact' => 'Large image payloads can hurt Core Web Vitals and mobile SEO performance.',
                    'recommended_fix' => 'Create or use optimized WebP/responsive variants while preserving the approved original image.',
                    'existing_asset_to_reuse' => $asset->file_path,
                    'new_asset_needed' => false,
                    'duplicate_risk' => 'Low',
                    'approval_required' => false,
                    'priority' => $priority,
                    'status' => 'New',
                    'recheck_status' => 'New',
                ]);
            });

        return $count;
    }

    private function detectUnusedAssets(PsfmMediaAuditRun $run): array
    {
        $counts = [
            'Unused Asset' => 0,
            'Orphan Asset' => 0,
            'Hidden Useful Asset' => 0,
        ];

        PsfmMediaAsset::query()
            ->where('asset_type', 'image')
            ->where('optimization_status', '!=', 'responsive_variant')
            ->whereDoesntHave('usages')
            ->orderByDesc('file_size')
            ->limit(self::UNUSED_ASSET_LIMIT)
            ->get()
            ->each(function (PsfmMediaAsset $asset) use ($run, &$counts) {
                if ($this->isProtectedMediaAsset($asset)) {
                    return;
                }

                $issueType = $this->unusedAssetIssueType($asset);
                $counts[$issueType]++;

                $this->issue($run, [
                    'psfm_media_asset_id' => $asset->id,
                    'issue_type' => $issueType,
                    'affected_section' => 'Media Library',
                    'current_problem' => $this->unusedAssetProblem($asset, $issueType),
                    'business_impact' => $this->unusedAssetBusinessImpact($issueType),
                    'seo_impact' => 'No public SEO structure is changed by this finding. Review can reduce duplicate image use and improve future page performance.',
                    'recommended_fix' => $this->unusedAssetRecommendation($issueType),
                    'existing_asset_to_reuse' => $asset->file_path,
                    'new_asset_needed' => false,
                    'duplicate_risk' => $issueType === 'Hidden Useful Asset' ? 'Medium' : 'Low',
                    'approval_required' => true,
                    'priority' => $asset->file_size >= self::SPEED_RISK_BYTES ? 'High' : 'Medium',
                    'status' => 'Needs Approval',
                    'recheck_status' => 'Needs Approval',
                ]);
            });

        return $counts;
    }

    private function recordUsage(PsfmMediaAuditRun $run, Model $item, string $field, string $directory, string $value, array $source): void
    {
        $relativePath = $this->resolveRelativePath($directory, $value);
        $absolutePath = base_path($relativePath);
        $asset = File::exists($absolutePath) ? $this->registerFile($absolutePath, $source['label']) : null;
        $pageUrl = $this->pageUrl($source, $item);
        $altText = $this->altText($item, $source);

        PsfmMediaAssetUsage::updateOrCreate(
            [
                'source_type' => class_basename($item),
                'source_id' => $item->getKey(),
                'source_field' => $field,
                'referenced_path' => $relativePath,
            ],
            [
                'psfm_media_asset_id' => $asset?->id,
                'page_url' => $pageUrl,
                'section_label' => $source['label'],
                'alt_text' => $altText,
                'exists' => (bool) $asset,
                'last_seen_at' => now(),
            ]
        );

        if (!$asset) {
            $this->issue($run, [
                'page_url' => $pageUrl,
                'issue_type' => 'Missing Image',
                'affected_section' => $source['label'] . ' / ' . $field,
                'current_problem' => "Referenced image was not found: {$relativePath}.",
                'business_impact' => 'A missing visual weakens PSFM corporate trust and can leave blank content blocks.',
                'seo_impact' => 'Broken images reduce page quality signals and may create poor image-search coverage.',
                'recommended_fix' => 'Reuse an approved relevant media-library asset or upload one approved replacement if no suitable image exists.',
                'existing_asset_to_reuse' => $this->reuseCandidate($value),
                'new_asset_needed' => $this->reuseCandidate($value) === null,
                'duplicate_risk' => $this->reuseCandidate($value) ? 'Low' : 'Medium',
                'approval_required' => true,
                'priority' => 'High',
                'status' => 'Needs Approval',
                'recheck_status' => 'Needs Approval',
            ]);

            return;
        }

        if (blank($altText)) {
            $this->issue($run, [
                'psfm_media_asset_id' => $asset->id,
                'page_url' => $pageUrl,
                'issue_type' => 'Alt Text',
                'affected_section' => $source['label'] . ' / ' . $field,
                'current_problem' => 'Image is missing a clear descriptive alt text source.',
                'business_impact' => 'Weak image labeling reduces clarity for users relying on assistive technology.',
                'seo_impact' => 'Missing alt text weakens image relevance for facility management service searches.',
                'recommended_fix' => 'Add concise PSFM service-relevant alt text from the admin content record.',
                'existing_asset_to_reuse' => $asset->file_path,
                'approval_required' => false,
                'priority' => 'Medium',
            ]);
        }
    }

    private function registerFile(string $absolutePath, string $uploadSource): ?PsfmMediaAsset
    {
        if (!File::exists($absolutePath) || !$this->isImagePath($absolutePath)) {
            return null;
        }

        $relativePath = str_replace('\\', '/', Str::after($absolutePath, base_path() . DIRECTORY_SEPARATOR));
        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));
        $size = (int) File::size($absolutePath);
        $dimensions = @getimagesize($absolutePath) ?: [];
        $isVariant = preg_match('/-\d+w\.(jpe?g|png|webp)$/i', basename($absolutePath)) === 1;

        return PsfmMediaAsset::updateOrCreate(
            ['file_path' => $relativePath],
            [
                'disk' => 'local',
                'file_name' => basename($absolutePath),
                'extension' => $extension,
                'mime_type' => $dimensions['mime'] ?? File::mimeType($absolutePath),
                'sha256' => hash_file('sha256', $absolutePath),
                'file_size' => $size,
                'width' => $dimensions[0] ?? null,
                'height' => $dimensions[1] ?? null,
                'asset_type' => 'image',
                'upload_source' => $uploadSource,
                'optimization_status' => $isVariant ? 'responsive_variant' : 'not_reviewed',
                'last_seen_at' => now(),
            ]
        );
    }

    private function issue(PsfmMediaAuditRun $run, array $data): PsfmMediaAuditIssue
    {
        return PsfmMediaAuditIssue::create(array_merge([
            'psfm_media_audit_run_id' => $run->id,
            'assigned_agent' => 'PSFM Web Maintainer',
            'priority' => 'Medium',
            'status' => 'New',
            'recheck_status' => 'New',
        ], $data));
    }

    private function firstUsageUrl(PsfmMediaAsset $asset): ?string
    {
        return $asset->usages()->whereNotNull('page_url')->value('page_url');
    }

    private function reuseCandidate(string $value): ?string
    {
        $name = basename($value);

        return PsfmMediaAsset::query()
            ->where('file_name', $name)
            ->orWhere('file_name', 'like', '%' . pathinfo($name, PATHINFO_FILENAME) . '%')
            ->orderBy('file_size')
            ->value('file_path');
    }

    private function resolveRelativePath(string $directory, string $value): string
    {
        $value = ltrim(parse_url($value, PHP_URL_PATH) ?: $value, '/');

        if (str_starts_with($value, 'media/') || str_starts_with($value, 'public/')) {
            return $value;
        }

        return trim($directory, '/') . '/' . basename($value);
    }

    private function pageUrl(array $source, Model $item): ?string
    {
        try {
            return match ($source['model']) {
                Service::class => route('frontend_Service_Single', $item->slug),
                Blog::class => method_exists($item, 'publicUrl') ? $item->publicUrl('en') : route('frontend_Blog_Single', $item->slug),
                default => url('/'),
            };
        } catch (\Throwable) {
            return url('/');
        }
    }

    private function altText(Model $item, array $source): ?string
    {
        foreach (['image_alt', 'alt_text', 'title', 'name', 'heading', 'company_name'] as $field) {
            if (array_key_exists($field, $item->getAttributes()) && filled($item->{$field})) {
                return (string) $item->{$field};
            }
        }

        return $source['label'] ?? null;
    }

    private function usageSources(): array
    {
        return [
            ['model' => Service::class, 'label' => 'Service Page', 'fields' => ['image' => 'media/service']],
            ['model' => Blog::class, 'label' => 'Blog Page', 'fields' => ['image' => 'media/blog', 'og_image' => 'media/blog', 'twitter_image' => 'media/blog']],
            ['model' => Banner::class, 'label' => 'Homepage Banner', 'fields' => ['image' => 'media/banner']],
            ['model' => Project::class, 'label' => 'Project', 'fields' => ['image' => 'media/project']],
            ['model' => Client::class, 'label' => 'Client Logo', 'fields' => ['image' => 'media/client']],
            ['model' => Team::class, 'label' => 'Team', 'fields' => ['image' => 'media/team']],
            ['model' => Review::class, 'label' => 'Review', 'fields' => ['image' => 'media/review']],
            ['model' => WebsiteInfo::class, 'label' => 'Website Info', 'fields' => ['image' => 'media/about']],
            ['model' => WebsiteSeo::class, 'label' => 'Website SEO', 'fields' => ['image' => 'media/about']],
            ['model' => Logo::class, 'label' => 'Logo', 'fields' => ['favicon' => 'media/logo', 'frontlogo' => 'media/logo', 'backlogo' => 'media/logo']],
        ];
    }

    private function summaryPayload(PsfmMediaAuditRun $run): array
    {
        return [
            'slow_pages_detected' => $run->issues()->where('issue_type', 'Speed')->count(),
            'speed_improvements_completed' => $run->issues()->where('issue_type', 'Speed')->whereIn('status', ['Fixed', 'Rechecked'])->count(),
            'missing_images_found' => $run->issues()->where('issue_type', 'Missing Image')->count(),
            'missing_images_fixed' => $run->issues()->where('issue_type', 'Missing Image')->whereIn('status', ['Fixed', 'Rechecked'])->count(),
            'duplicate_files_found' => $run->issues()->where('issue_type', 'Duplicate File')->count(),
            'duplicate_files_pending_approval' => $run->issues()->where('issue_type', 'Duplicate File')->where('approval_required', true)->count(),
            'unused_assets_found' => $run->issues()->where('issue_type', 'Unused Asset')->count(),
            'orphan_assets_found' => $run->issues()->where('issue_type', 'Orphan Asset')->count(),
            'hidden_useful_assets_found' => $run->issues()->where('issue_type', 'Hidden Useful Asset')->count(),
            'media_cleanup_candidates_pending_approval' => $run->issues()
                ->whereIn('issue_type', ['Duplicate File', 'Unused Asset', 'Orphan Asset', 'Hidden Useful Asset'])
                ->where('approval_required', true)
                ->count(),
            'remaining_critical_issues' => $run->issues()->where('priority', 'Critical')->count(),
            'recommended_next_actions' => 'Review missing image approvals, reconnect hidden useful assets, create WebP variants for large assets, and keep cleanup quarantine/manual until approved.',
        ];
    }

    private function isImagePath(string $path): bool
    {
        return in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true);
    }

    private function isProtectedMediaAsset(PsfmMediaAsset $asset): bool
    {
        $fileName = strtolower($asset->file_name);
        $filePath = strtolower($asset->file_path);

        return in_array($fileName, self::PROTECTED_MEDIA_BASENAMES, true)
            || Str::contains($filePath, ['/favicon', '/default/']);
    }

    private function unusedAssetIssueType(PsfmMediaAsset $asset): string
    {
        $filePath = strtolower($asset->file_path);

        if (Str::contains($filePath, ['orphan', 'old', 'backup', 'copy', 'tmp', 'temp', 'unused'])) {
            return 'Orphan Asset';
        }

        if (Str::contains($filePath, [
            'media/about',
            'media/banner',
            'media/blog',
            'media/client',
            'media/location',
            'media/logo',
            'media/project',
            'media/review',
            'media/service',
            'media/team',
        ])) {
            return 'Hidden Useful Asset';
        }

        return 'Unused Asset';
    }

    private function unusedAssetProblem(PsfmMediaAsset $asset, string $issueType): string
    {
        $size = number_format($asset->file_size / 1024, 1);

        return match ($issueType) {
            'Hidden Useful Asset' => "{$asset->file_path} exists in an approved content-media folder but is not linked to a current CMS/admin record.",
            'Orphan Asset' => "{$asset->file_path} appears to be an old, copied, temporary, or orphaned media file and is not linked to a current CMS/admin record.",
            default => "{$asset->file_path} is not linked to a current CMS/admin record. File size: {$size} KB.",
        };
    }

    private function unusedAssetBusinessImpact(string $issueType): string
    {
        return match ($issueType) {
            'Hidden Useful Asset' => 'A useful PSFM-approved image may already exist and should be reconnected before uploading another similar file.',
            'Orphan Asset' => 'Old or temporary files can make media governance unclear and increase backup/storage noise.',
            default => 'Unused media makes the library harder for the PSFM team to manage and can lead to duplicate uploads.',
        };
    }

    private function unusedAssetRecommendation(string $issueType): string
    {
        return match ($issueType) {
            'Hidden Useful Asset' => 'Review in the related admin module and reconnect this asset where suitable. Do not delete; quarantine/archive only after manual approval. No automatic cleanup is performed.',
            'Orphan Asset' => 'Confirm it is not needed, then move to a backup/quarantine process before any later deletion. No automatic cleanup is performed.',
            default => 'Review for reuse first. If not useful, mark for manual quarantine/cleanup approval; no automatic deletion is performed.',
        };
    }
}
