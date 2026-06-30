@extends('frontend.layouts.master')
@section('title', __('site.navigation.about'))
@section('meta_title', app()->getLocale() === 'ar'
    ? 'من نحن | PSFM لإدارة المرافق والقوى العاملة في السعودية'
    : 'About PSFM | Facility Management Company Saudi Arabia')
@section('meta_description', app()->getLocale() === 'ar'
    ? 'تعرّف على PSFM، شركة سعودية تقدم خدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والدعم الفني للقطاعات التجارية والصناعية والضيافة والمشاريع.'
    : 'Learn about PSFM, a Saudi facility management, manpower, cleaning, and technical support company for commercial and project clients.')
@section('meta_keywords', app()->getLocale() === 'ar'
    ? 'عن PSFM, شركة إدارة مرافق في السعودية, شركة توريد عمالة في السعودية, خدمات تنظيف وصيانة السعودية, إدارة مرافق جدة, دعم مرافق تجارية وصناعية'
    : 'about PSFM, facility management company Saudi Arabia, manpower supply company Saudi Arabia, cleaning and maintenance services KSA, Jeddah facility management, commercial and industrial facility support')
@section('canonical', route('frontend_About_Index'))
@section('content')
    @php
        $contact = config('psfm.contact');
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $pageSections = $pageSections ?? collect();
        $aboutHeroSection = $pageSections->get('hero');
        $aboutOverviewSection = $pageSections->get('overview');
        $aboutTrustSection = $pageSections->get('trust');
        $aboutMdSection = $pageSections->get('managing_director_message');
        $aboutPillarsSection = $pageSections->get('service_pillars');
        $aboutCoverageSection = $pageSections->get('coverage');
        $aboutSupportModelsSection = $pageSections->get('support_models');
        $aboutCtaSection = $pageSections->get('final_cta');
        $aboutListItems = function ($section, $fallback) {
            $rawItems = $section?->items_json ?: $fallback;
            $items = data_get($rawItems, 'items', $rawItems);

            return collect((array) $items)
                ->map(function ($item) {
                    if (is_array($item)) {
                        return app()->getLocale() === 'ar'
                            ? ($item['title_ar'] ?? $item['body_ar'] ?? $item['description_ar'] ?? $item['title_en'] ?? $item['title'] ?? $item['description'] ?? '')
                            : ($item['title_en'] ?? $item['title'] ?? $item['body_en'] ?? $item['description'] ?? '');
                    }

                    return $item;
                })
                ->filter(fn ($item) => filled($item))
                ->values()
                ->all();
        };
        $aboutTagline = __('site.about.tagline');
        $aboutTitle = app()->getLocale() === 'ar' ? ($aboutHeroSection?->title_ar ?: __('site.about.title')) : ($aboutHeroSection?->title_en ?: __('site.about.title'));
        $aboutIntro = app()->getLocale() === 'ar' ? ($aboutHeroSection?->body_ar ?: __('site.about.intro')) : ($aboutHeroSection?->body_en ?: __('site.about.intro'));
        $aboutOverviewTagline = __('site.about.overview_tagline');
        $aboutOverviewTitle = app()->getLocale() === 'ar' ? ($aboutOverviewSection?->title_ar ?: __('site.about.overview_title')) : ($aboutOverviewSection?->title_en ?: __('site.about.overview_title'));
        $aboutOverviewBody = app()->getLocale() === 'ar' ? ($aboutOverviewSection?->body_ar ?: __('site.about.overview_body')) : ($aboutOverviewSection?->body_en ?: __('site.about.overview_body'));
        $aboutWhatWeDoTitle = __('site.about.what_we_do_title');
        $aboutWhatWeDoBody = __('site.about.what_we_do_body');
        $aboutWhyChooseTitle = __('site.about.why_choose_title');
        $aboutWhyChoosePoints = trans('site.about.why_choose_points');
        $aboutIndustriesTitle = __('site.about.industries_title');
        $aboutIndustriesBody = __('site.about.industries_body');
        $aboutStrengthsTitle = __('site.about.strengths_title');
        $aboutStrengthsBody = __('site.about.strengths_body');
        $aboutCtaTitle = app()->getLocale() === 'ar' ? ($aboutCtaSection?->title_ar ?: __('site.about.cta_title')) : ($aboutCtaSection?->title_en ?: __('site.about.cta_title'));
        $aboutCtaBody = app()->getLocale() === 'ar' ? ($aboutCtaSection?->body_ar ?: __('site.about.cta_body')) : ($aboutCtaSection?->body_en ?: __('site.about.cta_body'));
        $aboutTrustTitle = app()->getLocale() === 'ar' ? ($aboutTrustSection?->title_ar ?: __('site.about.trust_title')) : ($aboutTrustSection?->title_en ?: __('site.about.trust_title'));
        $aboutTrustBody = app()->getLocale() === 'ar' ? ($aboutTrustSection?->body_ar ?: __('site.about.trust_body')) : ($aboutTrustSection?->body_en ?: __('site.about.trust_body'));
        $aboutTrustCards = $aboutListItems($aboutTrustSection, trans('site.about.trust_cards'));
        $aboutMdTitle = app()->getLocale() === 'ar' ? ($aboutMdSection?->title_ar ?: __('site.about.md_message_title')) : ($aboutMdSection?->title_en ?: __('site.about.md_message_title'));
        $aboutMdBody = app()->getLocale() === 'ar' ? ($aboutMdSection?->body_ar ?: __('site.about.md_message_body')) : ($aboutMdSection?->body_en ?: __('site.about.md_message_body'));
        $aboutMdName = __('site.about.md_message_name');
        $aboutPillarsTitle = app()->getLocale() === 'ar' ? ($aboutPillarsSection?->title_ar ?: __('site.about.service_pillars_title')) : ($aboutPillarsSection?->title_en ?: __('site.about.service_pillars_title'));
        $aboutPillars = $aboutListItems($aboutPillarsSection, trans('site.about.service_pillars'));
        $aboutQuoteTitle = __('site.about.quotation_title');
        $aboutQuoteBody = __('site.about.quotation_body');
        $aboutQuoteChecklist = trans('site.about.quotation_checklist');
        $aboutReadinessTitle = __('site.about.readiness_title');
        $aboutReadinessBody = __('site.about.readiness_body');
        $aboutReadinessItems = trans('site.about.readiness_items');
        $aboutCoverageTitle = app()->getLocale() === 'ar' ? ($aboutCoverageSection?->title_ar ?: __('site.about.coverage_title')) : ($aboutCoverageSection?->title_en ?: __('site.about.coverage_title'));
        $aboutCoverageBody = app()->getLocale() === 'ar' ? ($aboutCoverageSection?->body_ar ?: __('site.about.coverage_body')) : ($aboutCoverageSection?->body_en ?: __('site.about.coverage_body'));
        $aboutCoverageItems = $aboutListItems($aboutCoverageSection, trans('site.about.coverage_items'));
        $aboutSupportModelsTitle = app()->getLocale() === 'ar' ? ($aboutSupportModelsSection?->title_ar ?: __('site.about.support_models_title')) : ($aboutSupportModelsSection?->title_en ?: __('site.about.support_models_title'));
        $aboutSupportModelsBody = app()->getLocale() === 'ar' ? ($aboutSupportModelsSection?->body_ar ?: __('site.about.support_models_body')) : ($aboutSupportModelsSection?->body_en ?: __('site.about.support_models_body'));
        $aboutSupportModelsItems = $aboutListItems($aboutSupportModelsSection, trans('site.about.support_models_items'));
        $featuredAboutServices = $coreServices->take(2);
    @endphp

    <div class="site-breadcrumb about-page-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ __('site.navigation.about') }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li class="active">{{ __('site.navigation.about') }}</li>
                </ul>
                <p class="about-breadcrumb-summary">{{ __('site.about.intro') }}</p>
                <div class="about-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مجالات دعم PSFM' : 'PSFM support areas' }}">
                    <span><i class="fa-solid fa-circle-check"></i>{{ __('site.navigation.service_menu.facility_management') }}</span>
                    <span><i class="fa-solid fa-circle-check"></i>{{ __('site.navigation.service_menu.manpower_supply') }}</span>
                    <span><i class="fa-solid fa-location-dot"></i>{{ __('site.contact.coverage_title') }}</span>
                </div>
            </div>
        </div>
    </div>

    <section class="about-shell">
        <div class="container">
            <div class="about-grid">
                <div class="about-hero-card">
                    <span class="site-title-tagline">{{ $aboutTagline }}</span>
                    <h1 class="site-title">{{ $aboutTitle }}</h1>
                    <p>{{ $aboutIntro }}</p>

                    <div class="hero-actions mt-4">
                        <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn">
                            {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="about_hero_whatsapp">
                            {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>

                    <div class="about-operating-review" aria-label="{{ app()->getLocale() === 'ar' ? 'مراجعة تشغيل PSFM' : 'PSFM Operating Review' }}">
                        <div class="about-operating-review-head">
                            <span>{{ app()->getLocale() === 'ar' ? 'مراجعة تشغيل PSFM' : 'PSFM Operating Review' }}</span>
                            <strong>{{ app()->getLocale() === 'ar' ? 'ما يتم مراجعته قبل الحشد' : 'What PSFM reviews before mobilization' }}</strong>
                        </div>
                        <div class="about-operating-review-grid">
                            @foreach ((app()->getLocale() === 'ar' ? [
                                ['icon' => 'fa-clipboard-check', 'title' => 'مراجعة نطاق الموقع', 'body' => 'نوع المنشأة، المدينة، ساعات التشغيل، ونقاط الوصول.'],
                                ['icon' => 'fa-users-gear', 'title' => 'جاهزية القوى العاملة', 'body' => 'الأدوار، العدد، الوردية، واحتياج المشرف.'],
                                ['icon' => 'fa-user-shield', 'title' => 'خطة الإشراف', 'body' => 'متابعة الجودة والسلامة والتقارير حسب نطاق الخدمة.'],
                                ['icon' => 'fa-screwdriver-wrench', 'title' => 'تنسيق الصيانة', 'body' => 'تنظيف، HVAC، MEP، أعمال مدنية، ودعم فني حسب الطلب.'],
                            ] : [
                                ['icon' => 'fa-clipboard-check', 'title' => 'Site Scope Review', 'body' => 'Facility type, city, operating hours, access, and service priorities.'],
                                ['icon' => 'fa-users-gear', 'title' => 'Workforce Readiness', 'body' => 'Required roles, headcount, shift coverage, and supervisor needs.'],
                                ['icon' => 'fa-user-shield', 'title' => 'Supervision Plan', 'body' => 'Quality, safety, reporting, and escalation expectations by scope.'],
                                ['icon' => 'fa-screwdriver-wrench', 'title' => 'Maintenance Coordination', 'body' => 'Cleaning, HVAC, MEP, civil works, and technical support alignment.'],
                            ]) as $reviewItem)
                                <article>
                                    <i class="fa-solid {{ $reviewItem['icon'] }}"></i>
                                    <div>
                                        <strong>{{ $reviewItem['title'] }}</strong>
                                        <span>{{ $reviewItem['body'] }}</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <div class="about-operating-trust">
                            <span><i class="fa-solid fa-location-dot"></i>{{ app()->getLocale() === 'ar' ? 'مكتب جدة الرئيسي' : 'Jeddah Head Office' }}</span>
                            <span><i class="fa-solid fa-map-location-dot"></i>{{ app()->getLocale() === 'ar' ? 'تغطية السوق السعودي' : 'Saudi Market Coverage' }}</span>
                            <span><i class="fa-solid fa-circle-check"></i>{{ app()->getLocale() === 'ar' ? 'فرق تحت الإشراف' : 'Supervised Teams' }}</span>
                        </div>
                    </div>

                    <div class="about-image-grid">
                        @foreach ($featuredAboutServices as $service)
                            @php
                                $aboutServiceTitle = __("site.service_names.{$service->slug}");
                                $aboutServiceTitle = $aboutServiceTitle === "site.service_names.{$service->slug}" ? $service->title : $aboutServiceTitle;
                                $aboutServiceSummary = __("site.service_summaries.{$service->slug}");
                                $aboutServiceSummary = $aboutServiceSummary === "site.service_summaries.{$service->slug}" ? $service->sort_description : $aboutServiceSummary;
                            @endphp
                            <article class="about-image-card">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'service',
                                    'filename' => $service->image,
                                    'alt' => $aboutServiceTitle,
                                    'loading' => 'lazy',
                                    'sizes' => '(max-width: 768px) 100vw, 420px',
                                ])
                                <div class="about-image-caption">
                                    <h3>{{ $aboutServiceTitle }}</h3>
                                    <p>{{ $aboutServiceSummary }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <article class="about-readiness-card">
                        <span class="site-title-tagline">{{ __('site.about.readiness_tagline') }}</span>
                        <h2>{{ $aboutReadinessTitle }}</h2>
                        <p>{{ $aboutReadinessBody }}</p>
                        <div class="about-readiness-list">
                            @foreach ((array) $aboutReadinessItems as $item)
                                <span><i class="fas fa-check"></i>{{ $item }}</span>
                            @endforeach
                        </div>
                    </article>

                    <div class="about-support-stack">
                        <article class="about-support-card about-support-card-accent">
                            <span class="site-title-tagline">{{ __('site.about.coverage_tagline') }}</span>
                            <h2>{{ $aboutCoverageTitle }}</h2>
                            <p>{{ $aboutCoverageBody }}</p>
                            <div class="about-support-items">
                                @foreach ((array) $aboutCoverageItems as $item)
                                    <span>{{ $item }}</span>
                                @endforeach
                            </div>
                        </article>

                        <article class="about-support-card">
                            <span class="site-title-tagline">{{ __('site.about.support_models_tagline') }}</span>
                            <h2>{{ $aboutSupportModelsTitle }}</h2>
                            <p>{{ $aboutSupportModelsBody }}</p>
                            <div class="about-support-items">
                                @foreach ((array) $aboutSupportModelsItems as $item)
                                    <span>{{ $item }}</span>
                                @endforeach
                            </div>
                        </article>
                    </div>
                </div>

                <div class="d-grid gap-4">
                    <article class="about-panel">
                        <span class="site-title-tagline">{{ $aboutOverviewTagline }}</span>
                        <h2>{{ $aboutOverviewTitle }}</h2>
                        <p>{{ $aboutOverviewBody }}</p>
                    </article>

                    <article class="about-panel about-trust-panel">
                        <h2>{{ $aboutTrustTitle }}</h2>
                        <p>{{ $aboutTrustBody }}</p>
                        <div class="about-card-grid">
                            @foreach ((array) $aboutTrustCards as $card)
                                <span>{{ $card }}</span>
                            @endforeach
                        </div>
                    </article>

                    <article class="about-panel about-md-panel">
                        <span class="site-title-tagline">{{ __('site.about.md_message_tagline') }}</span>
                        <h2>{{ $aboutMdTitle }}</h2>
                        <p>{{ $aboutMdBody }}</p>
                        <strong class="about-md-signature">{{ $aboutMdName }}</strong>
                    </article>

                    <article class="about-panel">
                        <h2>{{ $aboutWhatWeDoTitle }}</h2>
                        <p>{{ $aboutWhatWeDoBody }}</p>
                    </article>

                    <article class="about-panel">
                        <h2>{{ $aboutPillarsTitle }}</h2>
                        <ul class="about-panel-list">
                            @foreach ((array) $aboutPillars as $pillar)
                                <li>{{ $pillar }}</li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="about-panel">
                        <h2>{{ $aboutWhyChooseTitle }}</h2>
                        <ul class="about-panel-list">
                            @foreach ((array) $aboutWhyChoosePoints as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="about-panel">
                        <h2>{{ $aboutIndustriesTitle }}</h2>
                        <p>{{ $aboutIndustriesBody }}</p>
                    </article>

                    <article class="about-panel">
                        <h2>{{ $aboutStrengthsTitle }}</h2>
                        <p>{{ $aboutStrengthsBody }}</p>
                    </article>

                    <article class="about-panel">
                        <h2>{{ $aboutQuoteTitle }}</h2>
                        <p>{{ $aboutQuoteBody }}</p>
                        <ul class="about-panel-list">
                            @foreach ((array) $aboutQuoteChecklist as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="about-cta-card">
                        <h2>{{ $aboutCtaTitle }}</h2>
                        <p>{{ $aboutCtaBody }}</p>
                        <div class="hero-actions mt-4">
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn">
                                {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                            </a>
                            <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn-white" data-psfm-event="call_click" data-psfm-cta="about_call_cta">
                                {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
