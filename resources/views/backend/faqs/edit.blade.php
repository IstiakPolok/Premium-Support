@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Faqs</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Faq_Index') }}">Faqs</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Faq_Index') }}" class="btn btn-outline-secondary">
                            Back to All Faqs
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Faq_Update', $faq->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Faq Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        Faq Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $faq->title }}"
                                        class="form-control" placeholder="Enter Faq Title" id="title">
                                </div>
                                <!-- input -->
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
                                    <label for="description" class="">
                                        Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="description" value="" class="form-control textarea" id="description" rows="20"
                                        placeholder="Write a Description">{{ old('description') ?? $faq->description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12 mt-3">
                                    <label class="form-label" for="title_ar">
                                        Arabic Title
                                    </label>
                                    <input type="text" name="title_ar" value="{{ old('title_ar') ?? $faq->title_ar }}"
                                        class="form-control text-end" dir="rtl" placeholder="عنوان السؤال باللغة العربية" id="title_ar">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label" for="description_ar">
                                        Arabic Description
                                    </label>
                                    <textarea name="description_ar" class="form-control text-end" dir="rtl" id="description_ar" rows="8"
                                        placeholder="اكتب الإجابة باللغة العربية">{{ old('description_ar') ?? $faq->description_ar }}</textarea>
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
                                        value="{{ old('meta_title') ?? $faq->meta_title }}" class="form-control"
                                        placeholder="" id="meta_title">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords">
                                        Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords" value="" class="form-control" id="meta_keywords" rows="3">{{ old('meta_keywords') ?? $faq->meta_keywords }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description">
                                        Meta Description
                                    </label>
                                    <textarea name="meta_description" value="" class="form-control" id="meta_description" rows="3">{{ old('meta_description') ?? $faq->meta_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_title_ar">
                                        Arabic Meta Title
                                    </label>
                                    <input type="text" name="meta_title_ar"
                                        value="{{ old('meta_title_ar') ?? $faq->meta_title_ar }}" class="form-control text-end"
                                        dir="rtl" id="meta_title_ar">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords_ar">
                                        Arabic Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords_ar" class="form-control text-end" dir="rtl" id="meta_keywords_ar" rows="3">{{ old('meta_keywords_ar') ?? $faq->meta_keywords_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description_ar">
                                        Arabic Meta Description
                                    </label>
                                    <textarea name="meta_description_ar" class="form-control text-end" dir="rtl" id="meta_description_ar" rows="3">{{ old('meta_description_ar') ?? $faq->meta_description_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="review_notes">
                                        Internal Review Notes
                                    </label>
                                    <textarea name="review_notes" class="form-control" id="review_notes" rows="3">{{ old('review_notes') ?? $faq->review_notes }}</textarea>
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
                        <div class="card-body">
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    Faq Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="1" {{ old("status", $faq["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="2" {{ old("status", $faq["status"]) == 2 ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="0" {{ old("status", $faq["status"]) == 0 ? 'selected' : '' }}>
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
                            <a href="{{ route('backend_Faq_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
