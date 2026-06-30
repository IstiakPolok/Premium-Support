@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update User</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Users_Index') }}">User</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update User
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Users_Index') }}" class="btn btn-outline-secondary">
                            Back to All User
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Users_Update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="name">
                                        Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name') ?? $user->name }}"
                                        class="form-control" placeholder="" id="name">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="username">
                                        Username
                                    </label>
                                    <input type="text" name="username" value="{{ old('username') ?? $user->username }}"
                                        class="form-control" placeholder="" id="username">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="email">
                                        User Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="email" value="{{ old('email') ?? $user->email }}"
                                        class="form-control" placeholder="" id="email">
                                </div>
                                <div class="mb-3 col-lg-6">
                                    <label for="countrySelect" class="form-label">Country</label>
                                    <select name="country" class="form-select" id="countrySelect">
                                        <option disabled value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->country_name }}"
                                                @if ($user->country == $country->country_name) selected @endif
                                                data-phonecode="{{ $country->phonecode }}">
                                                {{ $country->country_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-lg-6">
                                    <label for="mobile" class="form-label">Phone Number</label>
                                    <input name="phonecode" type="hidden" value="{{ $user->phonecode }}">
                                    <input type="text" id="mobile" class="form-control" name="number" placeholder="+966 5X XXX XXXX"
                                        value="{{ $user->number }}" required="">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="password">
                                        User password <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="password"
                                        value="{{ old('password') }}" class="form-control"
                                        placeholder="Leave blank to keep current password" id="password">
                                    <small class="text-muted">Leave blank unless you need to reset this user's password.</small>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="avatar">
                                        User Avatar <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="avatar" class="form-control" placeholder="" id="avatar">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mb-4 card">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-id-card-clip me-2"></i>
                                Portal & ERP Access
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="portal_type">Account Type</label>
                                    <select name="portal_type" class="form-select" id="portal_type">
                                        @foreach (['customer' => 'Customer / Enquiry', 'employee' => 'Employee Self-Service Portal', 'client' => 'Client Service Portal', 'vendor' => 'Supplier Portal / Vendor Management Portal'] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('portal_type', $user->portal_type ?: 'customer') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="preferred_locale">Preferred Language</label>
                                    <select name="preferred_locale" class="form-select" id="preferred_locale">
                                        <option value="en" @selected(old('preferred_locale', $user->preferred_locale ?: 'en') === 'en')>English</option>
                                        <option value="ar" @selected(old('preferred_locale', $user->preferred_locale) === 'ar')>Arabic</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="psfm_employee_id">Linked Employee</label>
                                    <select name="psfm_employee_id" class="form-select" id="psfm_employee_id">
                                        <option value="">Not linked</option>
                                        @foreach (($portalOptions['employees'] ?? collect()) as $employee)
                                            <option value="{{ $employee->id }}" @selected(old('psfm_employee_id', $user->psfm_employee_id) == $employee->id)>
                                                {{ $employee->employee_id }} - {{ $employee->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="psfm_erp_client_id">Linked Client</label>
                                    <select name="psfm_erp_client_id" class="form-select" id="psfm_erp_client_id">
                                        <option value="">Not linked</option>
                                        @foreach (($portalOptions['clients'] ?? collect()) as $client)
                                            <option value="{{ $client->id }}" @selected(old('psfm_erp_client_id', $user->psfm_erp_client_id) == $client->id)>
                                                {{ $client->client_code }} - {{ $client->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="psfm_vendor_id">Linked Vendor</label>
                                    <select name="psfm_vendor_id" class="form-select" id="psfm_vendor_id">
                                        <option value="">Not linked</option>
                                        @foreach (($portalOptions['vendors'] ?? collect()) as $vendor)
                                            <option value="{{ $vendor->id }}" @selected(old('psfm_vendor_id', $user->psfm_vendor_id) == $vendor->id)>
                                                {{ $vendor->vendor_code }} - {{ $vendor->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="department">Department</label>
                                    <input type="text" name="department" value="{{ old('department', $user->department) }}" class="form-control" id="department">
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="designation">Designation</label>
                                    <input type="text" name="designation" value="{{ old('designation', $user->designation) }}" class="form-control" id="designation">
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="company_name">Company Name</label>
                                    <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="form-control" id="company_name">
                                </div>
                            </div>
                            <div class="alert alert-light border mb-0">
                                Portal access is additive and does not change public website routes or existing ERP records.
                            </div>
                            <div class="row gx-3 mt-3">
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="force_password_reset" value="1" id="force_password_reset" @checked(old('force_password_reset', $user->force_password_reset ?? false))>
                                        <label class="form-check-label fw-semibold" for="force_password_reset">Require first-login password reset</label>
                                    </div>
                                    <small class="text-muted">Useful after a portal invite or admin password reset.</small>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="two_factor_enabled" value="1" id="two_factor_enabled" @checked(old('two_factor_enabled', $user->two_factor_enabled ?? false))>
                                        <label class="form-check-label fw-semibold" for="two_factor_enabled">Enable optional email 2FA</label>
                                    </div>
                                    <small class="text-muted">Recommended for HR, admin, and supplier accounts.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Others Info
                            </h4>
                        </div>
                        <!-- Card body -->
                        <div class="card-body">
                            <!-- Input -->
                            <img src="{{ asset('/media/profile') . '/' . $user->avatar }}" alt="{{ ($user->name ?? 'PSFM portal user') . ' profile photo' }}"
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
                                    User Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1"
                                        {{ old("status", $user["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2"
                                        {{ old("status", $user["status"]) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="0"
                                        {{ old("status", $user["status"]) == 0 ? 'selected' : '' }}>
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
                            <a href="{{ route('backend_Users_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>
@endsection
