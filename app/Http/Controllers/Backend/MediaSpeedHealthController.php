<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PsfmMediaAsset;
use App\Models\PsfmMediaAuditIssue;
use App\Models\PsfmMediaAuditRun;
use App\Support\MediaSpeedHealthScanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class MediaSpeedHealthController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only([
            'issue_type',
            'status',
            'priority',
            'duplicate_risk',
            'recheck_status',
            'issue_scope',
            'search',
        ]);
        $assetFilters = $request->only([
            'asset_search',
            'asset_type',
            'optimization_status',
            'duplicate_status',
            'asset_scope',
        ]);

        $latestRun = PsfmMediaAuditRun::latest()->first();
        $runs = PsfmMediaAuditRun::latest()->limit(8)->get();
        $summary = $this->summary($latestRun);
        $issuesQuery = PsfmMediaAuditIssue::with('asset')
            ->when($filters['issue_type'] ?? null, fn ($query, $value) => $query->where('issue_type', $value))
            ->when($filters['status'] ?? null, fn ($query, $value) => $query->where('status', $value))
            ->when($filters['priority'] ?? null, fn ($query, $value) => $query->where('priority', $value))
            ->when($filters['duplicate_risk'] ?? null, fn ($query, $value) => $query->where('duplicate_risk', $value))
            ->when($filters['recheck_status'] ?? null, fn ($query, $value) => $query->where('recheck_status', $value))
            ->when($filters['search'] ?? null, function ($query, $value) {
                $query->where(function ($inner) use ($value) {
                    $inner->where('page_url', 'like', "%{$value}%")
                        ->orWhere('affected_section', 'like', "%{$value}%")
                        ->orWhere('current_problem', 'like', "%{$value}%")
                        ->orWhere('recommended_fix', 'like', "%{$value}%");
                });
            });
        $this->applyIssueScope($issuesQuery, (string) ($filters['issue_scope'] ?? ''));
        $issues = $issuesQuery
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $duplicateAssets = PsfmMediaAsset::where('duplicate_status', 'exact_duplicate')
            ->with('usages')
            ->latest()
            ->limit(20)
            ->get();
        $assetsQuery = PsfmMediaAsset::withCount(['usages', 'issues'])
            ->when($assetFilters['asset_search'] ?? null, function ($query, $value) {
                $query->where(function ($inner) use ($value) {
                    $inner->where('file_path', 'like', "%{$value}%")
                        ->orWhere('file_name', 'like', "%{$value}%")
                        ->orWhere('service_category', 'like', "%{$value}%")
                        ->orWhere('upload_source', 'like', "%{$value}%");
                });
            })
            ->when($assetFilters['asset_type'] ?? null, fn ($query, $value) => $query->where('asset_type', $value))
            ->when($assetFilters['optimization_status'] ?? null, fn ($query, $value) => $query->where('optimization_status', $value))
            ->when($assetFilters['duplicate_status'] ?? null, fn ($query, $value) => $query->where('duplicate_status', $value));
        $this->applyAssetScope($assetsQuery, (string) ($assetFilters['asset_scope'] ?? ''));
        $assets = $assetsQuery
            ->orderByDesc('last_seen_at')
            ->orderByDesc('id')
            ->paginate(12, ['*'], 'assets_page')
            ->withQueryString();
        $assetSummary = $this->assetSummary();

        return view('backend.media-speed-health.index', compact(
            'filters',
            'assetFilters',
            'latestRun',
            'runs',
            'summary',
            'issues',
            'duplicateAssets',
            'assets',
            'assetSummary',
        ));
    }

    private function applyIssueScope($query, string $scope): void
    {
        match ($scope) {
            'public_facing' => $query->whereNotNull('page_url')->where('page_url', '<>', ''),
            'admin_only' => $query->where(function ($inner) {
                $inner->whereNull('page_url')->orWhere('page_url', '');
            }),
            'service_page' => $query->where('page_url', 'like', '%service%'),
            'blog' => $query->where('page_url', 'like', '%blog%'),
            'seo_critical' => $query->where(function ($inner) {
                $inner->whereIn('priority', ['Critical', 'High'])
                    ->orWhere('seo_impact', '<>', '');
            }),
            'unused' => $query->whereIn('issue_type', ['Unused Asset', 'Orphan Asset', 'Hidden Useful Asset']),
            'duplicate' => $query->where('issue_type', 'Duplicate File'),
            'large' => $query->where('issue_type', 'Large Asset'),
            'missing_images' => $query->whereIn('issue_type', ['Missing Image', 'Broken Image']),
            default => null,
        };
    }

    private function applyAssetScope($query, string $scope): void
    {
        match ($scope) {
            'public_facing' => $query->whereHas('usages', fn ($usage) => $usage->whereNotNull('page_url')->where('page_url', '<>', '')),
            'admin_only' => $query->whereDoesntHave('usages', fn ($usage) => $usage->whereNotNull('page_url')->where('page_url', '<>', '')),
            'service_page' => $query->where(function ($inner) {
                $inner->whereNotNull('service_category')
                    ->orWhereHas('usages', fn ($usage) => $usage->where('page_url', 'like', '%service%'));
            }),
            'blog' => $query->where(function ($inner) {
                $inner->where('file_path', 'like', '%blog%')
                    ->orWhereHas('usages', fn ($usage) => $usage->where('page_url', 'like', '%blog%'));
            }),
            'seo_critical' => $query->whereHas('usages', fn ($usage) => $usage->whereNotNull('alt_text')->where('alt_text', '<>', '')),
            'unused' => $query->whereDoesntHave('usages'),
            'duplicate' => $query->where('duplicate_status', 'exact_duplicate'),
            'large' => $query->where('file_size', '>=', 450000),
            'missing_images' => $query->whereHas('issues', fn ($issue) => $issue->whereIn('issue_type', ['Missing Image', 'Broken Image'])),
            default => null,
        };
    }

    public function runSpeedScan(MediaSpeedHealthScanner $scanner)
    {
        $run = $scanner->run('speed');

        return redirect()
            ->route('backend_Media_Speed_Health_Index')
            ->with('success_message', "Speed scan completed. {$run->issues_found} issue(s) recorded.");
    }

    public function scanMissingImages(MediaSpeedHealthScanner $scanner)
    {
        $run = $scanner->run('missing_images');

        return redirect()
            ->route('backend_Media_Speed_Health_Index', ['issue_type' => 'Missing Image'])
            ->with('success_message', "Missing image scan completed. {$run->missing_images_found} missing image issue(s) recorded.");
    }

    public function findDuplicates(MediaSpeedHealthScanner $scanner)
    {
        $run = $scanner->run('duplicates');

        return redirect()
            ->route('backend_Media_Speed_Health_Index', ['issue_type' => 'Duplicate File'])
            ->with('success_message', "Duplicate scan completed. {$run->duplicates_found} duplicate file(s) need review.");
    }

    public function optimizeImages(MediaSpeedHealthScanner $scanner)
    {
        $result = $scanner->optimizeCandidates(30);

        return redirect()
            ->route('backend_Media_Speed_Health_Index')
            ->with('success_message', "Image optimization prepared {$result['created']} WebP variant(s); {$result['skipped']} item(s) skipped or already ready.");
    }

    public function export(MediaSpeedHealthScanner $scanner)
    {
        $rows = $scanner->reportRows(PsfmMediaAuditRun::latest()->first());
        $headers = [
            'Page URL',
            'Issue Type',
            'Affected Section',
            'Current Problem',
            'Business Impact',
            'SEO Impact',
            'Recommended Fix',
            'Existing Asset to Reuse',
            'New Asset Needed',
            'Duplicate Risk',
            'Approval Required',
            'Assigned Agent / Developer',
            'Priority',
            'Recheck Status',
        ];

        $callback = function () use ($rows, $headers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, array_map(fn ($header) => $row[$header] ?? '', $headers));
            }

            fclose($handle);
        };

        return Response::streamDownload($callback, 'psfm-media-speed-health-report-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function updateIssue(Request $request, PsfmMediaAuditIssue $issue)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(PsfmMediaAuditIssue::STATUSES)],
            'recheck_status' => ['required', Rule::in(PsfmMediaAuditIssue::STATUSES)],
            'priority' => ['required', Rule::in(['Critical', 'High', 'Medium', 'Low'])],
        ]);

        $issue->update($validated + [
            'resolved_at' => in_array($validated['status'], ['Fixed', 'Rechecked'], true) ? now() : null,
        ]);

        return redirect()
            ->route('backend_Media_Speed_Health_Index')
            ->with('success_message', 'Media issue status updated.');
    }

    public function approveCleanup(PsfmMediaAuditIssue $issue)
    {
        if ($issue->issue_type !== 'Duplicate File') {
            return redirect()
                ->route('backend_Media_Speed_Health_Index')
                ->with('error_message', 'Cleanup approval is only available for duplicate file review items.');
        }

        $issue->update([
            'status' => 'In Review',
            'recheck_status' => 'Needs Approval',
            'approval_required' => true,
            'recommended_fix' => trim(($issue->recommended_fix ?: '') . "\nApproved for controlled cleanup review. File removal is still manual and backup-first."),
        ]);

        return redirect()
            ->route('backend_Media_Speed_Health_Index', ['issue_type' => 'Duplicate File'])
            ->with('success_message', 'Duplicate cleanup marked approved for controlled review. No file was deleted automatically.');
    }

    public function rejectCleanup(PsfmMediaAuditIssue $issue)
    {
        $issue->update([
            'status' => 'Rejected',
            'recheck_status' => 'Rejected',
            'approval_required' => false,
        ]);

        return redirect()
            ->route('backend_Media_Speed_Health_Index')
            ->with('success_message', 'Cleanup recommendation rejected. No file was changed.');
    }

    private function summary(?PsfmMediaAuditRun $run): array
    {
        if (!$run) {
            return [
                'slow_pages_detected' => 0,
                'speed_improvements_completed' => 0,
                'missing_images_found' => 0,
                'missing_images_fixed' => 0,
                'duplicate_files_found' => 0,
                'duplicate_files_pending_approval' => 0,
                'unused_assets_found' => 0,
                'orphan_assets_found' => 0,
                'hidden_useful_assets_found' => 0,
                'media_cleanup_candidates_pending_approval' => 0,
                'large_assets_found' => 0,
                'remaining_critical_issues' => 0,
            ];
        }

        return array_merge($run->summary ?: [], [
            'large_assets_found' => $run->large_assets_found,
            'issues_found' => $run->issues_found,
            'assets_checked' => $run->assets_checked,
            'pages_checked' => $run->pages_checked,
        ]);
    }

    private function assetSummary(): array
    {
        if (!Schema::hasTable('psfm_media_assets')) {
            return [
                'total_assets' => 0,
                'optimized_assets' => 0,
                'duplicate_assets' => 0,
                'large_assets' => 0,
            ];
        }

        return [
            'total_assets' => PsfmMediaAsset::count(),
            'optimized_assets' => PsfmMediaAsset::where('optimization_status', 'webp_variant_ready')->count(),
            'duplicate_assets' => PsfmMediaAsset::where('duplicate_status', 'exact_duplicate')->count(),
            'large_assets' => PsfmMediaAsset::where('file_size', '>=', 450000)->count(),
        ];
    }
}
