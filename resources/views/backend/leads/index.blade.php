@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h1 class="mb-1 h2 fw-bold">CRM Leads</h1>
                        <p class="mb-0 text-muted">Main Leads shows genuine client enquiries. Spam, duplicates, job applicants, vendors and uncertain records are retained in separate review sections.</p>
                    </div>
                    <a href="{{ route('backend_Leads_Export', request()->query()) }}" class="btn btn-outline-primary">
                        <i class="fa-solid fa-file-csv me-2"></i>Export CSV
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3 admin-kpi-grid">
            <div class="col-6 col-lg-2">
                <div class="card border-0 shadow-sm admin-kpi-card">
                    <div class="card-body">
                        <span class="text-muted small">Main Client Leads</span>
                        <h3 class="mb-0">{{ number_format($stats['clients'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="card border-0 shadow-sm admin-kpi-card">
                    <div class="card-body">
                        <span class="text-muted small">Lead-to-Quote</span>
                        <h3 class="mb-0">{{ number_format($stats['lead_to_quote'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="card border-0 shadow-sm admin-kpi-card">
                    <div class="card-body">
                        <span class="text-muted small">Quote-to-Client</span>
                        <h3 class="mb-0">{{ number_format($stats['quote_to_client'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="card border-0 shadow-sm admin-kpi-card">
                    <div class="card-body">
                        <span class="text-muted small">Overdue Response</span>
                        <h3 class="mb-0">{{ number_format($stats['overdue_response'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="card border-0 shadow-sm admin-kpi-card">
                    <div class="card-body">
                        <span class="text-muted small">Pending Quotations</span>
                        <h3 class="mb-0">{{ number_format($stats['pending_quotations'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="card border-0 shadow-sm admin-kpi-card">
                    <div class="card-body">
                        <span class="text-muted small">Follow-ups Today</span>
                        <h3 class="mb-0">{{ number_format($stats['follow_ups_today'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3 admin-sales-intelligence">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">Sales Intelligence Workbench</h2>
                    <small class="text-muted">Next-best-action view for genuine leads, ownership, quotations, and pipeline cleanup.</small>
                </div>
                <span class="badge bg-dark">Human approval required</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($salesIntelligence as $item)
                        <div class="col-xl-3 col-md-6">
                            <a href="{{ $item['route'] }}" class="admin-sales-card text-decoration-none h-100">
                                <span class="badge bg-{{ $item['tone'] }}">{{ $item['title'] }}</span>
                                <strong>{{ number_format((int) $item['value']) }}</strong>
                                <span>{{ $item['detail'] }}</span>
                                <small>{{ $item['action'] }}</small>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Domain Source Intelligence</h2>
                        <small class="text-muted">Separate reporting for Premium, PSFM-SA, and PSFMBD lead streams.</small>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach ($domainIntelligence as $domain)
                                <div class="col-md-4">
                                    <a href="{{ $domain['route'] }}" class="admin-domain-card text-decoration-none h-100">
                                        <span>{{ $domain['label'] }}</span>
                                        <strong>{{ number_format((int) $domain['count']) }}</strong>
                                        <small>{{ $domain['domain'] }}</small>
                                        <p>{{ $domain['focus'] }}</p>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Smart CRM Automation Options</h2>
                        <small class="text-muted">Recommended upgrades and guardrails for the next CRM phase.</small>
                    </div>
                    <div class="card-body">
                        <div class="admin-smart-option-list">
                            @foreach ($crmAutomationOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong>{{ $option['option'] }}</strong>
                                        <span class="badge bg-light text-dark border">{{ $option['status'] }}</span>
                                    </div>
                                    <p class="small text-muted mb-1">{{ $option['recommendation'] }}</p>
                                    <small><strong>Guardrail:</strong> {{ $option['guardrail'] }}</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">CRM Button Safety Check</h2>
                    <small class="text-muted">Admin action controls for lead review, AI drafts, duplicates, and deletion guardrails.</small>
                </div>
                <span class="badge bg-light text-dark border">No auto-send or permanent delete by default</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($actionControlChecklist as $control)
                        <div class="col-md-6 col-xl-3">
                            <div class="border rounded-3 p-3 h-100 bg-light">
                                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                    <strong>{{ $control['label'] }}</strong>
                                    <span class="badge bg-{{ $control['tone'] }}">{{ $control['status'] }}</span>
                                </div>
                                <p class="small text-muted mb-0">{{ $control['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card mb-3 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($sections as $key => $section)
                        <a href="{{ route('backend_Leads_Index', array_merge(request()->except(['page', 'section']), ['section' => $key])) }}"
                            class="btn btn-sm {{ $activeSection === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $section['label'] }}
                            <span class="badge {{ $activeSection === $key ? 'bg-light text-dark' : 'bg-secondary' }} ms-1">{{ number_format($section['count']) }}</span>
                        </a>
                    @endforeach
                </div>

                @php
                    $quickFilters = [
                        'new_leads' => ['label' => 'New', 'count' => $stats['new'] ?? 0],
                        'hot_leads' => ['label' => 'Hot', 'count' => $stats['hot_leads'] ?? 0],
                        'follow_up_today' => ['label' => 'Follow-up Today', 'count' => $stats['follow_ups_today'] ?? 0],
                        'quotation_needed' => ['label' => 'Quotation Needed', 'count' => $stats['pending_quotations'] ?? 0],
                        'duplicate_spam_review' => ['label' => 'Duplicate/Spam Review', 'count' => $stats['duplicate_spam_review'] ?? 0],
                        'overdue_response' => ['label' => 'Overdue Response', 'count' => $stats['overdue_response'] ?? 0],
                        'needs_follow_up' => ['label' => 'Follow-up Due', 'count' => $stats['needs_follow_up'] ?? 0],
                        'quarantined' => ['label' => 'Quarantined', 'count' => $stats['quarantined'] ?? 0],
                        'unassigned_hot' => ['label' => 'Unassigned Hot', 'count' => $stats['unassigned_hot'] ?? 0],
                        'stale_leads' => ['label' => 'Stale', 'count' => $stats['stale_leads'] ?? 0],
                        'premium_site' => ['label' => 'Premium', 'count' => $stats['premium_site'] ?? 0],
                        'psfm_sa_site' => ['label' => 'PSFM-SA', 'count' => $stats['psfm_sa_site'] ?? 0],
                        'psfmbd_site' => ['label' => 'PSFMBD', 'count' => $stats['psfmbd_site'] ?? 0],
                    ];
                @endphp
                <div class="d-flex flex-wrap gap-2 mb-3 admin-quick-filters">
                    @foreach ($quickFilters as $quickKey => $quick)
                        <a href="{{ route('backend_Leads_Index', array_merge(request()->except('page'), ['quick' => $quickKey])) }}"
                            class="btn btn-sm admin-filter-chip {{ request('quick') === $quickKey ? 'btn-dark' : 'btn-outline-secondary' }}">
                            {{ $quick['label'] }}
                            <span class="badge {{ request('quick') === $quickKey ? 'bg-light text-dark' : 'bg-secondary' }} ms-1">{{ number_format($quick['count']) }}</span>
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('backend_Leads_Index') }}" class="row g-2 align-items-end">
                    <input type="hidden" name="section" value="{{ $activeSection }}">
                    @if (request('quick'))
                        <input type="hidden" name="quick" value="{{ request('quick') }}">
                    @endif
                    <div class="col-12 col-md-4 col-xl-2">
                        <label class="form-label small text-muted">Domain</label>
                        <select name="domain_source" class="form-select form-select-sm">
                            <option value="">All Domains</option>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain }}" @selected(request('domain_source') === $domain)>{{ $domain }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label class="form-label small text-muted">Priority</label>
                        <select name="priority" class="form-select form-select-sm">
                            <option value="">All Priority</option>
                            @foreach ($priorities as $priority)
                                <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label class="form-label small text-muted">Assigned</label>
                        <select name="assigned_staff_id" class="form-select form-select-sm">
                            <option value="">All Staff</option>
                            @foreach ($admins as $admin)
                                <option value="{{ $admin->id }}" @selected((string) request('assigned_staff_id') === (string) $admin->id)>{{ $admin->name ?: $admin->email }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label class="form-label small text-muted">Service</label>
                        <select name="service" class="form-select form-select-sm">
                            <option value="">All Services</option>
                            @foreach ($services as $service)
                                <option value="{{ $service }}" @selected(request('service') === $service)>{{ $service }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 col-xl-2">
                        <label class="form-label small text-muted">City</label>
                        <select name="city" class="form-select form-select-sm">
                            <option value="">All Cities</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3 col-xl-2">
                        <label class="form-label small text-muted">From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-3 col-xl-2">
                        <label class="form-label small text-muted">To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-3 col-xl-1">
                        <label class="form-label small text-muted">Score Min</label>
                        <input type="number" name="score_min" min="0" max="100" value="{{ request('score_min') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-3 col-xl-1">
                        <label class="form-label small text-muted">Score Max</label>
                        <input type="number" name="score_max" min="0" max="100" value="{{ request('score_max') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-3 col-xl-2">
                        <label class="form-label small text-muted">Sort</label>
                        <select name="sort" class="form-select form-select-sm">
                            @foreach (['created_at' => 'Submitted', 'follow_up_date' => 'Follow-up', 'quality_score' => 'Lead Score', 'ai_lead_score' => 'AI Lead Score', 'ai_risk_score' => 'AI Risk', 'opportunity_score' => 'Opportunity', 'last_action_at' => 'Last Action', 'priority' => 'Priority'] as $key => $label)
                                <option value="{{ $key }}" @selected(request('sort', 'created_at') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3 col-xl-1">
                        <label class="form-label small text-muted">Order</label>
                        <select name="direction" class="form-select form-select-sm">
                            <option value="desc" @selected(request('direction', 'desc') === 'desc')>Desc</option>
                            <option value="asc" @selected(request('direction') === 'asc')>Asc</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label small text-muted">Search</label>
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Company, person, phone, email, message">
                    </div>
                    <div class="col-12 col-md-3 col-xl-2 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                        <a href="{{ route('backend_Leads_Index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm admin-leads-card">
            <div class="table-responsive admin-table-wrap">
                <table class="table table-hover align-middle mb-0 admin-leads-table">
                    <thead class="table-light">
                        <tr>
                            <th>Lead</th>
                            <th>Contact</th>
                            <th>Service / City</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Assigned</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leads as $lead)
                            @php
                                $phoneDigits = preg_replace('/\D+/', '', (string) ($lead->normalized_phone ?: $lead->mobile_whatsapp));
                                $whatsappUrl = $phoneDigits ? 'https://wa.me/' . ltrim($phoneDigits, '0') : null;
                                $mailUrl = $lead->email ? 'mailto:' . $lead->email : null;
                                $bucketLabel = \App\Models\Lead::reviewBuckets()[$lead->review_bucket ?: \App\Models\Lead::BUCKET_CLIENT] ?? 'Main Leads';
                            @endphp
                            <tr class="{{ $lead->trashed() ? 'table-warning' : '' }}">
                                <td data-label="Lead">
                                    <div class="fw-semibold">{{ $lead->lead_type }}</div>
                                    <div class="small text-muted">{{ $lead->domain_source ?: 'premium-sa.com' }}</div>
                                    <div class="small text-muted">{{ $lead->uuid }}</div>
                                    <span class="badge {{ \App\Models\Lead::bucketBadgeClass($lead->review_bucket) }} mt-1">{{ $bucketLabel }}</span>
                                    @if ($lead->duplicateOf)
                                        <div class="small text-danger mt-1">Duplicate of {{ $lead->duplicateOf->uuid }}</div>
                                    @endif
                                    @if ($lead->mergedInto)
                                        <div class="small text-danger mt-1">Merged into {{ $lead->mergedInto->uuid }}</div>
                                    @endif
                                </td>
                                <td data-label="Contact">
                                    <div class="fw-semibold">{{ $lead->company_name ?: $lead->contact_person ?: 'N/A' }}</div>
                                    <div class="small {{ $lead->phone_valid === false ? 'text-danger' : 'text-muted' }}">{{ $lead->mobile_whatsapp ?: 'No phone' }}</div>
                                    <div class="small {{ $lead->email_valid === false ? 'text-danger' : 'text-muted' }}">{{ $lead->email ?: 'No email' }}</div>
                                </td>
                                <td data-label="Service / City">
                                    <div>{{ $lead->service_requested ?: 'N/A' }}</div>
                                    <div class="small text-muted">{{ $lead->city ?: $lead->district_site_location ?: 'N/A' }}</div>
                                    @if ($lead->recommended_next_action)
                                        <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($lead->recommended_next_action, 80) }}</div>
                                    @endif
                                    @if ($lead->ai_summary)
                                        <div class="small text-muted mt-1"><strong>AI:</strong> {{ \Illuminate\Support\Str::limit($lead->ai_summary, 90) }}</div>
                                    @endif
                                </td>
                                <td data-label="Score">
                                    <span class="badge bg-dark">{{ (int) ($lead->quality_score ?? 0) }}/100</span>
                                    <span class="badge {{ \App\Models\Lead::priorityBadgeClass($lead->priority) }} mt-1">{{ $lead->priority ?: 'Medium' }}</span>
                                    @if (!is_null($lead->ai_lead_score))
                                        <div class="small text-primary mt-1">AI Lead {{ $lead->ai_lead_score }}/100</div>
                                    @endif
                                    @if (!is_null($lead->ai_risk_score))
                                        <div class="small {{ $lead->ai_risk_score >= 60 ? 'text-danger' : 'text-muted' }} mt-1">Risk {{ $lead->ai_risk_score }}/100</div>
                                    @endif
                                    @if (!is_null($lead->opportunity_score))
                                        <div class="small text-success mt-1">Opportunity {{ $lead->opportunity_score }}/100</div>
                                    @endif
                                </td>
                                <td data-label="Status">
                                    <span class="badge {{ \App\Models\Lead::badgeClass($lead->status) }}">{{ $lead->status }}</span>
                                    <span class="badge {{ \App\Models\Lead::stageBadgeClass($lead->pipeline_stage) }} ms-1">{{ $lead->pipeline_stage ?: 'New Lead' }}</span>
                                    @if ($lead->follow_up_date && $lead->follow_up_date->isPast())
                                        <span class="badge bg-danger ms-1">Follow-up Due</span>
                                    @endif
                                    @if ($lead->security_status && $lead->security_status !== 'clean')
                                        <div class="small text-danger mt-1">Security: {{ $lead->security_status }}</div>
                                    @endif
                                </td>
                                <td data-label="Assigned">
                                    {{ $lead->assignedStaff?->name ?: 'Unassigned' }}
                                    @if ($lead->follow_up_date)
                                        <div class="small text-muted">Next: {{ $lead->follow_up_date->format('Y-m-d H:i') }}</div>
                                    @endif
                                </td>
                                <td data-label="Submitted">
                                    <span title="{{ optional($lead->created_at)->format('Y-m-d H:i:s') }}">
                                        {{ optional($lead->created_at)->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="text-end" data-label="Action">
                                    <div class="btn-group">
                                        <a href="{{ route('backend_Leads_View', $lead->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-eye me-1"></i>View
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="visually-hidden">Lead actions</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow">
                                            <li><a class="dropdown-item" href="{{ route('backend_Leads_View', $lead->id) }}"><i class="fa-solid fa-pen-to-square me-2"></i>Edit</a></li>
                                            <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#assignLead{{ $lead->id }}"><i class="fa-solid fa-user-check me-2"></i>Assign</button></li>
                                            <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#statusLead{{ $lead->id }}"><i class="fa-solid fa-list-check me-2"></i>Change Status</button></li>
                                            <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#noteLead{{ $lead->id }}"><i class="fa-solid fa-note-sticky me-2"></i>Add Note</button></li>
                                            <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#followLead{{ $lead->id }}"><i class="fa-solid fa-calendar-plus me-2"></i>Add Follow-up</button></li>
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'generate_ai_review', 'label' => $lead->ai_reviewed_at ? 'Regenerate AI Review' : 'Generate Reply', 'icon' => 'fa-wand-magic-sparkles'])</li>
                                            @if ($lead->ai_reply_draft)
                                                <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'approve_send', 'label' => 'Approve/Send', 'icon' => 'fa-paper-plane', 'confirm' => 'This records approval for manual send only. No automatic message will be sent. Continue?'])</li>
                                            @endif
                                            @if ($whatsappUrl)
                                                <li><a class="dropdown-item" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp me-2"></i>WhatsApp</a></li>
                                            @endif
                                            @if ($mailUrl)
                                                <li><a class="dropdown-item" href="{{ $mailUrl }}"><i class="fa-solid fa-envelope me-2"></i>Email</a></li>
                                            @endif
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'create_quotation', 'label' => 'Create Quotation', 'icon' => 'fa-file-invoice-dollar'])</li>
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'convert_customer', 'label' => 'Convert to Customer', 'icon' => 'fa-handshake'])</li>
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'mark_valid', 'label' => 'Mark Valid', 'icon' => 'fa-circle-check'])</li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><button class="dropdown-item text-danger" type="button" data-bs-toggle="modal" data-bs-target="#quarantineLead{{ $lead->id }}"><i class="fa-solid fa-shield-virus me-2"></i>Quarantine</button></li>
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'mark_spam', 'label' => 'Mark Spam', 'icon' => 'fa-shield-halved'])</li>
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'mark_duplicate', 'label' => 'Mark Duplicate', 'icon' => 'fa-copy'])</li>
                                            <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#mergeLead{{ $lead->id }}"><i class="fa-solid fa-code-merge me-2"></i>Merge Duplicate</button></li>
                                            <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'archive', 'label' => 'Archive', 'icon' => 'fa-box-archive'])</li>
                                            @if ($lead->trashed())
                                                <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'restore', 'label' => 'Restore', 'icon' => 'fa-trash-arrow-up'])</li>
                                                @if ($canForceDelete)
                                                    <li>
                                                        <form method="POST" action="{{ route('backend_Leads_Force_Delete', $lead->id) }}" onsubmit="return confirm('Permanent delete is only for Super Admin. This cannot be undone. Continue?')">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-trash-can me-2"></i>Permanent Delete</button>
                                                        </form>
                                                    </li>
                                                @endif
                                            @else
                                                <li>@include('backend.leads.partials.quick-action-form', ['lead' => $lead, 'action' => 'soft_delete', 'label' => 'Soft Delete', 'icon' => 'fa-trash', 'confirm' => 'Move this lead to Trash? It can be restored later.'])</li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">No CRM leads found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $leads->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>

        @foreach ($leads as $lead)
            @include('backend.leads.partials.action-modals', [
                'lead' => $lead,
                'admins' => $admins,
                'statuses' => $statuses,
                'priorities' => $priorities,
            ])
        @endforeach
    </section>
@endsection
