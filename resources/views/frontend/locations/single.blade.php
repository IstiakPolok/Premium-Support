@extends('frontend.layouts.master')
@section('title', $pageName)
@section('meta_title', $locationPage['meta_title'] ?? $pageName)
@section('meta_description', $locationPage['meta_description'] ?? '')
@section('meta_keywords', $locationPage['meta_keywords'] ?? implode(', ', array_filter([
    ($locationPage['headline'] ?? null),
    ($locationPage['service_type'] ?? 'facility management services'),
    ($locationPage['city'] ?? null) ? 'facility management ' . $locationPage['city'] : null,
    ($locationPage['city'] ?? null) ? 'manpower supply ' . $locationPage['city'] : null,
    ($locationPage['city'] ?? null) ? 'cleaning services ' . $locationPage['city'] : null,
    'building maintenance Saudi Arabia',
    'HVAC maintenance Saudi Arabia',
    'PSFM',
])))
@section('og_type', 'article')
@section('canonical', route('frontend_Locations_Single', $slug))
@push('page-styles')
    @php
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
@endpush

@push('structured-data')
    @php
        $canonicalLocationUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', $slug), app()->getLocale());
        $localizedHomeUrl = \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale());
        $localizedLocationIndexUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Index'), app()->getLocale());
        $isJeddahPage = $slug === 'jeddah';
        $locationSchema = $isJeddahPage
            ? [
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'name' => App\Models\WebsiteInfo::first()->website_name,
                'url' => $canonicalLocationUrl,
                'telephone' => config('psfm.contact.phone_display'),
                'email' => config('psfm.contact.email'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => config('psfm.contact.office'),
                    'addressLocality' => 'Jeddah',
                    'addressCountry' => 'SA',
                ],
                'areaServed' => $schemaAreaServed,
            ]
            : [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => $locationPage['headline'],
                'url' => $canonicalLocationUrl,
                'description' => $locationPage['meta_description'] ?? $locationPage['summary'],
                'isPartOf' => [
                    '@type' => 'WebSite',
                    '@id' => $localizedHomeUrl . '#website',
                ],
                'about' => [
                    '@type' => 'Service',
                    'name' => $locationPage['headline'],
                    'serviceType' => $locationPage['service_type'] ?? 'Facility Management Services',
                    'areaServed' => $schemaAreaServed,
                    'provider' => [
                        '@type' => 'Organization',
                        '@id' => $localizedHomeUrl . '#organization',
                        'name' => App\Models\WebsiteInfo::first()->website_name,
                    ],
                ],
            ];

        if ($isJeddahPage && !empty($localContact['opening_hours_schema'])) {
            $locationSchema['openingHoursSpecification'] = $localContact['opening_hours_schema'];
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => $localizedHomeUrl,
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Locations',
                    'item' => $localizedLocationIndexUrl,
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $locationPage['headline'],
                    'item' => $canonicalLocationUrl,
                ],
            ],
        ];

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($locationPage['faqs'] ?? [])->map(fn($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($locationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $contact = config('psfm.contact');
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $serviceNames = trans('site.service_names');
        $serviceSummaries = trans('site.service_summaries');
        $locationLabel = $locationPage['headline'];
        $trackingCity = collect(['jeddah', 'riyadh', 'dammam', 'khobar', 'makkah', 'madinah', 'jubail', 'yanbu', 'tabuk', 'taif', 'abha', 'qassim'])
            ->first(fn ($city) => str_contains(strtolower($slug), $city)) ?? $slug;
    @endphp

    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $locationPage['headline'] }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li><a href="{{ $localizedUrl(route('frontend_Locations_Index')) }}">{{ __('site.navigation.locations') }}</a></li>
                    <li class="active">{{ $locationPage['headline'] }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $locationPage['summary'] }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مزايا الخدمة المحلية' : 'Local service strengths' }}">
                    <span><i class="fa-solid fa-location-dot"></i>{{ str_contains(strtolower($slug), 'jeddah') ? (app()->getLocale() === 'ar' ? 'مقر جدة' : 'Jeddah Head Office') : (app()->getLocale() === 'ar' ? 'تغطية محلية' : 'Local Coverage') }}</span>
                    <span><i class="fa-solid fa-clipboard-check"></i>{{ app()->getLocale() === 'ar' ? 'مراجعة الموقع' : 'Site Review' }}</span>
                    <span><i class="fa-solid fa-user-shield"></i>{{ app()->getLocale() === 'ar' ? 'إشراف موثوق' : 'Reliable Supervision' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="seo-page" data-psfm-city="{{ $trackingCity }}">
        <section class="seo-section">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <div class="seo-card seo-hero">
                            <span class="seo-kicker">{{ __('site.locations.single_tagline') }}</span>
                            <h1>{{ $locationPage['headline'] }}</h1>
                            <p>{{ $locationPage['summary'] }}</p>
                            <p>{{ $locationPage['market_context'] }}</p>
                            @if (!empty($locationPage['arabic_support']))
                                <p class="seo-arabic-support" dir="rtl">{{ $locationPage['arabic_support'] }}</p>
                            @endif
                            <div class="seo-chip-row">
                                <span class="seo-chip"><i class="fas fa-building"></i> {{ app()->getLocale() === 'ar' ? 'دعم مرافق' : 'Facility Support' }}</span>
                                <span class="seo-chip"><i class="fas fa-users"></i> {{ app()->getLocale() === 'ar' ? 'توريد قوى عاملة' : 'Manpower Supply' }}</span>
                                <span class="seo-chip"><i class="fas fa-broom"></i> {{ app()->getLocale() === 'ar' ? 'تنظيف وخدمات ناعمة' : 'Cleaning & Soft Services' }}</span>
                                <span class="seo-chip"><i class="fas fa-screwdriver-wrench"></i> {{ app()->getLocale() === 'ar' ? 'دعم HVAC / MEP' : 'HVAC / MEP Support' }}</span>
                            </div>
                            <div class="seo-cta-group">
                                <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="location_detail_quote_top">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="location_detail_whatsapp_top">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn theme-btn-white" data-psfm-event="call_click" data-psfm-cta="location_detail_call_top">
                                    {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        @include('frontend.locations.partials.local-contact-card', [
                            'localContact' => $localContact,
                            'locationLabel' => $localContact['service_coverage'] ?? $locationLabel,
                        ])
                    </div>
                </div>
            </div>
        </section>

        @include('frontend.component.corporate-readiness', [
            'variant' => 'location',
            'title' => str_contains(strtolower($slug), 'jeddah')
                ? (app()->getLocale() === 'ar' ? 'تنسيق خدمة محلي من مقر PSFM في جدة' : 'Local Service Coordination from PSFM Head Office in Jeddah')
                : (app()->getLocale() === 'ar' ? 'مسار مراجعة خدمة محلية واضح' : 'Clear Local Service Review Path'),
            'intro' => str_contains(strtolower($slug), 'jeddah')
                ? (app()->getLocale() === 'ar' ? 'لأن جدة هي مقر PSFM الرئيسي، يتم إعطاء طلبات جدة عناية خاصة في مراجعة النطاق، سرعة التنسيق، التخطيط للقوى العاملة، وضبط جودة الخدمة.' : 'Because Jeddah is PSFM’s head office city, Jeddah enquiries receive strong focus around scope review, coordination speed, manpower planning, and quality supervision.')
                : (app()->getLocale() === 'ar' ? 'تراجع PSFM طلبات المدن السعودية بناءً على الموقع، نطاق الخدمة، جاهزية الحشد، ومتطلبات التشغيل قبل إعداد عرض السعر.' : 'PSFM reviews Saudi city enquiries based on location, service scope, mobilization readiness, and operating requirements before quotation.'),
            'ctaUrl' => $localizedUrl(route('frontend_Contact_Index') . '?location=' . urlencode($locationLabel) . '&purpose=local-service-review'),
        ])

        <section class="seo-section pt-0">
            <div class="container">
                    <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="seo-list-card h-100">
                            <h2 class="seo-section-title">{{ str_replace(':location', $locationLabel, __('site.locations.relevance_title')) }}</h2>
                            <ul class="seo-list">
                                @foreach ($locationPage['service_focus'] as $focus)
                                    <li>{{ $focus }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="seo-list-card h-100">
                            <h2 class="seo-section-title">{{ __('site.locations.market_title') }}</h2>
                            <ul class="seo-list">
                                <li>{{ $locationPage['summary'] }}</li>
                                <li>{{ $locationPage['market_context'] }}</li>
                                <li>{{ __('site.locations.market_point_one') }}</li>
                                <li>{{ __('site.locations.market_point_two') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card">
                    <h2 class="seo-section-title">{{ __('site.locations.related_services') }}</h2>
                    <div class="seo-link-grid">
                        @foreach ($services as $service)
                            <a href="{{ $localizedUrl(route('frontend_Service_Single', $service->slug)) }}" class="seo-link-card" data-psfm-event="service_link_click" data-psfm-track-only="1" data-psfm-cta="location_detail_related_service_{{ $service->slug }}" data-psfm-service="{{ $service->slug }}">
                                <h3>{{ data_get($serviceNames, $service->slug, $service->title) }}</h3>
                                <p>{{ \App\Support\PublicBlogContent::publicSummary(data_get($serviceSummaries, $service->slug, $service->sort_description)) }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @if (!empty($locationPage['faqs']))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-faq-card">
                        <h2 class="seo-section-title">{{ __('site.locations.faq_title') }}</h2>
                        <div class="accordion" id="locationFaqAccordion">
                            @foreach ($locationPage['faqs'] as $index => $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="locationFaqHeading{{ $index }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#locationFaqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-controls="locationFaqCollapse{{ $index }}">
                                            {{ $faq['question'] }}
                                        </button>
                                    </h3>
                                    <div id="locationFaqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                        aria-labelledby="locationFaqHeading{{ $index }}" data-bs-parent="#locationFaqAccordion">
                                        <div class="accordion-body">
                                            {{ $faq['answer'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if ($blogs->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <h2 class="seo-section-title">{{ __('site.locations.insights_title') }}</h2>
                        <div class="seo-blog-grid">
                            @foreach ($blogs as $blog)
                                <a href="{{ $localizedUrl(route('frontend_Blog_Single', $blog->slug)) }}" class="seo-link-card" data-psfm-event="blog_cta_click" data-psfm-track-only="1" data-psfm-cta="location_detail_related_blog_{{ $blog->slug }}">
                                    <h3>{{ $blog->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags(\App\Support\PublicBlogContent::publicSummary($blog->sort_description) ?? $blog->meta_description ?? ''), 140) }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
