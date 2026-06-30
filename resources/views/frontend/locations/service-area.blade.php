@extends('frontend.layouts.master')
@section('title', $pageName)
@section('meta_title', $landingPage['meta_title'] ?? $pageName)
@section('meta_description', $landingPage['meta_description'] ?? '')
@section('meta_keywords', $landingPage['meta_keywords'] ?? implode(', ', array_filter([
    ($landingPage['headline'] ?? null),
    ($landingPage['service_type'] ?? null),
    ($landingPage['city'] ?? null) ? 'facility management ' . $landingPage['city'] : null,
    ($landingPage['city'] ?? null) ? 'manpower supply ' . $landingPage['city'] : null,
    ($landingPage['city'] ?? null) ? 'cleaning services ' . $landingPage['city'] : null,
    'building maintenance Saudi Arabia',
    'HVAC maintenance Saudi Arabia',
    'PSFM',
])))
@section('meta_robots', $landingPage['meta_robots'] ?? 'index,follow')
@section('og_type', 'article')
@section('canonical', $canonicalUrl ?? route('frontend_Locations_Single', ['location' => $slug]))
@push('page-styles')
    @php
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
@endpush

@push('structured-data')
    @php
        $canonicalUrl = \App\Support\LocalizedSeoUrl::forLocale($canonicalUrl ?? route('frontend_Locations_Single', ['location' => $slug]), app()->getLocale());
        $landingType = $landingType ?? 'location';
        $priorityKeywords = config('psfm_seo.priority_keywords', []);
        $landingOfferCatalog = collect($landingPage['conversion_paths'] ?? config('psfm_seo.conversion_paths', []))
            ->map(fn ($path) => [
                '@type' => 'Offer',
                'name' => $path['label'],
                'description' => $path['description'],
                'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index') . '?service=' . urlencode($landingPage['headline']) . '&purpose=' . urlencode($path['purpose'] ?? \Illuminate\Support\Str::slug($path['label'])), app()->getLocale()),
            ])->values()->all();
        $breadcrumbParentName = $landingType === 'service-area' ? __('site.navigation.services') : __('site.navigation.locations');
        $breadcrumbParentUrl = \App\Support\LocalizedSeoUrl::forLocale($landingType === 'service-area' ? route('frontend_Service_Index') : route('frontend_Locations_Index'), app()->getLocale());
        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $landingPage['headline'],
            'serviceType' => $landingPage['service_type'] ?? $landingPage['headline'],
            'description' => $landingPage['meta_description'] ?? $landingPage['summary'],
            'provider' => [
                '@type' => 'Organization',
                'name' => App\Models\WebsiteInfo::first()->website_name,
                '@id' => route('home_Index') . '#organization',
                'telephone' => config('psfm.contact.phone_display'),
                'email' => config('psfm.contact.email'),
            ],
            'areaServed' => $schemaAreaServed,
            'url' => $canonicalUrl,
            'audience' => [
                '@type' => 'BusinessAudience',
                'audienceType' => 'Saudi Arabia procurement, operations, facility, hospitality, industrial, and project clients',
            ],
            'keywords' => implode(', ', $priorityKeywords),
        ];

        if (!empty($localContact['opening_hours_schema'])) {
            $serviceSchema['hoursAvailable'] = $localContact['opening_hours_schema'];
        }

        if (!empty($landingOfferCatalog)) {
            $serviceSchema['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => 'PSFM quotation and site review paths',
                'itemListElement' => $landingOfferCatalog,
            ];
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale())],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $breadcrumbParentName, 'item' => $breadcrumbParentUrl],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $landingPage['headline'], 'item' => $canonicalUrl],
            ],
        ];

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($landingPage['faqs'] ?? [])->map(fn($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $contact = config('psfm.contact');
        $serviceNames = trans('site.service_names');
        $serviceSummaries = trans('site.service_summaries');
        $localizedContractOptions = trans('site.seo_landing.contract_options');
        $contractOptions = $landingPage['contract_options'] ?? $localizedContractOptions;
        $authorityProof = collect($landingPage['authority_proof'] ?? config('psfm_seo.authority_proof', []));
        $conversionPaths = collect($landingPage['conversion_paths'] ?? config('psfm_seo.conversion_paths', []));
        $localChallenges = $landingPage['local_challenges'] ?? [];
        $serviceScope = $landingPage['service_scope'] ?? [];
        $procurementChecklist = $landingPage['procurement_checklist'] ?? [];
        $landingContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index') . '?service=' . urlencode($landingPage['headline']) . '&location=' . urlencode($landingPage['city'] ?? 'Saudi Arabia'), app()->getLocale());
        $localizedUrl = fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $isCanonicalManpowerLanding = in_array($slug, ['manpower-supply-company-riyadh', 'manpower-supply-company-jeddah'], true);
    @endphp

    <div class="site-breadcrumb psfm-corporate-breadcrumb {{ $isCanonicalManpowerLanding ? 'psfm-manpower-conversion-breadcrumb' : '' }}">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h1 class="breadcrumb-title">{{ $landingPage['headline'] }}</h1>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li><a href="{{ $breadcrumbParentUrl }}">{{ $breadcrumbParentName }}</a></li>
                    <li class="active">{{ $landingPage['headline'] }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $landingPage['summary'] ?? $landingPage['meta_description'] ?? '' }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مزايا الصفحة المحلية' : 'Local page strengths' }}">
                    <span><i class="fa-solid fa-location-dot"></i>{{ str_contains(strtolower($slug), 'jeddah') ? (app()->getLocale() === 'ar' ? 'مقر جدة' : 'Jeddah Head Office') : (app()->getLocale() === 'ar' ? 'تغطية سعودية' : 'Saudi Coverage') }}</span>
                    <span><i class="fa-solid fa-clipboard-check"></i>{{ app()->getLocale() === 'ar' ? 'مراجعة النطاق' : 'Scope Review' }}</span>
                    <span><i class="fa-solid fa-user-shield"></i>{{ app()->getLocale() === 'ar' ? 'إشراف جودة' : 'Quality Supervision' }}</span>
                </div>
                @if ($isCanonicalManpowerLanding)
                    <div class="psfm-manpower-breadcrumb-actions" aria-label="{{ app()->getLocale() === 'ar' ? 'إجراءات طلب عرض السعر' : 'Manpower quote actions' }}">
                        <a href="{{ $landingContactUrl }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_area_breadcrumb_quote">
                            {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_area_breadcrumb_whatsapp">
                            {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="seo-page {{ $isCanonicalManpowerLanding ? 'psfm-manpower-conversion-page' : '' }}" data-psfm-city="{{ $landingPage['city'] ?? '' }}">
        <section class="seo-section">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <div class="seo-card seo-hero">
                            <span class="seo-kicker">{{ __('site.seo_landing.hero_kicker') }}</span>
                            <p class="seo-section-title mb-3">{{ $landingPage['headline'] }}</p>
                            <p>{{ $landingPage['summary'] }}</p>
                            @if (!empty($landingPage['arabic_support']))
                                <p class="seo-arabic-support" dir="rtl">{{ $landingPage['arabic_support'] }}</p>
                            @endif
                            <div class="seo-chip-row">
                                <span class="seo-chip"><i class="fas fa-map-marker-alt"></i> {{ $landingPage['city'] }}</span>
                                <span class="seo-chip"><i class="fas fa-building"></i> {{ __('site.seo_landing.chip_sector') }}</span>
                                <span class="seo-chip"><i class="fas fa-headset"></i> {{ __('site.seo_landing.chip_quote') }}</span>
                            </div>
                            <div class="seo-cta-group">
                                <a href="{{ $landingContactUrl }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_area_quote_top">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_area_whatsapp_top">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn theme-btn-white" data-psfm-event="call_click" data-psfm-cta="service_area_call_top">
                                    {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        @include('frontend.locations.partials.local-contact-card', [
                            'localContact' => $localContact,
                            'locationLabel' => $localContact['service_coverage'] ?? $landingPage['city'],
                        ])
                    </div>
                </div>
            </div>
        </section>

        @include('frontend.component.corporate-readiness', [
            'variant' => 'service-area',
            'title' => str_contains(strtolower($slug), 'jeddah')
                ? (app()->getLocale() === 'ar' ? 'مراجعة نطاق الخدمة في جدة قبل عرض السعر' : 'Jeddah Service Scope Review Before Quotation')
                : (app()->getLocale() === 'ar' ? 'مراجعة نطاق الخدمة قبل عرض السعر' : 'Service Scope Review Before Quotation'),
            'intro' => app()->getLocale() === 'ar'
                ? 'تساعد PSFM العملاء على تحويل متطلبات الخدمة المحلية إلى نطاق واضح يشمل نوع المنشأة، جدول التشغيل، القوى العاملة، الإشراف، السلامة، والاستجابة المطلوبة.'
                : 'PSFM helps clients turn local service requirements into a clear scope covering facility type, operating schedule, manpower, supervision, safety, and required response.',
            'ctaUrl' => $landingContactUrl . '&purpose=scope-review',
            'secondaryUrl' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah')),
        ])

        @if (str_contains(strtolower($slug), 'jeddah'))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card jeddah-buyer-intent-card">
                        <div class="seo-section-heading">
                            <span class="seo-kicker">{{ app()->getLocale() === 'ar' ? 'أولوية سوق جدة' : 'Jeddah Buyer Intent' }}</span>
                            <h2 class="seo-section-title">
                                {{ app()->getLocale() === 'ar'
                                    ? 'خدمات موجهة لمديري المرافق والمشتريات في جدة'
                                    : 'Service Planning for Jeddah Facility Managers and Procurement Teams' }}
                            </h2>
                            <p>
                                {{ app()->getLocale() === 'ar'
                                    ? 'تستهدف صفحات جدة احتياجات الشراء الفعلية للمنشآت التي تحتاج إلى نطاق واضح، قوى عاملة مناسبة، إشراف، وجدول تنفيذ قابل للمراجعة.'
                                    : 'PSFM Jeddah pages are built around real buying questions: facility type, service frequency, manpower quantity, supervision needs, site access, urgency, and contract duration.' }}
                            </p>
                        </div>
                        <div class="jeddah-buyer-grid">
                            @foreach ((app()->getLocale() === 'ar' ? [
                                ['title' => 'الفنادق والضيافة', 'body' => 'تنظيف، تدبير، صيانة، وتنسيق قوى عاملة يحافظ على جاهزية المناطق التشغيلية والضيوف.'],
                                ['title' => 'المكاتب والمباني التجارية', 'body' => 'دعم يومي للنظافة والصيانة وHVAC والمساندة التشغيلية وفق ساعات العمل والوصول.'],
                                ['title' => 'المستودعات واللوجستيات', 'body' => 'قوى عاملة، تحميل وتنزيل، تنظيف، ودعم مرافق للعمليات اليومية أو متطلبات المشاريع.'],
                                ['title' => 'المجمعات والمواقع السكنية', 'body' => 'تدبير وتنظيف وصيانة مباني وتنسيق استجابة يحافظ على راحة السكان واستمرارية الموقع.'],
                                ['title' => 'التجزئة والمولات', 'body' => 'تنظيف تجاري وصيانة ودعم مناطق عامة حسب كثافة التشغيل وساعات الزيارة.'],
                                ['title' => 'مواقع المشاريع والمقاولين', 'body' => 'قوى عاملة ودعم مدني وتنظيف وتجهيز موقع حسب النطاق والجدول ومتطلبات السلامة.'],
                            ] : [
                                ['title' => 'Hotels and Hospitality', 'body' => 'Cleaning, housekeeping, maintenance, and workforce coordination for guest-facing and back-of-house operations.'],
                                ['title' => 'Offices and Commercial Buildings', 'body' => 'Daily cleaning, maintenance, HVAC, and facility support planned around business hours and site access.'],
                                ['title' => 'Warehouses and Logistics Sites', 'body' => 'Manpower, loading support, cleaning, and facility coordination for daily operations or project needs.'],
                                ['title' => 'Compounds and Managed Housing', 'body' => 'Housekeeping, cleaning, building maintenance, and response coordination for resident comfort and continuity.'],
                                ['title' => 'Retail and Mall Facilities', 'body' => 'Commercial cleaning, maintenance, and public-area support aligned with footfall and operating schedules.'],
                                ['title' => 'Project and Contractor Sites', 'body' => 'Manpower, civil works support, site cleaning, and mobilization planning around scope, schedule, and safety needs.'],
                            ]) as $segment)
                                <article class="jeddah-buyer-card">
                                    <h3>{{ $segment['title'] }}</h3>
                                    <p>{{ $segment['body'] }}</p>
                                </article>
                            @endforeach
                        </div>
                        <div class="jeddah-buyer-actions">
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah')) }}" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="service_area_jeddah_buyer_facility_management">{{ app()->getLocale() === 'ar' ? 'شركة إدارة مرافق في جدة' : 'Facility Management Company in Jeddah' }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'manpower-supply-company-jeddah')) }}" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="service_area_jeddah_buyer_manpower_supply">{{ app()->getLocale() === 'ar' ? 'توريد عمالة في جدة' : 'Manpower Supply Company in Jeddah' }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'commercial-cleaning-services-jeddah')) }}" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="service_area_jeddah_buyer_commercial_cleaning">{{ app()->getLocale() === 'ar' ? 'تنظيف تجاري في جدة' : 'Commercial Cleaning in Jeddah' }}</a>
                            <a href="{{ $landingContactUrl . '&purpose=jeddah-quotation' }}" data-psfm-event="quote_click" data-psfm-cta="service_area_jeddah_quote">{{ app()->getLocale() === 'ar' ? 'اطلب عرض جدة' : 'Request Jeddah Quote' }}</a>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="seo-section pt-0">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="seo-list-card h-100">
                            <h2 class="seo-section-title">{{ __('site.seo_landing.services_available') }}</h2>
                            <ul class="seo-list">
                                @foreach ($landingPage['service_focus'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="seo-list-card h-100">
                            <h2 class="seo-section-title">{{ __('site.seo_landing.industries_served') }}</h2>
                            <ul class="seo-list">
                                @foreach ($landingPage['industries'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="seo-list-card h-100">
                            <h2 class="seo-section-title">{{ __('site.seo_landing.why_psfm') }}</h2>
                            <ul class="seo-list">
                                @foreach ($landingPage['why_psfm'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if (!empty($localChallenges) || !empty($serviceScope) || !empty($procurementChecklist))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <div class="seo-section-heading">
                            <span class="seo-kicker">{{ app()->getLocale() === 'ar' ? 'تخطيط محلي' : 'Local Service Planning' }}</span>
                            <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'مراجعة المدينة والنطاق قبل عرض السعر' : 'City-Specific Scope Review Before Quotation' }}</h2>
                            <p>{{ app()->getLocale() === 'ar' ? 'تساعد هذه النقاط فرق المشتريات والعمليات على تحديد نطاق الخدمة قبل طلب عرض السعر.' : 'These points help procurement and operations teams define the service scope before requesting a quotation.' }}</p>
                        </div>
                        <div class="row g-4">
                            @if (!empty($localChallenges))
                                <div class="col-lg-4">
                                    <div class="seo-list-card h-100">
                                        <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'تحديات شائعة' : 'Common Local Challenges' }}</h2>
                                        <ul class="seo-list">
                                            @foreach ($localChallenges as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($serviceScope))
                                <div class="col-lg-4">
                                    <div class="seo-list-card h-100">
                                        <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'نطاق الخدمة' : 'Service Scope' }}</h2>
                                        <ul class="seo-list">
                                            @foreach ($serviceScope as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($procurementChecklist))
                                <div class="col-lg-4">
                                    <div class="seo-list-card h-100">
                                        <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'قائمة المشتريات' : 'Procurement Checklist' }}</h2>
                                        <ul class="seo-list">
                                            @foreach ($procurementChecklist as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if (!empty($landingPage['market_clusters']))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <div class="seo-section-heading">
                            <span class="seo-kicker">{{ app()->getLocale() === 'ar' ? 'مصفوفة البحث المحلية' : 'Service + City + Sector Coverage' }}</span>
                            <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'تغطية خدمات PSFM للقطاعات والمدن الرئيسية' : 'PSFM Coverage for Core Services, Priority Cities, and Business Sectors' }}</h2>
                            <p>{{ app()->getLocale() === 'ar' ? 'تجمع هذه الصفحة بين إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة مع أهم مدن وقطاعات المملكة بطريقة طبيعية وغير مكررة.' : 'This page connects facility management, manpower supply, cleaning, and maintenance with Saudi Arabia, Jeddah, Riyadh, Dammam, Khobar, Makkah, and core commercial, industrial, hospitality, warehouse, and construction sectors.' }}</p>
                        </div>
                        <div class="seo-cluster-grid">
                            @foreach ($landingPage['market_clusters'] as $cluster)
                                <article class="seo-cluster-card">
                                    <span>{{ $cluster['sector'] }}</span>
                                    <h3>{{ $cluster['title'] }}</h3>
                                    <p>{{ $cluster['copy'] }}</p>
                                    <div class="seo-cluster-meta">
                                        <small><i class="fa-solid fa-layer-group"></i> {{ $cluster['services'] }}</small>
                                        <small><i class="fa-solid fa-location-dot"></i> {{ $cluster['cities'] }}</small>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if ($authorityProof->isNotEmpty() || $conversionPaths->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <div class="seo-section-heading">
                            <span class="seo-kicker">{{ app()->getLocale() === 'ar' ? 'إثبات الثقة والتحويل' : 'Authority & Conversion Path' }}</span>
                            <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'لماذا تعتبر هذه الصفحة جاهزة لقرار الشراء' : 'Buyer-Ready Proof for Saudi Facility and Manpower Decisions' }}</h2>
                            <p>{{ app()->getLocale() === 'ar' ? 'توضح PSFM طريقة مراجعة النطاق، الإشراف، الاستجابة، وخيارات التعاقد قبل إعداد عرض السعر.' : 'PSFM gives procurement and operations teams a clear path to review scope, supervision, response needs, and suitable contract models before quotation.' }}</p>
                        </div>
                        @if ($authorityProof->isNotEmpty())
                            <div class="row g-3 mb-4">
                                @foreach ($authorityProof as $proof)
                                    <div class="col-md-6">
                                        <div class="seo-link-card h-100">
                                            <h3><i class="fas fa-check-circle text-danger me-2"></i>{{ $proof['title'] }}</h3>
                                            <p>{{ $proof['description'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if ($conversionPaths->isNotEmpty())
                            <div class="seo-link-grid">
                                @foreach ($conversionPaths as $path)
                                    @php
                                        $pathUrl = $landingContactUrl . '&purpose=' . urlencode($path['purpose'] ?? \Illuminate\Support\Str::slug($path['label']));
                                    @endphp
                                    <a href="{{ $pathUrl }}" class="seo-link-card" data-psfm-event="conversion_path_click" data-psfm-cta="service_area_conversion_path_{{ $loop->iteration }}">
                                        <h3>{{ $path['label'] }}</h3>
                                        <p>{{ $path['description'] }}</p>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if ($services->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <h2 class="seo-section-title">{{ __('site.seo_landing.related_services') }}</h2>
                        <div class="seo-link-grid">
                            @foreach ($services as $service)
                                <a href="{{ $localizedUrl(route('frontend_Service_Single', $service->slug)) }}" class="seo-link-card" data-psfm-event="service_link_click" data-psfm-track-only="1" data-psfm-cta="service_area_related_service_{{ $service->slug }}" data-psfm-service="{{ $service->slug }}">
                                    <h3>{{ data_get($serviceNames, $service->slug, $service->title) }}</h3>
                                    <p>{{ \App\Support\PublicBlogContent::publicSummary(data_get($serviceSummaries, $service->slug, $service->sort_description)) }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if (!empty($contractOptions))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <h2 class="seo-section-title">{{ __('site.seo_landing.contract_support') }}</h2>
                        <div class="seo-chip-row">
                            @foreach ($contractOptions as $option)
                                <span class="seo-chip"><i class="fas fa-check-circle"></i> {{ $option }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card">
                    <h2 class="seo-section-title">{{ __('site.seo_landing.internal_links') }}</h2>
                    <div class="seo-link-grid">
                        <a href="{{ $localizedUrl(route('home_Index')) }}" class="seo-link-card">
                            <h3>{{ __('site.navigation.home') }}</h3>
                            <p>{{ __('site.seo_landing.home_link_copy') }}</p>
                        </a>
                        <a href="{{ $localizedUrl(route('frontend_Service_Index')) }}" class="seo-link-card" data-psfm-event="service_link_click" data-psfm-track-only="1" data-psfm-cta="service_area_internal_services">
                            <h3>{{ __('site.navigation.services') }}</h3>
                            <p>{{ __('site.seo_landing.services_link_copy') }}</p>
                        </a>
                        <a href="{{ $landingContactUrl }}" class="seo-link-card" data-psfm-event="quote_click" data-psfm-cta="service_area_internal_contact">
                            <h3>{{ __('site.seo_landing.contact_link_title') }}</h3>
                            <p>{{ __('site.seo_landing.contact_link_copy') }}</p>
                        </a>
                        @foreach (($relatedLocationPages ?? collect())->take(3) as $relatedSlug => $relatedPage)
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', ['location' => $relatedSlug])) }}" class="seo-link-card" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="service_area_related_location_{{ $relatedSlug }}">
                                <h3>{{ $relatedPage['headline'] }}</h3>
                                <p>{{ $relatedPage['meta_description'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-faq-card">
                    <h2 class="seo-section-title">{{ __('site.seo_landing.faq_title') }}</h2>
                    <div class="accordion" id="serviceAreaFaqAccordion">
                        @foreach ($landingPage['faqs'] as $index => $faq)
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="serviceAreaFaqHeading{{ $index }}">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#serviceAreaFaqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-controls="serviceAreaFaqCollapse{{ $index }}">
                                        {{ $faq['question'] }}
                                    </button>
                                </h3>
                                <div id="serviceAreaFaqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                    aria-labelledby="serviceAreaFaqHeading{{ $index }}" data-bs-parent="#serviceAreaFaqAccordion">
                                    <div class="accordion-body">{{ $faq['answer'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-banner">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7">
                            <span class="seo-kicker bg-white text-danger">{{ __('site.seo_landing.cta_kicker') }}</span>
                            <h2>{{ __('site.seo_landing.cta_title', ['location' => $landingPage['city']]) }}</h2>
                            <p class="mb-0">{{ __('site.seo_landing.cta_copy') }}</p>
                        </div>
                        <div class="col-lg-5">
                            <div class="seo-cta-group justify-content-lg-end">
                                <a href="{{ $landingContactUrl }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_area_quote_bottom">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_area_whatsapp_bottom">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="{{ $landingContactUrl . '&purpose=site-visit' }}" class="theme-btn theme-btn-white" data-psfm-event="quote_click" data-psfm-cta="service_area_site_visit_bottom">
                                    {{ __('site.buttons.talk_to_team') }} <i class="far fa-calendar-check"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
