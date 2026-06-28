@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Service Booking View</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Service_Booking_Index') }}">Service Booking</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">View</li>
                            </ol>
                        </nav>
                    </div>

                    <div>
                        @php
                            $serviceWhatsAppHeaderMessage = 'Hello, this is PSFM regarding your service booking request.' . "\n" .
                                'Our team is reviewing your request and will assist you shortly.';
                        @endphp
                        @include('backend.components.whatsapp-button', [
                            'phone' => $service->number,
                            'message' => $serviceWhatsAppHeaderMessage,
                            'class' => 'btn btn-success me-2',
                        ])
                        <a href="{{ route('backend_Service_Booking_Index') }}" class="btn btn-outline-secondary">
                            Back to Service Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $statusKey = (string) $service->status;
            $statusLabel = $statusLabels[$statusKey] ?? 'Unknown';
            $badgeClass = \App\Support\LeadStatus::badgeClass($statusKey);
            $safeVideoUrl = filter_var($service->video_url, FILTER_VALIDATE_URL) ? $service->video_url : null;
            $safeWebsiteUrl = filter_var($service->website_url, FILTER_VALIDATE_URL) ? $service->website_url : null;
            $serviceWhatsAppMessage = 'Hello, this is PSFM regarding your service booking request.' . "\n" .
                'Our team is reviewing your request and will assist you shortly.';
            $pipelineStage = $service->pipeline_stage ?: \App\Models\ServiceBooking::stageFromStatus($statusKey);
            $pipelineLabel = $pipelineStageLabels[$pipelineStage] ?? 'New';
            $pipelineBadge = \App\Models\ServiceBooking::pipelineBadgeClass($pipelineStage);
            $validationFlags = $service->validation_flags ?: [];
            $activityHistory = collect($service->activity_history ?: [])->reverse()->take(8);
        @endphp

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <h4 class="mb-0 text-light"><i class="fas fa-info-circle me-2"></i> Submitted Details</h4>
                            @include('backend.components.whatsapp-button', [
                                'phone' => $service->number,
                                'message' => $serviceWhatsAppMessage,
                                'class' => 'btn btn-sm btn-success',
                            ])
                        </div>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Service ID</dt>
                            <dd class="col-sm-8">{{ $service->service_id ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Service Name</dt>
                            <dd class="col-sm-8">{{ $service->service_name ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Name</dt>
                            <dd class="col-sm-8">{{ $service->name ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Company / Category</dt>
                            <dd class="col-sm-8">{{ $service->categories ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Phone</dt>
                            <dd class="col-sm-8">{{ $service->number ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Email</dt>
                            <dd class="col-sm-8">{{ $service->email ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">City / Address</dt>
                            <dd class="col-sm-8">{{ $service->address ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Requirement Details</dt>
                            <dd class="col-sm-8">{{ $service->description ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Source Page</dt>
                            <dd class="col-sm-8">
                                @if (!empty($service->source_page) && filter_var($service->source_page, FILTER_VALIDATE_URL))
                                    <a href="{{ $service->source_page }}" target="_blank" rel="noopener noreferrer">{{ $service->source_page }}</a>
                                @else
                                    {{ $service->source_page ?? 'N/A' }}
                                @endif
                            </dd>

                            <dt class="col-sm-4">IP Address</dt>
                            <dd class="col-sm-8">{{ $service->ip_address ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">User Agent</dt>
                            <dd class="col-sm-8 text-break">{{ $service->user_agent ?? 'N/A' }}</dd>

                            @if (!empty($service->submitted_context))
                                <dt class="col-sm-4">Submitted Context</dt>
                                <dd class="col-sm-8">
                                    @php
                                        $submittedContext = is_array($service->submitted_context)
                                            ? $service->submitted_context
                                            : (json_decode((string) $service->submitted_context, true) ?: $service->submitted_context);
                                    @endphp
                                    <pre class="mb-0 small bg-light border rounded p-2 text-break">{{ json_encode($submittedContext, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                                </dd>
                            @endif

                            @if ($safeVideoUrl)
                                <dt class="col-sm-4">Video URL</dt>
                                <dd class="col-sm-8">
                                    <a href="{{ $safeVideoUrl }}" target="_blank" rel="noopener noreferrer">
                                        {{ $safeVideoUrl }}
                                    </a>
                                </dd>
                            @endif

                            @if ($safeWebsiteUrl)
                                <dt class="col-sm-4">Website URL</dt>
                                <dd class="col-sm-8">
                                    <a href="{{ $safeWebsiteUrl }}" target="_blank" rel="noopener noreferrer">
                                        {{ $safeWebsiteUrl }}
                                    </a>
                                </dd>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header">
                        <h4 class="mb-0">Booking Status</h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </p>
                        <p class="mb-2"><strong>Submitted:</strong> {{ optional($service->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</p>
                        <p class="mb-2"><strong>Submitted Ago:</strong> {{ optional($service->created_at)->diffForHumans() ?? 'N/A' }}</p>
                        <p class="mb-0"><strong>Updated:</strong> {{ optional($service->updated_at)->format('d M Y, h:i A') ?? 'N/A' }}</p>
                    </div>
                    <div class="card-footer">
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle w-100" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Update Status
                            </button>
                            <ul class="dropdown-menu w-100">
                                @foreach ($statusLabels as $statusValue => $label)
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ route('backend_Service_Booking_Status', ['serviceBooking' => $service->id, 'status' => $statusValue]) }}">
                                            {{ $label }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mt-3">
                    <div class="card-header">
                        <h4 class="mb-0">Operational Workflow</h4>
                    </div>
                    <form action="{{ route('backend_Service_Booking_Workflow', $service->id) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="pipeline_stage">Pipeline Stage</label>
                                <select id="pipeline_stage" name="pipeline_stage" class="form-select" required>
                                    @foreach ($pipelineStageLabels as $stageValue => $stageLabel)
                                        <option value="{{ $stageValue }}" @selected($pipelineStage === $stageValue)>{{ $stageLabel }}</option>
                                    @endforeach
                                </select>
                                <div class="mt-2">
                                    <span class="badge {{ $pipelineBadge }}">{{ $pipelineLabel }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="assigned_staff_id">Assigned Staff</label>
                                <select id="assigned_staff_id" name="assigned_staff_id" class="form-select">
                                    <option value="">Unassigned</option>
                                    @foreach ($admins as $admin)
                                        <option value="{{ $admin->id }}" @selected((int) $service->assigned_staff_id === (int) $admin->id)>
                                            {{ $admin->name }}{{ $admin->email ? ' - ' . $admin->email : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="follow_up_date">Follow-up Date</label>
                                <input id="follow_up_date" type="datetime-local" name="follow_up_date" class="form-control"
                                    value="{{ $service->follow_up_date ? $service->follow_up_date->format('Y-m-d\TH:i') : '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="internal_notes">Internal Notes</label>
                                <textarea id="internal_notes" name="internal_notes" rows="5" class="form-control"
                                    placeholder="Internal review notes, quotation requirements, site visit notes">{{ old('internal_notes', $service->internal_notes) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save Workflow</button>
                        </div>
                    </form>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mt-3">
                    <div class="card-header">
                        <h4 class="mb-0">Quality Review</h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Validation Score:</strong>
                            {{ is_null($service->validation_score) ? 'Not scored' : $service->validation_score . '/100' }}
                        </p>
                        @if (!empty($validationFlags))
                            <ul class="ps-3 mb-0">
                                @foreach ($validationFlags as $flag)
                                    <li>{{ $flag }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mb-0 text-muted">No quality flags recorded.</p>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3 mt-3">
                    <div class="card-header">
                        <h4 class="mb-0">Activity History</h4>
                    </div>
                    <div class="card-body">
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
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
