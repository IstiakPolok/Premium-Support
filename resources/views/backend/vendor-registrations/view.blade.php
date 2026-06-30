@extends('backend.layouts.master')
@section('content')
    @php
        $statusLabel = $statusLabels[$vendorRegistration->status] ?? \Illuminate\Support\Str::headline($vendorRegistration->status);
        $badgeClass = \App\Models\VendorRegistration::badgeClass($vendorRegistration->status);
        $safeWebsite = filter_var($vendorRegistration->website, FILTER_VALIDATE_URL) ? $vendorRegistration->website : null;
        $fileFields = \App\Models\VendorRegistration::fileFields();
        $uploadedDocuments = collect(array_keys($fileFields))->filter(fn ($field) => filled($vendorRegistration->{$field}));
        $vendorWorkflowCapabilities = $vendorWorkflowCapabilities ?? [];
        $vendorWorkflowHas = fn (string $field): bool => (bool) ($vendorWorkflowCapabilities[$field] ?? false);
        $reviewChecklist = $vendorWorkflowHas('review_checklist') ? ($vendorRegistration->review_checklist ?: []) : [];
        $validationFlags = $vendorWorkflowHas('validation_flags') ? ($vendorRegistration->validation_flags ?: []) : [];
        $activityHistory = $vendorWorkflowHas('activity_history')
            ? collect($vendorRegistration->activity_history ?: [])->reverse()->take(8)
            : collect();
        $followUpDate = $vendorWorkflowHas('follow_up_date') ? $vendorRegistration->follow_up_date : null;
        $supplierScore = $vendorWorkflowHas('supplier_score') ? $vendorRegistration->supplier_score : null;
        $validationScore = $vendorWorkflowHas('validation_score') ? $vendorRegistration->validation_score : null;
        $assignedReviewerId = $vendorWorkflowHas('assigned_reviewer') ? $vendorRegistration->assigned_reviewer_id : null;
        $internalNotes = $vendorWorkflowHas('internal_notes') ? $vendorRegistration->internal_notes : null;
        $erpVendor = $vendorWorkflowHas('erp_vendor_link') ? $vendorRegistration->erpVendor : null;
    @endphp

    <style>
        .vendor-view-hero {
            border-radius: 22px;
            padding: 24px;
            background: linear-gradient(135deg, #07172d, #12365f);
            color: #fff;
            box-shadow: 0 20px 46px rgba(7, 23, 45, .18);
            overflow: hidden;
        }

        .vendor-view-hero h2,
        .vendor-view-hero p {
            color: #fff;
        }

        .vendor-view-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            max-width: 100%;
            white-space: normal;
            line-height: 1.25;
        }

        .vendor-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .vendor-detail-item {
            padding: 14px;
            border-radius: 14px;
            border: 1px solid #e4eaf2;
            background: #fff;
            min-height: 100%;
            overflow-wrap: anywhere;
        }

        .vendor-detail-item span {
            display: block;
            margin-bottom: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .vendor-detail-item strong,
        .vendor-detail-item div {
            color: #0f172a;
        }

        .vendor-document-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 14px;
            border: 1px solid #e4eaf2;
            border-radius: 14px;
            background: #fff;
            min-height: 74px;
            overflow-wrap: anywhere;
        }

        .vendor-document-card i {
            color: #ed1c24;
        }

        .vendor-source-box pre {
            max-height: 220px;
            overflow: auto;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .vendor-review-page .card {
            border-radius: 18px !important;
        }

        .vendor-review-page .card-header {
            border-bottom-color: #edf1f7;
        }

        .vendor-review-page .btn {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: normal;
            text-align: center;
        }

        @media (max-width: 767px) {
            .vendor-detail-grid {
                grid-template-columns: 1fr;
            }

            .vendor-document-card {
                align-items: stretch;
                flex-direction: column;
            }

            .vendor-document-card .btn {
                width: 100%;
            }
        }
    </style>

    <section class="p-2 p-lg-4 container-fluid vendor-review-page">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Vendor Registration Review</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Vendor_Registrations_Index') }}">Vendor Registrations</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Review</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @include('backend.components.whatsapp-button', [
                            'phone' => $vendorRegistration->phone,
                            'message' => 'Hello, this is PSFM regarding your vendor registration.',
                            'class' => 'btn btn-success',
                        ])
                        <a href="mailto:{{ $vendorRegistration->email }}" class="btn btn-outline-primary">
                            <i class="fa-solid fa-envelope me-1"></i>Email Vendor
                        </a>
                        <a href="{{ route('backend_Vendor_Registrations_Index') }}" class="btn btn-outline-secondary">
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="vendor-view-hero mb-3">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div>
                    <span class="vendor-view-chip"><i class="fa-solid fa-layer-group"></i>{{ $vendorRegistration->supplier_category }}</span>
                    <h2 class="mt-3 mb-2">{{ $vendorRegistration->company_name }}</h2>
                    <p class="mb-0">{{ \Illuminate\Support\Str::limit($vendorRegistration->service_scope, 180) }}</p>
                </div>
                <div class="text-md-end">
                    <span class="badge {{ $badgeClass }} mb-2">{{ $statusLabel }}</span>
                    <div class="small text-white-50">Submitted {{ optional($vendorRegistration->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</div>
                    <div class="small text-white-50">Documents {{ $uploadedDocuments->count() }} / {{ count($fileFields) }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0"><i class="fas fa-building me-2 text-primary"></i>Company & Contact Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="vendor-detail-grid">
                            <div class="vendor-detail-item"><span>Contact Person</span><strong>{{ $vendorRegistration->contact_person }}</strong></div>
                            <div class="vendor-detail-item"><span>Phone / WhatsApp</span><strong>{{ $vendorRegistration->phone }}</strong></div>
                            <div class="vendor-detail-item"><span>Email</span><a href="mailto:{{ $vendorRegistration->email }}">{{ $vendorRegistration->email }}</a></div>
                            <div class="vendor-detail-item"><span>City / Location</span><strong>{{ $vendorRegistration->city }}</strong></div>
                            <div class="vendor-detail-item"><span>CR Number</span><strong>{{ $vendorRegistration->cr_number ?? 'N/A' }}</strong></div>
                            <div class="vendor-detail-item"><span>VAT Number</span><strong>{{ $vendorRegistration->vat_number ?? 'N/A' }}</strong></div>
                            <div class="vendor-detail-item"><span>Website</span>
                                @if ($safeWebsite)
                                    <a href="{{ $safeWebsite }}" target="_blank" rel="noopener noreferrer">{{ $safeWebsite }}</a>
                                @else
                                    <strong>{{ $vendorRegistration->website ?? 'N/A' }}</strong>
                                @endif
                            </div>
                            <div class="vendor-detail-item"><span>Coverage Cities</span><strong>{{ $vendorRegistration->coverage_cities ?? 'N/A' }}</strong></div>
                            <div class="vendor-detail-item"><span>Years Experience</span><strong>{{ $vendorRegistration->years_experience ?? 'N/A' }}</strong></div>
                            <div class="vendor-detail-item"><span>Team Size</span><strong>{{ $vendorRegistration->team_size ?? 'N/A' }}</strong></div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0"><i class="fa-solid fa-clipboard-list me-2 text-primary"></i>Scope & Message</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h5 class="fw-bold">Service / Material Scope</h5>
                            <p class="mb-0">{{ $vendorRegistration->service_scope }}</p>
                        </div>
                        <div>
                            <h5 class="fw-bold">Additional Details</h5>
                            <p class="mb-0">{{ $vendorRegistration->message }}</p>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 vendor-source-box">
                    <div class="card-header bg-white">
                        <h4 class="mb-0"><i class="fa-solid fa-shield-halved me-2 text-primary"></i>Source & Security Context</h4>
                    </div>
                    <div class="card-body">
                        <div class="vendor-detail-grid">
                            <div class="vendor-detail-item"><span>Source Page</span><div class="text-break">{{ $vendorRegistration->source_page ?? 'N/A' }}</div></div>
                            <div class="vendor-detail-item"><span>IP Address</span><strong>{{ $vendorRegistration->ip_address ?? 'N/A' }}</strong></div>
                            <div class="vendor-detail-item" style="grid-column: 1 / -1;"><span>User Agent</span><div class="text-break">{{ $vendorRegistration->user_agent ?? 'N/A' }}</div></div>
                        </div>

                        @if (!empty($vendorRegistration->submitted_context))
                            <div class="mt-3">
                                <span class="d-block mb-1 text-muted fw-bold small text-uppercase">Submitted Context</span>
                                <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ json_encode($vendorRegistration->submitted_context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Review Status</h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                            @if ($vendorWorkflowHas('erp_vendor_link') && $erpVendor)
                                <span class="badge bg-success ms-1">ERP Linked</span>
                            @elseif ($vendorWorkflowHas('erp_vendor_link') && $vendorRegistration->status === \App\Models\VendorRegistration::STATUS_APPROVED)
                                <span class="badge bg-warning text-dark ms-1">Approved, not in ERP</span>
                            @endif
                        </p>
                        @if ($vendorWorkflowHas('erp_vendor_link'))
                            @if ($erpVendor)
                                <div class="alert alert-success border mb-3">
                                    <strong>ERP Vendor Management</strong><br>
                                    {{ $erpVendor->vendor_code }} - {{ $erpVendor->company_name }}
                                    <div class="mt-2">
                                        <a class="btn btn-sm btn-outline-success" href="{{ route('backend_Erp_Vendors_Edit', $erpVendor->id) }}">
                                            <i class="fa-solid fa-truck-field me-1"></i>Open ERP Vendor
                                        </a>
                                    </div>
                                </div>
                            @elseif (!in_array($vendorRegistration->status, [\App\Models\VendorRegistration::STATUS_REJECTED, \App\Models\VendorRegistration::STATUS_SPAM], true))
                                <form method="POST" action="{{ route('backend_Vendor_Registrations_Sync_Erp', $vendorRegistration) }}" class="mb-3" onsubmit="return confirm('Approve this supplier and add/link it to ERP Vendor Management?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fa-solid fa-circle-check me-1"></i>Approve + Add to ERP
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-light border mb-3">
                                    ERP sync is blocked for rejected or spam supplier registrations.
                                </div>
                            @endif
                        @endif
                        <p class="mb-2"><strong>Submitted:</strong> {{ optional($vendorRegistration->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</p>
                        <p class="mb-2"><strong>Submitted Ago:</strong> {{ optional($vendorRegistration->created_at)->diffForHumans() ?? 'N/A' }}</p>
                        <p class="mb-0"><strong>Updated:</strong> {{ optional($vendorRegistration->updated_at)->format('d M Y, h:i A') ?? 'N/A' }}</p>
                    </div>
                    <div class="card-footer bg-white">
                        <form method="POST" action="{{ route('backend_Vendor_Registrations_Status', $vendorRegistration) }}">
                            @csrf
                            <label class="form-label fw-bold" for="vendor-status">Update Vendor Review Status</label>
                            <select id="vendor-status" name="status" class="form-select mb-2">
                                @foreach ($statusLabels as $statusValue => $label)
                                    <option value="{{ $statusValue }}" @selected($statusValue === $vendorRegistration->status)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary w-100" type="submit">Update Status</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Supplier Review Workflow</h4>
                    </div>
                    @if ($vendorWorkflowHas('workflow_form'))
                        <form method="POST" action="{{ route('backend_Vendor_Registrations_Workflow', $vendorRegistration) }}">
                            @csrf
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="assigned_reviewer_id">Assigned Reviewer</label>
                                <select id="assigned_reviewer_id" name="assigned_reviewer_id" class="form-select">
                                    <option value="">Unassigned</option>
                                    @foreach ($admins as $admin)
                                        <option value="{{ $admin->id }}" @selected((int) $assignedReviewerId === (int) $admin->id)>
                                            {{ $admin->name }}{{ $admin->email ? ' - ' . $admin->email : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="follow_up_date">Follow-up Date</label>
                                <input id="follow_up_date" type="datetime-local" name="follow_up_date" class="form-control"
                                    value="{{ $followUpDate ? $followUpDate->format('Y-m-d\TH:i') : '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="supplier_score">Supplier Score</label>
                                <input id="supplier_score" type="number" name="supplier_score" min="0" max="100" class="form-control"
                                    value="{{ old('supplier_score', $supplierScore) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Review Checklist</label>
                                <div class="d-grid gap-2">
                                    @foreach ($reviewChecklistLabels as $key => $label)
                                        <label class="form-check">
                                            <input type="checkbox" name="review_checklist[{{ $key }}]" value="1" class="form-check-input"
                                                @checked((bool) ($reviewChecklist[$key] ?? false))>
                                            <span class="form-check-label">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="internal_notes">Internal Notes</label>
                                <textarea id="internal_notes" name="internal_notes" rows="5" class="form-control"
                                    placeholder="Supplier review notes, document notes, category fit, next steps">{{ old('internal_notes', $internalNotes) }}</textarea>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Save Supplier Review</button>
                        </div>
                        </form>
                    @else
                        <div class="card-body">
                            <p class="mb-2 text-muted">Supplier workflow controls are temporarily unavailable because the workflow database fields are not available.</p>
                            <p class="mb-0 small text-muted">Status updates, documents, vendor contact details, and delete actions remain available.</p>
                        </div>
                    @endif
                </div>

                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Quality Review</h4>
                    </div>
                    <div class="card-body">
                        @if ($vendorWorkflowHas('quality_review'))
                            @if ($vendorWorkflowHas('validation_score'))
                                <p class="mb-2">
                                    <strong>Validation Score:</strong>
                                    {{ is_null($validationScore) ? 'Not scored' : $validationScore . '/100' }}
                                </p>
                            @endif
                            @if (!empty($validationFlags))
                                <ul class="ps-3 mb-0">
                                    @foreach ($validationFlags as $flag)
                                        <li>{{ $flag }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mb-0 text-muted">No quality flags recorded.</p>
                            @endif
                        @else
                            <p class="mb-0 text-muted">Quality review fields are not available yet.</p>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mb-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Submitted Documents</h4>
                    </div>
                    <div class="card-body d-grid gap-2">
                        @foreach ($fileFields as $field => $label)
                            <div class="vendor-document-card">
                                <div>
                                    <i class="fa-solid fa-file-lines me-2"></i>
                                    <strong>{{ $label }}</strong>
                                    <div class="small text-muted">{{ $vendorRegistration->{$field} ? 'Provided' : 'Not provided' }}</div>
                                </div>
                                @if ($vendorRegistration->{$field})
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('backend_Protected_Media_View', ['category' => 'vendor-registration', 'filename' => $vendorRegistration->{$field}]) }}"
                                        target="_blank" rel="noopener noreferrer">
                                        Open
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Activity History</h4>
                    </div>
                    <div class="card-body">
                        @if ($vendorWorkflowHas('activity_history'))
                            @forelse ($activityHistory as $activity)
                                <div class="border-bottom pb-2 mb-2">
                                    <strong>{{ $activity['title'] ?? 'Activity' }}</strong>
                                    <div class="small text-muted">{{ $activity['created_at'] ?? '' }}</div>
                                    @if (!empty($activity['description']))
                                        <div class="small">{{ $activity['description'] }}</div>
                                    @endif
                                </div>
                            @empty
                                <p class="mb-0 text-muted">No activity history recorded yet.</p>
                            @endforelse
                        @else
                            <p class="mb-0 text-muted">Activity history is not available yet.</p>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mt-3">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Quick Actions</h4>
                    </div>
                    <div class="card-body d-grid gap-2">
                        @include('backend.components.whatsapp-button', [
                            'phone' => $vendorRegistration->phone,
                            'message' => 'Hello, this is PSFM regarding your vendor registration.',
                            'class' => 'btn btn-success w-100',
                        ])
                        <a href="mailto:{{ $vendorRegistration->email }}" class="btn btn-outline-primary w-100">
                            <i class="fa-solid fa-envelope me-1"></i>Email Vendor
                        </a>
                        <a class="btn btn-outline-danger w-100"
                            href="{{ route('backend_Vendor_Registrations_Destroy', $vendorRegistration) }}"
                            onclick="return confirm('Delete vendor registration for {{ $vendorRegistration->company_name }}?')">
                            <i class="fa-solid fa-trash me-1"></i>Delete Registration
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
