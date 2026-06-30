@extends('frontend.layouts.master')
@section('title', __('site.navigation.services'))
@section('meta_title', app()->getLocale() === 'ar'
    ? 'خدمات إدارة المرافق والقوى العاملة والتنظيف والدعم الفني | PSFM'
    : 'Facility Management & Manpower Services Saudi Arabia | PSFM')
@section('meta_description', app()->getLocale() === 'ar'
    ? 'قارن خدمات PSFM لإدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والـ HVAC والـ MEP والأعمال المدنية للمواقع التجارية في السعودية.'
    : 'Compare PSFM facility management, manpower supply, cleaning, housekeeping, HVAC, MEP, civil works, and maintenance services for Saudi commercial sites.')
@section('meta_keywords', app()->getLocale() === 'ar'
    ? 'خدمات إدارة المرافق السعودية, توريد قوى عاملة السعودية, خدمات تنظيف جدة, صيانة مباني السعودية, صيانة HVAC السعودية, خدمات MEP السعودية, أعمال مدنية السعودية, PSFM'
    : 'facility management services Saudi Arabia, manpower supply Saudi Arabia, cleaning services Jeddah, housekeeping services KSA, building maintenance Saudi Arabia, HVAC maintenance Saudi Arabia, MEP services KSA, civil works Saudi Arabia, PSFM')
@section('canonical', route('frontend_Service_Index'))
@push('page-styles')
    @php
        $psfmServiceIndexCssPath = file_exists(public_path('frontend/assets/css/psfm-service-index.min.css')) ? 'frontend/assets/css/psfm-service-index.min.css' : 'frontend/assets/css/psfm-service-index.css';
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmServiceIndexCssPath) }}?v={{ file_exists(public_path($psfmServiceIndexCssPath)) ? filemtime(public_path($psfmServiceIndexCssPath)) : time() }}">
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
@endpush
@php
    $serviceAreaUrl = static function (string $slug): string {
        return in_array($slug, config('psfm_seo.canonical_local_seo_slugs', []), true)
            ? route('frontend_Locations_Single', ['location' => $slug])
            : route('frontend_ServiceArea_Single', ['landing' => $slug]);
    };
    $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
