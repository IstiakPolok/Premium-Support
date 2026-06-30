@extends('frontend.layouts.master')
@section('title', __('site.careers.page_title'))
@section('meta_title', app()->getLocale() === 'ar'
    ? 'الوظائف في PSFM | فرص مهنية في إدارة المرافق والدعم الفني'
    : 'Careers at PSFM | Facility Support Jobs')
@section('meta_description', app()->getLocale() === 'ar'
    ? 'استعرض الفرص الوظيفية لدى PSFM في مجالات إدارة المرافق والدعم الفني والقوى العاملة والتشغيل الموقعي داخل المملكة العربية السعودية.'
    : 'Explore PSFM career opportunities in facility management, technical support, manpower operations, and site services in Saudi Arabia.')
@section('canonical', route('frontend_Careers_Index'))
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/psfm-careers.css') }}?v={{ file_exists(public_path('frontend/assets/css/psfm-careers.css')) ? filemtime(public_path('frontend/assets/css/psfm-careers.css')) : time() }}">
@endpush

@php
    $contact = config('psfm.contact');
    $heroImage = \App\Support\PsfmMedia::websiteHeroImage();
    $careerFallbackImage = asset('/media/service/psfm-facility-management-technical-team.jpg');
    $isArabic = app()->getLocale() === 'ar';
    $localizedHomeUrl = \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale());
    $localizedContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
@endphp

