@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="admin-ai-hero mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="admin-eyebrow">PSFM AI Operations</span>
                    <h1 class="h3 mb-2">Automation Center</h1>
                    <p class="mb-0">
                        Premium control surface for lead follow-up, AI assistance, SEO automation, backlink review,
                        service requests, HR, and system health.
                    </p>
                </div>
                <div class="admin-readiness-meter text-lg-end">
                    <span class="d-block small text-uppercase">Automation readiness</span>
                    <strong>{{ $automationReadinessScore }}%</strong>
                    <div class="progress mt-2" role="progressbar" aria-label="Automation readiness score" aria-valuenow="{{ $automationReadinessScore }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $automationReadinessScore }}%"></div>
                    </div>
                    <small>Review-first setup, no unsafe auto-publish or auto-outreach.</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
                @if (\App\Support\AdminPermissions::can($admin, 'leads.view'))
                    <a href="{{ route('backend_Leads_Index') }}" class="btn btn-sm btn-light">
                        <i class="fa-solid fa-filter-circle-dollar me-1"></i> CRM Leads
                    </a>
                @endif
                @if (\App\Support\AdminPermissions::can($admin, 'seo_automation.view'))
                    <a href="{{ route('backend_Seo_Automation_Index') }}" class="btn btn-sm btn-light">
                        <i class="fa-solid fa-magnifying-glass-chart me-1"></i> SEO Automation
                    </a>
                @endif
                @if (\App\Support\AdminPermissions::can($admin, 'campaign_studio.view'))
                    <a href="{{ route('backend_Campaign_Studio_Index') }}" class="btn btn-sm btn-light">
                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Campaign Studio
                    </a>
                @endif
                @if (\App\Support\AdminPermissions::can($admin, 'qa_hub.view'))
                    <a href="{{ route('backend_Qa_Hub_Index') }}" class="btn btn-sm btn-light">
                        <i class="fa-solid fa-shield-check me-1"></i> Admin QA Hub
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('backend_Automation_Center_Report_View'))
                    <a href="{{ route('backend_Automation_Center_Report_View') }}" class="btn btn-sm btn-danger">
                        <i class="fa-solid fa-file-csv me-1"></i> Download Executive Report
                    </a>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-integration-readiness">
            @php
                $visibleIntegrationReadiness = collect($integrationReadiness)
                    ->reject(fn (array $integration): bool => ($integration['status'] ?? null) === 'missing')
                    ->values();
                $reviewReadyIntegrationCount = $visibleIntegrationReadiness
                    ->filter(fn (array $integration): bool => ($integration['status_label'] ?? null) === 'Review ready')
                    ->count();
            @endphp
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Business Tool Readiness</h2>
                    <small class="text-muted">Configured and review-ready business tools only. Status only; no connector action is triggered.</small>
                </div>
                <div class="d-flex flex-wrap gap-2 admin-readiness-summary-badges">
                    <span class="badge bg-success">{{ $visibleIntegrationReadiness->count() }} active items</span>
                    @if ($reviewReadyIntegrationCount > 0)
                        <span class="badge bg-light text-dark border">{{ $reviewReadyIntegrationCount }} review ready</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="admin-integration-grid">
                    @foreach ($visibleIntegrationReadiness as $integration)
                        <div class="admin-integration-tile">
                            <div class="admin-integration-heading d-flex align-items-start justify-content-between gap-2 mb-2">
                                <div class="admin-integration-title">
                                    <span class="small text-muted text-uppercase">{{ $integration['category'] }}</span>
                                    <h3 class="h6 mb-0">{{ $integration['label'] }}</h3>
                                </div>
                                <span class="badge admin-safe-badge bg-{{ $integration['tone'] }}">{{ $integration['status_label'] }}</span>
                            </div>
                            <p class="small text-muted mb-2">{{ $integration['admin_note'] }}</p>
                            @if (!empty($integration['required_env']))
                                <p class="small mb-2"><strong>Required env:</strong> {{ implode(', ', $integration['required_env']) }}</p>
                            @else
                                <p class="small mb-2"><strong>Required env:</strong> No API key required for this review-only workflow.</p>
                            @endif
                            <p class="small text-muted mb-0"><strong>Guardrail:</strong> {{ $integration['guardrail'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                These indicators read Laravel environment configuration only. They do not create API keys, log into external tools, sync data, publish content, build backlinks, update DNS, or change website files.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-executive-quick-actions">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Executive Quick Actions</h2>
                    <small class="text-muted">One place to run the approved admin actions for Campaign Studio, daily drafts, programmatic SEO drafts, completion work packs, and executive proof export.</small>
                </div>
                <span class="badge bg-danger">Protected admin actions</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @if (\App\Support\AdminPermissions::can($admin, 'campaign_studio.manage') && \Illuminate\Support\Facades\Route::has('backend_Campaign_Studio_Test_Connection'))
                        <div class="col-xl-3 col-md-6">
                            <form action="{{ route('backend_Campaign_Studio_Test_Connection') }}" method="POST" class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                @csrf
                                <span class="small text-muted text-uppercase">Campaign Studio</span>
                                <h3 class="h6 mt-1 mb-2">Test AI Connection</h3>
                                <p class="small text-muted flex-grow-1 mb-3">Confirm the server OpenAI connection before relying on campaign generation.</p>
                                <button class="btn btn-sm btn-outline-danger mt-auto" type="submit" onclick="return confirm('Run the Campaign Studio connection test only? This will not publish campaigns, send messages, create ads, or change public content.')">
                                    <i class="fa-solid fa-plug-circle-check me-1"></i> Test Campaign Studio Connection
                                </button>
                            </form>
                        </div>
                    @endif

                    @if (\App\Support\AdminPermissions::can($admin, 'seo_automation.generate') && \Illuminate\Support\Facades\Route::has('backend_Seo_Automation_Generate_Now'))
                        <div class="col-xl-3 col-md-6">
                            <form action="{{ route('backend_Seo_Automation_Generate_Now') }}" method="POST" class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                @csrf
                                <span class="small text-muted text-uppercase">Daily SEO drafts</span>
                                <h3 class="h6 mt-1 mb-2">Generate Review Draft</h3>
                                <p class="small text-muted flex-grow-1 mb-3">Create one admin-review SEO draft. If the queue is empty, the approved PSFM topic queue can be restored automatically.</p>
                                <button class="btn btn-sm btn-outline-primary mt-auto" type="submit" onclick="return confirm('Generate one admin-review SEO draft only? Drafts remain protected for review and this will not publish content, change sitemap URLs, redirects, or public routes.')">
                                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Generate Review Draft Now
                                </button>
                            </form>
                        </div>
                    @endif

                    @if (($admin?->type ?? null) === 'superadmin' && \App\Support\AdminPermissions::can($admin, 'seo_automation.manage') && \Illuminate\Support\Facades\Route::has('backend_Seo_Automation_Enable_Daily_Drafts'))
                        <div class="col-xl-3 col-md-6">
                            <form action="{{ route('backend_Seo_Automation_Enable_Daily_Drafts') }}" method="POST" class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                @csrf
                                <span class="small text-muted text-uppercase">Daily scheduler</span>
                                <h3 class="h6 mt-1 mb-2">Enable Review-First Daily Drafts</h3>
                                <p class="small text-muted flex-grow-1 mb-3">Switch on scheduled draft creation while forcing auto-publish off. Server cron still must run Laravel schedule.</p>
                                <input type="hidden" name="default_generation_time" value="{{ $settings?->default_generation_time ?: '09:00' }}">
                                <button class="btn btn-sm btn-outline-success mt-auto" type="submit" onclick="return confirm('Enable review-first daily SEO draft generation? Auto-publish will remain off and this will not publish content, change sitemap URLs, create backlinks, or alter public routes.')">
                                    <i class="fa-solid fa-calendar-check me-1"></i> Enable Daily Review Drafts
                                </button>
                            </form>
                        </div>
                    @endif

                    @if (($admin?->type ?? null) === 'superadmin' && \App\Support\AdminPermissions::can($admin, 'seo_automation.manage') && \Illuminate\Support\Facades\Route::has('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check'))
                        <div class="col-xl-3 col-md-6">
                            <form action="{{ route('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check') }}" method="POST" class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                @csrf
                                <span class="small text-muted text-uppercase">Cron proof</span>
                                <h3 class="h6 mt-1 mb-2">Record Daily Draft Cron Proof</h3>
                                <p class="small text-muted flex-grow-1 mb-3">Save an internal scheduler evidence log showing whether recent daily draft automation proof is present.</p>
                                <button class="btn btn-sm btn-outline-dark mt-auto" type="submit" onclick="return confirm('Record a daily draft cron proof check only? This will not generate a draft, publish content, rebuild sitemap, create backlinks, or change public routes.')">
                                    <i class="fa-solid fa-clipboard-check me-1"></i> Record Cron Proof Check
                                </button>
                            </form>
                        </div>
                    @endif

                    @if (\App\Support\AdminPermissions::can($admin, 'seo_automation.generate') && \Illuminate\Support\Facades\Route::has('backend_Seo_Automation_Programmatic_Drafts'))
                        <div class="col-xl-3 col-md-6">
                            <form action="{{ route('backend_Seo_Automation_Programmatic_Drafts') }}" method="POST" class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                @csrf
                                <span class="small text-muted text-uppercase">City + service SEO</span>
                                <h3 class="h6 mt-1 mb-2">Generate Programmatic Drafts</h3>
                                <p class="small text-muted flex-grow-1 mb-3">Prepare safe city/service page drafts for management review before any public launch decision.</p>
                                <button class="btn btn-sm btn-outline-dark mt-auto" type="submit" onclick="return confirm('Generate safe city-service drafts only? This will not publish pages, change slugs, canonicals, redirects, sitemap structure, or public design.')">
                                    <i class="fa-solid fa-city me-1"></i> Generate Programmatic Drafts
                                </button>
                            </form>
                        </div>
                    @endif

                    @if (\App\Support\AdminPermissions::can($admin, 'automation_center.manage') && \Illuminate\Support\Facades\Route::has('backend_Automation_Center_Completion_Work_Pack'))
                        <div class="col-xl-3 col-md-6">
                            <form action="{{ route('backend_Automation_Center_Completion_Work_Pack') }}" method="POST" class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                @csrf
                                <span class="small text-muted text-uppercase">Completion governance</span>
                                <h3 class="h6 mt-1 mb-2">Prepare Completion Pack</h3>
                                <p class="small text-muted flex-grow-1 mb-3">Refresh internal approval records for backlink review, Google/social packets, and Chrome/Google work orders.</p>
                                <button class="btn btn-sm btn-danger mt-auto" type="submit" onclick="return confirm('Prepare internal completion work pack only? This will not create backlinks, publish posts, log into Chrome, change Google tools, change DNS, or deploy code.')">
                                    <i class="fa-solid fa-layer-group me-1"></i> Prepare Completion Work Pack
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="small text-muted">
                    Quick actions use existing protected admin routes. They do not bypass permissions, publish public content, create backlinks, edit Google assets, connect external accounts, change DNS, or deploy code.
                </span>
                @if (\App\Support\AdminPermissions::can($admin, 'automation_center.view') && \Illuminate\Support\Facades\Route::has('backend_Automation_Center_Report_View'))
                    <a href="{{ route('backend_Automation_Center_Report_View') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-file-csv me-1"></i> Download Executive Report
                    </a>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-priority-automation-actions">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Today’s Priority Automation Actions</h2>
                    <small class="text-muted">Fast executive view for the next safe steps across leads, SEO drafts, Campaign Studio, Chrome/Google evidence, and governance.</small>
                </div>
                <span class="badge bg-danger">Action-first, approval-safe</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach (array_slice($dailyCommandQueue, 0, 4) as $command)
                        @php
                            $canOpenPriorityCommand = \App\Support\AdminPermissions::can($admin, $command['permission'])
                                && \Illuminate\Support\Facades\Route::has($command['route']);
                        @endphp
                        <div class="col-xl-3 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">Rank #{{ $command['rank'] }}</span>
                                        <h3 class="h6 mb-0">{{ $command['title'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $command['tone'] }}">{{ $command['priority'] }}</span>
                                </div>
                                <p class="small text-muted mb-2">{{ $command['command'] }}</p>
                                <p class="small mb-2"><strong>Owner:</strong> {{ $command['owner'] }}</p>
                                <p class="small mb-2"><strong>Proof:</strong> {{ $command['proof_required'] }}</p>
                                <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $command['guardrail'] }}</p>
                                @if ($canOpenPriorityCommand)
                                    <a href="{{ route($command['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">Open Action</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Priority actions organize management work only. They do not auto-send replies, publish Google Business or social posts, create backlinks, sync connectors, change DNS, or deploy websites.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-automation-goal-audit">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Automation Goal Completion Audit</h2>
                    <small class="text-muted">Requirement-by-requirement status for Campaign Studio, backlinks, programmatic pages, Google Business/social posts, daily drafts, AI admin, and Chrome account work.</small>
                </div>
                <span class="badge bg-dark">Management evidence view</span>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-stretch mb-3">
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="text-muted small">Automation Goal Evidence Score</span>
                                <span class="badge bg-{{ $automationGoalEvidenceScore['tone'] }}">{{ $automationGoalEvidenceScore['label'] }}</span>
                            </div>
                            <div class="display-6 fw-bold mt-2">{{ $automationGoalEvidenceScore['score'] }}%</div>
                            <p class="small text-muted mb-0">{{ $automationGoalEvidenceScore['summary'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100">
                            <h3 class="h6 mb-3">Evidence Mix</h3>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-success">Verified items: {{ $automationGoalEvidenceScore['verified_count'] }}</span>
                                <span class="badge bg-primary">Review-ready: {{ $automationGoalEvidenceScore['review_count'] }}</span>
                                <span class="badge bg-dark">External proof: {{ $automationGoalEvidenceScore['external_count'] }}</span>
                            </div>
                            <p class="small text-muted mt-3 mb-0">Total tracked requirements: {{ $automationGoalEvidenceScore['total'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100">
                            <h3 class="h6 mb-2">Management Next Step</h3>
                            <p class="small mb-2">{{ $automationGoalEvidenceScore['next_step'] }}</p>
                            <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $automationGoalEvidenceScore['guardrail'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0 border-top">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Requirement</th>
                                <th>Status</th>
                                <th>Evidence Weight</th>
                                <th>Evidence</th>
                                <th>Next Step</th>
                                <th>Guardrail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($automationGoalCompletionAudit as $item)
                                <tr>
                                    <td data-label="Requirement"><strong>{{ $item['requirement'] }}</strong></td>
                                    <td data-label="Status"><span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span></td>
                                    <td data-label="Evidence Weight" class="small">{{ $item['evidence_weight'] }}%</td>
                                    <td data-label="Evidence" class="small">{{ $item['evidence'] }}</td>
                                    <td data-label="Next Step" class="small">{{ $item['next_step'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $item['guardrail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Audit status is advisory and internal. External account actions, Google Business publishing, social publishing, DNS, hosting, and connector changes still require separate logged-in approval.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-goal-completion-proof-matrix">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Goal Completion Proof Matrix</h2>
                    <small class="text-muted">Separates internally completed admin work from Chrome/manual proof still required for Google, social, backlinks, and publishing actions.</small>
                </div>
                <span class="badge bg-danger">Final proof control</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Goal Area</th>
                                <th>Completion State</th>
                                <th>Evidence</th>
                                <th>Next Proof Action</th>
                                <th>External Dependency</th>
                                <th>Open</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($goalCompletionProofMatrix as $item)
                                @php
                                    $canOpenProofArea = \App\Support\AdminPermissions::can($admin, $item['permission'])
                                        && \Illuminate\Support\Facades\Route::has($item['route']);
                                @endphp
                                <tr>
                                    <td data-label="Goal Area">
                                        <strong>{{ $item['requirement'] }}</strong>
                                        <div class="small text-muted">{{ $item['owner'] }}</div>
                                    </td>
                                    <td data-label="Completion State">
                                        <span class="badge bg-{{ $item['tone'] }}">{{ $item['completion_state'] }}</span>
                                        <div class="small text-muted mt-1">{{ $item['evidence_strength'] }}/100 evidence strength</div>
                                    </td>
                                    <td data-label="Evidence" class="small">{{ $item['current_proof'] }}</td>
                                    <td data-label="Next Proof Action" class="small">{{ $item['next_proof_action'] }}</td>
                                    <td data-label="External Dependency" class="small">
                                        {{ $item['external_dependency'] }}
                                        <div class="text-danger mt-2"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</div>
                                    </td>
                                    <td data-label="Open">
                                        @if ($canOpenProofArea)
                                            <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary">Open Area</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This matrix is an internal completion gate. It does not log into Chrome, publish Google Business or social posts, create backlinks, change Search Console/GTM/GA, alter DNS, deploy code, or publish SEO pages.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-final-go-no-go-gate">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Final Automation Go / No-Go Gate</h2>
                    <small class="text-muted">Executive gate showing whether the full automation objective is proven complete or still requires manual evidence.</small>
                </div>
                <span class="badge bg-{{ $finalAutomationGoNoGoGate['tone'] }}">{{ $finalAutomationGoNoGoGate['decision'] }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-stretch">
                    <div class="col-lg-3">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <span class="small text-muted">Evidence Score</span>
                            <div class="display-6 fw-bold mt-2">{{ $finalAutomationGoNoGoGate['score'] }}%</div>
                            <p class="small text-muted mb-0">Lowest proof strength: {{ $finalAutomationGoNoGoGate['lowest_evidence_strength'] }}/100</p>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="small text-muted">Verified Areas</span>
                            <h3 class="h4 mt-2 mb-1">{{ $finalAutomationGoNoGoGate['verified_count'] }}</h3>
                            <p class="small text-muted mb-0">Internally verified requirement(s).</p>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="small text-muted">Remaining Blocks</span>
                            <h3 class="h4 mt-2 mb-1">{{ $finalAutomationGoNoGoGate['blocked_count'] }}</h3>
                            <p class="small text-muted mb-0">Requirement(s) still need proof.</p>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="small text-muted">Manual Proof Items</span>
                            <h3 class="h4 mt-2 mb-1">{{ $finalAutomationGoNoGoGate['manual_proof_count'] }}</h3>
                            <p class="small text-muted mb-0">Chrome/manual/external evidence item(s).</p>
                        </div>
                    </div>
                </div>
                <div class="alert alert-light border mt-3 mb-0">
                    <strong>Decision summary:</strong> {{ $finalAutomationGoNoGoGate['summary'] }}
                    <div class="small text-muted mt-2"><strong>Next action:</strong> {{ $finalAutomationGoNoGoGate['next_action'] }}</div>
                </div>
                @if (!empty($finalAutomationGoNoGoGate['top_blockers']))
                    <div class="table-responsive mt-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Blocker</th>
                                    <th>State</th>
                                    <th>Next Action</th>
                                    <th>Proof Required</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($finalAutomationGoNoGoGate['top_blockers'] as $blocker)
                                    <tr>
                                        <td data-label="Blocker"><strong>{{ $blocker['requirement'] }}</strong></td>
                                        <td data-label="State"><span class="badge bg-warning text-dark">{{ $blocker['state'] }}</span></td>
                                        <td data-label="Next Action" class="small">{{ $blocker['next_action'] }}</td>
                                        <td data-label="Proof Required" class="small">{{ $blocker['proof_required'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="card-footer bg-white small text-danger">
                <strong>Guardrail:</strong> {{ $finalAutomationGoNoGoGate['guardrail'] }}
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-remaining-completion-actions">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Remaining Completion Actions</h2>
                    <small class="text-muted">Ranked next steps required before management can treat the automation, Chrome, Google, publishing, and authority workflow as complete.</small>
                </div>
                <span class="badge bg-warning text-dark">Finish proof first</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($remainingCompletionActions as $action)
                        @php
                            $canOpenRemainingAction = \App\Support\AdminPermissions::can($admin, $action['permission'])
                                && \Illuminate\Support\Facades\Route::has($action['route']);
                        @endphp
                        <div class="col-xl-4 col-md-6">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column bg-light">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">Rank #{{ $action['rank'] }} | {{ $action['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $action['title'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $action['tone'] }}">{{ $action['priority'] }}</span>
                                </div>
                                <p class="small mb-2"><strong>Deadline:</strong> {{ $action['deadline'] }}</p>
                                <p class="small mb-2"><strong>Action:</strong> {{ $action['action'] }}</p>
                                <p class="small mb-2"><strong>Proof required:</strong> {{ $action['proof_required'] }}</p>
                                <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $action['guardrail'] }}</p>
                                @if ($canOpenRemainingAction)
                                    <a href="{{ route($action['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">Open Next Step</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Completion actions are internal management tasks only. They do not complete browser login, publish content, create backlinks, change Google tools, change DNS, deploy code, or bypass approval gates.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-executive-automation-command-center">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Executive Automation Command Center</h2>
                    <small class="text-muted">One management view for Campaign Studio, daily drafts, programmatic SEO pages, backlink authority, Google/social publishing, Chrome access, and CRM follow-up control.</small>
                </div>
                <span class="badge bg-danger">Approval-first command view</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($executiveAutomationCommandCenter as $item)
                        @php
                            $canOpenCommandArea = \App\Support\AdminPermissions::can($admin, $item['permission'])
                                && \Illuminate\Support\Facades\Route::has($item['route']);
                        @endphp
                        <div class="col-xl-4 col-md-6">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column bg-light">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $item['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $item['area'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                </div>
                                <div class="d-flex align-items-end gap-2 mb-2">
                                    <strong class="h3 mb-0">{{ $item['score'] }}</strong>
                                    <span class="small text-muted mb-1">/100 readiness</span>
                                </div>
                                <p class="small mb-2"><strong>Next action:</strong> {{ $item['next_step'] }}</p>
                                <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                                @if ($canOpenCommandArea)
                                    <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">Open Control Area</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This command center organizes decisions only. It does not auto-send CRM replies, publish blogs, create backlinks, edit Google Business, publish GTM, submit Search Console data, change DNS, connect accounts, or deploy website code.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-capability-matrix">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Admin Capability Matrix</h2>
                    <small class="text-muted">Active / review-only / external-access status for Campaign Studio, CRM AI review, SEO drafts, programmatic pages, backlinks, Google posts, and Chrome account work.</small>
                </div>
                <span class="badge bg-danger">Executive control layer</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Capability</th>
                                <th>Status</th>
                                <th>Mode</th>
                                <th>Owner</th>
                                <th>Evidence</th>
                                <th>Next Step</th>
                                <th>Control</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aiAdminCapabilityMatrix as $item)
                                @php
                                    $canOpenCapability = \App\Support\AdminPermissions::can($admin, $item['permission'])
                                        && \Illuminate\Support\Facades\Route::has($item['route']);
                                @endphp
                                <tr>
                                    <td data-label="Capability"><strong>{{ $item['capability'] }}</strong></td>
                                    <td data-label="Status"><span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span></td>
                                    <td data-label="Mode" class="small">{{ $item['mode'] }}</td>
                                    <td data-label="Owner" class="small">{{ $item['owner'] }}</td>
                                    <td data-label="Evidence" class="small">{{ $item['evidence'] }}</td>
                                    <td data-label="Next Step" class="small">{{ $item['next_step'] }}</td>
                                    <td data-label="Control" class="small">
                                        <div class="text-danger mb-2"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</div>
                                        @if ($canOpenCapability)
                                            <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                No external connector, public publishing, backlink, DNS, hosting, Google account, WhatsApp, or website change is triggered from this matrix.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-lead-response-sop">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Lead Response SOP Board</h2>
                    <small class="text-muted">Same-day CRM response workflow for AI-assisted lead review, reply approval, operations scope review, and notification health.</small>
                </div>
                <span class="badge bg-danger">No auto-send</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Stage</th>
                            <th>Priority</th>
                            <th>Owner / Time</th>
                            <th>AI Assist</th>
                            <th>Human Check</th>
                            <th>Proof Required</th>
                            <th>Control</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aiLeadResponseSop as $stage)
                            @php
                                $canOpenLeadSop = \App\Support\AdminPermissions::can($admin, $stage['permission'])
                                    && \Illuminate\Support\Facades\Route::has($stage['route']);
                            @endphp
                            <tr>
                                <td data-label="Stage">
                                    <strong class="d-block">{{ $stage['stage'] }}</strong>
                                    <small class="text-muted">{{ $stage['signal'] }}</small>
                                </td>
                                <td data-label="Priority">
                                    <span class="badge bg-{{ $stage['tone'] }}">{{ $stage['priority'] }}</span>
                                </td>
                                <td data-label="Owner / Time" class="small">
                                    <strong class="d-block">{{ $stage['owner'] }}</strong>
                                    <span class="text-muted">{{ $stage['target_time'] }}</span>
                                </td>
                                <td data-label="AI Assist" class="small">{{ $stage['ai_assist'] }}</td>
                                <td data-label="Human Check" class="small">{{ $stage['human_check'] }}</td>
                                <td data-label="Proof Required" class="small">{{ $stage['proof_required'] }}</td>
                                <td data-label="Control" class="small">
                                    <div class="text-danger mb-2"><strong>Guardrail:</strong> {{ $stage['guardrail'] }}</div>
                                    @if ($canOpenLeadSop)
                                        <a href="{{ route($stage['route']) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                    @else
                                        <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white small text-muted">
                This SOP board supports human-reviewed sales operations only. It does not send WhatsApp/email replies, delete leads, change SMTP/DNS, export contacts, or sync external CRM tools.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-growth-automation-board">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Growth Automation Control Board</h2>
                    <small class="text-muted">Campaign Studio, programmatic pages, daily drafts, backlink review, Google Business/social post drafts, and AI admin readiness in one governed view.</small>
                </div>
                <span class="badge bg-danger">Approval-first automation</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($growthAutomationControlBoard as $item)
                        @php
                            $canOpenGrowthItem = \App\Support\AdminPermissions::can($admin, $item['permission'])
                                && \Illuminate\Support\Facades\Route::has($item['route']);
                        @endphp
                        <div class="col-xl-4 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $item['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $item['title'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                </div>
                                <div class="d-flex align-items-end gap-2 mb-2">
                                    <strong class="h3 mb-0">{{ number_format($item['metric']) }}</strong>
                                    <span class="small text-muted mb-1">{{ $item['metric_label'] }}</span>
                                </div>
                                <p class="small text-muted mb-2">{{ $item['next_action'] }}</p>
                                <p class="small mb-2"><strong>Approval:</strong> {{ $item['approval_gate'] }}</p>
                                <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                                @if ($canOpenGrowthItem)
                                    <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">Open Module</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="small text-muted">
                    This board coordinates approved work only. It does not create backlinks, publish Google Business or social posts, connect external accounts, or change public website routes.
                </span>
                @if (\App\Support\AdminPermissions::can($admin, 'automation_center.manage'))
                    <div class="d-flex flex-wrap gap-2">
                        <form action="{{ route('backend_Automation_Center_Completion_Work_Pack') }}" method="POST" class="mb-0">
                            @csrf
                            <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Prepare the internal completion work pack for backlinks, Google/social approval packets, and Chrome/Google work orders only? This will not publish posts, create backlinks, connect accounts, log into Chrome, change DNS, publish GTM, or deploy code.')">
                                <i class="fa-solid fa-layer-group me-1"></i> Prepare Completion Work Pack
                            </button>
                        </form>
                        <form action="{{ route('backend_Automation_Center_Social_Posts_Approval_Packet') }}" method="POST" class="mb-0">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Generate internal Google Business and social post approval items only? This will not publish posts, connect accounts, send messages, or change Google Business Profile data.')">
                                <i class="fa-solid fa-clipboard-check me-1"></i> Prepare Post Approval Packet
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-chrome-publishing-checklist">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Chrome / Google Manual Publishing Checklist</h2>
                    <small class="text-muted">Execution checklist for approved Google Business, LinkedIn, website, and WhatsApp posts after human review.</small>
                </div>
                <span class="badge bg-dark">Browser action required</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($chromePublishingChecklist as $item)
                        <div class="col-xl-3 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $item['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $item['step'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $item['tone'] }}">{{ $item['priority'] }}</span>
                                </div>
                                <p class="small mb-2"><strong>Status:</strong> {{ $item['status'] }}</p>
                                <p class="small text-muted mb-2">{{ $item['action'] }}</p>
                                <p class="small mb-2"><strong>Proof:</strong> {{ $item['proof'] }}</p>
                                <p class="small text-danger mt-auto mb-0"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This checklist prepares manual execution only. It does not publish Google Business posts, send WhatsApp messages, connect accounts, create backlinks, change verification, or modify public website routes.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-chrome-direct-access-launchpad">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Chrome Direct Access Launchpad</h2>
                    <small class="text-muted">Official Google destinations, account checks, and proof requirements for browser-only work.</small>
                </div>
                <span class="badge bg-dark">Manual external access</span>
            </div>
            <div class="card-body">
                <div class="border rounded-3 p-3 mb-3 bg-light">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                        <div>
                            <span class="small text-muted text-uppercase">Chrome / Google governance</span>
                            <h3 class="h5 mb-1">Chrome Direct Access Readiness Scorecard</h3>
                            <p class="small text-muted mb-0">{{ $chromeDirectAccessReadinessScorecard['summary'] }}</p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge bg-{{ $chromeDirectAccessReadinessScorecard['tone'] }}">{{ $chromeDirectAccessReadinessScorecard['label'] }}</span>
                            <div class="display-6 fw-bold text-dark">{{ $chromeDirectAccessReadinessScorecard['score'] }}/100</div>
                        </div>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-sm-6 col-xl-3">
                            <div class="border rounded p-2 h-100 bg-white">
                                <span class="small text-muted">Official destinations</span>
                                <strong class="d-block">{{ $chromeDirectAccessReadinessScorecard['official_destination_count'] }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="border rounded p-2 h-100 bg-white">
                                <span class="small text-muted">Work orders</span>
                                <strong class="d-block">{{ $chromeDirectAccessReadinessScorecard['work_order_count'] }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="border rounded p-2 h-100 bg-white">
                                <span class="small text-muted">Evidence logs</span>
                                <strong class="d-block">{{ $chromeDirectAccessReadinessScorecard['evidence_count'] }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="border rounded p-2 h-100 bg-white">
                                <span class="small text-muted">Completed proof</span>
                                <strong class="d-block">{{ $chromeDirectAccessReadinessScorecard['completed_evidence_count'] }}</strong>
                            </div>
                        </div>
                    </div>
                    <p class="small mt-3 mb-1"><strong>Next safe action:</strong> {{ $chromeDirectAccessReadinessScorecard['next_step'] }}</p>
                    <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $chromeDirectAccessReadinessScorecard['guardrail'] }}</p>
                </div>
                <div class="row g-3">
                    @foreach ($chromeDirectAccessLaunchpad as $item)
                        <div class="col-xl-4 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $item['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $item['tool'] }}</h3>
                                        <small class="text-muted">{{ $item['decision_key'] }}</small>
                                    </div>
                                    <span class="badge bg-{{ $item['tone'] }}">{{ $item['priority'] }}</span>
                                </div>
                                <p class="small mb-2">
                                    <strong>Work order:</strong>
                                    <span class="badge bg-{{ $item['work_order_tone'] }}">{{ $item['work_order_status'] }}</span>
                                </p>
                                <p class="small mb-2"><strong>Account check:</strong> {{ $item['account_check'] }}</p>
                                <p class="small mb-2"><strong>Proof:</strong> {{ $item['proof_required'] }}</p>
                                <p class="small mb-2"><strong>Last evidence:</strong> {{ $item['last_evidence'] }}</p>
                                <p class="small mb-2"><strong>Follow-up:</strong> {{ $item['follow_up_date'] }}</p>
                                <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                                <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary mt-auto" target="_blank" rel="noopener noreferrer">
                                    Open in Chrome
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="small text-muted">
                    Launchpad links open official destinations only. They do not log in, publish, connect accounts, change DNS, submit sitemaps, edit Google profiles, or deploy website code.
                </span>
                @if (\App\Support\AdminPermissions::can($admin, 'automation_center.manage'))
                    <form action="{{ route('backend_Automation_Center_Chrome_Google_Work_Orders') }}" method="POST" class="mb-0">
                        @csrf
                        <button class="btn btn-sm btn-outline-dark" type="submit" onclick="return confirm('Create internal Chrome and Google direct-access work orders only? This will not log in, publish, edit Google profiles, connect accounts, change DNS, submit sitemaps, or deploy code.')">
                            <i class="fa-solid fa-list-check me-1"></i> Prepare Chrome / Google Work Orders
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-chrome-direct-access-runbook">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Chrome Direct Access Execution Runbook</h2>
                    <small class="text-muted">Step-by-step browser sequence for approved Google Business, Analytics, GTM, Search Console, social, backlink, and evidence tasks.</small>
                </div>
                <span class="badge bg-danger">Manual execution guide</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Step</th>
                                <th>Phase</th>
                                <th>Instruction</th>
                                <th>Proof Required</th>
                                <th>Guardrail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($chromeDirectAccessExecutionRunbook as $step)
                                <tr>
                                    <td data-label="Step">
                                        <span class="badge bg-{{ $step['tone'] }}">#{{ $step['step'] }}</span>
                                        <strong class="d-block mt-2">{{ $step['title'] }}</strong>
                                        <span class="small text-muted">{{ $step['owner'] }}</span>
                                    </td>
                                    <td data-label="Phase" class="small">
                                        {{ $step['phase'] }}
                                        <span class="d-block text-muted">{{ $step['status'] }}</span>
                                    </td>
                                    <td data-label="Instruction" class="small">{{ $step['instruction'] }}</td>
                                    <td data-label="Proof Required" class="small">{{ $step['proof_required'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $step['guardrail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This runbook is a staff execution guide only. It does not control Chrome, bypass login, publish posts, create backlinks, submit sitemaps, publish GTM, change Google profiles, change DNS, or deploy code.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-google-measurement-profile-board">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Google Measurement and Profile Verification</h2>
                    <small class="text-muted">{{ $googleMeasurementProfileBoard['summary'] }}</small>
                </div>
                <span class="badge bg-danger">Keep accounts separate</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    @foreach ($googleMeasurementProfileBoard['domains'] as $domain)
                        <div class="col-xl-4">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column bg-light">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $domain['label'] }}</span>
                                        <h3 class="h6 mb-0">{{ $domain['domain'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $domain['tone'] }}">{{ $domain['priority'] }}</span>
                                </div>
                                <p class="small mb-2"><strong>GA4:</strong> {{ $domain['ga4_id'] }}</p>
                                <p class="small mb-2"><strong>GTM:</strong> {{ $domain['gtm_status'] }}</p>
                                <p class="small mb-2"><strong>Search Console:</strong> {{ $domain['search_console_properties'] }}</p>
                                <p class="small mb-2"><strong>Sitemap:</strong> {{ $domain['sitemap'] }}</p>
                                <p class="small mb-2"><strong>Proof:</strong> {{ $domain['proof_required'] }}</p>
                                @if (!empty($domain['current_issue']))
                                    <p class="small mb-2"><strong>Current issue:</strong> {{ $domain['current_issue'] }}</p>
                                @endif
                                @if (!empty($domain['next_step']))
                                    <p class="small mb-2"><strong>Next safe action:</strong> {{ $domain['next_step'] }}</p>
                                @endif
                                <p class="small text-danger mt-auto mb-0"><strong>Guardrail:</strong> {{ $domain['guardrail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @php
                    $businessProfile = $googleMeasurementProfileBoard['business_profile'];
                @endphp
                <div class="border rounded-3 p-3">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                        <div>
                            <span class="small text-muted text-uppercase">{{ $businessProfile['owner'] }}</span>
                            <h3 class="h6 mb-1">{{ $businessProfile['title'] }}</h3>
                            <p class="small text-muted mb-0">{{ $businessProfile['location'] }}</p>
                        </div>
                        <span class="badge bg-{{ $businessProfile['tone'] }}">{{ $businessProfile['priority'] }}</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <div class="small text-muted">English name</div>
                            <strong>{{ $businessProfile['english_name'] }}</strong>
                        </div>
                        <div class="col-lg-4">
                            <div class="small text-muted">Arabic name</div>
                            <strong>{{ $businessProfile['arabic_name'] }}</strong>
                        </div>
                        <div class="col-lg-4">
                            <div class="small text-muted">Website</div>
                            <strong>{{ $businessProfile['website'] }}</strong>
                        </div>
                        <div class="col-lg-4">
                            <div class="small text-muted">Primary phone</div>
                            <strong>{{ $businessProfile['primary_phone'] }}</strong>
                        </div>
                        <div class="col-lg-4">
                            <div class="small text-muted">Secondary phone</div>
                            <strong>{{ $businessProfile['secondary_phone'] }}</strong>
                        </div>
                        <div class="col-lg-4">
                            <div class="small text-muted">Required proof</div>
                            <span class="small">{{ $businessProfile['proof_required'] }}</span>
                        </div>
                    </div>
                    <p class="small text-danger mb-0 mt-3"><strong>Guardrail:</strong> {{ $businessProfile['guardrail'] }}</p>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This board is for verification only. It does not create Google properties, publish GTM, submit sitemaps, edit Google Business Profile, change DNS, or alter website code.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-premium-gtm-repair-checklist">
            <div class="card-header bg-white d-flex flex-wrap align-items-start justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">{{ $premiumGtmRepairExecutionChecklist['title'] }}</h2>
                    <small class="text-muted">{{ $premiumGtmRepairExecutionChecklist['summary'] }}</small>
                </div>
                <span class="badge bg-danger">{{ $premiumGtmRepairExecutionChecklist['approval_badge'] }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <div class="small text-muted">Container</div>
                            <strong>{{ $premiumGtmRepairExecutionChecklist['container'] }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <div class="small text-muted">Clean workspace</div>
                            <strong>{{ $premiumGtmRepairExecutionChecklist['workspace'] }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <div class="small text-muted">GA4 stream</div>
                            <strong>{{ $premiumGtmRepairExecutionChecklist['ga4_id'] }}</strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <div class="small text-muted">Publish version name</div>
                            <strong>{{ $premiumGtmRepairExecutionChecklist['version_name'] }}</strong>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    @foreach ($premiumGtmRepairExecutionChecklist['steps'] as $step)
                        <div class="col-lg-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $step['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $step['label'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $step['tone'] }}">{{ $step['status'] }}</span>
                                </div>
                                <p class="small mb-2">{{ $step['detail'] }}</p>
                                <p class="small text-muted mb-0"><strong>Proof:</strong> {{ $step['proof'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="alert alert-warning mb-0">
                    <strong>Stop conditions:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($premiumGtmRepairExecutionChecklist['stop_conditions'] as $condition)
                            <li>{{ $condition }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="card-footer bg-white small text-danger">
                <strong>Guardrail:</strong> {{ $premiumGtmRepairExecutionChecklist['guardrail'] }}
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-live-rollout-readiness-board">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Live Rollout Readiness Board</h2>
                    <small class="text-muted">Backup-first deployment gate for the pending Premium admin Automation Center package.</small>
                </div>
                <span class="badge bg-dark">Deployment approval required</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <span class="small text-muted text-uppercase">Pending package</span>
                            <strong class="d-block mt-1">{{ $liveRolloutReadinessBoard['package'] }}</strong>
                            <p class="small text-muted mb-0 mt-2">{{ $liveRolloutReadinessBoard['scope'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="small text-muted text-uppercase">Allowed remote root</span>
                            <strong class="d-block mt-1">{{ $liveRolloutReadinessBoard['remote_root'] }}</strong>
                            <p class="small text-danger mb-0 mt-2">Premium production only.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="small text-muted text-uppercase">Current blocker</span>
                            <p class="small mb-0 mt-1">{{ $liveRolloutReadinessBoard['blocked_reason'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Gate</th>
                                <th>Status</th>
                                <th>Owner</th>
                                <th>Detail</th>
                                <th>Guardrail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($liveRolloutReadinessBoard['checks'] as $check)
                                <tr>
                                    <td data-label="Gate"><strong>{{ $check['label'] }}</strong></td>
                                    <td data-label="Status"><span class="badge bg-{{ $check['tone'] }}">{{ $check['status'] }}</span></td>
                                    <td data-label="Owner" class="small">{{ $check['owner'] }}</td>
                                    <td data-label="Detail" class="small">{{ $check['detail'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $check['guardrail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This rollout board is advisory and internal. It does not upload files, clear live caches, run migrations, change DNS, deploy Vercel, edit Google, publish content, or modify psfm-sa.com / psfmbd.com.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-chrome-google-follow-up-board">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Chrome / Google Evidence Follow-up Board</h2>
                    <small class="text-muted">Management follow-ups from logged Google Business, Analytics, GTM, Search Console, and SEO evidence.</small>
                </div>
                <span class="badge bg-success">Evidence-driven next actions</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Work Item</th>
                                <th>Status</th>
                                <th>Owner</th>
                                <th>Follow-up</th>
                                <th>Evidence</th>
                                <th>Next Step</th>
                                <th>Guardrail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($chromeGoogleFollowUpBoard as $item)
                                <tr>
                                    <td data-label="Work Item">
                                        <strong class="d-block">{{ $item['title'] }}</strong>
                                        <small class="text-muted">{{ $item['decision_key'] }}</small>
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                        <span class="small d-block text-muted">{{ $item['priority'] }} priority</span>
                                    </td>
                                    <td data-label="Owner" class="small">{{ $item['owner'] }}</td>
                                    <td data-label="Follow-up" class="small">{{ $item['follow_up_date'] }}</td>
                                    <td data-label="Evidence" class="small text-muted">{{ $item['evidence_note'] }}</td>
                                    <td data-label="Next Step" class="small">{{ $item['next_step'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $item['guardrail'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-muted">No Chrome or Google evidence has been logged yet. Use the launchpad and evidence log after manual browser checks.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This board turns evidence into management follow-up only. It does not edit Google Business, publish GTM, submit sitemaps, create backlinks, post to social media, or change website code.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-social-publishing-readiness">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Google Business / Social Manual Publishing Readiness</h2>
                    <small class="text-muted">Approval packet status, CTA, proof requirement, and evidence follow-up for manual Chrome publishing.</small>
                </div>
                <span class="badge bg-danger">Manual publish only</span>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-stretch">
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="small text-muted">Publishing Readiness Scorecard</span>
                                <span class="badge bg-{{ $socialPublishingReadinessScorecard['tone'] }}">{{ $socialPublishingReadinessScorecard['label'] }}</span>
                            </div>
                            <div class="display-6 fw-bold mt-2">{{ $socialPublishingReadinessScorecard['score'] }}/100</div>
                            <p class="small text-muted mb-0">{{ $socialPublishingReadinessScorecard['summary'] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100">
                            <h3 class="h6 mb-3">Manual Publishing Controls</h3>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary">Channels: {{ $socialPublishingReadinessScorecard['channel_count'] }}</span>
                                <span class="badge bg-success">Approval packets: {{ $socialPublishingReadinessScorecard['approval_ready_count'] }}</span>
                                <span class="badge bg-dark">Evidence logs: {{ $socialPublishingReadinessScorecard['evidence_count'] }}</span>
                            </div>
                            <p class="small text-muted mt-3 mb-0">Google Business packet: {{ $socialPublishingReadinessScorecard['google_business_ready'] ? 'Ready for approval review' : 'Not generated yet' }}.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="border rounded-3 p-3 h-100">
                            <h3 class="h6 mb-2">Next Safe Action</h3>
                            <p class="small mb-2">{{ $socialPublishingReadinessScorecard['next_step'] }}</p>
                            <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $socialPublishingReadinessScorecard['guardrail'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0 border-top">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Platform</th>
                                <th>Status</th>
                                <th>CTA</th>
                                <th>Approval Gate</th>
                                <th>Proof Required</th>
                                <th>Last Evidence</th>
                                <th>Follow-up</th>
                                <th>Guardrail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($socialPublishingReadinessBoard as $item)
                                <tr>
                                    <td data-label="Platform">
                                        <strong class="d-block">{{ $item['platform'] }}</strong>
                                        <small class="text-muted">{{ $item['decision_key'] }}</small>
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                        <span class="small d-block text-muted">{{ $item['priority'] }} priority</span>
                                    </td>
                                    <td data-label="CTA" class="small">{{ $item['cta'] }}</td>
                                    <td data-label="Approval Gate" class="small">{{ $item['approval_gate'] }}</td>
                                    <td data-label="Proof Required" class="small">{{ $item['proof_required'] }}</td>
                                    <td data-label="Last Evidence" class="small text-muted">{{ $item['last_evidence'] }}</td>
                                    <td data-label="Follow-up" class="small">{{ $item['follow_up_date'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $item['guardrail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This board organizes approved manual publishing work only. It does not publish Google Business or social posts, send WhatsApp messages, create backlinks, edit Google profiles, or connect external accounts.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-social-post-packets">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Google Business / Social Ready-to-Copy Post Packets</h2>
                    <small class="text-muted">Approved-style post drafts for manual review and publishing from the correct logged-in account.</small>
                </div>
                <span class="badge bg-dark">Copy only - no auto publish</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($socialPublishingContentPackets as $packet)
                        <div class="col-xl-6">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $packet['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $packet['platform'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $packet['tone'] }}">{{ $packet['priority'] }}</span>
                                </div>
                                <p class="small mb-2"><strong>Title:</strong> {{ $packet['title'] }}</p>
                                <div class="bg-light border rounded p-2 mb-2">
                                    <p class="small mb-0">{{ $packet['body'] }}</p>
                                </div>
                                <div class="bg-light border rounded p-2 mb-2" dir="rtl">
                                    <p class="small mb-0">{{ $packet['arabic_body'] }}</p>
                                </div>
                                <p class="small mb-2"><strong>CTA:</strong> {{ $packet['cta'] }}</p>
                                <p class="small mb-2"><strong>Link:</strong> {{ $packet['link'] }}</p>
                                <p class="small mb-2"><strong>Image guidance:</strong> {{ $packet['image_guidance'] }}</p>
                                <p class="small mb-2"><strong>Proof:</strong> {{ $packet['proof_required'] }}</p>
                                <p class="small text-danger mt-auto mb-0"><strong>Guardrail:</strong> {{ $packet['guardrail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                These packets are draft copy for human approval. They do not publish Google Business posts, LinkedIn posts, WhatsApp messages, website content, reviews, ratings, profile edits, or account changes.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-social-manual-launch-pack">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Google Business and Social Manual Launch Pack</h2>
                    <small class="text-muted">Paste fields, browser steps, stop conditions, and proof requirements for safe Chrome execution.</small>
                </div>
                <span class="badge bg-danger">Manual publish only</span>
            </div>
            <div class="card-body">
                <div class="alert alert-warning small mb-3">
                    <strong>Safety gate:</strong> This pack does not publish Google Business or social posts, send WhatsApp messages, create backlinks, change Google profile data, connect accounts, or deploy website code.
                </div>
                <div class="accordion" id="socialManualLaunchAccordion">
                    @foreach ($socialPublishingManualLaunchPack as $index => $pack)
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="socialManualLaunchHeading{{ $index }}">
                                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#socialManualLaunchCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="socialManualLaunchCollapse{{ $index }}">
                                    <span class="badge bg-{{ $pack['tone'] }} me-2">{{ $pack['priority'] }}</span>
                                    {{ $pack['platform'] }}
                                </button>
                            </h3>
                            <div id="socialManualLaunchCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="socialManualLaunchHeading{{ $index }}" data-bs-parent="#socialManualLaunchAccordion">
                                <div class="accordion-body">
                                    <div class="row g-3">
                                        <div class="col-lg-4">
                                            <div class="border rounded-3 p-3 h-100">
                                                <h4 class="h6">Account Check</h4>
                                                <p class="small mb-3">{{ $pack['account_check'] }}</p>
                                                <h4 class="h6">Copy Source</h4>
                                                <p class="small mb-0">{{ $pack['copy_source'] }}</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="border rounded-3 p-3 h-100">
                                                <h4 class="h6">Paste Fields</h4>
                                                <ul class="small mb-0 ps-3">
                                                    @foreach ($pack['paste_fields'] as $field)
                                                        <li>{{ $field }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="border rounded-3 p-3 h-100">
                                                <h4 class="h6">Proof Required</h4>
                                                <p class="small mb-2">{{ $pack['proof_required'] }}</p>
                                                <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $pack['guardrail'] }}</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="bg-light border rounded-3 p-3 h-100">
                                                <h4 class="h6">Manual Steps</h4>
                                                <ol class="small mb-0 ps-3">
                                                    @foreach ($pack['manual_steps'] as $step)
                                                        <li>{{ $step }}</li>
                                                    @endforeach
                                                </ol>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="border border-danger rounded-3 p-3 h-100">
                                                <h4 class="h6 text-danger">Stop Conditions</h4>
                                                <ul class="small mb-0 ps-3">
                                                    @foreach ($pack['stop_if'] as $condition)
                                                        <li>{{ $condition }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Use this pack only after management approval. Evidence must be recorded in the Decision Evidence Log after any manual browser action.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-executive-ai-dashboard">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Executive AI Dashboard</h2>
                    <small class="text-muted">Management snapshot for approval status, workload risk, connector readiness, and automation safety.</small>
                </div>
                <span class="badge bg-dark">Review-only visual summary</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($executiveAiCharts as $chart)
                        <div class="col-xl-3 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $chart['status'] }}</span>
                                        <h3 class="h6 mb-0">{{ $chart['title'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $chart['tone'] }}">{{ $chart['summary_value'] }}</span>
                                </div>
                                <p class="small text-muted mb-3">{{ $chart['insight'] }}</p>
                                <div class="mt-auto">
                                    @foreach ($chart['segments'] as $segment)
                                        <div class="mb-2">
                                            <div class="d-flex justify-content-between gap-2 small mb-1">
                                                <span>{{ $segment['label'] }}</span>
                                                <strong>{{ number_format($segment['value']) }}</strong>
                                            </div>
                                            <div class="progress" style="height: 8px;" role="progressbar" aria-label="{{ $chart['title'] }} {{ $segment['label'] }}" aria-valuenow="{{ $segment['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-bar bg-{{ $segment['tone'] }}" style="width: {{ $segment['percent'] }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="small text-danger mt-3">
                                        <strong>Guardrail:</strong> {{ $chart['guardrail'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-management-kpi-snapshot">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Management KPI Snapshot</h2>
                    <small class="text-muted">Compact operating scorecard for CRM response, SEO assets, AI approvals, evidence, connectors, and email risk.</small>
                </div>
                <span class="badge bg-dark">Executive scorecard</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($managementKpiSnapshot as $kpi)
                        <div class="col-xl-3 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $kpi['owner'] }}</span>
                                        <h3 class="h6 mb-0">{{ $kpi['label'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $kpi['tone'] }}">{{ $kpi['priority'] }}</span>
                                </div>
                                <div class="d-flex align-items-end gap-2 mb-2">
                                    <strong class="h3 mb-0">{{ number_format($kpi['value']) }}</strong>
                                    <span class="small text-muted mb-1">{{ $kpi['unit'] }}</span>
                                </div>
                                <p class="small text-muted flex-grow-1 mb-3">{{ $kpi['insight'] }}</p>
                                <div class="small text-danger">
                                    <strong>Guardrail:</strong> {{ $kpi['guardrail'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                KPI cards are internal monitoring only. They do not update leads, publish content, connect apps, export contacts, or change infrastructure.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-daily-automation-sop">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Daily AI Operations SOP</h2>
                    <small class="text-muted">Repeatable staff routine for CRM, daily drafts, Campaign Studio, programmatic pages, backlink review, Google/social proof, Chrome evidence, and weekly executive review.</small>
                </div>
                <span class="badge bg-dark">Operating discipline</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($dailyAutomationOperatingSop as $step)
                        @php
                            $canOpenSopStep = \App\Support\AdminPermissions::can($admin, $step['permission'])
                                && \Illuminate\Support\Facades\Route::has($step['route']);
                        @endphp
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column bg-light">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">Step {{ $step['sequence'] }} | {{ $step['frequency'] }}</span>
                                        <h3 class="h6 mb-0">{{ $step['routine'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $step['tone'] }}">{{ $step['status'] }}</span>
                                </div>
                                <p class="small mb-2"><strong>Owner:</strong> {{ $step['owner'] }}</p>
                                <p class="small mb-2"><strong>Action:</strong> {{ $step['action'] }}</p>
                                <p class="small mb-2"><strong>Proof required:</strong> {{ $step['proof_required'] }}</p>
                                <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $step['guardrail'] }}</p>
                                @if ($canOpenSopStep)
                                    <a href="{{ route($step['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">Open Module</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                SOP rows guide internal staff execution only. They do not auto-send replies, publish blogs, create backlinks, edit Google Business, publish social posts, connect accounts, change DNS, or deploy code.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-daily-command-queue">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Operations Daily Command Queue</h2>
                    <small class="text-muted">Ranked actions for today across CRM, SEO drafts, evidence follow-ups, email delivery, and connector governance.</small>
                </div>
                <span class="badge bg-danger">Human action queue</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Command</th>
                                <th>Priority</th>
                                <th>Owner</th>
                                <th>Deadline</th>
                                <th>Proof Required</th>
                                <th>Guardrail</th>
                                <th class="text-end">Open</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dailyCommandQueue as $command)
                                @php
                                    $canOpenCommand = \App\Support\AdminPermissions::can($admin, $command['permission']);
                                @endphp
                                <tr>
                                    <td data-label="Rank"><strong>#{{ $command['rank'] }}</strong></td>
                                    <td data-label="Command">
                                        <strong class="d-block">{{ $command['title'] }}</strong>
                                        <span class="small text-muted">{{ $command['command'] }}</span>
                                    </td>
                                    <td data-label="Priority"><span class="badge bg-{{ $command['tone'] }}">{{ $command['priority'] }}</span></td>
                                    <td data-label="Owner" class="small">{{ $command['owner'] }}</td>
                                    <td data-label="Deadline" class="small">{{ $command['deadline'] }}</td>
                                    <td data-label="Proof Required" class="small">{{ $command['proof_required'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $command['guardrail'] }}</td>
                                    <td data-label="Open" class="text-end">
                                        @if ($canOpenCommand && \Illuminate\Support\Facades\Route::has($command['route']))
                                            <a href="{{ route($command['route']) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Command rows organize admin work only. They do not send messages, publish SEO content, sync connectors, export contacts, or change infrastructure.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-seo-publishing-calendar">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">SEO Publishing Readiness Calendar</h2>
                    <small class="text-muted">Review-first schedule for generated drafts, queued topics, bilingual readiness, and approval notes.</small>
                </div>
                <span class="badge bg-dark">No auto-publish</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Review Date</th>
                                <th>Draft / Queue Item</th>
                                <th>Priority</th>
                                <th>Language</th>
                                <th>Score</th>
                                <th>Next Step</th>
                                <th>Guardrail</th>
                                <th class="text-end">Open</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($seoPublishingCalendar as $calendarItem)
                                @php
                                    $calendarParams = $calendarItem['route_params'] ?? [];
                                    $canOpenCalendarItem = \App\Support\AdminPermissions::can($admin, $calendarItem['permission'] ?? 'seo_automation.view')
                                        && \Illuminate\Support\Facades\Route::has($calendarItem['route']);
                                @endphp
                                <tr>
                                    <td data-label="Review Date"><strong>{{ $calendarItem['review_date'] }}</strong></td>
                                    <td data-label="Draft / Queue Item">
                                        <strong class="d-block">{{ $calendarItem['title'] }}</strong>
                                        <span class="small text-muted">{{ $calendarItem['status'] }}</span>
                                    </td>
                                    <td data-label="Priority"><span class="badge bg-{{ $calendarItem['tone'] }}">{{ $calendarItem['priority'] }}</span></td>
                                    <td data-label="Language" class="small">{{ $calendarItem['language'] }}</td>
                                    <td data-label="Score" class="small">{{ $calendarItem['score'] }}</td>
                                    <td data-label="Next Step" class="small text-muted">{{ $calendarItem['next_step'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $calendarItem['guardrail'] }}</td>
                                    <td data-label="Open" class="text-end">
                                        @if ($canOpenCalendarItem)
                                            <a href="{{ route($calendarItem['route'], $calendarParams) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Calendar rows are planning guidance only. Publishing still requires manual admin review and existing blog controls.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-daily-draft-cron-monitor">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Daily Draft Cron Monitor</h2>
                    <small class="text-muted">Executive proof for automatic daily blog draft generation, scheduler evidence, and DreamHost cron readiness.</small>
                </div>
                <span class="badge bg-{{ $dailyDraftCronMonitor['tone'] }}">{{ $dailyDraftCronMonitor['status'] }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-xl-3 col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <span class="small text-muted text-uppercase d-block">Command</span>
                            <strong>{{ $dailyDraftCronMonitor['command'] }}</strong>
                            <p class="small mb-1 mt-2"><strong>Schedule:</strong> {{ $dailyDraftCronMonitor['schedule'] }}</p>
                            <p class="small mb-0"><strong>Server cron:</strong> {{ $dailyDraftCronMonitor['cron'] }}</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <span class="small text-muted text-uppercase d-block">Latest Evidence</span>
                            <p class="small mb-1"><strong>Last run:</strong> {{ $dailyDraftCronMonitor['last_run'] }}</p>
                            <p class="small mb-1"><strong>Status:</strong> {{ $dailyDraftCronMonitor['last_status'] }}</p>
                            <p class="small text-muted mb-0">{{ $dailyDraftCronMonitor['last_message'] }}</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-start justify-content-between gap-2">
                                <span class="small text-muted text-uppercase d-block">Latest Protected Draft</span>
                                <span class="badge bg-{{ $dailyDraftCronMonitor['latest_draft']['tone'] }}">{{ $dailyDraftCronMonitor['latest_draft']['status'] }}</span>
                            </div>
                            <p class="small mb-1 mt-2"><strong>Title:</strong> {{ $dailyDraftCronMonitor['latest_draft']['title'] }}</p>
                            <p class="small mb-1"><strong>Robots:</strong> {{ $dailyDraftCronMonitor['latest_draft']['meta_robots'] }}</p>
                            <p class="small text-muted mb-0">{{ $dailyDraftCronMonitor['latest_draft']['note'] }}</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="border rounded p-3 h-100">
                            <span class="small text-muted text-uppercase d-block">Management Summary</span>
                            <p class="small text-muted mb-2">{{ $dailyDraftCronMonitor['summary'] }}</p>
                            <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $dailyDraftCronMonitor['guardrail'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                        <div>
                            <h3 class="h6 mb-1">DreamHost Cron Setup Pack</h3>
                            <p class="small text-muted mb-0">Operational values for activating daily review-first draft generation from DreamHost.</p>
                        </div>
                        <span class="badge bg-dark">{{ $dailyDraftCronMonitor['cron_frequency'] }}</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <p class="small mb-1"><strong>Working directory:</strong> {{ $dailyDraftCronMonitor['working_directory'] }}</p>
                            <p class="small mb-1"><strong>Cron command:</strong></p>
                            <code class="d-block small bg-white border rounded p-2">{{ $dailyDraftCronMonitor['dreamhost_cron_command'] }}</code>
                        </div>
                        <div class="col-lg-6">
                            <p class="small mb-1"><strong>Manual test command:</strong></p>
                            <code class="d-block small bg-white border rounded p-2">{{ $dailyDraftCronMonitor['manual_test_command'] }}</code>
                            <p class="small text-muted mb-0 mt-2"><strong>Verification:</strong> {{ $dailyDraftCronMonitor['verification_window'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach ($dailyDraftCronMonitor['checks'] as $check)
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <strong class="small">{{ $check['label'] }}</strong>
                                    <span class="badge bg-{{ $check['tone'] }}">{{ $check['status'] }}</span>
                                </div>
                                <p class="small text-muted mb-0">{{ $check['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This monitor is read-only. It does not run cron, generate a draft, publish content, change sitemap, create backlinks, or alter public routes.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-weekly-executive-brief">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Weekly Executive Action Brief</h2>
                    <small class="text-muted">Management-ready next actions for CRM response, SEO assets, connector governance, and AI safety.</small>
                </div>
                <span class="badge bg-danger">Review-only operating brief</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Priority</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Recommended Step</th>
                                <th>Proof Needed</th>
                                <th>Guardrail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($weeklyExecutiveBrief as $brief)
                                <tr>
                                    <td data-label="Action">
                                        <strong>{{ $brief['title'] }}</strong>
                                    </td>
                                    <td data-label="Priority">
                                        <span class="badge bg-{{ $brief['tone'] }}">{{ $brief['priority'] }}</span>
                                    </td>
                                    <td data-label="Owner" class="small">{{ $brief['owner'] }}</td>
                                    <td data-label="Status" class="small">{{ $brief['status'] }}</td>
                                    <td data-label="Recommended Step" class="small text-muted">{{ $brief['action'] }}</td>
                                    <td data-label="Proof Needed" class="small">{{ $brief['proof_needed'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $brief['guardrail'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This brief is advisory only. It does not publish SEO content, send replies, connect external tools, export contacts, or change hosting/DNS settings.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-management-decision-center">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Management Decision Center</h2>
                    <small class="text-muted">Approval-ready actions for CRM, SEO, connector planning, delivery reliability, and the 90-day roadmap.</small>
                </div>
                <span class="badge bg-danger">Human decision required</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Decision</th>
                                <th>Priority</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Next Step</th>
                                <th>Guardrail</th>
                                <th class="text-end">Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($managementDecisionCenter as $decision)
                                @php
                                    $canOpenDecision = \App\Support\AdminPermissions::can($admin, $decision['permission']);
                                @endphp
                                <tr>
                                    <td data-label="Decision">
                                        <strong>{{ $decision['decision'] }}</strong>
                                    </td>
                                    <td data-label="Priority">
                                        <span class="badge bg-{{ $decision['tone'] }}">{{ $decision['priority'] }}</span>
                                    </td>
                                    <td data-label="Owner" class="small">{{ $decision['owner'] }}</td>
                                    <td data-label="Status" class="small">{{ $decision['status'] }}</td>
                                    <td data-label="Next Step" class="small text-muted">{{ $decision['next_step'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $decision['guardrail'] }}</td>
                                    <td data-label="Review" class="text-end">
                                        @if ($canOpenDecision && \Illuminate\Support\Facades\Route::has($decision['route']))
                                            <a href="{{ route($decision['route']) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Decision cards organize management review only. They do not approve connector access, publish SEO content, send client messages, or alter infrastructure.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-decision-evidence-log">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Admin Evidence Log / Action Notes</h2>
                    <small class="text-muted">Record management proof, completion notes, follow-up dates, and next actions for Automation Center decisions.</small>
                </div>
                <span class="badge bg-light text-dark border">Internal audit trail</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    @foreach ($aiDecisionEvidenceSummary as $summary)
                        <div class="col-xl-2 col-md-4 col-sm-6">
                            <div class="border rounded p-3 h-100">
                                <span class="small text-muted text-uppercase">{{ $summary['label'] }}</span>
                                <div class="d-flex align-items-end justify-content-between gap-2 mt-2">
                                    <strong class="h4 mb-0">{{ number_format($summary['value']) }}</strong>
                                    <span class="badge bg-{{ $summary['tone'] }}">{{ $summary['tone'] }}</span>
                                </div>
                                <p class="small text-muted mt-2 mb-2">{{ $summary['description'] }}</p>
                                <div class="small text-danger">{{ $summary['guardrail'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border rounded mb-4 admin-evidence-sla-board">
                    <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h3 class="h6 mb-1">AI Evidence SLA Board</h3>
                            <small class="text-muted">Owner-focused review commitments for overdue evidence, SEO drafts, connector approvals, and operational proof.</small>
                        </div>
                        <span class="badge bg-dark">Review commitment board</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>SLA Item</th>
                                    <th>Priority</th>
                                    <th>Owner</th>
                                    <th>Due</th>
                                    <th>Status</th>
                                    <th>Required Proof</th>
                                    <th>Guardrail</th>
                                    <th class="text-end">Open</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($aiEvidenceSlaBoard as $sla)
                                    @php
                                        $canOpenSla = \App\Support\AdminPermissions::can($admin, $sla['permission'] ?? 'automation_center.view')
                                            && \Illuminate\Support\Facades\Route::has($sla['route']);
                                    @endphp
                                    <tr>
                                        <td data-label="SLA Item">
                                            <strong class="d-block">{{ $sla['title'] }}</strong>
                                            <span class="small text-muted">{{ $sla['action'] }}</span>
                                        </td>
                                        <td data-label="Priority"><span class="badge bg-{{ $sla['tone'] }}">{{ $sla['priority'] }}</span></td>
                                        <td data-label="Owner" class="small">{{ $sla['owner'] }}</td>
                                        <td data-label="Due" class="small">{{ $sla['due'] }}</td>
                                        <td data-label="Status" class="small">{{ $sla['status'] }}</td>
                                        <td data-label="Required Proof" class="small">{{ $sla['proof'] }}</td>
                                        <td data-label="Guardrail" class="small text-danger">{{ $sla['guardrail'] }}</td>
                                        <td data-label="Open" class="text-end">
                                            @if ($canOpenSla)
                                                <a href="{{ route($sla['route']) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                            @else
                                                <span class="btn btn-sm btn-light disabled">Locked</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 border-top small text-muted">
                        SLA rows are internal commitments only. They do not send reminders, approve AI actions, publish content, sync connectors, or change infrastructure.
                    </div>
                </div>

                <div class="border rounded mb-4 admin-manual-proof-assistant">
                    <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h3 class="h6 mb-1">Manual Completion Proof Assistant</h3>
                            <small class="text-muted">Ready-to-use proof templates for Chrome, Google Business, Analytics, GTM, Search Console, social publishing, backlinks, and Campaign Studio review.</small>
                        </div>
                        <span class="badge bg-danger">Human proof only</span>
                    </div>
                    <div class="row g-3 p-3">
                        @foreach ($manualProofAssistantTemplates as $template)
                            <div class="col-xl-4 col-md-6">
                                <div class="border rounded-3 p-3 h-100 d-flex flex-column">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <div>
                                            <span class="small text-muted text-uppercase">{{ $template['owner'] }}</span>
                                            <h4 class="h6 mb-0">{{ $template['title'] }}</h4>
                                        </div>
                                        <span class="badge bg-{{ $template['tone'] }}">{{ $template['priority'] }}</span>
                                    </div>
                                    <p class="small mb-2"><strong>Recommended status:</strong> {{ $template['recommended_status'] }}</p>
                                    <p class="small text-muted mb-2"><strong>Evidence template:</strong> {{ $template['evidence_note_template'] }}</p>
                                    <p class="small mb-2"><strong>Next step:</strong> {{ $template['next_step_template'] }}</p>
                                    <p class="small text-danger flex-grow-1 mb-3"><strong>Guardrail:</strong> {{ $template['guardrail'] }}</p>
                                    <div class="d-flex flex-wrap gap-2 mt-auto">
                                        <button
                                            class="btn btn-sm btn-outline-primary js-apply-evidence-template"
                                            type="button"
                                            data-decision-key="{{ e($template['decision_key']) }}"
                                            data-decision-title="{{ e($template['title']) }}"
                                            data-status="{{ e($template['recommended_status']) }}"
                                            data-owner="{{ e($template['owner']) }}"
                                            data-evidence-note="{{ e($template['evidence_note_template']) }}"
                                            data-next-step="{{ e($template['next_step_template']) }}"
                                        >
                                            <i class="fa-solid fa-clipboard-check me-1"></i>Use in Evidence Form
                                        </button>
                                        <button
                                            class="btn btn-sm btn-light js-copy-playbook"
                                            type="button"
                                            data-default-label="Copy Proof"
                                            data-copy-text="{{ e($template['evidence_note_template'] . "\n\nNext step: " . $template['next_step_template'] . "\n\nGuardrail: " . $template['guardrail']) }}"
                                        >
                                            <i class="fa-solid fa-copy me-1"></i>Copy Proof
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="p-3 border-top small text-muted">
                        These templates standardize management evidence only. They do not log into Chrome, publish Google Business or social posts, create backlinks, submit sitemaps, publish GTM, send WhatsApp messages, change DNS, or deploy websites.
                    </div>
                </div>

                @if (\App\Support\AdminPermissions::can($admin, 'automation_center.manage') && \Illuminate\Support\Facades\Route::has('backend_Automation_Center_Evidence_Store'))
                    <form method="POST" action="{{ route('backend_Automation_Center_Evidence_Store') }}" class="border rounded p-3 mb-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <label class="form-label small mb-1">Decision Item</label>
                                <select class="form-select form-select-sm" name="decision_key" required>
                                    @foreach ($evidenceDecisionOptions as $option)
                                        <option value="{{ $option['key'] }}" data-title="{{ $option['title'] }}">
                                            {{ $option['group'] }} - {{ $option['title'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="decision_title" value="{{ $evidenceDecisionOptions[0]['title'] ?? 'Automation Center Decision' }}">
                                <div class="form-text small">Use this to record proof for management decisions, Chrome/Google account checks, Google Business posts, social posts, or approval evidence. It does not publish or connect anything.</div>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label small mb-1">Status</label>
                                <select class="form-select form-select-sm" name="status" required>
                                    @foreach (['In Review', 'Approved', 'Scheduled', 'Completed', 'Blocked', 'On Hold'] as $statusOption)
                                        <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label small mb-1">Owner</label>
                                <input class="form-control form-control-sm" type="text" name="owner" maxlength="120" placeholder="Management / Sales / Admin">
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label small mb-1">Follow-up Date</label>
                                <input class="form-control form-control-sm" type="date" name="follow_up_date">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label small mb-1">Evidence Note</label>
                                <textarea class="form-control form-control-sm" name="evidence_note" rows="3" maxlength="1500" required placeholder="Record approval evidence, review note, source checked, or proof of completion."></textarea>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label small mb-1">Next Step</label>
                                <textarea class="form-control form-control-sm" name="next_step" rows="3" maxlength="1000" placeholder="Optional follow-up action, owner instruction, or review checkpoint."></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Save this internal evidence note? This does not connect tools, publish content, send messages, or change public infrastructure.')">
                                    Save Evidence Note
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-light border mb-4">
                        Evidence logging requires Automation Center manage access.
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Decision</th>
                                <th>Status</th>
                                <th>Owner</th>
                                <th>Follow-up</th>
                                <th>Evidence</th>
                                <th>Next Step</th>
                                <th>Recorded</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($aiDecisionEvidence as $evidence)
                                <tr>
                                    <td data-label="Decision"><strong>{{ $evidence['decision_title'] }}</strong></td>
                                    <td data-label="Status"><span class="badge bg-dark">{{ $evidence['status'] }}</span></td>
                                    <td data-label="Owner" class="small">{{ $evidence['owner'] ?: 'Management' }}</td>
                                    <td data-label="Follow-up" class="small">{{ $evidence['follow_up_date'] ?: 'No date' }}</td>
                                    <td data-label="Evidence" class="small text-muted">{{ $evidence['evidence_note'] }}</td>
                                    <td data-label="Next Step" class="small">{{ $evidence['next_step'] ?: 'No next step recorded' }}</td>
                                    <td data-label="Recorded" class="small text-muted">
                                        {{ $evidence['created_at'] }}
                                        <span class="d-block">{{ $evidence['created_by'] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-muted p-3">
                                        No evidence notes have been recorded yet. Add a note after management reviews a decision item.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Evidence notes are internal admin records. They do not trigger messages, connector sync, SEO publishing, DNS, hosting, or public website changes.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-risk-register">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Operations Risk Register</h2>
                    <small class="text-muted">Management view of operational risks across CRM, SEO, evidence follow-ups, connectors, email, and infrastructure governance.</small>
                </div>
                <span class="badge bg-light text-dark border">Review-only risk control</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Risk</th>
                            <th>Level</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th>Mitigation</th>
                            <th>Guardrail</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aiOperationsRiskRegister as $risk)
                            @php
                                $canReviewRisk = \App\Support\AdminPermissions::can($admin, $risk['permission'] ?? 'automation_center.view');
                            @endphp
                            <tr>
                                <td data-label="Risk"><strong>{{ $risk['risk'] }}</strong></td>
                                <td data-label="Level">
                                    <span class="badge bg-{{ $risk['tone'] }}">{{ $risk['level'] }}</span>
                                </td>
                                <td data-label="Owner" class="small">{{ $risk['owner'] }}</td>
                                <td data-label="Status" class="small">{{ $risk['status'] }}</td>
                                <td data-label="Mitigation" class="small text-muted">{{ $risk['mitigation'] }}</td>
                                <td data-label="Guardrail" class="small text-danger">{{ $risk['guardrail'] }}</td>
                                <td data-label="Review">
                                    @if ($canReviewRisk && \Illuminate\Support\Facades\Route::has($risk['route']))
                                        <a href="{{ route($risk['route']) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                    @else
                                        <span class="btn btn-sm btn-light disabled">Locked</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white small text-muted">
                This register is advisory. It does not create backlinks, sync connectors, change DNS or hosting, publish SEO content, or send client messages.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-management-recommendation-queue">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Management Recommendation Queue</h2>
                    <small class="text-muted">Ranked next actions across SEO Automation, AI assets, CRM, risk control, connectors, and multi-site governance.</small>
                </div>
                <span class="badge bg-dark">Human approval first</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Recommendation</th>
                            <th>Priority</th>
                            <th>Owner / Status</th>
                            <th>Business Value</th>
                            <th>Next Action</th>
                            <th>Approval Gate</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($managementRecommendationQueue as $recommendation)
                            @php
                                $canOpenRecommendation = \App\Support\AdminPermissions::can($admin, $recommendation['permission']);
                            @endphp
                            <tr>
                                <td data-label="Rank">
                                    <span class="badge bg-dark">#{{ $recommendation['rank'] }}</span>
                                </td>
                                <td data-label="Recommendation">
                                    <strong>{{ $recommendation['recommendation'] }}</strong>
                                    <span class="d-block small text-danger mt-1">{{ $recommendation['guardrail'] }}</span>
                                </td>
                                <td data-label="Priority">
                                    <span class="badge bg-{{ $recommendation['tone'] }}">{{ $recommendation['priority'] }}</span>
                                </td>
                                <td data-label="Owner / Status">
                                    <strong class="d-block small">{{ $recommendation['owner'] }}</strong>
                                    <span class="small text-muted">{{ $recommendation['status'] }}</span>
                                </td>
                                <td data-label="Business Value" class="small text-muted">{{ $recommendation['business_value'] }}</td>
                                <td data-label="Next Action" class="small">{{ $recommendation['next_action'] }}</td>
                                <td data-label="Approval Gate" class="small">{{ $recommendation['approval_gate'] }}</td>
                                <td data-label="Review">
                                    @if ($canOpenRecommendation && \Illuminate\Support\Facades\Route::has($recommendation['route']))
                                        <a href="{{ route($recommendation['route']) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                    @else
                                        <span class="btn btn-sm btn-light disabled">Locked</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white small text-muted">
                Recommendations are advisory. They do not publish SEO content, create backlinks, send replies, sync connectors, change DNS, deploy files, or modify public websites.
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($aiAssistantPanels as $panel)
                @php
                    $canOpenPanel = \App\Support\AdminPermissions::can($admin, $panel['permission']);
                @endphp
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100 admin-ai-card">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                <span class="admin-ai-icon">
                                    <i class="fa-solid fa-sparkles"></i>
                                </span>
                                <span class="badge bg-{{ $panel['tone'] }}">{{ $panel['signal'] }}</span>
                            </div>
                            <h2 class="h6 mb-2">{{ $panel['title'] }}</h2>
                            <p class="text-muted small flex-grow-1 mb-3">{{ $panel['description'] }}</p>
                            @if ($canOpenPanel && \Illuminate\Support\Facades\Route::has($panel['route']))
                                <a href="{{ route($panel['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">
                                    Open Assistant
                                </a>
                            @else
                                <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-assets">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Asset Pipeline</h2>
                    <small class="text-muted">Review-first assets for SEO, campaigns, lead replies, and authority building.</small>
                </div>
                <span class="badge bg-danger">No auto-publish</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($aiAssetWorkflows as $workflow)
                        @php
                            $canOpenWorkflow = \App\Support\AdminPermissions::can($admin, $workflow['permission']);
                        @endphp
                        <div class="col-xl-3 col-md-6">
                            <div class="admin-ai-asset-tile h-100">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div>
                                        <h3 class="h6 mb-1">{{ $workflow['title'] }}</h3>
                                        <span class="small text-muted">{{ $workflow['description'] }}</span>
                                    </div>
                                    <span class="admin-ai-asset-metric">
                                        <strong>{{ number_format($workflow['metric']) }}</strong>
                                        <small>{{ $workflow['metric_label'] }}</small>
                                    </span>
                                </div>
                                <p class="small mb-3"><strong>Next:</strong> {{ $workflow['next_step'] }}</p>
                                @if ($canOpenWorkflow && \Illuminate\Support\Facades\Route::has($workflow['route']))
                                    <a href="{{ route($workflow['route']) }}" class="btn btn-sm btn-outline-primary">Open Workflow</a>
                                @else
                                    <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-automation-priority">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Assistant Action Queue</h2>
                    <small class="text-muted">Prioritized review tasks across CRM, SEO, site health, email reliability, and approved connector planning.</small>
                </div>
                <span class="badge bg-dark">Approve before action</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Priority</th>
                                <th>Owner / Due</th>
                                <th>Status</th>
                                <th>Recommendation</th>
                                <th>Approval</th>
                                <th class="text-end">Open</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aiActionQueue as $action)
                                @php
                                    $canOpenAction = \App\Support\AdminPermissions::can($admin, $action['permission']);
                                    $actionTone = match ($action['priority']) {
                                        'High' => 'danger',
                                        'Medium' => 'warning',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td data-label="Task">
                                        <strong class="d-block">{{ $action['task'] }}</strong>
                                        <span class="small text-muted">{{ $action['source'] }}</span>
                                    </td>
                                    <td data-label="Priority">
                                        <span class="badge bg-{{ $actionTone }}">{{ $action['priority'] }}</span>
                                    </td>
                                    <td data-label="Owner / Due">
                                        <strong class="d-block small">{{ $action['owner'] }}</strong>
                                        <span class="small text-muted">{{ $action['due'] }}</span>
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge bg-light text-dark border">{{ $action['status'] }}</span>
                                    </td>
                                    <td data-label="Recommendation" class="small text-muted">{{ $action['recommendation'] }}</td>
                                    <td data-label="Approval" class="small">{{ $action['approval'] }}</td>
                                    <td data-label="Open" class="text-end">
                                        @if ($canOpenAction && \Illuminate\Support\Facades\Route::has($action['route']))
                                            <a href="{{ route($action['route']) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This queue does not auto-send replies, publish content, create backlinks, sync external tools, or change public site structure.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-roadmap">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">90-Day AI Automation Roadmap</h2>
                    <small class="text-muted">Professional rollout plan for CRM, SEO, reporting, connectors, HR, hosting governance, and safety controls.</small>
                </div>
                <span class="badge bg-danger">No external sync</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Phase</th>
                                <th>Milestone</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Outcome</th>
                                <th>Guardrail</th>
                                <th class="text-end">Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aiAutomationRoadmap as $item)
                                @php
                                    $canOpenRoadmap = \App\Support\AdminPermissions::can($admin, $item['permission']);
                                @endphp
                                <tr>
                                    <td data-label="Phase">
                                        <span class="badge bg-light text-dark border">{{ $item['phase'] }}</span>
                                    </td>
                                    <td data-label="Milestone">
                                        <strong>{{ $item['milestone'] }}</strong>
                                    </td>
                                    <td data-label="Owner" class="small">{{ $item['owner'] }}</td>
                                    <td data-label="Status">
                                        <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                    </td>
                                    <td data-label="Outcome" class="small text-muted">{{ $item['outcome'] }}</td>
                                    <td data-label="Guardrail" class="small text-danger">{{ $item['guardrail'] }}</td>
                                    <td data-label="Review" class="text-end">
                                        @if ($canOpenRoadmap && \Illuminate\Support\Facades\Route::has($item['route']))
                                            <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This roadmap is advisory. It does not publish SEO content, send client messages, create backlinks, export private data, or change hosting/DNS.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-playbook">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Operations Playbook</h2>
                    <small class="text-muted">Ready-to-use review prompts for Sales, SEO, Operations, HR, and connector planning.</small>
                </div>
                <span class="badge bg-dark">Draft guidance only</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($aiOperationsPlaybooks as $playbook)
                        @php
                            $canOpenPlaybook = \App\Support\AdminPermissions::can($admin, $playbook['permission']);
                            $playbookTone = match ($playbook['priority']) {
                                'High' => 'danger',
                                'Medium' => 'warning',
                                default => 'secondary',
                            };
                        @endphp
                        <div class="col-xl-4 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <span class="small text-muted text-uppercase">{{ $playbook['category'] }}</span>
                                        <h3 class="h6 mb-0">{{ $playbook['title'] }}</h3>
                                    </div>
                                    <span class="badge bg-{{ $playbookTone }}">{{ $playbook['priority'] }}</span>
                                </div>
                                <p class="small text-muted mb-2">{{ $playbook['prompt'] }}</p>
                                <div class="small mb-2"><strong>Owner:</strong> {{ $playbook['owner'] }}</div>
                                <div class="small mb-2"><strong>Approval:</strong> {{ $playbook['approval'] }}</div>
                                <div class="small text-danger mb-3"><strong>Guardrail:</strong> {{ $playbook['guardrail'] }}</div>
                                <div class="d-flex flex-wrap gap-2 mt-auto">
                                    <button
                                        class="btn btn-sm btn-outline-dark js-copy-playbook"
                                        type="button"
                                        data-default-label="Copy Prompt"
                                        data-copy-text="{{ $playbook['title'] . "\nPrompt: " . $playbook['prompt'] . "\nApproval: " . $playbook['approval'] . "\nGuardrail: " . $playbook['guardrail'] }}"
                                    >
                                        <i class="fa-solid fa-copy me-1"></i>Copy Prompt
                                    </button>
                                    @if ($canOpenPlaybook && \Illuminate\Support\Facades\Route::has($playbook['route']))
                                        <a href="{{ route($playbook['route']) }}" class="btn btn-sm btn-outline-primary">Open Review Area</a>
                                    @else
                                        <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Playbook prompts are internal instructions for staff. They do not connect external tools, send messages, publish pages, or modify DNS/hosting.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-approval-register">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Approval Register</h2>
                    <small class="text-muted">Management view for approved, pending, planning, and hold-stage AI or connector initiatives.</small>
                </div>
                <span class="badge bg-danger">No auto-sync</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Initiative</th>
                                <th>Status</th>
                                <th>Owner</th>
                                <th>Approval Gate</th>
                                <th>Next Step</th>
                                <th>Guardrail</th>
                                <th class="text-end">Open</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aiApprovalRegister as $item)
                                @php
                                    $canOpenApproval = \App\Support\AdminPermissions::can($admin, $item['permission']);
                                    $canManageApproval = \App\Support\AdminPermissions::can($admin, 'automation_center.manage');
                                    $approvalStatusOptions = [
                                        'Pending',
                                        'Approved',
                                        'Scheduled',
                                        'Rejected',
                                        'On Hold',
                                        'Active - human approved workflow',
                                        'Active - review mode',
                                        'Planning only',
                                        'Pending management approval',
                                        'Hold - separate approval required',
                                    ];
                                @endphp
                                <tr>
                                    <td data-label="Initiative">
                                        <strong class="d-block">{{ $item['initiative'] }}</strong>
                                        <span class="small text-muted">{{ $item['area'] }}</span>
                                        @if (!empty($item['reviewed_at']))
                                            <span class="d-block small text-muted">Updated {{ $item['reviewed_at'] }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                    </td>
                                    <td data-label="Owner" class="small">{{ $item['owner'] }}</td>
                                    <td data-label="Approval Gate" class="small">{{ $item['approval_gate'] }}</td>
                                    <td data-label="Next Step" class="small text-muted">
                                        {{ $item['next_step'] }}
                                        @if (!empty($item['scheduled_for']))
                                            <span class="d-block mt-1 text-primary">Scheduled: {{ $item['scheduled_for'] }}</span>
                                        @endif
                                        @if (!empty($item['management_note']))
                                            <span class="d-block mt-1 text-dark"><strong>Note:</strong> {{ $item['management_note'] }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Guardrail" class="small">
                                        {{ $item['guardrail'] }}
                                        @if ($canManageApproval && \Illuminate\Support\Facades\Route::has('backend_Automation_Center_Approval_Update'))
                                            <form method="POST" action="{{ route('backend_Automation_Center_Approval_Update', $item['key']) }}" class="mt-3">
                                                @csrf
                                                <div class="row g-2">
                                                    <div class="col-lg-4">
                                                        <label class="form-label small mb-1">Decision</label>
                                                        <select class="form-select form-select-sm" name="status">
                                                            @foreach ($approvalStatusOptions as $statusOption)
                                                                <option value="{{ $statusOption }}" @selected($item['status'] === $statusOption)>{{ $statusOption }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <label class="form-label small mb-1">Schedule</label>
                                                        <input class="form-control form-control-sm" type="date" name="scheduled_for" value="{{ $item['scheduled_for'] ?? '' }}">
                                                    </div>
                                                    <div class="col-lg-5">
                                                        <label class="form-label small mb-1">Management Note</label>
                                                        <input class="form-control form-control-sm" type="text" name="management_note" value="{{ $item['management_note'] ?? '' }}" maxlength="1000" placeholder="Optional approval note">
                                                    </div>
                                                    <div class="col-12">
                                                        <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Update this AI approval register item? This does not connect external tools or publish anything.')">
                                                            Save Decision
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        @endif
                                    </td>
                                    <td data-label="Open" class="text-end">
                                        @if ($canOpenApproval && \Illuminate\Support\Facades\Route::has($item['route']))
                                            <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Permission Required</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                This register is an internal control list. It does not approve external connector access, publish content, send client messages, or modify hosting.
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-ai-approval-history">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Approval History</h2>
                    <small class="text-muted">Recent management decisions for AI, SEO, backlink, and connector governance.</small>
                </div>
                <span class="badge bg-light text-dark border">Audit trail</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Initiative</th>
                                <th>Status Change</th>
                                <th>Schedule</th>
                                <th>Note</th>
                                <th>Changed By</th>
                                <th>Changed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($aiApprovalHistory as $history)
                                <tr>
                                    <td data-label="Initiative"><strong>{{ $history['initiative'] }}</strong></td>
                                    <td data-label="Status Change">
                                        <span class="small text-muted">{{ $history['previous_status'] ?: 'N/A' }}</span>
                                        <i class="fa-solid fa-arrow-right mx-1 text-muted"></i>
                                        <span class="badge bg-dark">{{ $history['new_status'] }}</span>
                                    </td>
                                    <td data-label="Schedule" class="small">{{ $history['scheduled_for'] ?: 'No schedule' }}</td>
                                    <td data-label="Note" class="small text-muted">{{ $history['management_note'] ?: 'No note recorded' }}</td>
                                    <td data-label="Changed By" class="small">{{ $history['changed_by'] }}</td>
                                    <td data-label="Changed" class="small text-muted">{{ $history['changed_at'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted p-3">
                                        No AI approval history has been recorded yet. History will appear after a manager saves a decision.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                History is internal and does not trigger messages, publishing, backlinks, or connector activity.
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">SEO language mode</span>
                        <div class="h5 mb-1">{{ $settings?->languageLabel() ?? 'Not configured' }}</div>
                        <span class="badge {{ $settings?->auto_publish_enabled ? 'bg-danger' : 'bg-success' }}">
                            Auto-publish {{ $settings?->auto_publish_enabled ? 'blocked' : 'OFF' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Generated blog drafts</span>
                        <div class="h3 mb-0">{{ number_format($draftBlogCount) }}</div>
                        <small class="text-muted">Draft/noindex review queue</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Website inquiries</span>
                        <div class="h3 mb-0">{{ number_format($contactCount) }}</div>
                        <small class="text-muted">Saved contact records remain unchanged</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Last SEO run</span>
                        <div class="fw-semibold">{{ $latestSeoLog?->status ? ucfirst($latestSeoLog->status) : 'No run recorded' }}</div>
                        <small class="text-muted">
                            {{ $latestSeoLog?->created_at ? $latestSeoLog->created_at->diffForHumans() : 'Automation log is waiting for activity' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 admin-automation-priority">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Recommended Automation Roadmap</h2>
                    <small class="text-muted">Prioritized options for Sales, Operations, HR, SEO, and admin reliability.</small>
                </div>
                <span class="badge bg-dark">Human approval required</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Automation</th>
                                <th>Priority</th>
                                <th>Business Impact</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recommendations as $recommendation)
                                @php
                                    $canOpenRecommendation = \App\Support\AdminPermissions::can($admin, $recommendation['permission']);
                                    $priorityTone = match ($recommendation['priority']) {
                                        'High' => 'danger',
                                        'Medium' => 'warning',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td data-label="Automation">
                                        <strong>{{ $recommendation['title'] }}</strong>
                                    </td>
                                    <td data-label="Priority">
                                        <span class="badge bg-{{ $priorityTone }}">{{ $recommendation['priority'] }}</span>
                                    </td>
                                    <td data-label="Business Impact" class="text-muted small">
                                        {{ $recommendation['impact'] }}
                                    </td>
                                    <td data-label="Owner">{{ $recommendation['owner'] }}</td>
                                    <td data-label="Status">
                                        <span class="badge bg-light text-dark border">{{ $recommendation['status'] }}</span>
                                    </td>
                                    <td data-label="Action" class="text-end">
                                        @if ($canOpenRecommendation && \Illuminate\Support\Facades\Route::has($recommendation['route']))
                                            <a href="{{ route($recommendation['route']) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                        @else
                                            <span class="btn btn-sm btn-light disabled">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($cards as $card)
                @php
                    $canOpen = \App\Support\AdminPermissions::can($admin, $card['permission']);
                @endphp
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h2 class="h6 mb-1">{{ $card['title'] }}</h2>
                                    <span class="badge bg-{{ $card['tone'] }}">{{ $card['status'] }}</span>
                                </div>
                                <div class="text-end">
                                    <div class="h4 mb-0">{{ number_format($card['metric']) }}</div>
                                    <small class="text-muted">{{ $card['metric_label'] }}</small>
                                </div>
                            </div>
                            <p class="text-muted small flex-grow-1 mb-3">{{ $card['description'] }}</p>
                            @if ($canOpen && \Illuminate\Support\Facades\Route::has($card['route']))
                                <a href="{{ route($card['route']) }}" class="btn btn-sm btn-outline-primary mt-auto">
                                    Open Module
                                </a>
                            @else
                                <span class="btn btn-sm btn-light disabled mt-auto">Permission Required</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Auto Backlink Review Queue</h2>
                        <small class="text-muted">Authority-building opportunities prepared for manual review, not automatic outreach.</small>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 align-items-stretch">
                            <div class="col-xl-5">
                                <div class="border rounded-3 p-3 h-100 bg-light">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <span class="small text-muted">Backlink Authority Scorecard</span>
                                        <span class="badge bg-{{ $backlinkAuthorityScorecard['tone'] }}">{{ $backlinkAuthorityScorecard['label'] }}</span>
                                    </div>
                                    <div class="display-6 fw-bold mt-2">{{ $backlinkAuthorityScorecard['score'] }}/100</div>
                                    <p class="small text-muted mb-0">{{ $backlinkAuthorityScorecard['summary'] }}</p>
                                </div>
                            </div>
                            <div class="col-xl-7">
                                <div class="border rounded-3 p-3 h-100">
                                    <h3 class="h6 mb-3">Authority Readiness</h3>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge bg-primary">Opportunities: {{ $backlinkAuthorityScorecard['opportunity_count'] }}</span>
                                        <span class="badge bg-success">Approval items: {{ $backlinkAuthorityScorecard['approval_item_count'] }}</span>
                                        <span class="badge bg-dark">Evidence logs: {{ $backlinkAuthorityScorecard['history_count'] }}</span>
                                    </div>
                                    <p class="small text-muted mb-1 mt-3">Risk mix: {{ $backlinkAuthorityScorecard['low_risk_count'] }} low-risk, {{ $backlinkAuthorityScorecard['medium_risk_count'] }} medium-risk.</p>
                                    <p class="small mb-1"><strong>Next:</strong> {{ $backlinkAuthorityScorecard['next_step'] }}</p>
                                    <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $backlinkAuthorityScorecard['guardrail'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0 border-top">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle admin-backlink-table">
                                <thead>
                                    <tr>
                                        <th>Channel</th>
                                        <th>Example</th>
                                        <th>Anchor Direction</th>
                                        <th>Score / Risk</th>
                                        <th>Proof</th>
                                        <th>Next Step</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($backlinkOpportunities as $opportunity)
                                        <tr>
                                            <td data-label="Channel"><strong>{{ $opportunity['channel'] }}</strong></td>
                                            <td data-label="Example" class="small">
                                                <span class="d-block text-muted">{{ $opportunity['example'] }}</span>
                                                <span class="d-block mt-1"><strong>Value:</strong> {{ $opportunity['expected_value'] }}</span>
                                            </td>
                                            <td data-label="Anchor Direction">{{ $opportunity['anchor'] }}</td>
                                            <td data-label="Score / Risk">
                                                <strong class="d-block">{{ $opportunity['score'] }}/100</strong>
                                                <span class="badge {{ $opportunity['risk'] === 'Low' ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $opportunity['risk'] }}
                                                </span>
                                            </td>
                                            <td data-label="Proof" class="small">{{ $opportunity['proof_required'] }}</td>
                                            <td data-label="Next Step" class="small">
                                                <span class="d-block">{{ $opportunity['next_step'] }}</span>
                                                <span class="d-block text-danger mt-1"><strong>Reject if:</strong> {{ $opportunity['reject_if'] }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-body border-top">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                            <div>
                                <h3 class="h6 mb-1">Backlink Outreach Approval Checklist</h3>
                                <p class="small text-muted mb-0">Required proof before any manual citation, directory submission, partner request, or backlink outreach.</p>
                            </div>
                            <span class="badge bg-dark">Review-only</span>
                        </div>
                        <div class="row g-3">
                            @foreach ($backlinkOutreachApprovalChecklist as $item)
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                            <div>
                                                <span class="small text-muted text-uppercase">{{ $item['owner'] }}</span>
                                                <h4 class="h6 mb-0">{{ $item['label'] }}</h4>
                                            </div>
                                            <span class="badge bg-{{ $item['tone'] }}">{{ $item['status'] }}</span>
                                        </div>
                                        <p class="small text-muted mb-2">{{ $item['detail'] }}</p>
                                        <p class="small mb-2"><strong>Proof:</strong> {{ $item['proof'] }}</p>
                                        <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-body border-top">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                            <div>
                                <h3 class="h6 mb-1">Backlink Outreach Draft Pack</h3>
                                <p class="small text-muted mb-0">Ready-to-copy manual outreach wording for approved authority opportunities only.</p>
                            </div>
                            <span class="badge bg-danger">Human send only</span>
                        </div>
                        <div class="accordion" id="backlinkOutreachDraftPack">
                            @foreach ($backlinkOutreachDraftPack as $index => $draft)
                                <div class="accordion-item">
                                    <h4 class="accordion-header" id="backlink-draft-heading-{{ $index }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#backlink-draft-{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="backlink-draft-{{ $index }}">
                                            {{ $draft['channel'] }} - {{ $draft['score'] }}/100 - {{ $draft['risk'] }} risk
                                        </button>
                                    </h4>
                                    <div id="backlink-draft-{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="backlink-draft-heading-{{ $index }}" data-bs-parent="#backlinkOutreachDraftPack">
                                        <div class="accordion-body">
                                            <div class="row g-3">
                                                <div class="col-lg-4">
                                                    <div class="small text-muted">Target page</div>
                                                    <strong>{{ $draft['target_page'] }}</strong>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="small text-muted">Anchor direction</div>
                                                    <strong>{{ $draft['approved_anchor_direction'] }}</strong>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="small text-muted">Subject</div>
                                                    <strong>{{ $draft['subject'] }}</strong>
                                                </div>
                                            </div>
                                            <label class="form-label small text-muted mt-3" for="backlink-draft-message-{{ $index }}">Approved outreach draft</label>
                                            <textarea class="form-control small" id="backlink-draft-message-{{ $index }}" rows="8" readonly>{{ $draft['message'] }}</textarea>
                                            <div class="row g-3 mt-1">
                                                <div class="col-lg-6">
                                                    <p class="small mb-2"><strong>Short follow-up:</strong> {{ $draft['short_follow_up'] }}</p>
                                                    <p class="small mb-0"><strong>Profile summary:</strong> {{ $draft['profile_summary'] }}</p>
                                                </div>
                                                <div class="col-lg-6">
                                                    <p class="small mb-2"><strong>Proof required:</strong> {{ $draft['proof_required'] }}</p>
                                                    <p class="small text-danger mb-2"><strong>Reject if:</strong> {{ $draft['reject_if'] }}</p>
                                                    <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $draft['guardrail'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex flex-wrap gap-2">
                        @if (\App\Support\AdminPermissions::can($admin, 'automation_center.manage'))
                            <form action="{{ route('backend_Automation_Center_Backlink_Prospects_Generate') }}" method="POST" class="mb-0">
                                @csrf
                                <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Generate internal backlink prospect review items only? This will not submit directories, send outreach, publish posts, or create backlinks.')">
                                    <i class="fa-solid fa-shield-halved me-1"></i> Generate Review Prospects
                                </button>
                            </form>
                        @endif
                        @if (\App\Support\AdminPermissions::can($admin, 'seo_automation.view'))
                            <a href="{{ route('backend_Seo_Automation_Index') }}" class="btn btn-sm btn-outline-primary">
                                Review SEO Queue
                            </a>
                        @endif
                        @if (\App\Support\AdminPermissions::can($admin, 'blogs.view'))
                            <a href="{{ route('backend_Blogs_Index') }}" class="btn btn-sm btn-outline-secondary">
                                Review Content Assets
                            </a>
                        @endif
                    </div>
                    <div class="card-footer bg-white small text-muted">
                        Prospect generation creates internal approval-register records only. It does not create backlinks, publish listings, send outreach, export contacts, or change public SEO content.
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Backlink / Citation Approval Checklist</h2>
                        <small class="text-muted">Quality controls before any manual listing, citation, partner mention, or outreach.</small>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-3">
                            @foreach ($backlinkApprovalChecklist as $item)
                                <div class="border rounded p-3">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <div>
                                            <span class="small text-muted text-uppercase">{{ $item['owner'] }}</span>
                                            <h3 class="h6 mb-0">{{ $item['check'] }}</h3>
                                        </div>
                                        <span class="badge bg-{{ $item['tone'] }}">{{ $item['priority'] }}</span>
                                    </div>
                                    <p class="small mb-2"><strong>Status:</strong> {{ $item['status'] }}</p>
                                    <p class="small text-muted mb-2">{{ $item['approval_rule'] }}</p>
                                    <p class="small mb-2"><strong>Proof:</strong> {{ $item['proof'] }}</p>
                                    <p class="small text-danger mb-0"><strong>Guardrail:</strong> {{ $item['guardrail'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer bg-white small text-muted">
                        Checklist is review-only. It does not submit directories, create citations, send outreach, buy links, edit Google Business profiles, or change public SEO content.
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Automation Safety Rules</h2>
                        <small class="text-muted">Keeps PSFM compliant, premium, and protected from risky automation.</small>
                    </div>
                    <div class="card-body">
                        <ul class="admin-safe-rule-list mb-0">
                            @foreach ($safeAutomationRules as $rule)
                                <li>{{ $rule }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm h-100 mb-3 admin-connector-work-order-builder">
                    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Connector Rollout Work Order Builder</h2>
                            <small class="text-muted">Approval-ready work orders for sales intelligence, CRM, reporting, task governance, AI, HR, DNS, and hosting tools.</small>
                        </div>
                        <span class="badge bg-danger">Work order only</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle admin-connector-work-order-table">
                                <thead>
                                    <tr>
                                        <th>Work Order</th>
                                        <th>Priority</th>
                                        <th>Owner</th>
                                        <th>Approval Gate</th>
                                        <th>Business Case</th>
                                        <th>Field Policy</th>
                                        <th>Approval Packet</th>
                                        <th>Rollback Proof</th>
                                        <th>Guardrail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($connectorWorkOrderBuilder as $order)
                                        <tr>
                                            <td data-label="Work Order">
                                                <strong class="d-block">{{ $order['work_order'] }}</strong>
                                                <span class="small text-muted">{{ $order['category'] }} / {{ $order['phase'] }}</span>
                                            </td>
                                            <td data-label="Priority">
                                                <span class="badge bg-{{ $order['tone'] }}">{{ $order['priority'] }}</span>
                                            </td>
                                            <td data-label="Owner" class="small">{{ $order['owner'] }}</td>
                                            <td data-label="Approval Gate" class="small">{{ $order['approval_gate'] }}</td>
                                            <td data-label="Business Case" class="small text-muted">{{ $order['business_case'] }}</td>
                                            <td data-label="Field Policy" class="small">{{ $order['field_policy'] }}</td>
                                            <td data-label="Approval Packet" class="small">{{ $order['approval_packet'] }}</td>
                                            <td data-label="Rollback Proof" class="small text-danger">{{ $order['rollback'] }}</td>
                                            <td data-label="Guardrail" class="small text-danger">{{ $order['guardrail'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white small text-muted">
                        Work orders prepare approvals only. They do not connect accounts, create API keys, send outreach, export contacts, deploy Vercel, update DNS, or change production files.
                    </div>
                </div>
                <div class="card border-0 shadow-sm h-100 mb-3">
                    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Connector Priority Matrix</h2>
                            <small class="text-muted">Impact, effort, risk, and decision guidance for approved future connectors.</small>
                        </div>
                        <span class="badge bg-dark">Management approval first</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle admin-connector-priority-table">
                                <thead>
                                    <tr>
                                        <th>Connector Group</th>
                                        <th>Owner</th>
                                        <th>Impact</th>
                                        <th>Effort</th>
                                        <th>Risk</th>
                                        <th>Priority Score</th>
                                        <th>Decision</th>
                                        <th>Guardrail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($connectorPriorityMatrix as $priority)
                                        <tr>
                                            <td data-label="Connector Group">
                                                <strong class="d-block">{{ $priority['name'] }}</strong>
                                                <span class="small text-muted">{{ $priority['category'] }}</span>
                                            </td>
                                            <td data-label="Owner" class="small">{{ $priority['owner'] }}</td>
                                            <td data-label="Impact">
                                                <div class="small fw-semibold">{{ $priority['impact'] }}/100</div>
                                                <div class="progress" style="height: 7px;" role="progressbar" aria-label="{{ $priority['name'] }} impact" aria-valuenow="{{ $priority['impact'] }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-success" style="width: {{ $priority['impact'] }}%"></div>
                                                </div>
                                            </td>
                                            <td data-label="Effort">
                                                <div class="small fw-semibold">{{ $priority['effort'] }}/100</div>
                                                <div class="progress" style="height: 7px;" role="progressbar" aria-label="{{ $priority['name'] }} effort" aria-valuenow="{{ $priority['effort'] }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-warning" style="width: {{ $priority['effort'] }}%"></div>
                                                </div>
                                            </td>
                                            <td data-label="Risk">
                                                <span class="badge bg-{{ $priority['tone'] }}">{{ $priority['risk'] }}</span>
                                            </td>
                                            <td data-label="Priority Score">
                                                <strong>{{ $priority['priority_score'] }}</strong>
                                            </td>
                                            <td data-label="Decision" class="small">
                                                <strong class="d-block">{{ $priority['decision'] }}</strong>
                                                <span class="text-muted">{{ $priority['recommendation'] }}</span>
                                            </td>
                                            <td data-label="Guardrail" class="small text-danger">{{ $priority['guardrail'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white small text-muted">
                        This matrix is a planning tool only. It does not authenticate, sync, export, publish, change DNS, or change hosting.
                    </div>
                </div>
                <div class="card border-0 shadow-sm h-100 mb-3 admin-connector-readiness-checklist">
                    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Connector Readiness Checklist</h2>
                            <small class="text-muted">Approval, data governance, rollback, and safety checks required before any connector can move beyond planning.</small>
                        </div>
                        <span class="badge bg-dark">Planning-only checklist</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle admin-connector-readiness-table">
                                <thead>
                                    <tr>
                                        <th>Connector</th>
                                        <th>Risk</th>
                                        <th>Owner</th>
                                        <th>Readiness</th>
                                        <th>Required Checks</th>
                                        <th>Decision Needed</th>
                                        <th>Guardrail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($connectorReadinessChecklist as $checklist)
                                        <tr>
                                            <td data-label="Connector">
                                                <strong class="d-block">{{ $checklist['connector'] }}</strong>
                                                <span class="small text-muted">{{ $checklist['category'] }} / {{ $checklist['phase'] }}</span>
                                                <span class="d-block small text-muted">Priority score: {{ $checklist['priority_score'] }}</span>
                                            </td>
                                            <td data-label="Risk"><span class="badge bg-{{ $checklist['tone'] }}">{{ $checklist['risk'] }}</span></td>
                                            <td data-label="Owner" class="small">{{ $checklist['owner'] }}</td>
                                            <td data-label="Readiness"><span class="badge bg-light text-dark border">{{ $checklist['readiness'] }}</span></td>
                                            <td data-label="Required Checks" class="small">
                                                <ul class="mb-0 ps-3">
                                                    @foreach ($checklist['required_checks'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td data-label="Decision Needed" class="small">
                                                <strong class="d-block">{{ $checklist['approval_gate'] }}</strong>
                                                <span class="text-muted">{{ $checklist['missing_decision'] }}</span>
                                            </td>
                                            <td data-label="Guardrail" class="small text-danger">{{ $checklist['guardrail'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white small text-muted">
                        Checklist rows are advisory. They do not connect apps, create API keys, sync contacts, export lead data, change DNS, deploy Vercel, or modify public websites.
                    </div>
                </div>
                <div class="card border-0 shadow-sm h-100 mb-3 admin-connector-approval-templates">
                    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Connector Approval Evidence Templates</h2>
                            <small class="text-muted">Reusable sign-off evidence for future connector approval, data scope, rollback, and audit review.</small>
                        </div>
                        <span class="badge bg-danger">Evidence required before connection</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle admin-connector-evidence-table">
                                <thead>
                                    <tr>
                                        <th>Connector</th>
                                        <th>Risk</th>
                                        <th>Owner</th>
                                        <th>Data Scope</th>
                                        <th>Required Evidence</th>
                                        <th>Review Cadence</th>
                                        <th>Guardrail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($connectorApprovalTemplates as $template)
                                        <tr>
                                            <td data-label="Connector">
                                                <strong class="d-block">{{ $template['connector'] }}</strong>
                                                <span class="small text-muted">{{ $template['category'] }} / {{ $template['phase'] }}</span>
                                                <span class="d-block small text-muted">{{ $template['sign_off_gate'] }}</span>
                                            </td>
                                            <td data-label="Risk"><span class="badge bg-{{ $template['tone'] }}">{{ $template['risk'] }}</span></td>
                                            <td data-label="Owner" class="small">{{ $template['owner'] }}</td>
                                            <td data-label="Data Scope" class="small text-muted">{{ $template['data_scope'] }}</td>
                                            <td data-label="Required Evidence" class="small">
                                                <ul class="mb-2 ps-3">
                                                    @foreach ($template['required_artifacts'] as $artifact)
                                                        <li>{{ $artifact }}</li>
                                                    @endforeach
                                                </ul>
                                                <div class="text-danger">{{ $template['rollback_evidence'] }}</div>
                                            </td>
                                            <td data-label="Review Cadence" class="small">{{ $template['review_cadence'] }}</td>
                                            <td data-label="Guardrail" class="small text-danger">{{ $template['guardrail'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white small text-muted">
                        Templates are internal approval aids only. They do not authorize external app access, API keys, contact export, outreach, DNS, hosting, or production deployment.
                    </div>
                </div>
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Smart Connector Rollout Planner</h2>
                        <small class="text-muted">Suggested external tools organized by phase, owner, approval gate, and safety rule. Advisory only until separately approved.</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle admin-connector-table">
                                <thead>
                                    <tr>
                                        <th>Connector</th>
                                        <th>Phase</th>
                                        <th>Owner</th>
                                        <th>Approval Gate</th>
                                        <th>Readiness</th>
                                        <th>Recommended Use</th>
                                        <th>Guardrail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($connectorUpgrades as $connector)
                                        <tr>
                                            <td data-label="Connector">
                                                <strong class="d-block">{{ $connector['name'] }}</strong>
                                                <span class="small text-muted">{{ $connector['category'] }}</span>
                                            </td>
                                            <td data-label="Phase" class="small">{{ $connector['phase'] }}</td>
                                            <td data-label="Owner" class="small">{{ $connector['data_owner'] }}</td>
                                            <td data-label="Approval Gate" class="small">{{ $connector['approval_gate'] }}</td>
                                            <td data-label="Readiness">
                                                <span class="badge bg-light text-dark border">{{ $connector['readiness'] }}</span>
                                            </td>
                                            <td data-label="Recommended Use" class="small text-muted">{{ $connector['recommendation'] }}</td>
                                            <td data-label="Guardrail" class="small">
                                                <div>{{ $connector['guardrail'] }}</div>
                                                @if (!empty($connector['checklist']))
                                                    <ul class="mt-2 mb-0 ps-3">
                                                        @foreach ($connector['checklist'] as $item)
                                                            <li>{{ $item }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Email Delivery Health</h2>
                            <small class="text-muted">Lead notifications must remain reliable before scaling automation.</small>
                        </div>
                        @if (\App\Support\AdminPermissions::can($admin, 'email_failures.view'))
                            <a href="{{ route('backend_Email_Failures_Index') }}" class="btn btn-sm btn-outline-primary">View Failures</a>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <div class="admin-health-pill">
                                    <span>Primary SMTP</span>
                                    <strong class="{{ $emailHealth['primary']['configured'] ? 'text-success' : 'text-danger' }}">
                                        {{ $emailHealth['primary']['configured'] ? 'Configured' : 'Missing' }}
                                    </strong>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="admin-health-pill">
                                    <span>Backup SMTP</span>
                                    <strong class="{{ $emailHealth['backup']['configured'] ? 'text-success' : 'text-danger' }}">
                                        {{ $emailHealth['backup']['configured'] ? 'Configured' : 'Missing' }}
                                    </strong>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="admin-health-pill">
                                    <span>Failed emails today</span>
                                    <strong>{{ number_format($emailHealth['failed_today']) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const copyButtons = document.querySelectorAll('.js-copy-playbook');
            const evidenceTemplateButtons = document.querySelectorAll('.js-apply-evidence-template');
            const evidenceDecisionSelect = document.querySelector('.admin-decision-evidence-log select[name="decision_key"]');
            const evidenceDecisionTitle = document.querySelector('.admin-decision-evidence-log input[name="decision_title"]');
            const evidenceStatusSelect = document.querySelector('.admin-decision-evidence-log select[name="status"]');
            const evidenceOwnerInput = document.querySelector('.admin-decision-evidence-log input[name="owner"]');
            const evidenceNoteInput = document.querySelector('.admin-decision-evidence-log textarea[name="evidence_note"]');
            const evidenceNextStepInput = document.querySelector('.admin-decision-evidence-log textarea[name="next_step"]');
            const fallbackCopy = (text) => {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.setAttribute('readonly', 'readonly');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
            };

            copyButtons.forEach((button) => {
                button.addEventListener('click', async () => {
                    const text = button.dataset.copyText || '';
                    const defaultLabel = button.dataset.defaultLabel || 'Copy Prompt';

                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(text);
                        } else {
                            fallbackCopy(text);
                        }

                        button.innerHTML = '<i class="fa-solid fa-check me-1"></i>Copied';
                        window.setTimeout(() => {
                            button.innerHTML = '<i class="fa-solid fa-copy me-1"></i>' + defaultLabel;
                        }, 1800);
                    } catch (error) {
                        button.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i>Copy Failed';
                        window.setTimeout(() => {
                            button.innerHTML = '<i class="fa-solid fa-copy me-1"></i>' + defaultLabel;
                        }, 2200);
                    }
                });
            });

            if (evidenceDecisionSelect && evidenceDecisionTitle) {
                const syncEvidenceDecisionTitle = () => {
                    const selectedOption = evidenceDecisionSelect.options[evidenceDecisionSelect.selectedIndex];
                    evidenceDecisionTitle.value = selectedOption ? selectedOption.dataset.title || selectedOption.textContent : evidenceDecisionTitle.value;
                };

                syncEvidenceDecisionTitle();
                evidenceDecisionSelect.addEventListener('change', syncEvidenceDecisionTitle);
            }

            evidenceTemplateButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    if (!evidenceDecisionSelect || !evidenceDecisionTitle || !evidenceNoteInput) {
                        return;
                    }

                    const decisionKey = button.dataset.decisionKey || '';
                    const decisionTitle = button.dataset.decisionTitle || 'Automation Center Decision';
                    const status = button.dataset.status || 'In Review';
                    const owner = button.dataset.owner || '';
                    const evidenceNote = button.dataset.evidenceNote || '';
                    const nextStep = button.dataset.nextStep || '';

                    if (decisionKey && !Array.from(evidenceDecisionSelect.options).some((option) => option.value === decisionKey)) {
                        const option = document.createElement('option');
                        option.value = decisionKey;
                        option.dataset.title = decisionTitle;
                        option.textContent = 'Manual Proof Assistant - ' + decisionTitle;
                        evidenceDecisionSelect.appendChild(option);
                    }

                    if (decisionKey) {
                        evidenceDecisionSelect.value = decisionKey;
                    }

                    evidenceDecisionTitle.value = decisionTitle;

                    if (evidenceStatusSelect && status) {
                        evidenceStatusSelect.value = status;
                    }

                    if (evidenceOwnerInput) {
                        evidenceOwnerInput.value = owner;
                    }

                    evidenceNoteInput.value = evidenceNote;

                    if (evidenceNextStepInput) {
                        evidenceNextStepInput.value = nextStep;
                    }

                    button.innerHTML = '<i class="fa-solid fa-check me-1"></i>Applied';
                    window.setTimeout(() => {
                        button.innerHTML = '<i class="fa-solid fa-clipboard-check me-1"></i>Use in Evidence Form';
                    }, 1800);
                });
            });
        });
    </script>
@endsection
