@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="pb-3 mb-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="mb-1 h2 fw-bold">Multi-Site Control Center</h1>
                <p class="text-muted mb-0">
                    Monitor PSFM Saudi corporate, PSFM Saudi on-demand, and PSFM Bangladesh from one admin panel.
                </p>
            </div>
            <a href="{{ route('backend_Leads_Index') }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-filter-circle-dollar me-2"></i>CRM Leads
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-monitoring-summary">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Monitoring Summary</h2>
                    <small class="text-muted">Three-domain health, lead intake, and reporting separation at a glance.</small>
                </div>
                <span class="badge bg-dark">External sites stay separate</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ([
                        'Total Sites' => $monitoringSummary['total_sites'] ?? 0,
                        'Healthy Sites' => $monitoringSummary['healthy_sites'] ?? 0,
                        'Review Needed' => $monitoringSummary['review_sites'] ?? 0,
                        'Leads Today' => $monitoringSummary['leads_today'] ?? 0,
                        'Total Leads' => $monitoringSummary['total_leads'] ?? 0,
                    ] as $label => $value)
                        <div class="col-6 col-lg">
                            <div class="admin-mini-metric">
                                <span>{{ $label }}</span>
                                <strong>{{ number_format((int) $value) }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-3">
            @foreach ($sites as $site)
                @php
                    $check = $site->latestCheck;
                    $leads = $leadCounts[$site->domain] ?? ['total' => 0, 'today' => 0];
                    $healthy = $check && $check->homepage_ok && $check->robots_ok && $check->sitemap_ok;
                    $statusTone = $healthy ? 'success' : ($check ? 'warning' : 'secondary');
                @endphp
                <div class="col-12 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <span class="badge bg-light text-dark border mb-2">{{ $site->site_type }}</span>
                                    <h2 class="h5 mb-1">{{ $site->label }}</h2>
                                    <a href="{{ $site->canonical_url }}" target="_blank" rel="noopener noreferrer" class="small">
                                        {{ $site->domain }}
                                    </a>
                                </div>
                                <span class="badge bg-{{ $statusTone }}">
                                    {{ $check ? ($healthy ? 'Healthy' : 'Review') : 'Not Checked' }}
                                </span>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="border rounded-3 p-2 h-100">
                                        <span class="small text-muted">Leads Today</span>
                                        <strong class="d-block h5 mb-0">{{ number_format($leads['today']) }}</strong>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded-3 p-2 h-100">
                                        <span class="small text-muted">Total Leads</span>
                                        <strong class="d-block h5 mb-0">{{ number_format($leads['total']) }}</strong>
                                    </div>
                                </div>
                            </div>

                            <dl class="row small mb-3">
                                <dt class="col-5 text-muted">Homepage</dt>
                                <dd class="col-7 mb-1">{{ $check?->http_status ?? 'Not checked' }}</dd>
                                <dt class="col-5 text-muted">Robots</dt>
                                <dd class="col-7 mb-1">{{ $check?->robots_status ?? 'Not checked' }}</dd>
                                <dt class="col-5 text-muted">Sitemap</dt>
                                <dd class="col-7 mb-1">{{ $check?->sitemap_status ?? 'Not checked' }}</dd>
                                <dt class="col-5 text-muted">GA4</dt>
                                <dd class="col-7 mb-1">{{ $site->ga4_id ?: 'Not set' }}</dd>
                                <dt class="col-5 text-muted">GTM</dt>
                                <dd class="col-7 mb-1">{{ $site->gtm_id ?: 'Disabled / staged' }}</dd>
                            </dl>

                            <div class="small text-muted mt-auto">
                                Last checked:
                                {{ $check?->checked_at ? $check->checked_at->diffForHumans() : 'Waiting for first check' }}
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="{{ route('backend_Multi_Site_Show', $site) }}" class="btn btn-sm btn-primary">
                                    Open Site
                                </a>
                                <a href="{{ route('backend_Leads_Index', ['domain_source' => $site->domain]) }}" class="btn btn-sm btn-outline-secondary">
                                    View Leads
                                </a>
                                @if (\App\Support\AdminPermissions::can(Auth::guard('admin')->user(), 'multi_site.health_check'))
                                    <form method="POST" action="{{ route('backend_Multi_Site_Check', $site) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            Run Check
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3 mt-1">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Measurement Governance</h2>
                        <small class="text-muted">Expected and detected GA/GTM values remain separated per domain.</small>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 admin-governance-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Site</th>
                                    <th>GA4</th>
                                    <th>GTM</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($measurementGovernance as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item['label'] }}</strong>
                                            <div class="small text-muted">{{ $item['domain'] }}</div>
                                        </td>
                                        <td class="small">
                                            Expected: {{ $item['ga_expected'] }}<br>
                                            Detected: {{ $item['ga_detected'] }}
                                        </td>
                                        <td class="small">
                                            Expected: {{ $item['gtm_expected'] }}<br>
                                            Detected: {{ $item['gtm_detected'] }}
                                        </td>
                                        <td><span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Recommended Next Actions</h2>
                        <small class="text-muted">Smart operations guidance for site monitoring and analytics control.</small>
                    </div>
                    <div class="card-body">
                        <div class="admin-smart-option-list">
                            @foreach ($recommendedActions as $action)
                                <div class="admin-smart-option">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong>{{ $action['title'] }}</strong>
                                        <span class="badge {{ $action['priority'] === 'High' ? 'bg-danger' : ($action['priority'] === 'Medium' ? 'bg-warning text-dark' : 'bg-light text-dark border') }}">
                                            {{ $action['priority'] }}
                                        </span>
                                    </div>
                                    <p class="small text-muted mb-0">{{ $action['detail'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
