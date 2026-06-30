@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Visitor </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Visitor
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <span class="btn btn-sm btn-outline-secondary disabled" aria-disabled="true">
                            <i class="fe fe-upload me-2"></i>Export not enabled
                        </span>
                        <span class="btn btn-sm btn-outline-secondary disabled" aria-disabled="true">
                            <i class="fe fe-download me-2"></i>Import not enabled
                        </span>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">
                    <!-- Card Header -->
                    <div class="p-4 row gy-3 align-items-center">
                        <div class="col-lg-6">
                            <a class="me-1 active1 btn btn-light" href="{{ route('backend_Website_Visitor') }}">
                                All <span class="badge bg-primary">{{ $visitorCount }}</span>
                            </a>
                            @if ($visitorSearch !== '')
                                <span class="btn btn-light disabled ms-1" aria-disabled="true">
                                    Filtered <span class="badge bg-secondary">{{ $filteredVisitorCount }}</span>
                                </span>
                            @endif
                        </div>
                        <div class="col-lg-6">
                            <form action="{{ route('backend_Website_Visitor') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2 justify-content-lg-end">
                                <div class="position-relative flex-grow-1">
                                    <span class="pt-2 position-absolute ps-3 search-icon">
                                        <i class="fe fe-search"></i>
                                    </span>
                                    <input type="search" name="search" class="form-control ps-6" value="{{ $visitorSearch }}" placeholder="Filter Visitor">
                                </div>
                                <button class="btn btn-primary" type="submit">Search</button>
                                <a href="{{ route('backend_Website_Visitor') }}" class="btn btn-dark">Reload</a>
                            </form>
                        </div>
                    </div>
                    <!-- Tab -->
                    <div class="border-0 table-responsive">
                        <!-- Table -->
                        <table class="table mb-0 text-nowrap table-hover table-centered table-with-checkbox">
                            <!-- Table Head -->
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">IP</th>
                                    <th scope="col">DEVICE</th>
                                    <th scope="col">BROWSER</th>
                                    <th scope="col">COUNTRY</th>
                                    <th scope="col">DATE</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body -->
                                @forelse ($visitors as $item)
                                    <tr>
                                        <td>
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            {{ $item->ip_address }}
                                        </td>
                                        <td>
                                            {{ $item->device }}
                                        </td>
                                        <td>
                                            {{ $item->browser }}
                                        </td>
                                        <td>
                                            {{ $item->country }}
                                        </td>
                                        <td>
                                            {{ $item->updated_at->format('F d, Y H:i:s') }}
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
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">Read-only log</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-4 text-center text-muted">
                                            No visitor records match the current filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer d-md-flex justify-content-between align-items-center">
                        <div>
                            {{-- <span>Showing products 1 to 9 of 12</span> --}}
                        </div>
                        <nav>
                            <ul class="mt-2 mb-0 pagination">
                                <li class="page-item">
                                    {{ $visitors->links('vendor.pagination.bootstrap-4') }}
                                </li>
                                {{-- {{ $items->links() }} --}}
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
