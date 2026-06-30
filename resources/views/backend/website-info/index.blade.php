@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <!-- Page header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Website InFo</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Website_Info_Index') }}">
                                        Website InFo</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Update Post
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Website_Info_Update', $websiteinfo->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">

                    <!-- Card Website Info -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Overview
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- Image Input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">
                                        <i class="fa-solid fa-image me-2"></i>
                                        Page Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="image" class="form-control" id="image">
                                </div>

                                <!-- Website Name Input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="website_name">
                                        <i class="fa-solid fa-globe me-2"></i>
                                        Website Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="website_name"
                                        value="{{ old('website_name') ?? ($websiteinfo->website_name ?? null) }}"
                                        class="form-control" id="website_name">
                                </div>

                                <!-- Welcome Message Input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="welcome_message">
                                        <i class="fa-solid fa-handshake me-2"></i>
                                        Welcome Message <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="welcome_message"
                                        value="{{ old('welcome_message') ?? ($websiteinfo->welcome_message ?? null) }}"
                                        class="form-control" id="welcome_message">
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Card Personal Info -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Website Information
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- Number -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="number">
                                        <i class="fa-solid fa-phone me-2"></i>
                                        Number <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="number"
                                        value="{{ old('number') ?? ($websiteinfo->number ?? null) }}" class="form-control"
                                        id="number">
                                </div>

                                <!-- WhatsApp Number -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="wattsup_number">
                                        <i class="fa-brands fa-whatsapp me-2"></i>
                                        WhatsApp Number <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="wattsup_number"
                                        value="{{ old('wattsup_number') ?? ($websiteinfo->wattsup_number ?? null) }}"
                                        class="form-control" id="wattsup_number">
                                </div>

                                <!-- Email -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="email">
                                        <i class="fa-solid fa-envelope me-2"></i>
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="email"
                                        value="{{ old('email') ?? ($websiteinfo->email ?? null) }}" class="form-control"
                                        id="email">
                                </div>

                                <!-- Address -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="address">
                                        <i class="fa-solid fa-map-marker-alt me-2"></i>
                                        Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="address"
                                        value="{{ old('address') ?? ($websiteinfo->address ?? null) }}" class="form-control"
                                        id="address">
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Card Experience Info -->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Experience Information
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- Years of Experience -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="years_of_experience">
                                        <i class="fa-solid fa-clock me-2"></i>
                                        Years Of Experience <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 5, 10, 15
                                        </span>
                                    </label>
                                    <input type="text" name="years_of_experience"
                                        value="{{ old('years_of_experience') ?? ($websiteinfo->years_of_experience ?? null) }}"
                                        class="form-control" id="years_of_experience">
                                </div>

                                <!-- Project Complete -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="project_complete">
                                        <i class="fa-solid fa-tasks me-2"></i>
                                        Project Complete <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 50, 120, 300
                                        </span>
                                    </label>
                                    <input type="text" name="project_complete"
                                        value="{{ old('project_complete') ?? ($websiteinfo->project_complete ?? null) }}"
                                        class="form-control" id="project_complete">
                                </div>

                                <!-- Awards Won -->
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="awards_won">
                                        <i class="fa-solid fa-trophy me-2"></i>
                                        Awards Won <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 3, 7, 12
                                        </span>
                                    </label>
                                    <input type="text" name="awards_won"
                                        value="{{ old('awards_won') ?? ($websiteinfo->awards_won ?? null) }}"
                                        class="form-control" id="awards_won">
                                </div>

                                <!-- Total Client -->
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="total_client">
                                        <i class="fa-solid fa-users me-2"></i>
                                        Total Client <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 50, 200, 500
                                        </span>
                                    </label>
                                    <input type="text" name="total_client"
                                        value="{{ old('total_client') ?? ($websiteinfo->total_client ?? null) }}"
                                        class="form-control" id="total_client">
                                </div>

                                <!-- Happy Client -->
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="happy_client">
                                        <i class="fa-solid fa-smile me-2"></i>
                                        Happy Client <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 45, 190, 480
                                        </span>
                                    </label>
                                    <input type="text" name="happy_client"
                                        value="{{ old('happy_client') ?? ($websiteinfo->happy_client ?? null) }}"
                                        class="form-control" id="happy_client">
                                </div>

                                <!-- Total Themes -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="total_themes">
                                        <i class="fa-solid fa-paintbrush me-2"></i>
                                        Total Themes Target <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 45, 190, 480
                                        </span>
                                    </label>
                                    <input type="text" name="total_themes"
                                        value="{{ old('total_themes') ?? ($websiteinfo->total_themes ?? null) }}"
                                        class="form-control" id="total_themes">
                                </div>

                                <!-- Total Complete Themes -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="total_complete_themes">
                                        <i class="fa-solid fa-check-circle me-2"></i>
                                        Total Complete Themes <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: 45, 190, 480
                                        </span>
                                    </label>
                                    <input type="text" name="total_complete_themes"
                                        value="{{ old('total_complete_themes') ?? ($websiteinfo->total_complete_themes ?? null) }}"
                                        class="form-control" id="total_complete_themes">
                                </div>

                                <!-- Experience Text -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="experience_description">
                                        <i class="fa-solid fa-file-alt me-2"></i>
                                        Experience Text <span class="text-danger">*</span>
                                        <br>
                                        <span style="font-weight: 400; font-size: 0.875rem;">
                                            Example: "I have over 10 years of experience in web development, with over 120
                                            projects successfully completed."
                                        </span>
                                    </label>
                                    <textarea name="experience_description" id="experience_description" class="form-control" cols="30"
                                        rows="5">{{ old('experience_description') ?? ($websiteinfo->experience_description ?? null) }}</textarea>
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Card Social Media-->
                    <div class="mb-4 card">
                        <!-- Card header -->
                        <div class="card-header">
                            <h4 class="mb-0">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Social Media Link
                            </h4>
                        </div>
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- Facebook Message -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="messenger">
                                        <i class="fa-brands fa-facebook-messenger me-2"></i>
                                        Facebook Message <span class="text-danger">*</span> (only page username)
                                    </label>
                                    <input type="text" name="messenger"
                                        value="{{ old('messenger') ?? ($websiteinfo->messenger ?? null) }}"
                                        class="form-control" id="messenger">
                                </div>

                                <!-- Facebook -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="facebook">
                                        <i class="fa-brands fa-facebook me-2"></i>
                                        Facebook
                                    </label>
                                    <input type="url" name="facebook"
                                        value="{{ old('facebook') ?? ($websiteinfo->facebook ?? null) }}"
                                        class="form-control" id="facebook">
                                </div>

                                <!-- Instagram -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="instagram">
                                        <i class="fa-brands fa-instagram me-2"></i>
                                        Instagram
                                    </label>
                                    <input type="url" name="instagram"
                                        value="{{ old('instagram') ?? ($websiteinfo->instagram ?? null) }}"
                                        class="form-control" id="instagram">
                                </div>

                                <!-- Twitter -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="twitter">
                                        <i class="fa-brands fa-twitter me-2"></i>
                                        Twitter
                                    </label>
                                    <input type="url" name="twitter"
                                        value="{{ old('twitter') ?? ($websiteinfo->twitter ?? null) }}"
                                        class="form-control" id="twitter">
                                </div>

                                <!-- LinkedIn -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="linkdin">
                                        <i class="fa-brands fa-linkedin me-2"></i>
                                        LinkedIn
                                    </label>
                                    <input type="url" name="linkdin"
                                        value="{{ old('linkdin') ?? ($websiteinfo->linkdin ?? null) }}"
                                        class="form-control" id="linkdin">
                                </div>

                                <!-- Reddit -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="radit">
                                        <i class="fa-brands fa-reddit me-2"></i>
                                        Reddit
                                    </label>
                                    <input type="url" name="radit"
                                        value="{{ old('radit') ?? ($websiteinfo->radit ?? null) }}" class="form-control"
                                        id="radit">
                                </div>

                                <!-- TikTok -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="tiktok">
                                        <i class="fa-brands fa-tiktok me-2"></i>
                                        TikTok
                                    </label>
                                    <input type="url" name="tiktok"
                                        value="{{ old('tiktok') ?? ($websiteinfo->tiktok ?? null) }}"
                                        class="form-control" id="tiktok">
                                </div>

                                <!-- Pinterest -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="pintarest">
                                        <i class="fa-brands fa-pinterest me-2"></i>
                                        Pinterest
                                    </label>
                                    <input type="url" name="pintarest"
                                        value="{{ old('pintarest') ?? ($websiteinfo->pintarest ?? null) }}"
                                        class="form-control" id="pintarest">
                                </div>

                                <!-- YouTube -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="youtube">
                                        <i class="fa-brands fa-youtube me-2"></i>
                                        YouTube
                                    </label>
                                    <input type="url" name="youtube"
                                        value="{{ old('youtube') ?? ($websiteinfo->youtube ?? null) }}"
                                        class="form-control" id="youtube">
                                </div>

                                <!-- WhatsApp Channel -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="whatsapp_channel">
                                        <i class="fa-brands fa-whatsapp me-2"></i>
                                        WhatsApp Channel URL
                                    </label>
                                    <input type="url" name="whatsapp_channel"
                                        value="{{ old('whatsapp_channel') ?? ($websiteinfo->whatsapp_channel ?? 'https://whatsapp.com/channel/0029Vatgm4G96H4Ybl9BEW2w') }}"
                                        class="form-control @error('whatsapp_channel') is-invalid @enderror"
                                        id="whatsapp_channel"
                                        placeholder="https://whatsapp.com/channel/0029Vatgm4G96H4Ybl9BEW2w">
                                    @error('whatsapp_channel')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Public WhatsApp Channel link shown with footer social icons.</small>
                                </div>

                                <!-- Tumblr -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="tumblr">
                                        <i class="fa-brands fa-tumblr me-2"></i>
                                        Tumblr
                                    </label>
                                    <input type="url" name="tumblr"
                                        value="{{ old('tumblr') ?? ($websiteinfo->tumblr ?? null) }}"
                                        class="form-control" id="tumblr">
                                </div>

                                <!-- Ok Ru -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="ok_ru">
                                        <i class="fa-solid fa-circle-play me-2"></i>
                                        Ok Ru
                                    </label>
                                    <input type="url" name="ok_ru"
                                        value="{{ old('ok_ru') ?? ($websiteinfo->ok_ru ?? null) }}" class="form-control"
                                        id="ok_ru">
                                </div>

                                <!-- Dribbble -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="dribbble">
                                        <i class="fa-brands fa-dribbble me-2"></i>
                                        Dribbble
                                    </label>
                                    <input type="url" name="dribbble"
                                        value="{{ old('dribbble') ?? ($websiteinfo->dribbble ?? null) }}"
                                        class="form-control" id="dribbble">
                                </div>

                                <!-- Fiverr -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="fiverr">
                                        <i class="fa-solid fa-handshake me-2"></i>
                                        Fiverr
                                    </label>
                                    <input type="url" name="fiverr"
                                        value="{{ old('fiverr') ?? ($websiteinfo->fiverr ?? null) }}"
                                        class="form-control" id="fiverr">
                                </div>

                                <!-- Upwork -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="upwork">
                                        <i class="fa-solid fa-briefcase me-2"></i>
                                        Upwork
                                    </label>
                                    <input type="url" name="upwork"
                                        value="{{ old('upwork') ?? ($websiteinfo->upwork ?? null) }}"
                                        class="form-control" id="upwork">
                                </div>

                                <!-- Freelancer -->
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="freelancer">
                                        <i class="fa-solid fa-user-tie me-2"></i>
                                        Freelancer
                                    </label>
                                    <input type="url" name="freelancer"
                                        value="{{ old('freelancer') ?? ($websiteinfo->freelancer ?? null) }}"
                                        class="form-control" id="freelancer">
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- card description -->
                    <div class="mb-4 card">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">

                                <!-- PeoplePerHour -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="peopleperhour">
                                        <i class="fa-solid fa-clock me-2"></i>
                                        Google Drive Link
                                    </label>
                                    <input type="url" name="peopleperhour"
                                        value="{{ old('peopleperhour') ?? ($websiteinfo->peopleperhour ?? null) }}"
                                        class="form-control" id="peopleperhour">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- card description -->
                    <div class="mb-4 card">
                        <!-- card body -->
                        <div class="card-body">
                            <!-- row -->
                            <div class="row gx-3">
                                <div class="col-md-12">
                                    <label for="sort_descroption" class="form-label">
                                        <i class="fa-solid fa-pencil-alt me-2"></i>
                                        Description
                                    </label>
                                    <textarea name="sort_descroption" class="form-control" id="sort_descroption" rows="3"
                                        placeholder="Write a brief description here">{{ old('sort_descroption') ?? ($websiteinfo->sort_descroption ?? null) }}</textarea>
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
                            @if ($websiteinfo)
                                <img src="{{ asset('/media/about') . '/' . $websiteinfo->image ?? null }}" alt="{{ ($websiteinfo->website_name ?? 'PSFM website') . ' information image' }}"
                                    class="rounded img-fluid w-100">
                            @endif
                        </div>
                    </div>
                    <div class="">
                        <!-- List group -->
                        <div class="d-flex justify-content-end">
                            <!-- buttons -->
                            <a href="{{ route('backend_Website_Info_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                            <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                            <button class="btn btn-primary" type="submit">Publish</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
