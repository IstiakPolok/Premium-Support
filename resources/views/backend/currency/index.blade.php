@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Currency </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Currency_Index') }}">Currency </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Currency_Index') }}" class="btn btn-outline-secondary">
                            Back to Currency
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Currency_Update', $currency->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Currency InFo
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="currency_name">
                                        Currency Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="currency_name"
                                        value="{{ old('currency_name') ?? $currency->currency_name }}" class="form-control"
                                        id="currency_name">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="currency_icon">
                                        Currency Icon <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="currency_icon"
                                        value="{{ old('currency_icon') ?? $currency->currency_icon }}" class="form-control"
                                        id="currency_icon">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="currency_position">
                                        Currency Position <span class="text-danger">*</span>
                                    </label>

                                    <select name="currency_position" id="currency_position" class="form-select">
                                        <option @if ($currency->currency_position == 'Left') selected @endif value="Left">
                                            Left
                                        </option>
                                        <option @if ($currency->currency_position == 'Right') selected @endif value="Right">
                                            Right
                                        </option>
                                    </select>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>
                <div class="col-xl-3 col-lg-4 col-md-12 col-12">
                    <!-- Card  -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Others InFo
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="currency_status">
                                    Currency Status <span class="text-danger">*</span>
                                </label>
                                <select name="currency_status" class="form-select" id="currency_status">
                                    <option @if ($currency->currency_status == '1') selected @endif value="1">
                                        Active
                                    </option>
                                    <option @if ($currency->currency_status == '2') selected @endif value="2">
                                        Pending
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="">
                        <!-- List group -->
                        <div class="d-flex justify-content-end">
                            <!-- buttons -->
                            <a href="{{ route('backend_Currency_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
