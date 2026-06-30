@extends('frontend.layouts.master')
@section('title', __('site.navigation.home'))
@section('meta_title', app()->getLocale() === 'ar'
    ? 'إدارة مرافق وتوريد قوى عاملة وصيانة في السعودية | PSFM'
    : 'Facility Management & Manpower Services in Saudi Arabia | PSFM')
@section('meta_description', app()->getLocale() === 'ar'
    ? 'توفر PSFM من مقرها في جدة خدمات إدارة مرافق وقوى عاملة وتنظيف وصيانة وHVAC وMEP وأعمال مدنية في أنحاء السعودية مع دعم 24/7.'
    : 'PSFM supports Saudi businesses with facility management, manpower supply, cleaning, HVAC, MEP, civil works, maintenance, and 24/7 support.')
@section('meta_keywords', app()->getLocale() === 'ar'
    ? 'إدارة مرافق السعودية, توريد عمالة السعودية, خدمات تنظيف السعودية, صيانة مباني جدة, صيانة تكييف السعودية, صيانة HVAC جدة, خدمات MEP السعودية'
    : 'facility management saudi arabia, manpower supply saudi arabia, commercial cleaning saudi arabia, housekeeping services jeddah, mep maintenance saudi arabia, hvac maintenance jeddah, industrial manpower supply saudi arabia')
@section('og_type', 'website')
@section('canonical', route('home_Index'))

