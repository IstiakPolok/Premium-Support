@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Service</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Services_Index') }}">Service</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Services_Index') }}" class="btn btn-outline-secondary">
                            Back to All Service
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Services_Update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Service Overview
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
                                    <input type="text" name="title" value="{{ old('title') ?? $service->title }}"
                                        class="form-control" placeholder="Enter Service Title" id="title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        Video URL <span class="text-danger">*</span>
                                    </label>
                                    <input type="url" name="video_url"
                                        value="{{ old('video_url') ?? $service->video_url }}" class="form-control"
                                        placeholder="URL" id="video_url">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Sort Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="sort_description" id="" cols="" rows="4" class="form-control">{{ old('sort_description') ?? $service->sort_description }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Image
                                    </label>
                                    @if ($service->image && file_exists(base_path('media/service/' . $service->image)))
                                        <div class="mb-2">
                                            <img src="{{ asset('/media/service/' . $service->image) }}" alt="{{ $service->title }}" class="rounded border" style="width: 220px; height: 140px; object-fit: cover;">
                                        </div>
                                    @else
                                        <div class="mb-2 small text-muted">No service image found. Upload a replacement image to fix the public card.</div>
                                    @endif
                                    <input type="file" name="image" class="form-control"
                                        placeholder="Enter Service Image" id="image" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                                    <small class="text-muted">Existing image is kept if no new image is uploaded.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                <label for="description" class="">
                                    Description <span class="text-danger">*</span>
                                </label>
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <div class="col-md-12">
                                    <script src="{{ asset('backend') }}/assets/js/no-api-key5.10.7-133_tinymce.min.js"></script>
                                    <script>
                                        tinymce.init({
                                            selector: '.textarea',
                                            plugins: 'table lists link',
                                            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | table | link',
                                        });

                                        function submitForm() {
                                            var editorContent = tinymce.get('myTextarea').getContent();
                                            // Send 'editorContent' to your server using AJAX or form submission
                                            alert('Content to be submitted:\n\n' + editorContent);
                                        }
                                    </script>
                                    <textarea name="description" value="" class="form-control textarea" id="description" rows="20"
                                        placeholder="Write a Description">{{ old('description') ?? $service->description }}</textarea>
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
                                        value="{{ old('meta_title') ?? $service->meta_title }}" class="form-control"
                                        placeholder="" id="meta_title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords">
                                        Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords" value="" class="form-control" id="meta_keywords" rows="3">{{ old('meta_keywords') ?? $service->meta_keywords }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description">
                                        Meta Description
                                    </label>
                                    <textarea name="meta_description" value="" class="form-control" id="meta_description" rows="3">{{ old('meta_description') ?? $service->meta_description }}</textarea>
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
                            @if ($service->image && file_exists(base_path('media/service/' . $service->image)))
                                <img src="{{ asset('/media/service') . '/' . $service->image }}" alt="{{ $service->title }}"
                                    class="rounded img-fluid">
                            @else
                                <div class="p-3 text-center border rounded text-muted">No image available</div>
                            @endif
                        </div>
                    </div>
                    <!-- Card  -->
                    <div class="mb-4 card">
                        <!-- Card Header -->
                        <div class="card-header">
                            <!-- input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="categories">
                                    Categories <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="categories"
                                    value="{{ old('categories') ?? $service->categories }}" class="form-control"
                                    placeholder="Enter Categories" id="categories">
                            </div>
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option @if ($service->status == 1) selected @endif value="1">
                                        Active
                                    </option>
                                    <option @if ($service->status == 2) selected @endif value="2">
                                        Pending
                                    </option>
                                    <option @if ($service->status == 3) selected @endif value="3">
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
                            <a href="{{ route('backend_Services_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </section>
@endsection
