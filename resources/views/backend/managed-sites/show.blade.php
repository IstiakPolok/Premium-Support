@extends('backend.layouts.master')

@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="pb-3 mb-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="mb-1 h2 fw-bold">{{ $site->label }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('backend_Multi_Site_Index') }}">Multi-Site Control Center</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $site->domain }}</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $site->canonical_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                    <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Open Live Site
                </a>
                @if (\App\Support\AdminPermissions::can(Auth::guard('admin')->user(), 'multi_site.health_check'))
                    <form method="POST" action="{{ route('backend_Multi_Site_Check', $site) }}">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-heart-pulse me-2"></i>Run Health Check
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @php
            $check = $site->latestCheck;
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Homepage</span>
                        <div class="h4 mb-1">{{ $check?->http_status ?? 'Not checked' }}</div>
                        <span class="badge {{ $check?->homepage_ok ? 'bg-success' : 'bg-secondary' }}">
                            {{ $check?->homepage_ok ? 'OK' : 'Waiting' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Robots / Sitemap</span>
                        <div class="h4 mb-1">{{ ($check?->robots_ok ? 1 : 0) + ($check?->sitemap_ok ? 1 : 0) }}/2</div>
                        <small class="text-muted">Robots {{ $check?->robots_status ?? 'N/A' }} · Sitemap {{ $check?->sitemap_status ?? 'N/A' }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Leads</span>
                        <div class="h4 mb-1">{{ number_format($leadCounts['total']) }}</div>
                        <small class="text-muted">{{ number_format($leadCounts['today']) }} received today</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="text-muted small text-uppercase">Last Check</span>
                        <div class="fw-semibold">{{ $check?->checked_at ? $check->checked_at->diffForHumans() : 'Not checked' }}</div>
                        <small class="text-muted">{{ $check?->response_time_ms ? $check->response_time_ms . ' ms' : 'No response time yet' }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Site Metadata</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('backend_Multi_Site_Update', $site) }}" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label">Label</label>
                                <input type="text" name="label" value="{{ old('label', $site->label) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Site Type</label>
                                <input type="text" name="site_type" value="{{ old('site_type', $site->site_type) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Canonical URL</label>
                                <input type="url" name="canonical_url" value="{{ old('canonical_url', $site->canonical_url) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Robots URL</label>
                                <input type="url" name="robots_url" value="{{ old('robots_url', $site->robots_url) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sitemap URL</label>
                                <input type="url" name="sitemap_url" value="{{ old('sitemap_url', $site->sitemap_url) }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">GA4 ID</label>
                                <input type="text" name="ga4_id" value="{{ old('ga4_id', $site->ga4_id) }}" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">GTM ID</label>
                                <input type="text" name="gtm_id" value="{{ old('gtm_id', $site->gtm_id) }}" class="form-control" placeholder="Disabled / staged">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    @foreach (['active' => 'Active', 'paused' => 'Paused', 'review' => 'Review'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $site->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Search Console Note</label>
                                <input type="text" name="search_console_note" value="{{ old('search_console_note', $site->search_console_note) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deployment / Operations Notes</label>
                                <textarea name="notes" rows="4" class="form-control">{{ old('notes', $site->notes) }}</textarea>
                            </div>
                            @if (\App\Support\AdminPermissions::can(Auth::guard('admin')->user(), 'multi_site.manage'))
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Save Metadata</button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Latest Detection</h2>
                    </div>
                    <div class="card-body small">
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">Expected GA4</dt>
                            <dd class="col-7">{{ $site->ga4_id ?: 'Not set' }}</dd>
                            <dt class="col-5 text-muted">Detected GA4</dt>
                            <dd class="col-7">{{ $check?->detected_ga4_id ?: 'Not detected' }}</dd>
                            <dt class="col-5 text-muted">Expected GTM</dt>
                            <dd class="col-7">{{ $site->gtm_id ?: 'Disabled / staged' }}</dd>
                            <dt class="col-5 text-muted">Detected GTM</dt>
                            <dd class="col-7">{{ $check?->detected_gtm_id ?: 'Not detected' }}</dd>
                            <dt class="col-5 text-muted">Canonical</dt>
                            <dd class="col-7 text-break">{{ $check?->canonical_detected ?: 'Not detected' }}</dd>
                        </dl>
                        @if ($check?->error_message)
                            <div class="alert alert-warning mt-3 mb-0">{{ $check->error_message }}</div>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h2 class="h5 mb-0">Recent Health Checks</h2>
                        <a href="{{ route('backend_Leads_Index', ['domain_source' => $site->domain]) }}" class="btn btn-sm btn-outline-primary">Leads</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Home</th>
                                    <th>Robots</th>
                                    <th>Sitemap</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($site->checks as $history)
                                    <tr>
                                        <td>{{ $history->checked_at?->format('Y-m-d H:i') }}</td>
                                        <td>{{ $history->http_status ?? 'N/A' }}</td>
                                        <td>{{ $history->robots_status ?? 'N/A' }}</td>
                                        <td>{{ $history->sitemap_status ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-muted text-center py-4">No health checks recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
