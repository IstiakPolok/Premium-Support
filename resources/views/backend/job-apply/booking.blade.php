@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Career Applications</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Career Applications
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">HR Screening Intelligence</h2>
                            <p class="mb-0 text-muted">Recruitment pipeline, candidate follow-up, inbox-driven CV intake, and spam review guidance for HR.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Human approval required</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($hrIntelligence as $item)
                                <div class="col-xl-3 col-md-6">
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
                        <h2 class="h5 mb-1 fw-bold">Smart HR Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for screening quality, candidate communication, and recruitment control. Email applicants should be entered through the protected career form so CVs remain private.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($hrAutomationOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-user-check"></i></span>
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
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">

                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Job_Apply_Index']) && !request('status') && !request('follow_up') ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Job_Apply_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $applicationCount }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Job_Apply_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Job_Apply_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $activeApplications }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Job_Apply_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Job_Apply_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pendingApplications }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Job_Apply_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Job_Apply_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draftApplications }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ (string) request('status') === (string) \App\Support\LeadStatus::STATUS_SPAM ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                            href="{{ route('backend_Job_Apply_Search', ['status' => \App\Support\LeadStatus::STATUS_SPAM]) }}">
                            Spam <span class="ms-2 badge bg-dark border rounded-5">{{ $spamApplications ?? 0 }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request('follow_up') ? 'btn-danger' : 'btn-outline-danger text-dark' }}"
                            href="{{ route('backend_Job_Apply_Index', ['follow_up' => 1]) }}">
                            Needs Follow-up <span class="ms-2 badge bg-danger border rounded-5">{{ $followUpApplications ?? 0 }}</span>
                        </a>
                        @foreach ($leadStatusLabels as $statusValue => $label)
                            <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ (string) request('status') === (string) $statusValue ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                                href="{{ route('backend_Job_Apply_Search', ['status' => $statusValue]) }}">
                                {{ $label }} <span class="ms-2 badge bg-secondary border rounded-5">{{ $leadStatusCounts[$statusValue] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="card-body">
                        <form action="{{ route('backend_Job_Apply_Search') }}" method="GET" class="row g-2 align-items-end">
                            <div class="col-12 col-lg-6">
                                <label class="form-label" for="application-search">Search applications</label>
                                <input id="application-search" type="search" name="search" class="form-control"
                                    value="{{ request('search') }}"
                                    placeholder="Search by name, phone, email, location or role, plus CV filename, skills or company">
                            </div>
                            <div class="col-12 col-md-6 col-lg-2">
                                <label class="form-label" for="application-status">Status</label>
                                <select id="application-status" name="status" class="form-select">
                                    <option value="all">All Statuses</option>
                                    @foreach ($statusLabels as $statusValue => $statusLabel)
                                        <option value="{{ $statusValue }}" @selected((string) request('status') === (string) $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-2">
                                <label class="form-label" for="application-opening">Opening</label>
                                <select id="application-opening" name="career_opening_id" class="form-select">
                                    <option value="all">All Openings</option>
                                    @foreach ($careerOpenings as $opening)
                                        <option value="{{ $opening->id }}" @selected((string) request('career_opening_id') === (string) $opening->id)>
                                            {{ $opening->reference_code ? $opening->reference_code . ' - ' : '' }}{{ $opening->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-2">
                                <label class="form-label" for="application-city">City</label>
                                <select id="application-city" name="city" class="form-select">
                                    <option value="all">All Cities</option>
                                    @foreach ($cityOptions as $cityOption)
                                        <option value="{{ $cityOption }}" @selected((string) request('city') === (string) $cityOption)>
                                            {{ $cityOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-2">
                                <div class="form-check mt-lg-4">
                                    <input id="application-documents" class="form-check-input" type="checkbox" name="has_documents" value="1" @checked(request()->boolean('has_documents'))>
                                    <label class="form-check-label" for="application-documents">Has documents</label>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-2 d-flex gap-2">
                                <button class="btn btn-primary flex-fill" type="submit">
                                    <i class="fa-solid fa-search me-1"></i> Filter
                                </button>
                                <a href="{{ route('backend_Job_Apply_Index') }}" class="btn btn-dark">
                                    <i class="fa-solid fa-arrow-rotate-right"></i>
                                </a>
                            </div>
                        </form>
                    </div>

                    <form action="{{ route('backend_Job_Apply_Bulk_Action') }}" method="POST"
                        onsubmit="return confirm('Apply this bulk action to the selected application(s)?');">
                        @csrf
                        <div class="px-3 pb-3 d-flex flex-wrap align-items-center gap-2">
                            <select name="bulk_action" class="form-select form-select-sm w-auto" required>
                                <option value="">Bulk action</option>
                                <option value="mark_pending">Move to Pending HR Review</option>
                                <option value="mark_contacted">Mark as Contacted</option>
                                <option value="mark_shortlisted">Mark as Shortlisted</option>
                                <option value="mark_not_selected">Mark as Not Selected</option>
                                <option value="mark_spam">Mark as Spam</option>
                                <option value="delete">Delete Selected</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Apply</button>
                        </div>

                    <div class="border-0 table-responsive">
                        <!-- Table -->
                        <table
                            class="table mb-0 text-nowrap table-hover table-bordered table-striped table-centered table-with-checkbox">
                            <!-- Table Head -->
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 42px;">
                                        <input type="checkbox" class="form-check-input"
                                            onclick="document.querySelectorAll('.application-select').forEach((item) => item.checked = this.checked);">
                                    </th>
                                    <th>Date Time</th>
                                    <th>Applicant</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Location</th>
                                    <th>Documents</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body -->
                                @forelse ($applications as $item)
                                    @php
                                        $applicantName = $item->name ?: 'Unnamed PSFM applicant';
                                        $applicationCheckboxId = 'jobApplyRow' . $item->id;
                                        $applicationDropdownId = 'jobApplyStatusDropdown' . $item->id;
                                        $jobWhatsAppMessage = 'Hello, this is PSFM HR team.' . "\n" .
                                            'We received your job application. We will review and contact shortlisted candidates.';
                                        $needsFollowUp = \App\Support\LeadFollowUp::isPendingLead($item);
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="application_ids[]" value="{{ $item->id }}"
                                                class="form-check-input application-select" id="{{ $applicationCheckboxId }}"
                                                aria-label="Select {{ $applicantName }} application">
                                        </td>
                                        <td class="px-3">
                                            <small title="{{ $item->created_at?->format('d M Y, h:i A') ?? 'N/A' }}">{{ $item->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</small> <br>
                                            <small class="text-primary">{{ $item->created_at?->diffForHumans() ?? 'N/A' }}</small>
                                            @if ($needsFollowUp)
                                                <br><span class="badge bg-danger mt-1">Needs Follow-up</span>
                                            @endif
                                            <br><small class="text-muted">Updated: {{ $item->updated_at?->diffForHumans() ?? 'N/A' }}</small>
                                        </td>
                                        <td class="px-3">
                                            {{ $applicantName }} <br>
                                            <small>{{ $item->phone }}</small>
                                        </td>
                                        <td>
                                            {{ $item->careerOpening->title ?? $item->categories ?? ($item->job_id ?: 'General application') }}<br>
                                            <small>{{ $item->careerOpening->department ?? 'Open application' }}</small>
                                        </td>
                                        <td>
                                            {{ $item->email }} <br>
                                            <small>{{ $item->gender }}</small>
                                        </td>
                                        <td>
                                            {{ $item->city ?: 'N/A' }}<br>
                                            <small>{{ $item->country ?: $item->address }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                @if (!empty($item->photo))
                                                    <a class="badge bg-light text-dark border text-decoration-none"
                                                        href="{{ route('backend_Protected_Media_View', ['category' => 'job-application', 'filename' => $item->photo]) }}"
                                                        target="_blank" rel="noopener noreferrer">Photo</a>
                                                @endif
                                                @if (!empty($item->resume_file) || !empty($item->cv))
                                                    <a class="badge bg-primary text-decoration-none"
                                                        href="{{ route('backend_Protected_Media_View', ['category' => 'job-application', 'filename' => $item->resume_file ?: $item->cv]) }}"
                                                        target="_blank" rel="noopener noreferrer">CV</a>
                                                @endif
                                                @if (!empty($item->additional_file))
                                                    <a class="badge bg-secondary text-decoration-none"
                                                        href="{{ route('backend_Protected_Media_View', ['category' => 'job-application', 'filename' => $item->additional_file]) }}"
                                                        target="_blank" rel="noopener noreferrer">File</a>
                                                @endif
                                                @if (empty($item->photo) && empty($item->resume_file) && empty($item->cv) && empty($item->additional_file))
                                                    <span class="badge bg-warning text-dark">Missing</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $statusKey = (string) $item->status;
                                                $statusLabel = $statusLabels[$statusKey] ?? 'Unknown';
                                                $badgeClass = \App\Support\LeadStatus::badgeClass($statusKey);
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                                            @if ($needsFollowUp)
                                                <span class="badge bg-danger ms-1">Needs Follow-up</span>
                                            @endif
                                            <div class="mt-2 d-flex flex-wrap gap-1">
                                                @foreach ($statusLabels as $quickStatus => $quickLabel)
                                                    <a class="btn btn-xs btn-outline-secondary py-0 px-2 {{ (string) $quickStatus === $statusKey ? 'active' : '' }}"
                                                        href="{{ route('backend_Job_Apply_Status', ['applyJob' => $item->id, 'status' => $quickStatus]) }}">
                                                        {{ $quickLabel }}
                                                    </a>
                                                @endforeach
                                            </div>
                                            <span class="dropdown dropstart">
                                                <button class="btn-icon btn btn-ghost btn-sm rounded-circle" type="button"
                                                    id="{{ $applicationDropdownId }}" data-bs-toggle="dropdown"
                                                    data-bs-offset="-20,20" aria-expanded="false" aria-label="Change {{ $applicantName }} application status">
                                                    <i class="fe fe-more-vertical"></i>
                                                </button>
                                                <span class="dropdown-menu" aria-labelledby="{{ $applicationDropdownId }}"
                                                    style="">
                                                    <span class="dropdown-header">Status</span>
                                                    @foreach ($statusLabels as $statusValue => $label)
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend_Job_Apply_Status', ['applyJob' => $item->id, 'status' => $statusValue]) }}">
                                                            <i class="fe fe-edit dropdown-item-icon"></i> {{ $label }}
                                                        </a>
                                                    @endforeach
                                                </span>
                                            </span>
                                        </td>
                                        <td>
                                            @include('backend.components.whatsapp-button', [
                                                'phone' => $item->phone ?? $item->number,
                                                'message' => $jobWhatsAppMessage,
                                            ])
                                            <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                href="{{ route('backend_Job_Apply_View', $item->id) }}"
                                                target="_blank" rel="noopener noreferrer">
                                                <i class="fe fe-eye me-1"></i> View
                                            </a>
                                            <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                href="{{ route('backend_Job_Apply_Destory', $item->id) }}"
                                                onclick="return confirm({{ Js::from('Are you sure you want to delete ' . $applicantName . ' application?') }})">
                                                <i class="fe fe-trash"></i>
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="py-4 text-center text-muted">
                                            No career applications match the current view.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </form>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $applications->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
