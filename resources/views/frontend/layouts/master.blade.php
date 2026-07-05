<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $currentLocale ?? app()->getLocale()) }}" dir="{{ ($isRtl ?? app()->getLocale() === 'ar') ? 'rtl' : 'ltr' }}">

<head>
    @php
        $seo = App\Models\WebsiteSeo::first();
        $logo = App\Models\Logo::first();
        $currency = App\Models\Currency::first();
        $websiteInFo = App\Models\WebsiteInfo::first();
        $services = App\Models\Service::publiclyVisible()->orderBy('title')->get();
        $currentLocale = $currentLocale ?? app()->getLocale();
        $isRtl = $isRtl ?? $currentLocale === 'ar';
        $authUser = Illuminate\Support\Facades\Auth::user();
        $authUserImagePath = asset('/media/profile/default.png');

        # Auth User Defaiult Image Set
        if ($authUser) {
            $authUserAvatar = basename(trim((string) ($authUser->avatar ?? '')));
            if ($authUserAvatar !== '' && (is_file(base_path('media/profile/' . $authUserAvatar)) || is_file(public_path('media/profile/' . $authUserAvatar)))) {
                $authUserImagePath = asset('/media/profile/' . $authUserAvatar);
            }
        }

        $contact = config('psfm.contact');
        $siteName = trim($websiteInFo->website_name ?? config('app.name'));
        $rawMetaTitle = html_entity_decode(trim($__env->yieldContent('meta_title')), ENT_QUOTES);
        $rawTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES);
        $pageTitle = $rawMetaTitle ?: ($rawTitle ?: $siteName);

        if (!$rawMetaTitle && $rawTitle && !Illuminate\Support\Str::contains($rawTitle, ['|', ' - ']) && !Illuminate\Support\Str::contains(Illuminate\Support\Str::lower($rawTitle), Illuminate\Support\Str::lower($siteName))) {
            $pageTitle = $rawTitle . ' | ' . $siteName;
        }
        $pageDescription = html_entity_decode(trim($__env->yieldContent('meta_description')) ?: (optional($seo)->description ?? $websiteInFo->website_name), ENT_QUOTES);
        $defaultMetaKeywords = $currentLocale === 'ar'
            ? 'إدارة مرافق السعودية, توريد قوى عاملة السعودية, خدمات تنظيف جدة, صيانة مباني السعودية, صيانة تكييف السعودية, خدمات MEP السعودية, مقاولات وصيانة السعودية, PSFM'
            : 'facility management Saudi Arabia, manpower supply Saudi Arabia, cleaning services Jeddah, building maintenance KSA, HVAC maintenance Saudi Arabia, MEP services Saudi Arabia, contracting support KSA, PSFM';
        $pageKeywords = html_entity_decode(trim($__env->yieldContent('meta_keywords')) ?: $defaultMetaKeywords, ENT_QUOTES);
        $suppressSeoIdentityLinks = filter_var(trim($__env->yieldContent('suppress_seo_identity_links')), FILTER_VALIDATE_BOOLEAN);
        $siteFaviconUrl = \App\Support\AdminBrandAssets::faviconUrl($logo);
        $siteLogoFile = \App\Support\AdminBrandAssets::logoFile($logo, 'frontlogo', ['frontlogo-optimized.png', 'frontlogo.png', 'backlogo.png']);
        $pageImage = trim($__env->yieldContent('meta_image')) ?: (optional($seo)->image ? \App\Support\PsfmMedia::assetIfExists('media/about', $seo->image, 'media/logo/' . $siteLogoFile) : asset('/media/logo/' . $siteLogoFile));
        $canonicalBaseUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
        $canonicalIsLocalized = filter_var(trim($__env->yieldContent('canonical_is_localized')), FILTER_VALIDATE_BOOLEAN);
        $canonicalUrl = $canonicalIsLocalized
            ? $canonicalBaseUrl
            : \App\Support\LocalizedSeoUrl::forLocale($canonicalBaseUrl, $currentLocale);
        $englishAlternateUrl = trim($__env->yieldContent('alternate_en')) ?: \App\Support\LocalizedSeoUrl::forLocale($canonicalBaseUrl, 'en');
        $arabicAlternateUrl = trim($__env->yieldContent('alternate_ar')) ?: \App\Support\LocalizedSeoUrl::forLocale($canonicalBaseUrl, 'ar');
        $englishAlternateFlag = trim($__env->yieldContent('alternate_en_enabled'));
        $arabicAlternateFlag = trim($__env->yieldContent('alternate_ar_enabled'));
        $englishAlternateEnabled = $englishAlternateFlag === '' ? true : filter_var($englishAlternateFlag, FILTER_VALIDATE_BOOLEAN);
        $arabicAlternateEnabled = $arabicAlternateFlag === '' ? true : filter_var($arabicAlternateFlag, FILTER_VALIDATE_BOOLEAN);
        $xDefaultAlternateUrl = $englishAlternateEnabled ? $englishAlternateUrl : ($arabicAlternateEnabled ? $arabicAlternateUrl : $canonicalUrl);
        $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
        $ogLocale = $currentLocale === 'ar' ? 'ar_SA' : 'en_SA';
        $ogAlternateLocale = $currentLocale === 'ar' ? 'en_SA' : 'ar_SA';
        $socialImageAlt = trim($__env->yieldContent('meta_image_alt')) ?: $pageTitle;

        $contactWebsite = trim($contact['primary_website_url'] ?? $contact['website'] ?? request()->getHost());
        $siteUrl = \Illuminate\Support\Str::startsWith($contactWebsite, ['http://', 'https://'])
            ? rtrim($contactWebsite, '/')
            : 'https://' . ltrim($contactWebsite ?: request()->getHost(), '/');
        $secondarySiteUrl = rtrim((string) ($contact['secondary_website_url'] ?? ''), '/');
        $schemaServices = array_values(array_filter($contact['schema_services'] ?? [
            'Facility Management',
            'Manpower Supply',
            'Cleaning',
            'Housekeeping',
            'Maintenance',
            'Civil Works',
            'Plumbing',
            'Electrical',
            'HVAC',
            'Contracting',
        ]));
        $schemaServiceAreas = array_values(array_filter($contact['local_service_areas'] ?? [
            'Jeddah',
            'Makkah',
            'Riyadh',
            'Dammam',
            'Khobar',
            'Saudi Arabia',
        ]));
        $siteLogo = asset('/media/logo/' . $siteLogoFile);
        $schemaOrganizationName = $contact['company_name'] ?? ($siteName ?: config('app.name'));
        $googleBusinessProfileUrl = config('psfm.reputation.google_business_profile_url');
        $sameAsProfiles = array_values(array_filter([
            $googleBusinessProfileUrl,
            $secondarySiteUrl,
        ]));
        $gbpOpeningHours = app(\App\Services\GoogleBusinessProfileHoursService::class)->openingHoursSpecification();
        $officeLatitude = $contact['latitude'] ?? null;
        $officeLongitude = $contact['longitude'] ?? null;
        $schemaAddress = [
            '@type' => 'PostalAddress',
            'streetAddress' => $contact['display_address'] ?? ($contact['office'] ?? 'Al Faisaliyyah, Jeddah, Saudi Arabia'),
            'addressLocality' => $contact['city'] ?? 'Jeddah',
            'addressRegion' => $contact['region'] ?? 'Makkah Province',
            'postalCode' => $contact['postal_code'] ?? null,
            'addressCountry' => $contact['country_code'] ?? 'SA',
        ];
        $mainContactPoint = [
            '@type' => 'ContactPoint',
            'telephone' => $contact['phone_display'] ?? null,
            'contactType' => 'Customer service and quotation requests',
            'areaServed' => 'SA',
            'availableLanguage' => ['English', 'Arabic'],
        ];
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $siteUrl . '/#organization',
                    'name' => $schemaOrganizationName,
                    'alternateName' => 'PSFM',
                    'url' => $siteUrl,
                    'logo' => $siteLogo,
                    'image' => $siteLogo,
                    'telephone' => $contact['phone_display'] ?? null,
                    'email' => $contact['email'] ?? null,
                    'address' => $schemaAddress,
                    'sameAs' => $sameAsProfiles,
                    'location' => [
                        '@id' => $siteUrl . '/#localbusiness',
                    ],
                    'contactPoint' => [$mainContactPoint],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $siteUrl . '/#website',
                    'url' => $siteUrl,
                    'name' => $schemaOrganizationName,
                    'publisher' => [
                        '@id' => $siteUrl . '/#organization',
                    ],
                    'inLanguage' => ['en', 'ar'],
                ],
                [
                    '@type' => ['LocalBusiness', 'ProfessionalService'],
                    '@id' => $siteUrl . '/#localbusiness',
                    'name' => $schemaOrganizationName,
                    'url' => $siteUrl,
                    'telephone' => $contact['phone_display'] ?? null,
                    'email' => $contact['email'] ?? null,
                    'image' => $pageImage,
                    'address' => $schemaAddress,
                    'sameAs' => $sameAsProfiles,
                    'hasMap' => $contact['maps_url'] ?? $googleBusinessProfileUrl,
                    'openingHours' => 'Mo-Su 00:00-23:59',
                    'contactPoint' => [$mainContactPoint],
                    'additionalProperty' => array_values(array_filter([
                        $secondarySiteUrl !== '' ? [
                            '@type' => 'PropertyValue',
                            'name' => 'Secondary on-demand website',
                            'value' => $secondarySiteUrl . '/',
                        ] : null,
                        !empty($gbpOpeningHours) ? [
                            '@type' => 'PropertyValue',
                            'name' => 'Head office hours',
                            'value' => app(\App\Services\GoogleBusinessProfileHoursService::class)->officeHoursText(),
                        ] : null,
                    ])),
                    'identifier' => array_values(array_filter([
                        !empty($contact['office_short_address']) ? [
                            '@type' => 'PropertyValue',
                            'propertyID' => 'Saudi National Address Short Address',
                            'value' => $contact['office_short_address'],
                        ] : null,
                    ])),
                    'parentOrganization' => [
                        '@id' => $siteUrl . '/#organization',
                    ],
                    'areaServed' => collect($schemaServiceAreas)->map(fn (string $area) => [
                        '@type' => strcasecmp($area, 'Saudi Arabia') === 0 ? 'Country' : 'City',
                        'name' => $area,
                    ])->values()->all(),
                    'knowsAbout' => $schemaServices,
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'PSFM facility management and support services',
                        'itemListElement' => collect($schemaServices)->map(fn (string $service) => [
                            '@type' => 'Offer',
                            'itemOffered' => [
                                '@type' => 'Service',
                                'name' => $service,
                            ],
                        ])->values()->all(),
                    ],
                ],
            ],
        ];

        if (!empty($gbpOpeningHours)) {
            $organizationSchema['@graph'][2]['department'] = [
                '@type' => 'ProfessionalService',
                'name' => 'PSFM Jeddah Head Office',
                'openingHoursSpecification' => $gbpOpeningHours,
            ];
        }

        if (!empty($officeLatitude) && !empty($officeLongitude)) {
            $organizationSchema['@graph'][2]['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $officeLatitude,
                'longitude' => $officeLongitude,
            ];
        }

        $hasFrontendAlert = $errors->any()
            || session()->has('success')
            || session()->has('error')
            || session()->has('success_message')
            || session()->has('error_message')
            || session()->has('success_delete_message');
        $needsCarouselAssets = request()->routeIs('home_Index', 'frontend_clients_Index');
        $needsAnimationAssets = false;
        $psfmAssetVersion = static function (string $path): int {
            $fullPath = public_path($path);

            return file_exists($fullPath) ? filemtime($fullPath) : time();
        };
        $psfmAssetPath = static function (string $path, ?string $minifiedPath = null): string {
            if ($minifiedPath && file_exists(public_path($minifiedPath))) {
                return $minifiedPath;
            }

            return $path;
        };
        $psfmStyleCssPath = $psfmAssetPath('frontend/assets/css/style.css', 'frontend/assets/css/style.min.css');
        $psfmBaseCssPath = $psfmAssetPath('frontend/assets/css/psfm-base-overrides.css', 'frontend/assets/css/psfm-base-overrides.min.css');
        $psfmBrandCssPath = $psfmAssetPath('frontend/assets/css/psfm-brand-refresh.css', 'frontend/assets/css/psfm-brand-refresh.min.css');
        $psfmAiAssistantCssPath = $psfmAssetPath('frontend/assets/css/psfm-ai-assistant.css');
        $psfmCorporateCssPath = $psfmAssetPath('frontend/assets/css/psfm-corporate-recovery.css', 'frontend/assets/css/psfm-corporate-recovery.min.css');
        $psfmPublicPolishCssPath = $psfmAssetPath('frontend/assets/css/psfm-public-polish.css');
        $shouldPreloadBreadcrumbHero = request()->routeIs(
            'frontend_Service_Index',
            'frontend_ServiceArea_Single',
            'frontend_Locations_Index',
            'frontend_Locations_Single',
            'frontend_Programmatic_Location_Service',
            'frontend_Blog_Index',
            'frontend_Blog_Single',
            'frontend_Project_Index',
            'frontend_Project_Single',
            'frontend_Contact_Index',
            'frontend_Faqs_Index',
            'frontend_Industries_Index',
            'frontend_Industry_Single',
            'frontend_Rfq_Index',
            'frontend_About_Index',
            'frontend_reviews_Index',
            'frontend_clients_Index',
            'frontend_Careers_Index',
            'frontend_Job_Index',
            'frontend_Jobs_Index',
            'frontend_Vendor_Registration_Index',
            'frontend_Tenders_Index',
            'frontend_Case_Studies_Index',
        );
        $breadcrumbHeroImage = $shouldPreloadBreadcrumbHero ? \App\Support\PsfmMedia::websiteHeroImage() : null;
        $breadcrumbHeroImagePath = $breadcrumbHeroImage ? ltrim(parse_url($breadcrumbHeroImage, PHP_URL_PATH) ?: '', '/') : null;
        $breadcrumbHeroImagePathInfo = $breadcrumbHeroImagePath ? pathinfo($breadcrumbHeroImagePath) : [];
        $breadcrumbHeroVariantDirectory = trim($breadcrumbHeroImagePathInfo['dirname'] ?? '', '.');
        $breadcrumbHeroImageSizes = '100vw';
        $breadcrumbHeroPathResolver = static function (string $path): ?string {
            foreach ([public_path($path)] as $candidate) {
                if (file_exists($candidate)) {
                    return $candidate;
                }
            }

            return null;
        };
        $breadcrumbHeroImageSrcset = $breadcrumbHeroImagePath
            ? collect([480, 768, 1200, 1600])
                ->map(function ($width) use ($breadcrumbHeroVariantDirectory, $breadcrumbHeroImagePathInfo, $breadcrumbHeroPathResolver) {
                    $variantPath = trim($breadcrumbHeroVariantDirectory . '/' . ($breadcrumbHeroImagePathInfo['filename'] ?? '') . "-{$width}w.webp", '/');
                    $resolvedVariantPath = $breadcrumbHeroPathResolver($variantPath);

                    return $resolvedVariantPath
                        ? asset('/' . $variantPath) . '?v=' . filemtime($resolvedVariantPath) . " {$width}w"
                        : null;
                })
                ->filter()
                ->values()
                ->implode(', ')
            : null;
    @endphp

    <!-- meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ $siteFaviconUrl }}">
    @if ($breadcrumbHeroImage)
        <link rel="preload" as="image" href="{{ $breadcrumbHeroImage }}" @if($breadcrumbHeroImageSrcset) imagesrcset="{{ $breadcrumbHeroImageSrcset }}" imagesizes="{{ $breadcrumbHeroImageSizes }}" @endif media="(min-width: 768px)" fetchpriority="high">
    @endif
    <link rel="dns-prefetch" href="//www.googletagmanager.com">
    <link rel="dns-prefetch" href="//connect.facebook.net">
    <link rel="dns-prefetch" href="//www.google-analytics.com">
    @stack('head')

    <!-- css -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/bootstrap.min.css">
    <link id="psfm-fontawesome-css" rel="stylesheet" href="{{ asset('frontend') }}/assets/css/all-fontawesome.min.css">
    <link id="psfm-flaticon-css" rel="stylesheet" href="{{ asset('frontend') }}/assets/css/flaticon.css">
    @if ($needsCarouselAssets)
        <link id="psfm-owl-carousel-css" rel="stylesheet" href="{{ asset('frontend') }}/assets/css/owl.carousel.min.css">
    @endif
    <script>
        (function(w, d) {
            var isMobileViewport = w.matchMedia && w.matchMedia('(max-width: 991.98px)').matches;
            var deferredStyles = [
                {
                    id: 'psfm-fontawesome-css',
                    href: @json(asset('frontend') . '/assets/css/all-fontawesome.min.css'),
                    group: 'visual'
                },
                {
                    id: 'psfm-flaticon-css',
                    href: @json(asset('frontend') . '/assets/css/flaticon.css'),
                    group: 'visual'
                },
                @if ($needsAnimationAssets)
                    {
                        id: 'psfm-animate-css',
                        href: @json(asset('frontend') . '/assets/css/animate.min.css'),
                        group: 'visual'
                    },
                @endif
                @if ($needsCarouselAssets)
                    {
                        id: 'psfm-owl-carousel-css',
                        href: @json(asset('frontend') . '/assets/css/owl.carousel.min.css'),
                        group: 'visual'
                    },
                @endif
                {
                    id: 'psfm-ai-assistant-css',
                    href: @json(asset($psfmAiAssistantCssPath) . '?v=' . $psfmAssetVersion($psfmAiAssistantCssPath)),
                    group: 'assistant'
                }
            ];

            function loadDeferredStyles(group) {
                deferredStyles.forEach(function(asset) {
                    if (group && asset.group !== group) {
                        return;
                    }

                    if (!asset || !asset.href || d.getElementById(asset.id)) {
                        return;
                    }

                    var link = d.createElement('link');
                    link.id = asset.id;
                    link.rel = 'stylesheet';
                    link.href = asset.href;
                    d.head.appendChild(link);
                });
            }

            function scheduleVisualStyles() {
                if (!isMobileViewport) {
                    loadDeferredStyles('visual');
                    return;
                }

                var loadedVisualStyles = false;

                function loadVisualStylesOnce() {
                    if (loadedVisualStyles) {
                        return;
                    }

                    loadedVisualStyles = true;
                    loadDeferredStyles('visual');
                }

                ['scroll', 'pointerdown', 'keydown', 'touchstart'].forEach(function(eventName) {
                    w.addEventListener(eventName, loadVisualStylesOnce, {
                        once: true,
                        passive: true
                    });
                });

                w.setTimeout(loadVisualStylesOnce, 1800);
            }

            function deferNonCriticalStyles() {
                if (!deferredStyles.length) {
                    return;
                }

                w.setTimeout(function() {
                    if ('requestIdleCallback' in w) {
                        w.requestIdleCallback(function() {
                            if (!isMobileViewport) {
                                loadDeferredStyles('assistant');
                            }
                            scheduleVisualStyles();
                        }, {
                            timeout: 2200
                        });
                        return;
                    }

                    if (!isMobileViewport) {
                        loadDeferredStyles('assistant');
                    }
                    scheduleVisualStyles();
                }, 4200);
            }

            if (d.readyState === 'complete') {
                deferNonCriticalStyles();
                return;
            }

            w.addEventListener('load', deferNonCriticalStyles, {
                once: true
            });
        })(window, document);
    </script>
    <noscript>
        <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/all-fontawesome.min.css">
        <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/flaticon.css">
        @if ($needsAnimationAssets)
            <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/animate.min.css">
        @endif
        @if ($needsCarouselAssets)
            <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/owl.carousel.min.css">
        @endif
        <link rel="stylesheet" href="{{ asset($psfmAiAssistantCssPath) }}?v={{ $psfmAssetVersion($psfmAiAssistantCssPath) }}">
    </noscript>
    <link rel="stylesheet" href="{{ asset($psfmStyleCssPath) }}?v={{ $psfmAssetVersion($psfmStyleCssPath) }}">
    <link rel="stylesheet" href="{{ asset($psfmBaseCssPath) }}?v={{ $psfmAssetVersion($psfmBaseCssPath) }}">
    <link rel="stylesheet" href="{{ asset($psfmBrandCssPath) }}?v={{ $psfmAssetVersion($psfmBrandCssPath) }}">
    <style>
        .homepage-hero .hero-layout::before,
        .site-breadcrumb-wrapper .container::before {
            content: none !important;
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            background: none !important;
            background-image: none !important;
            filter: none !important;
        }
    </style>
    @stack('page-styles')
    <link rel="stylesheet" href="{{ asset($psfmCorporateCssPath) }}?v={{ $psfmAssetVersion($psfmCorporateCssPath) }}">
    @stack('late-page-styles')
    <style>
        .footer-area .footer-contact .footer-support-line-contact-list,
        html[dir="rtl"] .footer-area .footer-contact .footer-support-line-contact-list {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            flex-direction: row !important;
            gap: 9px !important;
            width: 100% !important;
            margin-top: 14px !important;
            padding: 11px 13px !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 8px !important;
            background: rgba(255, 255, 255, 0.06) !important;
            color: var(--psfm-footer-soft, #cbd5e1) !important;
            font-weight: 800 !important;
            line-height: 1.35 !important;
            white-space: normal !important;
        }

        html[dir="rtl"] .footer-area .footer-contact .footer-support-line-contact-list {
            justify-content: flex-end !important;
            flex-direction: row-reverse !important;
            text-align: right !important;
        }

        .footer-area .footer-contact .footer-support-line-contact-list i {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 28px !important;
            height: 28px !important;
            flex: 0 0 28px !important;
            margin: 0 !important;
            border-radius: 999px !important;
            background: rgba(226, 31, 38, 0.18) !important;
            color: #fff !important;
        }

        .psfm-phone-support-stack,
        .client-trust-contact .psfm-phone-support-stack,
        .seo-panel .contact-line .psfm-phone-support-stack,
        .local-contact-row .psfm-phone-support-stack,
        .contact-info-content .psfm-phone-support-stack {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            justify-content: center !important;
            gap: 5px !important;
            min-width: 0 !important;
            width: auto !important;
            max-width: 100% !important;
            line-height: 1.35 !important;
            white-space: normal !important;
        }

        .psfm-phone-support-stack > a {
            display: inline-flex !important;
            align-items: center !important;
            width: fit-content !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }

        .psfm-contact-page .contact-info-content .psfm-phone-support-stack,
        .vendor-info-panel .psfm-phone-support-stack {
            display: block !important;
            gap: 0 !important;
        }

        .client-trust-contact .psfm-phone-support-stack {
            padding: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
        }

        html[dir="rtl"] .psfm-phone-support-stack {
            align-items: flex-end !important;
            text-align: right !important;
        }

        .psfm-contact-support-final {
            display: flex !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            gap: 14px !important;
            margin: 0 !important;
            max-width: 100% !important;
            border-radius: 0 !important;
            background: transparent !important;
            color: #102033 !important;
            font-size: 0.95rem !important;
            font-weight: 800 !important;
            line-height: 1.35 !important;
            overflow-wrap: anywhere !important;
            text-align: start !important;
        }

        .psfm-contact-support-final.contact-info {
            padding: 15px 0 !important;
            border-bottom: 1px solid rgba(16, 32, 56, 0.08) !important;
        }

        .psfm-contact-support-final .psfm-contact-support-icon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 28px !important;
            height: 28px !important;
            flex: 0 0 28px !important;
            margin: 0 !important;
            border-radius: 999px !important;
            background: rgba(226, 31, 38, 0.1) !important;
            color: #ed1c24 !important;
        }

        .psfm-contact-support-final .psfm-contact-support-icon i {
            line-height: 1 !important;
        }

        .psfm-contact-support-final .psfm-contact-support-copy {
            display: block !important;
            min-width: 0 !important;
            color: #102033 !important;
            font-weight: 800 !important;
            overflow-wrap: anywhere !important;
        }

        .psfm-phone-support-stack .psfm-contact-support-line {
            display: none !important;
        }

        .psfm-contact-support-standalone {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 8px !important;
            min-width: 0 !important;
            max-width: 100% !important;
            color: #102033 !important;
            font-weight: 800 !important;
            line-height: 1.35 !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
        }

        .psfm-contact-support-standalone > i {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 28px !important;
            height: 28px !important;
            min-width: 28px !important;
            min-height: 28px !important;
            flex: 0 0 28px !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 999px !important;
            background: rgba(226, 31, 38, 0.1) !important;
            color: #ed1c24 !important;
            font-size: 0.9rem !important;
            line-height: 1 !important;
        }

        .psfm-contact-support-standalone > span,
        .psfm-contact-support-standalone > div {
            min-width: 0 !important;
            overflow-wrap: anywhere !important;
        }

        .operational-snapshot-link.psfm-contact-support-standalone {
            cursor: default !important;
        }

        html[dir="rtl"] .psfm-contact-support-final {
            flex-direction: row-reverse !important;
            justify-content: flex-end !important;
            text-align: right !important;
        }

        html[dir="rtl"] .psfm-contact-support-standalone {
            flex-direction: row-reverse !important;
            justify-content: flex-end !important;
            text-align: right !important;
        }

        html[dir="rtl"] .psfm-contact-support-final .contact-info-content {
            text-align: right !important;
        }

        @media (max-width: 991.98px) {
            body > header.header #main_nav.navbar-collapse.show,
            html[dir="rtl"] body > header.header #main_nav.navbar-collapse.show {
                left: 10px !important;
                right: 10px !important;
                width: calc(100vw - 20px) !important;
                max-width: calc(100vw - 20px) !important;
                min-width: 0 !important;
                box-sizing: border-box !important;
                overflow-x: hidden !important;
            }

            body > .psfm-mobile-action-strip,
            html[dir="rtl"] body > .psfm-mobile-action-strip {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                transform: none !important;
            }

            body > .psfm-mobile-action-strip .container,
            html[dir="rtl"] body > .psfm-mobile-action-strip .container {
                width: 100% !important;
                max-width: 100% !important;
                margin-inline: 0 !important;
                padding-left: max(10px, env(safe-area-inset-left, 0px)) !important;
                padding-right: max(10px, env(safe-area-inset-right, 0px)) !important;
                transform: none !important;
            }
        }

        .psfm-ai-assistant {
            position: fixed;
            right: 18px;
            bottom: 92px;
            z-index: 9990;
            font-family: "Roboto", "Arial", sans-serif;
        }

        .psfm-ai-assistant[dir="rtl"] {
            right: auto;
            left: 18px;
            font-family: "Tahoma", "Arial", sans-serif;
        }

        .psfm-ai-assistant .psfm-ai-launcher {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 54px;
            padding: 10px 18px 10px 12px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, #ed1c24, #c9151b);
            color: #ffffff;
            box-shadow: 0 14px 34px rgba(7, 23, 44, 0.16);
            font-weight: 800;
            cursor: pointer;
        }

        .psfm-ai-assistant[dir="rtl"] .psfm-ai-launcher {
            padding: 10px 12px 10px 18px;
        }

        .psfm-ai-assistant .psfm-ai-launcher-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
        }

        .psfm-ai-assistant .psfm-ai-panel {
            position: absolute;
            right: 0;
            bottom: 68px;
            width: min(392px, calc(100vw - 28px));
            max-height: min(680px, calc(100vh - 130px));
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid rgba(7, 23, 44, 0.12);
            box-shadow: 0 22px 58px rgba(7, 23, 44, 0.18);
        }

        .psfm-ai-assistant[dir="rtl"] .psfm-ai-panel {
            right: auto;
            left: 0;
        }

        .psfm-ai-assistant .psfm-ai-panel[hidden] {
            display: none !important;
        }

        @media (min-width: 768px) {
            .psfm-ai-assistant.is-home-page,
            .psfm-ai-assistant.is-conversion-critical-page {
                right: 22px;
                bottom: 92px;
                width: auto;
            }

            .psfm-ai-assistant.is-home-page[dir="rtl"],
            .psfm-ai-assistant.is-conversion-critical-page[dir="rtl"] {
                right: auto;
                left: 22px;
            }

            .psfm-ai-assistant.is-home-page .psfm-ai-launcher,
            .psfm-ai-assistant.is-conversion-critical-page .psfm-ai-launcher {
                width: 54px;
                min-width: 54px;
                min-height: 54px;
                justify-content: center;
                margin: 0;
                padding: 0;
                border-radius: 50%;
            }

            .psfm-ai-assistant.is-home-page .psfm-ai-launcher-icon,
            .psfm-ai-assistant.is-conversion-critical-page .psfm-ai-launcher-icon {
                width: 38px;
                height: 38px;
                flex-basis: 38px;
            }

            .psfm-ai-assistant.is-home-page .psfm-ai-launcher-text,
            .psfm-ai-assistant.is-conversion-critical-page .psfm-ai-launcher-text {
                position: absolute;
                width: 1px;
                height: 1px;
                margin: -1px;
                padding: 0;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }
        }

        .footer-floating-contact .btn {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: auto !important;
            min-width: 68px;
            height: 44px;
            padding: 0 13px !important;
            border-radius: 999px !important;
            background: #ed1c24;
            border-color: rgba(255, 255, 255, 0.78) !important;
            color: #ffffff;
            font-weight: 800;
            line-height: 1;
        }

        .footer-floating-contact .btn i,
        .footer-floating-contact-text {
            position: relative;
            z-index: 1;
        }

        .footer-floating-contact .btn i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1em;
            color: inherit;
            font-size: 1rem;
            line-height: 1;
        }

        .footer-floating-contact-text {
            display: inline-block;
            color: inherit;
            font-size: 0.74rem;
            line-height: 1;
            letter-spacing: 0;
            white-space: nowrap;
        }

        @media (max-width: 991.98px) {
            html,
            body,
            button,
            input,
            select,
            textarea,
            .navbar,
            .theme-btn,
            .theme-btn-white {
                font-family: Arial, "Helvetica Neue", Tahoma, sans-serif !important;
            }

            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            .site-title,
            .hero-main-title {
                font-family: Arial, "Helvetica Neue", Tahoma, sans-serif !important;
            }

            .psfm-ai-assistant {
                position: fixed;
                inset-inline-end: 14px;
                bottom: calc(var(--psfm-mobile-bottom-safe-offset, 74px) + 18px);
                z-index: 1120;
                width: 46px;
                max-width: 46px;
            }

            .psfm-ai-assistant .psfm-ai-launcher {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 46px;
                min-width: 46px;
                max-width: 46px;
                height: 46px;
                min-height: 46px;
                padding: 0;
                border: 0;
                border-radius: 50%;
                background: #ED1C24;
                color: #ffffff;
                box-shadow: 0 12px 28px rgba(7, 23, 44, 0.18);
                font-size: 0.78rem;
                font-weight: 800;
                line-height: 1.15;
                text-align: center;
                overflow: hidden;
            }

            .psfm-ai-assistant .psfm-ai-launcher-icon {
                display: inline-flex;
                width: 30px;
                height: 30px;
                flex: 0 0 30px;
            }

            .psfm-ai-assistant .psfm-ai-launcher-text {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
            }

            .psfm-ai-assistant .psfm-ai-panel[hidden] {
                display: none !important;
            }
        }

        @media (max-width: 575.98px) {
            .psfm-ai-assistant {
                inset-inline-end: 12px;
                bottom: calc(var(--psfm-mobile-bottom-safe-offset, 66px) + 14px);
                width: 42px;
                max-width: 42px;
            }

            .psfm-ai-assistant .psfm-ai-launcher {
                width: 42px;
                min-width: 42px;
                max-width: 42px;
                height: 42px;
                min-height: 42px;
                box-shadow: 0 10px 22px rgba(7, 23, 44, 0.16);
            }

            .psfm-ai-assistant .psfm-ai-launcher-icon {
                width: 28px;
                height: 28px;
                flex-basis: 28px;
            }

            .psfm-ai-assistant .psfm-ai-panel {
                width: min(360px, calc(100vw - 24px));
                max-height: min(620px, calc(100vh - 118px));
            }
        }

        @media (max-width: 991.98px) {
            .psfm-ai-assistant.is-home-page:not(.is-open),
            .psfm-ai-assistant.is-home-page.is-home-mobile-first-viewport:not(.is-open) {
                opacity: 0 !important;
                visibility: hidden !important;
                pointer-events: none !important;
                transform: translateY(12px) !important;
            }

            html.psfm-ai-assistant-viewport-ready .psfm-ai-assistant.is-home-page:not(.is-home-mobile-first-viewport):not(.is-open) {
                opacity: 1 !important;
                visibility: visible !important;
                pointer-events: auto !important;
                transform: none !important;
            }
        }

        /* Keep the opened assistant panel fully inside short desktop and mobile viewports. */
        .psfm-ai-assistant.is-open .psfm-ai-panel,
        .psfm-ai-assistant.is-open.is-home-page .psfm-ai-panel,
        .psfm-ai-assistant.is-open.is-conversion-critical-page .psfm-ai-panel {
            max-height: min(520px, calc(100vh - 170px)) !important;
        }

        @media (max-width: 575.98px) {
            .psfm-ai-assistant.is-open .psfm-ai-panel,
            .psfm-ai-assistant.is-open.is-home-page .psfm-ai-panel,
            .psfm-ai-assistant.is-open.is-conversion-critical-page .psfm-ai-panel {
                max-height: min(480px, calc(100vh - 154px)) !important;
            }
        }

        @media (max-width: 991.98px) {
            .psfm-ai-assistant,
            .psfm-ai-assistant.is-home-page,
            .psfm-ai-assistant.is-conversion-critical-page {
                z-index: 2147483002 !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset($psfmPublicPolishCssPath) }}?v={{ $psfmAssetVersion($psfmPublicPolishCssPath) }}">
    <!-- Sweet Alert JS -->
    @if ($hasFrontendAlert)
        <script src="{{ asset('backend') }}/assets/js/sweetalert2@11.js" defer></script>
    @endif

    <meta name="keywords" content="{{ $pageKeywords }}" />
    <meta name="description" content="{{ $pageDescription }}" />
    <meta name="author" content="{{ $siteName }}">
    @unless ($suppressSeoIdentityLinks)
        <link rel="canonical" href="{{ $canonicalUrl }}" />
    @endunless
    <link rel="alternate" type="text/plain" title="PSFM LLMs.txt" href="{{ url('/llms.txt') }}" />
    @unless ($suppressSeoIdentityLinks)
        @if ($englishAlternateEnabled)
            <link rel="alternate" hreflang="en-SA" href="{{ $englishAlternateUrl }}" />
        @endif
        @if ($arabicAlternateEnabled)
            <link rel="alternate" hreflang="ar-SA" href="{{ $arabicAlternateUrl }}" />
        @endif
        @if ($englishAlternateEnabled || $arabicAlternateEnabled)
            <link rel="alternate" hreflang="x-default" href="{{ $xDefaultAlternateUrl }}" />
        @endif
    @endunless
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="robots" content="@yield('meta_robots', 'index,follow')" />
    @if (config('psfm.tracking.search_console_verification'))
        <meta name="google-site-verification" content="{{ config('psfm.tracking.search_console_verification') }}" />
    @endif

    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ $pageDescription }}" />
    @unless ($suppressSeoIdentityLinks)
        <meta property="og:url" content="{{ $canonicalUrl }}">
    @endunless
    <meta property="og:locale" content="{{ $ogLocale }}" />
    <meta property="og:locale:alternate" content="{{ $ogAlternateLocale }}" />
    <meta property="og:image" content="{{ $pageImage }}" />
    <meta property="og:image:alt" content="{{ $socialImageAlt }}" />

    <meta name="twitter:site" content="{{ $siteName }}" />
    <meta name="twitter:title" content="{{ $pageTitle }}" />
    <meta name="twitter:description" content="{{ $pageDescription }}" />
    <meta name="twitter:keywords" content="{{ $pageKeywords }}" />
    <meta name="twitter:image" content="{{ $pageImage }}" />
    <meta name="twitter:image:alt" content="{{ $socialImageAlt }}" />
    <meta name="twitter:card" content="summary_large_image" />

    <meta property="og:image:height" content="360" />
    <meta property="og:image:width" content="540" />
    <meta property="og:site_name" content="{{ $siteName }}" />
    <meta property="og:type" content="{{ $ogType }}" />

    <meta name="p:domain_verify" content="2279f49d6ca818166a63fa9f2c65ab97" />

    <title>{{ $pageTitle }}</title>

    @unless ($suppressSeoIdentityLinks)
        <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @stack('structured-data')
    @endunless

    @include('frontend.layouts.gtm')
