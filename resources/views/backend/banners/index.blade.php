@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Banners </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Banners
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Banners_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add Banner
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
                            <h2 class="h5 mb-1 fw-bold">Banner Asset Intelligence</h2>
                            <p class="mb-0 text-muted">Hero image quality, CTA readiness, and public visual-message governance.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Mobile-first visual review</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($bannerIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Banner Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for conversion-ready hero visuals and safe public claims.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($bannerOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-images"></i></span>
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
                <!-- Card -->
                <div class="card rounded-3">

                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Banners_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Banners_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $banner }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Banners_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Banners_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_banners }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Banners_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Banners_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_banners }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Banners_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Banners_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_banners }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Banners_Search') }}" method="GET"
                            class="d-flex flex-column flex-md-row gap-2 align-items-stretch col-12">
                            <div class="position-relative flex-grow-1">
                                <span class="pt-2 position-absolute ps-3 search-icon">
                                    <i class="fe fe-search"></i>
                                </span>
                                <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                    placeholder="Search banner title or record ID" aria-label="Search banner assets">
                            </div>
                            <button class="btn btn-primary" type="submit" aria-label="Search banner assets">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Banners_Index') }}" class="btn btn-dark" aria-label="Reset banner search">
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
                                    <th>Banner Asset</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body -->
                                @forelse ($banners as $item)
                                    @php
                                        $bannerTitle = $item->title ?: 'Untitled PSFM banner';
                                        $bannerImageFilename = \App\Support\PublicMedia::safeFilename($item->image ?? null);
                                        $bannerImagePath = $bannerImageFilename ? base_path('media/banner/' . $bannerImageFilename) : null;
                                        $bannerImageUrl = $bannerImagePath && file_exists($bannerImagePath)
                                            ? asset('/media/banner/' . $bannerImageFilename)
                                            : asset('frontend/assets/img/gallery/01.jpg');
                                        $bannerCheckboxId = 'bannerRow' . $item->id;
                                        $bannerDropdownId = 'bannerStatusDropdown' . $item->id;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="{{ $bannerCheckboxId }}">
                                                <label class="form-check-label" for="{{ $bannerCheckboxId }}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-inherit">
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <img src="{{ $bannerImageUrl }}"
                                                            alt="{{ $bannerTitle }} banner image" class="rounded img-4by3-md">
                                                    </div>
                                                    <div class="ms-3">
                                                        <h5 class="mb-1 text-primary-hover">
                                                            <a href="{{ route('backend_Banners_Edit', $item->id) }}" class="text-inherit">
                                                                {{ $bannerTitle }}
                                                            </a>
                                                        </h5>

                                                        <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                            href="{{ route('backend_Banners_Destory', $item->id) }}"
                                                            onclick="return confirm({{ Js::from('Are you sure you want to delete ' . $bannerTitle . '?') }})">
                                                            <i class="fe fe-trash"></i>
                                                            Delete
                                                        </a>
                                                        <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                            href="{{ route('backend_Banners_Edit', $item->id) }}">
                                                            <i class="fe fe-edit me-1"></i> Edit
                                                        </a>
                                                        <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                            href="{{ route('backend_Banners_Edit', $item->id) }}">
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
                                                    id="{{ $bannerDropdownId }}" data-bs-toggle="dropdown"
                                                    data-bs-offset="-20,20" aria-expanded="false" aria-label="Change {{ $bannerTitle }} status">
                                                    <i class="fe fe-more-vertical"></i>
                                                </button>
                                                <span class="dropdown-menu" aria-labelledby="{{ $bannerDropdownId }}"
                                                    style="">
                                                    <span class="dropdown-header">Status</span>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Banners_Status', ['banner' => $item->id, "status" => 1]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Active
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Banners_Status', ['banner' => $item->id, "status" => 2]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Pending
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Banners_Status', ['banner' => $item->id, "status" => 0]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Draft
                                                    </a>
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-muted">
                                            No banner assets match the current view.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $banners->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
