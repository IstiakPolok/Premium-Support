@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Contacts </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Contact_Index') }}">Contacts </a>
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
                            <h2 class="h5 mb-1 fw-bold">Contact Triage Intelligence</h2>
                            <p class="mb-0 text-muted">Priority view for genuine enquiries, follow-up risk, conversion movement, and spam review.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Human-approved CRM workflow</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($contactIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Contact Actions</h2>
                        <p class="mb-0 text-muted">Recommended admin actions for response speed, qualification quality, and safe spam handling.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($contactAutomationOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-headset"></i></span>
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
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="mb-3 card">
                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ !request('status') && !request('follow_up') ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Contact_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $contactsCount }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request('follow_up') ? 'btn-danger' : 'btn-outline-danger text-dark' }}"
                            href="{{ route('backend_Contact_Index', ['follow_up' => 1]) }}">
                            Needs Follow-up <span class="ms-2 badge bg-danger border rounded-5">{{ $followUpCount ?? 0 }}</span>
                        </a>
                        @foreach ($statusLabels as $statusValue => $label)
                            <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request('status') === $statusValue ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                                href="{{ route('backend_Contact_Index', ['status' => $statusValue]) }}">
                                {{ $label }} <span class="ms-2 badge bg-secondary border rounded-5">{{ $statusCounts[$statusValue] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>
                    <!-- Card header -->
                    {{-- <div class="card-body">
                        <h4 class="mb-0">
                            <i class="fa-solid fa-circle-info me-2"></i>
                            Contact InFo
                        </h4>
                    </div> --}}
                    <!-- card body -->
                </div>
                <form action="{{ route('backend_Contact_Bulk_Action') }}" method="POST"
                    onsubmit="return confirm('Apply this bulk action to the selected contact enquiry(s)?');">
                    @csrf
                    <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
                        <select name="bulk_action" class="form-select form-select-sm w-auto" required>
                            <option value="">Bulk action</option>
                            <option value="mark_spam">Mark as Spam</option>
                            <option value="delete">Delete Selected</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Apply</button>
                    </div>

                @foreach ($contacts as $contact)
                    @php
                        $contactWhatsAppMessage = 'Hello, this is Premium Support Facility Management Ltd (PSFM).' . "\n" .
                            'We received your enquiry and would like to assist you. Please share any additional details if required.';
                        $needsFollowUp = \App\Support\LeadFollowUp::isContact($contact);
                        $statusValue = $contact->status ?? \App\Support\LeadStatus::CONTACT_PENDING;
                        $statusLabel = $statusLabels[$statusValue] ?? \Illuminate\Support\Str::headline($statusValue);
                        $statusBadgeClass = \App\Support\LeadStatus::badgeClass($statusValue);
                        $marketStatus = \App\Support\LeadMarket::fromContact($contact);
                    @endphp
                    <div class="card card-header admin-contact-card mb-3">
                        <!-- row -->
                        <div class="row gx-3">
                            <div class="col-12">
                                <label class="form-check mb-2">
                                    <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="form-check-input me-2">
                                    <span class="form-check-label">Select enquiry #{{ $contact->id }}</span>
                                </label>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-user me-2"></i>Name:</strong>
                                    {{ $contact->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-envelope me-2"></i>Email:</strong>
                                    {{ $contact->email ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-phone me-2"></i>Phone:</strong>
                                    {{ $contact->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-map-marker-alt me-2"></i>Address:</strong>
                                    {{ $contact->address ?? 'N/A' }}
                                    <span class="badge {{ \App\Support\LeadMarket::badgeClass($marketStatus) }} ms-2">
                                        {{ \App\Support\LeadMarket::badgeLabel($marketStatus) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-clipboard-list me-2"></i>Purpose:</strong>
                                    {{ $contact->purpose ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-lightbulb me-2"></i>Reason:</strong>
                                    {{ $contact->reason ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-tags me-2"></i>Category:</strong>
                                    <span class="badge bg-info text-dark">{{ $contact->inquiry_category ?? 'general-enquiry' }}</span>
                                </p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-list-check me-2"></i>Lead Status:</strong>
                                    <span class="badge {{ $statusBadgeClass }}">{{ $statusLabel }}</span>
                                    @if ($needsFollowUp)
                                        <span class="badge bg-danger ms-2">Needs Follow-up</span>
                                    @endif
                                </p>
                                <div class="mb-2 d-flex flex-wrap gap-1">
                                    @foreach ($statusLabels as $quickStatus => $quickLabel)
                                        <a class="btn btn-xs btn-outline-secondary py-0 px-2 {{ $quickStatus === $statusValue ? 'active' : '' }}"
                                            href="{{ route('backend_Contact_Status', ['contact' => $contact->id, 'status' => $quickStatus]) }}">
                                            {{ $quickLabel }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-shield-halved me-2"></i>Spam Status:</strong>
                                    <span class="badge {{ ($contact->spam_status ?? 'clean') === 'clean' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $contact->spam_status ?? 'clean' }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-link me-2"></i>Source Page:</strong>
                                    @if ($contact->source_page)
                                        <a href="{{ $contact->source_page }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit($contact->source_page, 70) }}</a>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-briefcase me-2"></i>Service Slug:</strong>
                                    {{ $contact->service_slug ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12">
                                <p class="mb-2"><strong><i class="fa-solid fa-comment me-2"></i>Message:</strong>
                                    {{ $contact->messages ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12">
                                <p class="mb-2"><strong><i class="fa-solid fa-calendar-day me-2"></i>Contact
                                        Date:</strong>
                                    <span class="text-primary" title="{{ $contact->created_at ? $contact->created_at->format('d M Y, h:i A') : 'N/A' }}">
                                        {{ $contact->created_at ? $contact->created_at->diffForHumans() : 'N/A' }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-2"><strong><i class="fa-solid fa-clock-rotate-left me-2"></i>Last Updated:</strong>
                                    {{ optional($contact->updated_at)->diffForHumans() ?? 'N/A' }}
                                </p>
                            </div>
                            @if ($contact->attachment)
                                <div class="col-12">
                                    <p class="mb-2"><strong><i class="fa-solid fa-paperclip me-2"></i>Attachment:</strong>
                                        <a href="{{ route('backend_Protected_Media_View', ['category' => 'contact', 'filename' => $contact->attachment]) }}"
                                            target="_blank" rel="noopener noreferrer">
                                            View Attachment
                                        </a>
                                    </p>
                                </div>
                            @endif
                            <div class="col-12 admin-record-actions">
                                @include('backend.components.whatsapp-button', [
                                    'phone' => $contact->phone,
                                    'message' => $contactWhatsAppMessage,
                                ])
                                <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                    href="{{ route('backend_Contact_View', $contact) }}"
                                    target="_blank" rel="noopener noreferrer">
                                    <i class="fa-solid fa-eye me-2"></i>
                                    View
                                </a>
                                <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                    href="{{ route('backend_Contact_Destroy', $contact->id) }}"
                                    onclick="return confirm('Are you sure you want to delete enquiry #{{ $contact->id }}?')">
                                    <i class="fa-solid fa-trash me-2"></i>
                                    Delete
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
                </form>
                <div class="card-footer">
                    {{ $contacts->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </section>
@endsection
