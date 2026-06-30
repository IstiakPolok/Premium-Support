@extends('frontend.layouts.master')
@section('title', $pageContent['page_name'] ?? __('site.navigation.industries'))
@section('meta_title', $pageContent['meta_title'] ?? 'Industries Served by PSFM | Facility Management in Saudi Arabia')
@section('meta_description', $pageContent['meta_description'] ?? '')
@section('meta_keywords', app()->getLocale() === 'ar'
    ? 'قطاعات إدارة المرافق في السعودية, إدارة مرافق تجارية, إدارة مرافق صناعية, تنظيف وضيافة السعودية, عمالة مستودعات السعودية, دعم مرافق المشاريع'
    : 'industries served facility management Saudi Arabia, commercial facility management KSA, industrial facility support Saudi Arabia, hospitality cleaning Saudi Arabia, warehouse manpower KSA, project facility support')
@section('og_type', 'website')
@section('canonical', route('frontend_Industries_Index'))

@push('page-styles')
    @php
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
@endpush

@push('structured-data')
    @php
        $canonicalUrl = route('frontend_Industries_Index');
        $faqItems = collect($pageContent['faqs'] ?? []);
        $webPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $pageContent['headline'] ?? 'Industries Served by PSFM Across Saudi Arabia',
            'description' => $pageContent['meta_description'] ?? '',
            'url' => $canonicalUrl,
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => $websiteInfo->website_name ?? 'Premium Support Facility Management Ltd.',
                'url' => route('home_Index'),
            ],
            'about' => collect($industryCards)->pluck('title')->values()->all(),
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('site.navigation.home'), 'item' => route('home_Index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $pageContent['page_name'] ?? __('site.navigation.industries'), 'item' => $canonicalUrl],
            ],
        ];
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqItems->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($webPageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if ($faqItems->isNotEmpty())
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
    @php
        $contact = config('psfm.contact');
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $pageSections = $pageSections ?? collect();
        $industriesHeroSection = $pageSections->get('hero');
        $industriesProcessSection = $pageSections->get('process');
        $industriesCtaSection = $pageSections->get('final_cta');
        if ($industriesHeroSection) {
            $pageContent['tagline'] = app()->getLocale() === 'ar' ? ($industriesHeroSection->subtitle_ar ?: ($pageContent['tagline'] ?? '')) : ($industriesHeroSection->subtitle_en ?: ($pageContent['tagline'] ?? ''));
            $pageContent['headline'] = app()->getLocale() === 'ar' ? ($industriesHeroSection->title_ar ?: ($pageContent['headline'] ?? '')) : ($industriesHeroSection->title_en ?: ($pageContent['headline'] ?? ''));
            $pageContent['intro'] = app()->getLocale() === 'ar' ? ($industriesHeroSection->body_ar ?: ($pageContent['intro'] ?? '')) : ($industriesHeroSection->body_en ?: ($pageContent['intro'] ?? ''));
        }
        if ($industriesProcessSection) {
            $pageContent['process_title'] = app()->getLocale() === 'ar' ? ($industriesProcessSection->title_ar ?: ($pageContent['process_title'] ?? '')) : ($industriesProcessSection->title_en ?: ($pageContent['process_title'] ?? ''));
            $pageContent['process_intro'] = app()->getLocale() === 'ar' ? ($industriesProcessSection->body_ar ?: ($pageContent['process_intro'] ?? '')) : ($industriesProcessSection->body_en ?: ($pageContent['process_intro'] ?? ''));
            $pageContent['process_steps'] = $industriesProcessSection->items_json ?: ($pageContent['process_steps'] ?? []);
        }
        if ($industriesCtaSection) {
            $pageContent['cta_title'] = app()->getLocale() === 'ar' ? ($industriesCtaSection->title_ar ?: ($pageContent['cta_title'] ?? '')) : ($industriesCtaSection->title_en ?: ($pageContent['cta_title'] ?? ''));
            $pageContent['cta_copy'] = app()->getLocale() === 'ar' ? ($industriesCtaSection->body_ar ?: ($pageContent['cta_copy'] ?? '')) : ($industriesCtaSection->body_en ?: ($pageContent['cta_copy'] ?? ''));
        }
        $breadcrumbImage = $websiteInfo->image ?? 'default.png';
        $serviceItems = $pageContent['services_across'] ?? [];
        $serviceLinks = [
            ['label' => $serviceItems[0] ?? 'Facility Management', 'url' => $localizedUrl(route('frontend_Service_Single', 'facilities-management'))],
            ['label' => $serviceItems[1] ?? 'Manpower Supply', 'url' => $localizedUrl(route('frontend_Service_Single', 'manpower-supply-services'))],
            ['label' => $serviceItems[2] ?? 'Cleaning Services', 'url' => $localizedUrl(route('frontend_Service_Single', 'specialized-cleaning-services'))],
            ['label' => $serviceItems[3] ?? 'Housekeeping Services', 'url' => $localizedUrl(route('frontend_Service_Single', 'soft-services-housekeeping'))],
            ['label' => $serviceItems[4] ?? 'Maintenance Services', 'url' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services'))],
            ['label' => $serviceItems[5] ?? 'AC/HVAC Maintenance', 'url' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services'))],
            ['label' => $serviceItems[6] ?? 'Electrical Services', 'url' => $localizedUrl(route('frontend_ServiceArea_Single', 'electrical-maintenance-services-saudi-arabia'))],
            ['label' => $serviceItems[7] ?? 'Plumbing Services', 'url' => $localizedUrl(route('frontend_ServiceArea_Single', 'plumbing-services-saudi-arabia'))],
            ['label' => $serviceItems[8] ?? 'MEP Support', 'url' => $localizedUrl(route('frontend_Service_Single', 'mep-contracting'))],
            ['label' => $serviceItems[9] ?? 'Civil Works', 'url' => $localizedUrl(route('frontend_Service_Single', 'civil-construction'))],
        ];
        $cityLabels = $pageContent['cities'] ?? [];
        $cityLinks = [
            ['label' => $cityLabels[0] ?? 'Jeddah', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah'))],
            ['label' => $cityLabels[1] ?? 'Riyadh', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-riyadh'))],
            ['label' => $cityLabels[2] ?? 'Dammam', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-dammam'))],
            ['label' => $cityLabels[3] ?? 'Khobar', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-khobar'))],
            ['label' => $cityLabels[4] ?? 'Makkah', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-makkah'))],
            ['label' => $cityLabels[5] ?? 'Madinah', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-madinah'))],
            ['label' => $cityLabels[6] ?? 'Jubail', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jubail'))],
            ['label' => $cityLabels[7] ?? 'Yanbu', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-yanbu'))],
            ['label' => $cityLabels[8] ?? 'Tabuk / NEOM Region', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-neom-tabuk-region'))],
        ];
    @endphp

    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::pageHeroImage('industries') }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $pageContent['page_name'] ?? __('site.navigation.industries') }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li class="active">{{ $pageContent['page_name'] ?? __('site.navigation.industries') }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $pageContent['intro'] ?? '' }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'القطاعات التي تدعمها PSFM' : 'PSFM industry support areas' }}">
                    <span><i class="fa-solid fa-hotel"></i>{{ app()->getLocale() === 'ar' ? 'الضيافة' : 'Hospitality' }}</span>
                    <span><i class="fa-solid fa-warehouse"></i>{{ app()->getLocale() === 'ar' ? 'المستودعات' : 'Warehouses' }}</span>
                    <span><i class="fa-solid fa-building"></i>{{ app()->getLocale() === 'ar' ? 'المكاتب والمجمعات' : 'Offices & Compounds' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="seo-page">
        <section class="seo-section">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-8">
                        <div class="seo-card seo-hero h-100">
                            <span class="seo-kicker">{{ $pageContent['tagline'] ?? __('site.navigation.industries') }}</span>
                            <h1>{{ $pageContent['headline'] ?? 'Industries Served by PSFM Across Saudi Arabia' }}</h1>
                            <p>{{ $pageContent['intro'] ?? '' }}</p>
                            <p class="seo-arabic-support" dir="rtl">{{ $pageContent['arabic_copy'] ?? '' }}</p>
                            <div class="seo-cta-group">
                                <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn theme-btn-white" data-psfm-event="call_click" data-psfm-cta="industries_top_call">
                                    {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="seo-list-card h-100">
                            <h2 class="seo-section-title">{{ $pageContent['process_title'] ?? 'How PSFM Reviews Industry Requirements' }}</h2>
                            <p>{{ $pageContent['process_intro'] ?? '' }}</p>
                            <ul class="seo-list">
                                @foreach (($pageContent['process_steps'] ?? []) as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card">
                    <div class="seo-section-heading">
                        <span class="seo-kicker">{{ $pageContent['cards_title'] ?? 'Sector-Focused Facility Support' }}</span>
                        <h2 class="seo-section-title">{{ $pageContent['cards_intro'] ?? '' }}</h2>
                    </div>
                    <div class="seo-link-grid">
                        @foreach ($industryCards as $card)
                            <a href="{{ $localizedUrl($card['url']) }}" class="seo-link-card">
                                <span class="seo-chip"><i class="fa-solid {{ $card['icon'] }}"></i> {{ $card['title'] }}</span>
                                <h3>{{ $card['title'] }}</h3>
                                <p>{{ $card['description'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="seo-section pt-0">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="seo-card h-100">
                            <h2 class="seo-section-title">{{ $pageContent['services_title'] ?? 'Services Across Industries' }}</h2>
                            <p>{{ $pageContent['services_intro'] ?? '' }}</p>
                            <div class="seo-chip-row">
                                @foreach ($serviceLinks as $service)
                                    <a href="{{ $service['url'] }}" class="seo-chip"><i class="fas fa-check-circle"></i> {{ $service['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="seo-card h-100">
                            <h2 class="seo-section-title">{{ $pageContent['cities_title'] ?? 'Saudi City Coverage' }}</h2>
                            <p>{{ $pageContent['cities_intro'] ?? '' }}</p>
                            <div class="seo-chip-row">
                                @foreach ($cityLinks as $city)
                                    <a href="{{ $city['url'] }}" class="seo-chip"><i class="fas fa-map-marker-alt"></i> {{ $city['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($sectorHighlights->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <div class="seo-section-heading">
                            <span class="seo-kicker">{{ $pageContent['sector_links_title'] ?? 'Sector-Focused Solutions' }}</span>
                            <h2 class="seo-section-title">{{ $pageContent['sector_links_intro'] ?? '' }}</h2>
                        </div>
                        <div class="seo-link-grid">
                            @foreach ($sectorHighlights as $slug => $sectorPage)
                                <a href="{{ $localizedUrl(route('frontend_ServiceArea_Single', ['landing' => $slug])) }}" class="seo-link-card">
                                    <h3>{{ $sectorPage['headline'] }}</h3>
                                    <p>{{ $sectorPage['meta_description'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card">
                    <span class="seo-kicker">{{ $pageContent['arabic_title'] ?? '' }}</span>
                    <p class="seo-arabic-support mb-0" dir="rtl">{{ $pageContent['arabic_copy'] ?? '' }}</p>
                </div>
            </div>
        </section>

        @if (!empty($pageContent['faqs']))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-faq-card">
                        <h2 class="seo-section-title">{{ $pageContent['faq_title'] ?? 'Industries FAQ' }}</h2>
                        <div class="accordion" id="industriesFaqAccordion">
                            @foreach ($pageContent['faqs'] as $index => $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="industriesFaqHeading{{ $index }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#industriesFaqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-controls="industriesFaqCollapse{{ $index }}">
                                            {{ $faq['question'] }}
                                        </button>
                                    </h3>
                                    <div id="industriesFaqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                        aria-labelledby="industriesFaqHeading{{ $index }}" data-bs-parent="#industriesFaqAccordion">
                                        <div class="accordion-body">{{ $faq['answer'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-banner">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7">
                            <span class="seo-kicker bg-white text-danger">{{ $pageContent['tagline'] ?? __('site.navigation.industries') }}</span>
                            <h2>{{ $pageContent['cta_title'] ?? '' }}</h2>
                            <p class="mb-0">{{ $pageContent['cta_copy'] ?? '' }}</p>
                        </div>
                        <div class="col-lg-5">
                            <div class="seo-cta-group justify-content-lg-end">
                                <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn theme-btn-white" data-psfm-event="call_click" data-psfm-cta="industries_bottom_call">
                                    {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
