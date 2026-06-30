@extends('backend.layouts.master')

@section('content')
    @php
        $canManagePortalRequests = \App\Support\AdminPermissions::can(auth('admin')->user(), 'portal_requests.manage');
    @endphp
    <style>
        .portal-approval-shell .portal-kpi {
            border: 1px solid #e5edf6;
            border-radius: 14px;
            background: #fff;
            padding: 16px;
            height: 100%;
            box-shadow: 0 10px 28px rgba(15, 23, 42, .05);
        }

        .portal-approval-shell .portal-kpi span {
            color: #64748b;
            display: block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .portal-approval-shell .portal-kpi strong {
            color: #0f172a;
            display: block;
            font-size: 28px;
            line-height: 1.1;
        }

        .portal-approval-shell .table td {
            vertical-align: top;
        }

        .portal-approval-shell .table td,
        .portal-approval-shell .table td * {
            overflow-wrap: anywhere;
        }

        .portal-approval-shell .review-form {
            min-width: 260px;
        }

        .portal-approval-shell .approval-history {
            border-left: 3px solid #e2e8f0;
            display: grid;
            gap: 8px;
            margin-top: 10px;
            padding-left: 10px;
        }

        .portal-approval-shell .approval-history-item {
            color: #475569;
            font-size: 12px;
            line-height: 1.45;
        }

        .portal-approval-shell .approval-history-item strong {
            color: #0f172a;
        }

        @media (max-width: 767px) {
            .portal-approval-shell .review-form {
                min-width: 100%;
            }
        }
    </style>

    <section class="p-2 p-lg-4 container-fluid portal-approval-shell">
        <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between gap-3">
            <div>
                <h1 class="mb-1 h2 fw-bold">Portal Approvals</h1>
                <p class="mb-0 text-muted">Employee requests, supplier documents, and supplier quotation updates for role-based review.</p>
            </div>
            <span class="badge bg-dark">Local workflow control</span>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6 col-xl-3">
                <div class="portal-kpi">
                    <span>Needs Review</span>
                    <strong>{{ number_format($stats['needs_review'] ?? 0) }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="portal-kpi">
                    <span>Submitted</span>
                    <strong>{{ number_format($stats['submitted'] ?? 0) }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="portal-kpi">
                    <span>Employee</span>
                    <strong>{{ number_format($stats['employee'] ?? 0) }}</strong>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="portal-kpi">
                    <span>Supplier</span>
                    <strong>{{ number_format($stats['vendor'] ?? 0) }}</strong>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0">
                <h2 class="h5 mb-1 fw-bold">Department Approval Queues</h2>
                <p class="mb-0 text-muted">Direct queues for HR, Operations, Finance, Procurement, and Management review.</p>
            </div>
            <div class="card-body pt-0">
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($approvalRoles as $roleValue => $roleLabel)
                        <a class="btn btn-sm {{ request('approval_role') === $roleValue ? 'btn-dark' : 'btn-outline-secondary' }}"
                            href="{{ route('backend_Portal_Requests_Queue', ['approvalRole' => $roleValue]) }}">
                            {{ $roleLabel }}
                            <span class="badge {{ request('approval_role') === $roleValue ? 'bg-light text-dark' : 'bg-secondary' }} ms-1">
                                {{ number_format((int) ($stats['role_counts'][$roleValue] ?? 0)) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('backend_Portal_Requests_Index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label small text-muted" for="portal-type">Portal</label>
                        <select id="portal-type" name="portal_type" class="form-select form-select-sm">
                            <option value="all">All Portals</option>
                            <option value="employee" @selected(request('portal_type') === 'employee')>Employee</option>
                            <option value="vendor" @selected(request('portal_type') === 'vendor')>Supplier</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label class="form-label small text-muted" for="request-type">Request Type</label>
                        <select id="request-type" name="request_type" class="form-select form-select-sm">
                            <option value="all">All Request Types</option>
                            @foreach ($requestTypeOptions as $value => $label)
                                <option value="{{ $value }}" @selected(request('request_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label small text-muted" for="status">Status</label>
                        <select id="status" name="status" class="form-select form-select-sm">
                            <option value="all">All Statuses</option>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-2">
                        <label class="form-label small text-muted" for="approval-role">Approval Role</label>
                        <select id="approval-role" name="approval_role" class="form-select form-select-sm">
                            <option value="all">All Roles</option>
                            @foreach ($approvalRoles as $value => $label)
                                <option value="{{ $value }}" @selected(request('approval_role') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-xl-3">
                        <label class="form-label small text-muted" for="search">Search</label>
                        <input id="search" type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name, email, subject, document">
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <a href="{{ route('backend_Portal_Requests_Index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Requester</th>
                            <th>Request</th>
                            <th>Dates / Amount</th>
                            <th>Status</th>
                            <th>Attachment</th>
                            <th>Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($portalRequests as $portalRequest)
                            <tr>
                                <td style="min-width: 210px;">
                                    <strong>{{ $portalRequest->user?->name ?: 'Portal User' }}</strong>
                                    <div class="small text-muted">{{ $portalRequest->user?->email ?: 'No email on file' }}</div>
                                    <span class="badge bg-light text-dark border mt-1">{{ \Illuminate\Support\Str::headline($portalRequest->portal_type) }}</span>
                                </td>
                                <td style="min-width: 260px;">
                                    <strong>{{ $portalRequest->subject }}</strong>
                                    <div class="small text-muted">{{ $portalRequest->typeLabel() }}</div>
                                    @if ($portalRequest->message)
                                        <div class="small mt-1">{{ \Illuminate\Support\Str::limit($portalRequest->message, 160) }}</div>
                                    @endif
                                    @if ($portalRequest->document_type)
                                        <span class="badge bg-light text-dark border mt-1">{{ $portalRequest->document_type }}</span>
                                    @endif
                                </td>
                                <td style="min-width: 180px;">
                                    <div class="small text-muted">From: {{ optional($portalRequest->date_from)->format('d M Y') ?: 'N/A' }}</div>
                                    <div class="small text-muted">To: {{ optional($portalRequest->date_to)->format('d M Y') ?: 'N/A' }}</div>
                                    <strong class="d-block mt-1">{{ $portalRequest->amountLabel() }}</strong>
                                </td>
                                <td style="min-width: 180px;">
                                    <span class="badge bg-primary">{{ $portalRequest->statusLabel() }}</span>
                                    <div class="small text-muted mt-1">{{ $portalRequest->approvalRoleLabel() }} review</div>
                                    <span class="badge bg-light text-dark border mt-1">{{ \Illuminate\Support\Str::headline($portalRequest->priority ?: 'normal') }}</span>
                                    @if ($portalRequest->reviewer)
                                        <div class="small text-muted mt-1">Reviewed by {{ $portalRequest->reviewer->name ?: $portalRequest->reviewer->email }}</div>
                                    @endif
                                    @if (!empty($portalRequest->approval_history))
                                        <div class="approval-history">
                                            @foreach (collect($portalRequest->approval_history)->take(-3) as $historyItem)
                                                <div class="approval-history-item">
                                                    <strong>{{ $statusOptions[$historyItem['status'] ?? ''] ?? \Illuminate\Support\Str::headline($historyItem['status'] ?? 'Status') }}</strong>
                                                    <span>by {{ $historyItem['actor_name'] ?? \Illuminate\Support\Str::headline($historyItem['actor_type'] ?? 'system') }}</span>
                                                    @if (!empty($historyItem['approval_role']))
                                                        <span>({{ $approvalRoles[$historyItem['approval_role']] ?? \Illuminate\Support\Str::headline($historyItem['approval_role']) }})</span>
                                                    @endif
                                                    @if (!empty($historyItem['note']))
                                                        <div>{{ \Illuminate\Support\Str::limit($historyItem['note'], 90) }}</div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td style="min-width: 170px;">
                                    @if ($portalRequest->file_path)
                                        <span class="badge bg-warning text-dark">Private file on record</span>
                                        <div class="small text-muted mt-1">{{ basename($portalRequest->file_path) }}</div>
                                        <a class="btn btn-sm btn-outline-primary mt-2"
                                            href="{{ route('backend_Portal_Requests_Download', $portalRequest) }}">
                                            <i class="fa-solid fa-lock me-1"></i>Protected Download
                                        </a>
                                    @else
                                        <span class="text-muted small">No attachment</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($canManagePortalRequests)
                                    <form method="POST" action="{{ route('backend_Portal_Requests_Update', $portalRequest) }}" class="review-form">
                                        @csrf
                                        @foreach (request()->only(['portal_type', 'request_type', 'status', 'approval_role', 'search']) as $filterKey => $filterValue)
                                            <input type="hidden" name="filters[{{ $filterKey }}]" value="{{ $filterValue }}">
                                        @endforeach
                                        <div class="row g-2">
                                            <div class="col-12 col-md-6">
                                                <select name="status" class="form-select form-select-sm" required>
                                                    @foreach ($statusOptions as $value => $label)
                                                        <option value="{{ $value }}" @selected($portalRequest->status === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <select name="approval_role" class="form-select form-select-sm">
                                                    @foreach ($approvalRoles as $value => $label)
                                                        <option value="{{ $value }}" @selected($portalRequest->approval_role === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <select name="priority" class="form-select form-select-sm">
                                                    @foreach (['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'] as $value => $label)
                                                        <option value="{{ $value }}" @selected(($portalRequest->priority ?: 'normal') === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <textarea name="admin_note" class="form-control form-control-sm" rows="2" maxlength="2000" placeholder="Internal review note">{{ old('admin_note', $portalRequest->admin_note) }}</textarea>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-sm btn-dark w-100">Update Review</button>
                                            </div>
                                        </div>
                                    </form>
                                    @else
                                        <div class="alert alert-light border mb-0 small">
                                            View-only access. Approval updates require Portal Requests Manage permission.
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">No portal requests match the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $portalRequests->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection
