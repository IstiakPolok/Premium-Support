@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-lg-flex align-items-center justify-content-between gap-3">
                    <div>
                        <span class="text-uppercase text-muted small fw-bold">PSFM Digital Growth</span>
                        <h1 class="mb-1 h2 fw-bold">Digital Growth Intelligence</h1>
                        <p class="text-muted mb-0">DreamHost-hosted dashboard for SEO health, indexing, backlink opportunities, blog keywords, competitor gaps, conversion checks, and developer-ready Codex prompts.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3 mt-lg-0">
                        <form action="{{ route('backend_Digital_Growth_Intelligence_Run') }}" method="POST" class="mb-0">
                            @csrf
                            <button class="btn btn-primary" type="submit">
                                <i class="fa-solid fa-chart-line me-2"></i>Run Read-Only Audit
                            </button>
                        </form>
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Website_Health_Agent_Index') }}">
                            <i class="fa-solid fa-stethoscope me-2"></i>Website Health Agent
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Seo_Automation_Index') }}">
                            <i class="fa-solid fa-magnifying-glass-chart me-2"></i>SEO Automation
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $configured = $dashboard['configured'];
            $latestRun = $dashboard['latest_run'];
            $reportSections = $latestRun?->report_sections ?: [];
            $developerTasks = $latestRun?->developer_tasks ?: [];
            $approvalItems = $latestRun?->approval_items ?: [];
            $accessNeeded = $latestRun?->access_needed ?: [];
            $dataImports = $dashboard['data_imports'];
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">OpenAI live connection</span>
                        <h2 class="h4 mt-2 mb-2">{{ $configured['access_token_configured'] ? 'Access token configured' : 'Access token needed' }}</h2>
                        <p class="text-muted mb-3">{{ $configured['access_token_configured'] ? 'The DreamHost backend can call the published Workspace Agent.' : 'Set PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN in DreamHost .env using a Workspace Agent access token. Do not expose it in frontend code.' }}</p>
                        <span class="badge bg-{{ $configured['endpoint_configured'] ? 'success' : 'danger' }}">{{ $configured['api_channel_state'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">Production host</span>
                        <h2 class="h4 mt-2 mb-2">{{ $dashboard['integration_contract']['production_host'] }}</h2>
                        <p class="text-muted mb-0">Reports and approval records stay in the DreamHost Laravel database. OpenAI provides analysis only.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">Agent trigger</span>
                        <h2 class="h6 mt-2 mb-2 text-break">{{ $configured['trigger_id'] ?: 'Not configured' }}</h2>
                        <p class="text-muted mb-0">Published Workspace Agent API channel. Calls must remain server-side and approval-gated.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($dashboard['sections'] as $section)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <span class="text-muted small">{{ $section['label'] }}</span>
                                    <strong class="display-6 d-block">{{ $section['score'] }}</strong>
                                </div>
                                <span class="badge bg-{{ $section['tone'] }}">{{ $section['status'] }}</span>
                            </div>
                            <p class="small text-muted mt-3 mb-0">{{ $section['note'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Read-Only Data Import Adapters</h2>
                    <small class="text-muted">GSC, GA4, PageSpeed, backlink, and keyword sources. Import mode is {{ !empty($dataImports['enabled']) ? 'enabled' : 'disabled' }}.</small>
                </div>
                <span class="badge bg-{{ !empty($dataImports['enabled']) ? 'success' : 'secondary' }}">
                    {{ !empty($dataImports['enabled']) ? 'Read-only import enabled' : 'Readiness only' }}
                </span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Missing Setup</th>
                            <th>Write Policy</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (($dataImports['sources'] ?? []) as $source)
                            <tr>
                                <td>
                                    <strong>{{ $source['label'] }}</strong>
                                    <span class="small text-muted d-block">{{ $source['key'] }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $source['tone'] === 'light' ? 'secondary' : $source['tone'] }}">
                                        {{ $source['status_label'] }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ !empty($source['missing_env']) ? implode(', ', $source['missing_env']) : 'None' }}</td>
                                <td class="small text-muted">{{ $source['write_policy'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (!empty($dataImports['message']))
                <div class="card-body border-top">
                    <p class="small text-muted mb-0">{{ $dataImports['message'] }}</p>
                </div>
            @endif
        </div>

        @if ($latestRun)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <h2 class="h5 mb-0">Latest Audit Run</h2>
                        <small class="text-muted">{{ $latestRun->created_at?->toDateTimeString() }} | {{ $latestRun->run_uuid }}</small>
                    </div>
                    <span class="badge bg-{{ $latestRun->status === 'completed' ? 'success' : 'warning' }}">{{ strtoupper($latestRun->status) }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $latestRun->executive_summary ?: 'No executive summary has been generated yet.' }}</p>
                    @if ($latestRun->error_message)
                        <div class="alert alert-warning mb-0">
                            {{ $latestRun->error_message }}
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Developer Tasks</h2>
                        <small class="text-muted">Codex-ready work items. Nothing is implemented until PSFM approves.</small>
                    </div>
                    <div class="card-body">
                        @forelse ($developerTasks as $task)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between gap-2 mb-2">
                                    <strong>{{ $task['title'] ?? 'Developer task' }}</strong>
                                    <span class="badge bg-light text-dark border">{{ $task['severity'] ?? 'P2' }}</span>
                                </div>
                                <p class="small text-muted mb-2">{{ $task['recommended_fix'] ?? $task['evidence'] ?? 'Review the audit evidence before implementation.' }}</p>
                                @if (!empty($task['codex_prompt']))
                                    <details>
                                        <summary class="small fw-bold">Developer-ready Codex prompt</summary>
                                        <pre class="small bg-light border rounded p-3 mt-2 mb-0 text-wrap">{{ $task['codex_prompt'] }}</pre>
                                    </details>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted mb-0">Run a read-only audit to populate developer tasks.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Access Needed</h2>
                        <small class="text-muted">Full scoring depends on approved read-only data access.</small>
                    </div>
                    <div class="card-body">
                        @if ($accessNeeded)
                            <ul class="mb-0">
                                @foreach ($accessNeeded as $item)
                                    <li class="mb-2">{{ is_array($item) ? ($item['label'] ?? json_encode($item)) : $item }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">No access gaps recorded in the latest report.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Report Sections</h2>
                        <small class="text-muted">Stored monthly report and dashboard narrative.</small>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="digitalGrowthSections">
                            @forelse ($reportSections as $label => $section)
                                <div class="accordion-item">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#section-{{ \Illuminate\Support\Str::slug($label) }}">
                                            {{ $label }}
                                        </button>
                                    </h3>
                                    <div id="section-{{ \Illuminate\Support\Str::slug($label) }}" class="accordion-collapse collapse" data-bs-parent="#digitalGrowthSections">
                                        <div class="accordion-body small text-muted">
                                            {{ is_array($section) ? ($section['summary'] ?? json_encode($section, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) : $section }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted mb-0">Run an audit to create report sections.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Findings and Approval Items</h2>
                        <small class="text-muted">Approval remains mandatory before live changes.</small>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Category</th>
                                    <th>Severity</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($latestRun?->findings ?? collect()) as $finding)
                                    <tr>
                                        <td>
                                            <strong>{{ $finding->title }}</strong>
                                            @if ($finding->url)
                                                <span class="small text-muted d-block text-break">{{ $finding->url }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $finding->category }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $finding->severity }}</span></td>
                                        <td><span class="badge bg-{{ $finding->status === 'open' ? 'warning' : 'secondary' }}">{{ $finding->status }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-muted">No findings have been stored yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($approvalItems)
                        <div class="card-body border-top">
                            <h3 class="h6">Approval queue</h3>
                            <ul class="mb-0">
                                @foreach ($approvalItems as $item)
                                    <li class="mb-2">{{ is_array($item) ? ($item['title'] ?? json_encode($item)) : $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Protected Assets</h2>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            @foreach ($dashboard['protected_assets'] as $asset)
                                <li class="mb-2">{{ $asset }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Operating Guardrails</h2>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            @foreach ($dashboard['guardrails'] as $guardrail)
                                <li class="mb-2">{{ $guardrail }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
