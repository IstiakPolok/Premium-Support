@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update New Admin</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Admins_Index') }}">Admin</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update New
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Admins_Index') }}" class="btn btn-outline-secondary">
                            Back to All Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Admins_Update', $admin->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Admin Details
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="name">
                                        Admin Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name') ?? $admin->name }}"
                                        class="form-control" placeholder="" id="name">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="username">
                                        Admin Username <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="username" value="{{ old('username') ?? $admin->username }}"
                                        class="form-control" placeholder="" id="username">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="type">
                                        Admin Type <span class="text-danger">*</span>
                                    </label>
                                    <select name="type" class="form-select" id="type">
                                        <option @if ($admin->type == 'admin') selected @endif value="admin">
                                            Admin
                                        </option>
                                        <option @if ($admin->type == 'limited') selected @endif value="limited">
                                            Limited Admin
                                        </option>
                                        @if (in_array($admin->type, ['editor', 'superadmin', 'visitor'], true))
                                            <option selected value="{{ $admin->type }}">
                                                Legacy {{ ucfirst($admin->type) }}
                                            </option>
                                        @endif
                                    </select>
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="email">
                                        Admin Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="email" value="{{ old('email') ?? $admin->email }}"
                                        class="form-control" placeholder="" id="email">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-lg-6">
                                    <label for="mobile" class="form-label">Admin Mobile Number</label>
                                    <div class="input-group">
                                        {{-- <span class="input-group-text" id="phoneCodeDisplay">{{ $admin->phonecode }}</span> --}}
                                        {{-- <input name="phonecode" type="hidden" value="{{ $admin->phonecode }}"> --}}
                                        <input type="text" id="mobile" class="form-control" name="mobile"
                                            placeholder="" value="{{ $admin->mobile }}" required="">
                                    </div>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="password">
                                        Admin Password <span class="text-muted">(optional)</span>
                                    </label>
                                    <input type="text" name="password"
                                        value="{{ old('password') }}" class="form-control"
                                        placeholder="" id="password">
                                    <div class="form-text">Leave blank to keep current password.</div>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="avatar">
                                        Admin Avatar <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="avatar" class="form-control" placeholder="" id="avatar">
                                </div>
                            </div>

                        </div>
                    </div>
                    @include('backend.admins.partials.permissions', [
                        'admin' => $admin,
                        'permissionGroups' => $permissionGroups,
                        'rolePresets' => $rolePresets,
                    ])
                </div>

                <div class="col-xl-3 col-lg-4 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Others InFo
                            </h4>
                        </div>
                        <!-- Card body -->
                        <div class="card-body">
                            <!-- Input -->
                            <img src="{{ asset('/media/admin') . '/' . $admin->avatar }}" alt="{{ ($admin->name ?? 'PSFM admin') . ' profile photo' }}"
                                class="rounded img-fluid">
                        </div>
                    </div>

                    <!-- Card  -->
                    <div class="mb-4 card">
                        <!-- Card body -->
                        <div class="card-body">
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    Admin Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old("status", $admin["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old("status", $admin["status"]) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="0" {{ old("status", $admin["status"]) == 0 ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="">
                        <!-- List group -->
                        <div class="d-flex justify-content-end">
                            <!-- buttons -->
                            <a href="{{ route('backend_Admins_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Update Admin</button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>
@endsection
