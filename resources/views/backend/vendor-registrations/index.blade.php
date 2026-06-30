@extends('backend.layouts.master')
@section('content')
    @php
        $fileFields = \App\Models\VendorRegistration::fileFields();
        $vendorWorkflowCapabilities = $vendorWorkflowCapabilities ?? [];
        $vendorWorkflowHas = fn (string $field): bool => (bool) ($vendorWorkflowCapabilities[$field] ?? false);
    @endphp

    <style>
        .vendor-admin-shell .status-filter {
            border-radius: 999px;
            border-width: 2px;
            font-weight: 700;
        }

        .vendor-admin-summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .vendor-admin-summary .summary-card {
            border: 1px solid #e4eaf2;
            border-radius: 16px;
            padding: 14px 16px;
            background: #fff;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
            min-height: 100%;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .vendor-admin-summary .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
        }

        .vendor-admin-summary .summary-card span {
            display: block;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 800;
        }

        .vendor-admin-summary .summary-card strong {
            display: block;
            color: #0f172a;
            font-size: 26px;
            line-height: 1.1;
        }

        .vendor-category-badge {
            display: inline-flex;
            max-width: 240px;
            padding: 7px 10px;
            border-radius: 999px;
            background: #fff1f2;
            color: #b91c1c;
            border: 1px solid #fecdd3;
            font-weight: 800;
            font-size: 12px;
            white-space: normal;
            line-height: 1.25;
        }

        .vendor-action-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .vendor-action-stack .btn,
        .vendor-action-stack a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            white-space: nowrap;
        }

        .vendor-status-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            max-width: 260px;
        }

        .vendor-status-controls .btn {
            font-size: 11px;
            border-radius: 999px;
            padding: 3px 9px;
            line-height: 1.25;
            white-space: normal;
            text-align: center;
        }

        .vendor-admin-shell .table th {
            white-space: nowrap;
        }

        .vendor-admin-shell .table td {
            vertical-align: top;
        }

        .vendor-admin-shell .table td,
        .vendor-admin-shell .table td * {
            overflow-wrap: anywhere;
        }

        .vendor-admin-shell .card-header {
            row-gap: 8px;
        }

        .vendor-admin-shell .form-control,
        .vendor-admin-shell .form-select {
            min-height: 42px;
            border-radius: 12px;
        }

        @media (max-width: 1199px) {
            .vendor-admin-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .vendor-admin-summary {
                grid-template-columns: 1fr;
            }

            .vendor-admin-shell .status-filter,
            .vendor-admin-shell .card-header .btn {
                width: 100%;
                justify-content: center;
            }

            .vendor-action-stack .btn,
            .vendor-action-stack a {
                flex: 1 1 100%;
            }
        }
    </style>

    <section class="p-2 p-lg-4 container-fluid vendor-admin-shell">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Vendor Registrations</h1>
                        <p class="mb-1 text-muted">Supplier prequalification submissions, document review, and category matching.</p>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Vendor Registrations</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('frontend_Vendor_Registration_Create') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                            <i class="fa-solid fa-up-right-from-square me-2"></i>Public Page
                        </a>
                        <a href="{{ route('backend_Page_Sections_Index', ['page_key' => 'vendors_registration']) }}" class="btn btn-dark">
                            <i class="fa-solid fa-pen-to-square me-2"></i>Edit Page Sections
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">Supplier Review Intelligence</h2>
                            <p class="mb-0 text-muted">Prequalification, compliance review, category fit, and vendor pipeline control.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Supplier governance</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($vendorIntelligence as $item)
                                <div class="col-xl col-md-6">
                                    <a href="{{ $item['route'] }}" class="admin-report-card text-decoration-none h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <small class="text-uppercase fw-bold">{{ $item['label'] }}</small>
                                            <span class="badge {{ $item['tone'] }}">Live</span>
                                        </div>
                                        <strong>{{ $item['value'] }}</strong>
                                        <small>{{ $item['description'] }}</small>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h2 class="h5 mb-1 fw-bold">Smart Supplier Options</h2>
                        <p class="mb-0 text-muted">Recommended admin actions for safer supplier onboarding and sourcing readiness.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($vendorAutomationOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-shield-halved"></i></span>
                                        <div>
                                            <h3 class="h6 mb-1 fw-bold">{{ $option['title'] }}</h3>
                                            <p class="mb-0 text-muted">{{ $option['description'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="vendor-admin-summary mb-3">
            <a class="summary-card text-decoration-none" href="{{ route('backend_Vendor_Registrations_Index') }}">
                <span>All Vendors</span>
                <strong>{{ $totalCount }}</strong>
            </a>
            @foreach ($statusLabels as $statusValue => $label)
                <a class="summary-card text-decoration-none" href="{{ route('backend_Vendor_Registrations_Index', ['status' => $statusValue]) }}">
                    <span>{{ $label }}</span>
                    <strong>{{ $statusCounts[$statusValue] ?? 0 }}</strong>
                </a>
            @endforeach
            @if ($vendorWorkflowHas('erp_vendor_link'))
                <a class="summary-card text-decoration-none" href="{{ route('backend_Vendor_Registrations_Index', ['erp_sync' => 'approved_missing']) }}">
                    <span>Approved Not In ERP</span>
                    <strong>{{ \App\Models\VendorRegistration::where('status', \App\Models\VendorRegistration::STATUS_APPROVED)->whereNull('psfm_vendor_id')->count() }}</strong>
                </a>
            @endif
        </div>

        <div class="card rounded-3 border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap gap-2">
                <a class="btn btn-sm status-filter {{ !request('status') ? 'btn-primary' : 'btn-outline-primary text-dark' }}"
                    href="{{ route('backend_Vendor_Registrations_Index') }}">
                    All <span class="ms-2 badge bg-primary border rounded-5">{{ $totalCount }}</span>
                </a>
                @foreach ($statusLabels as $statusValue => $label)
                    <a class="btn btn-sm status-filter {{ request('status') === $statusValue ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                        href="{{ route('backend_Vendor_Registrations_Index', ['status' => $statusValue]) }}">
                        {{ $label }} <span class="ms-2 badge bg-secondary border rounded-5">{{ $statusCounts[$statusValue] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>

            <div class="card-body">
                <form action="{{ route('backend_Vendor_Registrations_Index') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-12 col-lg-6">
                        <label class="form-label" for="vendor-search">Search vendors</label>
                        <input id="vendor-search" type="search" name="search" class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Search by company, contact, phone, email, city or supplier category">
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <label class="form-label" for="vendor-status">Status</label>
                        <select id="vendor-status" name="status" class="form-select">
                            <option value="all">All Statuses</option>
                            @foreach ($statusLabels as $statusValue => $statusLabel)
                                <option value="{{ $statusValue }}" @selected(request('status') === $statusValue)>
                                    {{ $statusLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if ($vendorWorkflowHas('erp_vendor_link'))
                        <div class="col-12 col-md-6 col-lg-3">
                            <label class="form-label" for="erp-sync">ERP Sync</label>
                            <select id="erp-sync" name="erp_sync" class="form-select">
                                <option value="">All ERP Statuses</option>
                                <option value="linked" @selected(request('erp_sync') === 'linked')>Linked to ERP</option>
                                <option value="approved_missing" @selected(request('erp_sync') === 'approved_missing')>Approved but not in ERP</option>
                            </select>
                        </div>
                    @endif
                    <div class="col-12 col-md-6 col-lg-{{ $vendorWorkflowHas('erp_vendor_link') ? '12' : '3' }} d-flex gap-2">
                        <button class="btn btn-primary flex-fill" type="submit">
                            <i class="fa-solid fa-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('backend_Vendor_Registrations_Index') }}" class="btn btn-dark">
                            <i class="fa-solid fa-arrow-rotate-right"></i>
                        </a>
                    </div>
                </form>
            </div>

            <form action="{{ route('backend_Vendor_Registrations_Bulk_Action') }}" method="POST"
                onsubmit="return confirm('Apply this bulk action to the selected vendor registration(s)?');">
                @csrf
                <div class="px-3 pb-3 d-flex flex-wrap align-items-center gap-2">
                    <select name="bulk_action" class="form-select form-select-sm w-auto" required>
                        <option value="">Bulk action</option>
                        <option value="mark_spam">Mark as Spam</option>
                        <option value="delete">Delete Selected</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Apply</button>
                </div>

                <div class="table-responsive">
                    <table class="table mb-0 table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 44px;">
                                    <input type="checkbox" class="form-check-input"
                                        onclick="document.querySelectorAll('.vendor-select').forEach((item) => item.checked = this.checked);">
                                </th>
                                <th>Submitted</th>
                                <th>Company Summary</th>
                                <th>Contact</th>
                                <th>Category</th>
                                <th>Documents</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($registrations as $registration)
                                @php
                                    $statusLabel = $statusLabels[$registration->status] ?? \Illuminate\Support\Str::headline($registration->status);
                                    $badgeClass = \App\Models\VendorRegistration::badgeClass($registration->status);
                                    $uploadedDocuments = collect(array_keys($fileFields))->filter(fn ($field) => filled($registration->{$field}));
                                    $validationFlags = $vendorWorkflowHas('validation_flags') ? ($registration->validation_flags ?: []) : [];
                                    $supplierScore = $vendorWorkflowHas('supplier_score') ? $registration->supplier_score : null;
                                    $assignedReviewer = $vendorWorkflowHas('assigned_reviewer') ? $registration->assignedReviewer : null;
                                    $followUpDate = $vendorWorkflowHas('follow_up_date') ? $registration->follow_up_date : null;
                                    $vendorWhatsAppMessage = 'Hello, this is PSFM regarding your vendor registration.' . "\n" .
                                        'Our team is reviewing your supplier profile and will contact you if there is a suitable requirement.';
                                @endphp
                                <tr>
                                    <td>
                                        <input type="checkbox" name="registration_ids[]" value="{{ $registration->id }}"
                                            class="form-check-input vendor-select">
                                    </td>
                                    <td style="min-width: 145px;">
                                        <span class="fw-semibold">{{ optional($registration->created_at)->diffForHumans() ?? 'N/A' }}</span>
                                        <div class="small text-muted">{{ optional($registration->created_at)->format('d M Y, h:i A') ?? '' }}</div>
                                        <div class="small text-muted">Updated {{ optional($registration->updated_at)->diffForHumans() ?? 'N/A' }}</div>
                                    </td>
                                    <td style="min-width: 260px;">
                                        <strong>{{ $registration->company_name }}</strong>
                                        <div class="small text-muted">{{ $registration->city }}</div>
                                        <div class="small mt-1">{{ \Illuminate\Support\Str::limit($registration->service_scope, 110) }}</div>
                                    </td>
                                    <td style="min-width: 220px;">
                                        <span class="fw-semibold">{{ $registration->contact_person }}</span>
                                        <div class="small">{{ $registration->phone }}</div>
                                        <div class="small text-muted">{{ $registration->email }}</div>
                                    </td>
                                    <td style="min-width: 210px;">
                                        <span class="vendor-category-badge">{{ $registration->supplier_category }}</span>
                                    </td>
                                    <td style="min-width: 160px;">
                                        <span class="badge bg-light text-dark border">{{ $uploadedDocuments->count() }} / {{ count($fileFields) }} uploaded</span>
                                        @if (!is_null($supplierScore))
                                            <span class="badge {{ \App\Models\VendorRegistration::supplierScoreBadge((int) $supplierScore) }} mt-1">Supplier {{ $supplierScore }}/100</span>
                                        @endif
                                        @if (!empty($validationFlags))
                                            <span class="badge bg-warning text-dark mt-1">{{ count($validationFlags) }} review flag(s)</span>
                                        @endif
                                        <div class="small text-muted mt-1">
                                            @foreach($uploadedDocuments as $field)
                                                {{ $fileFields[$field] }}@if(! $loop->last), @endif
                                            @endforeach
                                            @if($uploadedDocuments->isEmpty())
                                                No files provided
                                            @endif
                                        </div>
                                    </td>
                                    <td style="min-width: 260px;">
                                        <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                                        @if ($vendorWorkflowHas('erp_vendor_link') && $registration->erpVendor)
                                            <div class="mt-1">
                                                <span class="badge bg-success">ERP Linked</span>
                                            </div>
                                        @elseif ($vendorWorkflowHas('erp_vendor_link') && $registration->status === \App\Models\VendorRegistration::STATUS_APPROVED)
                                            <div class="mt-1">
                                                <span class="badge bg-warning text-dark">Approved, not in ERP</span>
                                            </div>
                                        @endif
                                        @if ($assignedReviewer)
                                            <div class="small text-muted mt-1">Reviewer: {{ $assignedReviewer->name }}</div>
                                        @endif
                                        @if ($followUpDate)
                                            <div class="small text-muted">Follow-up: {{ $followUpDate->format('d M Y') }}</div>
                                        @endif
                                        <div class="vendor-status-controls mt-2">
                                            @foreach ($statusLabels as $quickStatus => $quickLabel)
                                                <a class="btn btn-outline-secondary {{ $quickStatus === $registration->status ? 'active' : '' }}"
                                                    href="{{ route('backend_Vendor_Registrations_Status', ['vendorRegistration' => $registration, 'status' => $quickStatus]) }}">
                                                    {{ $quickLabel }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td style="min-width: 210px;">
                                        <div class="vendor-action-stack">
                                            @include('backend.components.whatsapp-button', [
                                                'phone' => $registration->phone,
                                                'message' => $vendorWhatsAppMessage,
                                            ])
                                            <a class="btn btn-sm btn-outline-primary"
                                                href="mailto:{{ $registration->email }}">
                                                <i class="fa-solid fa-envelope me-1"></i>Email
                                            </a>
                                            <a class="btn btn-sm btn-outline-dark"
                                                href="{{ route('backend_Vendor_Registrations_View', $registration) }}"
                                                target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-eye me-1"></i> View
                                            </a>
                                            @if ($vendorWorkflowHas('erp_vendor_link') && $registration->erpVendor)
                                                <a class="btn btn-sm btn-outline-success"
                                                    href="{{ route('backend_Erp_Vendors_Edit', $registration->erpVendor->id) }}">
                                                    <i class="fa-solid fa-truck-field me-1"></i> Open ERP Vendor
                                                </a>
                                            @endif
                                            <a class="btn btn-sm btn-outline-danger"
                                                href="{{ route('backend_Vendor_Registrations_Destroy', $registration) }}"
                                                onclick="return confirm('Delete vendor registration for {{ $registration->company_name }}?')">
                                                <i class="fa-solid fa-trash me-1"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No vendor registrations found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="card-footer bg-white">
                {{ $registrations->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection
