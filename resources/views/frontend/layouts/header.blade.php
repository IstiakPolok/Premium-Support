@php
    $contact = config('psfm.contact');
    $currentLocale = $currentLocale ?? app()->getLocale();
    $serviceCardDescriptions = collect(config('psfm.services.index_cards', []))->keyBy('slug');
    $serviceNameTranslations = trans('site.service_names');
    $serviceNameTranslations = is_array($serviceNameTranslations) ? $serviceNameTranslations : [];
    $serviceSummaryTranslations = trans('site.service_summaries');
    $serviceSummaryTranslations = is_array($serviceSummaryTranslations) ? $serviceSummaryTranslations : [];
    $hiddenServiceSlugs = collect(config('psfm.services.hidden_slugs', []))->all();
    $serviceMenuFallbackCopies = $currentLocale === 'ar'
        ? [
            'facilities-management' => 'إدارة وتشغيل مرافق تجارية وصناعية باحترافية.',
            'manpower-supply-services' => 'توريد قوى عاملة موثوقة للتشغيل والدعم الميداني.',
            'recruitment' => 'استقطاب وتخطيط قوى عاملة لاحتياجات المشاريع.',
            'specialized-cleaning-services' => 'تنظيف متخصص ودعم نظافة للمرافق التجارية.',
            'soft-services-housekeeping' => 'خدمات ضيافة ونظافة يومية للمواقع والمكاتب.',
            'maintenance-operation-services' => 'تشغيل وصيانة مبان ومرافق متعددة التخصصات.',
            'mep-contracting' => 'دعم ميكانيكي وكهربائي وسباكة وتكييف للمرافق.',
            'civil-construction' => 'أعمال مدنية وتشطيبات وتجديدات للمواقع التجارية.',
            'industrial-services' => 'دعم صناعي وتشغيلي للمصانع والمواقع الفنية.',
            'heavy-equipments' => 'معدات ثقيلة ودعم مواقع للمشاريع التشغيلية.',
            'event-management' => 'فرق دعم وتنظيم للفعاليات والاحتياجات المؤقتة.',
            'regarding-garments' => 'زي عمل ومستلزمات تشغيل للفرق الميدانية.',
        ]
        : [
            'facilities-management' => 'Integrated facility management for commercial and industrial sites.',
            'manpower-supply-services' => 'Reliable workforce supply for site operations and support teams.',
            'recruitment' => 'Recruitment and workforce planning for project manpower needs.',
            'specialized-cleaning-services' => 'Specialized cleaning support for commercial facilities.',
            'soft-services-housekeeping' => 'Housekeeping and soft services for offices, residences, and hospitality.',
            'maintenance-operation-services' => 'Building maintenance coordination for active facilities.',
            'mep-contracting' => 'MEP, HVAC, electrical, and plumbing support for facilities.',
            'civil-construction' => 'Civil works, fit-out, repair, and renovation support.',
            'industrial-services' => 'Industrial support for plants, warehouses, and technical sites.',
            'heavy-equipments' => 'Heavy equipment and site support for operational projects.',
            'event-management' => 'Event support teams for temporary and project-based operations.',
            'regarding-garments' => 'Workwear and uniform support for field teams.',
        ];
    $serviceMenuItems = collect([
        ['label' => __('site.navigation.service_menu.facility_management'), 'slug' => 'facilities-management'],
        ['label' => __('site.navigation.service_menu.manpower_supply'), 'slug' => 'manpower-supply-services'],
        ['label' => __('site.navigation.service_menu.recruitment_workforce'), 'slug' => 'recruitment'],
        ['label' => __('site.navigation.service_menu.cleaning_services'), 'slug' => 'specialized-cleaning-services'],
        ['label' => __('site.navigation.service_menu.housekeeping_services'), 'slug' => 'soft-services-housekeeping'],
        ['label' => __('site.navigation.service_menu.building_maintenance'), 'slug' => 'maintenance-operation-services'],
        ['label' => __('site.navigation.service_menu.mep_technical'), 'slug' => 'mep-contracting'],
        ['label' => __('site.navigation.service_menu.civil_works'), 'slug' => 'civil-construction'],
        ['label' => __('site.navigation.service_menu.electrical_services'), 'slug' => 'mep-contracting', 'landing' => 'electrical-maintenance-services-saudi-arabia'],
        ['label' => __('site.navigation.service_menu.plumbing_services'), 'slug' => 'mep-contracting', 'landing' => 'plumbing-services-saudi-arabia'],
        ['label' => __('site.navigation.service_menu.hvac_maintenance'), 'slug' => 'maintenance-operation-services'],
        ['label' => __('site.navigation.service_menu.industrial_support'), 'slug' => 'industrial-services'],
        ['label' => __('site.navigation.service_menu.heavy_equipment'), 'slug' => 'heavy-equipments'],
        ['label' => __('site.navigation.service_menu.event_support'), 'slug' => 'event-management'],
        ['label' => __('site.navigation.service_menu.uniform_workwear'), 'slug' => 'regarding-garments'],
        ['label' => __('site.navigation.service_menu.contracting_solutions'), 'slug' => 'civil-construction'],
    ])->reject(fn ($item) => in_array($item['slug'], $hiddenServiceSlugs, true))
        ->map(function ($item) use ($serviceCardDescriptions, $serviceMenuFallbackCopies, $currentLocale) {
            $card = $serviceCardDescriptions->get($item['slug'], []);
            $copy = $currentLocale === 'ar'
                ? ($card['description_ar'] ?? null)
                : ($card['description'] ?? null);
            $item['copy'] = is_string($copy) && trim($copy) !== ''
                ? \Illuminate\Support\Str::limit(strip_tags($copy), 76)
                : ($serviceMenuFallbackCopies[$item['slug']] ?? null);

            return $item;
        })
        ->values();
    $menuServiceSlugs = $serviceMenuItems->pluck('slug')->unique();
    $additionalServiceMenuItems = $services
        ->reject(fn ($service) => in_array($service->slug, $hiddenServiceSlugs, true))
        ->reject(fn ($service) => $menuServiceSlugs->contains($service->slug))
        ->map(function ($service) use ($serviceNameTranslations, $serviceSummaryTranslations) {
            $summary = \App\Support\PublicBlogContent::publicSummary(
                data_get($serviceSummaryTranslations, $service->slug, $service->sort_description)
            );

            return [
                'label' => data_get($serviceNameTranslations, $service->slug, $service->title),
                'slug' => $service->slug,
                'copy' => $summary ? \Illuminate\Support\Str::limit(strip_tags($summary), 76) : null,
            ];
        })
        ->values();
    $serviceMenuItems = $serviceMenuItems->concat($additionalServiceMenuItems)->values();
    $locationPageSlugs = collect(config('psfm_seo.location_pages', []))->keys();
    $locationMenuItems = collect([
        ['label' => __('site.navigation.location_menu.jeddah'), 'slug' => 'jeddah'],
        ['label' => __('site.navigation.location_menu.riyadh'), 'slug' => 'riyadh'],
        ['label' => __('site.navigation.location_menu.dammam'), 'slug' => 'dammam'],
        ['label' => __('site.navigation.location_menu.khobar'), 'slug' => 'khobar'],
        ['label' => __('site.navigation.location_menu.jubail'), 'slug' => 'jubail'],
        ['label' => __('site.navigation.location_menu.makkah'), 'slug' => 'makkah'],
        ['label' => __('site.navigation.location_menu.madinah'), 'slug' => 'madinah'],
        ['label' => __('site.navigation.location_menu.saudi_arabia'), 'slug' => null],
    ]);
    $safeSocialUrl = function (?string $url, array $allowedHosts): ?string {
        if (!is_string($url) || trim($url) === '') {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);

        if (!$host) {
            return null;
        }

        $host = strtolower(preg_replace('/^www\./', '', $host));

        foreach ($allowedHosts as $allowedHost) {
            if ($host === $allowedHost || str_ends_with($host, '.' . $allowedHost)) {
                return $url;
            }
        }

        return null;
    };

    $facebookUrl = $safeSocialUrl($websiteInFo->facebook ?? null, ['facebook.com']);
    $linkedinUrl = $safeSocialUrl($websiteInFo->linkdin ?? null, ['linkedin.com']);
    $logoFileExists = static fn (string $candidate): bool => is_file(public_path("media/logo/{$candidate}"));
    $headerLogoCandidates = [
        'frontlogo-optimized.png',
        $logo->frontlogo ?? null,
        'frontlogo.png',
        $logo->backlogo ?? null,
        'backlogo.png',
        '20250916051408-backlogo-premium-sa.com.png',
    ];
    $headerLogoFile = collect($headerLogoCandidates)
        ->filter()
        ->map(fn ($candidate) => \App\Support\PublicMedia::safeFilename($candidate))
        ->first(fn ($candidate) => $logoFileExists($candidate))
        ?: 'frontlogo-optimized.png';
    $headerLogoPath = public_path('media/logo/' . $headerLogoFile);
    $headerLogoUrl = asset('/media/logo/' . $headerLogoFile) . (is_file($headerLogoPath) ? '?v=' . filemtime($headerLogoPath) : '');
    $headerLogoFallbackFile = collect(['frontlogo-optimized.png', 'frontlogo.png', 'favicone.png'])
        ->first(fn ($candidate) => $logoFileExists($candidate)) ?: $headerLogoFile;
    $headerLogoFallbackPath = public_path('media/logo/' . $headerLogoFallbackFile);
    $headerLogoFallbackUrl = asset('/media/logo/' . $headerLogoFallbackFile) . (is_file($headerLogoFallbackPath) ? '?v=' . filemtime($headerLogoFallbackPath) : '');
    $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
    $dropdownViewAllCopy = trans('site.home_labels.dropdown_view_all_copy');
    if (!is_string($dropdownViewAllCopy) || $dropdownViewAllCopy === 'site.home_labels.dropdown_view_all_copy') {
        $dropdownViewAllCopy = app()->getLocale() === 'ar'
            ? 'استعرض خطوط الخدمة الأساسية والخدمات المساندة الإضافية.'
            : 'Explore core service lines and additional support services.';
    }
    $moreMenuItems = app()->getLocale() === 'ar'
        ? [
            ['label' => 'مناقصات', 'copy' => 'فرص التوريد وطلبات التأهيل.', 'route' => route('frontend_Tenders_Index'), 'active' => request()->routeIs('frontend_Tenders_Index')],
            ['label' => 'مشاريع', 'copy' => 'نماذج تنفيذ وخبرة تشغيلية.', 'route' => route('frontend_Case_Studies_Index'), 'active' => request()->routeIs('frontend_Case_Studies_Index')],
            ['label' => 'موردون', 'copy' => 'تسجيل الموردين والشركاء.', 'route' => route('frontend_Vendor_Registration_Create'), 'active' => request()->routeIs('frontend_Vendor_Registration_Create')],
            ['label' => 'بوابة الموظفين', 'copy' => 'دخول موظفي PSFM المعتمدين.', 'route' => route('employee_Login'), 'active' => request()->routeIs('employee_Login', 'employee_Portal')],
            ['label' => 'بوابة الموردين', 'copy' => 'دخول الموردين المعتمدين للتنسيق.', 'route' => route('supplier_Login'), 'active' => request()->routeIs('supplier_Login', 'supplier_Portal')],
            ['label' => __('site.navigation.careers'), 'copy' => 'فرص العمل والانضمام إلى PSFM.', 'route' => route('frontend_Careers_Index'), 'active' => request()->routeIs('frontend_Careers_Index', 'frontend_Jobs_Index')],
            ['label' => __('site.navigation.blog'), 'copy' => 'رؤى إدارة المرافق والقوى العاملة.', 'route' => route('frontend_Blog_Index'), 'active' => request()->routeIs('frontend_Blog_Index', 'frontend_Blog_Single')],
            ['label' => __('site.navigation.contact'), 'copy' => 'تواصل مع فريق PSFM.', 'route' => route('frontend_Contact_Index'), 'active' => request()->routeIs('frontend_Contact_Index')],
        ]
        : [
            ['label' => 'Tenders', 'copy' => 'Supplier opportunities and qualification notices.', 'route' => route('frontend_Tenders_Index'), 'active' => request()->routeIs('frontend_Tenders_Index')],
            ['label' => 'Projects', 'copy' => 'Delivery proof and operational case studies.', 'route' => route('frontend_Case_Studies_Index'), 'active' => request()->routeIs('frontend_Case_Studies_Index')],
            ['label' => 'Vendor Registration', 'copy' => 'Supplier and partner qualification.', 'route' => route('frontend_Vendor_Registration_Create'), 'active' => request()->routeIs('frontend_Vendor_Registration_Create')],
            ['label' => 'Employee Portal', 'copy' => 'Approved PSFM employee access.', 'route' => route('employee_Login'), 'active' => request()->routeIs('employee_Login', 'employee_Portal')],
            ['label' => 'Supplier Portal', 'copy' => 'Approved supplier coordination access.', 'route' => route('supplier_Login'), 'active' => request()->routeIs('supplier_Login', 'supplier_Portal')],
            ['label' => __('site.navigation.careers'), 'copy' => 'Open roles and workforce opportunities.', 'route' => route('frontend_Careers_Index'), 'active' => request()->routeIs('frontend_Careers_Index', 'frontend_Jobs_Index')],
            ['label' => __('site.navigation.blog'), 'copy' => 'Facility management and manpower insights.', 'route' => route('frontend_Blog_Index'), 'active' => request()->routeIs('frontend_Blog_Index', 'frontend_Blog_Single')],
            ['label' => __('site.navigation.contact'), 'copy' => 'Reach the PSFM commercial team.', 'route' => route('frontend_Contact_Index'), 'active' => request()->routeIs('frontend_Contact_Index')],
        ];
    $moreMenuActive = collect($moreMenuItems)->contains('active', true);
