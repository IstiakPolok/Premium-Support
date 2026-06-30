@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update SEO</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Seo_Index') }}">SEO</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update SEO
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Seo_Index') }}" class="btn btn-outline-secondary">
                            Back to All SEO
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Seo_Update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4 card">
                <div class="card-header">
                    <h4 class="m-0">SEO Overview</h4>
                </div>
                <!-- card body -->
                <div class="card-body">

                    <!-- row -->
                    <div class="row gx-3">

                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="image">
                                Image <span class="text-danger">*</span>
                            </label>
                            <input type="file" name="image" class="form-control" id="image">
                        </div>


                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="title">
                                SEO Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') ?? $seo->title }}"
                                class="form-control" placeholder="" id="title">
                        </div>


                        <div class="mb-3 col-md-12">
                            <label for="description" class="form-label">SEO Description <small
                                    class="text-muted">(Optional)</small></label>
                            <textarea name="description" value="" class="form-control" id="description" rows="5"
                                placeholder="Write a Description">{{ old('description') ?? $seo->description }}</textarea>
                        </div>


                        <div class="mb-3 col-md-12">
                            <label for="Keywords" class="form-label">SEO Keywords <small
                                    class="text-muted">(Optional)</small></label>
                            <textarea name="keywords" value="" class="form-control" id="Keywords" rows="7" placeholder="">{{ old('Keywords') ?? $seo->keywords }}</textarea>
                        </div>


                        <!-- Card Header -->
                        <div class="mb-3 col-md-12">
                            <!-- input -->
                            <img src="{{ asset('/media/about') . '/' . $seo->image }}" alt="{{ $seo->title ?? 'PSFM SEO image preview' }}"
                                class="rounded img-fluid" style="height: 100px">
                        </div>


                    </div>
                </div>
            </div>

            <!-- List group -->
            <div class="d-flex justify-content-end mb-5 pb-5">
                <!-- buttons -->
                <a href="{{ route('backend_Seo_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                <button class="btn btn-primary" type="submit">Publish</button>
            </div>
        </form>
    </section>
@endsection