@section('content')
    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background-image: url('{{ $heroImage }}')">
            <div class="container">
                <h2 class="breadcrumb-title">{{ __('site.careers.page_title') }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedHomeUrl }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li class="active">{{ __('site.careers.page_title') }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">
                    {{ $isArabic
                        ? 'فرص مهنية للكوادر التي تدعم إدارة المرافق والصيانة والعمليات الميدانية باحترافية في السعودية.'
                        : 'Career opportunities for professionals supporting facility management, maintenance, and site operations across Saudi Arabia.' }}
                </p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ $isArabic ? 'مزايا العمل في PSFM' : 'PSFM career focus areas' }}">
                    <span><i class="fa-solid fa-helmet-safety"></i>{{ $isArabic ? 'سلامة وانضباط' : 'Safety Discipline' }}</span>
                    <span><i class="fa-solid fa-people-arrows"></i>{{ $isArabic ? 'فرق تشغيلية' : 'Operations Teams' }}</span>
                    <span><i class="fa-solid fa-map-location-dot"></i>{{ $isArabic ? 'مواقع سعودية' : 'Saudi Sites' }}</span>
                </div>
            </div>
        </div>
    </div>

    <section class="career-shell">
        <div class="container">
            <div class="career-hero-panel career-hero-panel--text-only mb-5">
                <div>
                    <span class="career-eyebrow"><i class="fa-solid fa-briefcase"></i>{{ __('site.careers.page_tagline') }}</span>
                    <h1 class="site-title">{{ __('site.careers.page_heading') }}</h1>
                    <p>{{ __('site.careers.request_intro') }}</p>
                </div>
            </div>

            <div class="career-benefits-panel mb-5">
                <div class="homepage-section-intro mb-4">
                    <span class="site-title-tagline">{{ __('site.careers.page_tagline') }}</span>
                    <h2 class="site-title">{{ __('site.careers.benefits_title') }}</h2>
                </div>
                <div class="career-benefits-grid">
                    <article class="career-benefit-card">
                        <i class="fa-solid fa-diagram-project mb-3"></i>
                        <h3>{{ __('site.careers.benefit_one_title') }}</h3>
                        <p>{{ __('site.careers.benefit_one_copy') }}</p>
                    </article>
                    <article class="career-benefit-card">
                        <i class="fa-solid fa-people-group mb-3"></i>
                        <h3>{{ __('site.careers.benefit_two_title') }}</h3>
                        <p>{{ __('site.careers.benefit_two_copy') }}</p>
                    </article>
                    <article class="career-benefit-card">
                        <i class="fa-solid fa-map-location-dot mb-3"></i>
                        <h3>{{ __('site.careers.benefit_three_title') }}</h3>
                        <p>{{ __('site.careers.benefit_three_copy') }}</p>
                    </article>
                </div>
            </div>

            <div class="career-openings-panel mb-5">
                <div class="homepage-section-intro mb-4">
                    <span class="site-title-tagline">{{ __('site.careers.page_tagline') }}</span>
                    <h2 class="site-title">{{ __('site.careers.openings_title') }}</h2>
                    <p>{{ __('site.careers.openings_copy') }}</p>
                </div>

                @if ($careerOpenings->isNotEmpty())
                    <div class="career-openings-grid">
                        @foreach ($careerOpenings as $opening)
                            @php
                                $openingTitle = $opening->localized('title') ?: __('site.careers.page_title');
                                $openingSummary = $opening->localized('summary');
                                $openingSummaryPreview = $openingSummary ? \Illuminate\Support\Str::limit($openingSummary, 180) : null;
                                $hasLongOpeningSummary = $openingSummary && $openingSummaryPreview !== $openingSummary;
                                $openingDepartment = $opening->localized('department') ?: __('site.general.other');
                                $openingLocation = $opening->localized('location') ?: ($isArabic ? 'المملكة العربية السعودية' : 'Saudi Arabia');
                                $openingEmploymentType = $opening->localized('employment_type') ?: ($isArabic ? 'دوام كامل' : 'Full-time');
                                $openingExperienceLevel = $opening->localized('experience_level') ?: __('site.general.other');
                                $openingResponsibilities = $opening->localized('responsibilities');
                                $openingRequirements = $opening->localized('requirements');
                                $detailsId = 'career-opening-details-' . $opening->id;
                                $hasOpeningDetails = $hasLongOpeningSummary || filled($openingResponsibilities) || filled($openingRequirements);
                            @endphp
                            <article class="career-opening-card {{ $selectedOpening && $selectedOpening->id === $opening->id ? 'is-selected' : '' }}">
                                <div class="career-opening-image">
                                    <img src="{{ $opening->image_url ?: $careerFallbackImage }}" alt="{{ $openingTitle }}" width="640" height="640" loading="lazy" decoding="async">
                                </div>
                                <div class="career-opening-content">
                                    <span class="career-opening-code">
                                        <i class="fa-solid fa-hashtag"></i>{{ $opening->reference_code ?: $opening->slug }}
                                    </span>
                                    <h3>{{ $openingTitle }}</h3>
                                    @if ($openingSummaryPreview)
                                        <p class="career-opening-summary">{{ $openingSummaryPreview }}</p>
                                    @endif

                                    <ul class="career-opening-meta">
                                        <li><i class="fa-solid fa-building-user"></i>{{ __('site.careers.department') }}: {{ $openingDepartment }}</li>
                                        <li><i class="fa-solid fa-location-dot"></i>{{ __('site.careers.location') }}: {{ $openingLocation }}</li>
                                        <li><i class="fa-solid fa-briefcase"></i>{{ __('site.careers.employment_type') }}: {{ $openingEmploymentType }}</li>
                                        <li><i class="fa-solid fa-chart-line"></i>{{ __('site.careers.experience_level') }}: {{ $openingExperienceLevel }}</li>
                                        <li><i class="fa-solid fa-users"></i>{{ __('site.careers.vacancies') }}: {{ $opening->vacancies ?: 1 }}</li>
                                    </ul>

                                    <div class="hero-actions career-opening-primary-actions mt-3">
                                        <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Careers_Index', ['opening' => $opening->slug]), app()->getLocale()) }}#career-application" class="theme-btn">
                                            {{ __('site.buttons.apply_now') }} <i class="far fa-arrow-right"></i>
                                        </a>
                                        @if ($hasOpeningDetails)
                                            <button class="theme-btn theme-btn-white career-details-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $detailsId }}" aria-expanded="false" aria-controls="{{ $detailsId }}">
                                                <span class="career-details-label-open">{{ $isArabic ? 'عرض التفاصيل' : 'View Details' }}</span>
                                                <span class="career-details-label-close">{{ $isArabic ? 'إخفاء التفاصيل' : 'Hide Details' }}</span>
                                                <i class="far fa-chevron-down"></i>
                                            </button>
                                        @endif
                                    </div>

                                    @if ($hasOpeningDetails)
                                        <div class="collapse career-opening-details" id="{{ $detailsId }}">
                                            @if ($hasLongOpeningSummary)
                                                <div class="career-opening-block">
                                                    <h4>{{ $isArabic ? 'نبذة عن الوظيفة' : 'Role overview' }}</h4>
                                                    <p>{{ $openingSummary }}</p>
                                                </div>
                                            @endif

                                            @if ($openingResponsibilities)
                                                <div class="career-opening-block">
                                                    <h4>{{ __('site.careers.responsibilities') }}</h4>
                                                    <p>{{ $openingResponsibilities }}</p>
                                                </div>
                                            @endif

                                            @if ($openingRequirements)
                                                <div class="career-opening-block">
                                                    <h4>{{ __('site.careers.requirements') }}</h4>
                                                    <p>{{ $openingRequirements }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="career-empty">
                        <h3>{{ __('site.careers.empty_title') }}</h3>
                        <p class="mb-0">{{ __('site.careers.empty_copy') }}</p>
                    </div>
                @endif
            </div>

            <div id="career-application" class="career-form-panel mb-5">
                <div class="homepage-section-intro mb-4">
                    <span class="site-title-tagline">{{ __('site.careers.apply_section_id') }}</span>
                    <h2 class="site-title">{{ __('site.careers.application_title') }}</h2>
                    <p>{{ __('site.careers.application_copy') }}</p>
                </div>

                @if ($careerOpenings->isEmpty())
                    <div class="career-empty mb-4 text-start">
                        <h3>{{ __('site.careers.empty_title') }}</h3>
                        <p class="mb-0">
                            {{ __('site.careers.empty_copy') }}
                        </p>
                    </div>
                @endif

                <form action="{{ route('frontend_Job_Apply_Index') }}" method="POST" enctype="multipart/form-data" data-psfm-event="career_application_submit">
                    @csrf
                    <input type="text" name="_psfm_job_website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
                    <input type="hidden" name="source_page" value="{{ request()->fullUrl() }}">

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <strong>{{ app()->getLocale() === 'ar' ? 'يرجى تصحيح الحقول التالية.' : 'Please correct the highlighted fields.' }}</strong>
                            @if ($errors->has('application'))
                                <div class="mt-2">{{ $errors->first('application') }}</div>
                            @endif
                        </div>
                    @endif

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="career_opening_id">{{ __('site.careers.opening_label') }}</label>
                            <select class="form-select @error('career_opening_id') is-invalid @enderror" id="career_opening_id" name="career_opening_id" required @disabled($careerOpenings->isEmpty())>
                                <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الوظيفة' : 'Select Opening' }}</option>
                                @foreach ($careerOpenings as $opening)
                                    <option value="{{ $opening->id }}" {{ old('career_opening_id', $selectedOpening?->id) == $opening->id ? 'selected' : '' }}>
                                        {{ $opening->localized('title') ?: $opening->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('career_opening_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="name">{{ __('site.service.form.full_name') }}</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="{{ __('site.service.form.name_placeholder') }}" required minlength="3" maxlength="100" autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="current_company">{{ __('site.careers.fields.current_company') }}</label>
                            <input type="text" class="form-control @error('current_company') is-invalid @enderror" id="current_company" name="current_company" value="{{ old('current_company') }}" placeholder="{{ __('site.service.form.company_placeholder') }}" maxlength="150" autocomplete="organization">
                            @error('current_company')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="current_position">
                                {{ __('site.careers.fields.current_position') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('current_position') is-invalid @enderror" id="current_position" name="current_position" value="{{ old('current_position') }}" required minlength="2" maxlength="100" placeholder="{{ $isArabic ? 'مثال: مشرف موقع، فني كهرباء، مسؤول تنظيف' : 'Example: Site Supervisor, Electrician, Cleaning Supervisor' }}">
                            <small class="career-file-note">{{ $isArabic ? 'اكتب مسماك الحالي أو أقرب دور يناسب خبرتك.' : 'Enter your current role or the closest role matching your experience.' }}</small>
                            @error('current_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">
                                {{ __('site.service.form.phone') }} <span class="text-danger">*</span>
                            </label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ __('site.service.form.phone_placeholder') }}" required maxlength="30" autocomplete="tel">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">
                                {{ __('site.service.form.email') }} <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('site.service.form.email_placeholder') }}" required maxlength="150" autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">{{ __('site.service.form.location') }}</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}" placeholder="{{ __('site.service.form.location_placeholder') }}" required minlength="3" maxlength="150" autocomplete="address-level2">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="country">{{ __('site.careers.country') }}</label>
                            <select class="form-select @error('country') is-invalid @enderror" id="country" name="country" required>
                                <option value="">{{ __('site.careers.select_country') }}</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->country_name }}" {{ old('country') == $country->country_name ? 'selected' : '' }}>
                                        {{ $country->country_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="experience_years">{{ __('site.careers.fields.experience_years') }}</label>
                            <input type="number" class="form-control @error('experience_years') is-invalid @enderror" id="experience_years" name="experience_years" value="{{ old('experience_years') }}" min="0" max="50" step="0.5" required>
                            @error('experience_years')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="notice_period">
                                {{ __('site.careers.fields.notice_period') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('notice_period') is-invalid @enderror" id="notice_period" name="notice_period" value="{{ old('notice_period') }}" required minlength="2" maxlength="100" placeholder="{{ $isArabic ? 'فوري، 15 يوم، 30 يوم' : 'Immediate, 15 days, 30 days' }}">
                            <small class="career-file-note">{{ $isArabic ? 'وضح متى يمكنك مباشرة العمل أو فترة الإشعار.' : 'State when you can join or your notice period.' }}</small>
                            @error('notice_period')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="alternative_phone">{{ __('site.contact.phone') }} 2</label>
                            <input type="tel" class="form-control @error('alternative_phone') is-invalid @enderror" id="alternative_phone" name="alternative_phone" value="{{ old('alternative_phone') }}" maxlength="30" autocomplete="tel">
                            @error('alternative_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="cover_letter">{{ __('site.careers.fields.cover_letter') }}</label>
                            <textarea class="form-control @error('cover_letter') is-invalid @enderror" id="cover_letter" name="cover_letter" minlength="30" maxlength="2000" required placeholder="{{ __('site.careers.fields.cover_letter_placeholder') }}">{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="photo">
                                {{ __('site.careers.fields.photo') }} <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" required>
                            <small class="career-file-note">{{ $isArabic ? 'مطلوب: صورة بصيغة JPEG أو PNG أو JPG أو WEBP. الحد الأقصى 2 ميجابايت.' : 'Required JPEG, PNG, JPG, WEBP. Maximum 2 MB.' }}</small>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="resume_file">
                                {{ __('site.careers.fields.resume') }} <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control @error('resume_file') is-invalid @enderror" id="resume_file" name="resume_file" accept=".pdf,.doc,.docx" required>
                            <small class="career-file-note">PDF, DOC, DOCX. Maximum 3 MB.</small>
                            @error('resume_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="additional_file">{{ __('site.careers.fields.additional_file') }}</label>
                            <input type="file" class="form-control @error('additional_file') is-invalid @enderror" id="additional_file" name="additional_file" accept=".pdf,.doc,.docx">
                            <small class="career-file-note">Optional PDF, DOC, DOCX. Maximum 3 MB.</small>
                            @error('additional_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="hero-actions mt-4">
                        <button type="submit" class="theme-btn" @disabled($careerOpenings->isEmpty())>
                            {{ __('site.buttons.apply_now') }} <i class="far fa-arrow-right"></i>
                        </button>
                        <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="careers_form_whatsapp">
                            {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </form>
            </div>

            <div class="career-cta-panel">
                <h3>{{ __('site.careers.cta_title') }}</h3>
                <p>{{ __('site.careers.cta_body') }}</p>
                <div class="career-cta-actions">
                    <a href="{{ $localizedContactUrl }}" class="theme-btn">
                        {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                    </a>
                    <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn-white" data-psfm-event="call_click" data-psfm-cta="careers_call">
                        {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
