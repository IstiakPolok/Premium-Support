@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Email Notification Failures</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Email Failures
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <form method="POST" action="{{ route('backend_Email_Failures_Clear_Old') }}">
                        @csrf
                        <button class="btn btn-outline-warning" type="submit"
                            onclick="return confirm('Mark all email failure records older than today as resolved? Lead records will not be deleted.')">
                            <i class="fa-solid fa-broom me-2"></i>Clear Old Failures
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">Mail Delivery Intelligence</h2>
                            <p class="mb-0 text-muted">Operational view of notification delivery risk across CRM, contact, booking, HR, and vendor flows.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Lead records stay protected</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($mailOperations as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Mail Operations</h2>
                        <p class="mb-0 text-muted">Recommended safe actions before retrying notifications or clearing historical failure records.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($mailAutomationOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-envelope-circle-check"></i></span>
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

        <div class="card rounded-3">
            <div class="card-body">
                @if (Session::get('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (Session::get('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="row g-3 mb-4">
                    @foreach ($mailHealth as $provider => $health)
                        <div class="col-lg-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h5 class="mb-0">{{ $health['label'] }}</h5>
                                    <span class="badge {{ $health['configured'] ? 'bg-success' : 'bg-danger' }}">
                                        {{ $health['configured'] ? 'Configured' : 'Needs Setup' }}
                                    </span>
                                </div>
                                <div class="small text-muted">Host: {{ $health['host'] }}</div>
                                <div class="small text-muted">Port: {{ $health['port'] }}</div>
                                <div class="small text-muted">From: {{ $health['from_address'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-3 mb-4 border rounded-3 bg-light">
                    <div class="d-md-flex align-items-center justify-content-between gap-3">
                        <div class="mb-3 mb-md-0">
                            <h5 class="mb-1">Mail Health Test</h5>
                            <p class="mb-0 text-muted small">Sends a labeled admin test email through the same PSFM fallback mailer. CRM Lead tests use sales@premium-sa.com only and do not create leads, bookings, applications, or vendor registration records.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($mailTestTypes as $type => $test)
                                <form method="POST" action="{{ route('backend_Email_Failures_Test') }}">
                                    @csrf
                                    <input type="hidden" name="test_type" value="{{ $type }}">
                                    <button class="btn btn-outline-primary" type="submit"
                                        onclick="return confirm('Send a {{ $test['label'] }} mail routing test to {{ $test['recipient'] }}?')">
                                        Test {{ $test['label'] }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                </div>

                <form method="GET" action="{{ route('backend_Email_Failures_Index') }}" class="row g-2 mb-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="unresolved" @selected(request('status') === 'unresolved')>Unresolved</option>
                            <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="provider" class="form-select">
                            <option value="">All Providers</option>
                            <option value="primary" @selected(request('provider') === 'primary')>Primary SMTP</option>
                            <option value="backup" @selected(request('provider') === 'backup')>Backup SMTP</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <a class="btn btn-outline-secondary" href="{{ route('backend_Email_Failures_Index') }}">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Form Type</th>
                                <th>Record</th>
                                <th>Recipient</th>
                                <th>Provider</th>
                                <th>Error</th>
                                <th>Created</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($failures as $failure)
                                <tr>
                                    <td>{{ \Illuminate\Support\Str::headline($failure->form_type) }}</td>
                                    <td>{{ $failure->record_id ? '#'.$failure->record_id : 'N/A' }}</td>
                                    <td>{{ $failure->recipient }}</td>
                                    <td>
                                        <span class="badge {{ $failure->provider === 'backup' ? 'bg-info' : 'bg-secondary' }}">
                                            {{ $failure->provider ? \Illuminate\Support\Str::headline($failure->provider) : 'Primary' }}
                                        </span>
                                        <div class="small text-muted">{{ $failure->smtp_host }}</div>
                                    </td>
                                    <td style="min-width: 320px;">
                                        <div class="small">{{ \Illuminate\Support\Str::limit($failure->error_message, 260) }}</div>
                                    </td>
                                    <td>
                                        {{ optional($failure->created_at)->diffForHumans() }}
                                        <div class="small text-muted">{{ optional($failure->created_at)->format('Y-m-d H:i:s') }}</div>
                                    </td>
                                    <td>
                                        @if ($failure->resolved_at)
                                            <span class="badge bg-success">Resolved</span>
                                            <div class="small text-muted">{{ $failure->resolved_at->format('Y-m-d H:i:s') }}</div>
                                        @else
                                            <span class="badge bg-warning text-dark">Unresolved</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!$failure->resolved_at)
                                            <form method="POST" action="{{ route('backend_Email_Failures_Retry', $failure) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-primary" type="submit"
                                                    onclick="return confirm('Retry this notification using primary SMTP first, then backup SMTP if needed?')">
                                                    Retry
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">No action</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No email failures found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $failures->links() }}
            </div>
        </div>
    </section>
@endsection
