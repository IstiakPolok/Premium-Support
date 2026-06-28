@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Blogs </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Blogs
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <!-- button -->
                    <div>
                        {{-- <a href="#" class="me-5 text-body"><i class="fe fe-upload me-2"></i>Export</a> --}}
                        <a href="{{ route('backend_Blogs_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add Blog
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
                            <h2 class="h5 mb-1 fw-bold">Blog Content Intelligence</h2>
                            <p class="mb-0 text-muted">Editorial quality, SEO readiness, Arabic support, and safe authority-building guidance.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Review before publish</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($blogContentIntelligence as $item)
                                <div class="col-xl-3 col-md-6">
                                    <a href="{{ $item['route'] }}" class="admin-report-card text-decoration-none h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <small class="text-uppercase fw-bold">{{ $item['label'] }}</small>
                                            <span class="badge {{ $item['tone'] }}">{{ $item['badge'] ?? 'Ready' }}</span>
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
                        <h2 class="h5 mb-1 fw-bold">Smart Blog Options</h2>
                        <p class="mb-0 text-muted">Recommended editorial actions for safe SEO growth and premium PSFM positioning.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($blogContentOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-pen-nib"></i></span>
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
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Blogs_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Blogs_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $blog }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Blogs_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Blogs_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_blogs }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Blogs_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Blogs_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_blogs }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Blogs_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Blogs_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_blogs }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Blogs_Scheduled']) ? 'btn-info' : 'btn-outline-info  text-dark' }}"
                            id="scheduled-tab" href="{{ route('backend_Blogs_Scheduled') }}">
                            Scheduled Review <span class="ms-2 badge bg-info border rounded-5">{{ $scheduled_blogs ?? 0 }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Blogs_Search') }}" method="GET"
                            class="d-flex align-items-right col-12 col-md-8 col-lg-12">
                            <span class="pt-2 position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                placeholder="Filter">
                            <button class="input-group-text btn btn-primary" type="submit">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Blogs_Index') }}" class="btn btn-dark">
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
                                    <th>Products</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body -->
                                @foreach ($blogs as $key => $item)
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="productOne">
                                                <label class="form-check-label" for="productOne"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="#" class="text-inherit">
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <img src="{{ asset('/media/blog') . '/' . $item->image }}"
                                                            alt="1" class="rounded img-4by3-md">
                                                    </div>
                                                    <div class="ms-3">
                                                        <h5 class="mb-0 text-primary-hover">
                                                            {{ $item->title }}
                                                        </h5>
                                                        <b>Category : </b> {{ $item->categories ?? 'N/A' }}
                                                        @if (!empty($item->scheduled_publish_at))
                                                            <br>
                                                            <b>Scheduled Review : </b>
                                                            {{ \Illuminate\Support\Carbon::parse($item->scheduled_publish_at)->format('M d, Y h:i A') }}
                                                        @endif
                                                        <br>

                                                        <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                            href="{{ route('backend_Blogs_Destory', $item->id) }}"
                                                            onclick="return confirm('Are You Sure ( {{ $item->title }} ) delete ?')"
                                                            onclick="event.preventDefault();
                                                                document.getElementById('delete-form'{{ $item->id }}).submit();">
                                                            <i class="fe fe-trash"></i>
                                                            Delete
                                                        </a>

                                                        <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                            href="{{ route('backend_Blogs_Edit', $item->id) }}">
                                                            <i class="fe fe-edit me-1"></i> Edit
                                                        </a>
                                                        <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                            href="{{ route('backend_Blogs_Edit', $item->id) }}">
                                                            <i class="fe fe-eye me-1"></i> View
                                                        </a>

                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                        <td>
                                            @if (!empty($item->scheduled_publish_at) && $item->status != 1)
                                                <span class="badge bg-info badge-dot me-1"></span> Scheduled Review
                                            @elseif ($item->status == 1)
                                                <span class="badge bg-success badge-dot me-1"></span> Active
                                            @elseif ($item->status == 2)
                                                <span class="badge bg-info badge-dot me-1"></span> Pending Review
                                            @elseif($item->status == 0)
                                                <span class="badge bg-warning badge-dot me-1"></span> Draft
                                            @else
                                                null
                                            @endif
                                            <span class="dropdown dropstart">
                                                <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#"
                                                    role="button" id="productDropdown1" data-bs-toggle="dropdown"
                                                    data-bs-offset="-20,20" aria-expanded="false">
                                                    <i class="fe fe-more-vertical"></i>
                                                </a>
                                                <span class="dropdown-menu" aria-labelledby="productDropdown1"
                                                    style="">
                                                    <span class="dropdown-header">Status</span>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Blogs_Status', ['blog' => $item->id, "status" => 1]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Active
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Blogs_Status', ['blog' => $item->id, "status" => 2]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Pending Review
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Blogs_Status', ['blog' => $item->id, "status" => 0]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Draft
                                                    </a>
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $blogs->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
