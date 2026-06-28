@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Tax </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Tax_Index') }}" class="btn btn-outline-secondary">
                            Back to Tax
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Tax_Update', $tax->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Tax InFo
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $tax->title }}"
                                        class="form-control" id="title">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="percentage">
                                        Percentage %<span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="percentage"
                                        value="{{ old('percentage') ?? $tax->percentage }}" class="form-control"
                                        id="percentage">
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
                                <label class="form-label" for="status">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select" id="status">
                                    <option @if ($tax->status == '1') selected @endif value="1">
                                        Active
                                    </option>
                                    <option @if ($tax->status == '2') selected @endif value="2">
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
                            <a href="{{ route('backend_Tax_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
