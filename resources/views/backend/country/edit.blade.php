@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update country</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Country_Index') }}">country</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Country
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Country_Index') }}" class="btn btn-outline-secondary">
                            Back to All country
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Country_Update', $country->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Country Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- Country Title Input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="country_name">
                                        <i class="fa-solid fa-earth-americas me-2"></i> Country Title <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="country_name"
                                        value="{{ old('country_name') ?? $country->country_name }}" class="form-control"
                                        placeholder="Enter" id="country_name">
                                </div>

                                <!-- Country Code Input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="short_name">
                                        <i class="fa-solid fa-code me-2"></i> Country Code <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="short_name"
                                        value="{{ old('short_name') ?? $country->short_name }}" class="form-control"
                                        placeholder="Enter" id="short_name">
                                </div>

                                <!-- Country Flag Input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="flag">
                                        <i class="fa-solid fa-flag me-2"></i> Country Flag <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="flag" value="{{ old('flag') ?? $country->flag }}"
                                        class="form-control" placeholder="Enter" id="flag">
                                </div>

                                <!-- Country Phone Code Input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="phonecode">
                                        <i class="fa-solid fa-phone me-2"></i> Country Phone Code <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="phonecode"
                                        value="{{ old('phonecode') ?? $country->phonecode }}" class="form-control"
                                        placeholder="Enter" id="phonecode">
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mt-4 mb-4 card mt-lg-0">
                        <!-- Card Header -->
                        <div class="card-header d-lg-flex">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Others Info
                            </h4>
                        </div>

                        <!-- Card Header -->
                        <div class="card-header">
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    Country Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old('status', $country['status']) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old('status', $country['status']) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="3" {{ old('status', $country['status']) == 0 ? 'selected' : '' }}>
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
                            <a href="{{ route('backend_Country_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>
@endsection
