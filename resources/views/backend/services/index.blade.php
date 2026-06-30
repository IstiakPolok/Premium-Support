@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Services </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Services
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Services_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add Service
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
                            <h2 class="h5 mb-1 fw-bold">Service Catalog Intelligence</h2>
                            <p class="mb-0 text-muted">Canonical service governance, conversion readiness, and SEO-safe catalog control.</p>
                        </div>
                        <span class="badge bg-light text-dark border">One service, one canonical page</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($serviceContentIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Service Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for service-page quality, operational readiness, and safe SEO growth.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($serviceContentOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-screwdriver-wrench"></i></span>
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
                            <h2 class="h5 mb-1 fw-bold">Service Content Health</h2>
                            <p class="mb-0 text-muted">Review-first SEO and conversion checks. Existing slugs, canonicals, and approved content are not changed.</p>
                        </div>
                        <span class="badge {{ ($serviceContentHealth['score'] ?? 0) >= 80 ? 'bg-success' : 'bg-warning text-dark' }}">
                            Score {{ $serviceContentHealth['score'] ?? 0 }}/100
                        </span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3 mb-3">
                            @foreach ([
                                'missing_description' => 'Missing Descriptions',
                                'weak_summary' => 'Weak Summaries',
                                'weak_meta_title' => 'Title Review',
                                'weak_meta_description' => 'Meta Review',
                                'missing_images' => 'Image Review',
                            ] as $key => $label)
                                <div class="col-sm-6 col-xl">
                                    <div class="admin-mini-metric">
                                        <span>{{ $label }}</span>
                                        <strong>{{ number_format((int) ($serviceContentHealth[$key] ?? 0)) }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if (!empty($serviceContentHealth['review_items']))
                            <div class="admin-smart-option-list">
                                @foreach ($serviceContentHealth['review_items'] as $item)
                                    <a href="{{ $item['edit_url'] }}" class="admin-smart-option text-decoration-none">
                                        <div class="d-flex align-items-start justify-content-between gap-3">
                                            <div>
                                                <h3 class="h6 mb-1 fw-bold text-dark">{{ $item['title'] }}</h3>
                                                <p class="mb-0 text-muted">{{ $item['recommended_focus'] }}</p>
                                            </div>
                                            <span class="badge bg-light text-dark border">{{ $item['slug'] ?: 'No slug' }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-success mb-0">No blank service description or metadata issue was detected in the sampled catalog.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">

                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Services_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Services_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $service }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Services_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Services_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_services }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Services_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Services_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_services }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Services_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Services_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_services }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Services_Search') }}" method="GET"
                            class="d-flex flex-column flex-md-row gap-2 align-items-stretch col-12">
                            <div class="position-relative flex-grow-1">
                                <span class="pt-2 position-absolute ps-3 search-icon">
                                    <i class="fe fe-search"></i>
                                </span>
                                <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                    placeholder="Search service title, category, or record ID" aria-label="Search service catalog">
                            </div>
                            <button class="btn btn-primary" type="submit" aria-label="Search service catalog">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Services_Index') }}" class="btn btn-dark" aria-label="Reset service search">
                                <i class="fa-solid fa-arrow-rotate-right"></i>
                            </a>
                        </form>
                    </div>

                    <div class="border-0 table-responsive">
                        <!-- Table -->
                        <table class="table mb-0 text-nowrap table-hover table-centered table-with-checkbox">
                            <!-- Table Head -->
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAll">
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Service</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body -->
                                @forelse ($services as $item)
                                    @php
                                        $serviceTitle = $item->title ?: 'Untitled PSFM service';
                                        $serviceImageFilename = \App\Support\PublicMedia::safeFilename($item->image ?? null);
                                        $serviceImagePath = $serviceImageFilename ? base_path('media/service/' . $serviceImageFilename) : null;
                                        $serviceImageUrl = $serviceImagePath && file_exists($serviceImagePath)
                                            ? asset('/media/service/' . $serviceImageFilename)
                                            : asset('frontend/assets/img/gallery/01.jpg');
                                        $serviceCheckboxId = 'serviceRow' . $item->id;
                                        $serviceDropdownId = 'serviceStatusDropdown' . $item->id;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="{{ $serviceCheckboxId }}">
                                                <label class="form-check-label" for="{{ $serviceCheckboxId }}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-inherit">
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <img src="{{ $serviceImageUrl }}"
                                                            alt="{{ $serviceTitle }} service image" class="rounded img-4by3-md">
                                                    </div>
                                                    <div class="ms-3">
                                                        <h5 class="mb-0 text-primary-hover">
                                                            <a href="{{ route('backend_Services_Edit', $item->id) }}" class="text-inherit">
                                                                {{ $serviceTitle }}
                                                            </a>
                                                        </h5>
                                                        <b>Views : </b> {{ $item->views }} <br>
                                                        <b>Category : </b> {{ $item->categories ?? 'N/A' }}
                                                        <br>
                                                        <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                            href="{{ route('backend_Services_Destory', $item->id) }}"
                                                            onclick="return confirm({{ Js::from('Are you sure you want to delete ' . $item->title . '?') }})">
                                                            <i class="fe fe-trash"></i>
                                                            Delete
                                                        </a>

                                                        <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                            href="{{ route('backend_Services_Edit', $item->id) }}">
                                                            <i class="fe fe-edit me-1"></i> Edit
                                                        </a>
                                                        <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                            href="{{ route('backend_Services_Edit', $item->id) }}">
                                                            <i class="fe fe-eye me-1"></i> View
                                                        </a>

                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ((int) $item->status === 1)
                                                <span class="badge bg-success badge-dot me-1"></span> Active
                                            @elseif ((int) $item->status === 2)
                                                <span class="badge bg-info badge-dot me-1"></span> Pending
                                            @elseif ((int) $item->status === 0)
                                                <span class="badge bg-warning badge-dot me-1"></span> Draft
                                            @else
                                                <span class="text-muted">Unclassified</span>
                                            @endif
                                            <span class="dropdown dropstart">
                                                <button class="btn-icon btn btn-ghost btn-sm rounded-circle" type="button"
                                                    id="{{ $serviceDropdownId }}" data-bs-toggle="dropdown"
                                                    data-bs-offset="-20,20" aria-expanded="false" aria-label="Change {{ $serviceTitle }} status">
                                                    <i class="fe fe-more-vertical"></i>
                                                </button>
                                                <span class="dropdown-menu" aria-labelledby="{{ $serviceDropdownId }}"
                                                    style="">
                                                    <span class="dropdown-header">Status</span>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Services_Status', ['service' => $item->id, "status" => 1]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Active
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Services_Status', ['service' => $item->id, "status" => 2]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Pending
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Services_Status', ['service' => $item->id, "status" => 0]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Draft
                                                    </a>
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-muted">
                                            No service records match the current view.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $services->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
