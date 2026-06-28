@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Payment Policy</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('Website_PaymentPolicy_Index') }}">
                                        Payment Policy</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('Website_PaymentPolicy_Index') }}" class="btn btn-outline-secondary">
                            Back to Payment Policy
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('Website_PaymentPolicy_Update', $privacyPolicy->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-12 col-lg-12  col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Payment Policy InFo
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
                                            selector: 'textarea',
                                            plugins: 'table lists link',
                                            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | table | link',
                                        });

                                        function submitForm() {
                                            var editorContent = tinymce.get('myTextarea').getContent();
                                            // Send 'editorContent' to your server using AJAX or form submission
                                            alert('Content to be submitted:\n\n' + editorContent);
                                        }
                                    </script>
                                    <textarea name="description" value="" class="form-control" id="description" rows="30"
                                        placeholder="Write a Description">{{ old('description') ?? $privacyPolicy->description }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- card body -->
                        {{-- <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        privacyPolicy Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" id="image">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        privacyPolicy Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $privacyPolicy->title }}"
                                        class="form-control" id="title">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        privacyPolicy Video url <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="video_url"
                                        value="{{ old('video_url') ?? $privacyPolicy->video_url }}" class="form-control"
                                        id="video_url">
                                </div>

                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="website_url">
                                        privacyPolicy Website url <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="website_url"
                                        value="{{ old('website_url') ?? $privacyPolicy->website_url }}" class="form-control"
                                        id="website_url">
                                </div>

                            </div>

                        </div> --}}
                    </div>

                    <!-- List group -->
                    <div class="d-flex justify-content-end">
                        <!-- buttons -->
                        <a href="#" class="btn btn-outline-primary me-2">Cancel</a>
                        <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                        <button class="btn btn-primary" type="submit">Publish</button>
                    </div>

                </div>
            </div>
        </form>
    </section>
@endsection
