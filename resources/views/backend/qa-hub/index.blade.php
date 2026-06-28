@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="admin-ai-hero mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="admin-eyebrow">Automation Center</span>
                    <h1 class="h3 mb-2">PSFM Admin QA Hub</h1>
                    <p class="mb-0">
                        Governance v1 for first-check, second-check, duplicate control, export verification,
                        connector approval, and small safe improvement cycles.
                    </p>
                </div>
                <div class="admin-readiness-meter text-lg-end">
                    <span class="d-block small text-uppercase">Verified cycles</span>
                    <strong>{{ $summary['verified_cycles'] }} / {{ $summary['total_cycles'] }}</strong>
                    <small class="d-block mt-2">{{ $summary['guardrail'] }}</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="{{ route('backend_Automation_Center_Index') }}" class="btn btn-sm btn-light">
                    <i class="fa-solid fa-bolt me-1"></i> Automation Center
                </a>
                @if (\App\Support\AdminPermissions::can($admin, 'media_speed.view'))
                    <a href="{{ route('backend_Media_Speed_Health_Index') }}" class="btn btn-sm btn-light">
                        <i class="fa-solid fa-images me-1"></i> Media &amp; Speed Health
                    </a>
                @endif
                @if (\App\Support\AdminPermissions::can($admin, 'leads.view'))
                    <a href="{{ route('backend_Leads_Index') }}" class="btn btn-sm btn-light">
                        <i class="fa-solid fa-filter-circle-dollar me-1"></i> CRM Leads
                    </a>
                @endif
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="small text-muted text-uppercase">Total cycles</span>
                        <div class="h3 mb-1">{{ $summary['total_cycles'] }}</div>
                        <p class="small text-muted mb-0">Every cycle records first and second verification before completion.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="small text-muted text-uppercase">Needs approval</span>
                        <div class="h3 mb-1">{{ $summary['needs_approval'] }}</div>
                        <p class="small text-muted mb-0">Risky actions are converted into approval-register items.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="small text-muted text-uppercase">Blocked syncs</span>
                        <div class="h3 mb-1">{{ $summary['blocked_syncs'] }}</div>
                        <p class="small text-muted mb-0">External sync remains blocked until configuration and approval are present.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="small text-muted text-uppercase">Daily assistant</span>
                        <div class="h5 mb-1">08:30 Asia/Riyadh</div>
                        <p class="small text-muted mb-0">Internal summaries only; no external replies, deletions, CRM changes, or campaign edits.</p>
                    </div>
                </div>
            </div>
        </div>

        @if (\App\Support\AdminPermissions::can($admin, 'qa_hub.manage'))
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Create Controlled QA Cycle</h2>
                    <small class="text-muted">Create one small improvement cycle. This record does not modify public content, SEO structure, CRM records, campaigns, media files, DNS, or external systems.</small>
                </div>
                <div class="card-body">
                    <form action="{{ route('backend_Qa_Hub_Cycle_Store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-lg-8">
                            <label class="form-label">Task Title</label>
                            <input type="text" name="task_title" class="form-control" required maxlength="180" placeholder="Example: Verify CRM export buttons after lead workflow update">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Subsystem</label>
                            <select name="subsystem" class="form-select" required>
                                <option>Admin Panel</option>
                                <option>Website</option>
                                <option>SEO Automation</option>
                                <option>CRM Leads</option>
                                <option>Campaign Studio</option>
                                <option>Exports</option>
                                <option>Media & Speed Health</option>
                                <option>AI Assistant</option>
                                <option>Connector Readiness</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Completed Fixes</label>
                            <textarea name="completed_fixes" class="form-control" rows="3" placeholder="Safe internal work completed, if any."></textarea>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Next Safe Step</label>
                            <textarea name="next_safe_step" class="form-control" rows="3" placeholder="The next small controlled action."></textarea>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Safe Improvement List</label>
                            <textarea name="safe_improvement_list" class="form-control" rows="3" placeholder="One item per line or comma separated."></textarea>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Risk Flags</label>
                            <textarea name="risk_flags" class="form-control" rows="3" placeholder="External sync, deletion, SEO structure change, sensitive export..."></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-danger" type="submit" onclick="return confirm('Create this internal QA cycle only? This will not publish content, change SEO, update CRM records, modify campaigns, delete files, send email, change DNS, or sync external tools.')">
                                <i class="fa-solid fa-shield-check me-1"></i> Create QA Cycle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">QA Cycle Register</h2>
                    <small class="text-muted">Tracks completed fixes, first and second checks, duplicates, speed/media, exports, CRM/SEO/campaign status, connector status, risks, and approvals.</small>
                </div>
                <span class="badge bg-danger">Approval-first governance</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Cycle</th>
                                <th>Status</th>
                                <th>Double Check</th>
                                <th>Duplicate / Speed / Connector</th>
                                <th>Exports</th>
                                <th>Record Check</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cycles as $cycle)
                                <tr>
                                    <td>
                                        <strong class="d-block">{{ $cycle->task_title }}</strong>
                                        <span class="small text-muted">{{ $cycle->cycle_uid }} / {{ $cycle->subsystem }}</span>
                                        <p class="small text-muted mb-0 mt-1">{{ $cycle->next_safe_step }}</p>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $cycle->status === 'Verified' ? 'success' : ($cycle->status === 'Blocked' ? 'danger' : ($cycle->status === 'Needs Approval' ? 'warning text-dark' : 'secondary')) }}">
                                            {{ $cycle->status }}
                                        </span>
                                        <span class="d-block small text-muted mt-1">Last check: {{ $cycle->last_checked_at?->format('Y-m-d H:i') ?? 'Pending' }}</span>
                                    </td>
                                    <td class="small">
                                        <div>First: <strong>{{ $cycle->first_check_result ?: 'Pending' }}</strong></div>
                                        <div>Second: <strong>{{ $cycle->second_check_result ?: 'Pending' }}</strong></div>
                                    </td>
                                    <td class="small">
                                        <div><strong>Duplicates:</strong> {{ \Illuminate\Support\Str::limit($cycle->duplicate_summary ?: 'Pending duplicate review.', 120) }}</div>
                                        <div><strong>Speed/media:</strong> {{ \Illuminate\Support\Str::limit($cycle->speed_media_summary ?: 'Pending media review.', 120) }}</div>
                                        <div><strong>Sync:</strong> {{ \Illuminate\Support\Str::limit($cycle->connector_sync_status ?: 'Not synced.', 120) }}</div>
                                    </td>
                                    <td>
                                        @if (\App\Support\AdminPermissions::can($admin, 'qa_hub.export'))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach (['csv' => 'CSV', 'xlsx' => 'Excel', 'docx' => 'DOCX', 'pdf' => 'PDF'] as $format => $label)
                                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('backend_Qa_Hub_Export', [$cycle, $format]) }}">
                                                        {{ $label }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge bg-light text-dark border">Export permission required</span>
                                        @endif
                                        @if (\App\Support\AdminPermissions::can($admin, 'qa_hub.sync'))
                                            <form action="{{ route('backend_Qa_Hub_Notion_Sync', $cycle) }}" method="POST" class="mt-2">
                                                @csrf
                                                <label class="small text-muted">Notion approval phrase</label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="approval_phrase" class="form-control" placeholder="I APPROVE LIVE NOTION SYNC">
                                                    <button class="btn btn-outline-danger" type="submit" onclick="return confirm('Run approved Notion sync with dedupe key only? This will not sync private lead, HR, vendor, payroll, or client data.')">Sync</button>
                                                </div>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        @if (\App\Support\AdminPermissions::can($admin, 'qa_hub.manage'))
                                            <form action="{{ route('backend_Qa_Hub_Check_Store', $cycle) }}" method="POST" class="qa-check-form">
                                                @csrf
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <select name="check_stage" class="form-select form-select-sm" required>
                                                            <option value="first_check">First Check</option>
                                                            <option value="second_check">Second Check</option>
                                                            <option value="duplicate_check">Duplicate Check</option>
                                                            <option value="performance_check">Performance Check</option>
                                                            <option value="export_check">Export Check</option>
                                                            <option value="crm_seo_campaign_check">CRM/SEO/Campaign Check</option>
                                                            <option value="connector_sync_check">Connector Sync Check</option>
                                                            <option value="daily_assistant_check">Daily Assistant Check</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <select name="result" class="form-select form-select-sm" required>
                                                            <option>Pass</option>
                                                            <option>Needs Review</option>
                                                            <option>Blocked</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <textarea name="summary" class="form-control form-control-sm" rows="2" required placeholder="Verification summary"></textarea>
                                                    </div>
                                                    <div class="col-12">
                                                        <textarea name="duplicates_detected" class="form-control form-control-sm" rows="2" placeholder="Duplicates detected, or none."></textarea>
                                                    </div>
                                                    <div class="col-12">
                                                        <textarea name="risky_actions" class="form-control form-control-sm" rows="2" placeholder="Risky actions needing approval, if any."></textarea>
                                                    </div>
                                                    <div class="col-12 form-check ms-2">
                                                        <input class="form-check-input" type="checkbox" name="approval_required" value="1" id="approval-required-{{ $cycle->id }}">
                                                        <label class="form-check-label small" for="approval-required-{{ $cycle->id }}">Approval required</label>
                                                    </div>
                                                    <div class="col-12">
                                                        <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Record this QA check only? This will update internal QA evidence and approval items if needed; it will not change public content, CRM records, campaigns, files, or external systems.')">
                                                            Record Check
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        @else
                                            <span class="badge bg-light text-dark border">Manage permission required</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No QA cycles recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($cycles->hasPages())
                <div class="card-footer bg-white">
                    {{ $cycles->links() }}
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-0">External Sync Audit</h2>
                    <small class="text-muted">Dedupe keys, approval phrase status, blocked syncs, Notion results, and connector guardrails.</small>
                </div>
                <span class="badge bg-dark">No broad sync</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Connector</th>
                                <th>Cycle</th>
                                <th>Status</th>
                                <th>Dedupe</th>
                                <th>Response</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentSyncs as $sync)
                                <tr>
                                    <td><strong>{{ ucfirst($sync->connector) }}</strong></td>
                                    <td class="small">{{ $sync->cycle?->cycle_uid ?? $sync->external_key }}</td>
                                    <td><span class="badge bg-{{ $sync->status === 'synced' ? 'success' : ($sync->status === 'blocked' || $sync->status === 'failed' ? 'danger' : 'warning text-dark') }}">{{ $sync->status }}</span></td>
                                    <td class="small">
                                        Checked: {{ $sync->dedupe_checked ? 'Yes' : 'No' }}<br>
                                        Existing record: {{ $sync->duplicate_found ? 'Yes' : 'No' }}
                                    </td>
                                    <td class="small">{{ $sync->response_summary }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No external sync attempt recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white small text-muted">
                Notion uses one record per cycle key. Coupler.io remains reporting/dataflow readiness only. Particl Market Research remains advisory and aggregated. GitHub issue creation and Network Solutions domain actions stay separate approval items.
            </div>
        </div>
    </section>
@endsection
