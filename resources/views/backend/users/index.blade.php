@extends('backend.layouts.master')
@section('content')
    @php
        $portalLoginActivities = $portalLoginActivities ?? collect();
        $portalRequests = $portalRequests ?? collect();
    @endphp
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Customer </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Customer
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <!-- button -->
                    <div>
                        {{-- <a href="#" class="me-5 text-body"><i class="fe fe-upload me-2"></i>Export</a> --}}
                        <a href="{{ route('backend_Users_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add User
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">

                    {{-- <div class="card-header"> --}}
                    @if ($errors->any())
                        <div class="alert alert-danger" style="background: #DA1D25; color:#ffffff">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (Session::get('success'))
                        <div class="alert alert-success">
                            {{ session::get('success') }}
                        </div>
                    @endif
                    @if (Session::get('error'))
                        <div class="alert alert-danger">
                            {{ session::get('error') }}
                        </div>
                    @endif
                    {{-- </div>  --}}

                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Users_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Users_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $user }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Users_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Users_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_users }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Users_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Users_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_users }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Users_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Users_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_users }}</span>
                        </a>
                    </div>

                    <div class="card-body border-bottom">
                        <div class="row g-3">
                            <div class="col-xl-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h5 class="mb-0">Recent Portal Login Activity</h5>
                                        <span class="badge bg-light text-dark border">{{ $portalLoginActivities->count() }} shown</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th>User</th>
                                                    <th>Portal</th>
                                                    <th>Status</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($portalLoginActivities as $activity)
                                                    <tr>
                                                        <td>{{ $activity->user?->name ?: $activity->login_identifier }}</td>
                                                        <td>{{ \Illuminate\Support\Str::headline($activity->portal_type ?: 'portal') }}</td>
                                                        <td>
                                                            <span class="badge {{ $activity->status === 'success' ? 'bg-success' : ($activity->status === 'blocked' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                                                {{ \Illuminate\Support\Str::headline($activity->status) }}
                                                            </span>
                                                        </td>
                                                        <td>{{ optional($activity->created_at)->diffForHumans() }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-muted">No portal login activity recorded yet.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h5 class="mb-0">Latest Employee/Supplier Requests</h5>
                                        <span class="badge bg-light text-dark border">{{ $portalRequests->count() }} shown</span>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th>User</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Submitted</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($portalRequests as $portalRequest)
                                                    <tr>
                                                        <td>{{ $portalRequest->user?->name ?: 'Portal user' }}</td>
                                                        <td>{{ \Illuminate\Support\Str::headline($portalRequest->request_type) }}</td>
                                                        <td><span class="badge bg-info text-dark">{{ \Illuminate\Support\Str::headline($portalRequest->status) }}</span></td>
                                                        <td>{{ optional($portalRequest->created_at)->diffForHumans() }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-muted">No employee or supplier requests submitted yet.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Users_Search') }}" method="GET"
                            class="d-flex align-items-right col-12 col-md-8 col-lg-12">
                            <span class="pt-2 position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                placeholder="Filter">
                            <button class="input-group-text btn btn-primary" type="submit">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Users_Index') }}" class="btn btn-dark">
                                <i class="fa-solid fa-arrow-rotate-right"></i>
                            </a>
                        </form>
                    </div>

                    <div>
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
                                        <th>Profile</th>
                                        <th>User Info</th>
                                        <th>Others</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table body -->
                                    @foreach ($users as $item)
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
                                                            @php
                                                                # Auth User Defaiult Image Set
                                                                if ($item) {
                                                                    $userImagePath =
                                                                        asset('/media/profile') .
                                                                        '/' .
                                                                        ($item->avatar ?? 'default.png');
                                                                    if (
                                                                        !file_exists('media/profile/' . $item->avatar)
                                                                    ) {
                                                                        $userImagePath = asset(
                                                                            '/media/profile/default.png',
                                                                        );
                                                                    }
                                                                }
                                                            @endphp
                                                            <img src="{{ $userImagePath }}" alt="1"
                                                                class="rounded img-4by3-md">
                                                        </div>
                                                    </div>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="#" class="text-inherit">
                                                    <h5 class="mb-0 text-primary-hover">
                                                        {{ $item->name }}

                                                    </h5>
                                                    <b>ID :</b> {{ $item->id ?? 'N/A' }} <br>
                                                    <b>Username :</b> {{ $item->username ?? 'N/A' }} <br>
                                                    <b>Portal :</b> <span class="badge bg-light text-dark border">{{ method_exists($item, 'portalTypeLabel') ? $item->portalTypeLabel() : 'Customer Portal' }}</span> <br>
                                                    <b>Organisation :</b> {{ $item->organisation_name ?? 'N/A' }} <br>
                                                    <b>Email :</b> {{ $item->email ?? 'N/A' }} <br>
                                                    <b>Number :</b> {{ $item->number ?? 'N/A' }} <br>
                                                </a>
                                                <hr class="my-1">

                                                <form action="{{ route('backend_Users_Destory', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive/delete this user account from the admin list?')">
                                                    @csrf
                                                    <button class="btn btn-sm btn-outline-danger me-1 mt-1" type="submit">
                                                    <i class="fe fe-trash me-1"></i>
                                                    Delete
                                                    </button>
                                                </form>

                                                <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                    href="{{ route('backend_Users_Edit', $item->id) }}">
                                                    <i class="fe fe-edit me-1"></i> Edit
                                                </a>
                                                <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                    href="{{ route('backend_Users_Edit', $item->id) }}">
                                                    <i class="fe fe-eye me-1"></i> View
                                                </a> 
                                                @if (in_array(($item->portal_type ?: 'customer'), ['employee', 'vendor'], true))
                                                    <form action="{{ route('backend_Users_Send_Portal_Invite', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Send a secure PSFM portal invite to this user?')">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-primary me-1 mt-1" type="submit">
                                                            <i class="fa-solid fa-paper-plane me-1"></i> Send Portal Invite
                                                        </button>
                                                    </form>
                                                @endif

                                            </td>

                                            <td>
                                                <div class="text-inherit">
                                                    <b>Country :</b> {{ $item->country ?? 'N/A' }} <br>
                                                    <b>Address :</b> {{ $item->address ?? 'N/A' }} <br>
                                                    <b>State :</b> {{ $item->state ?? 'N/A' }} <br>
                                                    <b>Postcode :</b> {{ $item->zipcode ?? 'N/A' }} <br>
                                                    <b>City :</b> {{ $item->city ?? 'N/A' }} <br>
                                                    <b>Gender :</b> {{ $item->gender ?? 'N/A' }} <br>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($item->status == 1)
                                                    <span class="badge bg-success badge-dot me-1"></span> Active
                                                @elseif ($item->status == 2)
                                                    <span class="badge bg-info badge-dot me-1"></span> Pending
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
                                                        @foreach ([1 => 'Active', 2 => 'Pending', 0 => 'Draft'] as $statusValue => $statusLabel)
                                                            <form action="{{ route('backend_Users_Status', ['user' => $item->id]) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="status" value="{{ $statusValue }}">
                                                                <button type="submit" class="dropdown-item">
                                                                    <i class="fe fe-edit dropdown-item-icon"></i> {{ $statusLabel }}
                                                                </button>
                                                            </form>
                                                        @endforeach
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $users->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
