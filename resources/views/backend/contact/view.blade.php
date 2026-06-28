@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Contact Enquiry Details</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Contact_Index') }}">Contacts</a></li>
                                <li class="breadcrumb-item active" aria-current="page">View</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('backend_Contact_Index') }}" class="btn btn-outline-secondary">Back to Contacts</a>
                </div>
            </div>
        </div>

        @php
            $context = json_decode((string) $contact->submitted_context, true);
            $contactWhatsAppMessage = 'Hello, this is Premium Support Facility Management Ltd (PSFM).' . "\n" .
                'We received your enquiry and would like to assist you. Please share any additional details if required.';
            $statusValue = $contact->status ?? \App\Support\LeadStatus::CONTACT_PENDING;
            $statusLabel = $statusLabels[$statusValue] ?? \Illuminate\Support\Str::headline($statusValue);
            $marketStatus = \App\Support\LeadMarket::fromContact($contact);
        @endphp

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h4 class="mb-0 text-light"><i class="fas fa-envelope-open-text me-2"></i> Submitted Contact Data</h4>
                    @include('backend.components.whatsapp-button', [
                        'phone' => $contact->phone,
                        'message' => $contactWhatsAppMessage,
                        'class' => 'btn btn-sm btn-success',
                    ])
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Name</dt>
                    <dd class="col-sm-8">{{ $contact->name ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $contact->email ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $contact->phone ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">City / Address</dt>
                    <dd class="col-sm-8">{{ $contact->address ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Service Market</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ \App\Support\LeadMarket::badgeClass($marketStatus) }}">
                            {{ \App\Support\LeadMarket::badgeLabel($marketStatus) }}
                        </span>
                        <span class="text-muted ms-2">{{ $marketStatus['label'] ?? 'Needs Review' }}</span>
                    </dd>

                    <dt class="col-sm-4">Purpose</dt>
                    <dd class="col-sm-8">{{ $contact->purpose ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Required Service</dt>
                    <dd class="col-sm-8">{{ $contact->reason ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Inquiry Category</dt>
                    <dd class="col-sm-8">{{ $contact->inquiry_category ?? 'general-enquiry' }}</dd>

                    <dt class="col-sm-4">Spam Status</dt>
                    <dd class="col-sm-8">{{ $contact->spam_status ?? 'clean' }}</dd>

                    <dt class="col-sm-4">Lead Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ \App\Support\LeadStatus::badgeClass($statusValue) }}">{{ $statusLabel }}</span>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            @foreach ($statusLabels as $quickStatus => $quickLabel)
                                <a class="btn btn-sm btn-outline-secondary {{ $quickStatus === $statusValue ? 'active' : '' }}"
                                    href="{{ route('backend_Contact_Status', ['contact' => $contact->id, 'status' => $quickStatus]) }}">
                                    {{ $quickLabel }}
                                </a>
                            @endforeach
                        </div>
                    </dd>

                    <dt class="col-sm-4">Source Page</dt>
                    <dd class="col-sm-8">
                        @if (!empty($contact->source_page) && filter_var($contact->source_page, FILTER_VALIDATE_URL))
                            <a href="{{ $contact->source_page }}" target="_blank" rel="noopener noreferrer">{{ $contact->source_page }}</a>
                        @else
                            {{ $contact->source_page ?? 'N/A' }}
                        @endif
                    </dd>

                    <dt class="col-sm-4">Service Slug</dt>
                    <dd class="col-sm-8">{{ $contact->service_slug ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Message</dt>
                    <dd class="col-sm-8"><pre class="mb-0 small bg-light border rounded p-2 text-break">{{ $contact->messages ?? 'N/A' }}</pre></dd>

                    <dt class="col-sm-4">Submitted</dt>
                    <dd class="col-sm-8">
                        {{ optional($contact->created_at)->format('d M Y, h:i A') ?? 'N/A' }}
                        <span class="text-muted">({{ optional($contact->created_at)->diffForHumans() ?? 'N/A' }})</span>
                    </dd>

                    <dt class="col-sm-4">Updated</dt>
                    <dd class="col-sm-8">{{ optional($contact->updated_at)->format('d M Y, h:i A') ?? 'N/A' }}</dd>

                    @if (!empty($context))
                        <dt class="col-sm-4">Submitted Context</dt>
                        <dd class="col-sm-8">
                            <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                        </dd>
                    @endif

                    @if ($contact->attachment)
                        <dt class="col-sm-4">Attachment</dt>
                        <dd class="col-sm-8">
                            <a href="{{ route('backend_Protected_Media_View', ['category' => 'contact', 'filename' => $contact->attachment]) }}" target="_blank" rel="noopener noreferrer">View Attachment</a>
                        </dd>
                    @endif
                </dl>
            </div>
        </div>
    </section>
@endsection
