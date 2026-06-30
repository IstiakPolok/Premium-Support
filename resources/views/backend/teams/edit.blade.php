@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Teams</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Teams_Index') }}">Teams</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Team
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Teams_Index') }}" class="btn btn-outline-secondary">
                            Back to All Teams
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Teams_Update', $team->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Team Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="name">
                                        Team name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name') ?? $team->name }}"
                                        class="form-control" placeholder="Enter Team name" id="name">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="type">
                                        Team type <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="type" value="{{ old('type') ?? $team->type }}"
                                        class="form-control" placeholder="Enter Team type" id="type">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        Video URL <span class="text-danger">*</span>
                                    </label>
                                    <input type="url" name="video_url"
                                        value="{{ old('video_url') ?? $team->video_url }}" class="form-control"
                                        placeholder="URL" id="video_url">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Sort Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="sort_description" id="" cols="" rows="4" class="form-control">{{ old('sort_description') ?? $team->sort_description }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Team Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" id="image">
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
                                Description <small class="text-muted">(Optional)</small>
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <div class="col-md-12">
                                    {{-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js"></script> --}}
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
                                    <textarea name="description" value="" class="form-control textarea" id="description" rows="15"
                                        placeholder="Write a Description">{{ old('description') ?? $team->description }}</textarea>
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
                                        value="{{ old('meta_title') ?? $team->meta_title }}" class="form-control"
                                        placeholder="" id="meta_title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords">
                                        Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords" value="" class="form-control" id="meta_keywords" rows="3">
                                        {{ old('meta_keywords') ?? $team->meta_keywords }}
                                    </textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description">
                                        Meta Description
                                    </label>
                                    <textarea name="meta_description" value="" class="form-control" id="meta_description" rows="3">{{ old('meta_description') ?? $team->meta_description }}</textarea>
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
                        <div class="card-body">
                            <!-- input -->
                            <img src="{{ asset('/media/team') . '/' . $team->image }}" alt="{{ ($team->name ?? 'PSFM team member') . ' profile image' }}"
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
                                    Team Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old("status", $team["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old("status", $team["status"]) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="3" {{ old("status", $team["status"]) == 0 ? 'selected' : '' }}>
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
                            <a href="{{ route('backend_Teams_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
