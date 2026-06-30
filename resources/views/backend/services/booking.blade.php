@extends('backend.layouts.master')
@section('content')
    <style>
        .psfm-service-booking-table {
            table-layout: fixed;
            min-width: 1280px;
        }

        .psfm-service-booking-table th,
        .psfm-service-booking-table td {
            padding: .85rem .95rem;
            vertical-align: middle;
            white-space: normal;
        }

        .psfm-service-booking-table thead th {
            white-space: nowrap;
        }

        .psfm-service-booking-table .booking-select-cell {
            width: 42px;
            text-align: center;
        }

        .psfm-service-booking-table .booking-service-cell {
            width: 220px;
        }

        .psfm-service-booking-table .booking-name-cell {
            width: 170px;
        }

        .psfm-service-booking-table .booking-phone-cell {
            width: 165px;
        }

        .psfm-service-booking-table .booking-email-cell {
            width: 210px;
            word-break: break-word;
        }

        .psfm-service-booking-table .booking-address-cell {
            width: 210px;
        }

        .psfm-service-booking-table .booking-submitted-cell {
            width: 170px;
        }

        .psfm-service-booking-table .booking-status-cell {
            width: 160px;
        }

        .psfm-service-booking-table .booking-action-cell {
            width: 185px;
        }

        .psfm-service-booking-table .booking-muted-line {
            display: block;
            line-height: 1.35;
        }

        .psfm-service-booking-table .booking-status-stack,
        .psfm-service-booking-table .booking-action-stack {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: .4rem;
        }

        .psfm-service-booking-table .booking-action-stack .btn {
            margin: 0 !important;
        }

        .psfm-service-booking-table .booking-status-stack .dropdown-menu {
            min-width: 12rem;
        }

        @media (max-width: 991.98px) {
            .psfm-service-booking-table {
                min-width: 1120px;
            }

            .psfm-service-booking-table th,
            .psfm-service-booking-table td {
                padding: .75rem;
            }
        }
    </style>

    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Service Booking</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Service Booking</li>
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
                            <h2 class="h5 mb-1 fw-bold">Operations Intelligence</h2>
                            <p class="mb-0 text-muted">Booking SLA, customer follow-up, and spam review guidance for service requests.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Review-first automation</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($bookingIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Booking Actions</h2>
                        <p class="mb-0 text-muted">Recommended next steps for sales conversion, assignment, and customer communication.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($bookingAutomationOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-bolt"></i></span>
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
            <div class="col-12">
                <div class="card rounded-3">
                    <div class="card-header d-flex flex-wrap gap-2">
                        <a class="btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Service_Booking_Index']) && !request('status') && !request('follow_up') ? 'btn-primary' : 'btn-outline-primary text-dark' }}"
                            href="{{ route('backend_Service_Booking_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $service }}</span>
                        </a>
                        <a class="btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Service_Booking_Active']) ? 'btn-success' : 'btn-outline-success text-dark' }}"
                            href="{{ route('backend_Service_Booking_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_services }}</span>
                        </a>
                        <a class="btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Service_Booking_Pending']) ? 'btn-warning' : 'btn-outline-warning text-dark' }}"
                            href="{{ route('backend_Service_Booking_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_services }}</span>
                        </a>
                        <a class="btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Service_Booking_Drafts']) ? 'btn-danger' : 'btn-outline-danger text-dark' }}"
                            href="{{ route('backend_Service_Booking_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_services }}</span>
                        </a>
                        <a class="btn btn-sm rounded-0 border-2 {{ request('status') === '9' ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                            href="{{ route('backend_Service_Booking_Search', ['status' => 9]) }}">
                            Spam <span class="ms-2 badge bg-dark border rounded-5">{{ $spam_services }}</span>
                        </a>
                        <a class="btn btn-sm rounded-0 border-2 {{ request('follow_up') ? 'btn-danger' : 'btn-outline-danger text-dark' }}"
                            href="{{ route('backend_Service_Booking_Index', ['follow_up' => 1]) }}">
                            Needs Follow-up <span class="ms-2 badge bg-danger border rounded-5">{{ $followUpServices ?? 0 }}</span>
                        </a>
                        @foreach ($leadStatusLabels as $statusValue => $label)
                            <a class="btn btn-sm rounded-0 border-2 {{ (string) request('status') === (string) $statusValue ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                                href="{{ route('backend_Service_Booking_Search', ['status' => $statusValue]) }}">
                                {{ $label }} <span class="ms-2 badge bg-secondary border rounded-5">{{ $leadStatusCounts[$statusValue] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="card-body">
                        <form action="{{ route('backend_Service_Booking_Search') }}" method="GET" class="row g-2 align-items-end">
                            <div class="col-12 col-lg-6">
                                <label class="form-label" for="booking-search">Search bookings</label>
                                <input id="booking-search" type="search" name="search" class="form-control"
                                    value="{{ request('search') }}"
                                    placeholder="Search by service, name, phone, email, address or details">
                            </div>
                            <div class="col-12 col-md-6 col-lg-3">
                                <label class="form-label" for="booking-status">Status</label>
                                <select id="booking-status" name="status" class="form-select">
                                    <option value="all">All Statuses</option>
                                    @foreach ($statusLabels as $statusValue => $statusLabel)
                                        <option value="{{ $statusValue }}" @selected((string) request('status') === (string) $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6 col-lg-3 d-flex gap-2">
                                <button class="btn btn-primary flex-fill" type="submit">
                                    <i class="fa-solid fa-search me-1"></i> Filter
                                </button>
                                <a href="{{ route('backend_Service_Booking_Index') }}" class="btn btn-dark">
                                    <i class="fa-solid fa-arrow-rotate-right"></i>
                                </a>
                            </div>
                        </form>
                    </div>

                    <form action="{{ route('backend_Service_Booking_Bulk_Action') }}" method="POST"
                        onsubmit="return confirm('Apply this bulk action to the selected booking(s)?');">
                        @csrf
                        <div class="px-3 pb-3 d-flex flex-wrap align-items-center gap-2">
                            <select name="bulk_action" class="form-select form-select-sm w-auto" required>
                                <option value="">Bulk action</option>
                                <option value="mark_spam">Mark as Spam</option>
                                <option value="delete">Delete Selected</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Apply</button>
                        </div>

                        <div class="border-0 table-responsive">
                            <table class="table mb-0 table-hover table-bordered table-striped table-centered psfm-service-booking-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="booking-select-cell">
                                            <input type="checkbox" class="form-check-input"
                                                onclick="document.querySelectorAll('.booking-select').forEach((item) => item.checked = this.checked);">
                                        </th>
                                        <th class="booking-service-cell">Service</th>
                                        <th class="booking-name-cell">Name</th>
                                        <th class="booking-phone-cell">Number</th>
                                        <th class="booking-email-cell">Email</th>
                                        <th class="booking-address-cell">Address</th>
                                        <th class="booking-submitted-cell">Submitted</th>
                                        <th class="booking-status-cell">Status</th>
                                        <th class="booking-action-cell">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($services as $item)
                                        @php
                                            $statusKey = (string) $item->status;
                                            $statusLabel = $statusLabels[$statusKey] ?? 'Unknown';
                                            $badgeClass = \App\Support\LeadStatus::badgeClass($statusKey);
                                            $pipelineStage = $item->pipeline_stage ?: \App\Models\ServiceBooking::stageFromStatus($statusKey);
                                            $pipelineLabel = $pipelineStageLabels[$pipelineStage] ?? 'New';
                                            $pipelineBadge = \App\Models\ServiceBooking::pipelineBadgeClass($pipelineStage);
                                            $needsFollowUp = \App\Support\LeadFollowUp::isPendingLead($item);
                                            $serviceWhatsAppMessage = 'Hello, this is PSFM regarding your service booking request.' . "\n" .
                                                'Our team is reviewing your request and will assist you shortly.';
                                        @endphp
                                        <tr>
                                            <td class="booking-select-cell">
                                                <input type="checkbox" name="booking_ids[]" value="{{ $item->id }}"
                                                    class="form-check-input booking-select">
                                            </td>
                                            <td class="booking-service-cell">{{ $item->service_name }}</td>
                                            <td class="booking-name-cell">{{ $item->name }}</td>
                                            <td class="booking-phone-cell">{{ $item->number }}</td>
                                            <td class="booking-email-cell">{{ $item->email }}</td>
                                            <td class="booking-address-cell">{{ \Illuminate\Support\Str::limit($item->address, 48) }}</td>
                                            <td class="booking-submitted-cell" title="{{ optional($item->created_at)->format('d M Y, h:i A') ?? 'N/A' }}">
                                                <span class="fw-semibold booking-muted-line">{{ optional($item->created_at)->diffForHumans() ?? 'N/A' }}</span>
                                                <small class="text-muted booking-muted-line">{{ optional($item->created_at)->format('d M Y') ?? '' }}</small>
                                                @if ($needsFollowUp)
                                                    <span class="badge bg-danger mt-1">Needs Follow-up</span>
                                                @endif
                                                <small class="text-muted booking-muted-line">Updated: {{ optional($item->updated_at)->diffForHumans() ?? 'N/A' }}</small>
                                            </td>
                                            <td class="booking-status-cell">
                                                <div class="booking-status-stack">
                                                    <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                                                    <span class="badge {{ $pipelineBadge }}">{{ $pipelineLabel }}</span>
                                                    @if (!is_null($item->validation_score))
                                                        <span class="badge bg-light text-dark">Quality {{ $item->validation_score }}/100</span>
                                                    @endif
                                                    @if ($needsFollowUp)
                                                        <span class="badge bg-danger">Follow-up</span>
                                                    @endif
                                                    @if ($item->assignedStaff)
                                                        <small class="text-muted w-100">Owner: {{ $item->assignedStaff->name }}</small>
                                                    @endif
                                                    @if ($item->follow_up_date)
                                                        <small class="text-muted w-100">Follow-up: {{ $item->follow_up_date->format('d M Y') }}</small>
                                                    @endif
                                                    <span class="dropdown dropstart">
                                                        <button class="btn btn-sm btn-outline-secondary py-1 px-2"
                                                            type="button"
                                                            id="serviceBookingStatusDropdown{{ $item->id }}"
                                                            data-bs-toggle="dropdown" data-bs-offset="-20,20"
                                                            aria-expanded="false"
                                                            aria-label="Change status for service booking {{ $item->id }}">
                                                            Change <i class="fe fe-chevron-down ms-1"></i>
                                                        </button>
                                                        <span class="dropdown-menu" aria-labelledby="serviceBookingStatusDropdown{{ $item->id }}">
                                                            <span class="dropdown-header">Update Status</span>
                                                            @foreach ($statusLabels as $statusValue => $label)
                                                                <a class="dropdown-item {{ (string) $statusValue === $statusKey ? 'active' : '' }}"
                                                                    href="{{ route('backend_Service_Booking_Status', ['serviceBooking' => $item->id, 'status' => $statusValue]) }}">
                                                                    <i class="fe fe-edit dropdown-item-icon"></i> {{ $label }}
                                                                </a>
                                                            @endforeach
                                                        </span>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="booking-action-cell">
                                                <div class="booking-action-stack">
                                                    @include('backend.components.whatsapp-button', [
                                                        'phone' => $item->number,
                                                        'message' => $serviceWhatsAppMessage,
                                                        'class' => 'btn btn-sm btn-success',
                                                    ])
                                                    <a class="btn btn-sm btn-outline-dark"
                                                        href="{{ route('backend_Service_Booking_View', $item->id) }}"
                                                        target="_blank" rel="noopener noreferrer">
                                                        <i class="fe fe-eye me-1"></i> View
                                                    </a>
                                                    <a class="btn btn-sm btn-outline-danger"
                                                        href="{{ route('backend_Service_Booking_Destroy', $item->id) }}"
                                                        onclick="return confirm('Delete service booking from {{ $item->name }}?');">
                                                        <i class="fe fe-trash"></i> Delete
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="py-4 text-center text-muted">
                                                No service bookings found for the selected filters.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>

                    <div class="card-footer">
                        {{ $services->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
