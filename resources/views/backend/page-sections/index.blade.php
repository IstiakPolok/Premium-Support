@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Page Sections</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Page Sections</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('backend_Page_Sections_Create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus me-2"></i>Add Section
                    </a>
                </div>
            </div>
        </div>

        @if (Session::get('success_message'))
            <div class="alert alert-success">{{ session('success_message') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">CMS Section Intelligence</h2>
                            <p class="mb-0 text-muted">Editable section coverage, bilingual readiness, CTA control, and safe public-content governance.</p>
                        </div>
                        <span class="badge bg-light text-dark border">No route or slug changes</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($pageSectionIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart CMS Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for safe page-section edits and premium bilingual content control.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($pageSectionOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-layer-group"></i></span>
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

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">Editable Coverage Matrix</h2>
                            <p class="mb-0 text-muted">Public page editability map for safe admin-first content improvement without route, slug, or SEO structure changes.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($editableCoverageSummary as $summary)
                                <span class="badge bg-light text-dark border">{{ $summary['label'] }}: {{ $summary['value'] }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Page Group</th>
                                        <th>Admin Control</th>
                                        <th>Coverage Notes</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($editableCoverageMatrix as $coverage)
                                        @php
                                            $statusClass = match ($coverage['status']) {
                                                'Healthy' => 'bg-success',
                                                'Partial' => 'bg-warning text-dark',
                                                default => 'bg-danger',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $coverage['page'] }}</strong>
                                                <div class="small text-muted">{{ $coverage['pageKey'] }}</div>
                                            </td>
                                            <td>{{ $coverage['control'] }}</td>
                                            <td>{{ $coverage['coverage'] }}</td>
                                            <td><span class="badge {{ $statusClass }}">{{ $coverage['status'] }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="small text-muted mt-3 mb-0">Use this matrix to prioritize Page Section coverage for high-value gaps. Dedicated CRUD modules remain the source of truth for services, blogs, projects, clients, teams, reviews, FAQs, careers, leads, bookings, and vendors.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card rounded-3">
            <div class="card-body">
                <form method="GET" action="{{ route('backend_Page_Sections_Index') }}" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <select name="page_key" class="form-select text-dark">
                            <option value="">All Pages</option>
                            @foreach ($pageOptions as $key => $label)
                                <option value="{{ $key }}" @selected(request('page_key') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select text-dark">
                            <option value="">All Statuses</option>
                            <option value="1" @selected(request('status') === '1')>Active</option>
                            <option value="0" @selected(request('status') === '0')>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('backend_Page_Sections_Index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Page</th>
                                <th>Section</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sections as $section)
                                <tr>
                                    <td>{{ $pageOptions[$section->page_key] ?? \Illuminate\Support\Str::headline($section->page_key) }}</td>
                                    <td>
                                        <strong>{{ $section->label ?: \Illuminate\Support\Str::headline($section->section_key) }}</strong>
                                        <div class="small text-muted">{{ $section->section_key }}</div>
                                    </td>
                                    <td>
                                        {{ $section->title_en ?: 'Untitled' }}
                                        @if ($section->title_ar)
                                            <div class="small text-muted" dir="rtl">{{ $section->title_ar }}</div>
                                        @endif
                                    </td>
                                    <td style="width: 110px;">
                                        @if ($section->imageUrl())
                                            <img src="{{ $section->imageUrl() }}" alt="{{ $section->label ?: $section->section_key }}" class="rounded border" style="width: 82px; height: 58px; object-fit: cover;">
                                        @else
                                            <span class="text-muted small">No image</span>
                                        @endif
                                    </td>
                                    <td>{{ $section->sort_order }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('backend_Page_Sections_Status', $section) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $section->status ? 0 : 1 }}">
                                            <button type="submit" class="btn btn-sm {{ $section->status ? 'btn-success' : 'btn-outline-secondary' }}">
                                                {{ $section->status ? 'Active' : 'Draft' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('backend_Page_Sections_Edit', $section) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-pen me-1"></i>Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-muted">No editable sections found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $sections->links() }}
            </div>
        </div>
    </section>
@endsection
