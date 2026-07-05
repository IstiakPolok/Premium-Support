@extends('backend.layouts.master')

@section('content')
    @php
        $mediaHealthAdmin = Auth::guard('admin')->user();
        $canScanMediaHealth = \App\Support\AdminPermissions::can($mediaHealthAdmin, 'media_speed.scan');
        $canOptimizeMediaHealth = \App\Support\AdminPermissions::can($mediaHealthAdmin, 'media_speed.optimize');
        $canExportMediaHealth = \App\Support\AdminPermissions::can($mediaHealthAdmin, 'media_speed.export');
        $canManageMediaHealth = \App\Support\AdminPermissions::can($mediaHealthAdmin, 'media_speed.manage');
        $canCleanupMediaHealth = \App\Support\AdminPermissions::can($mediaHealthAdmin, 'media_speed.cleanup');
    @endphp
    <section class="p-2 p-lg-4 container-fluid">
        <div class="pb-3 mb-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="mb-1 h2 fw-bold">Media & Speed Health</h1>
                <p class="text-muted mb-0">
                    Continuous PSFM image governance, speed risk review, duplicate prevention, and approval-first cleanup.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if ($canScanMediaHealth)
                    <form method="POST" action="{{ route('backend_Media_Speed_Health_Speed_Scan') }}">@csrf
                        <button class="btn btn-primary"><i class="fa-solid fa-gauge-high me-1"></i>Run Speed Scan</button>
                    </form>
                    <form method="POST" action="{{ route('backend_Media_Speed_Health_Missing_Scan') }}">@csrf
                        <button class="btn btn-outline-danger"><i class="fa-solid fa-image me-1"></i>Scan Missing Images</button>
                    </form>
                    <form method="POST" action="{{ route('backend_Media_Speed_Health_Duplicates') }}">@csrf
                        <button class="btn btn-outline-dark"><i class="fa-solid fa-clone me-1"></i>Find Duplicate Files</button>
                    </form>
                @endif
                @if ($canOptimizeMediaHealth)
                    <form method="POST" action="{{ route('backend_Media_Speed_Health_Optimize') }}">@csrf
                        <button class="btn btn-outline-success"><i class="fa-solid fa-wand-magic-sparkles me-1"></i>Optimize Images</button>
                    </form>
                @endif
                @if ($canExportMediaHealth)
                    <a href="{{ route('backend_Media_Speed_Health_Export') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-file-export me-1"></i>Export Media Report
                    </a>
                @endif
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ([
                'Slow Pages Detected' => $summary['slow_pages_detected'] ?? 0,
                'Missing Images Found' => $summary['missing_images_found'] ?? 0,
                'Duplicate Files Found' => $summary['duplicate_files_found'] ?? 0,
                'Large Assets Found' => $summary['large_assets_found'] ?? 0,
                'Hidden Useful Files' => $summary['hidden_useful_assets_found'] ?? 0,
                'Cleanup Review Items' => $summary['media_cleanup_candidates_pending_approval'] ?? 0,
                'Assets Checked' => $summary['assets_checked'] ?? 0,
            ] as $label => $value)
                <div class="col-6 col-xl-2">
                    <div class="admin-mini-metric h-100">
                        <span>{{ $label }}</span>
                        <strong>{{ number_format((int) $value) }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Weekly Executive Report Inputs</h2>
                    <small class="text-muted">Latest scan metrics ready for Notion/Coupler/reporting export when integrations are configured.</small>
                </div>
                <span class="badge bg-light text-dark border">
                    Latest run: {{ $latestRun?->finished_at?->diffForHumans() ?? 'No scan yet' }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ([
                        'Speed improvements completed' => $summary['speed_improvements_completed'] ?? 0,
                        'Missing images fixed' => $summary['missing_images_fixed'] ?? 0,
                        'Duplicate files pending approval' => $summary['duplicate_files_pending_approval'] ?? 0,
                        'Unused assets found' => $summary['unused_assets_found'] ?? 0,
                        'Orphan assets found' => $summary['orphan_assets_found'] ?? 0,
                        'Remaining critical issues' => $summary['remaining_critical_issues'] ?? 0,
                    ] as $label => $value)
                        <div class="col-md-6 col-xl">
                            <div class="border rounded-3 p-3 h-100">
                                <span class="small text-muted">{{ $label }}</span>
                                <strong class="d-block h4 mb-0">{{ number_format((int) $value) }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Media Library Inventory</h2>
                    <small class="text-muted">Admin-visible asset governance using the existing PSFM media inventory. No files are deleted or replaced from this view.</small>
                </div>
                <span class="badge bg-light text-dark border">
                    {{ number_format((int) ($assetSummary['total_assets'] ?? 0)) }} asset(s) indexed
                </span>
            </div>
            <div class="card-body border-bottom">
                <div class="row g-3 mb-3">
                    @foreach ([
                        'Indexed Assets' => $assetSummary['total_assets'] ?? 0,
                        'Optimized Assets' => $assetSummary['optimized_assets'] ?? 0,
                        'Duplicate Assets' => $assetSummary['duplicate_assets'] ?? 0,
                        'Large Assets' => $assetSummary['large_assets'] ?? 0,
                    ] as $label => $value)
                        <div class="col-6 col-xl-3">
                            <div class="border rounded-3 p-3 h-100">
                                <span class="small text-muted">{{ $label }}</span>
                                <strong class="d-block h4 mb-0">{{ number_format((int) $value) }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small" for="asset_search">Asset Search</label>
                        <input type="search" id="asset_search" name="asset_search" value="{{ $assetFilters['asset_search'] ?? '' }}" class="form-control" placeholder="File name, path, category, source">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small" for="asset_type">Type</label>
                        <select id="asset_type" name="asset_type" class="form-select">
                            <option value="">All</option>
                            @foreach (['image' => 'Image'] as $value => $label)
                                <option value="{{ $value }}" @selected(($assetFilters['asset_type'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small" for="optimization_status">Optimization</label>
                        <select id="optimization_status" name="optimization_status" class="form-select">
                            <option value="">All</option>
                            @foreach (['not_reviewed', 'webp_variant_ready', 'needs_server_webp_support', 'optimization_failed', 'responsive_variant'] as $status)
                                <option value="{{ $status }}" @selected(($assetFilters['optimization_status'] ?? '') === $status)>{{ \Illuminate\Support\Str::headline($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small" for="duplicate_status">Duplicate</label>
                        <select id="duplicate_status" name="duplicate_status" class="form-select">
                            <option value="">All</option>
                            @foreach (['unique', 'exact_duplicate'] as $status)
                                <option value="{{ $status }}" @selected(($assetFilters['duplicate_status'] ?? '') === $status)>{{ \Illuminate\Support\Str::headline($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small" for="asset_scope">Operational Use</label>
                        <select id="asset_scope" name="asset_scope" class="form-select">
                            <option value="">All Uses</option>
                            @foreach ([
                                'public_facing' => 'Public-facing',
                                'admin_only' => 'Admin-only',
                                'service_page' => 'Service page',
                                'blog' => 'Blog',
                                'seo_critical' => 'SEO-critical',
                                'unused' => 'Unused',
                                'duplicate' => 'Duplicate',
                                'large' => 'Large',
                                'missing_images' => 'Missing image',
                            ] as $scope => $label)
                                <option value="{{ $scope }}" @selected(($assetFilters['asset_scope'] ?? '') === $scope)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-dark">Filter Assets</button>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Asset</th>
                            <th>Size / Dimensions</th>
                            <th>Governance</th>
                            <th>Usage</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $asset)
                            <tr>
                                <td style="min-width:260px">
                                    <strong class="d-block text-break">{{ $asset->file_name }}</strong>
                                    <div class="small text-muted text-break">{{ $asset->file_path }}</div>
                                    @if ($asset->service_category)
                                        <span class="badge bg-light text-dark border">{{ $asset->service_category }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ number_format(((int) $asset->file_size) / 1024, 1) }} KB</strong>
                                    <div class="small text-muted">
                                        {{ $asset->width && $asset->height ? $asset->width . ' x ' . $asset->height : 'Dimensions pending' }}
                                    </div>
                                    <div class="small text-muted">{{ strtoupper((string) $asset->extension) ?: 'File' }}</div>
                                </td>
                                <td style="min-width:190px">
                                    <span class="badge bg-{{ $asset->optimization_status === 'webp_variant_ready' ? 'success' : 'light text-dark border' }}">
                                        {{ \Illuminate\Support\Str::headline($asset->optimization_status) }}
                                    </span>
                                    <span class="badge bg-{{ $asset->duplicate_status === 'exact_duplicate' ? 'warning text-dark' : 'success' }}">
                                        {{ \Illuminate\Support\Str::headline($asset->duplicate_status) }}
                                    </span>
                                    <span class="badge bg-light text-dark border">
                                        {{ (int) ($asset->usages_count ?? 0) > 0 ? 'Confirm before replace' : 'Confirm before cleanup' }}
                                    </span>
                                    <div class="small text-muted mt-1">Source: {{ $asset->upload_source ?: 'Inventory scan' }}</div>
                                </td>
                                <td>
                                    <strong>{{ number_format((int) ($asset->usages_count ?? 0)) }}</strong>
                                    <span class="small text-muted">usage(s)</span>
                                    <div class="small text-muted">Last seen: {{ $asset->last_seen_at?->diffForHumans() ?? 'Pending scan' }}</div>
                                </td>
                                <td style="min-width:170px">
                                    @if ($asset->file_path)
                                        <a class="btn btn-sm btn-outline-secondary mb-1" href="{{ asset($asset->file_path) }}" target="_blank" rel="noopener noreferrer">
                                            View Asset
                                        </a>
                                    @endif
                                    <div>
                                        <span class="badge bg-{{ (int) ($asset->issues_count ?? 0) > 0 ? 'warning text-dark' : 'light text-dark border' }}">
                                            {{ number_format((int) ($asset->issues_count ?? 0)) }} issue(s)
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    No media assets are indexed yet. Run a media scan to populate the library.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white media-health-pagination">
                {{ $assets->links() }}
            </div>
        </div>

        <form method="GET" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label small">Issue Type</label>
                        <select name="issue_type" class="form-select">
                            <option value="">All</option>
                            @foreach (['Speed', 'Missing Image', 'Broken Image', 'Duplicate File', 'Large Asset', 'Alt Text', 'Unused Asset', 'Orphan Asset', 'Hidden Useful Asset', 'Lazy Loading', 'Layout Shift'] as $type)
                                <option value="{{ $type }}" @selected(($filters['issue_type'] ?? '') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All</option>
                            @foreach (\App\Models\PsfmMediaAuditIssue::STATUSES as $status)
                                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="">All</option>
                            @foreach (['Critical', 'High', 'Medium', 'Low'] as $priority)
                                <option value="{{ $priority }}" @selected(($filters['priority'] ?? '') === $priority)>{{ $priority }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Duplicate Risk</label>
                        <select name="duplicate_risk" class="form-select">
                            <option value="">All</option>
                            @foreach (['High', 'Medium', 'Low'] as $risk)
                                <option value="{{ $risk }}" @selected(($filters['duplicate_risk'] ?? '') === $risk)>{{ $risk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Search</label>
                        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Page, section, problem, fix">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Use / Risk</label>
                        <select name="issue_scope" class="form-select">
                            <option value="">All Risks</option>
                            @foreach ([
                                'public_facing' => 'Public-facing',
                                'admin_only' => 'Admin-only',
                                'service_page' => 'Service page',
                                'blog' => 'Blog',
                                'seo_critical' => 'SEO-critical',
                                'unused' => 'Unused',
                                'duplicate' => 'Duplicate',
                                'large' => 'Large',
                                'missing_images' => 'Missing image',
                            ] as $scope => $label)
                                <option value="{{ $scope }}" @selected(($filters['issue_scope'] ?? '') === $scope)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button class="btn btn-dark">Filter</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Speed & Image Issues</h2>
                <small class="text-muted">No issue is deleted automatically. Cleanup, quarantine, reconnection, and replacements stay review-first.</small>
            </div>
            <div class="table-responsive media-health-table-wrap">
                <table class="table align-middle mb-0 media-health-issues-table">
                    <thead class="table-light">
                        <tr>
                            <th class="media-health-page-col">Page / Section</th>
                            <th class="media-health-issue-col">Issue</th>
                            <th class="media-health-impact-col">Impact</th>
                            <th class="media-health-fix-col">Recommended Fix</th>
                            <th class="media-health-reuse-col">Reuse / Approval</th>
                            <th class="media-health-status-col">Status</th>
                            <th class="media-health-actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($issues as $issue)
                            <tr>
                                <td class="media-health-page-col">
                                    <strong>{{ $issue->affected_section ?: 'Website' }}</strong>
                                    <div class="small text-muted text-break">{{ $issue->page_url ?: 'Internal media asset' }}</div>
                                </td>
                                <td class="media-health-issue-col">
                                    <span class="badge bg-dark media-health-issue-badge">{{ $issue->issue_type }}</span>
                                    <div class="small text-muted mt-1">{{ $issue->current_problem }}</div>
                                    <span class="badge media-health-issue-badge {{ $issue->priority === 'High' || $issue->priority === 'Critical' ? 'bg-danger' : 'bg-light text-dark border' }}">{{ $issue->priority }}</span>
                                </td>
                                <td class="small media-health-impact-col">
                                    <strong>Business:</strong> {{ $issue->business_impact }}<br>
                                    <strong>SEO:</strong> {{ $issue->seo_impact }}
                                </td>
                                <td class="small media-health-fix-col">{{ $issue->recommended_fix }}</td>
                                <td class="small media-health-reuse-col">
                                    <strong>Reuse:</strong> {{ $issue->existing_asset_to_reuse ?: 'Review required' }}<br>
                                    <strong>New Asset:</strong> {{ $issue->new_asset_needed ? 'Yes' : 'No' }}<br>
                                    <strong>Duplicate Risk:</strong> {{ $issue->duplicate_risk }}<br>
                                    <strong>Approval:</strong> {{ $issue->approval_required ? 'Yes' : 'No' }}<br>
                                    <span class="badge bg-light text-dark border">Approval-only cleanup</span>
                                </td>
                                <td class="media-health-status-col">
                                    @if ($canManageMediaHealth)
                                        <form method="POST" action="{{ route('backend_Media_Speed_Health_Issue_Update', $issue) }}" class="d-grid gap-2">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm">
                                                @foreach (\App\Models\PsfmMediaAuditIssue::STATUSES as $status)
                                                    <option value="{{ $status }}" @selected($issue->status === $status)>{{ $status }}</option>
                                                @endforeach
                                            </select>
                                            <select name="recheck_status" class="form-select form-select-sm">
                                                @foreach (\App\Models\PsfmMediaAuditIssue::STATUSES as $status)
                                                    <option value="{{ $status }}" @selected($issue->recheck_status === $status)>{{ $status }}</option>
                                                @endforeach
                                            </select>
                                            <select name="priority" class="form-select form-select-sm">
                                                @foreach (['Critical', 'High', 'Medium', 'Low'] as $priority)
                                                    <option value="{{ $priority }}" @selected($issue->priority === $priority)>{{ $priority }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-sm btn-outline-primary">Save</button>
                                        </form>
                                    @else
                                        <div class="d-flex flex-column gap-1 small">
                                            <span><strong>Status:</strong> {{ $issue->status }}</span>
                                            <span><strong>Recheck:</strong> {{ $issue->recheck_status }}</span>
                                            <span><strong>Priority:</strong> {{ $issue->priority }}</span>
                                            <span class="badge bg-light text-dark border">Manage permission required</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="media-health-actions-col">
                                    <div class="media-health-action-stack">
                                    @if ($issue->asset)
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ asset($issue->asset->file_path) }}" target="_blank" rel="noopener noreferrer">
                                            View Image Usage
                                        </a>
                                    @endif
                                    @if ($issue->issue_type === 'Duplicate File')
                                        @if ($canCleanupMediaHealth)
                                            <form method="POST" action="{{ route('backend_Media_Speed_Health_Approve_Cleanup', $issue) }}" onsubmit="return confirm('Approve this duplicate for controlled cleanup review? No file will be deleted automatically.');">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-success">Approve Cleanup</button>
                                            </form>
                                            <form method="POST" action="{{ route('backend_Media_Speed_Health_Reject_Cleanup', $issue) }}" onsubmit="return confirm('Reject this cleanup recommendation?');">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger">Reject Cleanup</button>
                                            </form>
                                        @else
                                            <span class="badge bg-light text-dark border">Cleanup approval permission required</span>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-dark border">Reuse / Replace via source module</span>
                                    @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">No media or speed issues recorded yet. Run a scan to create the first report.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white media-health-pagination">
                {{ $issues->links() }}
            </div>
        </div>
    </section>
@endsection
