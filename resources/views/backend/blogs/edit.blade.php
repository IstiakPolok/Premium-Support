@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Blogs</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Blogs_Index') }}">Blogs</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Blogs_Index') }}" class="btn btn-outline-secondary">
                            Back to All Blogs
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Blogs_Update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <!-- Card -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Blog Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title">
                                        Blog Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title') ?? $blog->title }}"
                                        class="form-control" placeholder="Enter Blog Title" id="title">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="title_ar">
                                        Arabic Blog Title
                                    </label>
                                    <input type="text" name="title_ar" value="{{ old('title_ar') ?? $blog->title_ar }}"
                                        class="form-control" placeholder="Enter Arabic Blog Title" id="title_ar" dir="rtl">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="video_url">
                                        Video URL
                                    </label>
                                    <input type="text" name="video_url"
                                        value="{{ old('video_url') ?? $blog->video_url }}" class="form-control"
                                        placeholder="URL" id="video_url">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="sort_description">
                                        Short Description
                                    </label>
                                    <textarea name="sort_description" value="" class="form-control" id="sort_description" rows="3">{{ old('sort_description') ?? $blog->sort_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="sort_description_ar">
                                        Arabic Short Description
                                    </label>
                                    <textarea name="sort_description_ar" value="" class="form-control" id="sort_description_ar" rows="3" dir="rtl">{{ old('sort_description_ar') ?? $blog->sort_description_ar }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        Blog Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" placeholder="Enter Blog Image"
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
                                        placeholder="Write a Description">{{ old('description') ?? $blog->description }}</textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mb-4 card">
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                <label for="description_ar" class="">
                                    Arabic Description
                                </label>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-md-12">
                                    <textarea name="description_ar" value="" class="form-control textarea" id="description_ar" rows="20"
                                        placeholder="Write Arabic Description" dir="rtl">{{ old('description_ar') ?? $blog->description_ar }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Meta Section
                            </h4>
                            <button type="button" class="btn btn-sm btn-outline-success js-blog-auto-seo-fill">
                                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Auto SEO Fill
                            </button>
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
                                        value="{{ old('meta_title') ?? $blog->meta_title }}" class="form-control"
                                        placeholder="" id="meta_title">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_title_ar">
                                        Arabic Meta Title
                                    </label>
                                    <input type="text" name="meta_title_ar"
                                        value="{{ old('meta_title_ar') ?? $blog->meta_title_ar }}" class="form-control"
                                        placeholder="" id="meta_title_ar" dir="rtl">
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords">
                                        Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords" value="" class="form-control" id="meta_keywords" rows="3">{{ old('meta_keywords') ?? $blog->meta_keywords }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_keywords_ar">
                                        Arabic Meta Keywords
                                    </label>
                                    <textarea name="meta_keywords_ar" value="" class="form-control" id="meta_keywords_ar" rows="3" dir="rtl">{{ old('meta_keywords_ar') ?? $blog->meta_keywords_ar }}</textarea>
                                </div>
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description">
                                        Meta Description
                                    </label>
                                    <textarea name="meta_description" value="" class="form-control" id="meta_description" rows="3">{{ old('meta_description') ?? $blog->meta_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_description_ar">
                                        Arabic Meta Description
                                    </label>
                                    <textarea name="meta_description_ar" value="" class="form-control" id="meta_description_ar" rows="3" dir="rtl">{{ old('meta_description_ar') ?? $blog->meta_description_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="focus_keyword">Focus Keyword</label>
                                    <input type="text" name="focus_keyword" value="{{ old('focus_keyword') ?? $blog->focus_keyword }}" class="form-control" id="focus_keyword">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="seo_score">SEO Score</label>
                                    <input type="number" min="0" max="100" name="seo_score" value="{{ old('seo_score') ?? $blog->seo_score }}" class="form-control" id="seo_score">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="secondary_keywords">Secondary Keywords</label>
                                    <textarea name="secondary_keywords" class="form-control" id="secondary_keywords" rows="2">{{ old('secondary_keywords') ?? $blog->secondary_keywords }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="language_mode">SEO Language Mode</label>
                                    <select name="language_mode" class="form-select text-dark" id="language_mode">
                                        @foreach (\App\Models\SeoAutomationSetting::languageModes() as $mode => $label)
                                            <option value="{{ $mode }}" {{ old('language_mode', $blog->language_mode ?: 'en') === $mode ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="h1">English H1</label>
                                    <input type="text" name="h1" value="{{ old('h1') ?? $blog->h1 }}" class="form-control" id="h1">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="h1_ar">Arabic H1</label>
                                    <input type="text" name="h1_ar" value="{{ old('h1_ar') ?? $blog->h1_ar }}" class="form-control text-end" id="h1_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="slug_ar">Arabic Slug</label>
                                    <input type="text" name="slug_ar" value="{{ old('slug_ar') ?? $blog->slug_ar }}" class="form-control text-end" id="slug_ar" dir="rtl">
                                    <div class="form-text">Used only for new bilingual Arabic URLs. Leave blank to keep the existing query-string Arabic fallback.</div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="focus_keyword_ar">Arabic Focus Keyword</label>
                                    <input type="text" name="focus_keyword_ar" value="{{ old('focus_keyword_ar') ?? $blog->focus_keyword_ar }}" class="form-control text-end" id="focus_keyword_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="seo_score_en">English SEO Score</label>
                                    <input type="number" min="0" max="100" name="seo_score_en" value="{{ old('seo_score_en') ?? $blog->seo_score_en }}" class="form-control" id="seo_score_en">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="secondary_keywords_ar">Arabic Secondary Keywords</label>
                                    <textarea name="secondary_keywords_ar" class="form-control text-end" id="secondary_keywords_ar" rows="2" dir="rtl">{{ old('secondary_keywords_ar') ?? $blog->secondary_keywords_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="image_alt_ar">Arabic Featured Image Alt Text</label>
                                    <input type="text" name="image_alt_ar" value="{{ old('image_alt_ar') ?? $blog->image_alt_ar }}" class="form-control text-end" id="image_alt_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="seo_score_ar">Arabic SEO Score</label>
                                    <input type="number" min="0" max="100" name="seo_score_ar" value="{{ old('seo_score_ar') ?? $blog->seo_score_ar }}" class="form-control" id="seo_score_ar">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="canonical_url_ar">Arabic Canonical URL</label>
                                    <input type="url" name="canonical_url_ar" value="{{ old('canonical_url_ar') ?? $blog->canonical_url_ar }}" class="form-control" id="canonical_url_ar">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image_alt">Featured Image Alt Text</label>
                                    <input type="text" name="image_alt" value="{{ old('image_alt') ?? $blog->image_alt }}" class="form-control" id="image_alt">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="canonical_url">Canonical URL</label>
                                    <input type="url" name="canonical_url" value="{{ old('canonical_url') ?? $blog->canonical_url }}" class="form-control" id="canonical_url">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="meta_robots">Robots</label>
                                    <select name="meta_robots" class="form-select text-dark" id="meta_robots">
                                        <option value="index,follow" {{ old('meta_robots', $blog->meta_robots ?: 'index,follow') === 'index,follow' ? 'selected' : '' }}>index,follow</option>
                                        <option value="noindex,follow" {{ old('meta_robots', $blog->meta_robots) === 'noindex,follow' ? 'selected' : '' }}>noindex,follow</option>
                                        <option value="noindex,nofollow" {{ old('meta_robots', $blog->meta_robots) === 'noindex,nofollow' ? 'selected' : '' }}>noindex,nofollow</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="og_title">OG Title</label>
                                    <input type="text" name="og_title" value="{{ old('og_title') ?? $blog->og_title }}" class="form-control" id="og_title">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="twitter_title">Twitter Title</label>
                                    <input type="text" name="twitter_title" value="{{ old('twitter_title') ?? $blog->twitter_title }}" class="form-control" id="twitter_title">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="og_description">OG Description</label>
                                    <textarea name="og_description" class="form-control" id="og_description" rows="2">{{ old('og_description') ?? $blog->og_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="twitter_description">Twitter Description</label>
                                    <textarea name="twitter_description" class="form-control" id="twitter_description" rows="2">{{ old('twitter_description') ?? $blog->twitter_description }}</textarea>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="og_title_ar">Arabic OG Title</label>
                                    <input type="text" name="og_title_ar" value="{{ old('og_title_ar') ?? $blog->og_title_ar }}" class="form-control text-end" id="og_title_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="twitter_title_ar">Arabic Twitter Title</label>
                                    <input type="text" name="twitter_title_ar" value="{{ old('twitter_title_ar') ?? $blog->twitter_title_ar }}" class="form-control text-end" id="twitter_title_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="og_description_ar">Arabic OG Description</label>
                                    <textarea name="og_description_ar" class="form-control text-end" id="og_description_ar" rows="2" dir="rtl">{{ old('og_description_ar') ?? $blog->og_description_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="twitter_description_ar">Arabic Twitter Description</label>
                                    <textarea name="twitter_description_ar" class="form-control text-end" id="twitter_description_ar" rows="2" dir="rtl">{{ old('twitter_description_ar') ?? $blog->twitter_description_ar }}</textarea>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="og_image">OG Image Filename</label>
                                    <input type="text" name="og_image" value="{{ old('og_image') ?? $blog->og_image }}" class="form-control" id="og_image">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="twitter_image">Twitter Image Filename</label>
                                    <input type="text" name="twitter_image" value="{{ old('twitter_image') ?? $blog->twitter_image }}" class="form-control" id="twitter_image">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="schema_json">Schema JSON-LD</label>
                                    <textarea name="schema_json" class="form-control" id="schema_json" rows="4">{{ old('schema_json') ?? $blog->schema_json }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="schema_json_ar">Arabic Schema JSON-LD</label>
                                    <textarea name="schema_json_ar" class="form-control text-end" id="schema_json_ar" rows="4" dir="rtl">{{ old('schema_json_ar') ?? $blog->schema_json_ar }}</textarea>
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
                            <img src="{{ asset('/media/blog') . '/' . $blog->image }}" alt="{{ $blog->title ?? 'PSFM blog image preview' }}"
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
                                    Blog Categories <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="categories"
                                    value="{{ old('categories') ?? $blog->categories }}" class="form-control"
                                    placeholder="Enter Categories" id="categories">
                            </div>
                            <!-- Input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status_class">
                                    Blog Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select text-dark" id="status_class">
                                    <option value="0" {{ old("status", $blog["status"]) == 0 ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                    <option value="2" {{ old("status", $blog["status"]) == 2 ? 'selected' : '' }}>
                                        Pending Review
                                    </option>
                                    <option value="1" {{ old("status", $blog["status"]) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>
                                </select>
                                <div class="form-text">The action buttons below control review, schedule, or immediate publishing.</div>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="scheduled_publish_at">
                                    Scheduled Review Date
                                </label>
                                @php
                                    $scheduledValue = old('scheduled_publish_at');
                                    if ($scheduledValue === null && !empty($blog->scheduled_publish_at)) {
                                        $scheduledValue = \Illuminate\Support\Carbon::parse($blog->scheduled_publish_at)->format('Y-m-d\TH:i');
                                    }
                                @endphp
                                <input type="datetime-local" name="scheduled_publish_at"
                                    value="{{ $scheduledValue }}" class="form-control"
                                    id="scheduled_publish_at">
                                <div class="form-text">Required only for Schedule Publish. Scheduled posts publish through Laravel scheduler after the selected date.</div>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="schedule_note">
                                    Schedule / Review Note
                                </label>
                                <textarea name="schedule_note" class="form-control" id="schedule_note" rows="3">{{ old('schedule_note') ?? $blog->schedule_note }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="">
                        <!-- List group -->
                        <div class="d-flex flex-wrap justify-content-end gap-2">
                            <!-- buttons -->
                            <a href="{{ route('backend_Blogs_Index') }}" class="btn btn-outline-primary">Cancel</a>
                            <button class="btn btn-outline-danger" type="reset">Reset</button>
                            <button class="btn btn-outline-warning" type="submit" name="blog_submit_action" value="review">
                                Save for Review
                            </button>
                            <button class="btn btn-outline-info" type="submit" name="blog_submit_action" value="schedule_publish"
                                onclick="return confirm('Schedule this blog for future publishing? A scheduled date is required and media checks still apply before it goes live.')">
                                Schedule Publish
                            </button>
                            <button class="btn btn-success" type="submit" name="blog_submit_action" value="publish_now"
                                onclick="return confirm('Publish this blog now? This will make it Active, clear the schedule date, and enable index,follow if media checks pass.')">
                                Publish Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
    @include('backend.blogs._auto_seo_fill')
@endsection