</head>

<body class="{{ $isRtl ? 'is-rtl' : 'is-ltr' }} site-locale-{{ $currentLocale }}">

    @if (filter_var(config('psfm.tracking.enabled', true), FILTER_VALIDATE_BOOLEAN) && filter_var(config('psfm.tracking.gtm_enabled', false), FILTER_VALIDATE_BOOLEAN) && config('psfm.tracking.gtm_web_container_id'))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('psfm.tracking.gtm_web_container_id') }}" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <!-- preloader -->
    
    <!-- preloader end -->

    <div class="message">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ session::get('success') }}
            </div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">
                {{ session::get('error') }}
            </div>
        @endif

        @if ($errors->any())
            <script>
                window.addEventListener('load', function() {
                    var errorMessage = "<ul>";
                    @foreach ($errors->all() as $error)
                        errorMessage += "<li>{{ $error }}</li>";
                    @endforeach
                    errorMessage += "</ul>";

                    Swal.fire({
                        title: "Error!",
                        html: errorMessage,
                        icon: "error"
                    });
                });
            </script>
        @endif

        @if (session('success_message'))
            <script>
                window.addEventListener('load', function() {
                    Swal.fire({
                        title: "Success",
                        text: "{{ session('success_message') }}",
                        icon: "success"
                    });
                });
            </script>
        @endif

        @if (session('error_message'))
            <script>
                window.addEventListener('load', function() {
                    Swal.fire({
                        title: "Error",
                        text: "{{ session('error_message') }}",
                        icon: "error"
                    });
                });
            </script>
        @endif

        @if (session('success_delete_message'))
            <script>
                window.addEventListener('load', function() {
                    Swal.fire({
                        title: "Success",
                        text: "{{ session('success_delete_message') }}",
                        icon: "success"
                    });
                });
            </script>
        @endif
    </div>


    <!-- header area -->
    @include('frontend.layouts.header')
    <!-- header area end -->


    <!-- popup search -->
    <div class="search-popup">
        <button class="close-search" type="button" aria-label="{{ app()->getLocale() === 'ar' ? 'إغلاق البحث' : 'Close search' }}">
            <span class="far fa-times" aria-hidden="true"></span>
        </button>
        <form action="{{ route('home_Index_Search') }}" method="GET">
            <div class="form-group">
                <input type="search" id="psfm-site-search" name="search" placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث في خدمات PSFM ومقالاتها' : 'Search PSFM services and insights' }}" aria-label="{{ app()->getLocale() === 'ar' ? 'ابحث في خدمات PSFM ومقالاتها' : 'Search PSFM services and insights' }}" autocomplete="off" enterkeyhint="search" required>
                <button type="submit" aria-label="{{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}">
                    <i class="far fa-search" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    </div>
    <!-- popup search end -->




    <main class="main">


        <!-- ---------------PAGE CONTENT -->
        @yield('content')
        <!-- ---------------PAGE CONTENT -->


    </main>




    <!-- footer area -->
    @include('frontend.layouts.footer')
    <!-- footer area end -->

    <nav class="psfm-mobile-action-bar" aria-label="{{ $isRtl ? 'إجراءات تواصل سريعة' : 'Quick contact actions' }}">
        <a href="https://wa.me/{{ $contact['whatsapp_href'] ?? '966510502530' }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="mobile_sticky_whatsapp" aria-label="{{ $isRtl ? 'تواصل مع PSFM عبر واتساب' : 'WhatsApp PSFM' }}">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            <span>{{ $isRtl ? 'واتساب' : 'WhatsApp' }}</span>
        </a>
        <a href="tel:{{ $contact['phone_href'] ?? '+966126969308' }}" data-psfm-event="call_click" data-psfm-cta="mobile_sticky_call" aria-label="{{ $isRtl ? 'اتصل بـ PSFM' : 'Call PSFM' }}">
            <i class="fas fa-phone-alt" aria-hidden="true"></i>
            <span>{{ $isRtl ? 'اتصال' : 'Call' }}</span>
        </a>
        <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()) }}" data-psfm-event="quote_click" data-psfm-cta="mobile_sticky_quote" aria-label="{{ $isRtl ? 'اطلب عرض سعر من PSFM' : 'Request a PSFM quotation' }}">
            <i class="far fa-file-signature" aria-hidden="true"></i>
            <span>{{ $isRtl ? 'عرض سعر' : 'Quote' }}</span>
        </a>
    </nav>

    @include('frontend.layouts.ai-assistant')



    <!-- scroll-top -->
    <button type="button" id="scroll-top" aria-label="{{ app()->getLocale() === 'ar' ? 'العودة إلى الأعلى' : 'Back to top' }}">
        <i class="far fa-long-arrow-up" aria-hidden="true"></i>
    </button>
    <!-- scroll-top end -->


    @include('frontend.layouts.javascript')



    {{-- --------------------Google Translator ----------- --}}
    {{-- @include('frontend.layouts.google-translate') --}}
    {{-- --------------------Google Translator ----------- --}}


    <script>
        window.PSFM_BREADCRUMB_CTA = {
            callLabel: @json($isRtl ? 'اتصل الآن' : 'Call Now'),
            emailLabel: @json($isRtl ? 'البريد الإلكتروني' : 'Email Address'),
            quoteLabel: @json($isRtl ? 'طلب عرض مهني' : 'Request a Proposal'),
            callHref: @json('tel:' . ($contact['phone_href'] ?? '+966126969308')),
            emailHref: @json('mailto:' . ($contact['email'] ?? 'info@premium-sa.com')),
            quoteHref: @json(\App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()))
        };

        (function() {
            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reduceMotion || !document.documentElement.style) {
                return;
            }

            var ticking = false;

            function updateAmbientScroll() {
                var scrollValue = Math.max(-80, Math.min(160, window.scrollY * 0.12));
                document.documentElement.style.setProperty('--psfm-ambient-scroll', scrollValue.toFixed(2) + 'px');
                ticking = false;
            }

            function requestAmbientUpdate() {
                if (ticking) {
                    return;
                }

                ticking = true;
                window.requestAnimationFrame(updateAmbientScroll);
            }

            updateAmbientScroll();
            window.addEventListener('scroll', requestAmbientUpdate, {
                passive: true
            });
        })();
    </script>

    <!-- js -->
    <script src="{{ asset('frontend') }}/assets/js/jquery-3.7.1.min.js" defer></script>
    <script src="{{ asset('frontend') }}/assets/js/bootstrap.bundle.min.js" defer></script>
    @if ($needsCarouselAssets)
        <script src="{{ asset('frontend') }}/assets/js/owl.carousel.min.js" defer></script>
    @endif
    @if ($needsAnimationAssets)
        <script src="{{ asset('frontend') }}/assets/js/wow.min.js" defer></script>
    @endif
    <script src="{{ asset('frontend') }}/assets/js/main.js?v={{ $psfmAssetVersion('frontend/assets/js/main.js') }}" defer></script>
    <script>
        (function(w, d) {
            var assistantScriptSrc = @json(asset('frontend/assets/js/psfm-ai-assistant.js') . '?v=' . $psfmAssetVersion('frontend/assets/js/psfm-ai-assistant.js'));
            var assistantCssHref = @json(asset($psfmAiAssistantCssPath) . '?v=' . $psfmAssetVersion($psfmAiAssistantCssPath));
            var loadStarted = false;
            var loadFinished = false;
            var pendingOpen = false;

            function hasAssistant() {
                return Boolean(d.querySelector('.psfm-ai-assistant:not([data-assistant-mode="visual"])'));
            }

            function syncAssistantViewportBridge() {
                var assistant = d.querySelector('.psfm-ai-assistant.is-home-page');
                var shouldTrackHomeFirstViewport = Boolean(
                    assistant
                    && w.matchMedia
                    && w.matchMedia('(max-width: 991.98px)').matches
                );
                var shouldDeferFloatingControls = Boolean(
                    shouldTrackHomeFirstViewport
                    && w.scrollY < 220
                    && !assistant.classList.contains('is-open')
                );

                d.documentElement.classList.toggle('psfm-ai-assistant-viewport-ready', shouldTrackHomeFirstViewport);
                d.documentElement.classList.toggle('psfm-home-mobile-first-viewport', shouldDeferFloatingControls);
                if (assistant) {
                    assistant.classList.toggle('is-home-mobile-first-viewport', shouldDeferFloatingControls);
                }
            }

            function loadAssistantCss() {
                if (d.getElementById('psfm-ai-assistant-css')) {
                    return;
                }

                var link = d.createElement('link');
                link.id = 'psfm-ai-assistant-css';
                link.rel = 'stylesheet';
                link.href = assistantCssHref;
                d.head.appendChild(link);
            }

            function loadAssistant(options) {
                if (!hasAssistant()) {
                    return;
                }

                loadAssistantCss();

                if (loadFinished) {
                    if (options && options.open) {
                        var readyLauncher = d.querySelector('.psfm-ai-launcher');
                        if (readyLauncher) {
                            readyLauncher.click();
                        }
                    }
                    return;
                }

                pendingOpen = pendingOpen || Boolean(options && options.open);

                if (loadStarted) {
                    return;
                }

                loadStarted = true;
                var script = d.createElement('script');
                script.src = assistantScriptSrc;
                script.defer = true;
                script.onload = function() {
                    loadFinished = true;
                    if (pendingOpen) {
                        pendingOpen = false;
                        w.setTimeout(function() {
                            var launcher = d.querySelector('.psfm-ai-launcher');
                            if (launcher) {
                                launcher.click();
                            }
                        }, 40);
                    }
                };
                d.body.appendChild(script);
            }

            d.addEventListener('click', function(event) {
                var launcher = event.target && event.target.closest ? event.target.closest('.psfm-ai-launcher') : null;
                if (!launcher || loadFinished) {
                    return;
                }

                if (launcher.closest('.psfm-ai-assistant[data-assistant-mode="visual"]')) {
                    return;
                }

                event.preventDefault();
                event.stopPropagation();
                loadAssistant({ open: true });
            }, true);

            d.addEventListener('focusin', function(event) {
                if (event.target && event.target.closest && event.target.closest('.psfm-ai-assistant')) {
                    loadAssistant();
                }
            }, { passive: true });

            syncAssistantViewportBridge();
            w.addEventListener('scroll', syncAssistantViewportBridge, { passive: true });
            w.addEventListener('resize', syncAssistantViewportBridge, { passive: true });

            function scheduleIdleLoad() {
                if (!hasAssistant()) {
                    return;
                }

                if (w.matchMedia && w.matchMedia('(max-width: 991.98px)').matches) {
                    return;
                }

                w.setTimeout(function() {
                    if ('requestIdleCallback' in w) {
                        w.requestIdleCallback(function() {
                            loadAssistant();
                        }, { timeout: 6000 });
                        return;
                    }

                    loadAssistant();
                }, 12000);
            }

            if (d.readyState === 'complete') {
                scheduleIdleLoad();
            } else {
                w.addEventListener('load', scheduleIdleLoad, { once: true });
            }
        })(window, document);
    </script>

</body>


</html>