@php
    $contact = config('psfm.contact');
    $headOfficeHoursRows = app(\App\Services\GoogleBusinessProfileHoursService::class)->officeHoursRows();
    $pageSections = $pageSections ?? collect();
    $homeClientTrustSection = $pageSections->get('client_trust');
    $homeCoverageSection = $pageSections->get('saudi_coverage');
    $homeIndustriesSection = $pageSections->get('industries');
    $homeProjectSection = $pageSections->get('project_highlights');
    $hero = $localizedHome['hero'] ?? config('psfm.homepage.hero');
    $cta = $localizedHome['cta'] ?? config('psfm.homepage.cta');
    $homeLabels = $localizedHome['hero_labels'] ?? trans('site.home_labels');
    $bannerTitle = trim(strip_tags($heroBanner?->title ?? ''));
    $bannerSummary = trim(strip_tags($heroBanner?->sort_description ?: ($heroBanner?->description ?? '')));
    $heroTitle = app()->getLocale() === 'ar'
        ? 'إدارة المرافق، توريد القوى العاملة وخدمات الصيانة في المملكة العربية السعودية'
        : ($bannerTitle ?: 'Facility Management, Manpower Supply & Maintenance Services in Saudi Arabia');
    $heroSummary = app()->getLocale() === 'ar'
        ? 'تدعم PSFM المنشآت التجارية والصناعية والضيافة والتجزئة والخدمات اللوجستية والمشاريع في المملكة العربية السعودية من خلال قوى عاملة تحت الإشراف، والتنظيف، والتدبير، والتكييف، وMEP، والأعمال المدنية، وحلول الصيانة.'
        : ($bannerSummary ?: 'PSFM supports commercial, industrial, hospitality, retail, logistics, and project-based facilities across Saudi Arabia with supervised manpower, cleaning, housekeeping, HVAC, MEP, civil works, and maintenance solutions.');
    $heroMediaPathResolver = static function (?string $path): ?string {
        $path = trim((string) $path, '/');

        if ($path === '') {
            return null;
        }

        foreach ([public_path($path)] as $candidate) {
            if (file_exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    };
    $heroMediaPathExists = static fn (?string $path): bool => (bool) $heroMediaPathResolver($path);
    $heroBannerImage = \App\Support\PublicMedia::safeFilename($heroBanner?->image);
    $heroLogoOnlyFilenames = [
        'psfm-saudi-ambient-logo.webp',
        'psfm-saudi-ambient-logo.png',
    ];
    $heroBannerImageExists = $heroBannerImage && $heroMediaPathExists("media/banner/{$heroBannerImage}");
    $heroBackground = $heroBannerImageExists
        ? \App\Support\PsfmMedia::assetIfExists('media/banner', $heroBannerImage)
        : \App\Support\PsfmMedia::websiteHeroImage();
    $heroBannerSlides = collect($heroBanners ?? [])
        ->filter(fn ($banner) => $banner && \App\Support\PublicMedia::safeFilename($banner->image) && $heroMediaPathExists('media/banner/' . \App\Support\PublicMedia::safeFilename($banner->image)))
        ->reject(fn ($banner) => in_array(\App\Support\PublicMedia::safeFilename($banner->image), $heroLogoOnlyFilenames, true))
        ->map(function ($banner) {
            $title = trim(strip_tags($banner->title ?? ''));
            $filename = \App\Support\PublicMedia::safeFilename($banner->image);

            return [
                'path' => "media/banner/{$filename}",
                'title' => $title,
                'alt' => app()->getLocale() === 'ar'
                    ? 'خدمات إدارة المرافق والقوى العاملة من PSFM في المملكة العربية السعودية'
                    : ($title ? "{$title} by PSFM in Saudi Arabia" : 'Professional facility management and manpower support by PSFM in Saudi Arabia'),
            ];
        })
        ->unique('path')
        ->take(6)
        ->values();
    $heroBackgroundAssetPath = ltrim(parse_url($heroBackground, PHP_URL_PATH) ?: '', '/');
    if (in_array(\App\Support\PublicMedia::safeFilename(basename($heroBackgroundAssetPath)), $heroLogoOnlyFilenames, true)) {
        $heroBackground = \App\Support\PsfmMedia::websiteHeroImage();
        $heroBackgroundAssetPath = ltrim(parse_url($heroBackground, PHP_URL_PATH) ?: '', '/');
    }
    if ($heroBannerSlides->isEmpty()) {
        $heroBannerSlides = collect([[
            'path' => $heroBackgroundAssetPath,
            'title' => $heroTitle,
            'alt' => app()->getLocale() === 'ar'
                ? 'تنسيق خدمات إدارة المرافق من PSFM في المملكة العربية السعودية'
                : 'PSFM facility management service coordination across Saudi Arabia',
        ]]);
    }
    $heroBackgroundPathInfoFromUrl = pathinfo($heroBackgroundAssetPath);
    $heroBackgroundIsMediaPath = str_starts_with($heroBackgroundAssetPath, 'media/');
    $heroBackgroundDirectory = $heroBannerImageExists
        ? 'banner'
        : trim($heroBackgroundPathInfoFromUrl['dirname'] ?? 'about', './');
    if (! $heroBannerImageExists && $heroBackgroundIsMediaPath) {
        $heroBackgroundDirectory = trim(preg_replace('/^media\//', '', $heroBackgroundDirectory), '/');
    }
    $heroBackgroundFilename = $heroBannerImageExists
        ? $heroBannerImage
        : ($heroBackgroundPathInfoFromUrl['basename'] ?? 'psfm-facility-management-technical-team.jpg');
    $heroBackgroundPathInfo = pathinfo($heroBackgroundFilename);
    $heroBackgroundBasePath = $heroBackgroundIsMediaPath ? "media/{$heroBackgroundDirectory}" : $heroBackgroundDirectory;
    $heroBackgroundWebpPath = "{$heroBackgroundBasePath}/{$heroBackgroundPathInfo['filename']}.webp";
    $heroBackgroundFallbackPath = "{$heroBackgroundBasePath}/{$heroBackgroundFilename}";
    $heroBackgroundResolvedWebpPath = $heroMediaPathResolver($heroBackgroundWebpPath);
    $heroBackgroundResolvedFallbackPath = $heroMediaPathResolver($heroBackgroundFallbackPath);
    $heroBackgroundOptimized = $heroBackgroundResolvedWebpPath ? asset('/' . $heroBackgroundWebpPath) : $heroBackground;
    $heroBackgroundOptimizedVersion = $heroBackgroundResolvedWebpPath
        ? filemtime($heroBackgroundResolvedWebpPath)
        : ($heroBackgroundResolvedFallbackPath ? filemtime($heroBackgroundResolvedFallbackPath) : null);
    $heroBackgroundPreload = $heroBackgroundOptimized . ($heroBackgroundOptimizedVersion ? '?v=' . $heroBackgroundOptimizedVersion : '');
    $heroBackgroundVersioned = $heroBackgroundPreload;
    $heroBackgroundOptimizedPath = ltrim(parse_url($heroBackgroundOptimized, PHP_URL_PATH) ?: '', '/');
    $heroBackgroundOptimizedPathInfo = pathinfo($heroBackgroundOptimizedPath ?: $heroBackgroundAssetPath);
    $heroBackgroundVariantDirectory = trim($heroBackgroundOptimizedPathInfo['dirname'] ?? '', '.');
    $heroImageSizes = '(max-width: 575px) calc(100vw - 32px), (max-width: 1199px) min(660px, calc(100vw - 48px)), 42vw';
    $heroVariantPathResolver = $heroMediaPathResolver;
    $heroBackgroundPreloadSrcset = collect([480, 768, 1200, 1600])
        ->map(function ($width) use ($heroBackgroundVariantDirectory, $heroBackgroundOptimizedPathInfo, $heroVariantPathResolver) {
            $variantPath = trim($heroBackgroundVariantDirectory . '/' . ($heroBackgroundOptimizedPathInfo['filename'] ?? '') . "-{$width}w.webp", '/');
            $resolvedVariantPath = $heroVariantPathResolver($variantPath);

            return $resolvedVariantPath
                ? asset('/' . $variantPath) . '?v=' . filemtime($resolvedVariantPath) . " {$width}w"
                : null;
        })
        ->filter()
        ->values()
        ->implode(', ');
    $homepageFaqsForDisplay = collect($localizedHome['faqs'] ?? config('psfm.homepage.faqs', []))
        ->filter(fn ($faq) => !empty($faq['question']) && !empty($faq['answer']))
        ->values();
    $clientTrustFaqs = collect(app()->getLocale() === 'ar' ? [
        [
            'question' => 'لماذا تختار الشركات PSFM لإدارة المرافق في السعودية؟',
            'answer' => 'تختار الشركات PSFM لخدمات إدارة المرافق والقوى العاملة والتنظيف والصيانة وHVAC والكهرباء والسباكة والأعمال المدنية ودعم المشاريع في السعودية.',
        ],
        [
            'question' => 'هل تقدم PSFM توريد قوى عاملة داخل المملكة؟',
            'answer' => 'نعم. تقدم PSFM دعماً لتوريد القوى العاملة للعملاء التجاريين والصناعيين والضيافة والتجزئة والمشاريع في السعودية.',
        ],
        [
            'question' => 'هل تقدم PSFM خدمات التنظيف والتدبير؟',
            'answer' => 'نعم. تقدم PSFM خدمات تنظيف وتدبير للمكاتب والمباني التجارية ومرافق الضيافة والتجزئة ومواقع المشاريع.',
        ],
        [
            'question' => 'هل تدعم PSFM صيانة HVAC والكهرباء والسباكة؟',
            'answer' => 'نعم. تراجع PSFM طلبات صيانة التكييف وHVAC والكهرباء والسباكة وصيانة المباني حسب الموقع والنطاق.',
        ],
        [
            'question' => 'كيف يطلب العميل عرض سعر من PSFM؟',
            'answer' => 'يمكن التواصل مع PSFM عبر الهاتف أو واتساب أو البريد الإلكتروني لطلب عرض مخصص لإدارة المرافق أو القوى العاملة أو التنظيف أو الصيانة أو المقاولات.',
        ],
    ] : [
        [
            'question' => 'Why do businesses choose PSFM for facility management in Saudi Arabia?',
            'answer' => 'Businesses choose PSFM for reliable facility management, trained manpower, responsive coordination, cleaning, maintenance, HVAC, electrical, plumbing, civil works, and project support services across Saudi Arabia.',
        ],
        [
            'question' => 'Does PSFM provide manpower supply services across KSA?',
            'answer' => 'Yes. PSFM provides manpower supply support for commercial, industrial, hospitality, retail, and project-based clients across Saudi Arabia.',
        ],
        [
            'question' => 'Does PSFM provide cleaning and housekeeping services?',
            'answer' => 'Yes. PSFM provides professional cleaning and housekeeping services for offices, commercial buildings, hospitality facilities, retail sites, and project locations.',
        ],
        [
            'question' => 'Does PSFM handle AC/HVAC, electrical, and plumbing maintenance?',
            'answer' => 'Yes. PSFM provides AC/HVAC, electrical, plumbing, and general building maintenance support for clients across Saudi Arabia.',
        ],
        [
            'question' => 'How can clients request a quotation from PSFM?',
            'answer' => 'Clients can contact PSFM by phone, WhatsApp, or email to request a customized facility management, manpower, cleaning, maintenance, or contracting quotation.',
        ],
    ]);
    $homepageFaqsForSchema = $homepageFaqsForDisplay->merge($clientTrustFaqs)->values();
    $safeLogoDestination = static function (?string $url): ?string {
        $url = trim((string) $url);

        if ($url === '' || $url === '#' || str_starts_with(strtolower($url), 'javascript:')) {
            return null;
        }

        if (str_starts_with($url, 'www.')) {
            $url = 'https://' . $url;
        }

        if (str_starts_with($url, '/')) {
            return $url === '/' ? null : $url;
        }

        $parts = parse_url($url);

        if (($parts['scheme'] ?? '') && in_array(strtolower($parts['scheme']), ['http', 'https'], true) && !empty($parts['host'])) {
            $path = trim($parts['path'] ?? '', '/');
            $host = strtolower($parts['host']);
            $siteHost = parse_url(config('app.url'), PHP_URL_HOST) ?: request()->getHost();

            if ($path === '' && in_array($host, array_filter([strtolower((string) $siteHost), 'premium-sa.com', 'www.premium-sa.com']), true)) {
                return null;
            }

            return $url;
        }

        return null;
    };
@endphp

@push('head')
    <link rel="preload" as="image" href="{{ $heroBackgroundPreload }}" @if($heroBackgroundPreloadSrcset) imagesrcset="{{ $heroBackgroundPreloadSrcset }}" imagesizes="{{ $heroImageSizes }}" @endif media="(min-width: 768px)" fetchpriority="high">
@endpush

@push('page-styles')
    @php
        $psfmHomeCssPath = file_exists(public_path('frontend/assets/css/psfm-home.min.css'))
            ? 'frontend/assets/css/psfm-home.min.css'
            : 'frontend/assets/css/psfm-home.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmHomeCssPath) }}?v={{ file_exists(public_path($psfmHomeCssPath)) ? filemtime(public_path($psfmHomeCssPath)) : time() }}">
    <style>
        .homepage-hero {
            background:
                radial-gradient(circle at 82% 18%, rgba(226, 31, 38, 0.2), transparent 28%),
                linear-gradient(112deg, rgba(5, 15, 30, 0.96) 0%, rgba(8, 23, 43, 0.9) 48%, rgba(21, 36, 60, 0.8) 100%) !important;
        }

        .homepage-hero .wow,
        html[dir="rtl"] .homepage-hero .wow {
            visibility: visible !important;
            opacity: 1 !important;
            animation: none !important;
            -webkit-animation: none !important;
            animation-delay: 0s !important;
            -webkit-animation-delay: 0s !important;
        }

        .homepage-hero .hero-layout::before,
        .homepage-hero .hero-layout::after,
        .hero-saudi-ambient,
        .hero-ambient-logo {
            content: none !important;
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            background: none !important;
            background-image: none !important;
            filter: none !important;
            transform: none !important;
        }

        @media (min-width: 1200px) {
            .homepage-hero,
            html[dir="rtl"] .homepage-hero {
                padding-top: clamp(52px, 5vw, 70px) !important;
                padding-bottom: clamp(48px, 4.4vw, 66px) !important;
            }

            .homepage-hero .hero-layout,
            html[dir="rtl"] .homepage-hero .hero-layout {
                align-items: center !important;
                gap: clamp(32px, 4vw, 58px) !important;
            }

            .homepage-hero .hero-copy,
            html[dir="rtl"] .homepage-hero .hero-copy {
                max-width: 660px !important;
            }

            .homepage-hero .hero-copy {
                transform: translateX(90px) !important;
            }

            html[dir="rtl"] .homepage-hero .hero-copy {
                transform: translateX(-90px) !important;
            }

            .homepage-hero .hero-copy h1,
            .homepage-hero .hero-main-title,
            .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-copy h1,
            html[dir="rtl"] .homepage-hero .hero-main-title,
            html[dir="rtl"] .homepage-hero .hero-main-title span {
                max-width: 640px !important;
                font-size: clamp(34px, 2.7vw, 40px) !important;
                line-height: 1.12 !important;
                margin-top: 12px !important;
                margin-bottom: 14px !important;
                letter-spacing: 0 !important;
                overflow-wrap: normal !important;
                word-break: normal !important;
            }

            .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-main-title span {
                display: block !important;
                width: 100% !important;
            }

            .homepage-hero .hero-copy > p,
            html[dir="rtl"] .homepage-hero .hero-copy > p {
                max-width: 590px !important;
                font-size: 0.98rem !important;
                line-height: 1.62 !important;
            }

            .homepage-hero .hero-actions,
            html[dir="rtl"] .homepage-hero .hero-actions {
                max-width: 610px !important;
                gap: 10px !important;
                margin-top: 22px !important;
            }

            .homepage-hero .hero-market-note,
            html[dir="rtl"] .homepage-hero .hero-market-note {
                max-width: 590px !important;
                min-height: auto !important;
                margin-top: 18px !important;
                padding: 14px 16px !important;
                font-size: 0.88rem !important;
                line-height: 1.5 !important;
            }

            .homepage-hero .hero-visual-wrap,
            html[dir="rtl"] .homepage-hero .hero-visual-wrap {
                max-width: 480px !important;
            }
        }

        @media (max-width: 1199.98px) {
            main.main {
                padding-top: var(--psfm-fixed-header-height) !important;
            }

            .homepage-hero .hero-layout,
            html[dir="rtl"] .homepage-hero .hero-layout {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 26px !important;
                align-items: start !important;
            }

            .homepage-hero .hero-copy,
            html[dir="rtl"] .homepage-hero .hero-copy {
                order: 1 !important;
                width: min(100%, 760px) !important;
                max-width: 760px !important;
                margin-inline: auto !important;
                text-align: center !important;
            }

            .homepage-hero .hero-visual-wrap,
            html[dir="rtl"] .homepage-hero .hero-visual-wrap {
                order: 2 !important;
                width: min(100%, 660px) !important;
                max-width: 660px !important;
                margin-inline: auto !important;
            }

            .homepage-hero .hero-visual-card {
                height: clamp(270px, 38vw, 360px) !important;
                min-height: 270px !important;
                max-height: 360px !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1199.98px) {
            .homepage-hero {
                padding-top: 48px !important;
                padding-bottom: 44px !important;
            }

            .homepage-hero .hero-actions,
            html[dir="rtl"] .homepage-hero .hero-actions {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 10px !important;
                max-width: 720px !important;
                margin-inline: auto !important;
                justify-content: center !important;
            }

            .homepage-hero .hero-actions .theme-btn,
            .homepage-hero .hero-actions .theme-btn-white {
                flex: 1 1 210px !important;
                min-width: 0 !important;
                justify-content: center !important;
            }

            .homepage-hero .hero-visual-stats {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 10px !important;
            }
        }

        @media (max-width: 575.98px) {
            .homepage-hero,
            html[dir="rtl"] .homepage-hero {
                min-height: auto !important;
                padding-top: 26px !important;
                padding-bottom: 30px !important;
                overflow-x: hidden !important;
            }

            .homepage-hero > .container,
            html[dir="rtl"] .homepage-hero > .container {
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 14px !important;
                padding-right: 14px !important;
            }

            .homepage-hero .hero-layout,
            html[dir="rtl"] .homepage-hero .hero-layout {
                gap: 16px !important;
            }

            .homepage-hero .hero-copy,
            .homepage-hero .hero-copy h1,
            .homepage-hero .hero-main-title,
            .homepage-hero .hero-main-title span,
            .homepage-hero .hero-copy p,
            .homepage-hero .hero-market-note,
            html[dir="rtl"] .homepage-hero .hero-copy,
            html[dir="rtl"] .homepage-hero .hero-copy h1,
            html[dir="rtl"] .homepage-hero .hero-main-title,
            html[dir="rtl"] .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-copy p,
            html[dir="rtl"] .homepage-hero .hero-market-note {
                width: min(100%, 356px) !important;
                max-width: min(100%, 356px) !important;
            }

            .homepage-hero .hero-kicker,
            html[dir="rtl"] .homepage-hero .hero-kicker {
                width: min(100%, 356px) !important;
                max-width: min(100%, 356px) !important;
                min-height: 42px !important;
                padding: 9px 12px !important;
                font-size: 0.74rem !important;
                line-height: 1.2 !important;
                gap: 7px !important;
            }

            .homepage-hero .hero-copy h1,
            .homepage-hero .hero-main-title,
            .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-copy h1 {
                font-size: clamp(1.46rem, 6vw, 1.78rem) !important;
                line-height: 1.08 !important;
                margin-bottom: 12px !important;
            }

            .homepage-hero .hero-copy > p,
            html[dir="rtl"] .homepage-hero .hero-copy > p {
                font-size: 0.9rem !important;
                line-height: 1.42 !important;
                margin-bottom: 14px !important;
            }

            .homepage-hero .hero-actions,
            html[dir="rtl"] .homepage-hero .hero-actions {
                width: min(100%, 356px) !important;
                max-width: min(100%, 356px) !important;
                margin-top: 0 !important;
                margin-bottom: 14px !important;
                gap: 8px !important;
            }

            .homepage-hero .hero-actions .theme-btn,
            .homepage-hero .hero-actions .theme-btn-white,
            html[dir="rtl"] .homepage-hero .hero-actions .theme-btn,
            html[dir="rtl"] .homepage-hero .hero-actions .theme-btn-white {
                justify-content: center !important;
                min-height: 44px !important;
                padding: 10px 12px !important;
                font-size: 0.86rem !important;
                line-height: 1.15 !important;
            }

            .homepage-hero .hero-actions .theme-btn i,
            .homepage-hero .hero-actions .theme-btn-white i,
            html[dir="rtl"] .homepage-hero .hero-actions .theme-btn i,
            html[dir="rtl"] .homepage-hero .hero-actions .theme-btn-white i {
                width: 0 !important;
                min-width: 0 !important;
                height: 0 !important;
                min-height: 0 !important;
                opacity: 0 !important;
                overflow: hidden !important;
                pointer-events: none !important;
            }

            .homepage-hero .hero-market-note,
            html[dir="rtl"] .homepage-hero .hero-market-note {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr) !important;
                align-items: start !important;
                gap: 9px !important;
                margin-top: 0 !important;
                padding: 10px 12px !important;
                font-size: 0.82rem !important;
                line-height: 1.34 !important;
                text-align: start !important;
            }

            .homepage-hero .hero-market-note i,
            html[dir="rtl"] .homepage-hero .hero-market-note i {
                margin-top: 2px !important;
                width: 20px !important;
                min-width: 20px !important;
                text-align: center !important;
            }

            .homepage-hero .hero-visual-wrap,
            html[dir="rtl"] .homepage-hero .hero-visual-wrap {
                width: min(100%, 356px) !important;
                max-width: min(100%, 356px) !important;
                margin-inline: auto !important;
            }

            .homepage-hero .hero-visual-card,
            .homepage-hero .hero-visual-card.has-admin-banner-loop,
            html[dir="rtl"] .homepage-hero .hero-visual-card,
            html[dir="rtl"] .homepage-hero .hero-visual-card.has-admin-banner-loop {
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                max-height: none !important;
                aspect-ratio: 16 / 10 !important;
            }
        }

        @media (max-width: 380px) {
            .homepage-hero .hero-copy,
            .homepage-hero .hero-copy h1,
            .homepage-hero .hero-main-title,
            .homepage-hero .hero-main-title span,
            .homepage-hero .hero-copy p,
            .homepage-hero .hero-kicker,
            .homepage-hero .hero-actions,
            .homepage-hero .hero-market-note,
            .homepage-hero .hero-visual-wrap,
            html[dir="rtl"] .homepage-hero .hero-copy,
            html[dir="rtl"] .homepage-hero .hero-copy h1,
            html[dir="rtl"] .homepage-hero .hero-main-title,
            html[dir="rtl"] .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-copy p,
            html[dir="rtl"] .homepage-hero .hero-kicker,
            html[dir="rtl"] .homepage-hero .hero-actions,
            html[dir="rtl"] .homepage-hero .hero-market-note,
            html[dir="rtl"] .homepage-hero .hero-visual-wrap {
                width: min(100%, 304px) !important;
                max-width: min(100%, 304px) !important;
            }

            .homepage-hero .hero-kicker,
            html[dir="rtl"] .homepage-hero .hero-kicker {
                font-size: 0.68rem !important;
                white-space: normal !important;
            }

            .homepage-hero .hero-copy h1,
            .homepage-hero .hero-main-title,
            .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-copy h1 {
                font-size: clamp(1.34rem, 6.1vw, 1.58rem) !important;
            }

            .homepage-hero .hero-copy > p,
            html[dir="rtl"] .homepage-hero .hero-copy > p {
                font-size: 0.86rem !important;
            }

            .homepage-hero .hero-actions .theme-btn,
            .homepage-hero .hero-actions .theme-btn-white,
            html[dir="rtl"] .homepage-hero .hero-actions .theme-btn,
            html[dir="rtl"] .homepage-hero .hero-actions .theme-btn-white {
                font-size: 0.8rem !important;
            }
        }
    </style>
@endpush

@push('late-page-styles')
    <style>
        @media (min-width: 1200px) {
            .homepage-hero,
            html[dir="rtl"] .homepage-hero {
                padding-top: clamp(52px, 5vw, 70px) !important;
                padding-bottom: clamp(48px, 4.4vw, 66px) !important;
            }

            .homepage-hero .hero-layout,
            html[dir="rtl"] .homepage-hero .hero-layout {
                align-items: center !important;
                gap: clamp(32px, 4vw, 58px) !important;
            }

            .homepage-hero .hero-copy,
            html[dir="rtl"] .homepage-hero .hero-copy {
                max-width: 660px !important;
            }

            .homepage-hero .hero-copy {
                transform: translateX(90px) !important;
            }

            html[dir="rtl"] .homepage-hero .hero-copy {
                transform: translateX(-90px) !important;
            }

            .homepage-hero .hero-copy h1,
            .homepage-hero .hero-main-title,
            .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-copy h1,
            html[dir="rtl"] .homepage-hero .hero-main-title,
            html[dir="rtl"] .homepage-hero .hero-main-title span {
                max-width: 640px !important;
                font-size: clamp(34px, 2.7vw, 40px) !important;
                line-height: 1.12 !important;
                margin-top: 12px !important;
                margin-bottom: 14px !important;
                letter-spacing: 0 !important;
                overflow-wrap: normal !important;
                word-break: normal !important;
            }

            .homepage-hero .hero-main-title span,
            html[dir="rtl"] .homepage-hero .hero-main-title span {
                display: block !important;
                width: 100% !important;
            }

            .homepage-hero .hero-copy > p,
            html[dir="rtl"] .homepage-hero .hero-copy > p {
                max-width: 590px !important;
                font-size: 0.98rem !important;
                line-height: 1.62 !important;
            }

            .homepage-hero .hero-actions,
            html[dir="rtl"] .homepage-hero .hero-actions {
                max-width: 610px !important;
                gap: 10px !important;
                margin-top: 22px !important;
            }

            .homepage-hero .hero-market-note,
            html[dir="rtl"] .homepage-hero .hero-market-note {
                max-width: 590px !important;
                min-height: auto !important;
                margin-top: 18px !important;
                padding: 14px 16px !important;
                font-size: 0.88rem !important;
                line-height: 1.5 !important;
            }

            .homepage-hero .hero-visual-wrap,
            html[dir="rtl"] .homepage-hero .hero-visual-wrap {
                max-width: 480px !important;
            }
        }

        @media (max-width: 575.98px) {
            .homepage-hero .hero-market-note,
            html[dir="rtl"] .homepage-hero .hero-market-note {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr) !important;
                align-items: start !important;
                gap: 9px !important;
                margin-top: 0 !important;
                padding: 10px 12px !important;
                font-size: 0.82rem !important;
                line-height: 1.34 !important;
                text-align: start !important;
            }

            .homepage-hero .hero-market-note i,
            html[dir="rtl"] .homepage-hero .hero-market-note i {
                margin-top: 2px !important;
                width: 20px !important;
                min-width: 20px !important;
                text-align: center !important;
            }
        }

        .homepage-hero .hero-visual-stats,
        html[dir="rtl"] .homepage-hero .hero-visual-stats {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 14px !important;
        }

        .homepage-hero .hero-visual-stats span,
        html[dir="rtl"] .homepage-hero .hero-visual-stats span {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 12px !important;
            min-height: 74px !important;
            padding: 16px 18px !important;
            border: 1px solid rgba(226, 232, 240, 0.95) !important;
            border-radius: 8px !important;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
            box-shadow: 0 12px 28px rgba(7, 23, 44, 0.12) !important;
            color: #102033 !important;
            opacity: 1 !important;
            visibility: visible !important;
            overflow: visible !important;
            text-indent: 0 !important;
            white-space: normal !important;
        }

        .homepage-hero .hero-visual-stats i,
        html[dir="rtl"] .homepage-hero .hero-visual-stats i {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex: 0 0 auto !important;
            width: 18px !important;
            min-width: 18px !important;
            color: #087f5b !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .homepage-hero .hero-visual-stat-label,
        html[dir="rtl"] .homepage-hero .hero-visual-stat-label {
            display: block !important;
            min-width: 0 !important;
            color: #102033 !important;
            font-family: inherit !important;
            font-size: 1rem !important;
            font-weight: 900 !important;
            line-height: 1.18 !important;
            letter-spacing: 0 !important;
            opacity: 1 !important;
            visibility: visible !important;
            text-indent: 0 !important;
            white-space: normal !important;
            overflow: visible !important;
            overflow-wrap: normal !important;
            word-break: normal !important;
        }

        @media (max-width: 1199.98px) {
            .homepage-hero .hero-visual-stats,
            html[dir="rtl"] .homepage-hero .hero-visual-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }

        @media (max-width: 575.98px) {
            .homepage-hero .hero-visual-stats,
            html[dir="rtl"] .homepage-hero .hero-visual-stats {
                grid-template-columns: 1fr !important;
            }

            .homepage-hero .hero-visual-stats span,
            html[dir="rtl"] .homepage-hero .hero-visual-stats span {
                min-height: 58px !important;
                padding: 13px 15px !important;
            }
        }
    </style>
@endpush

@if ($homepageFaqsForSchema->isNotEmpty())
    @push('structured-data')
        @php
            $homepageFaqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $homepageFaqsForSchema->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => strip_tags($faq['answer']),
                    ],
                ])->all(),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($homepageFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush
@endif

@push('structured-data')
    @php
        $homepagePriorityPages = collect([
            ['name' => app()->getLocale() === 'ar' ? 'شركة إدارة مرافق في السعودية' : 'Facility Management Company in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Single', 'facilities-management'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'شركة توريد قوى عاملة في السعودية' : 'Manpower Supply Company in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Single', 'manpower-supply-services'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'خدمات تنظيف في السعودية' : 'Cleaning Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Single', 'specialized-cleaning-services'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'خدمات صيانة HVAC في السعودية' : 'AC & HVAC Maintenance Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Single', 'maintenance-operation-services'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'خدمات Soft FM في السعودية' : 'Soft FM Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'soft-fm-services-saudi-arabia'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'خدمات Hard FM في السعودية' : 'Hard FM Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'hard-fm-services-saudi-arabia'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'إدارة مرافق المكاتب في السعودية' : 'Office Facility Management Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'office-facility-management-services-saudi-arabia'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'إدارة مرافق المستودعات في السعودية' : 'Warehouse Facility Management Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'warehouse-facility-management-services-saudi-arabia'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'إدارة مرافق المولات في السعودية' : 'Shopping Mall Facility Management in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'shopping-mall-facility-management-saudi-arabia'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'إدارة مرافق المجمعات السكنية في السعودية' : 'Residential Compound Facility Management in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'residential-compound-facility-management-saudi-arabia'), app()->getLocale())],
            ['name' => app()->getLocale() === 'ar' ? 'إدارة مرافق المصانع في السعودية' : 'Factory Facility Management Services in Saudi Arabia', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_ServiceArea_Single', 'factory-facility-management-services-saudi-arabia'), app()->getLocale())],
        ]);
        $homepagePrioritySchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'PSFM priority Saudi SEO service pages',
            'itemListElement' => $homepagePriorityPages->values()->map(fn ($page, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $page['name'],
                'url' => $page['url'],
            ])->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homepagePrioritySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $heroSignals = collect($localizedHome['hero_micro_signals'] ?? config('psfm.homepage.hero_micro_signals', []));
        $topTestimonials = collect($reviews);
        $serviceAreaStatement = __('site.contact.service_area_statement');
        $manpowerCategories = collect($localizedHome['manpower_categories'] ?? config('psfm.homepage.manpower_categories', []));
        $homepageFaqs = $homepageFaqsForDisplay;
        $clientTrustMetrics = collect(app()->getLocale() === 'ar' ? [
            'دعم إدارة المرافق',
            'حلول توريد القوى العاملة',
            'فرق تنظيف وتدبير',
            'خدمات صيانة فنية',
            'دعم مشاريع وتعاقدات',
            'تغطية خدمات داخل السعودية',
        ] : [
            'Facility Management Support',
            'Manpower Supply Solutions',
            'Cleaning & Housekeeping Teams',
            'Maintenance & Technical Services',
            'Project-Based Contracting Support',
            'Saudi Arabia Service Coverage',
        ]);
        $clientTrustPoints = collect(app()->getLocale() === 'ar' ? [
            'تنسيق سريع',
            'قوى عاملة احترافية',
            'إشراف ميداني',
            'تنفيذ يراعي السلامة',
            'دعم طويل الأمد',
            'قدرة خدمة داخل المملكة',
        ] : [
            'Responsive Coordination',
            'Professional Workforce',
            'Site-Based Supervision',
            'Safety-Focused Execution',
            'Long-Term Client Support',
            'KSA-Wide Service Capability',
        ]);
        $googleBusinessProfileUrl = config('psfm.reputation.google_business_profile_url');
        $googleReviewRequestUrl = config('psfm.reputation.google_review_request_url') ?: $googleBusinessProfileUrl;
        $trustSignalsContent = config('psfm.trust_signals', []);
        if ($homeClientTrustSection) {
            $trustSectionPayload = (array) ($homeClientTrustSection->items_json ?? []);
            $trustSignalsContent = array_merge($trustSignalsContent, array_filter([
                'heading_en' => $homeClientTrustSection->title_en,
                'heading_ar' => $homeClientTrustSection->title_ar,
                'intro_en' => $homeClientTrustSection->body_en,
                'intro_ar' => $homeClientTrustSection->body_ar,
                'cta_en' => $trustSectionPayload['cta_en'] ?? null,
                'cta_ar' => $trustSectionPayload['cta_ar'] ?? null,
            ], fn ($value) => filled($value)));

            if (!empty($trustSectionPayload['items']) && is_array($trustSectionPayload['items'])) {
                $trustSignalsContent['items'] = $trustSectionPayload['items'];
            } elseif (array_is_list($trustSectionPayload)) {
                $trustSignalsContent['items'] = $trustSectionPayload;
            }
        }
        if (\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($trustSignalsContent['heading_en'] ?? ''), ['top facility', 'number ' . 'one', '#1'])) {
            $trustSignalsContent['heading_en'] = 'Why Procurement Teams Shortlist PSFM for Facility Management in Saudi Arabia';
        }
        if (\Illuminate\Support\Str::contains($trustSignalsContent['heading_ar'] ?? '', ['أفضل شركات', 'الأولى', 'رقم واحد'])) {
            $trustSignalsContent['heading_ar'] = 'لماذا تضع فرق المشتريات PSFM ضمن خيارات إدارة المرافق في السعودية';
        }
        if (\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($trustSignalsContent['intro_en'] ?? ''), ['number ' . 'one', '#1', 'guaranteed ' . 'ranking', 'guaranteed ' . 'result'])) {
            $trustSignalsContent['intro_en'] = 'PSFM presents verified service capability, responsive coordination, and practical facility support for procurement teams reviewing facility management, manpower, cleaning, maintenance, and contracting partners in Saudi Arabia.';
        }
        if (\Illuminate\Support\Str::contains($trustSignalsContent['intro_ar'] ?? '', ['رقم واحد', 'نتائج مضمونة', 'تصنيف مضمون'])) {
            $trustSignalsContent['intro_ar'] = 'تعرض PSFM قدرات تشغيلية موثوقة وتنسيقاً سريعاً ودعماً عملياً لفرق المشتريات التي تراجع شركاء إدارة المرافق والقوى العاملة والتنظيف والصيانة والمقاولات في السعودية.';
        }
        $trustSignalsContent['heading_en'] = 'Why Procurement Teams Shortlist PSFM for Facility Management in Saudi Arabia';
        $trustSignalsContent['heading_ar'] = 'لماذا تضع فرق المشتريات PSFM ضمن خيارات إدارة المرافق في السعودية';
        $trustSignalsContent['intro_en'] = 'PSFM presents verified service capability, responsive coordination, and practical facility support for procurement teams reviewing facility management, manpower, cleaning, maintenance, and contracting partners in Saudi Arabia.';
        $trustSignalsContent['intro_ar'] = 'تعرض PSFM قدرات تشغيلية موثوقة وتنسيقاً سريعاً ودعماً عملياً لفرق المشتريات التي تراجع شركاء إدارة المرافق والقوى العاملة والتنظيف والصيانة والمقاولات في السعودية.';
        $feedbackSignals = collect(app()->getLocale() === 'ar' ? [
            ['label' => 'جودة الخدمة', 'text' => 'معايير إدارة المرافق والتنظيف والتنفيذ الفني'],
            ['label' => 'سرعة الاستجابة', 'text' => 'التواصل عبر الهاتف وواتساب وتنسيق المشاريع'],
            ['label' => 'موثوقية القوى العاملة', 'text' => 'قوى عاملة وتدبير ودعم مواقع بإشراف واضح'],
            ['label' => 'تنسيق المشاريع', 'text' => 'دعم الصيانة وHVAC والكهرباء والسباكة والأعمال المدنية'],
        ] : [
            ['label' => 'Service quality', 'text' => 'Facility management, cleaning, and technical execution standards'],
            ['label' => 'Responsiveness', 'text' => 'Call, WhatsApp, and project coordination speed'],
            ['label' => 'Workforce reliability', 'text' => 'Supervised manpower, housekeeping, and site support consistency'],
            ['label' => 'Project coordination', 'text' => 'Maintenance, HVAC, electrical, plumbing, civil works, and contracting support'],
        ]);
        $trustSignals = collect($trustSignalsContent['items'] ?? [])->take(3);
        $isArabicTrustLocale = app()->getLocale() === 'ar';
        $trustSignalArabicLabels = [
            'Reliable Coordination' => 'تنسيق موثوق',
            'Structured enquiry review, service scope clarification, and practical quotation preparation.' => 'مراجعة منظمة للطلبات، وتوضيح نطاق الخدمة، وتجهيز عرض سعر عملي.',
            'Professional Workforce' => 'قوى عاملة احترافية',
            'Manpower, cleaning, housekeeping, maintenance, and site support aligned with client requirements.' => 'قوى عاملة وتنظيف وتدبير وصيانة ودعم مواقع متوافق مع متطلبات العميل.',
            'Saudi Market Coverage' => 'تغطية السوق السعودي',
            'Support for Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, and wider KSA.' => 'دعم لجدة والرياض ومكة والمدينة المنورة والدمام والخبر والجبيل وينبع ومختلف مناطق المملكة.',
            'Riyadh Facility Management' => 'إدارة مرافق الرياض',
            'Jeddah Site Operations' => 'تشغيل مواقع جدة',
            'Saudi Arabia FM Standards' => 'معايير إدارة المرافق في السعودية',
            'Dammam Facility Support' => 'دعم مرافق الدمام',
            'Khobar Service Reliability' => 'موثوقية خدمات الخبر',
            'KSA-Wide FM Partner' => 'شريك إدارة مرافق داخل المملكة',
            'Professional supervision' => 'إشراف مهني',
            'Cleaning and reporting quality' => 'جودة التنظيف والتقارير',
            'Communication and consistency' => 'تواصل وانسجام تشغيلي',
            'Mobilization to daily operations' => 'من التجهيز إلى التشغيل اليومي',
            'Detail-focused operations' => 'تشغيل يراعي التفاصيل',
            'Long-term operational support' => 'دعم تشغيلي طويل الأمد',
            'Facility Management' => 'إدارة المرافق',
            'Cleaning Services' => 'خدمات التنظيف',
            'Riyadh, Saudi Arabia' => 'الرياض، المملكة العربية السعودية',
            'Jeddah, Saudi Arabia' => 'جدة، المملكة العربية السعودية',
            'Dammam, Saudi Arabia' => 'الدمام، المملكة العربية السعودية',
            'Khobar, Saudi Arabia' => 'الخبر، المملكة العربية السعودية',
            'Saudi Arabia' => 'المملكة العربية السعودية',
            'Reliable service, supervision, and site standards' => 'خدمة موثوقة وإشراف ومعايير موقع واضحة',
            'Improved cleanliness, reporting, and response times' => 'تحسين النظافة والتقارير وسرعة الاستجابة',
            'Disciplined communication and consistent service' => 'تواصل منظم وخدمة مستقرة',
            'Professional mobilization and dependable follow-up' => 'تجهيز مهني ومتابعة موثوقة',
            'Reliable support with strong attention to detail' => 'دعم موثوق مع اهتمام واضح بالتفاصيل',
            'Structured operations and long-term FM support' => 'تشغيل منظم ودعم طويل الأمد لإدارة المرافق',
            'PSFM service confidence signal' => 'مؤشر ثقة لخدمات PSFM',
        ];
        $localizeTrustSignalCopy = static fn (?string $value): string => $isArabicTrustLocale
            ? ($trustSignalArabicLabels[$value ?? ''] ?? ($value ?? ''))
            : ($value ?? '');
        $serviceTagLinks = [
            'facility management' => $localizedUrl(route('frontend_Service_Single', 'facilities-management')),
            'manpower supply' => $localizedUrl(route('frontend_Service_Single', 'manpower-supply-services')),
            'cleaning services' => $localizedUrl(route('frontend_Service_Single', 'specialized-cleaning-services')),
            'housekeeping & cleaning' => $localizedUrl(route('frontend_Service_Single', 'soft-services-housekeeping')),
            'ac/hvac & electrical maintenance' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services')),
            'plumbing & building maintenance' => $localizedUrl(route('frontend_Service_Single', 'mep-contracting')),
            'civil works & contracting' => $localizedUrl(route('frontend_Service_Single', 'civil-construction')),
        ];
        $cityTagLinks = [
            'jeddah, saudi arabia' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah')),
            'riyadh, saudi arabia' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-riyadh')),
            'makkah, saudi arabia' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-makkah')),
            'dammam, saudi arabia' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-dammam')),
            'khobar, saudi arabia' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-khobar')),
            'saudi arabia' => $localizedUrl(route('frontend_Locations_Index')),
        ];
        $clientTrustInternalLinks = collect([
            ['label' => 'Facility Management', 'url' => $localizedUrl(route('frontend_Service_Single', 'facilities-management'))],
            ['label' => 'Manpower Supply', 'url' => $localizedUrl(route('frontend_Service_Single', 'manpower-supply-services'))],
            ['label' => 'Cleaning Services', 'url' => $localizedUrl(route('frontend_Service_Single', 'specialized-cleaning-services'))],
            ['label' => 'Housekeeping Services', 'url' => $localizedUrl(route('frontend_Service_Single', 'soft-services-housekeeping'))],
            ['label' => 'Building Maintenance', 'url' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services'))],
            ['label' => 'AC/HVAC Maintenance', 'url' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services'))],
            ['label' => 'Electrical Works', 'url' => $localizedUrl(route('frontend_ServiceArea_Single', 'electrical-maintenance-services-saudi-arabia'))],
            ['label' => 'Plumbing Works', 'url' => $localizedUrl(route('frontend_ServiceArea_Single', 'plumbing-services-saudi-arabia'))],
            ['label' => 'Civil Works', 'url' => $localizedUrl(route('frontend_Service_Single', 'civil-construction'))],
            ['label' => 'Jeddah', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah'))],
            ['label' => 'Riyadh', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-riyadh'))],
            ['label' => 'Makkah', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-makkah'))],
            ['label' => 'Dammam', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-dammam'))],
            ['label' => 'Khobar', 'url' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-khobar'))],
        ]);
        $publicEmail = $contact['email'] ?? config('psfm.contact.email', 'info@premium-sa.com');
        $priorityServiceCities = collect(app()->getLocale() === 'ar' ? [
            ['label' => 'جدة', 'note' => 'المقر الرئيسي', 'slug' => 'facility-management-company-jeddah'],
            ['label' => 'الرياض', 'note' => 'طلبات الشركات', 'slug' => 'facility-management-company-riyadh'],
            ['label' => 'الدمام', 'note' => 'تشغيل وصيانة', 'slug' => 'facility-management-company-dammam'],
            ['label' => 'الخبر', 'note' => 'تجاري وضيافة', 'slug' => 'facility-management-company-khobar'],
            ['label' => 'مكة', 'note' => 'تنظيف وقوى عاملة', 'slug' => 'facility-management-company-makkah'],
            ['label' => 'المدينة', 'note' => 'دعم مرافق', 'slug' => 'facility-management-company-madinah'],
        ] : [
            ['label' => 'Jeddah', 'note' => 'Head office', 'slug' => 'facility-management-company-jeddah'],
            ['label' => 'Riyadh', 'note' => 'Corporate sites', 'slug' => 'facility-management-company-riyadh'],
            ['label' => 'Dammam', 'note' => 'Operations support', 'slug' => 'facility-management-company-dammam'],
            ['label' => 'Khobar', 'note' => 'Commercial & hospitality', 'slug' => 'facility-management-company-khobar'],
            ['label' => 'Makkah', 'note' => 'Cleaning & manpower', 'slug' => 'facility-management-company-makkah'],
            ['label' => 'Madinah', 'note' => 'Facility support', 'slug' => 'facility-management-company-madinah'],
        ]);
        $operationalSnapshotCards = collect(app()->getLocale() === 'ar' ? [
            ['icon' => 'fa-building-shield', 'title' => 'إدارة المرافق', 'body' => 'تنسيق التشغيل، دعم الموقع، وتقارير متابعة واضحة للمواقع النشطة.'],
            ['icon' => 'fa-users-gear', 'title' => 'توريد العمالة', 'body' => 'مراجعة العدد المطلوب، الورديات، الإشراف، وخطة التجهيز قبل النشر.'],
            ['icon' => 'fa-hotel', 'title' => 'التدبير المنزلي', 'body' => 'روتين يهتم بالمظهر العام للفنادق والمكاتب والمجمعات السكنية.'],
            ['icon' => 'fa-broom', 'title' => 'خدمات التنظيف', 'body' => 'تنظيف يومي وعميق وتنظيف مواقع مع نقاط تحقق للجودة والمتابعة.'],
        ] : [
            ['icon' => 'fa-building-shield', 'title' => 'Facility Management', 'body' => 'Operations coordination, site support, and clear reporting routines for active facilities.'],
            ['icon' => 'fa-users-gear', 'title' => 'Manpower Supply', 'body' => 'Workforce quantity, shift coverage, supervision, and deployment review before mobilization.'],
            ['icon' => 'fa-hotel', 'title' => 'Housekeeping', 'body' => 'Presentation-focused routines for hotels, offices, residential compounds, and guest-facing areas.'],
            ['icon' => 'fa-broom', 'title' => 'Cleaning Services', 'body' => 'Daily cleaning, deep cleaning, and site cleaning supported by practical quality checkpoints.'],
        ]);
        $homepageServiceMicrocopy = [
            'facilities-management' => [
                'en' => 'Operations coordination, site routines, supervision checkpoints, reporting discipline, and multi-service facility support for active Saudi business locations.',
                'ar' => 'تنسيق التشغيل وروتين الموقع ونقاط الإشراف والانضباط في التقارير ودعم متعدد الخدمات لمواقع الأعمال النشطة في السعودية.',
            ],
            'manpower-supply-services' => [
                'en' => 'Headcount planning, shift coverage, replacement readiness, supervised deployment, and project staffing support for commercial and industrial requirements.',
                'ar' => 'تخطيط العدد وتغطية الورديات وجاهزية البدائل والتشغيل بإشراف ودعم قوى عاملة للمشاريع والمتطلبات التجارية والصناعية.',
            ],
            'specialized-cleaning-services' => [
                'en' => 'Scheduled cleaning for offices, malls, hotels, warehouses, industrial sites, and post-construction handover areas with quality follow-up.',
                'ar' => 'تنظيف مجدول للمكاتب والمولات والفنادق والمستودعات والمواقع الصناعية ومناطق التسليم بعد الإنشاء مع متابعة الجودة.',
            ],
            'soft-services-housekeeping' => [
                'en' => 'Housekeeping routines for presentation standards, guest-facing spaces, washrooms, common areas, and daily inspection cycles.',
                'ar' => 'روتين تدبير يحافظ على مظهر الموقع والمساحات المواجهة للضيوف ودورات المياه والمناطق المشتركة وجولات التفتيش اليومية.',
            ],
            'maintenance-operation-services' => [
                'en' => 'AC/HVAC, electrical, plumbing, preventive maintenance, corrective response, and MEP coordination for building continuity.',
                'ar' => 'دعم التكييف وHVAC والكهرباء والسباكة والصيانة الوقائية والاستجابة التصحيحية وتنسيق MEP لاستمرارية المبنى.',
            ],
            'mep-contracting' => [
                'en' => 'MEP coordination for electrical, plumbing, small technical repairs, access planning, material notes, and safe handover requirements.',
                'ar' => 'تنسيق MEP للكهرباء والسباكة والإصلاحات الفنية الصغيرة وتخطيط الوصول وملاحظات المواد ومتطلبات التسليم الآمن.',
            ],
            'civil-construction' => [
                'en' => 'Minor civil works, fit-out support, painting, masonry, repair scopes, access planning, and safe site preparation before execution.',
                'ar' => 'أعمال مدنية بسيطة ودعم تشطيبات ودهانات وبناء وإصلاحات وتخطيط الوصول وتجهيز الموقع بأمان قبل التنفيذ.',
            ],
        ];
        $seoAuthorityClusters = collect(app()->getLocale() === 'ar' ? [
            [
                'title' => 'إدارة مرافق متكاملة',
                'body' => 'خدمات إدارة مرافق في السعودية تشمل التشغيل، التنسيق، الدعم الفني، ومتابعة جودة المواقع التجارية والصناعية.',
                'keywords' => 'شركة إدارة مرافق في السعودية، خدمات إدارة المرافق في جدة والرياض والدمام',
                'url' => $localizedUrl(route('frontend_Service_Single', 'facilities-management')),
            ],
            [
                'title' => 'توريد قوى عاملة',
                'body' => 'حلول توريد عمالة ماهرة وغير ماهرة، فرق تشغيل، عمالة تنظيف، ودعم مواقع المشاريع حسب نطاق العميل.',
                'keywords' => 'شركة توريد عمالة في السعودية، توريد عمالة في جدة، القوى العاملة للمشاريع',
                'url' => $localizedUrl(route('frontend_Service_Single', 'manpower-supply-services')),
            ],
            [
                'title' => 'تنظيف تجاري وتدبير',
                'body' => 'خدمات تنظيف للمكاتب والفنادق والمولات والمستودعات والمرافق التجارية مع إشراف وجودة تنفيذ.',
                'keywords' => 'شركة تنظيف في السعودية، خدمات تنظيف في جدة، تنظيف تجاري ومكتبي',
                'url' => $localizedUrl(route('frontend_Service_Single', 'specialized-cleaning-services')),
            ],
            [
                'title' => 'صيانة مباني وHVAC/MEP',
                'body' => 'دعم صيانة التكييف والكهرباء والسباكة والصيانة الوقائية والتصحيحية للمباني والمرافق.',
                'keywords' => 'شركة صيانة مباني في السعودية، صيانة HVAC، خدمات MEP',
                'url' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services')),
            ],
            [
                'title' => 'مقاولات وتجديدات',
                'body' => 'أعمال مدنية وتجديدات وصيانة مرافق للمكاتب والمباني التجارية ومواقع المشاريع حسب BOQ ونطاق العمل.',
                'keywords' => 'مقاول أعمال مدنية في السعودية، تجديد مكاتب، صيانة ومقاولات',
                'url' => $localizedUrl(route('frontend_Service_Single', 'civil-construction')),
            ],
            [
                'title' => 'بحث محلي في السعودية',
                'body' => 'صفحات محلية قوية لطلبات إدارة المرافق والتوريد والتنظيف والصيانة في جدة والرياض والدمام والخبر.',
                'keywords' => 'إدارة مرافق بالقرب مني، تنظيف في جدة، صيانة في الرياض، توريد عمالة في الدمام',
                'url' => $localizedUrl(route('frontend_Locations_Index')),
            ],
        ] : [
            [
                'title' => 'Integrated Facility Management',
                'body' => 'Professional facility management services in Saudi Arabia covering operations coordination, site support, technical follow-up, and quality supervision.',
                'keywords' => 'facility management company in Saudi Arabia, integrated facility management company KSA, facility management company in Jeddah',
                'url' => $localizedUrl(route('frontend_Service_Single', 'facilities-management')),
            ],
            [
                'title' => 'Manpower Supply & Outsourcing',
                'body' => 'Skilled and unskilled manpower supply, contract staffing, cleaning manpower, technical manpower, and project workforce support for Saudi clients.',
                'keywords' => 'manpower supply company in Saudi Arabia, manpower outsourcing company Saudi Arabia, manpower supply company Jeddah',
                'url' => $localizedUrl(route('frontend_Service_Single', 'manpower-supply-services')),
            ],
            [
                'title' => 'Commercial Cleaning & Housekeeping',
                'body' => 'Cleaning services for offices, hotels, malls, warehouses, industrial sites, and commercial buildings with supervised delivery standards.',
                'keywords' => 'cleaning services company in Saudi Arabia, commercial cleaning company Riyadh, office cleaning company Jeddah',
                'url' => $localizedUrl(route('frontend_Service_Single', 'specialized-cleaning-services')),
            ],
            [
                'title' => 'Building Maintenance, HVAC & MEP',
                'body' => 'Building maintenance, HVAC maintenance, AC maintenance, electrical, plumbing, preventive maintenance, and corrective maintenance support.',
                'keywords' => 'maintenance company in Saudi Arabia, HVAC maintenance services Saudi Arabia, MEP maintenance services Saudi Arabia',
                'url' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services')),
            ],
            [
                'title' => 'Contracting, Civil Works & Renovation',
                'body' => 'Civil works, renovation, fit-out maintenance, painting, gypsum, tile work, and commercial building repair support based on clear scope.',
                'keywords' => 'contracting company in Saudi Arabia, civil works contractor Saudi Arabia, renovation contractor Saudi Arabia',
                'url' => $localizedUrl(route('frontend_Service_Single', 'civil-construction')),
            ],
            [
                'title' => 'Local Saudi Service Intent',
                'body' => 'Jeddah-first local SEO coverage for facility services near me, cleaning services near me, maintenance support, and manpower supplier searches.',
                'keywords' => 'facility management company near me Saudi Arabia, cleaning services near me Jeddah, maintenance services near me Dammam',
                'url' => $localizedUrl(route('frontend_Locations_Index')),
            ],
        ]);
        $adminProjectHighlights = collect((array) ($homeProjectSection?->items_json ?? []))
            ->when(!array_is_list((array) ($homeProjectSection?->items_json ?? [])), fn ($items) => collect($homeProjectSection?->items_json['items'] ?? []))
            ->filter(fn ($item) => is_array($item) && !empty($item['title']))
            ->map(fn ($item) => [
                'tag' => $item['tag'] ?? $item['service'] ?? 'PSFM',
                'title' => $item['title'],
                'location' => $item['location'] ?? 'Saudi Arabia',
                'scope' => $item['scope'] ?? $item['description'] ?? 'Facility management and project support capability.',
                'image' => $item['image'] ?? 'frontend/assets/img/gallery/01.jpg',
                'url' => $item['url'] ?? route('frontend_Project_Index'),
                'image_type' => $item['image_type'] ?? 'asset',
            ]);
        $projectFallbacks = collect([
            ['tag' => 'HVAC', 'title' => 'HVAC Maintenance Support', 'location' => 'Jeddah, Saudi Arabia', 'scope' => 'AC/HVAC service coordination for active facility operations.', 'image' => 'frontend/assets/img/gallery/01.jpg'],
            ['tag' => 'Cleaning', 'title' => 'Cleaning & Housekeeping Team', 'location' => 'Makkah, Saudi Arabia', 'scope' => 'Supervised cleaning and housekeeping support for a guest-facing site.', 'image' => 'frontend/assets/img/gallery/02.jpg'],
            ['tag' => 'Manpower', 'title' => 'Manpower Supply Deployment', 'location' => 'Riyadh, Saudi Arabia', 'scope' => 'Workforce planning and site manpower coordination for project support.', 'image' => 'frontend/assets/img/gallery/03.jpg'],
            ['tag' => 'Electrical', 'title' => 'Electrical Maintenance Support', 'location' => 'Dammam, Saudi Arabia', 'scope' => 'Electrical maintenance support for commercial and technical operations.', 'image' => 'frontend/assets/img/gallery/04.jpg'],
            ['tag' => 'Maintenance', 'title' => 'Plumbing & Building Maintenance', 'location' => 'Khobar, Saudi Arabia', 'scope' => 'Building maintenance and plumbing response planning for facility uptime.', 'image' => 'frontend/assets/img/gallery/05.jpg'],
            ['tag' => 'Civil Works', 'title' => 'Civil Works & Contracting Support', 'location' => 'Jeddah, Saudi Arabia', 'scope' => 'Civil works and site coordination for project-based support.', 'image' => 'frontend/assets/img/gallery/06.jpg'],
        ])->map(fn ($item) => array_merge($item, [
            'url' => route('frontend_Project_Index'),
            'image_type' => 'asset',
        ]));
        $projectLocations = ['Jeddah, Saudi Arabia', 'Riyadh, Saudi Arabia', 'Makkah, Saudi Arabia', 'Dammam, Saudi Arabia', 'Khobar, Saudi Arabia', 'Saudi Arabia'];
        $cmsProjectHighlights = collect($projects ?? [])->values()->map(function ($project, $index) use ($projectFallbacks, $projectLocations) {
            $title = trim(strip_tags($project->title ?? ''));
            $description = trim(strip_tags($project->sort_description ?? ''));
            $projectText = strtolower($title . ' ' . $description);
            $tag = 'Project Support';

            if (\Illuminate\Support\Str::contains($projectText, ['hvac', 'ac maintenance', 'air conditioning'])) {
                $tag = 'HVAC';
            } elseif (\Illuminate\Support\Str::contains($projectText, ['clean', 'janitorial'])) {
                $tag = 'Cleaning';
            } elseif (\Illuminate\Support\Str::contains($projectText, ['manpower', 'workforce', 'labour', 'labor'])) {
                $tag = 'Manpower';
            } elseif (\Illuminate\Support\Str::contains($projectText, ['electric', 'mep'])) {
                $tag = 'Electrical';
            } elseif (\Illuminate\Support\Str::contains($projectText, ['civil', 'construction'])) {
                $tag = 'Civil Works';
            } elseif (\Illuminate\Support\Str::contains($projectText, ['maintenance', 'operation'])) {
                $tag = 'Maintenance';
            }

            $fallback = $projectFallbacks[$index % max($projectFallbacks->count(), 1)];
            $projectImage = $project->image ? \App\Support\PublicMedia::safeFilename($project->image) : null;
            $projectImagePath = $projectImage ? "media/project/{$projectImage}" : null;
            $hasProjectImage = $projectImagePath && (file_exists(base_path($projectImagePath)) || file_exists(public_path($projectImagePath)));

            return [
                'tag' => $tag,
                'title' => $title ?: $fallback['title'],
                'location' => $projectLocations[$index % count($projectLocations)],
                'scope' => $description ?: $fallback['scope'],
                'image' => $hasProjectImage ? $projectImage : $fallback['image'],
                'image_type' => $hasProjectImage ? 'project' : 'asset',
                'url' => route('frontend_Project_Single', $project->slug ?: $project->id),
            ];
        });
        $projectHighlights = $adminProjectHighlights->concat($cmsProjectHighlights)->concat($projectFallbacks)->take(6)->values();
        $locationsBySlug = $locations->keyBy('slug');
        $cityRegionGroups = collect(app()->getLocale() === 'ar' ? [
            [
                'region' => 'المنطقة الغربية',
                'summary' => 'تنسيق إدارة مرافق وقوى عاملة وتنظيف وصيانة من المقر الرئيسي في جدة لمدن المنطقة الغربية.',
                'slugs' => ['facility-management-company-jeddah', 'facility-management-company-makkah', 'facility-management-company-madinah', 'facility-management-company-yanbu', 'facility-management-company-taif'],
            ],
            [
                'region' => 'المنطقة الوسطى',
                'summary' => 'دعم تشغيلي للشركات والمشاريع في الرياض والقصيم حسب نطاق الخدمة ومتطلبات الموقع.',
                'slugs' => ['facility-management-company-riyadh', 'facility-management-company-qassim'],
            ],
            [
                'region' => 'المنطقة الشرقية',
                'summary' => 'دعم للمرافق الصناعية واللوجستية والتجارية في الدمام والخبر والجبيل والأحساء.',
                'slugs' => ['facility-management-company-dammam', 'facility-management-company-khobar', 'facility-management-company-jubail', 'facility-management-company-al-ahsa'],
            ],
            [
                'region' => 'المنطقة الجنوبية',
                'summary' => 'مراجعة طلبات التنظيف والقوى العاملة والصيانة للمواقع التجارية والمشاريع في الجنوب.',
                'slugs' => ['facility-management-company-abha', 'facility-management-company-khamis-mushait', 'facility-management-company-jazan', 'facility-management-company-najran', 'facility-management-company-al-baha'],
            ],
            [
                'region' => 'المنطقة الشمالية',
                'summary' => 'تغطية خدمات للمشاريع والمواقع التشغيلية في تبوك وحائل ونيوم حسب الجاهزية والنطاق.',
                'slugs' => ['facility-management-company-tabuk', 'facility-management-company-hail', 'facility-management-company-neom-tabuk-region'],
            ],
        ] : [
            [
                'region' => 'Western Region',
                'summary' => 'Jeddah head office coordination for facility management, manpower, cleaning, and maintenance across the Western Region.',
                'slugs' => ['facility-management-company-jeddah', 'facility-management-company-makkah', 'facility-management-company-madinah', 'facility-management-company-yanbu', 'facility-management-company-taif'],
            ],
            [
                'region' => 'Central Region',
                'summary' => 'Operational support for corporate, commercial, and project sites in Riyadh and Qassim based on scope.',
                'slugs' => ['facility-management-company-riyadh', 'facility-management-company-qassim'],
            ],
            [
                'region' => 'Eastern Province',
                'summary' => 'Industrial, logistics, commercial, and technical service coverage for Dammam, Khobar, Jubail, and Al Ahsa.',
                'slugs' => ['facility-management-company-dammam', 'facility-management-company-khobar', 'facility-management-company-jubail', 'facility-management-company-al-ahsa'],
            ],
            [
                'region' => 'Southern Region',
                'summary' => 'Cleaning, manpower, maintenance, and project support enquiries reviewed for Southern Region sites.',
                'slugs' => ['facility-management-company-abha', 'facility-management-company-khamis-mushait', 'facility-management-company-jazan', 'facility-management-company-najran', 'facility-management-company-al-baha'],
            ],
            [
                'region' => 'Northern Region',
                'summary' => 'Service coverage for project-led and operating sites in Tabuk, Hail, and NEOM / Tabuk Region where scope allows.',
                'slugs' => ['facility-management-company-tabuk', 'facility-management-company-hail', 'facility-management-company-neom-tabuk-region'],
            ],
        ])->map(function (array $group) use ($locationsBySlug) {
            $group['locations'] = collect($group['slugs'])
                ->map(fn (string $slug) => $locationsBySlug->get($slug))
                ->filter()
                ->values();

            return $group;
        })->filter(fn (array $group) => $group['locations']->isNotEmpty())->values();
    @endphp

    <section class="homepage-hero">
        <div class="container">
            <div class="hero-layout">
                <div class="hero-copy wow fadeInUp" data-wow-delay=".15s">
                    <span class="hero-kicker">
                        <i class="fa-solid fa-building-circle-check"></i>
                        {{ $homeLabels['hero_kicker'] ?? 'Saudi B2B Facility & Workforce Support' }}
                    </span>
                    <h1 class="hero-main-title">
                        <span>{{ $heroTitle }}</span>
                    </h1>
                    <p>{{ $heroSummary }}</p>

                    <div class="hero-actions">
                        <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="hero_request_quote">
                            {{ app()->getLocale() === 'ar' ? 'اطلب عرضاً' : 'Get a Proposal' }} <i class="far fa-arrow-right"></i>
                        </a>
                        <a href="{{ $localizedUrl(route('frontend_Rfq_Index')) }}" class="theme-btn-white" data-psfm-event="quote_click" data-psfm-cta="hero_submit_rfq">
                            {{ app()->getLocale() === 'ar' ? 'إرسال RFQ' : 'Submit RFQ' }} <i class="far fa-file-lines"></i>
                        </a>
                        <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="hero_whatsapp">
                            {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                    <div class="hero-market-note">
                        <i class="fa-solid fa-location-crosshairs"></i>
                        <span>{{ $homeLabels['hero_market_note'] ?? 'Saudi Arabia is PSFM\'s primary service market. Qualified GCC site enquiries are reviewed when the scope and mobilization plan are suitable.' }}</span>
                    </div>
                </div>

                <div class="hero-visual-wrap wow fadeInUp" data-wow-delay=".3s">
                    <div class="hero-visual-card has-admin-banner-loop {{ $heroBannerSlides->count() > 1 ? 'has-multiple-slides' : 'has-single-slide' }}" aria-label="{{ app()->getLocale() === 'ar' ? 'عرض مرئي لخدمات PSFM' : 'PSFM corporate service visual' }}" style="--psfm-hero-slide-count: {{ max($heroBannerSlides->count(), 1) }};">
                        <div class="hero-banner-slide-track">
                            @foreach ($heroBannerSlides as $slideIndex => $slide)
                                <div class="hero-banner-slide" style="--psfm-hero-slide-index: {{ $slideIndex }};">
                                    @include('frontend.component.optimized-image', [
                                        'path' => $slide['path'],
                                        'alt' => $slide['alt'],
                                        'width' => 720,
                                        'height' => 720,
                                        'loading' => $slideIndex === 0 ? 'eager' : 'lazy',
                                        'fetchpriority' => $slideIndex === 0 ? 'high' : null,
                                        'sizes' => $heroImageSizes,
                                        'responsiveWidths' => [480, 768, 1200, 1600],
                                    ])
                                </div>
                            @endforeach
                        </div>
                        <div class="hero-visual-shade"></div>
                        <div class="hero-visual-chip is-top">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ $homeLabels['visual_head_office'] ?? 'Jeddah Head Office' }}</span>
                        </div>
                        <div class="hero-visual-overlay">
                            <span>{{ $homeLabels['visual_label'] ?? 'Corporate FM Support' }}</span>
                            <strong>{{ $homeLabels['visual_title'] ?? 'Service coordination for commercial, industrial, hospitality, and project operations.' }}</strong>
                        </div>
                    </div>

                    <div class="hero-visual-stats" aria-label="{{ app()->getLocale() === 'ar' ? 'مؤشرات خدمات PSFM' : 'PSFM service capabilities' }}">
                        <span><i class="fa-solid fa-circle-check"></i><strong class="hero-visual-stat-label">{{ app()->getLocale() === 'ar' ? 'المقر الرئيسي في جدة' : 'Jeddah Head Office' }}</strong></span>
                        <span><i class="fa-solid fa-circle-check"></i><strong class="hero-visual-stat-label">{{ app()->getLocale() === 'ar' ? 'تغطية السوق السعودي' : 'Saudi Market Coverage' }}</strong></span>
                        <span><i class="fa-solid fa-circle-check"></i><strong class="hero-visual-stat-label">{{ app()->getLocale() === 'ar' ? 'فرق تحت الإشراف' : 'Supervised Teams' }}</strong></span>
                        <span><i class="fa-solid fa-circle-check"></i><strong class="hero-visual-stat-label">{{ app()->getLocale() === 'ar' ? 'صيانة المرافق' : 'Facility Maintenance' }}</strong></span>
                        <span><i class="fa-solid fa-circle-check"></i><strong class="hero-visual-stat-label">{{ app()->getLocale() === 'ar' ? 'توريد القوى العاملة' : 'Manpower Supply' }}</strong></span>
                        <span><i class="fa-solid fa-circle-check"></i><strong class="hero-visual-stat-label">{{ app()->getLocale() === 'ar' ? 'دعم سريع لعروض الأسعار' : 'Fast Quotation Support' }}</strong></span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="homepage-shell is-light homepage-seo-authority-section" aria-label="{{ app()->getLocale() === 'ar' ? 'محاور خدمات PSFM في السعودية' : 'PSFM Saudi SEO service authority clusters' }}">
        <div class="container">
            <div class="homepage-seo-authority">
                <div class="seo-authority-head">
                    <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'محاور البحث والخدمات' : 'Saudi Search & Service Authority' }}</span>
                    <h2>
                        {{ app()->getLocale() === 'ar'
                            ? 'محاور خدمات PSFM الأساسية لطلبات الشركات في جدة والسعودية'
                            : 'Core PSFM Service Clusters for Jeddah and Saudi Procurement Searches' }}
                    </h2>
                    <p>
                        {{ app()->getLocale() === 'ar'
                            ? 'تجمع PSFM بين إدارة المرافق، توريد القوى العاملة، التنظيف، الصيانة، والمقاولات في مسار واضح لطلبات الشركات والمشتريات.'
                            : 'PSFM connects facility management, manpower supply, cleaning, maintenance, and contracting into one clear route for Saudi business and procurement enquiries.' }}
                    </p>
                </div>
                <div class="seo-authority-grid">
                    @foreach ($seoAuthorityClusters->take(4) as $cluster)
                        <article class="seo-authority-card">
                            <h3>{{ $cluster['title'] }}</h3>
                            <p>{{ $cluster['body'] }}</p>
                            <span>{{ $cluster['keywords'] }}</span>
                            <a href="{{ $cluster['url'] }}">
                                {{ app()->getLocale() === 'ar' ? 'عرض الصفحة' : 'View service page' }}
                                <i class="far fa-arrow-right"></i>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="homepage-proof-strip" aria-label="{{ app()->getLocale() === 'ar' ? 'مؤشرات الثقة والتغطية' : 'Trust and proof bar' }}">
        <div class="container">
            <div class="hero-coverage-ribbon" aria-label="{{ app()->getLocale() === 'ar' ? 'تغطية خدمات PSFM في المملكة' : 'PSFM Saudi Arabia service coverage' }}">
                <i class="fa-solid fa-location-dot"></i>
                <span>{{ $homeLabels['visual_ksa_coverage'] ?? 'Saudi Arabia Service Coverage' }}</span>
            </div>

            <div class="proof-signal-grid">
                @foreach ($heroSignals as $signal)
                    <article class="proof-signal-card">
                        <span class="proof-icon"><i class="fa-solid fa-circle-check"></i></span>
                        <div>
                            <strong>{{ $signal['title'] }}</strong>
                            <span>{{ $signal['description'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="proof-metric-grid">
                <article class="proof-metric-card">
                    <strong class="proof-metric-counter" data-counter-end="{{ (int) ($websiteInfo->project_complete ?? 0) }}" data-counter-suffix="+">{{ number_format((int) ($websiteInfo->project_complete ?? 0)) }}+</strong>
                    <span>{{ $homeLabels['metric_projects'] ?? 'Projects Supported' }}</span>
                </article>
                <article class="proof-metric-card">
                    <strong class="proof-metric-counter" data-counter-end="{{ (int) $featuredServiceCards->count() }}" data-counter-suffix="">{{ number_format((int) $featuredServiceCards->count()) }}</strong>
                    <span>{{ $homeLabels['metric_categories'] ?? 'Service Categories' }}</span>
                </article>
                <article class="proof-metric-card">
                    <strong class="proof-metric-counter" data-counter-end="{{ (int) ($websiteInfo->total_client ?? 0) }}" data-counter-suffix="+">{{ number_format((int) ($websiteInfo->total_client ?? 0)) }}+</strong>
                    <span>{{ $homeLabels['metric_sites'] ?? 'Client Sites Served' }}</span>
                </article>
                <article class="proof-metric-card">
                    <strong class="proof-metric-counter" data-counter-end="{{ (int) ($websiteInfo->years_of_experience ?? 0) }}" data-counter-suffix="+">{{ number_format((int) ($websiteInfo->years_of_experience ?? 0)) }}+</strong>
                    <span>{{ $homeLabels['metric_experience'] ?? 'Years of Experience' }}</span>
                </article>
            </div>

            @php
                $homeExposureCards = app()->getLocale() === 'ar' ? [
                    ['icon' => 'fa-building-shield', 'title' => 'إدارة المرافق', 'body' => 'تنسيق التشغيل، نقاط الإشراف، وروتين الخدمة للمواقع النشطة.'],
                    ['icon' => 'fa-users-gear', 'title' => 'توريد العمالة', 'body' => 'استقبال طلبات القوى العاملة، تخطيط الأدوار، وتنسيق التجهيز.'],
                    ['icon' => 'fa-hotel', 'title' => 'التدبير المنزلي', 'body' => 'روتين يحافظ على جاهزية الفنادق والمكاتب والمجمعات ومناطق الضيافة.'],
                    ['icon' => 'fa-broom', 'title' => 'خدمات التنظيف', 'body' => 'تنظيف يومي وعميق وتنظيف مواقع مع نقاط تحقق للجودة.'],
                ] : [
                    ['icon' => 'fa-building-shield', 'title' => 'Facility Management', 'body' => 'Site operations coordination, supervision checkpoints, and planned service routines.'],
                    ['icon' => 'fa-users-gear', 'title' => 'Manpower Supply', 'body' => 'Workforce request intake, role planning, and deployment coordination support.'],
                    ['icon' => 'fa-hotel', 'title' => 'Housekeeping', 'body' => 'Presentation-focused routines for hotels, offices, compounds, and guest-facing areas.'],
                    ['icon' => 'fa-broom', 'title' => 'Cleaning Services', 'body' => 'Daily, deep, and site cleaning support with practical quality checkpoints.'],
                ];
            @endphp
            <div class="logo-showcase proof-logo-showcase">
                    <div class="logo-showcase-intro">
                        <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'تعرض المشاريع والخدمات' : 'Selected Project & Service Exposure' }}</span>
                        <h3>{{ app()->getLocale() === 'ar' ? 'نماذج تعرض موثوقة لخدمات PSFM دون ادعاءات غير موثقة' : 'Service exposure shown with careful, verification-safe presentation' }}</h3>
                        <p>{{ app()->getLocale() === 'ar' ? 'تعرض PSFM نماذج مختارة من نطاق الخدمات دون أي ادعاء شراكة أو عميل غير موثق. المراجع متاحة عند الطلب.' : 'PSFM presents selected service and project exposure without implying unverified client, store, or partnership claims. References available upon request.' }}</p>
                    </div>
                    <div class="partner-band">
                        @if ($clients->whereNotNull('logo_url')->isNotEmpty())
                            <div class="partner-slider owl-carousel owl-theme" aria-label="{{ app()->getLocale() === 'ar' ? 'شعارات مراجع خدمات PSFM' : 'PSFM service reference logos' }}">
                                @foreach ($clients->whereNotNull('logo_url') as $client)
                                    @php
                                        $clientUrl = $safeLogoDestination($client->url ?? null);
                                    @endphp
                                    @if ($clientUrl)
                                        <a class="client-exposure-card client-logo-slide" href="{{ $clientUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ app()->getLocale() === 'ar' ? 'مرجع خدمة PSFM' : 'PSFM service reference' }}">
                                            <img class="psfm-deferred-logo" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='90' viewBox='0 0 180 90'%3E%3C/svg%3E" data-src="{{ $client->logo_url }}" alt="{{ app()->getLocale() === 'ar' ? 'شعار مرجع خدمة PSFM' : 'PSFM service reference logo' }}" loading="lazy" decoding="async" width="180" height="90">
                                        </a>
                                    @else
                                        <span class="client-exposure-card client-logo-slide is-static" aria-label="{{ app()->getLocale() === 'ar' ? 'مرجع خدمة PSFM' : 'PSFM service reference' }}">
                                            <img class="psfm-deferred-logo" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='90' viewBox='0 0 180 90'%3E%3C/svg%3E" data-src="{{ $client->logo_url }}" alt="{{ app()->getLocale() === 'ar' ? 'شعار مرجع خدمة PSFM' : 'PSFM service reference logo' }}" loading="lazy" decoding="async" width="180" height="90">
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div class="client-exposure-grid" role="list">
                                @foreach ($homeExposureCards as $card)
                                    <article class="client-exposure-card" role="listitem">
                                        <span class="client-exposure-icon" aria-hidden="true"><i class="fa-solid {{ $card['icon'] }}"></i></span>
                                        <strong>{{ $card['title'] }}</strong>
                                        <p>{{ $card['body'] }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                        <p class="client-exposure-notice">{{ app()->getLocale() === 'ar' ? 'المراجع متاحة عند الطلب.' : 'References available upon request.' }}</p>
                        <div class="client-visibility-review-bridge">
                            <div>
                                <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'ملف الشركة وطلب العرض' : 'Company Profile & Proposal Access' }}</span>
                                <h4>{{ app()->getLocale() === 'ar' ? 'راجع نطاق خدمات PSFM أو انتقل مباشرة إلى فريق المبيعات' : 'Review PSFM service coverage or move directly to sales coordination' }}</h4>
                                <p>{{ app()->getLocale() === 'ar' ? 'استخدم الروابط السريعة لمراجعة ملف الشركة العام أو بدء طلب عرض سعر أو التواصل عبر واتساب.' : 'Use the quick actions to review the public company profile, start a proposal request, or contact the team on WhatsApp.' }}</p>
                            </div>
                            <div class="client-visibility-review-actions">
                                <a href="{{ $googleBusinessProfileUrl }}" target="_blank" rel="noopener noreferrer" data-psfm-event="profile_click" data-psfm-cta="trust_google_profile">
                                    Google Profile <i class="fas fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" data-psfm-event="quote_click" data-psfm-cta="trust_request_proposal">
                                    Request Proposal <i class="far fa-arrow-right"></i>
                                </a>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="trust_whatsapp">
                                    WhatsApp <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            <div class="jeddah-brand-authority" aria-label="{{ app()->getLocale() === 'ar' ? 'قوة PSFM في جدة والسعودية' : 'PSFM Jeddah and Saudi authority' }}">
                <div class="jeddah-authority-copy">
                    <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'المقر الرئيسي في جدة' : 'Jeddah-First Saudi Brand' }}</span>
                    <h2>
                        {{ app()->getLocale() === 'ar'
                            ? 'علامة سعودية لخدمات المرافق تبدأ من جدة وتخدم قطاعات المملكة'
                            : 'A Jeddah-Headquartered Facility Management Brand Serving Saudi Business Operations' }}
                    </h2>
                    <p>
                        {{ app()->getLocale() === 'ar'
                            ? 'تتمركز PSFM في حي الفيصلية، جدة، وتدعم فرق المشتريات والتشغيل في طلب إدارة المرافق، توريد القوى العاملة، التنظيف، الصيانة، HVAC، MEP، والأعمال المدنية بنطاق واضح ومسار عرض سعر منظم.'
                            : 'PSFM is headquartered in Al Faisaliyyah, Jeddah, and helps procurement and operations teams request facility management, manpower supply, cleaning, maintenance, HVAC, MEP, and civil works through a clear scope and quotation path.' }}
                    </p>
                </div>
                <div class="jeddah-authority-grid">
                    @foreach ((app()->getLocale() === 'ar' ? [
                        ['icon' => 'fa-location-dot', 'title' => 'مكتب رئيسي في جدة', 'body' => 'تنسيق محلي لطلبات جدة والمنطقة الغربية مع تغطية مدن المملكة الرئيسية.'],
                        ['icon' => 'fa-users-gear', 'title' => 'إشراف وتشغيل', 'body' => 'مراجعة القوى العاملة، ساعات التشغيل، نوع المنشأة، ونقاط الجودة قبل العرض.'],
                        ['icon' => 'fa-clipboard-check', 'title' => 'جاهزية للمشتريات', 'body' => 'مسار واضح لطلبات العروض والعقود الشهرية والمشاريع والزيارات الميدانية.'],
                    ] : [
                        ['icon' => 'fa-location-dot', 'title' => 'Jeddah Client Coordination Office', 'body' => 'Professional coordination for Jeddah and Western Region enquiries with wider Saudi city coverage.'],
                        ['icon' => 'fa-users-gear', 'title' => 'Supervised Operations', 'body' => 'Manpower level, operating hours, facility type, and quality checkpoints are reviewed before proposal.'],
                        ['icon' => 'fa-clipboard-check', 'title' => 'Procurement Ready', 'body' => 'A clear path for RFQs, monthly contracts, project scopes, and site-visit requirements.'],
                    ]) as $card)
                        <article class="jeddah-authority-card">
                            <span><i class="fa-solid {{ $card['icon'] }}"></i></span>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['body'] }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="jeddah-authority-links">
                    <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah')) }}">{{ app()->getLocale() === 'ar' ? 'إدارة مرافق في جدة' : 'Facility Management in Jeddah' }}</a>
                    <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'manpower-supply-company-jeddah')) }}">{{ app()->getLocale() === 'ar' ? 'توريد قوى عاملة في جدة' : 'Manpower Supply in Jeddah' }}</a>
                    <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'cleaning-services-jeddah')) }}">{{ app()->getLocale() === 'ar' ? 'خدمات تنظيف في جدة' : 'Cleaning Services in Jeddah' }}</a>
                    <a href="https://www.psfmbd.com/" target="_blank" rel="noopener noreferrer">{{ app()->getLocale() === 'ar' ? 'دعم استقدام العمالة من بنغلاديش' : 'Bangladesh manpower recruitment support' }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="homepage-procurement-path" aria-labelledby="homepage-procurement-title">
        <div class="container">
            <div class="procurement-path-panel">
                <div class="procurement-path-copy">
                    <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'جاهزية عرض السعر' : 'Quotation Readiness' }}</span>
                    <h2 id="homepage-procurement-title">
                        {{ app()->getLocale() === 'ar'
                            ? 'مسار واضح للمشتريات وفرق التشغيل قبل طلب عرض PSFM'
                            : 'A Clear Route for Procurement and Operations Teams Before Requesting a PSFM Proposal' }}
                    </h2>
                    <p>
                        {{ app()->getLocale() === 'ar'
                            ? 'تساعد PSFM العملاء في السعودية على تحديد نطاق الخدمة، موقع العمل، عدد القوى العاملة، مدة العقد، ومتطلبات الزيارة أو المناقصة قبل إعداد عرض مناسب.'
                            : 'PSFM helps Saudi clients define service scope, site location, manpower level, contract duration, and site-visit or tender requirements before preparing a suitable proposal.' }}
                    </p>
                </div>
                <div class="procurement-path-grid">
                    @foreach ((app()->getLocale() === 'ar' ? [
                        ['icon' => 'fa-clipboard-check', 'title' => 'حدد نطاق الخدمة', 'text' => 'إدارة مرافق، قوى عاملة، تنظيف، صيانة، HVAC/MEP، أعمال مدنية أو دعم مشروع.'],
                        ['icon' => 'fa-location-dot', 'title' => 'وضح المدينة ونوع الموقع', 'text' => 'جدة، الرياض، مكة، الدمام أو أي موقع آخر مع نوع المنشأة واحتياج التشغيل.'],
                        ['icon' => 'fa-users-gear', 'title' => 'شارك العدد والمدة', 'text' => 'عدد العمالة، تاريخ البداية، مدة العقد، ساعات العمل، ومتطلبات الإشراف.'],
                        ['icon' => 'fa-file-signature', 'title' => 'أرسل طلب المناقصة أو الزيارة', 'text' => 'ارفق BOQ أو صور الموقع أو RFP ليتم توجيه الطلب للفريق المناسب.'],
                    ] : [
                        ['icon' => 'fa-clipboard-check', 'title' => 'Define the service scope', 'text' => 'Facility management, manpower, cleaning, maintenance, HVAC/MEP, civil works, or project support.'],
                        ['icon' => 'fa-location-dot', 'title' => 'Confirm city and site type', 'text' => 'Jeddah, Riyadh, Makkah, Dammam, or another KSA site with facility type and operating need.'],
                        ['icon' => 'fa-users-gear', 'title' => 'Share quantity and duration', 'text' => 'Manpower count, start date, contract period, working hours, and supervision requirements.'],
                        ['icon' => 'fa-file-signature', 'title' => 'Send tender or site-visit details', 'text' => 'Attach a BOQ, site photos, or RFP so the enquiry reaches the right PSFM team.'],
                    ]) as $step)
                        <article class="procurement-step">
                            <span><i class="fa-solid {{ $step['icon'] }}"></i></span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="procurement-actions">
                    <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="procurement_request_quote">
                        {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="procurement_whatsapp">
                        {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="{{ $localizedUrl(route('frontend_Service_Index')) }}" class="procurement-text-link">
                        {{ app()->getLocale() === 'ar' ? 'استعرض الخدمات' : 'Review service options' }} <i class="far fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="homepage-shell">
        <div class="container">
            <div class="homepage-section-intro">
                <span class="site-title-tagline">{{ data_get($localizedHome, 'sections.core_services_tagline', 'Core Services') }}</span>
                <h2 class="site-title">{{ data_get($localizedHome, 'sections.core_services_title', 'Focused Service Pillars for Facilities, Operations, and Site Delivery') }}</h2>
                <p>{{ data_get($localizedHome, 'sections.core_services_copy', 'Our homepage prioritizes the service lines most relevant to procurement teams, property operators, hospitality decision-makers, and project-based clients in Saudi Arabia.') }}</p>
            </div>

            @if (($serviceCategories ?? collect())->isNotEmpty())
                <div class="service-category-grid">
                    @foreach ($serviceCategories->take(4) as $category)
                        <a href="{{ $localizedUrl(url($category['url'])) }}" class="service-category-card">
                            <span class="service-category-icon"><i class="fa-solid {{ $category['icon'] ?? 'fa-building-circle-check' }}"></i></span>
                            <strong>{{ $category['title'] }}</strong>
                            <span>{{ $category['description'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if (($serviceCitySectorClusters ?? collect())->isNotEmpty())
                <div class="service-cluster-panel">
                    <div class="service-cluster-head">
                        <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'مصفوفة خدمات السعودية' : 'KSA Service Coverage Matrix' }}</span>
                        <h3>{{ app()->getLocale() === 'ar' ? 'إدارة مرافق وقوى عاملة وتنظيف وصيانة للقطاعات الرئيسية' : 'Facility Management, Manpower, Cleaning & Maintenance by City and Sector' }}</h3>
                        <p>{{ app()->getLocale() === 'ar' ? 'تغطي PSFM الطلبات التجارية والصناعية والضيافة والمستودعات والإنشاءات في السعودية وجدة والرياض والدمام والخبر ومكة كمناطق تغطية خدمات، وليس كفروع وهمية.' : 'PSFM maps service enquiries across Saudi Arabia, Jeddah, Riyadh, Dammam, Khobar, and Makkah for commercial, industrial, hospitality, warehouse, and construction environments without creating duplicate service pages.' }}</p>
                    </div>
                    <div class="service-cluster-grid">
                        @foreach ($serviceCitySectorClusters->take(4) as $cluster)
                            @php
                                $clusterUrl = config('psfm_seo.internal_link_canonicals.' . $cluster['url'], $cluster['url']);
                            @endphp
                            <a href="{{ $localizedUrl(url($clusterUrl)) }}" class="service-cluster-card">
                                <span class="service-cluster-sector">{{ $cluster['sector'] }}</span>
                                <h4>{{ $cluster['title'] }}</h4>
                                <p>{{ $cluster['description'] }}</p>
                                <div class="service-cluster-meta">
                                    <span><i class="fa-solid fa-layer-group"></i> {{ $cluster['services'] }}</span>
                                    <span><i class="fa-solid fa-location-dot"></i> {{ $cluster['cities'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="service-highlight-slider owl-carousel owl-theme">
                @foreach ($featuredServiceCards->take(4) as $pillar)
                    @php
                        $targetUrl = $pillar['service']
                            ? $localizedUrl(route('frontend_Service_Single', $pillar['service']->slug))
                            : $localizedUrl(route('frontend_Contact_Index'));
                        $benefitCopy = [
                            'facilities-management' => [
                                'en' => 'Integrated FM coordination for offices, hospitality, industrial, and project sites.',
                                'ar' => 'تنسيق متكامل لإدارة المرافق للمكاتب والضيافة والمواقع الصناعية والمشاريع.',
                            ],
                            'manpower-supply-services' => [
                                'en' => 'Role-based workforce planning with headcount, shift, and supervision review.',
                                'ar' => 'تخطيط قوى عاملة حسب الدور والعدد والوردية ومتطلبات الإشراف.',
                            ],
                            'specialized-cleaning-services' => [
                                'en' => 'Cleaning scopes aligned to facility type, operating hours, and quality checkpoints.',
                                'ar' => 'نطاق تنظيف مرتبط بنوع المنشأة وساعات التشغيل ونقاط الجودة.',
                            ],
                            'maintenance-operation-services' => [
                                'en' => 'Maintenance support for building systems, HVAC, MEP, repairs, and site continuity.',
                                'ar' => 'دعم صيانة لأنظمة المباني والتكييف وMEP والإصلاحات واستمرارية الموقع.',
                            ],
                            'soft-services-housekeeping' => [
                                'en' => 'Housekeeping support structured for presentation, routine, and guest-facing spaces.',
                                'ar' => 'دعم تدبير منظم للمظهر اليومي والمساحات التي يراها العملاء والضيوف.',
                            ],
                            'mep-contracting' => [
                                'en' => 'Technical coordination for electrical, plumbing, MEP, and maintenance requirements.',
                                'ar' => 'تنسيق فني لمتطلبات الكهرباء والسباكة وMEP والصيانة.',
                            ],
                            'civil-construction' => [
                                'en' => 'Civil works and repair scopes reviewed for access, materials, and site safety.',
                                'ar' => 'مراجعة نطاق الأعمال المدنية والإصلاحات حسب الوصول والمواد وسلامة الموقع.',
                            ],
                        ];
                        $pillarSlug = $pillar['service']->slug ?? '';
                        $pillarBenefit = $benefitCopy[$pillarSlug][app()->getLocale()] ?? (app()->getLocale() === 'ar'
                            ? 'دعم منظم للمواقع في السعودية مع إشراف وتنسيق واضح.'
                            : 'Scoped Saudi service support with supervision, planning, and clear next steps.');
                        $pillarDescription = $homepageServiceMicrocopy[$pillarSlug][app()->getLocale()] ?? $pillar['description'];
                    @endphp
                    <article class="pillar-card wow fadeInUp" data-wow-delay=".{{ ($loop->index % 4) + 1 }}s">
                        <div class="pillar-media">
                            @include('frontend.component.optimized-image', [
                                'directory' => 'service',
                                'filename' => $pillar['service']->image,
                                'fallbackDirectory' => 'service',
                                'fallbackFilename' => 'psfm-facility-management-technical-team.jpg',
                                'alt' => $pillar['title'],
                                'loading' => 'lazy',
                                'width' => 640,
                                'height' => 480,
                                'sizes' => '(max-width: 575px) calc(100vw - 32px), (max-width: 991px) 50vw, 25vw',
                                'responsiveWidths' => [360, 640, 960, 1200],
                            ])
                        </div>
                        <div class="pillar-body">
                            <span class="pillar-icon"><i class="fa-solid {{ $pillar['icon'] }}"></i></span>
                            <h3>{{ $pillar['title'] }}</h3>
                            <p>{{ $pillarDescription }}</p>
                            <span class="pillar-benefit"><i class="fa-solid fa-circle-check"></i>{{ $pillarBenefit }}</span>
                        </div>
                        <div class="pillar-actions">
                            <a href="{{ $targetUrl }}" data-psfm-event="service_card_cta_click" data-psfm-cta="home_pillar_learn_{{ $pillarSlug }}" data-psfm-service="{{ $pillarSlug }}" aria-label="{{ __('site.buttons.learn_more') }} - {{ $pillar['title'] }}">{{ __('site.buttons.learn_more') }}: {{ $pillar['title'] }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" data-psfm-event="quote_click" data-psfm-cta="home_pillar_quote_{{ $pillarSlug }}" data-psfm-service="{{ $pillarSlug }}" aria-label="{{ __('site.buttons.request_quote') }} - {{ $pillar['title'] }}">{{ __('site.buttons.request_quote') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="homepage-shell is-light">
        <div class="container">
            <div class="homepage-section-intro">
                <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? ($homeCoverageSection?->subtitle_ar ?: data_get($localizedHome, 'sections.city_tagline', 'تغطية المدن السعودية')) : ($homeCoverageSection?->subtitle_en ?: data_get($localizedHome, 'sections.city_tagline', 'Saudi City Coverage')) }}</span>
                <h2 class="site-title">{{ app()->getLocale() === 'ar' ? ($homeCoverageSection?->title_ar ?: data_get($localizedHome, 'sections.city_title', 'خدمات إدارة المرافق عبر مدن السعودية')) : ($homeCoverageSection?->title_en ?: data_get($localizedHome, 'sections.city_title', 'Facility Management & Manpower Support Across Saudi Arabia')) }}</h2>
                <p>{{ app()->getLocale() === 'ar' ? ($homeCoverageSection?->body_ar ?: data_get($localizedHome, 'sections.city_copy', 'يقع المكتب الرئيسي لشركة PSFM في حي الفيصلية، جدة، وتدعم العملاء في جدة والرياض ومكة والمدينة والدمام والخبر والجبيل وينبع والطائف وتبوك وأبها وخميس مشيط والأحساء والقصيم ومناطق أخرى داخل المملكة حسب نطاق الخدمة.')) : ($homeCoverageSection?->body_en ?: data_get($localizedHome, 'sections.city_copy', 'Premium Support Facility Management Ltd is headquartered in Al Faisaliyyah, Jeddah, and supports clients across Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Taif, Tabuk, Abha, Khamis Mushait, Al Ahsa, Qassim, and other Saudi business and project locations.')) }}</p>
            </div>

            <div class="city-coverage-panel city-region-panel">
                <div class="priority-service-cities" aria-label="{{ app()->getLocale() === 'ar' ? 'مدن الخدمة ذات الأولوية' : 'Priority service cities' }}">
                    <div class="priority-service-cities-copy">
                        <span>{{ app()->getLocale() === 'ar' ? 'مدن الخدمة ذات الأولوية' : 'Priority Service Cities' }}</span>
                        <p>{{ app()->getLocale() === 'ar' ? 'مسار سريع لطلبات إدارة المرافق والقوى العاملة والتنظيف والصيانة في المدن الرئيسية.' : 'Fast access for facility management, manpower, cleaning, and maintenance enquiries in key Saudi cities.' }}</p>
                    </div>
                    <div class="priority-service-city-list">
                        @foreach ($priorityServiceCities as $city)
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', $city['slug'])) }}">
                                <strong>{{ $city['label'] }}</strong>
                                <span>{{ $city['note'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="city-region-grid">
                    @foreach ($cityRegionGroups as $group)
                        <article class="city-region-card">
                            <div class="city-region-head">
                                <span><i class="fa-solid fa-map-location-dot"></i></span>
                                <div>
                                    <h3>{{ $group['region'] }}</h3>
                                    <p>{{ $group['summary'] }}</p>
                                </div>
                            </div>
                            <div class="city-region-links">
                                @foreach ($group['locations'] as $location)
                                    <a href="{{ $localizedUrl(route('frontend_Locations_Single', $location['slug'])) }}">
                                        {{ $location['title'] }} <i class="far fa-arrow-right"></i>
                                    </a>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>

                @if (($localSeoPages ?? collect())->isNotEmpty())
                    <div class="city-priority-routes" aria-label="{{ app()->getLocale() === 'ar' ? 'صفحات خدمات محلية عالية النية' : 'High-intent local service pages' }}">
                        <div class="city-priority-copy">
                            <span>{{ app()->getLocale() === 'ar' ? 'صفحات محلية مختارة' : 'Selected Local Service Routes' }}</span>
                            <p>{{ app()->getLocale() === 'ar' ? 'روابط منظمة للطلبات الأكثر شيوعاً بدون مظهر قائمة روابط مكررة.' : 'Organized access to high-intent city pages without weakening the corporate presentation.' }}</p>
                        </div>
                        <div class="city-priority-links">
                            @foreach ($localSeoPages as $localSlug => $landingPage)
                                <a href="{{ $localizedUrl(route('frontend_Locations_Single', $localSlug)) }}">
                                    <i class="fas fa-link"></i>{{ $landingPage['headline'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="homepage-shell">
        <div class="container">
            <div class="homepage-section-intro">
                <span class="site-title-tagline">{{ data_get($localizedHome, 'sections.why_tagline', 'Why Choose Us') }}</span>
                <h2 class="site-title">{{ data_get($localizedHome, 'sections.why_title', 'Dependable Delivery for Procurement, Operations, and Site Leadership') }}</h2>
                <p>{{ data_get($localizedHome, 'sections.why_copy', 'We position PSFM around practical mobilization, trained manpower, responsive support, and the discipline required for active facilities and project-led environments.') }}</p>
            </div>

            <div class="trust-grid">
                @foreach ($whyChooseUs->take(4) as $item)
                    <article class="trust-card wow fadeInUp" data-wow-delay=".{{ ($loop->index % 3) + 1 }}s">
                        <span class="trust-icon"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="homepage-operational-snapshot" aria-label="{{ $homeLabels['hero_panel_label'] ?? 'Operational Snapshot' }}">
        <div class="container">
            <div class="operational-snapshot-card">
                <div class="operational-snapshot-copy">
                    <span class="site-title-tagline">{{ $homeLabels['hero_panel_label'] ?? 'Operational Snapshot' }}</span>
                    <h2>{{ $homeLabels['hero_panel_title'] ?? 'Structured delivery for sites that cannot afford service disruption.' }}</h2>
                    <p>{{ $homeLabels['hero_panel_description'] ?? 'PSFM combines manpower, facility support, cleaning, technical maintenance, and project coordination under one disciplined service brand.' }}</p>
                </div>

                <div class="operational-snapshot-services">
                    @foreach ($operationalSnapshotCards as $pillar)
                        <article class="operational-snapshot-service">
                            <i class="fa-solid {{ $pillar['icon'] }}"></i>
                            <span><strong>{{ $pillar['title'] }}</strong>{{ $pillar['body'] }}</span>
                        </article>
                    @endforeach
                </div>

                <div class="operational-snapshot-links">
                    <div class="operational-snapshot-link">
                        <i class="fas fa-phone-alt"></i>
                        <span class="psfm-phone-support-stack">
                            <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="home_operational_snapshot_call">
                                <span class="d-block">{{ $contact['phone_display'] }}</span>
                            </a>
                        </span>
                    </div>
                    <div class="operational-snapshot-link psfm-contact-support-standalone" role="note">
                        <i class="fa-solid fa-headset" aria-hidden="true"></i>
                        <span>{{ __('site.contact.support_line') }}</span>
                    </div>
                    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="home_operational_snapshot_whatsapp">
                        <i class="fab fa-whatsapp"></i>
                        <span>{{ $contact['whatsapp_display'] }}</span>
                    </a>
                    <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="home_operational_snapshot_email">
                        <i class="far fa-envelope"></i>
                        <span>{{ $contact['email'] }}</span>
                    </a>
                    <div class="operational-snapshot-link">
                        <i class="far fa-map-marker-alt"></i>
                        <span>{{ $serviceAreaStatement }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="industries" class="homepage-shell is-dark">
        <div class="container">
            <div class="homepage-section-intro">
                <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? ($homeIndustriesSection?->subtitle_ar ?: data_get($localizedHome, 'sections.industries_tagline', 'Industries We Serve')) : ($homeIndustriesSection?->subtitle_en ?: data_get($localizedHome, 'sections.industries_tagline', 'Industries We Serve')) }}</span>
                <h2 class="site-title">{{ app()->getLocale() === 'ar' ? ($homeIndustriesSection?->title_ar ?: data_get($localizedHome, 'sections.industries_title', 'Support Capability Across Business-Critical Saudi Environments')) : ($homeIndustriesSection?->title_en ?: data_get($localizedHome, 'sections.industries_title', 'Support Capability Across Business-Critical Saudi Environments')) }}</h2>
                <p>{{ app()->getLocale() === 'ar' ? ($homeIndustriesSection?->body_ar ?: data_get($localizedHome, 'sections.industries_copy', 'Our core service coverage is structured for environments where operational continuity, cleanliness, technical readiness, and coordinated manpower matter every day.')) : ($homeIndustriesSection?->body_en ?: data_get($localizedHome, 'sections.industries_copy', 'Our core service coverage is structured for environments where operational continuity, cleanliness, technical readiness, and coordinated manpower matter every day.')) }}</p>
            </div>

            <div class="industries-grid">
                @foreach ($industries->take(6) as $industry)
                    <article class="industry-card wow fadeInUp" data-wow-delay=".{{ ($loop->index % 5) + 1 }}s">
                        <div class="industry-icon">
                            <i class="fa-solid {{ $industry['icon'] }}"></i>
                        </div>
                        <h3>{{ $industry['title'] }}</h3>
                        <p>{{ $industry['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($manpowerCategories->isNotEmpty())
        <section class="homepage-shell is-light">
            <div class="container">
                <div class="homepage-section-intro">
                    <span class="site-title-tagline">{{ data_get($localizedHome, 'sections.manpower_tagline', 'Manpower Categories') }}</span>
                    <h2 class="site-title">{{ data_get($localizedHome, 'sections.manpower_title', 'Manpower Categories Available for Saudi Facilities and Projects') }}</h2>
                    <p>{{ data_get($localizedHome, 'sections.manpower_copy', 'PSFM supports facility management, cleaning, housekeeping, maintenance, hospitality, logistics, and project operations with practical workforce categories.') }}</p>
                </div>

                <div class="manpower-chip-grid">
                        @foreach ($manpowerCategories->take(10) as $category)
                        <span class="manpower-chip">
                            <i class="fa-solid fa-user-check"></i>
                            {{ $category }}
                        </span>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="homepage-shell is-light">
        <div class="container">
            <div class="homepage-section-intro">
                <span class="site-title-tagline">{{ data_get($localizedHome, 'sections.process_tagline', 'How We Work') }}</span>
                <h2 class="site-title">{{ data_get($localizedHome, 'sections.process_title', 'A Clear Delivery Model from Requirement to Ongoing Support') }}</h2>
                <p>{{ data_get($localizedHome, 'sections.process_copy', 'Our process is structured to help procurement teams and operational stakeholders move from enquiry to supervised service execution without unnecessary friction.') }}</p>
            </div>

            <div class="process-grid">
                @foreach ($processSteps->take(4) as $index => $step)
                    <article class="process-step wow fadeInUp" data-wow-delay=".{{ ($loop->index % 4) + 1 }}s">
                        <span class="process-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="homepage-shell is-compact">
        <div class="container">
            <div class="mid-cta-card">
                <div class="mid-cta-copy">
                    <span class="site-title-tagline text-white">{{ app()->getLocale() === 'ar' ? 'دعم المرافق والصيانة' : 'Facility Management & Maintenance Support' }}</span>
                    <h2>{{ app()->getLocale() === 'ar' ? 'دعم إدارة المرافق والصيانة لمواقع الأعمال في السعودية' : 'Facility Management & Maintenance Support for Saudi Sites' }}</h2>
                    <p>{{ app()->getLocale() === 'ar' ? 'ناقش احتياجات التنظيف والقوى العاملة والصيانة والتدبير والأعمال المدنية والسباكة والكهرباء والتكييف مع فريق PSFM.' : 'Discuss cleaning, manpower supply, maintenance, housekeeping, civil works, plumbing, electrical, and AC/HVAC requirements with PSFM.' }}</p>
                </div>

                @if ($capabilities->isNotEmpty())
                    <div class="mid-cta-chips">
                        @foreach ($capabilities->take(4) as $capability)
                            <span>{{ $capability['title'] }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="mid-cta-actions">
                    <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn psfm-cta-pill" data-psfm-event="quote_click" data-psfm-cta="home_mid_cta_quote">
                        {{ app()->getLocale() === 'ar' ? 'اطلب عرض سعر' : 'Request a Quote' }} <i class="far fa-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn psfm-cta-pill" data-psfm-event="whatsapp_click" data-psfm-cta="home_mid_cta_whatsapp">
                        {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn psfm-cta-pill" data-psfm-event="call_click" data-psfm-cta="home_mid_cta_call">
                        {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                    </a>
                    <a href="mailto:{{ $publicEmail }}" class="theme-btn psfm-cta-pill" data-psfm-event="email_click" data-psfm-cta="mid_cta_public_email">
                        {{ app()->getLocale() === 'ar' ? 'للاستفسارات: ' : 'Email: ' }}{{ $publicEmail }} <i class="far fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="client-trust-review-highlights" class="homepage-shell is-light client-trust-section">
        <div class="container">
            <div class="homepage-section-intro">
                <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'تعرض الخدمات وثقة المشتريات' : 'Service Exposure & Procurement Confidence' }}</span>
                <h2 class="site-title">
                    {{ app()->getLocale() === 'ar'
                        ? ($trustSignalsContent['heading_ar'] ?? 'لماذا تضع فرق المشتريات PSFM ضمن خيارات إدارة المرافق في السعودية')
                        : ($trustSignalsContent['heading_en'] ?? 'Why Procurement Teams Shortlist PSFM for Facility Management in Saudi Arabia') }}
                </h2>
                <div class="client-trust-intro-grid">
                    <p>
                        {{ app()->getLocale() === 'ar'
                            ? ($trustSignalsContent['intro_ar'] ?? 'تعرض PSFM قدراتها التشغيلية ونطاق خدماتها في الرياض وجدة والدمام والخبر من دون ادعاءات شراكة أو اعتماد غير موثق.')
                            : ($trustSignalsContent['intro_en'] ?? 'PSFM presents operational capability and service exposure across Riyadh, Jeddah, Dammam, and Khobar without unverified partnership or endorsement claims.') }}
                    </p>
                </div>
            </div>

            <div class="client-trust-grid">
                <div class="client-trust-panel wow fadeInUp" data-wow-delay=".1s">
                    <span class="client-trust-badge">{{ app()->getLocale() === 'ar' ? 'تعرض الخدمات وثقة المشتريات' : 'SERVICE EXPOSURE & PROCUREMENT CONFIDENCE' }}</span>
                    <div class="client-trust-rating-card">
                        <div class="client-rating-number is-google"><i class="fab fa-google"></i></div>
                        <div>
                            <span class="google-profile-badge">{{ app()->getLocale() === 'ar' ? 'ملف Google التجاري' : 'Google Business Profile' }}</span>
                            <strong>{{ app()->getLocale() === 'ar' ? 'إشارات السمعة العامة' : 'Public Reputation Signals' }}</strong>
                            <span>{{ app()->getLocale() === 'ar' ? 'راجع إشارات السمعة العامة الخاصة بـ PSFM مباشرة عبر Google.' : 'View PSFM public reputation signals directly on Google.' }}</span>
                        </div>
                    </div>
                    <p class="client-trust-helper">{{ app()->getLocale() === 'ar' ? 'يمكن مشاركة مراجع العملاء وملاحظات المشاريع المعتمدة عند الطلب حيثما ينطبق.' : 'Client references and approved project feedback can be shared upon request where applicable.' }}</p>
                    <p class="client-trust-disclaimer">{{ app()->getLocale() === 'ar' ? 'تتم مراجعة إشارات السمعة العامة عبر ملف PSFM التجاري على Google، ولا يتم استخدام ترميز التقييم إلا عند توفر ملاحظات موثقة ومعتمدة.' : 'Public reputation signals should be reviewed through PSFM\'s Google Business Profile. Review or rating markup is applied only when feedback is verified and approved.' }}</p>

                    <div class="client-google-actions">
                        <a href="{{ $googleBusinessProfileUrl }}" target="_blank" rel="noopener noreferrer" class="theme-btn" data-psfm-event="google_business_profile_click" data-psfm-cta="home_google_business_profile">
                            {{ app()->getLocale() === 'ar' ? 'عرض ملف Google التجاري' : 'View Google Business Profile' }} <i class="fas fa-arrow-up-right-from-square"></i>
                        </a>
                        <a href="{{ $googleReviewRequestUrl }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="google_review_request_click" data-psfm-cta="home_google_review_request">
                            {{ app()->getLocale() === 'ar' ? 'شارك ملاحظتك على Google' : 'Share Your Feedback on Google' }} <i class="far fa-comment-dots"></i>
                        </a>
                    </div>

                    <div class="client-rating-breakdown" aria-label="Service confidence evaluation areas">
                        @foreach ($feedbackSignals as $rating)
                            <div class="client-rating-row">
                                <div class="client-rating-label">
                                    <strong>{{ $rating['label'] }}</strong>
                                    <span>{{ $rating['text'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="client-trust-metrics">
                        @foreach ($clientTrustMetrics as $metric)
                            <article class="client-trust-metric">
                                <i class="fa-solid fa-check"></i>
                                <span>{{ $metric }}</span>
                            </article>
                        @endforeach
                    </div>

                    <div class="client-trust-points" aria-label="PSFM trust points">
                        @foreach ($clientTrustPoints as $point)
                            <span>{{ $point }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="review-highlights-panel wow fadeInUp" data-wow-delay=".2s">
                    <div class="review-highlights-head">
                        <div>
                            <span class="client-trust-badge">{{ app()->getLocale() === 'ar' ? 'ثقة العملاء وجودة الخدمة' : 'CLIENT TRUST & SERVICE CONFIDENCE' }}</span>
                            <p>
                                {{ app()->getLocale() === 'ar'
                                    ? 'راجع إشارات الثقة في جودة إدارة المرافق وسرعة الاستجابة والإشراف والمعايير التشغيلية داخل المملكة.'
                                    : 'Review service confidence signals for facility management, responsiveness, supervision, and operating standards across Saudi Arabia.' }}
                            </p>
                        </div>
                        <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="review-head-cta" data-psfm-event="quote_click" data-psfm-cta="review_request_quote">
                            {{ app()->getLocale() === 'ar' ? 'اطلب عرض سعر' : 'Request a Quote' }} <i class="far fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="testimonial-slider owl-carousel owl-theme testimonial-carousel review-highlights-carousel">
                        @foreach ($trustSignals as $signal)
                            @php
                                $signalServiceSource = $signal['service'] ?? $signal['tag'] ?? $signal['title'] ?? 'Facility Management';
                                $signalLocationSource = $signal['location'] ?? 'Saudi Arabia';
                                $serviceKey = strtolower($signalServiceSource);
                                $cityKey = strtolower($signalLocationSource);
                                $signalSubtitleSource = $signal['subtitle'] ?? $signal['description'] ?? $signal['summary'] ?? 'PSFM service confidence signal';
                                $signalTitle = app()->getLocale() === 'ar'
                                    ? ($signal['title_ar'] ?? $localizeTrustSignalCopy($signal['title'] ?? ''))
                                    : ($signal['title_en'] ?? $signal['title'] ?? '');
                                $signalService = app()->getLocale() === 'ar'
                                    ? ($signal['service_ar'] ?? $signal['tag_ar'] ?? $localizeTrustSignalCopy($signalServiceSource))
                                    : $signalServiceSource;
                                $signalLocation = app()->getLocale() === 'ar'
                                    ? ($signal['location_ar'] ?? $localizeTrustSignalCopy($signalLocationSource))
                                    : $signalLocationSource;
                                $signalSubtitle = app()->getLocale() === 'ar'
                                    ? ($signal['subtitle_ar'] ?? $signal['description_ar'] ?? $localizeTrustSignalCopy($signalSubtitleSource))
                                    : $signalSubtitleSource;
                                $signalQuote = app()->getLocale() === 'ar'
                                    ? ($signal['quote_ar'] ?? $signal['quote_en'] ?? $signal['description_ar'] ?? $signal['description'] ?? $signalSubtitle)
                                    : ($signal['quote_en'] ?? $signal['quote_ar'] ?? $signal['description'] ?? $signalSubtitle);
                                $signalSummarySource = $signal['summary'] ?? $signal['description'] ?? $signalSubtitleSource;
                                $signalSummary = app()->getLocale() === 'ar'
                                    ? ($signal['summary_ar'] ?? $signal['description_ar'] ?? $localizeTrustSignalCopy($signalSummarySource))
                                    : $signalSummarySource;
                            @endphp
                            <article class="review-highlight-card">
                                <div class="review-card-top">
                                    <div>
                                        <h3>{{ $signalTitle }}</h3>
                                        <span>{{ $signalSubtitle }}</span>
                                    </div>
                                    <div class="review-signal-badge">{{ app()->getLocale() === 'ar' ? 'مؤشر ثقة' : 'Confidence signal' }}</div>
                                </div>

                                <div class="review-tag-row">
                                    @if (isset($serviceTagLinks[$serviceKey]))
                                        <a class="review-tag" href="{{ $serviceTagLinks[$serviceKey] }}">{{ $signalService }}</a>
                                    @else
                                        <span class="review-tag">{{ $signalService }}</span>
                                    @endif

                                    @if (isset($cityTagLinks[$cityKey]))
                                        <a class="review-tag is-city" href="{{ $cityTagLinks[$cityKey] }}">{{ $signalLocation }}</a>
                                    @else
                                        <span class="review-tag is-city">{{ $signalLocation }}</span>
                                    @endif
                                </div>

                                <div class="review-bilingual-quote">
                                    <p class="review-quote {{ app()->getLocale() === 'ar' ? 'is-arabic' : '' }}" lang="{{ app()->getLocale() === 'ar' ? 'ar' : 'en' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                        {{ $signalQuote }}
                                    </p>
                                </div>
                                <div class="review-summary">{{ $signalSummary }}</div>
                            </article>
                        @endforeach
                    </div>

                    <div class="review-confidence-fill" aria-label="What clients evaluate before choosing PSFM">
                        <div class="review-confidence-copy">
                            <span class="client-trust-badge">{{ app()->getLocale() === 'ar' ? 'دعم قرار العميل' : 'CLIENT DECISION SUPPORT' }}</span>
                            <h3>{{ app()->getLocale() === 'ar' ? 'ما الذي يراجعه العملاء قبل طلب عرض سعر؟' : 'What Saudi Clients Usually Check Before Requesting a Proposal' }}</h3>
                            <p>{{ app()->getLocale() === 'ar' ? 'تساعد PSFM فرق المشتريات والتشغيل على مراجعة نطاق الخدمة، جاهزية القوى العاملة، الإشراف، سرعة الاستجابة، وتغطية المدن قبل بدء الدعم.' : 'PSFM helps procurement and operations teams review service scope, workforce readiness, site supervision, response time, and city coverage before starting facility management, cleaning, manpower, or maintenance support.' }}</p>
                        </div>
                        <div class="review-confidence-grid">
                            <span><i class="fa-solid fa-clipboard-check"></i> {{ app()->getLocale() === 'ar' ? 'نطاق خدمة واضح' : 'Clear service scope' }}</span>
                            <span><i class="fa-solid fa-users-gear"></i> {{ app()->getLocale() === 'ar' ? 'قوى عاملة بإشراف' : 'Supervised workforce' }}</span>
                            <span><i class="fa-solid fa-headset"></i> {{ app()->getLocale() === 'ar' ? 'تنسيق سريع' : 'Responsive coordination' }}</span>
                            <span><i class="fa-solid fa-location-dot"></i> {{ app()->getLocale() === 'ar' ? 'تغطية مدن السعودية' : 'KSA city coverage' }}</span>
                        </div>
                        <div class="review-confidence-actions">
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="home_review_confidence_whatsapp">{{ app()->getLocale() === 'ar' ? 'واتساب PSFM' : 'WhatsApp PSFM' }} <i class="fab fa-whatsapp"></i></a>
                            <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="home_review_confidence_call">{{ app()->getLocale() === 'ar' ? 'اتصل الآن' : 'Call Now' }} <i class="fas fa-phone-alt"></i></a>
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" data-psfm-event="quote_click" data-psfm-cta="home_review_confidence_quote">{{ app()->getLocale() === 'ar' ? 'طلب عرض' : 'Get a Proposal' }} <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="client-trust-bilingual-cta">
                <p>
                    {{ app()->getLocale() === 'ar'
                        ? ($trustSignalsContent['cta_ar'] ?? 'هل تبحث عن شركة موثوقة لإدارة المرافق في الرياض أو جدة أو الدمام أو الخبر أو في أي مكان داخل المملكة العربية السعودية؟ تواصل مع PSFM للحصول على حلول احترافية وموثوقة ترتكز على الأداء.')
                        : ($trustSignalsContent['cta_en'] ?? 'Looking for a trusted facility management company in Riyadh, Jeddah, Dammam, Khobar, or anywhere in Saudi Arabia? Contact PSFM for reliable, professional, and performance-led FM solutions.') }}
                </p>
            </div>

            <p class="client-google-notice">{{ app()->getLocale() === 'ar' ? 'يمكن مشاركة مراجع العملاء وملاحظات المشاريع المعتمدة عند الطلب حيثما ينطبق. تتم مراجعة إشارات السمعة العامة عبر ملف PSFM التجاري على Google، ولا يتم استخدام ترميز التقييم إلا عند توفر ملاحظات موثقة ومعتمدة.' : 'Client references and approved project feedback can be shared upon request where applicable. Public reputation signals should be reviewed through PSFM\'s Google Business Profile. Review or rating markup is applied only when feedback is verified and approved.' }}</p>

            <p class="client-trust-seo-copy">{{ app()->getLocale() === 'ar' ? 'شركة Premium Support Facility Management Ltd هي شركة سعودية تدعم العملاء التجاريين والصناعيين والضيافة والتجزئة والمشاريع بخدمات إدارة المرافق، توريد القوى العاملة، التنظيف، التدبير، صيانة المباني، HVAC، الكهرباء، السباكة، الأعمال المدنية، والمقاولات في جدة والرياض ومكة والدمام والخبر ومواقع أخرى داخل المملكة.' : 'Premium Support Facility Management Ltd is a Saudi Arabia based facility management company supporting commercial, industrial, hospitality, retail, and project-based clients with manpower supply, cleaning, housekeeping, building maintenance, AC/HVAC, electrical, plumbing, civil works, and contracting services. Businesses in Jeddah, Riyadh, Makkah, Dammam, Khobar, and other locations across KSA choose PSFM for professional coordination, responsive support, and reliable service execution.' }}</p>

            <div class="client-trust-link-cloud" aria-label="Facility management services and Saudi city links">
                @foreach ($clientTrustInternalLinks as $link)
                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach
            </div>

            <div class="client-trust-faq-grid">
                @foreach ($clientTrustFaqs->take(3) as $faq)
                    <article class="client-trust-faq-card">
                        <h3>{{ $faq['question'] }}</h3>
                        <p>{{ $faq['answer'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="client-trust-cta">
                <div>
                    <span class="site-title-tagline text-white">{{ app()->getLocale() === 'ar' ? 'شريك إدارة مرافق في السعودية' : 'Saudi Facility Management Partner' }}</span>
                    <h2>{{ app()->getLocale() === 'ar' ? 'هل تبحث عن شريك موثوق لإدارة المرافق في السعودية؟' : 'Looking for a Reliable Facility Management Partner in Saudi Arabia?' }}</h2>
                    <p>{{ app()->getLocale() === 'ar' ? 'تواصل مع Premium Support Facility Management Ltd لخدمات إدارة المرافق، توريد القوى العاملة، التنظيف، التدبير، الصيانة، HVAC، الكهرباء، السباكة، الأعمال المدنية، والمقاولات داخل المملكة.' : 'Contact Premium Support Facility Management Ltd for facility management, manpower supply, cleaning, housekeeping, maintenance, AC/HVAC, electrical, plumbing, civil works, and contracting support across KSA.' }}</p>
                    <div class="client-trust-contact">
                        <span>Premium Support Facility Management Ltd</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'المكتب الرئيسي - حي الفيصلية، جدة، المملكة العربية السعودية' : 'Head Office - Al Faisaliyyah, Jeddah, Saudi Arabia' }}</span>
                        <span class="psfm-phone-support-stack">
                            <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="home_client_trust_contact_call">{{ $contact['phone_display'] }}</a>
                        </span>
                        <span class="psfm-contact-support-standalone" role="note"><i class="fa-solid fa-headset" aria-hidden="true"></i>{{ __('site.contact.support_line') }}</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'واتساب الأعمال - ' : 'Business WhatsApp - ' }}{{ $contact['whatsapp_display'] }}</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني: ' : 'Email Address: ' }}{{ $contact['email'] ?? config('psfm.contact.email', 'info@premium-sa.com') }}</span>
                        @if (!empty($contact['secondary_email']))
                            <span>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني الثاني: ' : 'Secondary Email: ' }}{{ $contact['secondary_email'] }}</span>
                        @endif
                        <span>{{ app()->getLocale() === 'ar' ? 'الموقع الرسمي - ' : 'Official Website - ' }}{{ $contact['website'] }}</span>
                        @include('frontend.component.head-office-hours', ['variant' => 'home', 'hoursRows' => $headOfficeHoursRows])
                    </div>
                </div>
                <div class="client-trust-cta-actions">
                    <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn psfm-cta-pill" data-psfm-event="call_click" data-psfm-cta="home_client_trust_call">
                        <span class="d-block">{{ app()->getLocale() === 'ar' ? 'اتصل الآن' : 'Call' }}</span>
                        <span class="d-block">{{ $contact['phone_display'] }}</span>
                        <i class="fas fa-phone-alt"></i>
                    </a>
                    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn psfm-cta-pill" data-psfm-event="whatsapp_click" data-psfm-cta="home_client_trust_whatsapp">{{ app()->getLocale() === 'ar' ? 'واتساب ' : 'WhatsApp ' }}{{ $contact['whatsapp_display'] }} <i class="fab fa-whatsapp"></i></a>
                    <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn psfm-cta-pill" data-psfm-event="quote_click" data-psfm-cta="home_client_trust_quote">{{ app()->getLocale() === 'ar' ? 'اطلب عرضاً' : 'Get a Proposal' }} <i class="far fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    @if ($projectHighlights->isNotEmpty())
        <section id="project-highlights" class="homepage-shell project-highlights-section">
            <div class="container">
                <div class="project-highlights-head">
                    <div class="homepage-section-intro text-start">
                        <span class="site-title-tagline">{{ app()->getLocale() === 'ar' ? 'نماذج أعمال ومشاريع' : 'Project Highlights' }}</span>
                        <h2 class="site-title">{{ app()->getLocale() === 'ar' ? 'نماذج حديثة لدعم إدارة المرافق والمقاولات في السعودية' : 'Recent Facility Management & Contracting Work Across Saudi Arabia' }}</h2>
                        <p>{{ app()->getLocale() === 'ar' ? 'استعرض نماذج مختصرة من دعم PSFM في إدارة المرافق والقوى العاملة والتنظيف وHVAC والكهرباء والسباكة والأعمال المدنية داخل السعودية.' : 'Explore compact project highlights from PSFM facility management, manpower, cleaning, HVAC, electrical, plumbing, civil works, and site support activity across Saudi Arabia.' }}</p>
                    </div>
                    <a href="{{ route('frontend_Project_Index') }}" class="homepage-text-link project-highlights-link">
                        {{ app()->getLocale() === 'ar' ? 'عرض المشاريع' : 'View Projects' }} <i class="far fa-arrow-right"></i>
                    </a>
                </div>

                <div class="project-highlight-slider owl-carousel owl-theme">
                    @foreach ($projectHighlights as $highlight)
                        <a href="{{ $highlight['url'] }}" class="project-highlight-card">
                            <span class="project-highlight-media">
                                @if ($highlight['image_type'] === 'project')
                                    @include('frontend.component.optimized-image', [
                                        'directory' => 'project',
                                        'filename' => $highlight['image'],
                                        'fallbackDirectory' => 'project',
                                        'fallbackFilename' => 'psfm-project-manpower-supply-deployment-riyadh.jpg',
                                        'alt' => $highlight['title'] . ' - ' . $highlight['location'],
                                        'loading' => 'lazy',
                                        'width' => 600,
                                        'height' => 600,
                                        'sizes' => '(max-width: 575px) calc(100vw - 32px), (max-width: 991px) 50vw, 33vw',
                                        'responsiveWidths' => [360, 640, 960, 1200],
                                    ])
                                @else
                                    @php
                                        $highlightImagePath = ltrim((string) $highlight['image'], '/');
                                        $isExternalHighlightImage = preg_match('/^https?:\/\//i', $highlightImagePath);
                                    @endphp
                                    @if (! $isExternalHighlightImage)
                                        @include('frontend.component.optimized-image', [
                                            'path' => $highlightImagePath,
                                            'alt' => $highlight['title'] . ' - ' . $highlight['location'],
                                            'loading' => 'lazy',
                                            'width' => 600,
                                            'height' => 600,
                                            'sizes' => '(max-width: 575px) calc(100vw - 32px), (max-width: 991px) 50vw, 33vw',
                                            'responsiveWidths' => [360, 640, 960, 1200],
                                        ])
                                    @else
                                        <img src="{{ asset($highlight['image']) }}" alt="{{ $highlight['title'] }} - {{ $highlight['location'] }}" loading="lazy" decoding="async" width="600" height="600">
                                    @endif
                                @endif
                            </span>
                            <span class="project-highlight-overlay">
                                <span class="project-highlight-tag">{{ $highlight['tag'] }}</span>
                                <strong class="project-highlight-title">{{ $highlight['title'] }}</strong>
                                <span class="project-highlight-location"><i class="fas fa-map-marker-alt"></i> {{ $highlight['location'] }}</span>
                                <span class="project-highlight-scope">{{ $highlight['scope'] ?? 'Project support and service coordination for Saudi business operations.' }}</span>
                                <span class="project-highlight-cta">{{ app()->getLocale() === 'ar' ? 'عرض المشروع' : 'View Project' }} <i class="far fa-arrow-right"></i></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($blogs->isNotEmpty())
        <section class="homepage-shell">
            <div class="container">
                <div class="homepage-section-intro">
                    <span class="site-title-tagline">{{ data_get($localizedHome, 'sections.blog_tagline', 'Blog & Insights') }}</span>
                    <h2 class="site-title">{{ data_get($localizedHome, 'sections.blog_title', 'Saudi Facility Management, Manpower, and Maintenance Insights') }}</h2>
                    <p>{{ data_get($localizedHome, 'sections.blog_copy', 'Read practical guidance for facility managers, procurement teams, hospitality operators, and project stakeholders across Saudi Arabia.') }}</p>
                </div>

                <div class="homepage-insight-grid">
                    @foreach ($blogs->take(3) as $blog)
                        @php
                            $blogTitle = $blog->localized('title');
                            $blogSummary = \App\Support\PublicBlogContent::publicSummary($blog->localized('sort_description'))
                                ?: \Illuminate\Support\Str::limit(strip_tags(\App\Support\PublicBlogContent::stripAdminReviewMarkers($blog->localized('description')) ?? ''), 130);
                        @endphp
                        <article class="homepage-insight-card">
                            <a class="homepage-insight-media" href="{{ $localizedUrl(route('frontend_Blog_Single', $blog->slug)) }}" aria-label="{{ app()->getLocale() === 'ar' ? 'قراءة المقال: ' : 'Read article: ' }}{{ $blogTitle }}">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'blog',
                                    'filename' => $blog->image,
                                    'fallbackDirectory' => 'blog',
                                    'fallbackFilename' => 'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg',
                                    'alt' => $blogTitle,
                                    'loading' => 'lazy',
                                    'width' => 640,
                                    'height' => 480,
                                    'sizes' => '(max-width: 575px) calc(100vw - 24px), (max-width: 991px) 50vw, 33vw',
                                ])
                            </a>
                            <div class="homepage-insight-body">
                                <span>{{ $homeLabels['blog_card_label'] ?? 'PSFM Insight' }}</span>
                                <h3><a href="{{ $localizedUrl(route('frontend_Blog_Single', $blog->slug)) }}">{{ $blogTitle }}</a></h3>
                                <p>{{ $blogSummary }}</p>
                                <a class="homepage-text-link" href="{{ $localizedUrl(route('frontend_Blog_Single', $blog->slug)) }}">
                                    {{ app()->getLocale() === 'ar' ? 'اقرأ المقال' : 'Read the Article' }}
                                    <i class="far fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($homepageFaqs->isNotEmpty())
        <section class="homepage-shell is-light">
            <div class="container">
                <div class="homepage-section-intro">
                    <span class="site-title-tagline">{{ data_get($localizedHome, 'sections.faq_tagline', 'Frequently Asked Questions') }}</span>
                    <h2 class="site-title">{{ data_get($localizedHome, 'sections.faq_title', 'Facility Management and Manpower Supply FAQs for Saudi Arabia') }}</h2>
                    <p>{{ data_get($localizedHome, 'sections.faq_copy', 'Quick answers for procurement, operations, and site teams planning service support with PSFM.') }}</p>
                </div>

                <div class="homepage-faq-grid">
                    @foreach ($homepageFaqs->take(4) as $faq)
                        <article class="homepage-faq-card">
                            <h3>{{ $faq['question'] }}</h3>
                            <p>{{ $faq['answer'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="homepage-shell pt-0">
        <div class="container">
            <div class="cta-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="site-title-tagline text-white">{{ $homeLabels['cta_tagline'] ?? 'Ready to Discuss Your Requirement?' }}</span>
                        <h2>{{ $cta['headline'] }}</h2>
                        <p class="mb-0">{{ $cta['description'] }}</p>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero-actions">
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn psfm-cta-pill" data-psfm-event="quote_click" data-psfm-cta="home_final_cta_quote">
                                {{ app()->getLocale() === 'ar' ? 'اطلب عرض سعر' : 'Request a Quote' }} <i class="far fa-arrow-right"></i>
                            </a>
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn psfm-cta-pill" data-psfm-event="whatsapp_click" data-psfm-cta="home_final_cta_whatsapp">
                                {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn psfm-cta-pill" data-psfm-event="call_click" data-psfm-cta="home_final_cta_call">
                                {{ __('site.buttons.call_now') }} <i class="fas fa-phone-alt"></i>
                            </a>
                            <a href="mailto:{{ $publicEmail }}" class="theme-btn psfm-cta-pill" data-psfm-event="email_click" data-psfm-cta="final_cta_public_email">
                                {{ app()->getLocale() === 'ar' ? 'للاستفسارات: ' : 'Email: ' }}{{ $publicEmail }} <i class="far fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function() {
            var logoBand = document.querySelector('.partner-band');
            if (!logoBand) {
                return;
            }

            function loadDeferredLogos() {
                document.querySelectorAll('.psfm-deferred-logo[data-src]').forEach(function(image) {
                    var source = image.getAttribute('data-src');
                    if (!source) {
                        return;
                    }

                    image.src = source;
                    image.removeAttribute('data-src');
                });
            }

            if (!('IntersectionObserver' in window)) {
                window.setTimeout(loadDeferredLogos, 1500);
                return;
            }

            window.setTimeout(loadDeferredLogos, 2200);

            var logoObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    loadDeferredLogos();
                    observer.disconnect();
                });
            }, {
                rootMargin: '900px 0px',
                threshold: 0.01
            });

            logoObserver.observe(logoBand);
        })();

        (function() {
            var counters = document.querySelectorAll('.proof-metric-counter[data-counter-end]');
            if (!counters.length) {
                return;
            }

            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var numberFormatter = new Intl.NumberFormat('en-US', {
                maximumFractionDigits: 0
            });

            function setCounterValue(counter, value) {
                var suffix = counter.getAttribute('data-counter-suffix') || '';
                counter.textContent = numberFormatter.format(Math.max(0, Math.round(value))) + suffix;
            }

            function finishCounter(counter) {
                var endValue = parseInt(counter.getAttribute('data-counter-end') || '0', 10);
                setCounterValue(counter, Number.isFinite(endValue) ? endValue : 0);
                counter.classList.add('is-counter-complete');
                counter.classList.remove('is-counter-running');
            }

            function animateCounter(counter) {
                if (counter.dataset.counterAnimated === 'true') {
                    return;
                }

                counter.dataset.counterAnimated = 'true';

                var endValue = parseInt(counter.getAttribute('data-counter-end') || '0', 10);
                endValue = Number.isFinite(endValue) ? Math.max(0, endValue) : 0;

                if (reduceMotion || !window.requestAnimationFrame) {
                    finishCounter(counter);
                    return;
                }

                counter.classList.add('is-counter-running');
                setCounterValue(counter, 0);

                if (endValue === 0) {
                    window.setTimeout(function() {
                        finishCounter(counter);
                    }, 650);
                    return;
                }

                var duration = Math.min(1800, Math.max(900, 720 + (endValue * 18)));
                var startTime = null;

                function step(timestamp) {
                    if (!startTime) {
                        startTime = timestamp;
                    }

                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    setCounterValue(counter, endValue * eased);

                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                        return;
                    }

                    finishCounter(counter);
                }

                window.requestAnimationFrame(step);
            }

            if (!('IntersectionObserver' in window)) {
                counters.forEach(animateCounter);
                return;
            }

            var observer = new IntersectionObserver(function(entries, activeObserver) {
                entries.forEach(function(entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    animateCounter(entry.target);
                    activeObserver.unobserve(entry.target);
                });
            }, {
                threshold: 0.35
            });

            counters.forEach(function(counter) {
                observer.observe(counter);
            });
        })();
    </script>
@endsection
