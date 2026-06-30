@extends('frontend.layouts.master')
@php
    $serviceDefaultMetaKeywords = app()->getLocale() === 'ar'
        ? 'إدارة مرافق السعودية, شركة إدارة مرافق السعودية, توريد قوى عاملة السعودية, خدمات تنظيف السعودية, تدبير فندقي, صيانة HVAC السعودية, خدمات MEP السعودية, صيانة مباني السعودية, أعمال مدنية السعودية, PSFM'
        : 'facility management Saudi Arabia, facility management company Saudi Arabia, manpower supply Saudi Arabia, commercial cleaning Saudi Arabia, housekeeping services, HVAC maintenance Saudi Arabia, MEP services Saudi Arabia, building maintenance KSA, civil works Saudi Arabia, PSFM';
@endphp
@section('title', $pageName)
@section('meta_title', $servicePage['meta_title'] ?? $service->meta_title ?? $pageName)
@section('meta_description', $servicePage['meta_description'] ?? $service->meta_description)
@section('meta_keywords', $servicePage['meta_keywords'] ?? $serviceDefaultMetaKeywords)
@section('meta_image', asset('/media/service') . '/' . ($publicServiceImage ?? $service->image ?? 'default.png'))
@section('og_type', 'article')
@section('canonical', route('frontend_Service_Single', $service->slug))

@php
    $serviceImageFilename = $publicServiceImage ?? $service->image ?? 'default.png';
    $serviceImagePathInfo = pathinfo($serviceImageFilename);
    $serviceImageWebpPath = "media/service/{$serviceImagePathInfo['filename']}.webp";
    $serviceImageFallbackPath = "media/service/{$serviceImageFilename}";
    $serviceImageWebpPublicPath = public_path($serviceImageWebpPath);
    $serviceImageFallbackPublicPath = public_path($serviceImageFallbackPath);
    $serviceImageOptimized = file_exists($serviceImageWebpPublicPath)
        ? asset('/' . $serviceImageWebpPath)
        : asset('/media/service/' . $serviceImageFilename);
    $serviceImageOptimizedVersion = file_exists($serviceImageWebpPublicPath)
        ? filemtime($serviceImageWebpPublicPath)
        : (file_exists($serviceImageFallbackPublicPath) ? filemtime($serviceImageFallbackPublicPath) : null);
    $serviceImagePreload = $serviceImageOptimized . ($serviceImageOptimizedVersion ? '?v=' . $serviceImageOptimizedVersion : '');
    $serviceImageSizes = '(max-width: 575px) calc(100vw - 32px), (max-width: 991px) calc(100vw - 48px), 42vw';
    $serviceImagePreloadSrcset = collect([360, 640, 960, 1200])
        ->map(function ($width) use ($serviceImagePathInfo) {
            $variantPath = "media/service/{$serviceImagePathInfo['filename']}-{$width}w.webp";
            $variantPublicPath = public_path($variantPath);

            return file_exists($variantPublicPath)
                ? asset('/' . $variantPath) . '?v=' . filemtime($variantPublicPath) . " {$width}w"
                : null;
        })
        ->filter()
        ->values()
        ->implode(', ');
@endphp

@push('head')
    <link rel="preload" as="image" href="{{ $serviceImagePreload }}" @if($serviceImagePreloadSrcset) imagesrcset="{{ $serviceImagePreloadSrcset }}" imagesizes="{{ $serviceImageSizes }}" @endif fetchpriority="high">
@endpush

@push('page-styles')
    @php
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
@endpush

