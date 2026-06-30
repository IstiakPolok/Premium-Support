@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Review</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Review_Index') }}">Review</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Review_Index') }}" class="btn btn-outline-secondary">
                            Back to All Review
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Review_Update', $review->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Review Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        Review Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $review->title }}"
                                        class="form-control" placeholder="Enter Review Title" id="title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        Video URL
                                    </label>
                                    <input type="text" name="video_url"
                                        value="{{ old('video_url') ?? $review->video_url }}" class="form-control"
                                        placeholder="URL" id="video_url">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="sort_description">
                                        Review Description
                                    </label>
                                    <textarea name="sort_description" value="" class="form-control" id="sort_description" rows="3">{{ old('sort_description') ?? $review->sort_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="categories">
                                        Company / Project Label
                                    </label>
                                    <select name="categories" class="form-select text-dark" id="categories">
                                        <option value="">Select Label</option>
                                        @foreach (config('psfm.review_categories', []) as $value => $label)
                                            <option value="{{ $label }}" {{ old('categories', $review->categories) === $label ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">This label appears in the homepage client feedback slider.</small>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Review Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" placeholder="Enter review Image"
                                        id="image">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Meta Section
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_title">
                                        Meta Title
                                    </label>
                                    <input type="text" name="meta_title"
                                        value="{{ old('meta_title') ?? $review->meta_title }}" class="form-control"
                                        placeholder="" id="meta_title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords">
                                        Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords" value="" class="form-control" id="meta_keywords" rows="3">{{ old('meta_keywords') ?? $review->meta_keywords }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description">
                                        Meta Description
                                    </label>
                                    <textarea name="meta_description" value="" class="form-control" id="meta_description" rows="3">{{ old('meta_description') ?? $review->meta_description }}</textarea>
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
                                Others Info
                            </h4>
                        </div>
                        <!-- Card Header -->
                        <div class="card-body">
                            <!-- input -->
                            <img src="{{ asset('/media/review') . '/' . $review->image }}" alt="{{ $review->title ?? 'PSFM review image preview' }}"
                                class="rounded img-fluid">
                        </div>
                    </div>
                    <!-- Card  -->
                    <div class="mb-4 card">
                        <!-- Card Header -->
                        <div class="card-header">
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    Review Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old("status", $review["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old("status", $review["status"]) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="0" {{ old("status", $review["status"]) == 0 ? 'selected' : '' }}>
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
                            <a href="{{ route('backend_Review_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
