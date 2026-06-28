@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update About</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('Website_About_Index') }}">About</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update About
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('Website_About_Index') }}" class="btn btn-outline-secondary">
                            Back to About
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('Website_About_Update', $about->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                About Details
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        About Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" id="image">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        About Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $about->title }}"
                                        class="form-control" id="title">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        About Video url <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="video_url"
                                        value="{{ old('video_url') ?? $about->video_url }}" class="form-control"
                                        id="video_url">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="website_url">
                                        About Website url <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="website_url"
                                        value="{{ old('website_url') ?? $about->website_url }}" class="form-control"
                                        id="website_url">
                                </div>

                            </div>

                        </div>
                    </div>
                    <!-- card -->
                    <div class="mb-10 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Description
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <textarea type="text" name="description" class="form-control textarea-box" id="description" rows="30">{{ old('description') ?? $about->description }}</textarea>
                            <script src="{{ asset('backend') }}/assets/js/no-api-key5.10.7-133_tinymce.min.js"></script>
                            <script>
                                tinymce.init({
                                    selector: '.textarea-box',
                                    plugins: 'table lists link image code',
                                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | table | link image | code',
                                    menubar: false,
                                    image_uploadtab: true,
                                    images_upload_url: '/upload-image', // Change this to your actual upload handler
                                    automatic_uploads: true,
                                    file_picker_types: 'image',
                                    file_picker_callback: function(cb, value, meta) {
                                        var input = document.createElement('input');
                                        input.setAttribute('type', 'file');
                                        input.setAttribute('accept', 'image/*');
                                        input.onchange = function() {
                                            var file = this.files[0];
                                            var reader = new FileReader();
                                            reader.onload = function() {
                                                cb(reader.result, {
                                                    title: file.name
                                                });
                                            };
                                            reader.readAsDataURL(file);
                                        };
                                        input.click();
                                    }
                                });

                                function submitForm() {
                                    var editorContent = tinymce.get('myTextarea').getContent();
                                    alert('Content to be submitted:\n\n' + editorContent);
                                }
                            </script>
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
                        <!-- Card Header -->
                        <div class="card-body">
                            <!-- input -->
                            <img src="{{ asset('/media/about') . '/' . $about->image }}" alt="1"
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
                                    About Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old('status', $about['status']) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old('status', $about['status']) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="3" {{ old('status', $about['status']) == 0 ? 'selected' : '' }}>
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
                            <a href="#" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
