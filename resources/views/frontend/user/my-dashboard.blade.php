@extends('frontend.user.layouts.master')
@section('content')
    @php
        $portalProfile = $portalProfile ?? [];
        $metrics = $portalProfile['metrics'] ?? [];
        $records = $portalProfile['records'] ?? [];
        $actions = $portalProfile['actions'] ?? [];
        $quickLinks = $portalProfile['quick_links'] ?? [];
        $portalType = $portalProfile['type'] ?? ($authUser->portal_type ?? 'customer');
        $portalRequests = $portalRequests ?? collect();
        $requestTypeOptions = $portalType === 'vendor'
            ? \App\Models\PortalRequest::SUPPLIER_TYPES
            : \App\Models\PortalRequest::EMPLOYEE_TYPES;
    @endphp
    <section class="p-2 p-lg-4 container-fluid pb-5 mb-5">
        <div class="portal-hero mb-4">
            <div>
                <span class="portal-eyebrow">{{ $portalProfile['label'] ?? 'Customer Portal' }}</span>
                <h1 class="h2 fw-bold mb-2">{{ $portalProfile['headline'] ?? 'PSFM Account Dashboard' }}</h1>
                <p class="mb-0">{{ $portalProfile['summary'] ?? 'Keep your PSFM account details ready for service enquiries and follow-up.' }}</p>
            </div>
            <div class="portal-hero-actions">
                <a href="{{ route('user_My_profile') }}" class="btn btn-light">
                    <i class="fa-solid fa-user-pen me-2"></i>Update Profile
                </a>
                <a href="{{ route('frontend_Contact_Index') }}" class="btn btn-danger">
                    <i class="fa-solid fa-headset me-2"></i>Contact PSFM
                </a>
            </div>
        </div>

        @if (!empty($quickLinks))
            <div class="portal-quick-link-grid mb-4">
                @foreach ($quickLinks as $link)
                    @if (!empty($link['route']) && \Illuminate\Support\Facades\Route::has($link['route']))
                        <a href="{{ route($link['route']) }}" class="portal-quick-link-card">
                            <span class="portal-quick-link-icon">
                                <i class="fa-solid {{ $link['icon'] ?? 'fa-arrow-right' }}"></i>
                            </span>
                            <span>
                                <strong>{{ $link['label'] }}</strong>
                                <small>{{ $link['description'] }}</small>
                            </span>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="row g-3 mb-4">
            @forelse ($metrics as $metric)
                <div class="col-sm-6 col-xl-4">
                    <div class="portal-metric-card h-100">
                        <span>{{ $metric['label'] }}</span>
                        <strong>{{ $metric['value'] }}</strong>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border mb-0">No portal summary is available yet. Update your profile or contact PSFM support.</div>
                </div>
            @endforelse
        </div>

        <div class="row g-3">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-1">Profile Readiness</h2>
                        <small class="text-muted">Information PSFM uses for service, HR, payroll, vendor, or client coordination.</small>
                    </div>
                    <div class="card-body">
                        <div class="portal-detail-grid">
                            <div><span>Name</span><strong>{{ $authUser->name ?? 'Not set' }}</strong></div>
                            <div><span>Email</span><strong>{{ $authUser->email ?? 'Not set' }}</strong></div>
                            <div><span>Phone</span><strong>{{ $authUser->number ?? 'Not set' }}</strong></div>
                            <div><span>Company</span><strong>{{ $authUser->company_name ?: $authUser->organisation_name ?: 'Not set' }}</strong></div>
                            <div><span>Department</span><strong>{{ $authUser->department ?: 'Not set' }}</strong></div>
                            <div><span>Designation</span><strong>{{ $authUser->designation ?: 'Not set' }}</strong></div>
                            <div><span>City</span><strong>{{ $authUser->city ?: 'Not set' }}</strong></div>
                            <div><span>Language</span><strong>{{ strtoupper($authUser->preferred_locale ?: 'EN') }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-1">Recommended Next Actions</h2>
                        <small class="text-muted">Operational guidance based on your account type.</small>
                    </div>
                    <div class="card-body">
                        <div class="portal-action-list">
                            @foreach ($actions as $action)
                                <div class="portal-action-item">
                                    <i class="fa-solid fa-circle-check text-danger"></i>
                                    <span>{{ $action }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (in_array($portalType, ['employee', 'vendor'], true))
            <div class="row g-3 mt-1">
                <div class="col-xl-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h2 class="h5 mb-1">{{ $portalType === 'vendor' ? 'Supplier Request Center' : 'Employee Request Center' }}</h2>
                            <small class="text-muted">{{ $portalType === 'vendor' ? 'Submit supplier documents or quotation updates for PSFM procurement review.' : 'Submit leave, food allowance, salary advance, expense, or document requests for role-based review.' }}</small>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('portal_Request_Store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label" for="request_type">Request Type</label>
                                    <select name="request_type" id="request_type" class="form-select" required>
                                        @foreach ($requestTypeOptions as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="subject">Subject</label>
                                        <input type="text" name="subject" id="subject" class="form-control" maxlength="180" placeholder="{{ $portalType === 'vendor' ? 'Quotation, CR, VAT, safety certificate, or profile update' : 'Leave, allowance, advance, expense, or HR document request' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="document_type">Document Type</label>
                                        <input type="text" name="document_type" id="document_type" class="form-control" maxlength="120" placeholder="PDF, CR, VAT, Iqama, contract, certificate">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="request_amount">Amount</label>
                                        <input type="number" step="0.01" min="0" name="request_amount" id="request_amount" class="form-control" placeholder="{{ $portalType === 'vendor' ? 'Quotation amount if applicable' : 'Allowance, advance, or expense amount' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="currency">Currency</label>
                                        <input type="text" name="currency" id="currency" class="form-control" value="SAR" maxlength="3">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" for="priority">Priority</label>
                                        <select name="priority" id="priority" class="form-select">
                                            <option value="normal">Normal</option>
                                            <option value="high">High</option>
                                            <option value="urgent">Urgent</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="date_from">{{ $portalType === 'vendor' ? 'Valid From / Required Date' : 'From Date' }}</label>
                                        <input type="date" name="date_from" id="date_from" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="date_to">{{ $portalType === 'vendor' ? 'Valid To / Target Date' : 'To Date' }}</label>
                                        <input type="date" name="date_to" id="date_to" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="document">Attachment</label>
                                        <input type="file" name="document" id="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp">
                                        <small class="text-muted">Accepted: PDF, JPG, PNG, WEBP. Maximum 10 MB.</small>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="message">Message</label>
                                        <textarea name="message" id="message" class="form-control" rows="4" maxlength="2000" placeholder="Add clear instructions for HR, payroll, procurement, or document review."></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-danger mt-3">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Submit for Review
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h2 class="h5 mb-1">Recent Portal Requests</h2>
                            <small class="text-muted">Submitted items remain review-first for PSFM admin action.</small>
                        </div>
                        <div class="card-body">
                            @forelse ($portalRequests as $requestItem)
                                <div class="portal-mini-row">
                                    <div>
                                        <strong>{{ $requestItem->subject }}</strong>
                                        <span class="d-block text-muted">{{ $requestItem->typeLabel() }} | {{ $requestItem->approvalRoleLabel() }} review</span>
                                        @if ($requestItem->file_path)
                                            <a href="{{ route('portal_Request_Document_Download', $requestItem) }}" class="small text-primary fw-semibold">
                                                <i class="fa-solid fa-lock me-1"></i>Download private attachment
                                            </a>
                                        @endif
                                    </div>
                                    <span>{{ $requestItem->statusLabel() }}</span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No portal requests have been submitted yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (!empty($records))
            <div class="row g-3 mt-1">
                @if ($portalType === 'vendor')
                    <div class="col-xl-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white">
                                <h2 class="h6 mb-0">Supplier Documents</h2>
                            </div>
                            <div class="card-body">
                                @forelse (($records['supplier_documents'] ?? collect()) as $document)
                                    <div class="portal-mini-row">
                                        <strong>{{ $document['label'] ?? 'Supplier Document' }}</strong>
                                        <span>{{ \Illuminate\Support\Str::headline($document['status'] ?? 'on_file') }}</span>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No supplier document summary is linked yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white">
                                <h2 class="h6 mb-0">Supplier Quotation / Request Visibility</h2>
                            </div>
                            <div class="card-body">
                                @forelse (($records['supplier_requests'] ?? collect()) as $supplierRequest)
                                    <div class="portal-mini-row">
                                        <strong>{{ $supplierRequest->subject }}</strong>
                                        <span>{{ $supplierRequest->statusLabel() }}</span>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No supplier quotation or document requests have been submitted yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endif
                @if ($portalType === 'employee')
                <div class="col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h2 class="h6 mb-0">Recent Attendance</h2>
                        </div>
                        <div class="card-body">
                            @forelse (($records['attendance'] ?? collect()) as $attendance)
                                <div class="portal-mini-row">
                                    <strong>{{ optional($attendance->work_date)->format('d M Y') }}</strong>
                                    <span>{{ \Illuminate\Support\Str::headline($attendance->attendance_status) }}</span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No attendance records are linked yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h2 class="h6 mb-0">Payroll Status</h2>
                        </div>
                        <div class="card-body">
                            @forelse (($records['payroll'] ?? collect()) as $payroll)
                                <div class="portal-mini-row">
                                    <strong>{{ optional($payroll->period_month)->format('M Y') }}</strong>
                                    <span>{{ \Illuminate\Support\Str::headline($payroll->payment_status) }}</span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No payroll records are linked yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h2 class="h6 mb-0">Compliance Documents</h2>
                        </div>
                        <div class="card-body">
                            @forelse (($records['documents'] ?? collect()) as $document)
                                <div class="portal-mini-row">
                                    <strong>{{ \Illuminate\Support\Str::headline($document->document_type) }}</strong>
                                    <span>{{ optional($document->expiry_date)->format('d M Y') ?: \Illuminate\Support\Str::headline($document->status) }}</span>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No compliance document reminders are linked yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                @endif
            </div>
        @endif
    </section>
@endsection