@endphp

<style>
    html,
    body {
        max-width: 100%;
        overflow-x: hidden;
    }

    body {
        margin: 0;
    }

    .psfm-corporate-quote-checklist p,
    .psfm-corporate-quote-checklist li {
        color: rgba(255, 255, 255, 0.88) !important;
    }

    .psfm-mobile-action-strip {
        display: block !important;
        visibility: hidden !important;
        pointer-events: none !important;
        height: 0 !important;
        min-height: 0 !important;
        max-height: 0 !important;
        overflow: hidden !important;
        border: 0 !important;
        box-shadow: none !important;
    }

    @media (max-width: 767.98px) {
        html[dir="rtl"] .header-brand::before {
            background-image: url("{{ asset('/media/logo/' . $headerLogoFile) }}") !important;
        }
    }

    @media (max-width: 991.98px) {
        .psfm-mobile-action-strip {
            display: block !important;
            position: fixed !important;
            inset: auto 0 0 0 !important;
            z-index: 2147483000 !important;
            width: 100vw;
            max-width: 100vw;
            overflow: hidden;
            background: #ffffff;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            border-bottom: 0;
            box-shadow: 0 -12px 28px rgba(15, 23, 42, 0.14);
        }

        .psfm-mobile-action-strip .container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            width: 100%;
            max-width: 100%;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .psfm-mobile-action-strip a {
            min-width: 0;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 10px;
            border-radius: 999px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.82rem;
            font-weight: 800;
            line-height: 1.15;
            text-align: center;
            box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
            overflow-wrap: anywhere;
        }

        .psfm-mobile-action-strip a:first-child,
        .psfm-mobile-action-strip a:last-child {
            background: #ED1C24;
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(237, 28, 36, 0.18);
        }

        .psfm-mobile-action-strip i {
            flex: 0 0 auto;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 575.98px) {
        .header-brand {
            overflow: hidden;
            line-height: 0;
        }

        .header-brand img {
            display: block;
            object-fit: contain;
            color: transparent;
            font-size: 0;
        }
    }

    @media (max-width: 360px) {
        .psfm-mobile-action-strip a {
            gap: 5px;
            padding-inline: 7px;
            font-size: 0.76rem;
        }
    }

    @media (min-width: 992px) and (max-width: 1199.98px) {
        html {
            --psfm-mobile-action-strip-height: 0px !important;
            --psfm-fixed-header-height: 72px !important;
        }

        body {
            padding-top: var(--psfm-fixed-header-height) !important;
        }

        main.main {
            padding-top: var(--psfm-fixed-header-height) !important;
        }

        header.header {
            min-height: var(--psfm-fixed-header-height) !important;
        }

        .mobile-menu-right,
        .psfm-mobile-fixed-controls {
            display: block !important;
            visibility: hidden !important;
            pointer-events: none !important;
            width: 0 !important;
            min-width: 0 !important;
            height: 0 !important;
            min-height: 0 !important;
            overflow: hidden !important;
        }

        .header .main-navigation > .psfm-mobile-action-strip {
            display: block !important;
            visibility: hidden !important;
            pointer-events: none !important;
            height: 0 !important;
            min-height: 0 !important;
            max-height: 0 !important;
            overflow: hidden !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        .header .navbar-collapse {
            display: flex !important;
            flex-basis: auto !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-end !important;
            position: static !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            inset: auto !important;
            width: auto !important;
            max-height: none !important;
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            border: 0 !important;
        }

        body > header.header .collapse.navbar-collapse,
        html[dir="rtl"] body > header.header .collapse.navbar-collapse,
        body > header.header #main_nav.navbar-collapse,
        html[dir="rtl"] body > header.header #main_nav.navbar-collapse {
            display: flex !important;
            position: static !important;
            inset: auto !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            width: auto !important;
            min-width: 0 !important;
            max-height: none !important;
            padding: 0 !important;
            flex: 1 1 auto !important;
            flex-basis: auto !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-end !important;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            overflow: visible !important;
            transform: none !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        body > header.header .navbar-collapse .header-menu-list,
        html[dir="rtl"] body > header.header .navbar-collapse .header-menu-list,
        body > header.header .header-menu-list,
        html[dir="rtl"] body > header.header .header-menu-list {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            min-width: 0 !important;
            max-height: none !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
        }

        body > header.header .navbar-collapse .header-nav-right,
        html[dir="rtl"] body > header.header .navbar-collapse .header-nav-right,
        body > header.header .header-nav-right,
        html[dir="rtl"] body > header.header .header-nav-right {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            width: auto !important;
            max-height: none !important;
            padding: 0 !important;
            overflow: visible !important;
        }

        body > header.header .header-menu-list > .nav-item,
        html[dir="rtl"] body > header.header .header-menu-list > .nav-item {
            display: flex !important;
            align-items: center !important;
            flex: 0 0 auto !important;
            height: 34px !important;
            min-height: 34px !important;
            max-height: 34px !important;
            margin: 0 !important;
            padding: 0 !important;
            position: relative !important;
        }

        body > header.header .header-menu-list > .nav-item > .nav-link,
        html[dir="rtl"] body > header.header .header-menu-list > .nav-item > .nav-link {
            margin: 0 !important;
            min-height: 34px !important;
            padding: 7px 3px !important;
            font-size: 0.62rem !important;
            line-height: 1.05 !important;
            white-space: nowrap !important;
        }

        body > header.header .header-menu-list > .dropdown > .dropdown-menu,
        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .dropdown-menu {
            position: absolute !important;
            top: calc(100% + 10px) !important;
            bottom: auto !important;
            display: block !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            min-width: 230px !important;
            max-width: min(320px, calc(100vw - 24px)) !important;
            max-height: calc(100vh - 110px) !important;
            overflow-y: auto !important;
            z-index: 2200 !important;
        }

        body > header.header .header-menu-list > .dropdown > .header-dropdown-services,
        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .header-dropdown-services {
            width: min(460px, calc(100vw - 24px)) !important;
            min-width: min(460px, calc(100vw - 24px)) !important;
            max-width: min(460px, calc(100vw - 24px)) !important;
            max-height: min(620px, calc(100vh - 116px)) !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain !important;
        }

        body > header.header .header-menu-list > .dropdown > .header-dropdown-compact,
        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .header-dropdown-compact {
            width: min(280px, calc(100vw - 24px)) !important;
            min-width: min(260px, calc(100vw - 24px)) !important;
            max-width: min(280px, calc(100vw - 24px)) !important;
        }

        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .dropdown-menu {
            left: auto !important;
            right: 0 !important;
        }

        body > header.header .header-menu-list > .dropdown:hover > .dropdown-menu,
        body > header.header .header-menu-list > .dropdown:focus-within > .dropdown-menu,
        body > header.header .header-menu-list > .dropdown > .dropdown-menu.show,
        html[dir="rtl"] body > header.header .header-menu-list > .dropdown:hover > .dropdown-menu,
        html[dir="rtl"] body > header.header .header-menu-list > .dropdown:focus-within > .dropdown-menu,
        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .dropdown-menu.show {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
    }

    @media (max-width: 991.98px) {
        html {
            --psfm-mobile-action-strip-height: 62px !important;
            --psfm-fixed-header-height: 64px !important;
            --psfm-mobile-bottom-safe-offset: calc(var(--psfm-mobile-action-strip-height) + env(safe-area-inset-bottom, 0px)) !important;
            --psfm-mobile-content-bottom-clearance: calc(var(--psfm-mobile-bottom-safe-offset) + 34px) !important;
        }

        body {
            padding-top: 0 !important;
            padding-bottom: var(--psfm-mobile-content-bottom-clearance) !important;
        }

        main.main {
            padding-top: var(--psfm-fixed-header-height) !important;
            padding-bottom: var(--psfm-mobile-content-bottom-clearance) !important;
        }

        header.header {
            min-height: var(--psfm-fixed-header-height) !important;
        }

        body > .psfm-mobile-action-strip,
        .header .main-navigation > .psfm-mobile-action-strip {
            display: block !important;
            visibility: visible !important;
            height: var(--psfm-mobile-action-strip-height) !important;
            min-height: var(--psfm-mobile-action-strip-height) !important;
            pointer-events: auto !important;
        }
    }

    @media (min-width: 576px) and (max-width: 991.98px) {
        .psfm-mobile-action-strip .container,
        html[dir="rtl"] .psfm-mobile-action-strip .container {
            width: min(100%, 612px) !important;
            max-width: calc(100vw - 32px) !important;
            margin-inline: auto !important;
            padding-inline: 0 !important;
            gap: 10px !important;
            transform: none !important;
        }

        .psfm-mobile-action-strip a,
        html[dir="rtl"] .psfm-mobile-action-strip a {
            min-height: 46px !important;
            padding-inline: 12px !important;
            font-size: 0.8rem !important;
        }
    }

    @media (max-width: 575.98px) {
        html {
            --psfm-mobile-action-strip-height: 58px !important;
            --psfm-fixed-header-height: 60px !important;
            --psfm-mobile-content-bottom-clearance: calc(var(--psfm-mobile-bottom-safe-offset) + 30px) !important;
        }

        .psfm-mobile-action-strip .container {
            gap: 6px !important;
            padding: 7px 12px !important;
            transform: none !important;
        }

        .psfm-mobile-action-strip a {
            min-height: 40px !important;
            padding: 7px 8px !important;
            gap: 6px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            font-size: 0.72rem !important;
        }

        .psfm-mobile-action-strip a span {
            min-width: 0 !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    @media (max-width: 430px) {
        .psfm-mobile-action-strip a,
        html[dir="rtl"] .psfm-mobile-action-strip a {
            padding-inline: 6px !important;
            gap: 5px !important;
            font-size: 0.68rem !important;
        }
    }

    @media (min-width: 992px) {
        body > header.header .custom-nav-shell,
        html[dir="rtl"] body > header.header .custom-nav-shell {
            display: flex !important;
            align-items: center !important;
            gap: 14px !important;
            width: min(100% - 24px, 1440px) !important;
            max-width: min(100% - 24px, 1440px) !important;
            padding-inline: 16px !important;
            overflow: visible !important;
        }

        body > header.header .header-brand,
        html[dir="rtl"] body > header.header .header-brand {
            flex: 0 0 clamp(152px, 13vw, 194px) !important;
            max-width: clamp(152px, 13vw, 194px) !important;
            margin: 0 !important;
            overflow: hidden !important;
        }

        body > header.header .header-brand img,
        html[dir="rtl"] body > header.header .header-brand img {
            width: 100% !important;
            max-width: 184px !important;
            height: auto !important;
            max-height: 58px !important;
            object-fit: contain !important;
        }

        body > header.header #main_nav.navbar-collapse,
        html[dir="rtl"] body > header.header #main_nav.navbar-collapse {
            min-width: 0 !important;
            gap: 12px !important;
        }

        body > header.header .header-menu-list,
        html[dir="rtl"] body > header.header .header-menu-list {
            flex: 1 1 0 !important;
            justify-content: flex-start !important;
            gap: clamp(3px, 0.45vw, 8px) !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }

        body > header.header .header-menu-list > .nav-item > .nav-link,
        html[dir="rtl"] body > header.header .header-menu-list > .nav-item > .nav-link {
            min-height: 40px !important;
            padding: 9px clamp(7px, 0.68vw, 11px) !important;
            font-size: clamp(0.76rem, 0.68vw, 0.9rem) !important;
            line-height: 1.1 !important;
            border-radius: 999px !important;
        }

        body > header.header .header-nav-right,
        html[dir="rtl"] body > header.header .header-nav-right {
            flex: 0 0 auto !important;
            margin-left: auto !important;
        }

        html[dir="rtl"] body > header.header .header-nav-right {
            margin-right: auto !important;
            margin-left: 0 !important;
        }

        body > header.header .header-dropdown-services,
        html[dir="rtl"] body > header.header .header-dropdown-services {
            width: min(680px, calc(100vw - 32px)) !important;
            min-width: min(680px, calc(100vw - 32px)) !important;
            max-width: min(680px, calc(100vw - 32px)) !important;
            max-height: min(620px, calc(100vh - 116px)) !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 4px 8px !important;
            padding: 16px !important;
        }

        body > header.header .header-dropdown-more,
        html[dir="rtl"] body > header.header .header-dropdown-more {
            width: min(540px, calc(100vw - 32px)) !important;
            min-width: min(540px, calc(100vw - 32px)) !important;
            max-width: min(540px, calc(100vw - 32px)) !important;
            max-height: min(620px, calc(100vh - 116px)) !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 6px 8px !important;
            padding: 16px !important;
        }

        body > header.header .header-menu-list > .dropdown > .header-dropdown-more {
            left: auto !important;
            right: 0 !important;
        }

        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .header-dropdown-more {
            left: 0 !important;
            right: auto !important;
        }

        html[dir="rtl"] body > header.header .header-menu-list > .dropdown > .header-dropdown-services {
            left: auto !important;
            right: 0 !important;
        }

        body > header.header .header-dropdown-services,
        body > header.header .header-dropdown-more,
        html[dir="rtl"] body > header.header .header-dropdown-services,
        html[dir="rtl"] body > header.header .header-dropdown-more {
            display: grid !important;
        }

        body > header.header .header-dropdown-services .dropdown-header,
        body > header.header .header-dropdown-services .dropdown-divider,
        body > header.header .header-dropdown-services .header-dropdown-full,
        html[dir="rtl"] body > header.header .header-dropdown-services .dropdown-header,
        html[dir="rtl"] body > header.header .header-dropdown-services .dropdown-divider,
        html[dir="rtl"] body > header.header .header-dropdown-services .header-dropdown-full {
            grid-column: 1 / -1 !important;
        }

        body > header.header .header-dropdown-services .dropdown-item,
        body > header.header .header-dropdown-more .dropdown-item,
        html[dir="rtl"] body > header.header .header-dropdown-services .dropdown-item,
        html[dir="rtl"] body > header.header .header-dropdown-more .dropdown-item {
            height: 100% !important;
            min-height: 62px !important;
            padding: 11px 12px !important;
            border-radius: 12px !important;
            white-space: normal !important;
        }

        body > header.header .header-dropdown-compact .dropdown-item,
        html[dir="rtl"] body > header.header .header-dropdown-compact .dropdown-item {
            min-height: 42px !important;
        }

        body > header.header .dropdown-item-title,
        html[dir="rtl"] body > header.header .dropdown-item-title {
            display: block !important;
            line-height: 1.2 !important;
            white-space: normal !important;
        }

        body > header.header .dropdown-item-copy,
        html[dir="rtl"] body > header.header .dropdown-item-copy {
            display: block !important;
            margin-top: 4px !important;
            color: #64748b !important;
            font-size: 0.76rem !important;
            line-height: 1.35 !important;
            white-space: normal !important;
        }
    }

    @media (min-width: 992px) and (max-width: 1199.98px) {
        body > header.header .header-utility-cluster .header-contact-chip,
        html[dir="rtl"] body > header.header .header-utility-cluster .header-contact-chip {
            visibility: hidden !important;
            pointer-events: none !important;
            width: 0 !important;
            min-width: 0 !important;
            max-width: 0 !important;
            height: 0 !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
        }
    }

    @media (max-width: 991.98px) {
        .mobile-search-btn i,
        .navbar-toggler i,
        .psfm-mobile-fixed-call i,
        .psfm-mobile-fixed-menu i,
        html[dir="rtl"] .mobile-search-btn i,
        html[dir="rtl"] .navbar-toggler i,
        html[dir="rtl"] .psfm-mobile-fixed-call i,
        html[dir="rtl"] .psfm-mobile-fixed-menu i {
            width: 0 !important;
            min-width: 0 !important;
            height: 0 !important;
            min-height: 0 !important;
            opacity: 0 !important;
            overflow: hidden !important;
            pointer-events: none !important;
        }

        .psfm-mobile-control-fallback,
        html[dir="rtl"] .psfm-mobile-control-fallback {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            min-width: 0 !important;
            color: inherit !important;
            font-size: 0.58rem !important;
            font-weight: 900 !important;
            line-height: 1 !important;
            letter-spacing: 0 !important;
            text-align: center !important;
            white-space: nowrap !important;
        }
    }

    @media (max-width: 991.98px) {
        body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-services.show,
        body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-more.show,
        html[dir="rtl"] body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-services.show,
        html[dir="rtl"] body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-more.show {
            display: grid !important;
            grid-template-columns: 1fr !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            max-height: none !important;
            overflow: visible !important;
        }

        body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-services.show .dropdown-item,
        body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-more.show .dropdown-item,
        html[dir="rtl"] body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-services.show .dropdown-item,
        html[dir="rtl"] body > header.header #main_nav.navbar-collapse.show .header-menu-list > .dropdown > .header-dropdown-more.show .dropdown-item {
            min-height: 56px !important;
            height: auto !important;
        }
    }
</style>

<header class="header">
    <div class="main-navigation">
        <nav class="navbar navbar-expand-lg">
            <div class="container custom-nav custom-nav-shell">
                <a class="navbar-brand header-brand" href="{{ $localizedUrl(route('home_Index')) }}" aria-label="{{ $websiteInFo->website_name }} {{ __('site.navigation.home') }}">
                    <img src="{{ $headerLogoUrl }}" alt="{{ $websiteInFo->website_name }}" width="200" height="60"
                        loading="eager" decoding="async" fetchpriority="high"
                        onerror="this.onerror=null;this.src='{{ $headerLogoFallbackUrl }}';">
                </a>

                <div class="mobile-menu-right">
                    <div class="mobile-language-switcher" aria-label="{{ __('site.locale.label') }}">
                        <a href="{{ \App\Support\LocalizedSeoUrl::currentForSwitchLocale('en') }}" class="{{ $currentLocale === 'en' ? 'is-active' : '' }}" @if($currentLocale === 'en') aria-current="true" @endif>EN</a>
                        <a href="{{ \App\Support\LocalizedSeoUrl::currentForSwitchLocale('ar') }}" class="{{ $currentLocale === 'ar' ? 'is-active' : '' }}" @if($currentLocale === 'ar') aria-current="true" @endif>AR</a>
                    </div>
                    <a href="tel:{{ $contact['phone_href'] }}" class="mobile-search-btn" data-psfm-event="call_click" data-psfm-cta="mobile_header_call" aria-label="{{ __('site.buttons.call_now') }}">
                        <i class="fas fa-phone-alt"></i>
                        <span class="psfm-mobile-control-fallback">{{ app()->getLocale() === 'ar' ? 'اتصل' : 'Call' }}</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-target="#main_nav"
                        aria-expanded="false" aria-label="{{ app()->getLocale() === 'ar' ? 'قائمة' : 'Menu' }}">
                        <i class="far fa-stream"></i>
                        <span class="psfm-mobile-control-fallback">{{ app()->getLocale() === 'ar' ? 'قائمة' : 'Menu' }}</span>
                    </button>
                </div>

                <div class="psfm-mobile-fixed-controls" aria-label="{{ app()->getLocale() === 'ar' ? 'أزرار التواصل والقائمة للجوال' : 'Mobile contact and menu controls' }}">
                    <a href="tel:{{ $contact['phone_href'] }}" class="psfm-mobile-fixed-call" data-psfm-event="call_click" data-psfm-cta="mobile_fixed_call" aria-label="{{ __('site.buttons.call_now') ?? 'Call PSFM' }}">
                        <i class="fas fa-phone-alt"></i>
                        <span class="psfm-mobile-control-fallback">{{ app()->getLocale() === 'ar' ? 'اتصل' : 'Call' }}</span>
                    </a>
                    <button class="psfm-mobile-fixed-menu" type="button" data-bs-target="#main_nav"
                        aria-expanded="false" aria-label="{{ app()->getLocale() === 'ar' ? 'قائمة' : 'Menu' }}">
                        <i class="far fa-stream"></i>
                        <span class="psfm-mobile-control-fallback">{{ app()->getLocale() === 'ar' ? 'قائمة' : 'Menu' }}</span>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="main_nav">
                    <ul class="navbar-nav ms-auto header-menu-list">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home_Index') ? 'active' : '' }}"
                                href="{{ $localizedUrl(route('home_Index')) }}">{{ __('site.navigation.home') }}</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('frontend_About_Index') ? 'active' : '' }}"
                                href="{{ $localizedUrl(route('frontend_About_Index')) }}">{{ __('site.navigation.about') }}</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('frontend_Service_Index', 'frontend_Service_Single') ? 'active' : '' }}"
                                href="{{ $localizedUrl(route('frontend_Service_Index')) }}" data-bs-toggle="dropdown">{{ __('site.navigation.services') }}</a>
                            <ul class="dropdown-menu fade-up header-dropdown-services">
                                <li class="dropdown-header">{{ __('site.navigation.core_services') }}</li>
                                @foreach ($serviceMenuItems as $item)
                                    @php
                                        $menuService = $services->firstWhere('slug', $item['slug']);
                                        $menuItemUrl = !empty($item['landing'])
                                            ? route('frontend_ServiceArea_Single', $item['landing'])
                                            : route('frontend_Service_Single', $menuService ? $menuService->slug : $item['slug']);
                                    @endphp
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ $localizedUrl($menuItemUrl) }}">
                                            <span class="dropdown-item-title">{{ $item['label'] }}</span>
                                            @if (!empty($item['copy']))
                                                <span class="dropdown-item-copy">{{ $item['copy'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                                <li><hr class="dropdown-divider"></li>
                                <li class="header-dropdown-full">
                                    <a class="dropdown-item" href="{{ $localizedUrl(route('frontend_Service_Index')) }}">
                                        <span class="dropdown-item-title">{{ __('site.navigation.view_all_services') }}</span>
                                        <span class="dropdown-item-copy">{{ $dropdownViewAllCopy }}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('frontend_Locations_Index', 'frontend_Locations_Single') ? 'active' : '' }}"
                                href="{{ $localizedUrl(route('frontend_Locations_Index')) }}" data-bs-toggle="dropdown">{{ __('site.navigation.locations') }}</a>
                            <ul class="dropdown-menu fade-up header-dropdown-compact">
                                @foreach ($locationMenuItems as $location)
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ $localizedUrl($location['slug'] && $locationPageSlugs->contains($location['slug']) ? route('frontend_Locations_Single', $location['slug']) : route('frontend_Locations_Index')) }}">
                                            <span class="dropdown-item-title">{{ $location['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('frontend_Industries_Index', 'frontend_Industry_Single') ? 'active' : '' }}"
                                href="{{ $localizedUrl(route('frontend_Industries_Index')) }}">{{ __('site.navigation.industries') }}</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('frontend_Rfq_Index') ? 'active' : '' }}"
                                href="{{ $localizedUrl(route('frontend_Rfq_Index')) }}">{{ app()->getLocale() === 'ar' ? 'طلب عرض سعر' : 'Request a Quote' }}</a>
                        </li>

                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle {{ $moreMenuActive ? 'active' : '' }}"
                                type="button" data-bs-toggle="dropdown">{{ app()->getLocale() === 'ar' ? 'المزيد' : 'More' }}</button>
                            <ul class="dropdown-menu fade-up header-dropdown-more">
                                @foreach ($moreMenuItems as $item)
                                    <li>
                                        <a class="dropdown-item {{ $item['active'] ? 'active' : '' }}"
                                            href="{{ $localizedUrl($item['route']) }}">
                                            <span class="dropdown-item-title">{{ $item['label'] }}</span>
                                            <span class="dropdown-item-copy">{{ $item['copy'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    </ul>

                    <div class="header-nav-right">
                        <div class="header-utility-cluster">
                            <div class="language-switcher" aria-label="{{ __('site.locale.label') }}">
                                <a href="{{ \App\Support\LocalizedSeoUrl::currentForSwitchLocale('en') }}" class="lang-switch-link {{ $currentLocale === 'en' ? 'is-active' : '' }}" @if($currentLocale === 'en') aria-current="true" @endif>{{ __('site.locale.english') }}</a>
                                <a href="{{ \App\Support\LocalizedSeoUrl::currentForSwitchLocale('ar') }}" class="lang-switch-link {{ $currentLocale === 'ar' ? 'is-active' : '' }}" @if($currentLocale === 'ar') aria-current="true" @endif>{{ __('site.locale.arabic') }}</a>
                            </div>

                            <a href="tel:{{ $contact['phone_href'] }}" class="header-contact-chip" aria-label="{{ __('site.buttons.call_now') }}" data-psfm-event="call_click" data-psfm-cta="header_call">
                                <i class="fas fa-phone-alt"></i>
                                <span class="header-contact-text">
                                    <span class="header-contact-copy">{{ __('site.buttons.call_short') }}</span>
                                    <span class="header-contact-number">{{ $contact['phone_display'] }}</span>
                                </span>
                            </a>
                        </div>

                        <div class="header-btn">
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="header_request_quote">
                                <span>{{ app()->getLocale() === 'ar' ? __('site.buttons.request_quote') : 'Request a Quote' }}</span>
                                <i class="far fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <div class="psfm-mobile-action-strip" aria-label="{{ app()->getLocale() === 'ar' ? 'إجراءات سريعة للجوال' : 'Mobile quick actions' }}">
            <div class="container">
                <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="mobile_strip_call">
                    <i class="fas fa-phone-alt"></i>
                    <span>{{ __('site.buttons.call_short') }}</span>
                </a>
                <a href="{{ $localizedUrl(route('frontend_Rfq_Index')) }}" data-psfm-event="quote_click" data-psfm-cta="mobile_strip_rfq">
                    <i class="far fa-file-lines"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'طلب عرض' : 'Request Quote' }}</span>
                </a>
                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="mobile_strip_whatsapp">
                    <i class="fab fa-whatsapp"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'واتساب' : 'WhatsApp' }}</span>
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    (function() {
        'use strict';

        var nav = document.getElementById('main_nav');
        var toggles = Array.prototype.slice.call(document.querySelectorAll('.navbar-toggler[data-bs-target="#main_nav"], .psfm-mobile-fixed-menu[data-bs-target="#main_nav"]'));

        if (!nav || !toggles.length || nav.dataset.psfmEarlyHeaderGuard === 'ready') {
            return;
        }

        nav.dataset.psfmEarlyHeaderGuard = 'ready';

        function isMobileHeader() {
            return window.matchMedia && window.matchMedia('(max-width: 991.98px)').matches;
        }

        function setMenuState(open) {
            nav.classList.remove('collapsing');
            nav.classList.add('collapse');
            nav.classList.toggle('show', open);
            document.body.classList.toggle('psfm-nav-open', open);

            toggles.forEach(function(toggle) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            if (!open) {
                Array.prototype.slice.call(nav.querySelectorAll('.dropdown-menu.show, .dropdown-toggle.show')).forEach(function(element) {
                    element.classList.remove('show');
                    element.removeAttribute('aria-expanded');
                });
            }
        }

        function handleToggle(event) {
            if (!isMobileHeader()) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();

            if (typeof event.stopImmediatePropagation === 'function') {
                event.stopImmediatePropagation();
            }

            setMenuState(!nav.classList.contains('show'));
        }

        toggles.forEach(function(toggle) {
            toggle.addEventListener('click', handleToggle, true);
        });

        nav.addEventListener('show.bs.collapse', function() {
            setMenuState(true);
        });

        nav.addEventListener('hide.bs.collapse', function() {
            setMenuState(false);
        });

        nav.addEventListener('click', function(event) {
            if (!isMobileHeader()) {
                return;
            }

            var link = event.target.closest('a');

            if (!link || link.classList.contains('dropdown-toggle') || link.getAttribute('data-bs-toggle') === 'dropdown') {
                return;
            }

            setMenuState(false);
        });

        document.addEventListener('click', function(event) {
            if (!isMobileHeader() || !nav.classList.contains('show') || event.target.closest('.main-navigation')) {
                return;
            }

            setMenuState(false);
        }, true);

        function placeMobileActionStrip() {
            var strip = document.querySelector('.psfm-mobile-action-strip');

            if (!strip || strip.dataset.psfmViewportPlacement === 'body') {
                return;
            }

            document.body.appendChild(strip);
            strip.dataset.psfmViewportPlacement = 'body';
        }

        if (document.body) {
            placeMobileActionStrip();
        } else {
            document.addEventListener('DOMContentLoaded', placeMobileActionStrip, { once: true });
        }
    })();
</script>
