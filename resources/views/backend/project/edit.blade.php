@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Project</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Project_Index') }}">Project</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Project
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Project_Index') }}" class="btn btn-outline-secondary">
                            Back to All Project
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Project_Update', $project->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Project Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        Project Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $project->title }}"
                                        class="form-control" placeholder="Enter project Title" id="title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        Video URL
                                    </label>
                                    <input type="text" name="video_url"
                                        value="{{ old('video_url') ?? $project->video_url }}" class="form-control"
                                        placeholder="URL" id="video_url">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="sort_description">
                                        Sort Description
                                    </label>
                                    <textarea name="sort_description" value="" class="form-control" id="sort_description" rows="3">{{ old('sort_description') ?? $project->sort_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title_ar">
                                        Arabic Project Title
                                    </label>
                                    <input type="text" name="title_ar" value="{{ old('title_ar') ?? $project->title_ar }}"
                                        class="form-control" placeholder="اكتب عنوان المشروع بالعربية" id="title_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="sort_description_ar">
                                        Arabic Short Description
                                    </label>
                                    <textarea name="sort_description_ar" class="form-control" id="sort_description_ar" rows="3" dir="rtl"
                                        placeholder="اكتب وصفاً مختصراً بالعربية">{{ old('sort_description_ar') ?? $project->sort_description_ar }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Project Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" placeholder="Enter project Image"
                                        id="image">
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
                                        placeholder="Write a Description">{{ old('description') ?? $project->description }}</textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mb-4 card">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-language me-2"></i>
                                <label for="description_ar" class="">
                                    Arabic Description
                                </label>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-md-12">
                                    <textarea name="description_ar" class="form-control textarea" id="description_ar" rows="14"
                                        placeholder="اكتب وصف المشروع بالعربية" dir="rtl">{{ old('description_ar') ?? $project->description_ar }}</textarea>
                                    <small class="text-muted">Optional. Used on Arabic public pages when available.</small>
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
                                        value="{{ old('meta_title') ?? $project->meta_title }}" class="form-control"
                                        placeholder="" id="meta_title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords">
                                        Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords" value="" class="form-control" id="meta_keywords" rows="3">{{ old('meta_keywords') ?? $project->meta_keywords }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description">
                                        Meta Description
                                    </label>
                                    <textarea name="meta_description" value="" class="form-control" id="meta_description" rows="3">{{ old('meta_description') ?? $project->meta_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_title_ar">
                                        Arabic Meta Title
                                    </label>
                                    <input type="text" name="meta_title_ar"
                                        value="{{ old('meta_title_ar') ?? $project->meta_title_ar }}" class="form-control"
                                        id="meta_title_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords_ar">
                                        Arabic Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords_ar" class="form-control" id="meta_keywords_ar" rows="3" dir="rtl">{{ old('meta_keywords_ar') ?? $project->meta_keywords_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description_ar">
                                        Arabic Meta Description
                                    </label>
                                    <textarea name="meta_description_ar" class="form-control" id="meta_description_ar" rows="3" dir="rtl">{{ old('meta_description_ar') ?? $project->meta_description_ar }}</textarea>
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
                            <img src="{{ asset('/media/project') . '/' . $project->image }}" alt="{{ $project->title ?? 'PSFM project image preview' }}"
                                class="rounded img-fluid">
                        </div>
                    </div>
                    <!-- Card  -->
                    <div class="mb-4 card">
                        <!-- Card Header -->
                        <div class="card-header">
                            <!-- input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="categories">
                                    project Categories <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="categories"
                                    value="{{ old('categories') ?? $project->categories }}" class="form-control"
                                    placeholder="Enter Categories" id="categories">
                            </div>
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="categories_ar">
                                    Arabic Categories
                                </label>
                                <input type="text" name="categories_ar"
                                    value="{{ old('categories_ar') ?? $project->categories_ar }}" class="form-control"
                                    placeholder="تصنيف المشروع بالعربية" id="categories_ar" dir="rtl">
                            </div>
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    project Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old("status", $project["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old("status", $project["status"]) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="3" {{ old("status", $project["status"]) == 0 ? 'selected' : '' }}>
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
                            <a href="{{ route('backend_Project_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