@endphp
@push('structured-data')
    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home_Index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => __('site.navigation.services'), 'item' => route('frontend_Service_Index')],
            ],
        ];
        $serviceCollectionSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => app()->getLocale() === 'ar' ? 'خدمات PSFM' : 'PSFM Facility Management and Manpower Services',
            'itemListElement' => collect($serviceCards ?? [])->values()->map(fn($card, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $card['title'],
                'url' => route('frontend_Service_Single', $card['service']->slug),
            ])->all(),
        ];
        $serviceAreaCollectionSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => app()->getLocale() === 'ar' ? 'صفحات خدمات PSFM المتخصصة' : 'PSFM Specialized Service Landing Pages',
            'itemListElement' => collect($serviceAreaPages ?? [])->map(fn($page, $slug) => [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => $page['headline'] ?? $page['service_type'] ?? 'PSFM Service Area',
                'url' => $serviceAreaUrl($slug),
            ])->values()->map(function ($item, $index) {
                $item['position'] = $index + 1;
                return $item;
            })->all(),
        ];
        $serviceIndexFaqs = app()->getLocale() === 'ar'
            ? [
                ['question' => 'ما الخدمات التي تقدمها PSFM للشركات في السعودية؟', 'answer' => 'تقدم PSFM خدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة الفنية وMEP والأعمال المدنية ودعم المشاريع حسب نطاق العمل ومتطلبات الموقع.'],
                ['question' => 'هل يمكن طلب أكثر من خدمة ضمن عرض سعر واحد؟', 'answer' => 'نعم، يمكن للعملاء طلب خدمات متكاملة مثل القوى العاملة والتنظيف والصيانة والدعم الفني ضمن نطاق واحد إذا كانت متطلبات الموقع تحتاج إلى تنسيق متعدد الخدمات.'],
                ['question' => 'هل تدعم PSFM عملاء جدة بشكل مباشر؟', 'answer' => 'نعم، يقع المقر الرئيسي لـ PSFM في جدة، وتدعم الشركة طلبات المنشآت التجارية والصناعية والضيافة والمشاريع من خلال مراجعة النطاق وجدول الخدمة واحتياج القوى العاملة.'],
                ['question' => 'كيف أطلب عرض سعر من PSFM؟', 'answer' => 'يمكنك إرسال طلب عبر نموذج التواصل أو واتساب مع توضيح موقع الخدمة ونوع الخدمة وحجم القوى العاملة والمدة المطلوبة ليتم مراجعة الطلب من الفريق المختص.'],
            ]
            : [
                ['question' => 'What services does PSFM provide for businesses in Saudi Arabia?', 'answer' => 'PSFM provides facility management, manpower supply, cleaning, housekeeping, technical maintenance, MEP, civil works, and project support based on client scope and site requirements.'],
                ['question' => 'Can clients request multiple services in one quotation?', 'answer' => 'Yes. Clients can request integrated support such as manpower, cleaning, maintenance, and technical services under one reviewed scope where the site requires multi-service coordination.'],
                ['question' => 'Does PSFM support Jeddah clients directly?', 'answer' => 'Yes. PSFM is headquartered in Jeddah and supports commercial, industrial, hospitality, and project clients by reviewing scope, service schedule, manpower level, and operational needs.'],
                ['question' => 'How can I request a quotation from PSFM?', 'answer' => 'Submit an enquiry through the contact form or WhatsApp with the service location, required service type, manpower level if applicable, and expected contract duration for review by the PSFM team.'],
            ];
        $serviceFaqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($serviceIndexFaqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ])->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($serviceCollectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if (!empty($serviceAreaCollectionSchema['itemListElement']))
        <script type="application/ld+json">{!! json_encode($serviceAreaCollectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    <script type="application/ld+json">{!! json_encode($serviceFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@section('content')
    @php
        $contact = config('psfm.contact');
        $serviceNames = trans('site.service_names');
        $serviceSummaries = trans('site.service_summaries');
        $serviceCards = collect($serviceCards ?? []);
        $serviceGroupOrder = app()->getLocale() === 'ar'
            ? ['خدمات إدارة المرافق والخدمات المساندة', 'الخدمات الفنية والصيانة', 'توريد القوى العاملة', 'دعم المقاولات والمشاريع']
            : ['Soft FM Services', 'Hard FM / Technical Services', 'Manpower Supply', 'Contracting & Project Support'];
        $serviceGroupDescriptions = app()->getLocale() === 'ar'
            ? [
                'خدمات إدارة المرافق والخدمات المساندة' => 'خدمات إدارة المرافق والنظافة والتدبير لدعم المنشآت التجارية والضيافة والمشاريع.',
                'الخدمات الفنية والصيانة' => 'دعم صيانة المباني والتكييف والكهرباء والسباكة واحتياجات MEP التشغيلية.',
                'توريد القوى العاملة' => 'توريد قوى عاملة منظمة للعمليات اليومية والمستودعات والفعاليات ومتطلبات المواقع.',
                'دعم المقاولات والمشاريع' => 'دعم للأعمال المدنية والمواقع الصناعية والمعدات الثقيلة ومتطلبات المشاريع.',
            ]
            : [
                'Soft FM Services' => 'Facility management, cleaning, and housekeeping support for commercial, hospitality, and project environments.',
                'Hard FM / Technical Services' => 'Building maintenance, AC/HVAC, electrical, plumbing, and MEP support for operational continuity.',
                'Manpower Supply' => 'Supervised workforce solutions for site operations, logistics, events, and client-facing teams.',
                'Contracting & Project Support' => 'Civil works, industrial support, heavy equipment coordination, and project-based site assistance.',
            ];
        $serviceGroups = $serviceCards
            ->groupBy(fn ($card) => $card['group'] ?? (app()->getLocale() === 'ar' ? 'خدمات PSFM' : 'PSFM Services'))
            ->sortBy(fn ($cards, $group) => array_search($group, $serviceGroupOrder, true) === false ? 99 : array_search($group, $serviceGroupOrder, true));
        $serviceIndexFaqs = $serviceIndexFaqs ?? (app()->getLocale() === 'ar'
            ? [
                ['question' => 'ما الخدمات التي تقدمها PSFM للشركات في السعودية؟', 'answer' => 'تقدم PSFM خدمات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة الفنية وMEP والأعمال المدنية ودعم المشاريع حسب نطاق العمل ومتطلبات الموقع.'],
                ['question' => 'هل يمكن طلب أكثر من خدمة ضمن عرض سعر واحد؟', 'answer' => 'نعم، يمكن للعملاء طلب خدمات متكاملة مثل القوى العاملة والتنظيف والصيانة والدعم الفني ضمن نطاق واحد إذا كانت متطلبات الموقع تحتاج إلى تنسيق متعدد الخدمات.'],
                ['question' => 'هل تدعم PSFM عملاء جدة بشكل مباشر؟', 'answer' => 'نعم، يقع المقر الرئيسي لـ PSFM في جدة، وتدعم الشركة طلبات المنشآت التجارية والصناعية والضيافة والمشاريع من خلال مراجعة النطاق وجدول الخدمة واحتياج القوى العاملة.'],
                ['question' => 'كيف أطلب عرض سعر من PSFM؟', 'answer' => 'يمكنك إرسال طلب عبر نموذج التواصل أو واتساب مع توضيح موقع الخدمة ونوع الخدمة وحجم القوى العاملة والمدة المطلوبة ليتم مراجعة الطلب من الفريق المختص.'],
            ]
            : [
                ['question' => 'What services does PSFM provide for businesses in Saudi Arabia?', 'answer' => 'PSFM provides facility management, manpower supply, cleaning, housekeeping, technical maintenance, MEP, civil works, and project support based on client scope and site requirements.'],
                ['question' => 'Can clients request multiple services in one quotation?', 'answer' => 'Yes. Clients can request integrated support such as manpower, cleaning, maintenance, and technical services under one reviewed scope where the site requires multi-service coordination.'],
                ['question' => 'Does PSFM support Jeddah clients directly?', 'answer' => 'Yes. PSFM is headquartered in Jeddah and supports commercial, industrial, hospitality, and project clients by reviewing scope, service schedule, manpower level, and operational needs.'],
                ['question' => 'How can I request a quotation from PSFM?', 'answer' => 'Submit an enquiry through the contact form or WhatsApp with the service location, required service type, manpower level if applicable, and expected contract duration for review by the PSFM team.'],
            ]);
    @endphp    {{-- <!-- Page Banner --> --}}
    <style>
        @media (max-width: 575.98px) {
            html,
            body,
            main.main,
            .psfm-corporate-breadcrumb,
            .psfm-corporate-breadcrumb .site-breadcrumb-wrapper,
            .psfm-services-page {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .psfm-corporate-breadcrumb .container,
            .psfm-services-page .container {
                width: 100% !important;
                max-width: 100% !important;
                margin-inline: auto !important;
                padding-inline: 16px !important;
                overflow-x: hidden !important;
            }

            .psfm-services-page .row {
                --bs-gutter-x: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                margin-inline: 0 !important;
            }

            .psfm-services-page .row > *,
            .psfm-services-page [class*="col-"] {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                flex: 0 0 100% !important;
                padding-inline: 0 !important;
            }

            .psfm-corporate-breadcrumb .breadcrumb-title,
            .psfm-corporate-breadcrumb .psfm-breadcrumb-summary,
            .psfm-services-page .site-heading,
            .psfm-services-page .site-heading h1,
            .psfm-services-page .site-heading p,
            .psfm-buying-panel-head,
            .psfm-buying-panel-head h2,
            .psfm-buying-panel-head p {
                width: 100% !important;
                max-width: 100% !important;
                white-space: normal !important;
                overflow-wrap: break-word !important;
                word-break: normal !important;
            }

            .psfm-corporate-breadcrumb .psfm-breadcrumb-summary,
            .psfm-services-page .site-heading p {
                max-width: min(100%, 300px) !important;
                margin-inline: auto !important;
            }

            .psfm-services-page .site-heading h1 {
                max-width: min(100%, 300px) !important;
                margin-inline: auto !important;
            }

            .psfm-buying-panel-head h2,
            .psfm-buying-panel-head p {
                max-width: min(100%, 326px) !important;
            }

            .psfm-services-page .site-heading h1 {
                font-size: clamp(1.58rem, 8vw, 2rem) !important;
                line-height: 1.15 !important;
            }

            .psfm-corporate-breadcrumb .psfm-breadcrumb-chips {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) !important;
                width: 100% !important;
                max-width: 100% !important;
                gap: 8px !important;
            }

            .psfm-corporate-breadcrumb .psfm-breadcrumb-chips span {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                justify-content: center !important;
                text-align: center !important;
                white-space: normal !important;
            }

            .psfm-service-buying-panel,
            .psfm-service-seo-routes {
                width: 100% !important;
                max-width: 100% !important;
                margin-inline: 0 !important;
                padding: 20px 16px !important;
                overflow: hidden !important;
            }

            .psfm-buying-grid,
            .psfm-service-route-grid {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .psfm-buying-card,
            .psfm-service-route-card {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                min-height: 0 !important;
            }
        }
    </style>
    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ __('site.navigation.services') }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li class="active">{{ __('site.navigation.services') }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">
                    {{ app()->getLocale() === 'ar'
                        ? 'خدمات إدارة مرافق وقوى عاملة وتنظيف وصيانة مصممة لدعم المنشآت التجارية والصناعية والضيافة في السعودية.'
                        : 'Facility management, manpower, cleaning, and maintenance services built for Saudi commercial, industrial, and hospitality facilities.' }}
                </p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مزايا خدمات PSFM' : 'PSFM service strengths' }}">
                    <span><i class="fa-solid fa-location-dot"></i>{{ app()->getLocale() === 'ar' ? 'مقر جدة' : 'Jeddah Head Office' }}</span>
                    <span><i class="fa-solid fa-user-shield"></i>{{ app()->getLocale() === 'ar' ? 'إشراف جودة' : 'Quality Supervision' }}</span>
                    <span><i class="fa-solid fa-bolt"></i>{{ app()->getLocale() === 'ar' ? 'استجابة سريعة' : 'Fast Response' }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}


    {{-- <!-- Our Service Start --> --}}
    <div class="psfm-services-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="site-heading text-center">
                        <span class="site-title-tagline">{{ __('site.navigation.core_services') }}</span>
                        <h1 class="site-title text-dark">{{ app()->getLocale() === 'ar' ? 'دعم تشغيلي مصمم للأعمال والمواقع في السعودية' : 'Operational Support Built for Saudi Businesses' }}</h1>
                        <p class="text-dark">
                            {{ app()->getLocale() === 'ar'
                                ? 'استعرض خدمات إدارة المرافق وتوريد القوى العاملة والصيانة الفنية والنظافة ودعم المشاريع للمنشآت التجارية والصناعية والضيافة وعمليات المواقع في أنحاء المملكة.'
                                : 'Explore our facility management, manpower, technical maintenance, cleaning, and project support services for commercial, industrial, hospitality, and site-based operations across Saudi Arabia.' }}
                        </p>
                        <div class="mt-4 d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_index_quote_top">
                                {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                            </a>
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_index_whatsapp_top">
                                {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <section class="psfm-service-buying-panel" aria-labelledby="service-buying-path-title">
                <div class="psfm-buying-panel-head">
                    <span>{{ app()->getLocale() === 'ar' ? 'اختر مسار الخدمة' : 'Choose the Right Service Route' }}</span>
                    <h2 id="service-buying-path-title">
                        {{ app()->getLocale() === 'ar'
                            ? 'مسارات سريعة لطلبات المشتريات والتشغيل'
                            : 'Fast Paths for Procurement and Operations Requests' }}
                    </h2>
                    <p>
                        {{ app()->getLocale() === 'ar'
                            ? 'اختر أقرب احتياج تشغيلي للوصول إلى صفحة الخدمة المناسبة أو نموذج عرض السعر بدون تغيير أي روابط حالية.'
                            : 'Select the closest operational need to reach the right service page or quotation form without changing existing service URLs.' }}
                    </p>
                </div>
                <div class="psfm-buying-grid">
                    @foreach ((app()->getLocale() === 'ar' ? [
                        ['icon' => 'fa-building-shield', 'title' => 'إدارة مرافق شهرية', 'text' => 'تنسيق متعدد الخدمات للمباني التجارية والضيافة والمواقع التشغيلية.', 'url' => route('frontend_Service_Single', 'facilities-management')],
                        ['icon' => 'fa-users-gear', 'title' => 'توريد قوى عاملة', 'text' => 'فرق تشغيلية ومنظمة لدعم المواقع والمستودعات والمشاريع.', 'url' => route('frontend_Service_Single', 'manpower-supply-services')],
                        ['icon' => 'fa-broom', 'title' => 'تنظيف وتدبير', 'text' => 'نظافة وتدبير للمكاتب والمرافق التجارية والضيافة.', 'url' => route('frontend_Service_Single', 'specialized-cleaning-services')],
                        ['icon' => 'fa-screwdriver-wrench', 'title' => 'صيانة و HVAC/MEP', 'text' => 'دعم صيانة المباني والتكييف والكهرباء والسباكة.', 'url' => route('frontend_Service_Single', 'maintenance-operation-services')],
                        ['icon' => 'fa-helmet-safety', 'title' => 'مشاريع وأعمال مدنية', 'text' => 'دعم أعمال مدنية ومقاولات بسيطة ومواقع المشاريع.', 'url' => route('frontend_Service_Single', 'civil-construction')],
                    ] : [
                        ['icon' => 'fa-building-shield', 'title' => 'Monthly FM support', 'text' => 'Integrated service coordination for commercial buildings, hospitality, and operational sites.', 'url' => route('frontend_Service_Single', 'facilities-management')],
                        ['icon' => 'fa-users-gear', 'title' => 'Manpower supply', 'text' => 'Organized workforce support for sites, warehouses, operations, and projects.', 'url' => route('frontend_Service_Single', 'manpower-supply-services')],
                        ['icon' => 'fa-broom', 'title' => 'Cleaning and housekeeping', 'text' => 'Professional cleaning and housekeeping for offices, commercial facilities, and hospitality sites.', 'url' => route('frontend_Service_Single', 'specialized-cleaning-services')],
                        ['icon' => 'fa-screwdriver-wrench', 'title' => 'Maintenance and HVAC/MEP', 'text' => 'Building maintenance, AC/HVAC, electrical, plumbing, and technical support.', 'url' => route('frontend_Service_Single', 'maintenance-operation-services')],
                        ['icon' => 'fa-helmet-safety', 'title' => 'Projects and civil works', 'text' => 'Civil works, light contracting, repairs, and project site support.', 'url' => route('frontend_Service_Single', 'civil-construction')],
                    ]) as $path)
                        <a class="psfm-buying-card" href="{{ $localizedUrl($path['url']) }}" data-psfm-event="service_route_click" data-psfm-track-only="1" data-psfm-cta="service_index_buying_path">
                            <span><i class="fa-solid {{ $path['icon'] }}"></i></span>
                            <strong>{{ $path['title'] }}</strong>
                            <small>{{ $path['text'] }}</small>
                            <em>{{ app()->getLocale() === 'ar' ? 'عرض الخدمة' : 'View service' }} <i class="far fa-arrow-right"></i></em>
                        </a>
                    @endforeach
                </div>
            </section>
            @if (($serviceAreaPages ?? collect())->isNotEmpty())
                <section class="psfm-service-seo-routes" aria-labelledby="service-seo-routes-title">
                    <div class="psfm-service-seo-head">
                        <span>{{ app()->getLocale() === 'ar' ? 'صفحات خدمات متخصصة' : 'Separated SEO Service Routes' }}</span>
                        <h2 id="service-seo-routes-title">
                            {{ app()->getLocale() === 'ar'
                                ? 'روابط منفصلة لخدمات الصيانة والتنظيف والقوى العاملة'
                                : 'Dedicated URLs for High-Intent Service Searches' }}
                        </h2>
                        <p>
                            {{ app()->getLocale() === 'ar'
                                ? 'هذه الصفحات تدعم البحث المتخصص بدون تكرار صفحات الخدمات الأساسية، وتوجه العملاء إلى نطاق الخدمة الأنسب قبل طلب عرض السعر.'
                                : 'These landing pages support service-specific search intent without duplicating the core service pages, helping buyers reach the right quotation path faster.' }}
                        </p>
                    </div>
                    <div class="psfm-service-route-grid">
                        @foreach ($serviceAreaPages as $slug => $landingPage)
                            <a class="psfm-service-route-card" href="{{ $localizedUrl($serviceAreaUrl($slug)) }}" data-psfm-event="service_route_click" data-psfm-track-only="1" data-psfm-cta="service_index_dedicated_route" data-psfm-service="{{ $slug }}">
                                <span>{{ $landingPage['service_type'] ?? (app()->getLocale() === 'ar' ? 'خدمة PSFM' : 'PSFM Service') }}</span>
                                <h3>{{ $landingPage['headline'] }}</h3>
                                <p>{{ $landingPage['summary'] }}</p>
                                <em>{{ app()->getLocale() === 'ar' ? 'فتح صفحة الخدمة' : 'Open dedicated URL' }} <i class="far fa-arrow-right"></i></em>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
            @foreach ($serviceGroups as $groupTitle => $cards)
                <section class="psfm-service-group" aria-labelledby="service-group-{{ $loop->iteration }}">
                    <div class="psfm-service-group-head">
                        <span>{{ app()->getLocale() === 'ar' ? 'فئة خدمة' : 'Service Group' }}</span>
                        <h2 id="service-group-{{ $loop->iteration }}">{{ $groupTitle }}</h2>
                        <p>{{ $serviceGroupDescriptions[$groupTitle] ?? (app()->getLocale() === 'ar' ? 'خدمات PSFM الأساسية لدعم المنشآت والمشاريع في السعودية.' : 'Core PSFM services for Saudi business, facility, and project requirements.') }}</p>
                    </div>
                    <div class="row psfm-service-grid">
                        @foreach ($cards as $card)
                            @php
                                $item = $card['service'];
                            @endphp
                            <div class="col-md-6 col-xl-4">
                                <article class="psfm-service-card">
                                    <a href="{{ $localizedUrl(route('frontend_Service_Single', $item->slug)) }}" class="psfm-service-media" aria-label="{{ $card['title'] }}" data-psfm-event="service_card_cta_click" data-psfm-cta="service_index_card_media" data-psfm-service="{{ $item->slug }}">
                                        @include('frontend.component.optimized-image', [
                                            'directory' => 'service',
                                            'filename' => $item->image,
                                            'fallbackDirectory' => 'service',
                                            'fallbackFilename' => 'psfm-facility-management-technical-team.jpg',
                                            'alt' => $card['title'] . ' - Premium Support Facility Management Ltd',
                                            'loading' => 'lazy',
                                            'width' => 640,
                                            'height' => 480,
                                            'sizes' => '(max-width: 575px) calc(100vw - 32px), (max-width: 991px) 50vw, 33vw',
                                            'responsiveWidths' => [360, 640, 960, 1200],
                                        ])
                                        <span class="psfm-service-badge">
                                            <i class="fas fa-layer-group"></i>
                                            {{ $card['category'] }}
                                        </span>
                                    </a>
                                    <div class="psfm-service-body">
                                        <span class="psfm-service-icon">
                                            <i class="fa-solid {{ $card['icon'] }}"></i>
                                        </span>
                                        <h3>
                                            <a href="{{ $localizedUrl(route('frontend_Service_Single', $item->slug)) }}">
                                                {{ $card['title'] }}
                                            </a>
                                        </h3>
                                        <p>{{ $card['description'] }}</p>
                                        <span class="psfm-service-benefit">
                                            <i class="fa-solid fa-circle-check"></i>
                                            {{ $card['benefit'] }}
                                        </span>
                                        <div class="psfm-service-actions">
                                            <a href="{{ $localizedUrl(route('frontend_Service_Single', $item->slug)) }}" class="theme-btn theme-btn-white" data-psfm-event="service_card_cta_click" data-psfm-cta="service_index_card_learn_more" data-psfm-service="{{ $item->slug }}">
                                                {{ __('site.buttons.learn_more') }} <i class="far fa-arrow-right"></i>
                                            </a>
                                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_index_card_quote" data-psfm-service="{{ $item->slug }}">
                                                {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
    {{-- <!-- Our Service End --> --}}

    @include('frontend.component.corporate-readiness', [
        'variant' => 'service-index',
        'title' => app()->getLocale() === 'ar'
            ? 'خدمات PSFM جاهزة لمتطلبات المشتريات والتشغيل'
            : 'PSFM Services for Procurement and Operations Teams',
        'intro' => app()->getLocale() === 'ar'
            ? 'من المقر الرئيسي في جدة، تراجع PSFM احتياجات إدارة المرافق والقوى العاملة والتنظيف والصيانة بطريقة تساعد العملاء على تحديد النطاق، الحشد، الإشراف، ومتطلبات السلامة قبل طلب عرض السعر.'
            : 'From the Jeddah head office, PSFM reviews facility management, manpower, cleaning, and maintenance requirements so clients can define scope, mobilization, supervision, and safety expectations before requesting a quote.',
        'ctaUrl' => $localizedUrl(route('frontend_Contact_Index') . '?purpose=service-scope-review'),
    ])

    <section class="seo-section pt-0">
        <div class="container">
            <div class="seo-card">
                <div class="seo-section-heading">
                    <span class="seo-kicker">{{ app()->getLocale() === 'ar' ? 'أسئلة شائعة' : 'Service FAQ' }}</span>
                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'أسئلة مهمة قبل طلب خدمات PSFM' : 'Key Questions Before Requesting PSFM Services' }}</h2>
                    <p>{{ app()->getLocale() === 'ar' ? 'إجابات مختصرة تساعد العملاء في جدة والسعودية على اختيار نطاق الخدمة المناسب وطلب عرض سعر واضح.' : 'Short answers for Jeddah and Saudi Arabia clients preparing a clear facility, manpower, cleaning, or maintenance enquiry.' }}</p>
                </div>
                <div class="row g-4">
                    @foreach ($serviceIndexFaqs as $faq)
                        <div class="col-md-6">
                            <article class="faq-item h-100">
                                <h3>{{ $faq['question'] }}</h3>
                                <p>{{ $faq['answer'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @if (($localSeoPages ?? collect())->isNotEmpty())
        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card city-service-card">
                    <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'استكشف الخدمات حسب المدينة' : 'Explore Services by City' }}</span>
                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'تغطية خدمات PSFM للمنشآت في مدن المملكة' : 'City-Based Facility, Manpower, Cleaning, and Maintenance Coverage' }}</h2>
                    <p>{{ app()->getLocale() === 'ar' ? 'استعرض صفحات التغطية المحلية المنظمة لطلبات إدارة المرافق والقوى العاملة والتنظيف والصيانة في جدة والرياض والدمام والجبيل ومدن المملكة.' : 'Browse PSFM city coverage pages for facility management, manpower supply, cleaning, HVAC, MEP, civil works, and maintenance enquiries across Saudi Arabia.' }}</p>
                    <div class="seo-link-grid city-service-link-grid mt-4">
                        @foreach ($localSeoPages as $slug => $landingPage)
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', $slug)) }}" class="seo-link-card city-service-link" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="service_index_city_service_link">
                                <h3>{{ $landingPage['headline'] }}</h3>
                                <p>{{ $landingPage['summary'] }}</p>
                            </a>
                        @endforeach
                    </div>
                    <div class="seo-cta-group">
                        <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_index_quote_bottom">
                            {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_index_whatsapp_bottom">
                            {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

@endsection

