@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="pb-3 mb-3 border-bottom d-lg-flex align-items-center justify-content-between gap-3">
            <div>
                <span class="text-uppercase text-muted small fw-bold">PSFM Brand Protection</span>
                <h1 class="mb-1 h2 fw-bold">Copyright Monitor</h1>
                <p class="text-muted mb-0">Monitor potentially copied website wording, headings, CTAs, service descriptions, and layout flow. Findings are operational similarity signals only, not formal determinations.</p>
            </div>
            <form action="{{ route('backend_Copyright_Monitor_Run') }}" method="POST" class="d-flex flex-wrap gap-2 mt-3 mt-lg-0">
                @csrf
                <input type="url" name="target_url" class="form-control" style="min-width: 280px" placeholder="Optional review URL">
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-shield-halved me-2"></i>Run Scan
                </button>
            </form>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h5 mb-0">Configuration Readiness</h2>
                    <small class="text-muted">Server-side only. API keys are checked in PHP configuration and are never displayed in admin, Blade, or JavaScript.</small>
                </div>
                <span class="badge bg-light text-dark border">Operational review workflow</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <span class="text-muted small d-block">OpenAI analysis</span>
                        <strong class="d-block">{{ $configuration['openai_configured'] ? 'Configured' : 'Rules-based fallback' }}</strong>
                        <small class="text-muted">Uses OPENAI_API_KEY from server env only.</small>
                    </div>
                    <div class="col-md-3">
                        <span class="text-muted small d-block">Search provider</span>
                        <strong class="d-block">{{ $configuration['search_provider'] === 'disabled' ? 'Disabled' : ucfirst($configuration['search_provider']) }}</strong>
                        <small class="text-muted">
                            @if ($configuration['search_provider'] === 'disabled')
                                Manual URL checks remain available.
                            @elseif ($configuration['search_configured'] && $configuration['google_cse_configured'])
                                Provider key configured server-side.
                            @else
                                Provider configuration needs attention.
                            @endif
                        </small>
                    </div>
                    <div class="col-md-3">
                        <span class="text-muted small d-block">Source URLs</span>
                        <strong class="d-block">{{ count($configuration['source_urls']) }} configured</strong>
                        <small class="text-muted">{{ implode(', ', array_slice($configuration['source_urls'], 0, 2)) }}</small>
                    </div>
                    <div class="col-md-3">
                        <span class="text-muted small d-block">Admin alert email</span>
                        <strong class="d-block">{{ $configuration['admin_email_configured'] ? 'Configured' : 'Missing' }}</strong>
                        <small class="text-muted">{{ $configuration['admin_email_configured'] ? $configuration['admin_email'] : 'Add COPYRIGHT_MONITOR_ADMIN_EMAIL.' }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100"><div class="card-body"><span class="text-muted">Total Results</span><strong class="h3 d-block">{{ $summary['total'] }}</strong></div></div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100"><div class="card-body"><span class="text-muted">New</span><strong class="h3 d-block">{{ $summary['new'] }}</strong></div></div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100"><div class="card-body"><span class="text-muted">High Similarity</span><strong class="h3 d-block">{{ $summary['high_risk'] }}</strong></div></div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100"><div class="card-body"><span class="text-muted">Action Needed</span><strong class="h3 d-block">{{ $summary['action_needed'] }}</strong></div></div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h5 mb-0">Monitoring Results</h2>
                    <small class="text-muted">High risk starts at 75% similarity.</small>
                </div>
                @php
                    $filters = [
                        'all' => 'All',
                        'new' => 'New',
                        'high_risk' => 'High Similarity',
                        'likely_copy' => 'Potential Match',
                        'reviewed' => 'Reviewed',
                        'ignored' => 'Ignored',
                    ];
                @endphp
                <div class="btn-group flex-wrap" role="group" aria-label="Copyright monitor filters">
                    @foreach ($filters as $key => $label)
                        <a class="btn btn-sm {{ $filter === $key ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('backend_Copyright_Monitor_Index', ['filter' => $key]) }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 copyright-monitor-table">
                    <thead>
                        <tr>
                            <th>Review Website URL</th>
                            <th>Score</th>
                            <th>Signal</th>
                            <th>Matched Content Preview</th>
                            <th>Recommended Action</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $result)
                            @php
                                $riskTone = match ($result->risk_level) {
                                    'likely_copy' => 'danger',
                                    'high_similarity' => 'warning',
                                    'medium_similarity' => 'info',
                                    'low_similarity' => 'secondary',
                                    default => 'success',
                                };
                                $riskLabel = match ($result->risk_level) {
                                    'likely_copy' => 'potential match',
                                    'high_similarity' => 'high similarity',
                                    'medium_similarity' => 'medium similarity',
                                    'low_similarity' => 'low similarity',
                                    default => 'safe',
                                };
                                $preview = collect($result->matched_content ?? [])->map(function ($item) {
                                    return is_array($item) ? ($item['target'] ?? $item['source'] ?? '') : $item;
                                })->filter()->first() ?: 'No direct text preview stored.';
                            @endphp
                            <tr>
                                <td style="min-width: 260px">
                                    <a href="{{ $result->target_url }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit($result->target_url, 70) }}</a>
                                    <span class="d-block small text-muted">Source: {{ \Illuminate\Support\Str::limit($result->source_url, 60) }}</span>
                                </td>
                                <td><strong>{{ $result->similarity_score }}%</strong></td>
                                <td><span class="badge bg-{{ $riskTone }}">{{ $riskLabel }}</span></td>
                                <td style="min-width: 260px">{{ \Illuminate\Support\Str::limit($preview, 140) }}</td>
                                <td style="min-width: 260px">{{ \Illuminate\Support\Str::limit($result->recommended_action, 140) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ str_replace('_', ' ', $result->status) }}</span></td>
                                <td class="small text-muted">{{ optional($result->created_at)->format('Y-m-d H:i') }}</td>
                                <td style="min-width: 260px">
                                    <div class="d-flex flex-wrap gap-1">
                                        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#copyrightResult{{ $result->id }}">Detail</button>
                                        @foreach (['reviewed' => 'Mark Reviewed', 'ignored' => 'Ignore', 'action_needed' => 'Mark Action Needed'] as $status => $label)
                                            <form action="{{ route('backend_Copyright_Monitor_Status', $result) }}" method="POST" class="mb-0">
                                                @csrf
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <input type="hidden" name="filter" value="{{ $filter }}">
                                                <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $label }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">No monitoring results yet. Run a scan or save a result through the protected backend API.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($results->hasPages())
                <div class="card-footer bg-white">{{ $results->links() }}</div>
            @endif
        </div>

        @foreach ($results as $result)
            @php
                $detailSignalLabel = match ($result->risk_level) {
                    'likely_copy' => 'potential match',
                    'high_similarity' => 'high similarity',
                    'medium_similarity' => 'medium similarity',
                    'low_similarity' => 'low similarity',
                    default => 'safe',
                };
            @endphp
            <div class="modal fade" id="copyrightResult{{ $result->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h2 class="modal-title h5">Copyright Monitor Detail</h2>
                                <small class="text-muted">{{ $result->target_url }}</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4"><strong>Similarity:</strong> {{ $result->similarity_score }}%</div>
                                <div class="col-md-4"><strong>Signal:</strong> {{ $detailSignalLabel }}</div>
                                <div class="col-md-4"><strong>Status:</strong> {{ str_replace('_', ' ', $result->status) }}</div>
                            </div>
                            <h3 class="h6">Matched Content</h3>
                            <div class="border rounded p-3 mb-3 bg-light">
                                @forelse (($result->matched_content ?? []) as $match)
                                    @if (is_array($match))
                                        <p class="mb-2"><strong>Source:</strong> {{ $match['source'] ?? '' }}<br><strong>Target:</strong> {{ $match['target'] ?? '' }}</p>
                                    @else
                                        <p class="mb-2">{{ $match }}</p>
                                    @endif
                                @empty
                                    <p class="text-muted mb-0">No direct content match stored.</p>
                                @endforelse
                            </div>
                            <h3 class="h6">Matched Headings</h3>
                            <div class="border rounded p-3 mb-3">
                                @forelse (($result->matched_headings ?? []) as $match)
                                    <p class="mb-2">{{ is_array($match) ? (($match['source'] ?? '') . ' / ' . ($match['target'] ?? '')) : $match }}</p>
                                @empty
                                    <p class="text-muted mb-0">No matched headings stored.</p>
                                @endforelse
                            </div>
                            <h3 class="h6">Layout Notes</h3>
                            <p class="border rounded p-3">{{ $result->matched_layout_notes ?: 'No layout notes stored.' }}</p>
                            <h3 class="h6">Recommended Action</h3>
                            <p class="border rounded p-3 mb-0">{{ $result->recommended_action ?: 'Review this result manually.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <style>
        @media (max-width: 767.98px) {
            .copyright-monitor-table {
                min-width: 1180px;
            }
        }
    </style>
@endsection