@push('structured-data')
    @php
        $serviceFaqs = $servicePage['faqs'] ?? [];
        $serviceLocations = collect($relatedLocations ?? [])->map(function ($location, $slug) {
            return [
                '@type' => 'Place',
                'name' => $location['headline'] ?? ucwords(str_replace('-', ' ', $slug)),
                'url' => route('frontend_Locations_Single', $slug),
            ];
        })->values()->all();
        $priorityKeywords = config('psfm_seo.priority_keywords', []);
        $serviceOfferCatalog = collect($servicePage['conversion_paths'] ?? config('psfm_seo.conversion_paths', []))
            ->map(fn ($path) => [
                '@type' => 'Offer',
                'name' => $path['label'],
                'description' => $path['description'],
                'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index') . '?service=' . urlencode($servicePage['headline'] ?? $service->title) . '&service_slug=' . urlencode($service->slug) . '&purpose=' . urlencode($path['purpose'] ?? \Illuminate\Support\Str::slug($path['label'])), app()->getLocale()),
            ])->values()->all();
        $localizedHomeUrl = \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale());
        $localizedServiceIndexUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Index'), app()->getLocale());
        $localizedServiceUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Single', $service->slug), app()->getLocale());

        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $servicePage['headline'] ?? $service->title,
            'serviceType' => $servicePage['service_type'] ?? $servicePage['headline'] ?? $service->title,
            'description' => $servicePage['meta_description'] ?? strip_tags($service->sort_description),
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => App\Models\WebsiteInfo::first()->website_name,
                'telephone' => config('psfm.contact.phone_display'),
                'email' => config('psfm.contact.email'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => config('psfm.contact.display_address', config('psfm.contact.office')),
                    'addressLocality' => 'Jeddah',
                    'addressCountry' => 'SA',
                ],
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'telephone' => config('psfm.contact.phone_display'),
                        'contactType' => 'Main phone number',
                        'areaServed' => 'SA',
                    ],
                ],
            ],
            'areaServed' => $serviceLocations,
            'url' => $localizedServiceUrl,
            'audience' => [
                '@type' => 'BusinessAudience',
                'audienceType' => 'Saudi Arabia procurement, operations, facility, hospitality, industrial, and project clients',
            ],
            'keywords' => implode(', ', $priorityKeywords),
        ];

        if (!empty($serviceOfferCatalog)) {
            $serviceSchema['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => 'PSFM quotation and service request paths',
                'itemListElement' => $serviceOfferCatalog,
            ];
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
                    'name' => 'Services',
                    'item' => $localizedServiceIndexUrl,
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $servicePage['headline'] ?? $service->title,
                    'item' => $localizedServiceUrl,
                ],
            ],
        ];

        $faqSchema = [];
        if (!empty($serviceFaqs)) {
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => collect($serviceFaqs)->map(fn($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ])->values()->all(),
            ];
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if (!empty($faqSchema))
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
    @php
        $contact = config('psfm.contact');
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $localizedHomeUrl = $localizedUrl(route('home_Index'));
        $localizedServiceIndexUrl = $localizedUrl(route('frontend_Service_Index'));
        $serviceUi = trans('site.service');
        $serviceMarketOptions = trans('site.contact.market_options');
        $serviceMarketOptions = is_array($serviceMarketOptions) ? $serviceMarketOptions : \App\Support\LeadMarket::marketOptions();
        $serviceNameTranslations = trans('site.service_names');
        $serviceSummaryTranslations = trans('site.service_summaries');
        $servicePage = $servicePage ?? null;
        $serviceHeadline = $servicePage['headline'] ?? data_get($serviceNameTranslations, $service->slug, $service->title);
        $serviceSummary = \App\Support\PublicBlogContent::publicSummary($servicePage['summary'] ?? data_get($serviceSummaryTranslations, $service->slug, $service->sort_description));
        $serviceOverviewBody = $servicePage['overview_body'] ?? null;
        $serviceDescriptionHtml = $service->description;
        if (!empty($serviceDescriptionHtml)) {
            $legacyDomain = 'premium-sa.com';
            $legacyPsfmEmail = 'info@' . 'ps-fm.com';
            $officialWebsite = rtrim((string) ($contact['website'] ?? 'https://www.premium-sa.com'), '/');
            if (!preg_match('/^https?:\/\//i', $officialWebsite)) {
                $officialWebsite = 'https://' . ltrim($officialWebsite, '/');
            }
            $officialWebsite = preg_replace('/^https?:\/\/(www\.)?premium-sa\.com$/i', 'https://www.premium-sa.com', $officialWebsite) ?: 'https://www.premium-sa.com';
            $serviceDescriptionHtml = str_ireplace(
                ['info@' . $legacyDomain, $legacyPsfmEmail, $legacyDomain . '@gmail.com', 'http://www.' . $legacyDomain . '/', 'http://' . $legacyDomain . '/', 'http://www.' . $legacyDomain, 'http://' . $legacyDomain, 'www.' . $legacyDomain],
                [$contact['email'], $contact['email'], $contact['email'], $officialWebsite . '/', $officialWebsite . '/', $officialWebsite, $officialWebsite, $officialWebsite],
                $serviceDescriptionHtml,
            );
            $serviceDescriptionHtml = preg_replace('/(?<!www\.)\bpremium-sa\.com\b/i', $officialWebsite, $serviceDescriptionHtml);
            $serviceDescriptionHtml = strtr($serviceDescriptionHtml, config('psfm.services.public_text_replacements', []));
            $serviceDescriptionHtml = preg_replace('/<\\/?h1\\b/i', '<h3', $serviceDescriptionHtml);
            $serviceDescriptionHtml = preg_replace('/<\\/?h2\\b/i', '<h4', $serviceDescriptionHtml);
        }
        if (empty(trim((string) $serviceDescriptionHtml)) && empty($serviceOverviewBody)) {
            $serviceDescriptionHtml = '<p>PSFM reviews ' . e($serviceHeadline) . ' requirements according to site location, operating environment, manpower level, safety access, schedule, and client scope. This helps the team prepare a practical service review path for commercial, industrial, hospitality, retail, and project-based clients in Saudi Arabia.</p>';
        }
        $serviceScope = $servicePage['scope'] ?? [];
        $serviceSectors = $servicePage['sectors'] ?? [];
        $serviceExclusions = $servicePage['not_included'] ?? [];
        $serviceModels = $servicePage['service_models'] ?? [];
        $serviceBuyerIntent = $servicePage['buyer_intent'] ?? null;
        $serviceQuotationChecklist = $servicePage['quotation_checklist'] ?? [];
        $serviceIndustryUseCases = $servicePage['industry_use_cases'] ?? [];
        $serviceWhyChooseUs = $servicePage['why_choose_us'] ?? [];
        $serviceProcess = $servicePage['process'] ?? [];
        $serviceFaqs = $servicePage['faqs'] ?? [];
        $coreServiceMeta = collect(config('psfm.homepage.core_service_pillars', []))->firstWhere('slug', $service->slug);
        $serviceImage = asset('/media/service') . '/' . $serviceImageFilename;
        $serviceHighlights = [
            ['value' => count($serviceScope), 'label' => $serviceUi['highlight_scope']],
            ['value' => count($serviceSectors), 'label' => $serviceUi['highlight_sectors']],
            ['value' => count($relatedLocations ?? []), 'label' => $serviceUi['highlight_locations']],
            ['value' => count($serviceFaqs), 'label' => $serviceUi['highlight_faqs']],
        ];
        $serviceContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index') . '?service=' . urlencode($serviceHeadline) . '&service_slug=' . urlencode($service->slug), app()->getLocale());
        $siteVisitUrl = $serviceContactUrl . '&purpose=site-visit';
        $serviceInquiryPoints = app()->getLocale() === 'ar'
            ? [
                'شارك المدينة وموقع العمل ونوع المنشأة.',
                'حدد نطاق الخدمة والمدة المتوقعة.',
                'اذكر عدد العمالة المطلوبة إن وجد.',
                'وضح أولوية الطلب أو موعد المناقصة إن وجد.',
                'وضح ما إذا كان الطلب شهرياً أو لمرة واحدة أو لمشروع.',
            ]
            : [
                'Share the city, site location, and facility type.',
                'Confirm the required scope and expected duration.',
                'Mention manpower quantity if applicable.',
                'Clarify urgency or tender deadline where relevant.',
                'Clarify monthly, one-time, or project-based support.',
            ];
        $serviceIntentSignals = app()->getLocale() === 'ar'
            ? [
                ['label' => 'نطاق جاهز للمشتريات', 'copy' => 'توضيح الخدمة والمدينة والمدة يساعد فريق PSFM على مراجعة الطلب بسرعة.'],
                ['label' => 'تنسيق مواقع السعودية', 'copy' => 'دعم للمرافق التجارية والصناعية والضيافة والمستودعات ومواقع المشاريع.'],
                ['label' => 'مدخلات عرض سعر أوضح', 'copy' => 'عدد العمالة أو حجم الموقع وأولوية الطلب تساعد على تسعير أدق.'],
            ]
            : [
                ['label' => 'Procurement-ready scope', 'copy' => 'Service type, city, and contract duration help PSFM review requests faster.'],
                ['label' => 'Saudi site coordination', 'copy' => 'Support for commercial, industrial, hospitality, warehouse, and project facilities.'],
                ['label' => 'Clearer quotation inputs', 'copy' => 'Manpower level, site size, and urgency help produce a more accurate quotation.'],
            ];
        $trustProofItems = app()->getLocale() === 'ar'
            ? [
                'دعم للمباني التجارية والضيافة والمستودعات ومواقع المشاريع.',
                'تنسيق نطاق العمل قبل عرض السعر أو حشد الفريق.',
                'مراعاة متطلبات السلامة والدخول واستمرارية التشغيل.',
            ]
            : [
                'Support for commercial buildings, hospitality facilities, warehouses, and project sites.',
                'Scope coordination before quotation or team mobilization.',
                'Safety, access, and business-continuity requirements considered during review.',
            ];
        $serviceAuthorityProof = collect($servicePage['authority_proof'] ?? config('psfm_seo.authority_proof', []));
        $serviceConversionPaths = collect($servicePage['conversion_paths'] ?? config('psfm_seo.conversion_paths', []));
        $serviceDetailGroups = collect([
            [
                'title' => app()->getLocale() === 'ar' ? 'فئات القوى العاملة' : 'Role-Based Manpower Categories',
                'items' => $servicePage['role_categories'] ?? [],
            ],
            [
                'title' => app()->getLocale() === 'ar' ? 'أنواع خدمات التنظيف' : 'Cleaning Service Types',
                'items' => $servicePage['cleaning_types'] ?? [],
            ],
            [
                'title' => app()->getLocale() === 'ar' ? 'نماذج صيانة التكييف' : 'AC/HVAC Maintenance Options',
                'items' => $servicePage['maintenance_packages'] ?? [],
            ],
        ])->filter(fn ($group) => !empty($group['items']));
        $serviceRolePreview = array_values($servicePage['role_categories'] ?? []);
        $serviceOperatingModel = [
            [
                'icon' => 'fa-clipboard-check',
                'title' => app()->getLocale() === 'ar' ? 'مراجعة النطاق' : 'Scope Review',
                'copy' => app()->getLocale() === 'ar'
                    ? 'تبدأ PSFM بمراجعة واضحة للموقع ونوع المنشأة ونطاق العمل المطلوب قبل عرض السعر.'
                    : 'PSFM starts with a clear review of the site, facility type, and required scope before quotation.',
                'items' => array_slice(!empty($serviceScope) ? $serviceScope : $serviceInquiryPoints, 0, 3),
            ],
            [
                'icon' => 'fa-clock',
                'title' => app()->getLocale() === 'ar' ? 'تخطيط SLA والاستجابة' : 'SLA & Response Planning',
                'copy' => app()->getLocale() === 'ar'
                    ? 'يتم تحديد أولوية الطلب، مستوى الخدمة، جدول الزيارة، ونقاط التصعيد حسب طبيعة الموقع.'
                    : 'Request priority, service level, visit schedule, and escalation points are aligned to the site requirement.',
                'items' => app()->getLocale() === 'ar'
                    ? ['أولوية الطلب ووقت المراجعة.', 'مدة الخدمة أو التعاقد المطلوبة.', 'متطلبات الدخول والتصعيد والتنسيق.']
                    : ['Request priority and review timing.', 'Required service or contract duration.', 'Access, escalation, and coordination requirements.'],
            ],
            [
                'icon' => 'fa-users-gear',
                'title' => app()->getLocale() === 'ar' ? 'القوى العاملة والحشد' : 'Manpower & Mobilization',
                'copy' => app()->getLocale() === 'ar'
                    ? 'يتم ربط الخدمة بفئات العمالة أو الفنيين المناسبة وحجم الفريق وطريقة الحشد عند الحاجة.'
                    : 'The service is matched with the right worker or technician categories, team size, and mobilization approach where needed.',
                'items' => array_slice(!empty($serviceRolePreview) ? $serviceRolePreview : [
                    app()->getLocale() === 'ar' ? 'فرق تشغيل أو فنيون حسب نطاق العمل.' : 'Operational teams or technicians aligned to scope.',
                    app()->getLocale() === 'ar' ? 'تنسيق الحشد حسب المدينة وموقع العمل.' : 'Mobilization coordinated by city and site location.',
                    app()->getLocale() === 'ar' ? 'دعم شهري أو لمرة واحدة أو للمشاريع.' : 'Monthly, one-time, or project-based support.',
                ], 0, 3),
            ],
            [
                'icon' => 'fa-user-shield',
                'title' => app()->getLocale() === 'ar' ? 'الإشراف والسلامة' : 'Supervision & Safety Coordination',
                'copy' => app()->getLocale() === 'ar'
                    ? 'تدعم PSFM التنسيق التشغيلي مع مراعاة السلامة، استمرارية العمل، ومتطلبات العميل.'
                    : 'PSFM supports operational coordination with attention to safety, business continuity, and client requirements.',
                'items' => app()->getLocale() === 'ar'
                    ? ['تنسيق مشرف أو نقطة اتصال عند الحاجة.', 'مراعاة متطلبات السلامة والدخول.', 'تحديثات واضحة قبل وأثناء التنفيذ.']
                    : ['Supervisor or point-of-contact coordination where needed.', 'Safety and site-access requirements considered.', 'Clear updates before and during execution.'],
            ],
            [
                'icon' => 'fa-file-signature',
                'title' => app()->getLocale() === 'ar' ? 'مدخلات عرض السعر' : 'Quotation Inputs',
                'copy' => app()->getLocale() === 'ar'
                    ? 'كلما كانت بيانات الطلب أوضح، أصبحت مراجعة التكلفة والنطاق أكثر دقة.'
                    : 'Clearer request details help PSFM review scope and cost more accurately.',
                'items' => array_slice(!empty($serviceQuotationChecklist) ? $serviceQuotationChecklist : $serviceInquiryPoints, 0, 4),
            ],
        ];
    @endphp

    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $serviceHeadline }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedHomeUrl }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li><a href="{{ $localizedServiceIndexUrl }}">{{ __('site.navigation.services') }}</a></li>
                    <li class="active">{{ $serviceHeadline }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $serviceSummary }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مزايا الخدمة' : 'Service strengths' }}">
                    <span><i class="fa-solid fa-location-dot"></i>{{ app()->getLocale() === 'ar' ? 'دعم جدة والسعودية' : 'Jeddah & Saudi Support' }}</span>
                    <span><i class="fa-solid fa-clipboard-check"></i>{{ app()->getLocale() === 'ar' ? 'مراجعة النطاق' : 'Scope Review' }}</span>
                    <span><i class="fa-solid fa-handshake-angle"></i>{{ app()->getLocale() === 'ar' ? 'فريق موثوق' : 'Reliable Team' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="seo-page" data-psfm-service="{{ $service->slug }}">
        <section class="seo-section pb-0">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <div class="seo-card seo-hero">
                            <span class="seo-kicker">
                                {{ $coreServiceMeta ? $serviceUi['hero_kicker_core'] : $serviceUi['hero_kicker_default'] }}
                            </span>
                            <h1>{{ $serviceHeadline }}</h1>
                            <p>{{ $serviceSummary }}</p>

                            <div class="seo-chip-row">
                                <span class="seo-chip"><i class="fas fa-building"></i> {{ $serviceUi['chip_sector'] }}</span>
                                <span class="seo-chip"><i class="fas fa-map-marker-alt"></i> {{ $serviceUi['chip_coverage'] }}</span>
                                <span class="seo-chip"><i class="fas fa-headset"></i> {{ $serviceUi['chip_support'] }}</span>
                            </div>

                            <div class="seo-cta-group">
                                <a href="{{ $serviceContactUrl }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_detail_quote_top" data-psfm-service="{{ $service->slug }}">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_detail_whatsapp_top" data-psfm-service="{{ $service->slug }}">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="{{ $siteVisitUrl }}" class="theme-btn theme-btn-white" data-psfm-event="site_visit_click" data-psfm-cta="service_detail_site_visit" data-psfm-service="{{ $service->slug }}">
                                    {{ app()->getLocale() === 'ar' ? 'حدد زيارة موقع' : 'Schedule Site Visit' }} <i class="far fa-calendar-check"></i>
                                </a>
                                <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn theme-btn-white" data-psfm-event="call_click" data-psfm-cta="service_detail_call_top" data-psfm-service="{{ $service->slug }}">
                                    {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                                </a>
                            </div>

                            <div class="service-intent-strip" aria-label="{{ app()->getLocale() === 'ar' ? 'إشارات طلب الخدمة' : 'Service request signals' }}">
                                @foreach ($serviceIntentSignals as $signal)
                                    <div class="service-intent-item">
                                        <strong>{{ $signal['label'] }}</strong>
                                        <span>{{ $signal['copy'] }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="seo-highlight-row">
                                @foreach ($serviceHighlights as $highlight)
                                    <div class="seo-highlight">
                                        <strong>{{ $highlight['value'] }}</strong>
                                        <span>{{ $highlight['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="seo-hero-media">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'service',
                                    'filename' => $serviceImageFilename,
                                    'fallbackDirectory' => 'service',
                                    'fallbackFilename' => 'psfm-facility-management-technical-team.jpg',
                                    'alt' => $serviceHeadline,
                                    'loading' => 'eager',
                                    'fetchpriority' => 'high',
                                    'width' => 720,
                                    'height' => 540,
                                    'sizes' => $serviceImageSizes,
                                    'responsiveWidths' => [360, 640, 960, 1200],
                                ])
                                <span class="seo-hero-media-badge">
                                    {{ data_get($serviceNameTranslations, $service->slug, $coreServiceMeta['title'] ?? 'PSFM Service') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="seo-panel">
                            <h2 class="h4 seo-section-title">{{ $serviceUi['panel_title'] }}</h2>
                            <p class="mb-4">{{ $serviceUi['panel_copy'] }}</p>

                            <div class="contact-line">
                                <i class="fas fa-phone-alt"></i>
                                <span class="psfm-phone-support-stack">
                                    <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="service_detail_panel_call" data-psfm-service="{{ $service->slug }}">
                                        <span class="d-block">{{ $contact['phone_display'] }}</span>
                                    </a>
                                </span>
                            </div>
                            <div class="contact-line psfm-contact-support-standalone" role="note">
                                <i class="fa-solid fa-headset" aria-hidden="true"></i>
                                <span>{{ __('site.contact.support_line') }}</span>
                            </div>
                            <div class="contact-line">
                                <i class="fab fa-whatsapp"></i>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="service_detail_panel_whatsapp" data-psfm-service="{{ $service->slug }}">{{ $contact['whatsapp_display'] }}</a>
                            </div>
                            <div class="contact-line">
                                <i class="far fa-envelope"></i>
                                <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="service_detail_panel_email" data-psfm-service="{{ $service->slug }}">{{ $contact['email'] }}</a>
                            </div>
                            @if (!empty($contact['secondary_email']))
                                <div class="contact-line">
                                    <i class="far fa-envelope"></i>
                                    <a href="mailto:{{ $contact['secondary_email'] }}" data-psfm-event="email_click" data-psfm-cta="service_detail_panel_secondary_email" data-psfm-service="{{ $service->slug }}">{{ $contact['secondary_email'] }}</a>
                                </div>
                            @endif
                            <div class="contact-line mb-0">
                                <i class="far fa-map-marker-alt"></i>
                                <span>{{ $contact['display_address'] ?? $contact['office'] }}</span>
                            </div>

                            <hr class="my-4">

                            <div class="seo-list-card mb-4">
                                <h3 class="h5 seo-section-title">{{ app()->getLocale() === 'ar' ? 'بيانات تساعدنا على مراجعة الطلب' : 'What Helps Us Review This Request' }}</h3>
                                <ul class="seo-list mb-0">
                                    @foreach ($serviceInquiryPoints as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <form action="{{ route('frontend_Service_Booking') }}" method="POST" data-psfm-event="service_inquiry_submit" data-psfm-cta="service_detail_inquiry_form" data-psfm-service="{{ $service->slug }}">
                                @csrf
                                <input type="text" name="_psfm_booking_website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <input type="hidden" name="service_slug" value="{{ $service->slug }}">
                                <input type="hidden" name="service_name" value="{{ $serviceHeadline }}">
                                <input type="hidden" name="source_page" value="{{ request()->fullUrl() }}">

                                <div class="seo-form-grid">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">{{ data_get($serviceUi, 'form.full_name') }}</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="{{ data_get($serviceUi, 'form.name_placeholder') }}" autocomplete="name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="company_name" class="form-label">{{ data_get($serviceUi, 'form.company_name') }}</label>
                                        <input type="text" class="form-control" id="company_name" name="company_name" placeholder="{{ data_get($serviceUi, 'form.company_placeholder') }}" autocomplete="organization">
                                    </div>

                                    <div class="mb-3">
                                        <label for="number" class="form-label">{{ data_get($serviceUi, 'form.phone') }}</label>
                                        <input type="tel" class="form-control" id="number" name="number" placeholder="{{ data_get($serviceUi, 'form.phone_placeholder') }}" autocomplete="tel" inputmode="tel" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">{{ data_get($serviceUi, 'form.email') }}</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="{{ data_get($serviceUi, 'form.email_placeholder') }}" autocomplete="email" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="service_market" class="form-label">{{ __('site.contact.service_market') }}</label>
                                        <select class="form-select text-dark" id="service_market" name="service_market" autocomplete="off" required>
                                            @foreach ($serviceMarketOptions as $marketKey => $marketLabel)
                                                <option value="{{ $marketKey }}" @selected(old('service_market', 'saudi-arabia') === $marketKey)>{{ $marketLabel }}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-text">{{ __('site.contact.service_market_help') }}</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="service_required" class="form-label">{{ data_get($serviceUi, 'form.service_required') }}</label>
                                    <input type="text" class="form-control" id="service_required" name="service_required" value="{{ $serviceHeadline }}" autocomplete="off" readonly required>
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label">{{ data_get($serviceUi, 'form.location') }}</label>
                                    <input type="text" class="form-control" id="location" name="location" placeholder="{{ data_get($serviceUi, 'form.location_placeholder') }}" autocomplete="address-level2" minlength="8" required>
                                </div>

                                <div class="mb-4">
                                    <label for="project_scope" class="form-label">{{ data_get($serviceUi, 'form.project_scope') }}</label>
                                    <textarea class="form-control" id="project_scope" name="project_scope" rows="4" minlength="20" placeholder="{{ data_get($serviceUi, 'form.scope_placeholder') }}" autocomplete="off" required></textarea>
                                </div>

                                <button type="submit" class="theme-btn w-100 justify-content-center" data-psfm-event="service_inquiry_submit" data-psfm-cta="service_detail_inquiry_submit" data-psfm-service="{{ $service->slug }}">
                                    {{ __('site.buttons.service_consultation') }} <i class="far fa-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('frontend.component.corporate-readiness', [
            'variant' => 'service-detail',
            'title' => app()->getLocale() === 'ar'
                ? 'مسار مراجعة جاهز لعرض السعر لهذه الخدمة'
                : 'Quotation-Ready Review Path for This Service',
            'intro' => app()->getLocale() === 'ar'
                ? 'تربط PSFM هذا الطلب بمراجعة واضحة للنطاق، موقع الخدمة، مستوى القوى العاملة، الإشراف، السلامة، وجدول الاستجابة حتى يحصل العميل على مسار عرض سعر عملي.'
                : 'PSFM connects this request to a clear review of scope, service location, manpower level, supervision, safety, and response schedule so the client receives a practical quotation path.',
            'ctaUrl' => $serviceContactUrl . '&purpose=procurement-review',
        ])

        <section class="seo-section service-operating-model-section pt-0" aria-labelledby="service-operating-model-title">
            <div class="container">
                <div class="seo-section-heading">
                    <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'نموذج تشغيل الخدمة' : 'Service Operating Model' }}</span>
                    <h2 class="site-title" id="service-operating-model-title">{{ app()->getLocale() === 'ar' ? 'من النطاق إلى عرض السعر والتنفيذ' : 'From Scope Review to Quotation and Delivery' }}</h2>
                    <p>{{ app()->getLocale() === 'ar' ? 'يعرض هذا القسم الطريقة العملية التي تعتمدها PSFM لمراجعة الطلبات التجارية، تنسيق القوى العاملة، وتحديد متطلبات الإشراف قبل التنفيذ.' : 'This section makes PSFM\'s commercial review method clear: scope, SLA planning, manpower, supervision, and quotation inputs before delivery.' }}</p>
                </div>

                <div class="service-operating-model-grid">
                    @foreach ($serviceOperatingModel as $modelItem)
                        <article class="service-operating-model-card">
                            <span class="service-operating-model-icon" aria-hidden="true">
                                <i class="fa-solid {{ $modelItem['icon'] }}"></i>
                            </span>
                            <div>
                                <h3>{{ $modelItem['title'] }}</h3>
                                <p>{{ $modelItem['copy'] }}</p>
                                @if (!empty($modelItem['items']))
                                    <ul class="service-operating-model-list">
                                        @foreach ($modelItem['items'] as $modelListItem)
                                            <li>{{ $modelListItem }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($serviceBuyerIntent || !empty($serviceQuotationChecklist) || !empty($serviceIndustryUseCases))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="row g-4 service-buyer-intent-grid">
                        @if ($serviceBuyerIntent)
                            <div class="col-lg-4">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'ملاءمة الطلب التجاري' : 'Buyer-Fit Summary' }}</h2>
                                    <p class="mb-0">{{ $serviceBuyerIntent }}</p>
                                </div>
                            </div>
                        @endif

                        @if (!empty($serviceQuotationChecklist))
                            <div class="col-lg-4">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'بيانات عرض السعر' : 'Quotation Checklist' }}</h2>
                                    <ul class="seo-list mb-0">
                                        @foreach ($serviceQuotationChecklist as $checklistItem)
                                            <li>{{ $checklistItem }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        @if (!empty($serviceIndustryUseCases))
                            <div class="col-lg-4">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'حالات استخدام مناسبة' : 'Commercial Use Cases' }}</h2>
                                    <ul class="seo-list mb-0">
                                        @foreach ($serviceIndustryUseCases as $useCase)
                                            <li>{{ $useCase }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if (!empty($serviceScope) || !empty($serviceSectors) || !empty($serviceExclusions) || !empty($serviceModels))
            <section class="seo-section">
                <div class="container">
                    <div class="seo-section-heading">
                        <span class="site-title-tagline">{{ $serviceUi['scope_tagline'] }}</span>
                        <h2 class="site-title">{{ $serviceUi['scope_title'] }}</h2>
                        <p>{{ $serviceUi['scope_copy'] }}</p>
                    </div>
                    <div class="row g-4">
                        @if (!empty($serviceScope))
                            <div class="col-lg-6">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ $serviceUi['included'] }}</h2>
                                    <ul class="seo-list">
                                        @foreach ($serviceScope as $scopeItem)
                                            <li>{{ $scopeItem }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                        @if (!empty($serviceSectors))
                            <div class="col-lg-6">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ $serviceUi['sectors'] }}</h2>
                                    <ul class="seo-list">
                                        @foreach ($serviceSectors as $sector)
                                            <li>{{ $sector }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                        @if (!empty($serviceExclusions))
                            <div class="col-lg-6">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'غير مشمول إلا إذا تم تحديده' : 'Not Included Unless Scoped' }}</h2>
                                    <ul class="seo-list">
                                        @foreach ($serviceExclusions as $excludedItem)
                                            <li>{{ $excludedItem }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                        @if (!empty($serviceModels))
                            <div class="col-lg-6">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'نماذج الخدمة' : 'Service Models' }}</h2>
                                    <ul class="seo-list">
                                        @foreach ($serviceModels as $serviceModel)
                                            <li>{{ $serviceModel }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="seo-card mt-4">
                        <h2 class="seo-section-title">{{ $serviceUi['support_models'] }}</h2>
                        <p class="mb-0">{{ $serviceUi['support_models_copy'] }}</p>
                    </div>
                </div>
            </section>
        @endif

        @if ($serviceDetailGroups->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="row g-4">
                        @foreach ($serviceDetailGroups as $group)
                            <div class="col-lg-4">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ $group['title'] }}</h2>
                                    <ul class="seo-list mb-0">
                                        @foreach ($group['items'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($serviceAuthorityProof->isNotEmpty() || $serviceConversionPaths->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <div class="seo-section-heading">
                            <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'إثبات الثقة والتحويل' : 'Authority & Conversion Path' }}</span>
                            <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'إشارات ثقة تساعد فرق المشتريات والعمليات على اختيار PSFM' : 'Procurement-Ready Proof for Choosing PSFM' }}</h2>
                            <p>{{ app()->getLocale() === 'ar' ? 'تعرض هذه الصفحة طريقة PSFM في مراجعة نطاق العمل، الإشراف، الحشد، والخيارات المناسبة للعقود الشهرية أو المشاريع.' : 'This page gives Saudi procurement and operations teams clear proof of scope review, supervision, mobilization, and practical contract options.' }}</p>
                        </div>
                        @if ($serviceAuthorityProof->isNotEmpty())
                            <div class="row g-3 mb-4">
                                @foreach ($serviceAuthorityProof as $proof)
                                    <div class="col-md-6">
                                        <div class="seo-link-card h-100">
                                            <h3><i class="fas fa-check-circle text-danger me-2"></i>{{ $proof['title'] }}</h3>
                                            <p>{{ $proof['description'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if ($serviceConversionPaths->isNotEmpty())
                            <div class="seo-link-grid">
                                @foreach ($serviceConversionPaths as $path)
                                    @php
                                        $pathUrl = $serviceContactUrl . '&purpose=' . urlencode($path['purpose'] ?? \Illuminate\Support\Str::slug($path['label']));
                                    @endphp
                                    <a href="{{ $pathUrl }}" class="seo-link-card" data-psfm-event="conversion_path_click" data-psfm-cta="service_detail_conversion_path_{{ $loop->iteration }}" data-psfm-service="{{ $service->slug }}">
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

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card">
                    <span class="site-title-tagline">{{ $serviceUi['overview_tagline'] }}</span>
                    <h2 class="seo-section-title">{{ $serviceUi['overview_title'] }}</h2>
                    <div class="seo-inline-links">
                        @if (!empty($serviceOverviewBody))
                            <p>{{ $serviceOverviewBody }}</p>
                        @else
                            {!! $serviceDescriptionHtml !!}
                        @endif
                    </div>
                </div>
            </div>
        </section>

        @if (!empty($serviceWhyChooseUs) || !empty($serviceProcess))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-section-heading">
                        <span class="site-title-tagline">{{ $serviceUi['delivery_tagline'] }}</span>
                        <h2 class="site-title">{{ $serviceUi['delivery_title'] }}</h2>
                        <p>{{ $serviceUi['delivery_copy'] }}</p>
                    </div>
                    <div class="row g-4 mb-4">
                        @if (!empty($serviceWhyChooseUs))
                            <div class="col-lg-6">
                                <div class="seo-list-card h-100">
                                    <h2 class="seo-section-title">{{ $serviceUi['why_choose'] }}</h2>
                                    <ul class="seo-list">
                                        @foreach ($serviceWhyChooseUs as $reason)
                                            <li>{{ $reason }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (!empty($serviceProcess))
                        <div class="seo-process-grid">
                            @foreach ($serviceProcess as $index => $step)
                                <article class="seo-process-card">
                                    <span class="seo-process-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3>{{ $step }}</h3>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-card">
                    <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'ثقة تشغيلية' : 'Operational Proof' }}</span>
                    <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'كيف تراجع PSFM هذا النوع من المتطلبات' : 'How PSFM Reviews This Type of Requirement' }}</h2>
                    <div class="row g-3">
                        @foreach ($trustProofItems as $item)
                            <div class="col-md-4">
                                <div class="seo-link-card h-100">
                                    <h3><i class="fas fa-check-circle text-danger me-2"></i>{{ $item }}</h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @if (!empty($relatedServices) || !empty($relatedLocations))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-section-heading">
                        <span class="site-title-tagline">{{ $serviceUi['related_tagline'] }}</span>
                        <h2 class="site-title">{{ $serviceUi['related_title'] }}</h2>
                        <p>{{ $serviceUi['related_copy'] }}</p>
                    </div>
                    <div class="row g-4">
                        @if (!empty($relatedServices))
                            <div class="col-lg-6">
                                <div class="seo-card h-100">
                                    <h2 class="seo-section-title">{{ $serviceUi['related_services'] }}</h2>
                                    <div class="seo-link-grid">
                                        @foreach ($relatedServices as $relatedService)
                                            <a href="{{ $localizedUrl(route('frontend_Service_Single', $relatedService->slug)) }}" class="seo-link-card">
                                                <h3>{{ data_get($serviceNameTranslations, $relatedService->slug, $relatedService->title) }}</h3>
                                                <p>{{ \App\Support\PublicBlogContent::publicSummary(data_get($serviceSummaryTranslations, $relatedService->slug, $relatedService->sort_description)) }}</p>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (!empty($relatedLocations))
                            <div class="col-lg-6">
                                <div class="seo-card h-100">
                                    <h2 class="seo-section-title">{{ $serviceUi['location_pages'] }}</h2>
                                    <div class="seo-link-grid">
                                        @foreach ($relatedLocations as $locationSlug => $location)
                                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', $locationSlug)) }}" class="seo-link-card">
                                                <h3>{{ $location['headline'] }}</h3>
                                                <p>{{ $location['summary'] }}</p>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if (!empty($serviceFaqs))
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-faq-card">
                        <span class="site-title-tagline">{{ $serviceUi['faq_tagline'] }}</span>
                        <h2 class="seo-section-title">{{ $serviceUi['faq_title'] }}</h2>
                        <div class="accordion" id="serviceFaqAccordion">
                            @foreach ($serviceFaqs as $index => $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="serviceFaqHeading{{ $index }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#serviceFaqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-controls="serviceFaqCollapse{{ $index }}">
                                            {{ $faq['question'] }}
                                        </button>
                                    </h3>
                                    <div id="serviceFaqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                        aria-labelledby="serviceFaqHeading{{ $index }}" data-bs-parent="#serviceFaqAccordion">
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

        @if (($relatedLocalSeoPages ?? collect())->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card city-service-card">
                        <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'استكشف الخدمات حسب المدينة' : 'Explore Services by City' }}</span>
                        <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'تغطية محلية مرتبطة بهذا النطاق' : 'City-Specific Service Coverage for This Scope' }}</h2>
                        <p>{{ app()->getLocale() === 'ar' ? 'استعرض صفحات التغطية المحلية المرتبطة بهذه الخدمة لمقارنة نطاق العمل وطلب عرض سعر مناسب من PSFM.' : 'Use these curated city pages to review local coverage for this service scope and request a PSFM quotation with the right location context.' }}</p>
                        <div class="seo-link-grid city-service-link-grid mt-4">
                            @foreach ($relatedLocalSeoPages as $localSlug => $landingPage)
                                <a href="{{ $localizedUrl(route('frontend_Locations_Single', $localSlug)) }}" class="seo-link-card city-service-link">
                                    <h3>{{ $landingPage['headline'] }}</h3>
                                    <p>{{ $landingPage['summary'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if ($recentBlogs->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <span class="site-title-tagline">{{ $serviceUi['insights_tagline'] }}</span>
                        <h2 class="seo-section-title">{{ $serviceUi['insights_title'] }}</h2>
                        <div class="seo-blog-grid">
                            @foreach ($recentBlogs as $blog)
                                <a href="{{ $localizedUrl(route('frontend_Blog_Single', $blog->slug)) }}" class="seo-link-card">
                                    <h3>{{ $blog->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags(\App\Support\PublicBlogContent::publicSummary($blog->sort_description) ?? $blog->meta_description ?? ''), 140) }}</p>
                                </a>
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
                            <span class="seo-kicker bg-white text-danger">{{ $serviceUi['cta_tagline'] }}</span>
                            <h2>{{ str_replace(':service', mb_strtolower($serviceHeadline), $serviceUi['cta_title']) }}</h2>
                            <p class="mb-0">{{ $serviceUi['cta_copy'] }}</p>
                        </div>
                        <div class="col-lg-5">
                            <div class="seo-cta-group justify-content-lg-end">
                                <a href="{{ $serviceContactUrl }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="service_detail_quote_bottom" data-psfm-service="{{ $service->slug }}">
                                    {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="service_detail_whatsapp_bottom" data-psfm-service="{{ $service->slug }}">
                                    {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn theme-btn-white" data-psfm-event="call_click" data-psfm-cta="service_detail_call_bottom" data-psfm-service="{{ $service->slug }}">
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
