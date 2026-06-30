@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Admins </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Admins
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Admins_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add Admin
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">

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

                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Admins_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Admins_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $admin }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Admins_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Admins_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_admins }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Admins_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Admins_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_admins }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Admins_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Admins_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_admins }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Admins_Search') }}" method="GET"
                            class="d-flex flex-column flex-md-row gap-2 align-items-stretch col-12">
                            <div class="position-relative flex-grow-1">
                                <span class="pt-2 position-absolute ps-3 search-icon">
                                    <i class="fe fe-search"></i>
                                </span>
                                <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                    placeholder="Search admin name, username, mobile, or email" aria-label="Search admin accounts">
                            </div>
                            <button class="btn btn-primary" type="submit" aria-label="Search admin accounts">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Admins_Index') }}" class="btn btn-dark" aria-label="Reset admin search">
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
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Type</th>
                                        <th>Role</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table body -->
                                    @forelse ($admins as $item)
                                        <tr>
                                            <td>
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="adminRow{{ $item->id }}">
                                                    <label class="form-check-label" for="adminRow{{ $item->id }}"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-inherit">
                                                    <div class="d-flex align-items-center">
                                                        <div>
                                                            <img src="{{ asset('/media/admin') . '/' . $item->avatar }}"
                                                                alt="{{ $item->name }} admin avatar" class="rounded img-4by3-md">
                                                        </div>
                                                        <div class="ms-3">
                                                            <h5 class="mb-0 text-primary-hover">
                                                                {{ $item->name }}
                                                            </h5>

                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $item->username }}
                                            </td>
                                            <td>
                                                {{ $item->type }}
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ \App\Support\AdminPermissions::presetLabel($item->role_preset) }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $item->mobile }}
                                            </td>
                                            <td>
                                                {{ $item->email }}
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
                                                        id="adminStatusDropdown{{ $item->id }}" data-bs-toggle="dropdown"
                                                        data-bs-offset="-20,20" aria-expanded="false" aria-label="Change {{ $item->name }} status">
                                                        <i class="fe fe-more-vertical"></i>
                                                    </button>
                                                    <span class="dropdown-menu" aria-labelledby="adminStatusDropdown{{ $item->id }}"
                                                        style="">
                                                        <span class="dropdown-header">Status</span>
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend_Admins_Status', ['admin' => $item->id, "status" => 1]) }}">
                                                            <i class="fe fe-edit dropdown-item-icon"></i> Active
                                                        </a>
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend_Admins_Status', ['admin' => $item->id, "status" => 2]) }}">
                                                            <i class="fe fe-edit dropdown-item-icon"></i> Pending
                                                        </a>
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend_Admins_Status', ['admin' => $item->id, "status" => 0]) }}">
                                                            <i class="fe fe-edit dropdown-item-icon"></i> Draft
                                                        </a>
                                                    </span>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="dropdown dropstart">
                                                    <button class="btn-icon btn btn-ghost btn-sm rounded-circle" type="button"
                                                        id="adminActionDropdown{{ $item->id }}" data-bs-toggle="dropdown"
                                                        data-bs-offset="-20,20" aria-expanded="false" aria-label="Open {{ $item->name }} actions">
                                                        <i class="fe fe-more-vertical"></i>
                                                    </button>
                                                    <span class="dropdown-menu" aria-labelledby="adminActionDropdown{{ $item->id }}"
                                                        style="">
                                                        <span class="dropdown-header">Settings</span>
                                                        <a class="dropdown-item"
                                                            href="{{ route('backend_Admins_Edit', $item->id) }}">
                                                            <i class="fe fe-edit dropdown-item-icon"></i> Edit
                                                        </a>

                                                        <a class="dropdown-item"
                                                            href="{{ route('backend_Admins_Destory', $item->id) }}"
                                                            onclick="return confirm('Are you sure you want to delete {{ $item->name }}?')">
                                                            <i class="fe fe-trash dropdown-item-icon"></i>
                                                            Delete
                                                        </a>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="py-4 text-center text-muted">
                                                No admin accounts match the current view.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $admins->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
