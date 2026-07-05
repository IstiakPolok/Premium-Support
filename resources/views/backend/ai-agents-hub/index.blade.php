@extends('backend.layouts.master')

@section('content')
    @php
        $currentAdmin = Illuminate\Support\Facades\Auth::guard('admin')->user();
        $canConnectAgents = \App\Support\AdminPermissions::can($currentAdmin, 'ai_agents_hub.connect');
        $canDraftAgents = \App\Support\AdminPermissions::can($currentAdmin, 'ai_agents_hub.run');
        $draftReady = !empty($dashboard['draft_ready']) && !empty($dashboard['draft_agents']);
    @endphp
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-lg-flex align-items-center justify-content-between gap-3">
                    <div>
                        <span class="text-uppercase text-muted small fw-bold">PSFM AI Command</span>
                        <h1 class="mb-1 h2 fw-bold">AI Agents Hub</h1>
                        <p class="text-muted mb-0">Published Workspace Agents mapped to PSFM admin workflows. All admin calls produce draft/advisory output only; Email and WhatsApp remain manual-send workflows.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3 mt-lg-0">
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Digital_Growth_Intelligence_Index') }}">
                            <i class="fa-solid fa-chart-line me-2"></i>Digital Growth
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Leads_Index') }}">
                            <i class="fa-solid fa-filter-circle-dollar me-2"></i>CRM Leads
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">Workspace Agents</span>
                        <h2 class="h4 mt-2 mb-2">{{ $dashboard['enabled'] ? 'Enabled' : 'Disabled' }}</h2>
                        <p class="text-muted mb-0">{{ count($dashboard['draft_agents'] ?? []) }} connected agents can create admin-panel drafts. Admin panel calls remain approval-gated.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">Server access token</span>
                        <h2 class="h4 mt-2 mb-2">{{ $dashboard['access_token_configured'] ? 'Configured' : 'Needed' }}</h2>
                        <p class="text-muted mb-0">Set <code>PSFM_WORKSPACE_AGENT_ACCESS_TOKEN</code> or reuse the Digital Growth token server-side. Token values are never rendered in this admin page.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted">Manual channels</span>
                        <h2 class="h4 mt-2 mb-2">Email + WhatsApp</h2>
                        <p class="text-muted mb-0">Draft only. The admin reviews and sends manually from email or WhatsApp.</p>
                    </div>
                </div>
            </div>
        </div>

        @php
            $whatsappConnection = $dashboard['connections']['whatsapp'] ?? [];
            $whatsappNumber = (string) ($whatsappConnection['destination'] ?? '+966510502530');
            $whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $whatsappNumber);
        @endphp

        <div class="card border-0 shadow-sm mb-4 border-start border-4 border-success">
            <div class="card-body d-lg-flex align-items-center justify-content-between gap-3">
                <div>
                    <span class="text-uppercase text-success small fw-bold">WhatsApp Agent</span>
                    <h2 class="h4 mb-1">Lead Inquiry & WhatsApp Drafting</h2>
                    <p class="text-muted mb-0">Connected number: <strong>{{ $whatsappNumber }}</strong>. The agent creates reply drafts only; admin sends manually after review.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3 mt-lg-0">
                    <a class="btn btn-success" target="_blank" rel="noopener noreferrer" href="{{ $whatsappUrl }}">
                        <i class="fa-brands fa-whatsapp me-2"></i>Open WhatsApp
                    </a>
                    <a class="btn btn-outline-primary" href="#agent_key" onclick="document.getElementById('agent_key').value='lead_whatsapp';document.getElementById('input').focus();">
                        <i class="fa-solid fa-pen-to-square me-2"></i>Create Draft
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($dashboard['connections'] as $channel => $connection)
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <h2 class="h5 mb-0">{{ ucfirst($channel) }} Manual Connection</h2>
                                <small class="text-muted">{{ data_get($connection, 'metadata.note', 'Draft-only channel.') }}</small>
                            </div>
                            <span class="badge bg-{{ !empty($connection['enabled']) ? 'success' : 'secondary' }}">
                                {{ !empty($connection['enabled']) ? 'Enabled' : 'Draft setup' }}
                            </span>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('backend_Ai_Agents_Hub_Connection_Update', $channel) }}" method="POST" class="row g-3">
                                @csrf
                                <div class="col-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" name="enabled" value="1" id="{{ $channel }}_enabled" {{ !empty($connection['enabled']) ? 'checked' : '' }} @disabled(!$canConnectAgents)>
                                        <label class="form-check-label" for="{{ $channel }}_enabled">Enable manual draft workflow</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="{{ $channel }}_display_name">Display name</label>
                                    <input class="form-control" id="{{ $channel }}_display_name" name="display_name" value="{{ old('display_name', $connection['display_name'] ?? '') }}" @disabled(!$canConnectAgents)>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="{{ $channel }}_destination">{{ $channel === 'whatsapp' ? 'WhatsApp number' : 'Email inbox' }}</label>
                                    <input class="form-control" id="{{ $channel }}_destination" name="destination" value="{{ old('destination', $connection['destination'] ?? '') }}" @disabled(!$canConnectAgents)>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="{{ $channel }}_reply_to">Reply-to / public contact</label>
                                    <input class="form-control" id="{{ $channel }}_reply_to" name="reply_to" value="{{ old('reply_to', $connection['reply_to'] ?? '') }}" @disabled(!$canConnectAgents)>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="{{ $channel }}_note">Internal note</label>
                                    <input class="form-control" id="{{ $channel }}_note" name="note" value="{{ old('note', data_get($connection, 'metadata.note', '')) }}" @disabled(!$canConnectAgents)>
                                </div>
                                <div class="col-12">
                                    @if ($canConnectAgents)
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fa-solid fa-floppy-disk me-2"></i>Save {{ ucfirst($channel) }} Setup
                                        </button>
                                    @else
                                        <span class="small text-muted d-inline-block me-2">Connection settings are main-admin only.</span>
                                    @endif
                                    @if ($channel === 'whatsapp')
                                        <a class="btn btn-outline-success ms-2" target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ preg_replace('/\D+/', '', (string) ($connection['destination'] ?? '966510502530')) }}">
                                            <i class="fa-brands fa-whatsapp me-2"></i>Open WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Draft From Admin Panel</h2>
                        <small class="text-muted">Paste a request, email, WhatsApp message, tender brief, or site-visit note. The selected agent drafts; it does not send, publish, submit, or update records.</small>
                    </div>
                    <div class="card-body">
                        @unless ($draftReady)
                            <div class="alert alert-warning">
                                Draft calls are paused until Workspace Agents are enabled and the server-side access token is configured.
                            </div>
                        @endunless
                        <form action="{{ route('backend_Ai_Agents_Hub_Draft') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="agent_key">Agent</label>
                                <select class="form-select" name="agent_key" id="agent_key">
                                    @forelse ($dashboard['draft_agents'] as $agent)
                                        <option value="{{ $agent['key'] }}">{{ $agent['name'] }}</option>
                                    @empty
                                        <option value="">No admin-callable agents configured</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="draft_type">Draft area</label>
                                <select class="form-select" name="draft_type" id="draft_type">
                                    @foreach (($dashboard['draft_areas'] ?? []) as $draftKey => $draftLabel)
                                        <option value="{{ $draftKey }}">{{ $draftLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="input">Request / source content</label>
                                <textarea class="form-control" id="input" name="input" rows="8" placeholder="Paste the client message, tender brief, site visit note, or internal request here."></textarea>
                            </div>
                            <button class="btn btn-primary" type="submit" @disabled(!$canDraftAgents || !$draftReady)>
                                <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Create Draft
                            </button>
                            @unless ($canDraftAgents)
                                <p class="small text-muted mt-2 mb-0">Draft access needs AI Agents Hub run permission.</p>
                            @endunless
                            @if ($canDraftAgents && !$draftReady)
                                <p class="small text-muted mt-2 mb-0">Server setup required: <code>PSFM_WORKSPACE_AGENTS_ENABLED=true</code> and <code>PSFM_WORKSPACE_AGENT_ACCESS_TOKEN</code> in <code>.env</code>.</p>
                            @endif
                        </form>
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

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">AI Draft Approval Log</h2>
                    <small class="text-muted">Admin-only tracking for generated, reviewed, approved, and manually sent draft workflows. No automatic sending is connected here.</small>
                </div>
                <span class="badge bg-light text-dark border">Draft-only governance</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Draft Area</th>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Generated By</th>
                            <th>Reviewed / Approved</th>
                            <th>Manual Send</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($dashboard['latest_draft_logs'] ?? []) as $log)
                            <tr>
                                <td>{{ \Illuminate\Support\Str::headline($log['draft_type']) }}</td>
                                <td class="small text-muted">
                                    {{ $log['source_module'] ?: 'N/A' }}
                                    @if (!empty($log['source_id']))
                                        #{{ $log['source_id'] }}
                                    @endif
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ \Illuminate\Support\Str::headline($log['status']) }}</span></td>
                                <td>{{ $log['generated_by_admin_id'] ?: 'N/A' }}</td>
                                <td class="small text-muted">
                                    Reviewed: {{ $log['reviewed_by_admin_id'] ?: 'N/A' }}<br>
                                    Approved: {{ $log['approved_by_admin_id'] ?: 'N/A' }}
                                </td>
                                <td>{{ $log['sent_manually_by_admin_id'] ?: 'Not recorded' }}</td>
                                <td class="small text-muted">{{ $log['generated_at'] ?: 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No AI draft approval log records yet. Generate a draft or CRM AI review to start the audit trail.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Read-Only Data Import Sources</h2>
                <small class="text-muted">Used by Digital Growth Intelligence. These adapters never publish, sync, or change external accounts without separate approval.</small>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Missing Setup</th>
                            <th>Guardrail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dashboard['data_import_sources'] as $source)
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
                                <td class="small text-muted">
                                    {{ !empty($source['missing_env']) ? implode(', ', $source['missing_env']) : 'None' }}
                                </td>
                                <td class="small text-muted">{{ $source['guardrail'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Published PSFM Agents</h2>
                <small class="text-muted">Admin callable means the published agent has a live API endpoint wired into the existing draft route.</small>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Admin API</th>
                            <th>Purpose</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dashboard['agents'] as $agent)
                            <tr>
                                <td>
                                    <strong>{{ $agent['name'] }}</strong>
                                    <span class="small text-muted d-block">{{ $agent['agent_id'] }}</span>
                                </td>
                                <td>{{ $agent['category'] ?? 'General' }}</td>
                                <td><span class="badge bg-{{ !empty($agent['published']) ? 'success' : 'secondary' }}">{{ !empty($agent['published']) ? 'Published' : 'Draft' }}</span></td>
                                <td>
                                    <span class="badge bg-{{ !empty($agent['admin_callable']) ? 'success' : (!empty($agent['api_ready']) ? 'warning' : 'secondary') }}">
                                        {{ !empty($agent['admin_callable']) ? 'Connected' : (!empty($agent['api_ready']) ? 'Endpoint ready' : 'Manual / ChatGPT') }}
                                    </span>
                                    @if (!empty($agent['trigger_id']))
                                        <span class="small text-muted d-block">{{ $agent['trigger_id'] }}</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $agent['purpose'] ?? 'PSFM workflow support.' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
