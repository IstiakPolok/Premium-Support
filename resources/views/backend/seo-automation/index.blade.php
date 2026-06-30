@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid seo-automation-page">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-xl-flex align-items-start justify-content-between gap-4">
                    <div>
                        <h1 class="mb-1 h2 fw-bold">SEO Automation</h1>
                        <p class="text-muted mb-0">Review-first controls for Saudi SEO drafts, bilingual checks, and safe admin-only optimization.</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">SEO Automation</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="seo-action-panel mt-3 mt-xl-0">
                        <div class="seo-action-group seo-action-group-primary">
                            <span class="seo-action-label">Draft creation</span>
                            <form action="{{ route('backend_Seo_Automation_Generate_Now') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-primary" type="submit" @disabled(!$canGenerateSeoAutomation) title="{{ $canGenerateSeoAutomation ? 'Create one noindex admin-review draft' : 'SEO automation generate permission is required' }}">
                                    <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Generate Draft Now
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Programmatic_Drafts') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-primary" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-city me-2"></i>City-Service Drafts
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Generate_Faqs') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-primary" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-circle-question me-2"></i>FAQ Drafts
                                </button>
                            </form>
                        </div>
                        <div class="seo-action-group">
                            <span class="seo-action-label">Checks and safe fields</span>
                            <form action="{{ route('backend_Seo_Automation_Ai_Recommendations') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-dark" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-brain me-2"></i>AI Recommendations
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_English_Check') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-info" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-chart-line me-2"></i>English Check
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_English_Optimize') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-info" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-pen-to-square me-2"></i>Safe English Fields
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Arabic_Check') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-dark" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-language me-2"></i>Arabic Check
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Auto_Optimize') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-warning" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-screwdriver-wrench me-2"></i>Safe Arabic Fields
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Fix_Duplicate_Seo_Names') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-danger" type="submit" @disabled(!$canManageSeoAutomation) title="{{ $canManageSeoAutomation ? 'Rename duplicate draft-only SEO titles, H1, and H2 fields without changing slugs, URLs, canonicals, sitemap, redirects, or public routes' : 'SEO automation manage permission is required' }}" onclick="return confirm('Fix duplicate draft-only SEO titles, H1, and H2 names now? This will not delete records, publish content, change slugs, URLs, canonicals, sitemap, redirects, status, or public routes.')">
                                    <i class="fa-solid fa-signature me-2"></i>Fix Duplicate Names
                                </button>
                            </form>
                        </div>
                        <div class="seo-action-group">
                            <span class="seo-action-label">Admin utilities</span>
                            <form action="{{ route('backend_Seo_Automation_Topics_Reload') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-secondary" type="submit" @disabled(!$canManageSeoAutomation)>
                                    <i class="fa-solid fa-rotate me-2"></i>Reload Queue
                                </button>
                            </form>
                            <a class="btn btn-outline-secondary" href="{{ route('backend_Seo_Index') }}">
                                <i class="fa-solid fa-chart-line me-2"></i>Basic SEO Settings
                            </a>
                            <form action="{{ route('backend_Seo_Automation_Rebuild_Sitemap') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-success" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-sitemap me-2"></i>Rebuild Sitemap
                                </button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Clear_Cache') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-outline-secondary" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-broom me-2"></i>Clear Cache
                                </button>
                            </form>
                        </div>
                        <div class="seo-action-group seo-action-group-shortcuts">
                            <span class="seo-action-label">Review shortcuts</span>
                            <a class="btn btn-outline-dark" href="#seo-topic-queue">
                                <i class="fa-solid fa-list-check me-2"></i>Topic Queue
                            </a>
                            <a class="btn btn-outline-dark" href="#seo-generated-drafts">
                                <i class="fa-solid fa-file-pen me-2"></i>Draft Posts
                            </a>
                            <a class="btn btn-outline-dark" href="#seo-programmatic-pages">
                                <i class="fa-solid fa-map-location-dot me-2"></i>City Pages
                            </a>
                            <a class="btn btn-outline-dark" href="{{ route('backend_Faq_Index', ['generated_drafts' => 1]) }}">
                                <i class="fa-solid fa-circle-question me-2"></i>FAQ Review
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (!$canManageSeoAutomation && !$canGenerateSeoAutomation)
            <div class="alert alert-warning">
                This admin account can view SEO Automation but cannot run generation, cache, sitemap, topic, or page actions. Ask a super admin to grant SEO automation access.
            </div>
        @elseif ($queuedTopicCount < 1)
            <div class="alert alert-info">
                No queued SEO topics are available. <strong>Generate Draft Now</strong> will restore the approved PSFM topic queue automatically before creating one admin-review draft.
            </div>
        @endif

        @if (!empty($latestActionDiagnostic))
            <div class="card mb-4 border-0 shadow-sm seo-action-diagnostic">
                <div class="card-body">
                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge bg-{{ $latestActionDiagnostic['tone'] ?? 'secondary' }}">{{ strtoupper($latestActionDiagnostic['status'] ?? 'review') }}</span>
                                <strong>{{ $latestActionDiagnostic['headline'] ?? 'Latest SEO automation action' }}</strong>
                            </div>
                            <p class="mb-2 text-muted">{{ $latestActionDiagnostic['summary'] ?? 'No action summary is available yet.' }}</p>
                            <p class="mb-0"><strong>Next step:</strong> {{ $latestActionDiagnostic['next_step'] ?? 'Review the latest SEO generation log.' }}</p>
                        </div>
                        <div class="seo-action-diagnostic-meta">
                            <span class="d-block small text-muted">Logged at</span>
                            <strong class="d-block mb-2">{{ $latestActionDiagnostic['logged_at'] ?? 'Current session' }}</strong>
                            @if (!empty($latestActionDiagnostic['draft_url']))
                                <a href="{{ $latestActionDiagnostic['draft_url'] }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit generated draft
                                </a>
                            @endif
                        </div>
                    </div>
                    @if (!empty($latestActionDiagnostic['skipped_topics']))
                        <div class="mt-3 pt-3 border-top">
                            <strong class="d-block mb-2">Skipped topic signals</strong>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($latestActionDiagnostic['skipped_topics'] as $skippedTopic)
                                    <span class="badge text-bg-light border">{{ $skippedTopic['title'] ?? 'Topic' }}: {{ $skippedTopic['message'] ?? 'Skipped' }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="mt-3 small text-muted">{{ $latestActionDiagnostic['guardrail'] ?? 'Review-first only.' }}</div>
                </div>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Daily generation</span>
                        <strong class="seo-kpi-value mt-2">{{ $settings->daily_generation_enabled ? 'ON' : 'OFF' }}</strong>
                        <small class="text-muted">Default: OFF for admin review safety</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Auto publish</span>
                        <strong class="seo-kpi-value mt-2 {{ $settings->auto_publish_enabled ? 'text-danger' : 'text-success' }}">
                            {{ $settings->auto_publish_enabled ? 'Blocked' : 'OFF' }}
                        </strong>
                        <small class="text-muted">Review-first guardrail keeps generated drafts noindex until manual approval</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Language mode</span>
                        <strong class="seo-kpi-value mt-2">{{ $languageModeLabel }}</strong>
                        <small class="text-muted">Last run: {{ $settings->last_run_status ?: 'No run yet' }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Queued topics</span>
                        <strong class="seo-kpi-value mt-2">{{ $queuedTopicCount }}</strong>
                        <small class="text-muted">{{ $generatedTopicCount }} generated topics recorded</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Generated drafts</span>
                        <strong class="seo-kpi-value mt-2">{{ $draftCount }}</strong>
                        <small class="text-muted">{{ $publishedGeneratedCount }} generated posts published after review</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Sitemap</span>
                        <strong class="seo-kpi-value mt-2">{{ $sitemapExists ? 'Available' : 'Missing' }}</strong>
                        <small class="text-muted">{{ $settings->sitemap_status ?: 'Rebuild after publishing content' }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Robots.txt</span>
                        <strong class="seo-kpi-value mt-2">{{ $robotsExists ? 'Available' : 'Missing' }}</strong>
                        <small class="text-muted">{{ $settings->robots_status ?: 'Admin/private routes remain noindex' }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="text-muted">Auto optimization</span>
                        <strong class="seo-kpi-value mt-2">{{ $settings->auto_optimization_enabled ? 'ON' : 'OFF' }}</strong>
                        <small class="text-muted">Manual safe-fill: English and Arabic. Scheduled scope: Arabic safe fields.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h4 mb-0">Daily Draft Automation Readiness</h2>
                    <small class="text-muted">Manager view for scheduled blog drafts, queue safety, and review-first publishing control.</small>
                </div>
                <span class="badge bg-{{ $dailyDraftReadiness['tone'] }}">{{ $dailyDraftReadiness['status'] }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-stretch">
                    <div class="col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <span class="d-block text-muted small text-uppercase">Next scheduled draft</span>
                            <strong class="h3 d-block mb-1">{{ $dailyDraftReadiness['next_run'] }}</strong>
                            <span class="small text-muted">{{ $dailyDraftReadiness['timezone'] }} | {{ $dailyDraftReadiness['language'] }}</span>
                            <hr>
                            <p class="small mb-2"><strong>Latest draft:</strong> {{ $dailyDraftReadiness['latest_draft'] ?: 'No generated draft recorded yet.' }}</p>
                            <p class="small mb-0"><strong>Latest log:</strong> {{ $dailyDraftReadiness['latest_log'] ?: 'No automation log recorded yet.' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="row g-3">
                            @foreach ($dailyDraftReadiness['checks'] as $check)
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                            <strong>{{ $check['label'] }}</strong>
                                            <span class="badge bg-{{ $check['tone'] }}">{{ $check['status'] }}</span>
                                        </div>
                                        <p class="small text-muted mb-0">{{ $check['detail'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between gap-3 mb-0">
                            <div>
                                <strong>Management note:</strong>
                                {{ $dailyDraftReadiness['management_note'] }}
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <form action="{{ route('backend_Seo_Automation_Enable_Daily_Drafts') }}" method="POST" class="mb-0">
                                    @csrf
                                    <input type="hidden" name="default_generation_time" value="{{ $settings->default_generation_time ?: '09:00' }}">
                                    <button class="btn btn-sm btn-outline-success" type="submit" @disabled(!$canManageSeoAutomation)>
                                        <i class="fa-solid fa-calendar-check me-1"></i> Enable Daily Review Drafts
                                    </button>
                                </form>
                                <form action="{{ route('backend_Seo_Automation_Generate_Now') }}" method="POST" class="mb-0">
                                    @csrf
                                    <button class="btn btn-sm btn-primary" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Generate Review Draft
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This readiness panel does not publish blogs, change URLs, rebuild the sitemap, create backlinks, or update public content. It supports controlled daily draft operations only.
            </div>
        </div>

        <div class="card mb-4 border-0 shadow-sm admin-daily-draft-production-proof">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h4 mb-0">Daily Draft Production Proof</h2>
                    <small class="text-muted">Management proof view for daily generated blog drafts, review workload, and publishing safety.</small>
                </div>
                <span class="badge bg-{{ $dailyDraftProductionProof['tone'] }}">{{ $dailyDraftProductionProof['status'] }}</span>
            </div>
            <div class="card-body">
                <div class="alert alert-light border d-flex flex-column flex-lg-row justify-content-between gap-3">
                    <div>
                        <strong>Production summary:</strong>
                        <span>{{ $dailyDraftProductionProof['summary'] }}</span>
                    </div>
                    <div class="small text-muted">
                        Latest evidence: {{ $dailyDraftProductionProof['latest_run'] }}
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-lg-5">
                        <div class="border rounded p-3 h-100">
                            <span class="d-block text-muted small text-uppercase">Latest generated draft</span>
                            <strong class="d-block mt-1 mb-2">{{ $dailyDraftProductionProof['latest_draft_title'] }}</strong>
                            <p class="small mb-2"><strong>Status:</strong> {{ $dailyDraftProductionProof['latest_draft_status'] }}</p>
                            <p class="small text-muted mb-0"><strong>Latest run message:</strong> {{ $dailyDraftProductionProof['latest_run_message'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-3">
                            @foreach ($dailyDraftProductionProof['metrics'] as $metric)
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <span class="d-block text-muted small text-uppercase">{{ $metric['label'] }}</span>
                                        <strong class="h4 d-block mt-1 mb-1 text-{{ $metric['tone'] }}">{{ number_format((int) $metric['value']) }}</strong>
                                        <span class="small text-muted">{{ $metric['note'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach ($dailyDraftProductionProof['approval_checks'] as $check)
                        <div class="col-md-6 col-xl-3">
                            <div class="border rounded p-3 h-100">
                                <span class="d-block text-muted small text-uppercase">{{ $check['owner'] }}</span>
                                <strong class="d-block mb-2">{{ $check['label'] }}</strong>
                                <p class="small text-muted mb-0">{{ $check['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-danger">
                <strong>Guardrail:</strong> {{ $dailyDraftProductionProof['guardrail'] }}
            </div>
        </div>

        <div class="card mb-4 border-0 shadow-sm admin-daily-draft-scheduler-health">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h4 mb-0">Daily Draft Scheduler Health</h2>
                    <small class="text-muted">Operational proof for automatic SEO draft generation and DreamHost cron readiness.</small>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-{{ $dailyDraftSchedulerHealth['tone'] }}">{{ $dailyDraftSchedulerHealth['status'] }}</span>
                    <form action="{{ route('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check') }}" method="POST" class="mb-0">
                        @csrf
                        <button class="btn btn-sm btn-outline-dark" type="submit" @disabled(!$canManageSeoAutomation) onclick="return confirm('Record a daily draft cron proof check only? This will not generate a draft, publish content, rebuild sitemap, create backlinks, or change public routes.')">
                            Record Cron Proof Check
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-stretch">
                    <div class="col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <span class="d-block text-muted small text-uppercase">Scheduled command</span>
                            <strong class="d-block mb-2">{{ $dailyDraftSchedulerHealth['command'] }}</strong>
                            <p class="small mb-2"><strong>Schedule:</strong> {{ $dailyDraftSchedulerHealth['schedule'] }}</p>
                            <p class="small mb-2"><strong>Server cron:</strong> {{ $dailyDraftSchedulerHealth['cron'] }}</p>
                            <p class="small mb-0 text-muted">{{ $dailyDraftSchedulerHealth['summary'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded p-3 h-100">
                            <span class="d-block text-muted small text-uppercase">Latest scheduled evidence</span>
                            <p class="small mb-2"><strong>Last run:</strong> {{ $dailyDraftSchedulerHealth['last_run'] }}</p>
                            <p class="small mb-2"><strong>Status:</strong> {{ $dailyDraftSchedulerHealth['last_status'] }}</p>
                            <p class="small mb-0 text-muted">{{ $dailyDraftSchedulerHealth['latest_message'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="row g-3">
                            @foreach ($dailyDraftSchedulerHealth['checks'] as $check)
                                <div class="col-12">
                                    <div class="border rounded p-3">
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                            <strong class="small">{{ $check['label'] }}</strong>
                                            <span class="badge bg-{{ $check['tone'] }}">{{ $check['status'] }}</span>
                                        </div>
                                        <p class="small text-muted mb-0">{{ $check['detail'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="border rounded p-3 mt-3 bg-light">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                        <div>
                            <h3 class="h6 mb-1">DreamHost Cron Setup Pack</h3>
                            <p class="small text-muted mb-0">Copy these values into DreamHost cron after management approves daily review-first draft generation.</p>
                        </div>
                        <span class="badge bg-dark">{{ $dailyDraftSchedulerHealth['cron_frequency'] }}</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <p class="small mb-1"><strong>Working directory:</strong> {{ $dailyDraftSchedulerHealth['working_directory'] }}</p>
                            <p class="small mb-1"><strong>Cron command:</strong></p>
                            <code class="d-block small bg-white border rounded p-2">{{ $dailyDraftSchedulerHealth['dreamhost_cron_command'] }}</code>
                        </div>
                        <div class="col-lg-6">
                            <p class="small mb-1"><strong>Manual test command:</strong></p>
                            <code class="d-block small bg-white border rounded p-2">{{ $dailyDraftSchedulerHealth['manual_test_command'] }}</code>
                            <p class="small text-muted mb-0 mt-2"><strong>Verification:</strong> {{ $dailyDraftSchedulerHealth['verification_window'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Automatic draft generation still follows review-first safety: no public publish, no sitemap rewrite, no backlink action, and no route or canonical change from the scheduler. The proof check records internal readiness evidence only.
            </div>
        </div>

        <div class="card mb-4 border-0 shadow-sm admin-daily-draft-live-activation-pack">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h4 mb-0">{{ $dailyDraftLiveActivationPack['title'] }}</h2>
                    <small class="text-muted">{{ $dailyDraftLiveActivationPack['summary'] }}</small>
                </div>
                <span class="badge bg-{{ $dailyDraftLiveActivationPack['tone'] }}">{{ $dailyDraftLiveActivationPack['status'] }}</span>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <strong>{{ $dailyDraftLiveActivationPack['approval_required'] }}</strong>
                </div>
                <div class="row g-3 mb-3">
                    @foreach ($dailyDraftLiveActivationPack['safe_settings'] as $setting)
                        <div class="col-md-6 col-xl-3">
                            <div class="border rounded p-3 h-100">
                                <span class="d-block text-muted small text-uppercase">{{ $setting['label'] }}</span>
                                <strong class="d-block mt-1 mb-2">{{ $setting['value'] }}</strong>
                                <p class="small text-muted mb-0">{{ $setting['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Step</th>
                                <th>Owner</th>
                                <th>Action</th>
                                <th>Proof</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dailyDraftLiveActivationPack['execution_steps'] as $step)
                                <tr>
                                    <td data-label="Step"><strong>{{ $step['step'] }}</strong></td>
                                    <td data-label="Owner" class="small">{{ $step['owner'] }}</td>
                                    <td data-label="Action" class="small text-muted">{{ $step['detail'] }}</td>
                                    <td data-label="Proof" class="small">
                                        @if (str_contains($step['proof'], 'php artisan') || str_contains($step['proof'], 'cd /home'))
                                            <code class="d-block small bg-light border rounded p-2">{{ $step['proof'] }}</code>
                                        @else
                                            {{ $step['proof'] }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row g-3">
                    <div class="col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <h3 class="h6 mb-2">Rollback Steps</h3>
                            <ul class="small mb-0">
                                @foreach ($dailyDraftLiveActivationPack['rollback_steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <h3 class="h6 mb-2">Success Evidence</h3>
                            <ul class="small mb-0">
                                @foreach ($dailyDraftLiveActivationPack['success_evidence'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white small text-danger">
                <strong>Guardrail:</strong> {{ $dailyDraftLiveActivationPack['guardrail'] }}
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h4 mb-0">Dashboard Snapshot</h2>
                    <small class="text-muted">Admin-only operational view for SEO, FAQ review, sitemap, and delivery signals.</small>
                </div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('backend_Faq_Index', ['generated_drafts' => 1]) }}">
                    Review FAQ Drafts
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($dashboardSnapshot as $snapshot)
                        <div class="col-md-6 col-xl-4">
                            <a class="text-decoration-none text-reset" href="{{ $snapshot['route'] }}">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">{{ $snapshot['label'] }}</span>
                                    <strong class="h4 d-block mt-1 mb-1 text-{{ $snapshot['tone'] }}">{{ number_format((int) $snapshot['value']) }}</strong>
                                    <span class="small text-muted">{{ $snapshot['detail'] }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                    <div class="col-12">
                        <div class="alert alert-light border mb-0">
                            <strong>FAQ generation:</strong>
                            {{ $faqSnapshot['latest_message'] ?: 'No FAQ generation run yet.' }}
                            <br>
                            <strong>Next action:</strong>
                            {{ $faqSnapshot['next_action'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h4 mb-0">Automation Health</h2>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($schemaHealth as $label => $healthy)
                        <div class="col-md-6 col-xl-3">
                            <div class="border rounded p-3 h-100">
                                <span class="d-block text-muted small text-uppercase">{{ str_replace('_', ' ', $label) }}</span>
                                <strong class="{{ $healthy ? 'text-success' : 'text-danger' }}">{{ $healthy ? 'Ready' : 'Missing' }}</strong>
                            </div>
                        </div>
                    @endforeach
                    <div class="col-md-6 col-xl-3">
                        <div class="border rounded p-3 h-100">
                            <span class="d-block text-muted small text-uppercase">Admin permission</span>
                            <strong class="{{ $canManageSeoAutomation || $canGenerateSeoAutomation ? 'text-success' : 'text-warning' }}">
                                {{ $canManageSeoAutomation ? 'Manage enabled' : ($canGenerateSeoAutomation ? 'Generate enabled' : 'View only') }}
                            </strong>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="border rounded p-3 h-100">
                            <span class="d-block text-muted small text-uppercase">Last message</span>
                            <strong>{{ $settings->last_run_message ?: ($latestLog->message ?? 'No automation activity yet') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h2 class="h4 mb-1 text-white">AI SEO Assist</h2>
                    <small class="text-white-50">Admin guidance for safe draft generation, Arabic readiness, and premium Saudi SEO priorities.</small>
                </div>
                <span class="badge bg-{{ $seoAiAssist['tone'] }} fs-6 px-3 py-2">
                    {{ $seoAiAssist['score'] }}/100 - {{ $seoAiAssist['label'] }}
                </span>
            </div>
            <div class="card-body">
                <div class="alert alert-light border d-flex flex-column flex-lg-row justify-content-between gap-3">
                    <div>
                        <strong>AI recommendation:</strong>
                        <span>{{ $seoAiAssist['summary'] }}</span>
                    </div>
                    <div class="text-muted small">
                        {{ $seoAiAssist['ai_configured'] ? 'OpenAI is configured for manual refresh.' : 'OpenAI is not configured; rule-based guidance is active.' }}
                    </div>
                </div>

                @if (!empty($seoAiAssist['latest_ai_recommendation']))
                    @php($latestAi = $seoAiAssist['latest_ai_recommendation'])
                    @php($latestRecommendation = $latestAi['recommendation'] ?? [])
                    <div class="alert alert-danger-subtle border border-danger-subtle">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-2">
                            <div>
                                <strong>Latest AI recommendation:</strong>
                                {{ $latestRecommendation['executive_summary'] ?? $latestAi['message'] ?? 'Recommendation saved for admin review.' }}
                            </div>
                            <span class="small text-muted text-nowrap">{{ $latestAi['created_at'] ?? '' }}</span>
                        </div>
                        @if (!empty($latestRecommendation['next_actions']))
                            <div class="mt-2 small">
                                <strong>AI action focus:</strong>
                                {{ implode(' | ', array_slice((array) $latestRecommendation['next_actions'], 0, 3)) }}
                            </div>
                        @endif
                    </div>
                @endif

                <div class="row g-3 mb-3">
                    @foreach ($seoAiAssist['metrics'] as $metricLabel => $metricValue)
                        <div class="col-sm-6 col-xl-3">
                            <div class="border rounded p-3 h-100">
                                <span class="d-block text-muted small text-uppercase">{{ str_replace('_', ' ', $metricLabel) }}</span>
                                <strong class="h5 mb-0">{{ number_format((int) $metricValue) }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row g-4">
                    <div class="col-xl-4">
                        <h3 class="h6 text-uppercase text-muted mb-3">Next Best Actions</h3>
                        <ul class="list-group list-group-flush border rounded">
                            @foreach ($seoAiAssist['next_actions'] as $action)
                                <li class="list-group-item d-flex gap-2">
                                    <i class="fa-solid fa-circle-check text-primary mt-1"></i>
                                    <span>{{ $action }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-xl-4">
                        <h3 class="h6 text-uppercase text-muted mb-3">Safety Guardrails</h3>
                        <ul class="list-group list-group-flush border rounded">
                            @foreach ($seoAiAssist['guardrails'] as $guardrail)
                                <li class="list-group-item d-flex gap-2">
                                    <i class="fa-solid fa-shield-halved text-danger mt-1"></i>
                                    <span>{{ $guardrail }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-xl-4">
                        <h3 class="h6 text-uppercase text-muted mb-3">Content Opportunities</h3>
                        <div class="table-responsive border rounded">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Topic</th>
                                        <th>Priority</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($seoAiAssist['content_opportunities'] as $opportunity)
                                        <tr>
                                            <td>
                                                <strong class="d-block">{{ $opportunity['title'] }}</strong>
                                                <span class="small text-muted">{{ $opportunity['intent'] }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $opportunity['priority'] === 'High' ? 'danger' : 'secondary' }}">
                                                    {{ $opportunity['priority'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="h5 mb-0">Market Reach Analysis</h3>
                            <small class="text-muted">Management view for Saudi city-service demand, bilingual readiness, and conversion-focused next actions.</small>
                        </div>
                        <span class="badge bg-dark">Admin advisory only</span>
                    </div>
                    <div class="alert alert-light border small mb-3">
                        This analysis supports planning only. It does not change routes, slugs, canonicals, sitemap URLs, publish status, or approved SEO metadata.
                    </div>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Market</th>
                                    <th>Audience</th>
                                    <th>Search Intent</th>
                                    <th>Recommended Action</th>
                                    <th>Language Focus</th>
                                    <th>Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($seoAiAssist['market_reach_analysis'] ?? [] as $marketReach)
                                    <tr>
                                        <td data-label="Market">
                                            <strong>{{ $marketReach['market'] }}</strong>
                                            <span class="d-block small text-danger">{{ $marketReach['guardrail'] }}</span>
                                        </td>
                                        <td data-label="Audience" class="small text-muted">{{ $marketReach['audience'] }}</td>
                                        <td data-label="Search Intent" class="small">{{ $marketReach['search_intent'] }}</td>
                                        <td data-label="Recommended Action" class="small">{{ $marketReach['recommended_action'] }}</td>
                                        <td data-label="Language Focus"><span class="badge bg-light text-dark border">{{ $marketReach['language_focus'] }}</span></td>
                                        <td data-label="Priority">
                                            <span class="badge bg-{{ $marketReach['priority'] === 'High' ? 'danger' : 'secondary' }}">
                                                {{ $marketReach['priority'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="h5 mb-0">AI Asset Pipeline</h3>
                            <small class="text-muted">Admin-review assets for SEO content, local authority, GBP/social posts, and campaign support.</small>
                        </div>
                        <span class="badge bg-danger">Review before publish</span>
                    </div>
                    <div class="row g-3">
                        @foreach ($seoAiAssist['ai_assets'] ?? [] as $asset)
                            <div class="col-xl-4 col-md-6">
                                <div class="border rounded p-3 h-100 seo-ai-asset-card">
                                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                                        <h4 class="h6 mb-0">{{ $asset['asset'] }}</h4>
                                        <span class="badge bg-light text-dark border">{{ $asset['status'] }}</span>
                                    </div>
                                    <p class="small text-muted mb-2">{{ $asset['purpose'] }}</p>
                                    <p class="small mb-2"><strong>Next:</strong> {{ $asset['next_step'] }}</p>
                                    <p class="small mb-0 text-danger"><strong>Safety:</strong> {{ $asset['safety'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="h5 mb-0">Backlink Authority Review Queue</h3>
                            <small class="text-muted">Manual authority-building opportunities for citations, partner mentions, project proof, and recruitment listings.</small>
                        </div>
                        <span class="badge bg-dark">No auto backlinks</span>
                    </div>
                    <div class="alert alert-light border small mb-3">
                        This queue is for admin review only. It does not create backlinks, submit directories, publish posts, send outreach, or change public SEO structure.
                    </div>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm align-middle mb-0 admin-backlink-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Opportunity</th>
                                    <th>Target Page</th>
                                    <th>Channel</th>
                                    <th>Quality Check</th>
                                    <th>Owner</th>
                                    <th>Priority</th>
                                    <th>Guardrail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($seoAiAssist['authority_opportunities'] ?? [] as $opportunity)
                                    <tr>
                                        <td data-label="Opportunity"><strong>{{ $opportunity['opportunity'] }}</strong></td>
                                        <td data-label="Target Page" class="small text-muted">{{ $opportunity['target_page'] }}</td>
                                        <td data-label="Channel" class="small">{{ $opportunity['channel'] }}</td>
                                        <td data-label="Quality Check" class="small">{{ $opportunity['quality_check'] }}</td>
                                        <td data-label="Owner"><span class="badge bg-light text-dark border">{{ $opportunity['owner'] }}</span></td>
                                        <td data-label="Priority">
                                            <span class="badge bg-{{ $opportunity['priority'] === 'High' ? 'danger' : 'secondary' }}">
                                                {{ $opportunity['priority'] }}
                                            </span>
                                        </td>
                                        <td data-label="Guardrail" class="small text-danger">{{ $opportunity['guardrail'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <div class="border rounded p-3 h-100">
                                <strong class="d-block mb-1">Recommended workflow</strong>
                                <small class="text-muted">Review relevance, confirm real relationship, approve wording, then assign manual outreach.</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3 h-100">
                                <strong class="d-block mb-1">Connector fit</strong>
                                <small class="text-muted">Apollo, Demandbase, Actively, Close, Sales, and Notion can support reviewed prospecting later.</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3 h-100">
                                <strong class="d-block mb-1">SEO safety</strong>
                                <small class="text-muted">Avoid mass submissions, purchased links, duplicate GBP profiles, fake reviews, and unsupported claims.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h3 class="h5 mb-3">Smart Connector Recommendations</h3>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tool</th>
                                    <th>Use Case</th>
                                    <th>Status</th>
                                    <th>Guardrail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($seoAiAssist['connector_recommendations'] ?? []) as $connector): ?>
                                    <tr>
                                        <td><strong>{{ $connector['tool'] }}</strong></td>
                                        <td class="small text-muted">{{ $connector['use_case'] }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $connector['status'] }}</span></td>
                                        <td class="small">{{ $connector['guardrail'] }}</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-asset-kanban">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Asset Approval Kanban</h2>
                    <small class="text-muted">Review stages for SEO drafts, city/FAQ assets, campaign and reply drafts, and authority opportunities.</small>
                </div>
                <span class="badge bg-dark">Human approval required</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php foreach ($aiAssetApprovalKanban as $stage): ?>
                        <?php
                            $canOpenStage = \App\Support\AdminPermissions::can(\Illuminate\Support\Facades\Auth::guard('admin')->user(), $stage['permission']);
                            $stageRouteExists = \Illuminate\Support\Facades\Route::has($stage['route']);
                        ?>
                        <div class="col-xl col-lg-4 col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                    <div>
                                        <h3 class="h6 mb-1">{{ $stage['stage'] }}</h3>
                                        <span class="small text-muted">{{ $stage['asset_type'] }}</span>
                                    </div>
                                    <span class="badge bg-{{ $stage['tone'] }}">{{ number_format($stage['count']) }}</span>
                                </div>
                                <p class="small mb-2"><strong>Owner:</strong> {{ $stage['owner'] }}</p>
                                <p class="small mb-2"><strong>Approval:</strong> {{ $stage['approval_gate'] }}</p>
                                <p class="small text-muted mb-2">{{ $stage['next_step'] }}</p>
                                <p class="small text-danger mb-3">{{ $stage['guardrail'] }}</p>
                                <?php if ($canOpenStage && $stageRouteExists): ?>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route($stage['route']) }}">Review Stage</a>
                                <?php else: ?>
                                    <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="alert alert-light border small mt-3 mb-0">
                    The Kanban is review-only. It does not publish SEO content, send replies, post GBP/social updates, create backlinks, submit citations, or change public SEO structure.
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-seo-quality-scorecard">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">SEO Automation Quality Scorecard</h2>
                    <small class="text-muted">Management review of English/Arabic SEO quality, draft safety, AI assets, and authority-building readiness.</small>
                </div>
                <span class="badge bg-{{ $seoQualityScorecard['tone'] }}">{{ $seoQualityScorecard['label'] }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-stretch">
                    <div class="col-xl-3 col-md-6">
                        <div class="border rounded p-3 h-100">
                            <span class="small text-muted text-uppercase">Quality Score</span>
                            <div class="d-flex align-items-end gap-2 mt-2">
                                <strong class="display-6 lh-1">{{ $seoQualityScorecard['score'] }}</strong>
                                <span class="text-muted mb-1">/100</span>
                            </div>
                            <p class="small text-muted mt-2 mb-0">{{ $seoQualityScorecard['summary'] }}</p>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="row g-3">
                            @foreach ($seoQualityScorecard['metrics'] as $metric)
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <span class="small text-muted text-uppercase">{{ $metric['label'] }}</span>
                                            <span class="badge bg-{{ $metric['tone'] }}">{{ $metric['value'] }}</span>
                                        </div>
                                        <p class="small mb-0 mt-2">{{ $metric['note'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="border rounded p-3 h-100">
                            <strong class="d-block mb-2">Next Safe Actions</strong>
                            <ul class="small mb-0 ps-3">
                                @foreach ($seoQualityScorecard['next_actions'] as $action)
                                    <li>{{ $action }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="alert alert-light border small mt-3 mb-0">
                    <strong>Protected SEO structure:</strong>
                    this scorecard does not change slugs, canonicals, route paths, redirects, sitemap URLs, publish status, public design, backlinks, or public content.
                    Published generated posts: {{ $seoQualityScorecard['status']['published_generated'] }};
                    city/service drafts: {{ $seoQualityScorecard['status']['programmatic_drafts'] }};
                    recent failures: {{ $seoQualityScorecard['status']['recent_failures'] }}.
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-xl-6">
                <div class="card h-100 seo-health-card">
                    <div class="card-header d-lg-flex align-items-start justify-content-between gap-3">
                        <div>
                            <h2 class="h4 mb-0">English SEO Health</h2>
                            <small class="text-muted">Checks English metadata, duplicates, weak title/meta signals, noindex rules, and sitemap readiness. Safe optimization fills blank English fields only.</small>
                        </div>
                        <div class="mt-3 mt-lg-0 d-flex flex-wrap gap-2">
                            <form action="{{ route('backend_Seo_Automation_English_Check') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-info text-nowrap" type="submit" @disabled(!$canManageSeoAutomation)>Run English Check</button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_English_Optimize') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-info text-nowrap" type="submit" @disabled(!$canManageSeoAutomation)>Optimize Safe English Fields</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        @php($englishCounts = $englishSeoHealth['counts'] ?? [])
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">Total signals</span>
                                    <strong class="{{ ($englishCounts['total_issues'] ?? 0) > 0 ? 'text-warning' : 'text-success' }}">{{ $englishCounts['total_issues'] ?? 0 }}</strong>
                                    <div class="small text-muted">Last check: {{ $englishSeoHealth['checked_at'] ?? 'Not run yet' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">Blog gaps</span>
                                    <strong>{{ $englishCounts['missing_english_blog_fields'] ?? 0 }}</strong>
                                    <div class="small text-muted">Blank safe fields only. Existing English fields stay protected.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">City/service gaps</span>
                                    <strong>{{ $englishCounts['missing_english_programmatic_fields'] ?? 0 }}</strong>
                                    <div class="small text-muted">Published/indexable readiness review.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">Duplicates/weak meta</span>
                                    <strong>{{ ($englishCounts['duplicate_english_titles'] ?? 0) + ($englishCounts['duplicate_english_slugs'] ?? 0) + ($englishCounts['weak_title_meta'] ?? 0) }}</strong>
                                    <div class="small text-muted">Manual review only.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-light border mb-0">
                                    <strong>Last English audit:</strong>
                                    {{ $settings->last_english_seo_audit_message ?: 'English SEO check has not been run yet.' }}
                                    <div class="small text-muted mt-1">Safe English optimization never changes slugs, URL paths, canonicals, redirects, sitemap entries, publish status, index status, or public design.</div>
                                </div>
                            </div>
                            @if (!empty($englishSeoHealth['issues']['missing_blogs']))
                                <div class="col-12">
                                    <h3 class="h6">Sample Missing English Blog Fields</h3>
                                    <div class="table-responsive seo-health-table">
                                        <table class="table table-sm align-middle">
                                            <thead><tr><th>ID</th><th>Slug</th><th>Missing</th></tr></thead>
                                            <tbody>
                                                @foreach (array_slice($englishSeoHealth['issues']['missing_blogs'], 0, 6) as $issue)
                                                    <tr>
                                                        <td>{{ $issue['id'] }}</td>
                                                        <td class="text-break">{{ $issue['slug'] }}</td>
                                                        <td class="small">{{ implode(', ', $issue['missing'] ?? []) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($englishSeoHealth['issues']['weak_title_meta']) || !empty($englishSeoHealth['issues']['sitemap_eligibility']) || !empty($englishSeoHealth['issues']['draft_noindex_mismatches']))
                                <div class="col-12">
                                    <h3 class="h6">Review Signals</h3>
                                    <ul class="small mb-0">
                                        @foreach (array_slice($englishSeoHealth['issues']['weak_title_meta'] ?? [], 0, 4) as $issue)
                                            <li>{{ $issue['type'] ?? 'record' }} #{{ $issue['id'] ?? '-' }}: {{ $issue['field'] ?? 'field' }} length {{ $issue['length'] ?? '-' }}; recommended {{ $issue['recommended'] ?? 'review' }}.</li>
                                        @endforeach
                                        @foreach (array_slice($englishSeoHealth['issues']['sitemap_eligibility'] ?? [], 0, 4) as $issue)
                                            <li>{{ $issue['type'] ?? 'record' }} #{{ $issue['id'] ?? '-' }}: {{ $issue['issue'] ?? 'English sitemap review needed.' }}</li>
                                        @endforeach
                                        @foreach (array_slice($englishSeoHealth['issues']['draft_noindex_mismatches'] ?? [], 0, 4) as $issue)
                                            <li>{{ $issue['type'] ?? 'record' }} #{{ $issue['id'] ?? '-' }}: {{ $issue['issue'] ?? 'Draft noindex review needed.' }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card h-100 seo-health-card">
                    <div class="card-header d-lg-flex align-items-start justify-content-between gap-3">
                        <div>
                            <h2 class="h4 mb-0">Arabic SEO Health</h2>
                            <small class="text-muted">Checks Arabic metadata, duplicate Arabic titles/slugs, sitemap eligibility, and English leakage. Safe optimization changes blank Arabic fields only.</small>
                        </div>
                        <div class="mt-3 mt-lg-0 d-flex flex-wrap gap-2">
                            <form action="{{ route('backend_Seo_Automation_Arabic_Check') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-dark text-nowrap" type="submit" @disabled(!$canManageSeoAutomation)>Run Arabic Check</button>
                            </form>
                            <form action="{{ route('backend_Seo_Automation_Auto_Optimize') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-warning text-nowrap" type="submit" @disabled(!$canManageSeoAutomation)>Optimize Safe Arabic Fields</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        @php($arabicCounts = $arabicSeoHealth['counts'] ?? [])
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">Total signals</span>
                                    <strong class="{{ ($arabicCounts['total_issues'] ?? 0) > 0 ? 'text-warning' : 'text-success' }}">{{ $arabicCounts['total_issues'] ?? 0 }}</strong>
                                    <div class="small text-muted">Last check: {{ $arabicSeoHealth['checked_at'] ?? 'Not run yet' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">Blog Arabic gaps</span>
                                    <strong>{{ $arabicCounts['missing_arabic_blog_fields'] ?? 0 }}</strong>
                                    <div class="small text-muted">Blank Arabic blog fields only.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">City/service gaps</span>
                                    <strong>{{ $arabicCounts['missing_arabic_programmatic_fields'] ?? 0 }}</strong>
                                    <div class="small text-muted">Draft pages remain noindex.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="seo-health-metric border rounded p-3 h-100">
                                    <span class="d-block text-muted small text-uppercase">Duplicates/leakage</span>
                                    <strong>{{ ($arabicCounts['duplicate_arabic_titles'] ?? 0) + ($arabicCounts['duplicate_arabic_slugs'] ?? 0) + ($arabicCounts['english_leakage'] ?? 0) }}</strong>
                                    <div class="small text-muted">Reported for review.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-light border mb-0">
                                    <strong>Last Arabic audit:</strong>
                                    {{ $settings->last_arabic_seo_audit_message ?: 'Arabic SEO check has not been run yet.' }}
                                    <br>
                                    <strong>Last optimization:</strong>
                                    {{ $settings->last_auto_optimization_message ?: 'No safe Arabic optimization has been run yet.' }}
                                </div>
                            </div>
                            @if (!empty($arabicSeoHealth['issues']['missing_blogs']))
                                <div class="col-12">
                                    <h3 class="h6">Sample Missing Arabic Blog Fields</h3>
                                    <div class="table-responsive seo-health-table">
                                        <table class="table table-sm align-middle">
                                            <thead><tr><th>ID</th><th>Slug</th><th>Missing</th></tr></thead>
                                            <tbody>
                                                @foreach (array_slice($arabicSeoHealth['issues']['missing_blogs'], 0, 6) as $issue)
                                                    <tr>
                                                        <td>{{ $issue['id'] }}</td>
                                                        <td class="text-break">{{ $issue['slug'] }}</td>
                                                        <td class="small">{{ implode(', ', $issue['missing'] ?? []) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($arabicSeoHealth['issues']['sitemap_eligibility']) || !empty($arabicSeoHealth['issues']['english_leakage']))
                                <div class="col-12">
                                    <h3 class="h6">Review Signals</h3>
                                    <ul class="small mb-0">
                                        @foreach (array_slice($arabicSeoHealth['issues']['sitemap_eligibility'] ?? [], 0, 4) as $issue)
                                            <li>{{ $issue['type'] ?? 'record' }} #{{ $issue['id'] ?? '-' }}: {{ $issue['issue'] ?? 'Arabic sitemap review needed.' }}</li>
                                        @endforeach
                                        @foreach (array_slice($arabicSeoHealth['issues']['english_leakage'] ?? [], 0, 4) as $issue)
                                            <li>{{ $issue['table'] ?? 'table' }} #{{ $issue['id'] ?? '-' }}: English-looking text in {{ $issue['column'] ?? 'Arabic field' }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row g-4">
            <div class="col-xl-5">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="h4 mb-0">Automation Controls</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('backend_Seo_Automation_Settings') }}" method="POST">
                            @csrf
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" value="1" name="daily_generation_enabled" id="daily_generation_enabled" {{ $settings->daily_generation_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="daily_generation_enabled">Enable daily blog draft generation</label>
                            </div>
                            <input type="hidden" name="auto_publish_enabled" value="0">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" value="1" id="auto_publish_enabled" disabled>
                                <label class="form-check-label" for="auto_publish_enabled">Auto-publish generated blogs</label>
                                <div class="form-text text-danger">Locked OFF for PSFM review-first safety. Generated blogs remain draft/noindex until a human approves publishing.</div>
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" value="1" name="auto_optimization_enabled" id="auto_optimization_enabled" {{ $settings->auto_optimization_enabled ? 'checked' : '' }}>
                                <label class="form-check-label" for="auto_optimization_enabled">Enable admin-approved safe auto optimization</label>
                                <div class="form-text">Default OFF. Manual optimization is available from Arabic SEO Health and changes only blank Arabic safe fields.</div>
                            </div>
                            <input type="hidden" name="auto_optimization_scope" value="arabic_safe_fields">
                            <div class="mb-3">
                                <label class="form-label" for="language_mode">Language mode</label>
                                <select class="form-select text-dark" name="language_mode" id="language_mode" required>
                                    @foreach ($languageModes as $mode => $label)
                                        <option value="{{ $mode }}" {{ old('language_mode', $settings->languageMode()) === $mode ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Default is English + Arabic. Generated content remains draft/noindex until manual approval.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="default_generation_time">Default generation time</label>
                                <input class="form-control" type="time" name="default_generation_time" id="default_generation_time" value="{{ old('default_generation_time', $settings->default_generation_time ?: '09:00') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="target_country">Target country</label>
                                <input class="form-control" type="text" name="target_country" id="target_country" value="{{ old('target_country', $settings->target_country ?: 'Saudi Arabia') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="target_cities">Target cities</label>
                                <textarea class="form-control" name="target_cities" id="target_cities" rows="3">{{ old('target_cities', implode("\n", (array) $settings->target_cities)) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="target_services">Target services</label>
                                <textarea class="form-control" name="target_services" id="target_services" rows="4">{{ old('target_services', implode("\n", (array) $settings->target_services)) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="keyword_list">Keyword list</label>
                                <textarea class="form-control" name="keyword_list" id="keyword_list" rows="5">{{ old('keyword_list', implode("\n", (array) $settings->keyword_list)) }}</textarea>
                            </div>
                            <button class="btn btn-primary" type="submit" @disabled(!$canManageSeoAutomation)>Save Settings</button>
                        </form>
                    </div>
                </div>

                <div id="seo-add-topic" class="card seo-review-anchor">
                    <div class="card-header">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <h2 class="h4 mb-0">Add Topic to Queue</h2>
                                <small class="text-muted">English + Arabic topic preparation with duplicate-safe admin review.</small>
                            </div>
                            <form action="{{ route('backend_Seo_Automation_Topics_Ai_Prefill') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-dark" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-robot me-1"></i>AI Fill EN/AR Topic
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (old('suggested_slug') || old('image_brief') || old('image_alt_text'))
                            <div class="alert alert-light border small">
                                <strong>AI prefill ready:</strong> Review the bilingual topic, keywords, and image guidance before adding it to the queue. Final save still checks duplicate title, Arabic title, and slug server-side.
                            </div>
                        @endif
                        <form action="{{ route('backend_Seo_Automation_Topics_Store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="topic_language_mode">Language mode</label>
                                <select class="form-select text-dark" name="language_mode" id="topic_language_mode" required>
                                    @foreach ($languageModes as $mode => $label)
                                        <option value="{{ $mode }}" {{ old('language_mode', $settings->languageMode()) === $mode ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="title">English topic title</label>
                                <input class="form-control" type="text" name="title" id="title" value="{{ old('title') }}">
                                <div class="form-text">Required for English or bilingual drafts. Arabic-only drafts use an internal safe fallback.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="title_ar">Arabic topic title</label>
                                <input class="form-control text-end" dir="rtl" type="text" name="title_ar" id="title_ar" value="{{ old('title_ar') }}" placeholder="عنوان عربي اختياري للمسودة">
                                <div class="form-text">If blank, PSFM will generate a premium Arabic title from the service and city context.</div>
                            </div>
                            @if (old('suggested_slug'))
                                <div class="mb-3">
                                    <label class="form-label" for="suggested_slug">Suggested duplicate-safe slug</label>
                                    <input class="form-control" type="text" id="suggested_slug" value="{{ old('suggested_slug') }}" readonly>
                                    <div class="form-text">Preview only. The final queue slug is generated server-side after duplicate checks.</div>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label" for="focus_keyword">English focus keyword</label>
                                <input class="form-control" type="text" name="focus_keyword" id="focus_keyword" value="{{ old('focus_keyword') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="focus_keyword_ar">Arabic focus keyword</label>
                                <input class="form-control text-end" dir="rtl" type="text" name="focus_keyword_ar" id="focus_keyword_ar" value="{{ old('focus_keyword_ar') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="secondary_keywords">English secondary keywords</label>
                                <textarea class="form-control" name="secondary_keywords" id="secondary_keywords" rows="3">{{ old('secondary_keywords') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="secondary_keywords_ar">Arabic secondary keywords</label>
                                <textarea class="form-control text-end" dir="rtl" name="secondary_keywords_ar" id="secondary_keywords_ar" rows="3">{{ old('secondary_keywords_ar') }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="target_service_slug">Service slug</label>
                                    <input class="form-control" type="text" name="target_service_slug" id="target_service_slug" value="{{ old('target_service_slug') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="target_city">City</label>
                                    <input class="form-control" type="text" name="target_city" id="target_city" value="{{ old('target_city') }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="category">English category</label>
                                <input class="form-control" type="text" name="category" id="category" value="{{ old('category') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="category_ar">Arabic category</label>
                                <input class="form-control text-end" dir="rtl" type="text" name="category_ar" id="category_ar" value="{{ old('category_ar') }}">
                            </div>
                            @if (old('image_brief') || old('image_alt_text'))
                                <div class="mb-3">
                                    <label class="form-label" for="image_brief">Related image brief</label>
                                    <textarea class="form-control" id="image_brief" rows="3" readonly>{{ old('image_brief') }}</textarea>
                                    <div class="form-text">Agent recommendation only. Generate or upload approved images through a separate media-review workflow.</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="image_alt_text">Image alt text</label>
                                    <input class="form-control" type="text" id="image_alt_text" value="{{ old('image_alt_text') }}" readonly>
                                </div>
                            @endif
                            <button class="btn btn-outline-primary" type="submit" @disabled(!$canManageSeoAutomation)>Add Topic</button>
                        </form>
                    </div>
                </div>

                <div class="card mt-4 seo-review-anchor">
                    <div class="card-header">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <h2 class="h4 mb-0">Create City + Service SEO Page</h2>
                                <small class="text-muted">Manual single-page draft creation with bilingual SEO fields.</small>
                            </div>
                            <form action="{{ route('backend_Seo_Automation_Programmatic_Drafts') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit" @disabled(!$canGenerateSeoAutomation)>
                                    <i class="fa-solid fa-city me-1"></i> Generate Safe Draft Set
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light border small">
                            <strong>Safe draft set:</strong> creates approved Jeddah-first city/service pages as <code>draft</code> and <code>noindex,follow</code>, skips existing URLs/titles, and does not publish, rebuild sitemap, change canonicals, or overwrite existing pages.
                        </div>
                        <form action="{{ route('backend_Seo_Automation_Programmatic_Store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_language_mode">Language mode</label>
                                <select class="form-select text-dark" name="language_mode" id="programmatic_language_mode" required>
                                    @foreach ($languageModes as $mode => $label)
                                        <option value="{{ $mode }}" {{ old('language_mode', $settings->languageMode()) === $mode ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="programmatic_city">City</label>
                                    <input class="form-control" type="text" name="city" id="programmatic_city" placeholder="Jeddah" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="programmatic_service">Service</label>
                                    <input class="form-control" type="text" name="service" id="programmatic_service" placeholder="Facility Management" required>
                                </div>
                            </div>
                            <h3 class="h5 border-bottom pb-2 mt-2">English SEO Content</h3>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_h1">H1</label>
                                <input class="form-control" type="text" name="h1" id="programmatic_h1" placeholder="Facility Management in Jeddah">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_seo_title">SEO Title</label>
                                <input class="form-control" type="text" name="seo_title" id="programmatic_seo_title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_meta_description">Meta Description</label>
                                <textarea class="form-control" name="meta_description" id="programmatic_meta_description" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_meta_keywords">Meta Keywords</label>
                                <textarea class="form-control" name="meta_keywords" id="programmatic_meta_keywords" rows="2" placeholder="facility management in Jeddah, facility management company Saudi Arabia"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_intro">Intro Content</label>
                                <textarea class="form-control" name="intro_content" id="programmatic_intro" rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_details">Service Details</label>
                                <textarea class="form-control" name="service_details" id="programmatic_details" rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_benefits">Benefits</label>
                                <textarea class="form-control" name="benefits" id="programmatic_benefits" rows="3" placeholder="One benefit per line"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_industries">Industries Served</label>
                                <textarea class="form-control" name="industries_served" id="programmatic_industries" rows="3" placeholder="One industry per line"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_faqs">FAQs</label>
                                <textarea class="form-control" name="faqs" id="programmatic_faqs" rows="3" placeholder="Question | Answer"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_cta_text">CTA Text</label>
                                <input class="form-control" type="text" name="cta_text" id="programmatic_cta_text" placeholder="Request a Quote">
                            </div>

                            <h3 class="h5 border-bottom pb-2 mt-4">Arabic SEO Content</h3>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_h1_ar">Arabic H1</label>
                                <input class="form-control text-end" dir="rtl" type="text" name="h1_ar" id="programmatic_h1_ar" placeholder="إدارة المرافق في جدة">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_seo_title_ar">Arabic SEO Title</label>
                                <input class="form-control text-end" dir="rtl" type="text" name="seo_title_ar" id="programmatic_seo_title_ar">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_meta_description_ar">Arabic Meta Description</label>
                                <textarea class="form-control text-end" dir="rtl" name="meta_description_ar" id="programmatic_meta_description_ar" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_meta_keywords_ar">Arabic Meta Keywords</label>
                                <textarea class="form-control text-end" dir="rtl" name="meta_keywords_ar" id="programmatic_meta_keywords_ar" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_intro_ar">Arabic Intro Content</label>
                                <textarea class="form-control text-end" dir="rtl" name="intro_content_ar" id="programmatic_intro_ar" rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_details_ar">Arabic Service Details</label>
                                <textarea class="form-control text-end" dir="rtl" name="service_details_ar" id="programmatic_details_ar" rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_benefits_ar">Arabic Benefits</label>
                                <textarea class="form-control text-end" dir="rtl" name="benefits_ar" id="programmatic_benefits_ar" rows="3" placeholder="ميزة واحدة في كل سطر"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_industries_ar">Arabic Industries Served</label>
                                <textarea class="form-control text-end" dir="rtl" name="industries_served_ar" id="programmatic_industries_ar" rows="3" placeholder="قطاع واحد في كل سطر"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_faqs_ar">Arabic FAQs</label>
                                <textarea class="form-control text-end" dir="rtl" name="faqs_ar" id="programmatic_faqs_ar" rows="3" placeholder="السؤال | الإجابة"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="programmatic_cta_text_ar">Arabic CTA Text</label>
                                <input class="form-control text-end" dir="rtl" type="text" name="cta_text_ar" id="programmatic_cta_text_ar" placeholder="اطلب عرض سعر">
                                <div class="form-text">Created pages remain draft and noindex until reviewed and published in the database/admin workflow.</div>
                            </div>
                            <button class="btn btn-outline-primary" type="submit" @disabled(!$canManageSeoAutomation)>Create Draft SEO Page</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-7">
                <div id="seo-topic-queue" class="card mb-4 seo-review-anchor">
                    <div class="card-header">
                        <h2 class="h4 mb-0">Topic Queue</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Topic</th>
                                    <th>Language</th>
                                    <th>Status</th>
                                    <th>Blog</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topics as $topic)
                                    <tr>
                                        <td>
                                            <strong>{{ $topic->title }}</strong><br>
                                            <small class="text-muted">{{ $topic->focus_keyword ?: 'No focus keyword' }}</small>
                                            @if (!empty($topic->title_ar))
                                                <br><small class="text-muted" dir="rtl">{{ $topic->title_ar }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $bilingual->languageLabel($topic->language_mode ?: $settings->languageMode()) }}</td>
                                        <td><span class="badge bg-secondary">{{ $topic->status }}</span></td>
                                        <td>
                                            @if ($topic->generatedBlog)
                                                <a href="{{ route('backend_Blogs_Edit', $topic->generatedBlog->id) }}">Edit draft</a>
                                            @else
                                                <span class="text-muted">Not generated</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted">No SEO topics are queued yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">{{ $topics->links('vendor.pagination.bootstrap-5') }}</div>
                </div>

                <div id="seo-generated-drafts" class="card mb-4 seo-review-anchor">
                    <div class="card-header">
                        <h2 class="h4 mb-0">Generated Draft Posts</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Post</th>
                                    <th>Status</th>
                                    <th>SEO Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($drafts as $draft)
                                    <tr>
                                        <td>
                                            <a href="{{ route('backend_Blogs_Edit', $draft->id) }}">{{ $draft->title }}</a>
                                            @if (!empty($draft->title_ar))
                                                <br><small class="text-muted" dir="rtl">{{ $draft->title_ar }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $draft->status == 1 ? 'Active' : ($draft->status == 2 ? 'Pending' : 'Draft') }}</td>
                                        <td>EN: {{ $draft->seo_score_en ?: $draft->seo_score ?: 'N/A' }}<br>AR: {{ $draft->seo_score_ar ?: 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-muted">No generated drafts yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="seo-programmatic-pages" class="card mb-4 seo-review-anchor">
                    <div class="card-header">
                        <h2 class="h4 mb-0">Programmatic SEO Pages</h2>
                    </div>
                    <div class="card-body border-bottom">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                            <div>
                                <h3 class="h5 mb-1">Programmatic Publish Readiness</h3>
                                <p class="text-muted mb-0">{{ $programmaticPublishReadiness['summary'] ?? 'Review city/service SEO pages before publishing.' }}</p>
                            </div>
                            <span class="badge bg-{{ $programmaticPublishReadiness['tone'] ?? 'secondary' }} px-3 py-2">
                                {{ $programmaticPublishReadiness['status'] ?? 'Review' }}
                            </span>
                        </div>

                        @php($programmaticCounts = $programmaticPublishReadiness['counts'] ?? [])
                        @php($programmaticScorecard = $programmaticPublishReadiness['scorecard'] ?? [])
                        <div class="row g-3 align-items-stretch mb-3">
                            <div class="col-lg-4">
                                <div class="border rounded-3 p-3 h-100 bg-light">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span class="small text-muted">Programmatic Readiness Scorecard</span>
                                        <span class="badge bg-{{ $programmaticScorecard['tone'] ?? 'secondary' }}">{{ $programmaticScorecard['label'] ?? 'Review' }}</span>
                                    </div>
                                    <div class="display-6 fw-bold mt-2">{{ $programmaticScorecard['score'] ?? 0 }}/100</div>
                                    <p class="small text-muted mb-0">Tracked review issues: {{ $programmaticScorecard['issue_count'] ?? 0 }}</p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="border rounded-3 p-3 h-100">
                                    <h3 class="h6 mb-2">Next Safe Action</h3>
                                    <p class="small mb-0">{{ $programmaticScorecard['next_step'] ?? 'Review city/service SEO pages before publishing.' }}</p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="border rounded-3 p-3 h-100">
                                    <h3 class="h6 mb-2">Publishing Guardrail</h3>
                                    <p class="small text-danger mb-0">{{ $programmaticScorecard['guardrail'] ?? 'No automatic publishing or sitemap changes.' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6 col-lg-2">
                                <div class="border rounded p-3 h-100">
                                    <small class="text-muted d-block">Draft pages</small>
                                    <strong>{{ $programmaticCounts['draft_pages'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-lg-2">
                                <div class="border rounded p-3 h-100">
                                    <small class="text-muted d-block">Published pages</small>
                                    <strong>{{ $programmaticCounts['published_pages'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-lg-2">
                                <div class="border rounded p-3 h-100">
                                    <small class="text-muted d-block">Safe noindex drafts</small>
                                    <strong>{{ $programmaticCounts['safe_noindex_drafts'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-lg-2">
                                <div class="border rounded p-3 h-100">
                                    <small class="text-muted d-block">English review</small>
                                    <strong>{{ $programmaticCounts['missing_english_fields'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-lg-2">
                                <div class="border rounded p-3 h-100">
                                    <small class="text-muted d-block">Arabic readiness</small>
                                    <strong>{{ $programmaticCounts['missing_arabic_fields'] ?? 0 }}</strong>
                                </div>
                            </div>
                            <div class="col-6 col-lg-2">
                                <div class="border rounded p-3 h-100">
                                    <small class="text-muted d-block">Canonical review</small>
                                    <strong>{{ $programmaticCounts['missing_canonicals'] ?? 0 }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 seo-programmatic-readiness-grid">
                            @foreach (($programmaticPublishReadiness['checklist'] ?? []) as $item)
                                <div class="col-md-6 col-xl">
                                    <div class="border rounded p-3 h-100 seo-programmatic-readiness-card">
                                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                                            <strong>{{ $item['label'] }}</strong>
                                            <span class="badge bg-{{ $item['tone'] ?? 'secondary' }}">{{ $item['status'] }}</span>
                                        </div>
                                        <small class="text-muted">{{ $item['detail'] }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 border rounded-3 overflow-hidden">
                            <div class="bg-light border-bottom p-3 d-flex flex-wrap align-items-start justify-content-between gap-2">
                                <div>
                                    <h3 class="h5 mb-1">Programmatic Internal Link & CTA Map</h3>
                                    <p class="small text-muted mb-0">Suggested review map for recent draft city/service pages before any manual activation.</p>
                                </div>
                                <span class="badge bg-dark">Review only</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Draft Page</th>
                                            <th>Service Link</th>
                                            <th>CTA</th>
                                            <th>Supporting URL</th>
                                            <th>Proof / Stop Condition</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse (($programmaticPublishReadiness['internal_link_cta_map'] ?? []) as $map)
                                            <tr>
                                                <td data-label="Draft Page">
                                                    <strong class="d-block">{{ $map['page'] }}</strong>
                                                    <small class="text-muted">{{ $map['draft_path'] }}</small>
                                                    <small class="d-block text-muted">Anchor: {{ $map['recommended_anchor'] }}</small>
                                                </td>
                                                <td data-label="Service Link" class="small text-break">{{ $map['target_service_url'] }}</td>
                                                <td data-label="CTA" class="small">
                                                    <strong>{{ $map['cta_text'] }}</strong>
                                                    <span class="d-block text-break">{{ $map['contact_cta_url'] }}</span>
                                                </td>
                                                <td data-label="Supporting URL" class="small text-break">{{ $map['supporting_content_url'] }}</td>
                                                <td data-label="Proof / Stop Condition" class="small">
                                                    <span class="d-block">{{ $map['proof_required'] }}</span>
                                                    <span class="d-block text-danger mt-1">{{ $map['stop_if'] }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-muted">No draft city/service pages are available for internal link and CTA mapping yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="border-top p-3 small text-danger">
                                <strong>Guardrail:</strong> This map is advisory only. It does not create internal links, publish pages, index drafts, rebuild sitemap, change slugs, change canonicals, add redirects, or alter CRM lead paths.
                            </div>
                        </div>

                        @php($programmaticLaunchProof = $programmaticPublishReadiness['launch_proof'] ?? [])
                        <div class="border rounded-3 p-3 mt-3 bg-white">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                                <div>
                                    <h3 class="h5 mb-1">Programmatic Launch Proof Board</h3>
                                    <p class="small text-muted mb-0">{{ $programmaticLaunchProof['summary'] ?? 'Review launch evidence before any manual indexing decision.' }}</p>
                                </div>
                                <span class="badge bg-{{ $programmaticLaunchProof['tone'] ?? 'secondary' }}">
                                    {{ $programmaticLaunchProof['status'] ?? 'Review' }}
                                </span>
                            </div>
                            <div class="row g-3 seo-proof-grid">
                                @foreach (($programmaticLaunchProof['items'] ?? []) as $item)
                                    <div class="col-md-6 col-xl-3">
                                        <div class="border rounded p-3 h-100 seo-proof-card">
                                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                                <div>
                                                    <strong class="d-block">{{ $item['label'] }}</strong>
                                                    <small class="text-muted">{{ $item['owner'] }}</small>
                                                </div>
                                                <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                            </div>
                                            <p class="small mb-2"><strong>Proof:</strong> {{ $item['proof'] }}</p>
                                            <p class="small text-muted mb-0"><strong>Next:</strong> {{ $item['next_step'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="small text-danger mb-0 mt-3"><strong>Guardrail:</strong> {{ $programmaticLaunchProof['guardrail'] ?? 'No automatic publishing, sitemap, slug, canonical, redirect, or route change.' }}</p>
                        </div>

                        <div class="border rounded-3 p-3 mt-3 bg-light">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                                <div>
                                    <h3 class="h5 mb-1">Programmatic Launch Approval Note</h3>
                                    <p class="small text-muted mb-0">Copy this into the Automation Center evidence log after management reviews city/service page launch readiness.</p>
                                </div>
                                <button class="btn btn-sm btn-outline-dark js-copy-programmatic-proof" type="button" data-copy-target="programmatic-launch-approval-note">
                                    <i class="fa-solid fa-copy me-1"></i> Copy Proof Note
                                </button>
                            </div>
                            <textarea class="form-control small" id="programmatic-launch-approval-note" rows="8" readonly>{{ $programmaticLaunchProof['approval_note_template'] ?? 'Programmatic launch proof is unavailable until storage exists.' }}</textarea>
                            <p class="small text-danger mb-0 mt-2"><strong>Guardrail:</strong> Copying this note does not publish pages, change sitemap, create backlinks, or alter public routes.</p>
                        </div>

                        <div class="border rounded-3 p-3 mt-3 bg-light">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                                <div>
                                    <h3 class="h5 mb-1">City-Service Approval Checklist</h3>
                                    <p class="small text-muted mb-0">Manual management checks before any programmatic page is indexed, linked, or published.</p>
                                </div>
                                <span class="badge bg-danger">Approval required</span>
                            </div>
                            <div class="row g-3 seo-proof-grid">
                                @foreach (($programmaticPublishReadiness['approval_checklist'] ?? []) as $item)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 h-100 bg-white seo-proof-card">
                                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                                <div>
                                                    <strong class="d-block">{{ $item['label'] }}</strong>
                                                    <small class="text-muted">{{ $item['owner'] }}</small>
                                                </div>
                                                <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                            </div>
                                            <p class="small mb-2">{{ $item['detail'] }}</p>
                                            <p class="small mb-2"><strong>Proof:</strong> {{ $item['proof'] }}</p>
                                            <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="border rounded-3 p-3 mt-3 bg-white">
                            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                                <div>
                                    <h3 class="h5 mb-1">Programmatic Launch QA Matrix</h3>
                                    <p class="small text-muted mb-0">Final cross-functional review before any manual index, internal link, sitemap, or publication decision.</p>
                                </div>
                                <span class="badge bg-dark">Launch control</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Area</th>
                                            <th>Owner</th>
                                            <th>Status</th>
                                            <th>Evidence</th>
                                            <th>Approval Rule</th>
                                            <th>Guardrail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (($programmaticPublishReadiness['launch_qa_matrix'] ?? []) as $row)
                                            <tr>
                                                <td data-label="Area"><strong>{{ $row['area'] }}</strong></td>
                                                <td data-label="Owner" class="small">{{ $row['owner'] }}</td>
                                                <td data-label="Status"><span class="badge bg-{{ $row['tone'] }}">{{ $row['status'] }}</span></td>
                                                <td data-label="Evidence" class="small text-muted">{{ $row['evidence'] }}</td>
                                                <td data-label="Approval Rule" class="small">{{ $row['approval_rule'] }}</td>
                                                <td data-label="Guardrail" class="small text-danger">{{ $row['guardrail'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="alert alert-light border mt-3 mb-0">
                            <strong>No slug, canonical, route, redirect, sitemap, or publish-status change is made here.</strong>
                            Manual activation only after management confirms English content, Arabic readiness, claims, internal links, and index decision.
                        </div>

                        @if (!empty($programmaticPublishReadiness['review_items']))
                            <div class="table-responsive mt-3">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Latest Review Item</th>
                                            <th>Status</th>
                                            <th>Review Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($programmaticPublishReadiness['review_items'] as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item['title'] }}</strong><br>
                                                    <small class="text-muted">{{ $item['path'] }}</small>
                                                </td>
                                                <td>
                                                    {{ $item['status'] }}<br>
                                                    <small class="text-muted">{{ $item['index_status'] }}</small>
                                                </td>
                                                <td>
                                                    @foreach ($item['warnings'] as $warning)
                                                        <span class="badge bg-light text-dark border me-1 mb-1">{{ $warning }}</span>
                                                    @endforeach
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Page</th>
                                    <th>Status</th>
                                    <th>Indexing</th>
                                    <th>Scores</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($programmaticPages as $page)
                                    <tr>
                                        <td>
                                            {{ $page->h1 ?: $page->slug }}<br>
                                            <small class="text-muted">{{ $page->url_path }}</small>
                                            @if (!empty($page->h1_ar))
                                                <br><small class="text-muted" dir="rtl">{{ $page->h1_ar }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $page->status }}</td>
                                        <td>{{ $page->index_status }}</td>
                                        <td>EN: {{ $page->seo_score_en ?: 'N/A' }}<br>AR: {{ $page->seo_score_ar ?: 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted">No controlled city/service SEO pages have been created yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="h4 mb-0">Recent Automation Logs</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Action</th>
                                    <th>Status</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td>{{ $log->action }}</td>
                                        <td><span class="badge bg-dark">{{ $log->status }}</span></td>
                                        <td>{{ $log->message }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-muted">No automation logs yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="h4 mb-0">Redirect Manager Status</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Old Path</th>
                                    <th>New Path</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($redirects as $redirect)
                                    <tr>
                                        <td>{{ $redirect->old_path }}</td>
                                        <td>{{ $redirect->new_path }}</td>
                                        <td>{{ $redirect->redirect_type }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-muted">No managed redirects have been added. Existing hardcoded redirects remain active.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .seo-automation-page {
            color: #172033;
        }

        .seo-automation-page .card {
            border: 1px solid #e6ebf2;
            border-radius: .85rem;
            overflow: hidden;
        }

        .seo-automation-page .card-header {
            background: #ffffff;
            border-bottom-color: #e6ebf2;
            min-height: 76px;
        }

        .seo-automation-page .card-header h2,
        .seo-automation-page .card-header h3 {
            line-height: 1.25;
        }

        .seo-automation-page .table th,
        .seo-automation-page .table td {
            vertical-align: top;
        }

        .seo-automation-page .badge {
            white-space: normal;
        }

        .seo-kpi-value {
            color: #172033;
            display: block;
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1.2;
            min-height: 1.7rem;
            overflow-wrap: anywhere;
        }

        .seo-action-panel {
            display: grid;
            gap: .75rem;
            min-width: 0;
            width: min(100%, 980px);
        }

        .seo-action-group {
            align-items: center;
            background: #fff;
            border: 1px solid #dbe4ef;
            border-radius: .75rem;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            justify-content: flex-start;
            padding: .65rem;
        }

        .seo-action-group-primary {
            border-color: #b9cff5;
            box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
        }

        .seo-action-group-shortcuts {
            background: #f8fafc;
        }

        .seo-action-label {
            color: #64748b;
            flex: 0 0 156px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .seo-action-panel .btn,
        .seo-action-panel form {
            max-width: 100%;
        }

        .seo-action-panel .btn {
            align-items: center;
            display: inline-flex;
            justify-content: center;
            min-width: 168px;
            white-space: nowrap;
        }

        .seo-review-anchor {
            scroll-margin-top: 96px;
        }

        .seo-action-diagnostic {
            border-left: 4px solid #2563eb !important;
        }

        .seo-action-diagnostic-meta {
            min-width: 180px;
        }

        .seo-health-card .card-header {
            min-height: 108px;
        }

        .seo-health-metric strong {
            display: block;
            font-size: 1.35rem;
            line-height: 1.2;
            margin-top: .35rem;
        }

        .seo-health-table table {
            min-width: 520px;
        }

        .seo-automation-page textarea.form-control {
            min-height: 44px;
        }

        .seo-automation-page .card-body > .row:last-child,
        .seo-automation-page .card-body > .alert:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 1199.98px) {
            .seo-action-panel {
                width: 100%;
            }
        }

        @media (max-width: 767.98px) {
            .seo-automation-page .card-header {
                min-height: auto;
            }

            .seo-action-label {
                flex-basis: 100%;
            }

            .seo-action-panel .btn {
                min-width: 0;
            }
        }

        @media (max-width: 575.98px) {
            .seo-action-group {
                align-items: stretch;
            }

            .seo-action-label,
            .seo-action-panel,
            .seo-action-panel form,
            .seo-action-panel .btn {
                width: 100%;
            }

            .seo-health-card .card-header {
                min-height: auto;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.seo-action-group-shortcuts a[href^="#"]').forEach((link) => {
                link.addEventListener('click', function (event) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (!target) {
                        return;
                    }

                    event.preventDefault();
                    window.history.replaceState(null, '', this.getAttribute('href'));
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            const modes = {
                english: ['en', 'both'],
                arabic: ['ar', 'both'],
            };
            const setRequired = (ids, enabled) => {
                ids.forEach((id) => {
                    const field = document.getElementById(id);
                    if (!field) {
                        return;
                    }

                    if (enabled) {
                        field.setAttribute('required', 'required');
                    } else {
                        field.removeAttribute('required');
                    }
                });
            };
            const bindLanguageRequired = (selectId, englishIds, arabicIds) => {
                const select = document.getElementById(selectId);
                if (!select) {
                    return;
                }

                const refresh = () => {
                    setRequired(englishIds, modes.english.includes(select.value));
                    setRequired(arabicIds, modes.arabic.includes(select.value));
                };

                select.addEventListener('change', refresh);
                refresh();
            };

            bindLanguageRequired('topic_language_mode', ['title'], ['title_ar']);
            bindLanguageRequired('programmatic_language_mode', [
                'programmatic_h1',
                'programmatic_seo_title',
                'programmatic_meta_description',
                'programmatic_intro',
                'programmatic_details',
            ], [
                'programmatic_h1_ar',
                'programmatic_seo_title_ar',
                'programmatic_meta_description_ar',
                'programmatic_intro_ar',
                'programmatic_details_ar',
            ]);

            document.querySelectorAll('[data-copy-target]').forEach((button) => {
                button.addEventListener('click', async () => {
                    const target = document.getElementById(button.getAttribute('data-copy-target'));

                    if (!target || !navigator.clipboard) {
                        return;
                    }

                    await navigator.clipboard.writeText(target.value || target.textContent || '');
                    const original = button.innerHTML;
                    button.textContent = 'Copied';

                    window.setTimeout(() => {
                        button.innerHTML = original;
                    }, 1600);
                });
            });
        });
    </script>
@endsection
