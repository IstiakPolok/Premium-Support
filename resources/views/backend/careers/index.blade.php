@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Career Openings</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Career Openings
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('frontend_Job_Index') }}" class="btn btn-outline-secondary me-2" target="_blank" rel="noopener noreferrer">
                            <i class="fa-solid fa-up-right-from-square me-2"></i>Public Form
                        </a>
                        <a href="{{ route('backend_Career_Create') }}" class="btn btn-primary">
                            <i class="fa-solid fa-plus me-2"></i>Add Opening
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">Career Opening Intelligence</h2>
                            <p class="mb-0 text-muted">Hiring-page readiness, role quality, and workforce planning control for PSFM HR.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Publish only approved vacancies</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($careerContentIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Career Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for active roles, future hiring campaigns, and HR content quality.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($careerContentOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-briefcase"></i></span>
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
                @if ($activeCareers > 0)
                    <div class="alert alert-success d-flex flex-wrap align-items-center justify-content-between gap-2" role="alert">
                        <div>
                            <strong>Public applications enabled.</strong>
                            {{ $activeCareers }} active {{ \Illuminate\Support\Str::plural('opening', $activeCareers) }} can receive applications on the public job form.
                        </div>
                        <a href="{{ route('frontend_Job_Index') }}" class="btn btn-sm btn-outline-success" target="_blank" rel="noopener noreferrer">
                            View Public Form
                        </a>
                    </div>
                @else
                    <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2" role="alert">
                        <div>
                            <strong>Public applications are currently disabled.</strong>
                            Add or publish at least one Active career opening to enable the public job application form.
                        </div>
                        <a href="{{ route('backend_Career_Create') }}" class="btn btn-sm btn-warning">
                            Add Active Opening
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="card rounded-3">
                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Career_Index']) ? 'btn-primary' : 'btn-outline-primary text-dark' }}"
                            href="{{ route('backend_Career_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $careerCount }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Career_Active']) ? 'btn-success' : 'btn-outline-success text-dark' }}"
                            href="{{ route('backend_Career_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $activeCareers }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Career_Pending']) ? 'btn-warning' : 'btn-outline-warning text-dark' }}"
                            href="{{ route('backend_Career_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pendingCareers }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Career_Drafts']) ? 'btn-danger' : 'btn-outline-danger text-dark' }}"
                            href="{{ route('backend_Career_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draftCareers }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <form action="{{ route('backend_Career_Search') }}" method="GET"
                            class="d-flex align-items-right col-12 col-md-8 col-lg-12">
                            <span class="pt-2 position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                placeholder="Search by role, code, department, or location">
                            <button class="input-group-text btn btn-primary" type="submit">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Career_Index') }}" class="btn btn-dark">
                                <i class="fa-solid fa-arrow-rotate-right"></i>
                            </a>
                        </form>
                    </div>

                    <div class="border-0 table-responsive">
                        <table class="table mb-0 text-nowrap table-hover table-centered table-with-checkbox">
                            <thead class="table-light">
                                <tr>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Location</th>
                                    <th>Employment</th>
                                    <th>Vacancies</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($careers as $career)
                                    <tr>
                                        <td>
                                            <strong>{{ $career->title }}</strong><br>
                                            <small>{{ $career->reference_code ?: 'No reference code' }}</small>
                                        </td>
                                        <td>{{ $career->department ?: 'General' }}</td>
                                        <td>{{ $career->location ?: 'Saudi Arabia' }}</td>
                                        <td>{{ $career->employment_type ?: 'Full-time' }}</td>
                                        <td>{{ $career->vacancies ?: 1 }}</td>
                                        <td>
                                            @if ($career->status == 1)
                                                <span class="badge bg-success badge-dot me-1"></span> Active
                                            @elseif ($career->status == 2)
                                                <span class="badge bg-warning badge-dot me-1"></span> Pending
                                            @else
                                                <span class="badge bg-secondary badge-dot me-1"></span> Draft
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                href="{{ route('backend_Career_Edit', $career) }}">
                                                <i class="fe fe-edit me-1"></i>Edit
                                            </a>
                                            <a class="btn btn-sm btn-outline-success me-1 mt-1"
                                                href="{{ route('backend_Career_Status', ['career' => $career, 'status' => 1]) }}">
                                                <i class="fe fe-check me-1"></i>Active
                                            </a>
                                            <a class="btn btn-sm btn-outline-secondary me-1 mt-1"
                                                href="{{ route('backend_Career_Status', ['career' => $career, 'status' => 0]) }}">
                                                <i class="fe fe-file-text me-1"></i>Draft
                                            </a>
                                            <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                href="{{ route('backend_Career_Destory', $career) }}"
                                                onclick="return confirm('Are you sure you want to delete {{ $career->title }}?')">
                                                <i class="fe fe-trash me-1"></i>Delete
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            No career openings found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer">
                        {{ $careers->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
