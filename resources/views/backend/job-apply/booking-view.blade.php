@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Career Application Details</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Career Application Details
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <div>
                        @php
                            $jobWhatsAppHeaderMessage = 'Hello, this is PSFM HR team.' . "\n" .
                                'We received your job application. We will review and contact shortlisted candidates.';
                        @endphp
                        @include('backend.components.whatsapp-button', [
                            'phone' => $application->phone ?? $application->number,
                            'message' => $jobWhatsAppHeaderMessage,
                            'class' => 'btn btn-success me-2',
                        ])
                        <a href="{{ route('backend_Job_Apply_Index') }}" class="btn btn-outline-secondary">
                            Back to All Applications
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">

                <div class="card shadow-lg border-0 rounded-3" id="printFormate">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <h4 class="mb-0 text-light"><i class="fas fa-briefcase me-2"></i> Career Application Details</h4>
                            @include('backend.components.whatsapp-button', [
                                'phone' => $application->phone ?? $application->number,
                                'message' => $jobWhatsAppHeaderMessage,
                                'class' => 'btn btn-sm btn-success',
                            ])
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Personal Information -->
                        <h5 class="mb-3 text-dark"><i class="fas fa-user me-2"></i> Personal Information</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="text-dark">Name</th>
                                        <td>{{ $application->name ?? 'N/A' }}</td>
                                        <th class="text-dark">Email</th>
                                        <td>{{ $application->email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Phone</th>
                                        <td>{{ $application->phone ?? 'N/A' }}</td>
                                        <th class="text-dark">Alternative Phone</th>
                                        <td>{{ $application->alternative_phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Gender</th>
                                        <td>{{ $application->gender ?? 'N/A' }}</td>
                                        <th class="text-dark">Date of Birth</th>
                                        <td>{{ $application->date_of_birth ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Father's Name</th>
                                        <td>{{ $application->father_name ?? 'N/A' }}</td>
                                        <th class="text-dark">Mother's Name</th>
                                        <td>{{ $application->mother_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">National ID</th>
                                        <td colspan="3">{{ $application->national_id ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Address -->
                        <h5 class="mb-3 text-dark"><i class="fas fa-map-marker-alt me-2"></i> Address</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="text-dark">Address</th>
                                        <td>{{ $application->address ?? 'N/A' }}</td>
                                        <th class="text-dark">City</th>
                                        <td>{{ $application->city ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">State</th>
                                        <td>{{ $application->state ?? 'N/A' }}</td>
                                        <th class="text-dark">Country</th>
                                        <td>{{ $application->country ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Postcode</th>
                                        <td colspan="3">{{ $application->postcode ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Job / Position Information -->
                        <h5 class="mb-3 text-dark"><i class="fas fa-briefcase me-2"></i> Job / Position Information</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="text-dark">Opening</th>
                                        <td>{{ $application->careerOpening->title ?? $application->categories ?? 'General application' }}</td>
                                        <th class="text-dark">Expected Salary</th>
                                        <td>{{ $application->expected_salary ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Experience</th>
                                        <td>{{ $application->experience_years ?? 'N/A' }}</td>
                                        <th class="text-dark">Current Position</th>
                                        <td>{{ $application->current_position ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Current Company</th>
                                        <td>{{ $application->current_company ?? 'N/A' }}</td>
                                        <th class="text-dark">Notice Period</th>
                                        <td>{{ $application->notice_period ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Reference Code</th>
                                        <td>{{ $application->job_id ?? 'N/A' }}</td>
                                        <th class="text-dark">Department</th>
                                        <td>{{ $application->careerOpening->department ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">LinkedIn</th>
                                        <td colspan="3">
                                            @if (!empty($application->linkedin_url) && filter_var($application->linkedin_url, FILTER_VALIDATE_URL))
                                                <a href="{{ $application->linkedin_url }}"
                                                    target="_blank" rel="noopener noreferrer">{{ $application->linkedin_url }}</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Portfolio</th>
                                        <td colspan="3">
                                            @if (!empty($application->portfolio_url) && filter_var($application->portfolio_url, FILTER_VALIDATE_URL))
                                                <a href="{{ $application->portfolio_url }}"
                                                    target="_blank" rel="noopener noreferrer">{{ $application->portfolio_url }}</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Application Details -->
                        <h5 class="mb-3 text-dark"><i class="fas fa-file-alt me-2"></i> Application Details</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="text-dark">Cover Letter</th>
                                        <td>{{ $application->cover_letter ?? 'N/A' }}</td>
                                        <th class="text-dark">Skills</th>
                                        <td>{{ $application->skills ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Education</th>
                                        <td>{{ $application->education_details ?? 'N/A' }}</td>
                                        <th class="text-dark">Experience</th>
                                        <td>{{ $application->experience_details ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">References</th>
                                        <td colspan="3">{{ $application->references ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Attachments -->
                        <h5 class="mb-3 text-dark"><i class="fas fa-paperclip me-2"></i> Attachments</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="text-dark">Photo</th>
                                        <td>
                                            @if (!empty($application->photo))
                                                <a href="{{ route('backend_Protected_Media_View', ['category' => 'job-application', 'filename' => $application->photo]) }}"
                                                    target="_blank" rel="noopener noreferrer">View Photo</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <th class="text-dark">Resume / CV</th>
                                        <td>
                                            @if (!empty($application->resume_file))
                                                <a href="{{ route('backend_Protected_Media_View', ['category' => 'job-application', 'filename' => $application->resume_file]) }}"
                                                    target="_blank" rel="noopener noreferrer">View Resume</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Additional File</th>
                                        <td colspan="3">
                                            @if (!empty($application->additional_file))
                                                <a href="{{ route('backend_Protected_Media_View', ['category' => 'job-application', 'filename' => $application->additional_file]) }}"
                                                    target="_blank" rel="noopener noreferrer">View File</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Status -->
                        <h5 class="mb-3 text-dark"><i class="fas fa-info-circle me-2"></i> Status</h5>
                        @php
                            $statusKey = (string) $application->status;
                            $statusLabel = $statusLabels[$statusKey] ?? 'Unknown';
                        @endphp
                        <p><span class="badge {{ \App\Support\LeadStatus::badgeClass($statusKey) }}">{{ $statusLabel }}</span></p>
                        <div class="mb-4 d-flex flex-wrap gap-1">
                            @foreach ($leadStatusLabels as $quickStatus => $quickLabel)
                                <a class="btn btn-sm btn-outline-secondary {{ (string) $quickStatus === $statusKey ? 'active' : '' }}"
                                    href="{{ route('backend_Job_Apply_Status', ['applyJob' => $application->id, 'status' => $quickStatus]) }}">
                                    {{ $quickLabel }}
                                </a>
                            @endforeach
                        </div>

                        <h5 class="mb-3 text-dark"><i class="fas fa-shield-halved me-2"></i> Submission Context</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="text-dark">Submitted</th>
                                        <td>{{ optional($application->created_at)->format('d M Y, h:i A') ?? 'N/A' }} ({{ optional($application->created_at)->diffForHumans() ?? 'N/A' }})</td>
                                        <th class="text-dark">Updated</th>
                                        <td>{{ optional($application->updated_at)->format('d M Y, h:i A') ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">IP Address</th>
                                        <td>{{ $application->ip ?? 'N/A' }}</td>
                                        <th class="text-dark">Spam Status</th>
                                        <td>{{ $application->spam_status ?? 'clean' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">Source Page</th>
                                        <td colspan="3">
                                            @if (!empty($application->source_page) && filter_var($application->source_page, FILTER_VALIDATE_URL))
                                                <a href="{{ $application->source_page }}" target="_blank" rel="noopener noreferrer">{{ $application->source_page }}</a>
                                            @else
                                                {{ $application->source_page ?? 'N/A' }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-dark">User Agent</th>
                                        <td colspan="3" class="text-break">{{ $application->user_agent ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Footer -->
                        <div class="mt-4 text-center">
                            <small class="text-muted"><i class="bi bi-lock-fill me-1"></i> All information is
                                confidential</small>
                        </div>
                    </div>
                </div>

                <!-- Print Button -->
                <div class="text-end mb-3 mt-3">
                    <button id="printButton" class="btn btn-success">
                        <i class="fas fa-print me-2"></i> Print Application
                    </button>
                </div>

                <script>
                    document.getElementById('printButton').addEventListener('click', function() {
                        // Get the content of the div
                        var printContents = document.getElementById('printFormate').innerHTML;

                        // Open a new window
                        var originalContents = document.body.innerHTML;
                        var printWindow = window.open('', '', 'height=600,width=800');

                        // Add styles (optional) for table formatting
                        printWindow.document.write('<html><head><title>Print Application</title>');
                        printWindow.document.write(
                            '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">'
                            );
                        printWindow.document.write(
                            '<style>table {width: 100%; border-collapse: collapse;} table, th, td {border: 1px solid #000;} th, td {padding: 8px; text-align: left;} h5 {margin-top: 20px;}</style>'
                            );
                        printWindow.document.write('</head><body>');

                        // Add the content
                        printWindow.document.write(printContents);
                        printWindow.document.write('</body></html>');

                        // Print and close
                        printWindow.document.close();
                        printWindow.focus();
                        printWindow.print();
                        printWindow.close();
                    });
                </script>


            </div>

        </div>

    </section>
@endsection
