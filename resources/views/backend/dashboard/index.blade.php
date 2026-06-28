@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        @php
            $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
            $canAdminOpen = fn (?string $permission): bool => \App\Support\AdminPermissions::can($currentAdmin, $permission);
            $dashboardQuickActions = [
                [
                    'label' => 'ERP Operations',
                    'detail' => 'Workforce, vendors, payroll, compliance',
                    'icon' => 'fa-chart-pie',
                    'route' => 'backend_Erp_Dashboard',
                    'permission' => 'erp_dashboard.view',
                    'tone' => 'danger',
                ],
                [
                    'label' => 'AI Automation Center',
                    'detail' => 'Lead triage, SEO, backlinks, campaigns',
                    'icon' => 'fa-bolt',
                    'route' => 'backend_Automation_Center_Index',
                    'permission' => 'automation_center.view',
                    'tone' => 'danger',
                ],
                [
                    'label' => 'CRM Leads',
                    'detail' => 'Review genuine client enquiries',
                    'icon' => 'fa-filter-circle-dollar',
                    'route' => 'backend_Leads_Index',
                    'permission' => 'leads.view',
                    'tone' => 'primary',
                ],
                [
                    'label' => 'Multi-Site Control',
                    'detail' => 'Premium, PSFM-SA, PSFMBD health',
                    'icon' => 'fa-globe',
                    'route' => 'backend_Multi_Site_Index',
                    'permission' => 'multi_site.view',
                    'tone' => 'success',
                ],
                [
                    'label' => 'Media & Speed Health',
                    'detail' => 'Images, duplicates, mobile speed',
                    'icon' => 'fa-images',
                    'route' => 'backend_Media_Speed_Health_Index',
                    'permission' => 'media_speed.view',
                    'tone' => 'danger',
                ],
                [
                    'label' => 'SEO Automation',
                    'detail' => 'English, Arabic, sitemap review',
                    'icon' => 'fa-magnifying-glass-chart',
                    'route' => 'backend_Seo_Automation_Index',
                    'permission' => 'seo_automation.view',
                    'tone' => 'warning',
                ],
            ];
            $visibleQuickActions = collect($dashboardQuickActions)
                ->filter(fn ($action) => \Illuminate\Support\Facades\Route::has($action['route']) && $canAdminOpen($action['permission']))
                ->values();
        @endphp

        <div class="admin-command-hero mb-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-xl-7">
                    <div class="admin-command-copy h-100">
                        <span class="admin-eyebrow">PSFM Admin Command Center</span>
                        <h1 class="mb-2">Premium operations dashboard</h1>
                        <p class="mb-0">
                            One control surface for Saudi facility management enquiries, service requests, HR pipeline,
                            SEO health, AI assistance, email delivery, and multi-site monitoring.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            @foreach ($visibleQuickActions->take(3) as $action)
                                <a href="{{ route($action['route']) }}" class="btn btn-light btn-sm admin-hero-action">
                                    <i class="fa-solid {{ $action['icon'] }} me-1"></i>{{ $action['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-xl-5">
                    <div class="admin-command-panel h-100">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <div>
                                <span class="small text-uppercase">Today</span>
                                <strong>{{ now(config('app.timezone', 'Asia/Riyadh'))->format('d M Y') }}</strong>
                            </div>
                            <span class="admin-command-badge">
                                <i class="fa-solid fa-shield-halved me-1"></i> Review-first automation
                            </span>
                        </div>
                        <div class="admin-command-metrics">
                            <div>
                                <span>Pending follow-ups</span>
                                <strong>{{ number_format((int) ($followUpTotal ?? 0)) }}</strong>
                            </div>
                            <div>
                                <span>Lead records</span>
                                <strong>{{ number_format((int) data_get($leadStats ?? [], 'total', 0)) }}</strong>
                            </div>
                            <div>
                                <span>Email warnings</span>
                                <strong>{{ number_format((int) ($emailFailureCount ?? 0)) }}</strong>
                            </div>
                        </div>
                        <p class="small mb-0 mt-3">
                            AI recommendations remain internal until approved by management. No automatic outreach,
                            no unsafe backlink posting, and no public route changes from this dashboard.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($visibleQuickActions->isNotEmpty())
            <div class="row g-3 mb-4 admin-quick-action-grid">
                @foreach ($visibleQuickActions as $action)
                    <div class="col-md-6 col-xl-3">
                        <a href="{{ route($action['route']) }}" class="admin-quick-action-card text-decoration-none">
                            <span class="admin-quick-action-icon text-{{ $action['tone'] }}">
                                <i class="fa-solid {{ $action['icon'] }}"></i>
                            </span>
                            <span>
                                <strong>{{ $action['label'] }}</strong>
                                <small>{{ $action['detail'] }}</small>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4 admin-executive-reporting">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Facility Management ERP Analytics</h2>
                    <small class="text-muted">Workforce, vendor, client, revenue, request, and compliance indicators for PSFM operations.</small>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('backend_Erp_Dashboard'))
                    <a href="{{ route('backend_Erp_Dashboard') }}" class="btn btn-sm btn-outline-primary">
                        Open ERP Dashboard
                    </a>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ([
                        ['label' => 'Total Employees', 'value' => $erpMetrics['total_employees'] ?? 0, 'tone' => 'primary'],
                        ['label' => 'Active Employees', 'value' => $erpMetrics['active_employees'] ?? 0, 'tone' => 'success'],
                        ['label' => 'Total Vendors', 'value' => $erpMetrics['total_vendors'] ?? 0, 'tone' => 'primary'],
                        ['label' => 'Approved Vendors', 'value' => $erpMetrics['approved_vendors'] ?? 0, 'tone' => 'success'],
                        ['label' => 'Active Projects', 'value' => $erpMetrics['active_projects'] ?? 0, 'tone' => 'info'],
                        ['label' => 'Monthly Revenue', 'value' => 'SAR ' . number_format((float) ($erpMetrics['monthly_revenue'] ?? 0), 2), 'tone' => 'dark'],
                        ['label' => 'Open Requests', 'value' => $erpMetrics['open_requests'] ?? 0, 'tone' => 'warning'],
                        ['label' => 'Expiring Documents', 'value' => $erpMetrics['expiring_documents'] ?? 0, 'tone' => (($erpMetrics['expiring_documents'] ?? 0) > 0 ? 'danger' : 'success')],
                    ] as $metric)
                        <div class="col-sm-6 col-xl-3">
                            <a href="{{ route('backend_Erp_Dashboard') }}" class="admin-report-card text-decoration-none h-100">
                                <span class="badge bg-{{ $metric['tone'] }}">{{ $metric['label'] }}</span>
                                <strong>{{ is_numeric($metric['value']) ? number_format((int) $metric['value']) : $metric['value'] }}</strong>
                                <small>ERP management signal</small>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-executive-reporting">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Management AI Operations KPI Dashboard</h2>
                    <small class="text-muted">AI readiness, action queue, SEO drafts, lead follow-ups, email risk, site health, and connector readiness.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('backend_Automation_Center_Index') }}" class="btn btn-sm btn-outline-primary">
                        Open Automation Center
                    </a>
                    @if (\Illuminate\Support\Facades\Route::has('backend_Automation_Center_Report_View'))
                        <a href="{{ route('backend_Automation_Center_Report_View') }}" class="btn btn-sm btn-outline-danger">
                            Download Report
                        </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($aiOperationsKpis as $kpi)
                        <div class="col-sm-6 col-xl-3 col-xxl">
                            <a href="{{ $kpi['route'] }}" class="admin-report-card text-decoration-none h-100">
                                <span class="badge bg-{{ $kpi['tone'] }}">{{ $kpi['label'] }}</span>
                                <strong>{{ is_numeric($kpi['value']) ? number_format((int) $kpi['value']) : $kpi['value'] }}</strong>
                                <small>{{ $kpi['detail'] }}</small>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="alert alert-light border small mb-0 mt-3">
                    KPI guidance is review-only. This dashboard does not auto-send replies, publish SEO drafts, create backlinks, sync external tools, or change public site structure.
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-executive-reporting">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">QA Health</h2>
                    <small class="text-muted">Management readiness checks for admin buttons, SEO duplicate protection, and CRM workflow safety.</small>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="badge bg-{{ $qaHealth['tone'] ?? 'secondary' }}">{{ $qaHealth['status'] ?? 'Review' }}</span>
                    <span class="badge bg-light text-dark border">Score {{ (int) ($qaHealth['score'] ?? 0) }}%</span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($qaHealth['cards'] ?? [] as $check)
                        <div class="col-md-4">
                            <a href="{{ $check['route'] }}" class="admin-report-card text-decoration-none h-100">
                                <span class="badge bg-{{ $check['tone'] }}">{{ $check['label'] }}</span>
                                <strong>{{ $check['value'] }}</strong>
                                <small>{{ $check['detail'] }}</small>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="alert alert-light border small mb-0 mt-3">
                    Last QA health refresh: {{ $qaHealth['checked_at'] ?? 'Current request' }}. These checks are advisory and do not publish SEO drafts, send CRM replies, create backlinks, or change public site structure.
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-executive-reporting">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Executive Reporting Center</h2>
                    <small class="text-muted">Sales, site health, SEO, HR, and email signals for management review.</small>
                </div>
                <a href="{{ route('backend_Multi_Site_Index') }}" class="btn btn-sm btn-outline-primary">
                    Multi-Site Control
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($executiveReporting as $report)
                        <div class="col-xl-3 col-md-6">
                            <a href="{{ $report['route'] }}" class="admin-report-card text-decoration-none h-100">
                                <span class="badge bg-{{ $report['tone'] }}">{{ $report['label'] }}</span>
                                <strong>{{ number_format((int) $report['value']) }}</strong>
                                <small>{{ $report['detail'] }}</small>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Multi-Site Executive Snapshot</h2>
                            <small class="text-muted">Premium, PSFM-SA, and PSFMBD measurement and health summary.</small>
                        </div>
                        <span class="badge bg-dark">{{ number_format((int) ($multiSiteExecutive['total_sites'] ?? 0)) }} sites</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <div class="admin-mini-metric">
                                    <span>Healthy</span>
                                    <strong>{{ number_format((int) ($multiSiteExecutive['healthy_sites'] ?? 0)) }}</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="admin-mini-metric">
                                    <span>Review</span>
                                    <strong>{{ number_format((int) ($multiSiteExecutive['review_sites'] ?? 0)) }}</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="admin-mini-metric">
                                    <span>Leads Today</span>
                                    <strong>{{ number_format((int) ($multiSiteExecutive['leads_today'] ?? 0)) }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="admin-site-status-list">
                            @foreach ($multiSiteExecutive['sites'] ?? [] as $site)
                                <div class="admin-site-status-row">
                                    <div>
                                        <strong>{{ $site['label'] }}</strong>
                                        <span>{{ $site['domain'] }} | GA4 {{ $site['ga4'] }} | GTM {{ $site['gtm'] }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge admin-safe-badge bg-{{ $site['tone'] }}">{{ $site['status'] }}</span>
                                        <small>{{ $site['last_checked'] }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Smart Connector Roadmap</h2>
                        <small class="text-muted">Recommended future options. Advisory only until separately approved.</small>
                    </div>
                    <div class="card-body">
                        <div class="admin-smart-option-list">
                            @foreach ($smartConnectorRoadmap as $item)
                                <div class="admin-smart-option">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong>{{ $item['title'] }}</strong>
                                        <span class="badge bg-light text-dark border">{{ $item['value'] }}</span>
                                    </div>
                                    <p class="small text-muted mb-1">{{ $item['next_step'] }}</p>
                                    <small><strong>Guardrail:</strong> {{ $item['guardrail'] }}</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (isset($activeCareerOpenings) && $activeCareerOpenings < 1)
            <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h5 class="alert-heading mb-1">
                            <i class="fa-solid fa-briefcase me-2"></i>No active career openings
                        </h5>
                        <p class="mb-0">
                            The public job application form is disabled until at least one opening is published as Active.
                        </p>
                    </div>
                    <a href="{{ route('backend_Career_Create') }}" class="btn btn-sm btn-warning">
                        Add Active Opening
                    </a>
                </div>
            </div>
        @endif

        @if (!empty($followUpTotal) && $followUpTotal > 0)
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h5 class="alert-heading mb-1">
                            <i class="fa-solid fa-bell me-2"></i>You have pending leads requiring follow-up
                        </h5>
                        <p class="mb-0">
                            {{ $followUpTotal }} lead(s) have been pending for more than 24 hours.
                            Contacts: {{ $followUpCounts['contacts'] ?? 0 }},
                            Service Bookings: {{ $followUpCounts['service_bookings'] ?? 0 }},
                            Career Applications: {{ $followUpCounts['job_applications'] ?? 0 }}.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('backend_Contact_Index', ['follow_up' => 1]) }}" class="btn btn-sm btn-light">Contacts</a>
                        <a href="{{ route('backend_Service_Booking_Index', ['follow_up' => 1]) }}" class="btn btn-sm btn-light">Bookings</a>
                        <a href="{{ route('backend_Job_Apply_Index', ['follow_up' => 1]) }}" class="btn btn-sm btn-light">Applications</a>
                    </div>
                </div>
            </div>
        @endif

        @if (!empty($leadStats))
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100 admin-kpi-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold">Total Leads</div>
                                    <div class="h3 mb-0">{{ $leadStats['total'] ?? 0 }}</div>
                                </div>
                                <span class="admin-stat-icon"><i class="fa-solid fa-users-line"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100 admin-kpi-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold">Pending</div>
                                    <div class="h3 mb-0 text-warning">{{ $leadStats['pending'] ?? 0 }}</div>
                                </div>
                                <span class="admin-stat-icon"><i class="fa-solid fa-clock"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100 admin-kpi-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold">Converted</div>
                                    <div class="h3 mb-0 text-success">{{ $leadStats['converted'] ?? 0 }}</div>
                                    <small class="text-muted">Confirmed + Completed</small>
                                </div>
                                <span class="admin-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100 admin-kpi-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold">Spam / Review</div>
                                    <div class="h3 mb-0 text-danger">{{ $leadStats['spam'] ?? 0 }}</div>
                                </div>
                                <span class="admin-stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (!empty($emailFailureCount) && $emailFailureCount > 0)
            <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-start gap-3">
                    <i class="fa-solid fa-triangle-exclamation fs-4 mt-1"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Email notification warning</h5>
                        <p class="mb-2">
                            {{ $emailFailureCount }} unresolved email notification failure(s) detected. Form submissions are still saved in the admin panel, but email delivery needs attention.
                        </p>
                        @if (!empty($recentEmailFailures) && $recentEmailFailures->count())
                            <ul class="mb-0 ps-3">
                                @foreach ($recentEmailFailures as $failure)
                                    <li>
                                        <strong>{{ \Illuminate\Support\Str::headline($failure->form_type) }}</strong>
                                        @if ($failure->record_id)
                                            #{{ $failure->record_id }}
                                        @endif
                                        failed {{ optional($failure->created_at)->diffForHumans() }}
                                        <span class="d-block small text-muted">{{ \Illuminate\Support\Str::limit($failure->error_message, 160) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if (!empty($emailHealth))
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="mb-0">Email Delivery Health</h5>
                        <small class="text-muted">Primary DreamHost SMTP with Gmail backup fallback</small>
                    </div>
                    <a href="{{ route('backend_Email_Failures_Index') }}" class="btn btn-sm btn-outline-primary">
                        View Failures
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="small text-muted">Primary SMTP</div>
                                <div class="fw-semibold">{{ $emailHealth['primary']['host'] }}</div>
                                <span class="badge {{ $emailHealth['primary']['configured'] ? 'bg-success' : 'bg-danger' }}">
                                    {{ $emailHealth['primary']['configured'] ? 'Configured' : 'Missing Password/Config' }}
                                </span>
                                <div class="small text-muted mt-2">{{ $emailHealth['primary']['failures_today'] }} failure(s) today</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="small text-muted">Backup SMTP</div>
                                <div class="fw-semibold">{{ $emailHealth['backup']['host'] }}</div>
                                <span class="badge {{ $emailHealth['backup']['configured'] ? 'bg-success' : 'bg-danger' }}">
                                    {{ $emailHealth['backup']['configured'] ? 'Configured' : 'Missing Password/Config' }}
                                </span>
                                <div class="small text-muted mt-2">{{ $emailHealth['backup']['failures_today'] }} failure(s) today</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="small text-muted">Last Failure</div>
                                <div class="fw-semibold">
                                    {{ $emailHealth['last_failure'] ? $emailHealth['last_failure']->created_at->diffForHumans() : 'None recorded' }}
                                </div>
                                @if ($emailHealth['last_failure'])
                                    <div class="small text-muted">{{ $emailHealth['last_failure']->created_at->format('Y-m-d H:i:s') }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="small text-muted">Failed Emails Today</div>
                                <div class="h4 mb-1">{{ $emailHealth['failed_today'] }}</div>
                                @if ($emailHealth['both_failed_today'])
                                    <span class="badge bg-danger">Both providers reported failures</span>
                                @else
                                    <span class="badge bg-secondary">Fallback monitor active</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (!empty($adminSnapshot))
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="mb-0">Dashboard Snapshot</h5>
                        <small class="text-muted">Review-ready content, SEO, delivery, and lead follow-up signals.</small>
                    </div>
                    <a href="{{ route('backend_Seo_Automation_Index') }}" class="btn btn-sm btn-outline-primary">
                        SEO Automation
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($adminSnapshot as $snapshot)
                            <div class="col-md-6 col-xl-4">
                                <a class="text-decoration-none text-reset" href="{{ $snapshot['route'] }}">
                                    <div class="border rounded-3 p-3 h-100">
                                        <span class="d-block text-muted small text-uppercase fw-semibold">{{ $snapshot['label'] }}</span>
                                        <strong class="h4 d-block mt-1 mb-1 text-{{ $snapshot['tone'] }}">{{ number_format((int) $snapshot['value']) }}</strong>
                                        <span class="small text-muted">{{ $snapshot['detail'] }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif


        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1">Operational Snapshot</h2>
                <p class="text-muted mb-0">Live content, CRM, and site activity status for the admin team.</p>
            </div>
        </div>

        <div class="row g-3 mb-4 admin-stat-grid">
            @foreach ($dashboardCards as $card)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 admin-stat-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <span class="text-uppercase text-muted small fw-semibold">{{ $card['label'] }}</span>
                                    <div class="h3 mb-0 mt-1">{{ number_format($card['total']) }}</div>
                                </div>
                                <span class="admin-stat-icon">
                                    <i class="fa-solid {{ $card['icon'] }}"></i>
                                </span>
                            </div>
                            <div class="admin-status-row mt-3">
                                <span><i class="fa-regular fa-circle-check text-success"></i> Active <strong>{{ number_format($card['active']) }}</strong></span>
                                <span><i class="fa-solid fa-clock-rotate-left text-warning"></i> Pending <strong>{{ number_format($card['pending']) }}</strong></span>
                                <span><i class="fa-regular fa-pen-to-square text-danger"></i> Draft <strong>{{ number_format($card['draft']) }}</strong></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ------------ Visitor Info ----------- --}}
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="mb-4 card card-body">
                    <!-- Card body -->
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
                    <canvas id="myChart" style="width:100%;max-width:100%; height:300px"></canvas>

                    <script>
                        const xValues = @json($visitorChart['labels'] ?? []);
                        const yValues = @json($visitorChart['data'] ?? []);

                        const barColors = Array(xValues.length).fill("#754FFE");

                        new Chart("myChart", {
                            type: "bar",
                            data: {
                                labels: xValues,
                                datasets: [{
                                    backgroundColor: barColors,
                                    data: yValues
                                }]
                            },
                            options: {
                                legend: {
                                    display: false
                                },
                                title: {
                                    display: true,
                                    text: "24 Hour Views | Total visitors today: [ {{ $visitorChart['today_total'] ?? 0 }} ] | {{ $visitorChart['timezone'] ?? config('app.timezone', 'Asia/Riyadh') }}"
                                }
                            }
                        });
                    </script>

                </div>
            </div>
        </div>
        {{-- ------------ Visitor Info ----------- --}}

    </section>
@endsection
