@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h1 class="mb-1 h2 fw-bold">CRM Lead Details</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Leads_Index') }}">CRM Leads</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $lead->uuid }}</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('backend_Leads_Index') }}" class="btn btn-outline-secondary">Back to Leads</a>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <h4 class="mb-0 text-light">{{ $lead->lead_type }}</h4>
                            <span class="badge {{ \App\Models\Lead::badgeClass($lead->status) }}">{{ $lead->status }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Lead ID</dt>
                            <dd class="col-sm-8">{{ $lead->uuid }}</dd>

                            <dt class="col-sm-4">Domain Source</dt>
                            <dd class="col-sm-8">{{ $lead->domain_source ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Pipeline Stage</dt>
                            <dd class="col-sm-8">
                                <span class="badge {{ \App\Models\Lead::stageBadgeClass($lead->pipeline_stage) }}">{{ $lead->pipeline_stage ?: 'New Lead' }}</span>
                            </dd>

                            <dt class="col-sm-4">Security Score</dt>
                            <dd class="col-sm-8">
                                {{ is_null($lead->lead_score) ? 'N/A' : $lead->lead_score }}
                                <span class="badge {{ $lead->security_status === 'clean' ? 'bg-success' : 'bg-dark' }} ms-1">{{ $lead->security_status ?: 'clean' }}</span>
                            </dd>

                            <dt class="col-sm-4">Lead Quality</dt>
                            <dd class="col-sm-8">
                                <span class="badge bg-dark">{{ (int) ($lead->quality_score ?? 0) }}/100</span>
                                <span class="badge {{ \App\Models\Lead::priorityBadgeClass($lead->priority) }}">{{ $lead->priority ?: 'Medium' }}</span>
                                <span class="badge {{ \App\Models\Lead::bucketBadgeClass($lead->review_bucket) }} ms-1">
                                    {{ \App\Models\Lead::reviewBuckets()[$lead->review_bucket ?: \App\Models\Lead::BUCKET_CLIENT] ?? 'Main Leads' }}
                                </span>
                                @if (!empty($lead->classification_reasons))
                                    <div class="small text-muted mt-1">{{ implode('; ', (array) $lead->classification_reasons) }}</div>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Opportunity Score</dt>
                            <dd class="col-sm-8">
                                {{ is_null($lead->opportunity_score) ? 'N/A' : $lead->opportunity_score . '/100' }}
                                @if ($lead->opportunity_grade)
                                    <span class="badge {{ $lead->opportunity_grade === 'Hot' ? 'bg-danger' : ($lead->opportunity_grade === 'Warm' ? 'bg-warning text-dark' : ($lead->opportunity_grade === 'Spam Risk' ? 'bg-dark' : 'bg-secondary')) }} ms-1">{{ $lead->opportunity_grade }}</span>
                                @endif
                                @if (!empty($lead->opportunity_score_reasons))
                                    <div class="small text-muted mt-1">{{ implode('; ', (array) $lead->opportunity_score_reasons) }}</div>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Recommended Next Action</dt>
                            <dd class="col-sm-8">{{ $lead->recommended_next_action ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">CRM AI Review</dt>
                            <dd class="col-sm-8">
                                @if ($lead->ai_reviewed_at)
                                    <span class="badge bg-primary">{{ $lead->ai_lead_score ?? 0 }}/100 Lead</span>
                                    <span class="badge {{ ($lead->ai_risk_score ?? 0) >= 60 ? 'bg-danger' : 'bg-success' }} ms-1">{{ $lead->ai_risk_score ?? 0 }}/100 Risk</span>
                                    <div class="small text-muted mt-1">
                                        {{ $lead->ai_detected_intent ?: 'Intent N/A' }} |
                                        {{ $lead->ai_service_classification ?: 'Service N/A' }} |
                                        {{ $lead->ai_language ?: 'Language N/A' }} |
                                        {{ $lead->ai_urgency ?: 'Urgency N/A' }}
                                    </div>
                                @else
                                    N/A
                                @endif
                            </dd>

                            <dt class="col-sm-4">Company</dt>
                            <dd class="col-sm-8">{{ $lead->company_name ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Contact Person</dt>
                            <dd class="col-sm-8">{{ $lead->contact_person ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Mobile / WhatsApp</dt>
                            <dd class="col-sm-8">
                                {{ $lead->mobile_whatsapp ?: 'N/A' }}
                                @if ($lead->phone_valid !== null)
                                    <span class="badge {{ $lead->phone_valid ? 'bg-success' : 'bg-danger' }} ms-1">{{ $lead->phone_valid ? 'Valid Saudi Phone' : 'Review Phone' }}</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Email</dt>
                            <dd class="col-sm-8">
                                {{ $lead->email ?: 'N/A' }}
                                @if ($lead->email_valid !== null)
                                    <span class="badge {{ $lead->email_valid ? 'bg-success' : 'bg-danger' }} ms-1">{{ $lead->email_valid ? 'Valid Email' : 'Review Email' }}</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Service Requested</dt>
                            <dd class="col-sm-8">{{ $lead->service_requested ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">City / Site Location</dt>
                            <dd class="col-sm-8">{{ $lead->city ?: $lead->district_site_location ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Facility Type</dt>
                            <dd class="col-sm-8">{{ $lead->facility_property_type ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Urgency</dt>
                            <dd class="col-sm-8">{{ $lead->urgency ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Preferred Visit Time</dt>
                            <dd class="col-sm-8">{{ $lead->preferred_visit_time ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Contract Duration</dt>
                            <dd class="col-sm-8">{{ $lead->contract_duration ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Manpower Quantity</dt>
                            <dd class="col-sm-8">{{ $lead->manpower_quantity ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Assigned Staff</dt>
                            <dd class="col-sm-8">{{ $lead->assignedStaff?->name ?: 'Unassigned' }}</dd>

                            <dt class="col-sm-4">Follow-up Date</dt>
                            <dd class="col-sm-8">{{ optional($lead->follow_up_date)->format('Y-m-d H:i') ?: 'N/A' }}</dd>

                            <dt class="col-sm-4">Source Page</dt>
                            <dd class="col-sm-8 text-break">
                                @if ($lead->page_url)
                                    <a href="{{ $lead->page_url }}" target="_blank" rel="noopener noreferrer">{{ $lead->page_url }}</a>
                                @else
                                    N/A
                                @endif
                            </dd>

                            <dt class="col-sm-4">Message</dt>
                            <dd class="col-sm-8"><pre class="mb-0 small bg-light border rounded p-2 text-break">{{ $lead->message ?: 'N/A' }}</pre></dd>

                            @if ($lead->quarantine_reason)
                                <dt class="col-sm-4">Quarantine Reason</dt>
                                <dd class="col-sm-8 text-danger">{{ $lead->quarantine_reason }}</dd>
                            @endif

                            @if (!empty($lead->quotation_draft))
                                <dt class="col-sm-4">Internal Quotation Draft</dt>
                                <dd class="col-sm-8">
                                    <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ $lead->quotation_draft }}</pre>
                                </dd>
                            @endif

                            @if (!empty($lead->follow_up_draft))
                                <dt class="col-sm-4">Internal Follow-up Draft</dt>
                                <dd class="col-sm-8">
                                    <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ $lead->follow_up_draft }}</pre>
                                </dd>
                            @endif

                            @if (!empty($lead->uploaded_files))
                                <dt class="col-sm-4">Uploaded Files</dt>
                                <dd class="col-sm-8">
                                    @foreach ($lead->uploaded_files as $label => $file)
                                        <div>{{ \Illuminate\Support\Str::headline($label) }}: {{ $file }}</div>
                                    @endforeach
                                </dd>
                            @endif

                            @if (!empty($lead->metadata))
                                <dt class="col-sm-4">Metadata</dt>
                                <dd class="col-sm-8">
                                    <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ json_encode($lead->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                                </dd>
                            @endif
                        </dl>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Internal Notes & History</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('backend_Leads_Store_Note', $lead) }}" class="mb-4">
                            @csrf
                            <div class="mb-2">
                                <textarea name="note" rows="3" class="form-control" required placeholder="Add follow-up note, client update, quotation action, or technician assignment note.">{{ old('note') }}</textarea>
                            </div>
                            <div class="row g-2">
                                <div class="col-12 col-md-4">
                                    <select name="status" class="form-select">
                                        <option value="">Keep Status</option>
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected(old('status') === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <select name="pipeline_stage" class="form-select">
                                        <option value="">Keep Stage</option>
                                        @foreach ($stages as $stage)
                                            <option value="{{ $stage }}" @selected(old('pipeline_stage') === $stage)>{{ $stage }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <input type="datetime-local" name="follow_up_date" value="{{ old('follow_up_date') }}" class="form-control">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100">Add Note</button>
                                </div>
                            </div>
                        </form>

                        @forelse ($lead->notes as $note)
                            <div class="border rounded p-3 mb-2">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <strong>{{ $note->admin?->name ?: 'System / Admin' }}</strong>
                                    <span class="small text-muted">{{ optional($note->created_at)->format('Y-m-d H:i') }}</span>
                                </div>
                                <p class="mb-1 text-break">{{ $note->note }}</p>
                                <div class="small text-muted">
                                    Status: {{ $note->status ?: 'N/A' }}
                                    @if ($note->follow_up_date)
                                        | Follow-up: {{ $note->follow_up_date->format('Y-m-d H:i') }}
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="mb-0 text-muted">No internal notes yet.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Activity Timeline</h5>
                    </div>
                    <div class="card-body">
                        @forelse ($lead->activities as $activity)
                            <div class="border-start border-3 ps-3 pb-3 mb-3">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <strong>{{ $activity->title }}</strong>
                                    <span class="small text-muted">{{ optional($activity->created_at)->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="small text-muted mb-1">
                                    {{ \Illuminate\Support\Str::headline($activity->type) }}
                                    @if ($activity->admin)
                                        by {{ $activity->admin->name }}
                                    @endif
                                </div>
                                @if ($activity->description)
                                    <p class="mb-0 text-break">{{ $activity->description }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="mb-0 text-muted">No activity recorded yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0 text-white">Smart Action Plan</h5>
                    </div>
                    <div class="card-body">
                        <div class="admin-smart-option-list">
                            @foreach ($smartActionPlan as $action)
                                <div class="admin-smart-option">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong>{{ $action['title'] }}</strong>
                                        <span class="badge bg-{{ $action['tone'] }}">Next</span>
                                    </div>
                                    <p class="small text-muted mb-0">{{ $action['detail'] }}</p>
                                </div>
                            @endforeach
                        </div>
                        <div class="alert alert-light border small mt-3 mb-0">
                            AI and automation suggestions are internal guidance only. The admin must approve assignment,
                            quotation, WhatsApp, email, and customer conversion actions.
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">CRM AI Review</h5>
                    </div>
                    <div class="card-body">
                        @if ($lead->ai_reviewed_at)
                            <div class="mb-3">
                                <div class="small text-muted">Summary</div>
                                <p class="mb-0">{{ $lead->ai_summary ?: 'N/A' }}</p>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="small text-muted">Lead Score</div>
                                    <strong>{{ $lead->ai_lead_score ?? 0 }}/100</strong>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted">Risk Score</div>
                                    <strong class="{{ ($lead->ai_risk_score ?? 0) >= 60 ? 'text-danger' : 'text-success' }}">{{ $lead->ai_risk_score ?? 0 }}/100</strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="small text-muted">Missing Information</div>
                                @if (!empty($lead->ai_missing_information))
                                    <ul class="mb-0 ps-3">
                                        @foreach ((array) $lead->ai_missing_information as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="mb-0">No major missing information detected.</p>
                                @endif
                            </div>
                            <div class="mb-3">
                                <div class="small text-muted">Recommended Action</div>
                                <p class="mb-0">{{ $lead->ai_recommended_next_action ?: 'Review lead manually.' }}</p>
                            </div>
                            <div class="mb-3">
                                <div class="small text-muted">Professional Reply Draft</div>
                                <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ $lead->ai_reply_draft ?: 'No draft generated.' }}</pre>
                            </div>
                            <div class="small text-muted">
                                Mode: {{ $lead->ai_mode ?: 'rules' }}<br>
                                Reviewed: {{ $lead->ai_reviewed_at->format('Y-m-d H:i') }}<br>
                                Auto-send: Disabled
                            </div>
                        @else
                            <p class="text-muted">No CRM AI review generated yet.</p>
                        @endif

                        <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="action" value="generate_ai_review">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                {{ $lead->ai_reviewed_at ? 'Regenerate AI Review' : 'Generate Reply' }}
                            </button>
                        </form>
                        @if ($lead->ai_reply_draft)
                            <form method="POST" action="{{ route('backend_Leads_Action', $lead->id) }}" class="mt-2" onsubmit="return confirm('This records approval for manual send only. No automatic message will be sent. Continue?')">
                                @csrf
                                <input type="hidden" name="action" value="approve_send">
                                <button type="submit" class="btn btn-primary w-100">Approve/Send</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Sales AI Assist</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="small text-muted">Grade</div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <strong>{{ $lead->opportunity_grade ?: 'Review' }}</strong>
                                @if (!is_null($lead->opportunity_score))
                                    <span class="badge bg-light text-dark border">{{ $lead->opportunity_score }}/100</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="small text-muted">Next Action</div>
                            <p class="mb-0">{{ $lead->recommended_next_action ?: 'Review lead details and confirm the next step.' }}</p>
                        </div>

                        @if (!empty($lead->opportunity_score_reasons))
                            <div class="mb-3">
                                <div class="small text-muted">Score Reasons</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ((array) $lead->opportunity_score_reasons as $reason)
                                        <li>{{ $reason }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="small text-muted">
                            Mode: {{ $lead->sales_ai_mode ?: 'rules' }}
                            @if ($lead->sales_ai_generated_at)
                                <br>Generated: {{ $lead->sales_ai_generated_at->format('Y-m-d H:i') }}
                            @endif
                            <br>Auto-send: Disabled
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Pipeline Update</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('backend_Leads_Update', $lead) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected(old('status', $lead->status) === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pipeline Stage</label>
                                <select name="pipeline_stage" class="form-select" required>
                                    @foreach ($stages as $stage)
                                        <option value="{{ $stage }}" @selected(old('pipeline_stage', $lead->pipeline_stage ?: \App\Models\Lead::stageFromStatus($lead->status)) === $stage)>{{ $stage }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Priority</label>
                                <select name="priority" class="form-select">
                                    @foreach ($priorities as $priority)
                                        <option value="{{ $priority }}" @selected(old('priority', $lead->priority ?: \App\Models\Lead::PRIORITY_MEDIUM) === $priority)>{{ $priority }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Review Section</label>
                                <select name="review_bucket" class="form-select">
                                    @foreach ($sections as $bucket => $label)
                                        <option value="{{ $bucket }}" @selected(old('review_bucket', $lead->review_bucket ?: \App\Models\Lead::BUCKET_CLIENT) === $bucket)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Assigned Staff</label>
                                <select name="assigned_staff_id" class="form-select">
                                    <option value="">Unassigned</option>
                                    @foreach ($admins as $admin)
                                        <option value="{{ $admin->id }}" @selected((string) old('assigned_staff_id', $lead->assigned_staff_id) === (string) $admin->id)>{{ $admin->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Follow-up Date</label>
                                <input type="datetime-local" name="follow_up_date" value="{{ old('follow_up_date', optional($lead->follow_up_date)->format('Y-m-d\TH:i')) }}" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Internal Summary</label>
                                <textarea name="internal_notes" rows="4" class="form-control">{{ old('internal_notes', $lead->internal_notes) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Update Lead</button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Delivery Attempts</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info py-2 mb-3">
                            <strong>Lead notification email:</strong> sales@premium-sa.com only.
                            <span class="d-block small mb-0">CRM and on-demand lead notifications are not copied or forwarded by the Laravel application to any other email recipient.</span>
                        </div>
                        @forelse ($lead->deliveryAttempts as $attempt)
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between gap-2">
                                    <strong>{{ \Illuminate\Support\Str::headline($attempt->channel) }}</strong>
                                    <span class="badge {{ $attempt->status === 'success' ? 'bg-success' : ($attempt->status === 'failed' ? 'bg-danger' : 'bg-light text-dark') }}">
                                        {{ $attempt->status }}
                                    </span>
                                </div>
                                <div class="small text-muted">{{ optional($attempt->attempted_at)->format('Y-m-d H:i') }}</div>
                                @if ($attempt->target)
                                    <div class="small text-break">Target: {{ $attempt->target }}</div>
                                @endif
                                @if ($attempt->response_code)
                                    <div class="small">Response: {{ $attempt->response_code }}</div>
                                @endif
                                @if ($attempt->error_message)
                                    <div class="small text-danger text-break">{{ $attempt->error_message }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="mb-0 text-muted">No delivery attempts recorded.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
