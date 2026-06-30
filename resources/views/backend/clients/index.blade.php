@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Clients </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Clients
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Client_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add Client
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
                            <h2 class="h5 mb-1 fw-bold">Client Trust Intelligence</h2>
                            <p class="mb-0 text-muted">Client proof governance, permission-safe logo use, and proposal credibility support.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Approved proof only</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($clientTrustIntelligence as $item)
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
                        <h2 class="h5 mb-1 fw-bold">Smart Client Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for brand-safe client proof and sales enablement.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($clientTrustOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-building-user"></i></span>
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
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Client_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Client_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $itemCount }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Client_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Client_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_Item_Count }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Client_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Client_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_Item_Count }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Client_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Client_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_Item_Count }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Client_Search') }}" method="GET"
                            class="d-flex flex-column flex-md-row gap-2 align-items-stretch col-12">
                            <div class="position-relative flex-grow-1">
                                <span class="pt-2 position-absolute ps-3 search-icon">
                                    <i class="fe fe-search"></i>
                                </span>
                                <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                    placeholder="Search client logo file or record ID" aria-label="Search client records">
                            </div>
                            <button class="btn btn-primary" type="submit" aria-label="Search client records">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Client_Index') }}" class="btn btn-dark" aria-label="Reset client search">
                                <i class="fa-solid fa-arrow-rotate-right"></i>
                            </a>
                        </form>
                    </div>

                    <div>
                        <form id="bulk-delete-form" action="{{ route('backend_Client_Bulk_Delete') }}" method="POST">
                            @csrf
                        </form>
                        <!-- Tab -->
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
                                        <th>Image</th>
                                        <th>URL & Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table body -->
                                        @forelse ($items as $item)
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input type="checkbox" name="selectedItems[]"
                                                            value="{{ $item->id }}" class="form-check-input"
                                                            id="clientRow{{ $item->id }}" form="bulk-delete-form">
                                                        <label class="form-check-label" for="clientRow{{ $item->id }}"></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <img style="height: 70px;"
                                                        src="{{ asset('/media/client') . '/' . $item->image }}" alt="Client proof logo {{ $item->id }}"
                                                        class="rounded img-fluid">
                                                </td>
                                                <td>
                                                    <a href="{{ $item->url }}" class="text-primary" target="_blank" rel="noopener noreferrer">
                                                        <i class="fa-solid fa-external-link-alt me-1"></i> Live Now
                                                    </a>
                                                    <br>
                                                    <b>Create Date:</b> {{ $item->created_at->format('Y F d h:i:s A') }}
                                                    <br>
                                                    <b>Update Date:</b> {{ $item->updated_at->format('Y F d h:i:s A') }}
                                                    <br>

                                                    <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                        href="{{ route('backend_Client_Destory', $item->id) }}"
                                                        onclick="return confirm('Are you sure you want to delete client logo #{{ $item->id }}?')">
                                                        <i class="fe fe-trash"></i>
                                                        Delete
                                                    </a>
                                                    <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                        href="{{ route('backend_Client_Edit', $item->id) }}">
                                                        <i class="fe fe-edit me-1"></i> Edit
                                                    </a>
                                                    <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                        href="{{ route('backend_Client_Edit', $item->id) }}">
                                                        <i class="fe fe-eye me-1"></i> View
                                                    </a>
                                                    <a class="btn btn-sm btn-outline-primary me-1 mt-1" target="_blank"
                                                        href="{{ $item->url }}" rel="noopener noreferrer">
                                                        <i class="fe fe-video me-1"></i> Live
                                                    </a>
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
                                                        <button class="btn-icon btn btn-ghost btn-sm rounded-circle"
                                                            type="button" id="clientStatusDropdown{{ $item->id }}"
                                                            data-bs-toggle="dropdown" data-bs-offset="-20,20"
                                                            aria-expanded="false" aria-label="Change client logo #{{ $item->id }} status">
                                                            <i class="fe fe-more-vertical"></i>
                                                        </button>
                                                        <span class="dropdown-menu" aria-labelledby="clientStatusDropdown{{ $item->id }}"
                                                            style="">
                                                            <span class="dropdown-header">Status</span>
                                                            <a class="dropdown-item"
                                                                href="{{ route('backend_Client_Status', ['client' => $item->id, "status" => 1]) }}">
                                                                <i class="fe fe-edit dropdown-item-icon"></i> Active
                                                            </a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('backend_Client_Status', ['client' => $item->id, "status" => 2]) }}">
                                                                <i class="fe fe-edit dropdown-item-icon"></i> Pending
                                                            </a>
                                                            <a class="dropdown-item"
                                                                href="{{ route('backend_Client_Status', ['client' => $item->id, "status" => 0]) }}">
                                                                <i class="fe fe-edit dropdown-item-icon"></i> Draft
                                                            </a>
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-4 text-center text-muted">
                                                    No client proof records match the current view.
                                                </td>
                                            </tr>
                                        @endforelse
                                </tbody>
                            </table>

                        </div>
                        <button type="submit" form="bulk-delete-form" class="btn btn-danger w-100 rounded-0"
                            onclick="return confirm('Are you sure you want to delete the selected client records?');">
                            <i class="fa-solid fa-trash me-1"></i> Delete Selected Client Records
                        </button>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $items->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
