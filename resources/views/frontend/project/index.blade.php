@extends('frontend.layouts.master')
@php
    $contact = config('psfm.contact');
    $projectItems = $projects->getCollection();
    $pageUrl = route('frontend_Project_Index');
    $isArabic = app()->getLocale() === 'ar';
    $projectCopy = $isArabic ? [
        'title' => 'أعمال ومشاريع PSFM',
        'meta_title' => 'أعمال إدارة المرافق والمقاولات في السعودية | PSFM',
        'meta_description' => 'استعرض نماذج أعمال PSFM في إدارة المرافق والقوى العاملة والتنظيف والصيانة والمقاولات داخل السعودية.',
        'breadcrumb' => 'أعمال ومشاريع PSFM',
        'home' => 'الرئيسية',
        'tagline' => 'نماذج الأعمال',
        'heading' => 'نماذج من أعمال إدارة المرافق والمقاولات في السعودية',
        'intro' => 'تدعم PSFM متطلبات إدارة المرافق وتوريد القوى العاملة والتنظيف والتدبير والصيانة وAC/HVAC والكهرباء والسباكة والأعمال المدنية وMEP والمقاولات في السعودية. تعرض هذه النماذج نوع الدعم المنظم الذي يمكن لـ PSFM مراجعته للعملاء التجاريين والصناعيين والضيافة والمستودعات والمشاريع.',
        'collection_name' => 'نماذج أعمال PSFM في السعودية',
        'about_name' => 'خدمات إدارة المرافق والمقاولات في السعودية',
        'scope_label' => 'النطاق:',
        'view_label' => 'عرض',
        'view_project' => 'عرض المشروع',
        'request_similar' => 'طلب نطاق مشابه',
        'support_heading' => 'هل تحتاج إلى إدارة مرافق أو دعم مشاريع في السعودية؟',
        'support_copy' => 'تواصل مع PSFM لتنسيق الموقع وتخطيط القوى العاملة والعقود الشهرية والطلبات مرة واحدة واستجابة الصيانة والدعم القائم على المشاريع في جدة والرياض ومكة والدمام والخبر ومختلف أنحاء السعودية.',
        'request_quote' => 'طلب عرض سعر',
        'whatsapp' => 'واتساب الآن',
        'call' => 'اتصال',
    ] : [
        'title' => 'Project Highlights',
        'meta_title' => 'Project Highlights | PSFM Facility Support Saudi Arabia',
        'meta_description' => 'Explore PSFM project highlights for facility management, manpower, cleaning, maintenance, civil works, and contracting support in Saudi Arabia.',
        'breadcrumb' => 'Project Highlights',
        'home' => 'Home',
        'tagline' => 'Project Highlights',
        'heading' => 'Recent Facility Management & Contracting Work Across Saudi Arabia',
        'intro' => 'PSFM supports facility management, manpower supply, cleaning, housekeeping, maintenance, AC/HVAC, electrical, plumbing, civil works, MEP support, and contracting requirements across Saudi Arabia. These capability highlights show the type of coordinated support PSFM can review for commercial, industrial, hospitality, warehouse, and project-based clients.',
        'collection_name' => 'PSFM Project Highlights',
        'about_name' => 'Facility management and contracting support services in Saudi Arabia',
        'scope_label' => 'Scope:',
        'view_label' => 'View',
        'view_project' => 'View Project',
        'request_similar' => 'Request Similar Scope',
        'support_heading' => 'Need Facility Management or Project Support in Saudi Arabia?',
        'support_copy' => 'Contact PSFM for site coordination, workforce planning, monthly contracts, one-time service requirements, maintenance response, and project-based support across Jeddah, Riyadh, Makkah, Dammam, Khobar, and wider Saudi Arabia.',
        'request_quote' => 'Request a Quote',
        'whatsapp' => 'WhatsApp Now',
        'call' => 'Call',
    ];
    $pageDescription = $projectCopy['meta_description'];
    $localizedProjectField = static function ($project, string $field) use ($isArabic): ?string {
        if ($isArabic) {
            $arabicValue = trim((string) ($project->{$field . '_ar'} ?? ''));

            if ($arabicValue !== '') {
                return $arabicValue;
            }
        }

        $value = trim((string) ($project->{$field} ?? ''));

        return $value !== '' ? $value : null;
    };

    $resolveProjectMeta = static function ($project) use ($isArabic): array {
        $title = trim((string) ($project->title ?? 'PSFM Project Highlight'));
        $content = strtolower(strip_tags($title . ' ' . ($project->sort_description ?? '') . ' ' . ($project->description ?? '')));

        $category = $isArabic ? 'إدارة المرافق' : 'Facility Management';
        $scope = $isArabic
            ? 'دعم منظم للمنشآت التجارية والصناعية والضيافة والمشاريع داخل المملكة العربية السعودية.'
            : 'Coordinated service support for Saudi commercial, industrial, hospitality, and project-based operations.';

        $categoryMap = [
            'hvac' => $isArabic ? ['صيانة التكييف وMEP', 'دعم صيانة التكييف والـ HVAC والتنسيق الفني وخطط الاستجابة للمنشآت التشغيلية.'] : ['HVAC / MEP', 'AC/HVAC maintenance support, technical coordination, and response planning for operational facilities.'],
            'ac ' => $isArabic ? ['صيانة التكييف وMEP', 'دعم صيانة التكييف والـ HVAC والتنسيق الفني وخطط الاستجابة للمنشآت التشغيلية.'] : ['HVAC / MEP', 'AC/HVAC maintenance support, technical coordination, and response planning for operational facilities.'],
            'cleaning' => $isArabic ? ['النظافة والتدبير', 'دعم خدمات النظافة والتدبير والصحة المهنية والفرق الخاضعة للإشراف في مواقع العملاء.'] : ['Cleaning & Housekeeping', 'Cleaning, housekeeping, hygiene, staffing, and supervision support for active client sites.'],
            'housekeeping' => $isArabic ? ['النظافة والتدبير', 'دعم خدمات النظافة والتدبير والصحة المهنية والفرق الخاضعة للإشراف في مواقع العملاء.'] : ['Cleaning & Housekeeping', 'Cleaning, housekeeping, hygiene, staffing, and supervision support for active client sites.'],
            'manpower' => $isArabic ? ['توريد القوى العاملة', 'تخطيط القوى العاملة وحشد الفرق والتنسيق الموقعي ودعم المشاريع.'] : ['Manpower Supply', 'Workforce planning, manpower deployment, site coordination, and project-based support.'],
            'electrical' => $isArabic ? ['الصيانة الكهربائية', 'دعم الصيانة الكهربائية والاستجابة الميدانية وتنسيق الفحص والمتابعة الفنية.'] : ['Electrical Maintenance', 'Electrical maintenance support, site response, inspection coordination, and technical follow-up.'],
            'plumbing' => $isArabic ? ['السباكة وصيانة المباني', 'دعم السباكة وصيانة المباني وتنسيق الإصلاحات والاستجابة التشغيلية.'] : ['Plumbing & Building Maintenance', 'Plumbing, building maintenance, repair coordination, and service response support.'],
            'civil' => $isArabic ? ['الأعمال المدنية والمقاولات', 'دعم الأعمال المدنية والإصلاحات والتشطيبات والتجديد والتنسيق التعاقدي.'] : ['Civil Works & Contracting', 'Civil works, repair, finishing, renovation, and contracting support coordination.'],
            'contracting' => $isArabic ? ['الأعمال المدنية والمقاولات', 'دعم الأعمال المدنية والإصلاحات والتشطيبات والتجديد والتنسيق التعاقدي.'] : ['Civil Works & Contracting', 'Civil works, repair, finishing, renovation, and contracting support coordination.'],
        ];

        foreach ($categoryMap as $needle => $values) {
            if (str_contains($content, $needle)) {
                [$category, $scope] = $values;
                break;
            }
        }

        $location = $isArabic ? 'المملكة العربية السعودية' : 'Saudi Arabia';
        $arabicLocations = [
            'Jeddah' => 'جدة',
            'Riyadh' => 'الرياض',
            'Makkah' => 'مكة',
            'Dammam' => 'الدمام',
            'Khobar' => 'الخبر',
            'Jubail' => 'الجبيل',
            'Yanbu' => 'ينبع',
            'Tabuk' => 'تبوك',
            'NEOM' => 'نيوم / منطقة تبوك',
        ];

        foreach (['Jeddah', 'Riyadh', 'Makkah', 'Dammam', 'Khobar', 'Jubail', 'Yanbu', 'Tabuk', 'NEOM'] as $city) {
            if (str_contains($content, strtolower($city))) {
                $location = $isArabic ? $arabicLocations[$city] : ($city === 'NEOM' ? 'NEOM / Tabuk Region' : $city);
                break;
            }
        }

        return compact('category', 'location', 'scope');
    };

    $fallbackProjects = collect([
        [
            'title' => 'HVAC Maintenance Support - Jeddah',
            'category' => 'HVAC / MEP',
            'location' => 'Jeddah',
            'scope' => 'AC/HVAC maintenance coordination and site response support for operational facilities.',
        ],
        [
            'title' => 'Cleaning & Housekeeping Team - Makkah',
            'category' => 'Cleaning & Housekeeping',
            'location' => 'Makkah',
            'scope' => 'Cleaning, housekeeping, and supervised site team support for hospitality and commercial environments.',
        ],
        [
            'title' => 'Manpower Supply Deployment - Riyadh',
            'category' => 'Manpower Supply',
            'location' => 'Riyadh',
            'scope' => 'Project manpower planning, workforce coordination, and supervised deployment support.',
        ],
        [
            'title' => 'Electrical Maintenance Support - Dammam',
            'category' => 'Electrical Maintenance',
            'location' => 'Dammam',
            'scope' => 'Electrical maintenance assistance, response planning, and site coordination for active facilities.',
        ],
        [
            'title' => 'Plumbing & Building Maintenance - Khobar',
            'category' => 'Plumbing & Maintenance',
            'location' => 'Khobar',
            'scope' => 'Plumbing, building maintenance, repair coordination, and facility support planning.',
        ],
        [
            'title' => 'Civil Works & Contracting Support - Jeddah',
            'category' => 'Civil Works',
            'location' => 'Jeddah',
            'scope' => 'Civil repair, finishing, renovation, and contracting support for project-led requirements.',
        ],
    ]);

    $schemaItems = $projectItems->values()->map(function ($project, int $index) use ($localizedProjectField) {
        $routeKey = $project->slug ?: $project->id;

        return [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $localizedProjectField($project, 'title') ?: 'PSFM Project Highlight',
            'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Project_Single', $routeKey), app()->getLocale()),
        ];
    })->all();

    $projectIndexSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $pageUrl . '#webpage',
                'url' => $pageUrl,
                'name' => $projectCopy['collection_name'],
                'description' => $pageDescription,
                'isPartOf' => [
                    '@id' => 'https://' . $contact['website'] . '/#website',
                ],
                'about' => [
                    '@type' => 'Service',
                    'name' => $projectCopy['about_name'],
                    'areaServed' => 'Saudi Arabia',
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => 'Premium Support Facility Management Ltd',
                    ],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => $pageUrl . '#breadcrumb',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => $projectCopy['home'],
                        'item' => \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale()),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => $projectCopy['breadcrumb'],
                        'item' => $pageUrl,
                    ],
                ],
            ],
            [
                '@type' => 'ItemList',
                '@id' => $pageUrl . '#project-highlights',
                'name' => $projectCopy['collection_name'],
                'itemListElement' => $schemaItems,
            ],
        ],
    ];
@endphp
@section('title', $projectCopy['title'])
@section('meta_title', $projectCopy['meta_title'])
@section('meta_description', $pageDescription)
@section('canonical', $pageUrl)
@push('structured-data')
    <script type="application/ld+json">{!! json_encode($projectIndexSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@push('page-styles')
    <style>
        .psfm-projects-page {
            background:
                radial-gradient(circle at 10% 10%, rgba(237, 28, 36, .08), transparent 28%),
                linear-gradient(180deg, #f7f9fc 0%, #ffffff 38%, #f7f9fc 100%);
        }

        .psfm-projects-intro {
            max-width: 940px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .psfm-projects-intro .site-title-tagline {
            letter-spacing: .18em;
        }

        .psfm-projects-intro h1 {
            max-width: 820px;
            margin-left: auto;
            margin-right: auto;
        }

        .psfm-projects-intro p {
            max-width: 760px;
            margin: 0 auto;
            color: #45546d;
            font-size: 16px;
            line-height: 1.75;
        }

        .psfm-project-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .psfm-project-card {
            display: flex;
            flex-direction: column;
            min-height: 100%;
            overflow: hidden;
            border: 1px solid rgba(8, 27, 52, .08);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(8, 27, 52, .08);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .psfm-project-card:hover {
            transform: translateY(-5px);
            border-color: rgba(237, 28, 36, .22);
            box-shadow: 0 24px 60px rgba(8, 27, 52, .14);
        }

        .psfm-project-media {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #0b1c34;
        }

        .psfm-project-media img,
        .psfm-project-media picture {
            width: 100%;
            height: 100%;
            display: block;
        }

        .psfm-project-media img {
            object-fit: cover;
            object-position: center;
            transition: transform .35s ease;
        }

        .psfm-project-card:hover .psfm-project-media img {
            transform: scale(1.06);
        }

        .psfm-project-media::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 27, 52, .05) 20%, rgba(8, 27, 52, .78) 100%);
            pointer-events: none;
        }

        .psfm-project-media-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #ed1c24;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            box-shadow: 0 14px 26px rgba(237, 28, 36, .28);
        }

        .psfm-project-media-caption {
            position: absolute;
            right: 16px;
            bottom: 16px;
            left: 16px;
            z-index: 2;
            color: #fff;
        }

        .psfm-project-media-caption span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .14);
            backdrop-filter: blur(8px);
            font-size: 12px;
            font-weight: 700;
        }

        .psfm-project-card-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 12px;
            padding: 22px;
        }

        .psfm-project-card h2 {
            margin: 0;
            color: #081b34;
            font-size: 22px;
            line-height: 1.25;
        }

        .psfm-project-card p {
            margin: 0;
            color: #4e5c74;
            line-height: 1.65;
        }

        .psfm-project-card-body p:first-of-type {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        .psfm-project-card .theme-btn {
            align-self: flex-start;
            margin-top: auto;
            padding: 12px 18px;
        }

        .psfm-project-support {
            margin-top: 44px;
            padding: 34px;
            border-radius: 26px;
            background:
                radial-gradient(circle at 92% 10%, rgba(237, 28, 36, .28), transparent 28%),
                linear-gradient(135deg, #07182f 0%, #122844 100%);
            color: #fff;
            box-shadow: 0 24px 70px rgba(8, 27, 52, .18);
        }

        .psfm-project-support h2,
        .psfm-project-support p {
            color: #fff;
        }

        .psfm-project-support p {
            max-width: 720px;
            opacity: .88;
        }

        .psfm-project-support-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }

        @media (max-width: 991px) {
            .psfm-project-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .psfm-project-grid {
                grid-template-columns: 1fr;
            }

            .psfm-project-media {
                aspect-ratio: 16 / 10;
            }

            .psfm-projects-intro {
                text-align: left;
            }

            .psfm-project-support {
                padding: 26px 20px;
            }
        }
    </style>
@endpush
@section('content')

    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper"
             style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $projectCopy['breadcrumb'] }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale()) }}"><i class="far fa-home"></i> {{ $projectCopy['home'] }}</a></li>
                    <li class="active">{{ $projectCopy['breadcrumb'] }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $projectCopy['intro'] }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ $isArabic ? 'قدرات مشاريع PSFM' : 'PSFM project capabilities' }}">
                    <span><i class="fa-solid fa-building"></i>{{ $isArabic ? 'مرافق تجارية' : 'Commercial Facilities' }}</span>
                    <span><i class="fa-solid fa-people-carry-box"></i>{{ $isArabic ? 'قوى عاملة' : 'Manpower Support' }}</span>
                    <span><i class="fa-solid fa-screwdriver-wrench"></i>{{ $isArabic ? 'صيانة ومقاولات' : 'Maintenance & Contracting' }}</span>
                </div>
            </div>
        </div>
    </div>

    <main class="psfm-projects-page py-5">
        <div class="container">
            <div class="psfm-projects-intro">
                <span class="site-title-tagline">{{ $projectCopy['tagline'] }}</span>
                <h1 class="site-title">{{ $projectCopy['heading'] }}</h1>
                <p>{{ $projectCopy['intro'] }}</p>
            </div>

            @if ($projectItems->isNotEmpty())
                <div class="psfm-project-grid">
                    @foreach ($projectItems as $item)
                        @php
                            $projectRouteKey = $item->slug ?: $item->id;
                            $projectMeta = $resolveProjectMeta($item);
                            $itemTitle = $localizedProjectField($item, 'title') ?: 'PSFM Project Highlight';
                            $itemSummary = $localizedProjectField($item, 'sort_description') ?: $projectMeta['scope'];
                            $itemUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Project_Single', $projectRouteKey), app()->getLocale());
                        @endphp
                        <article class="psfm-project-card">
                            <a class="psfm-project-media" href="{{ $itemUrl }}" aria-label="{{ $projectCopy['view_label'] }} {{ $itemTitle }}">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'project',
                                    'filename' => $item->image,
                                    'fallbackDirectory' => 'project',
                                    'fallbackFilename' => 'psfm-project-manpower-supply-deployment-riyadh.jpg',
                                    'alt' => $itemTitle . ' - ' . $projectMeta['category'] . ' project support in ' . $projectMeta['location'],
                                    'loading' => 'lazy',
                                    'class' => 'w-100',
                                    'sizes' => '(max-width: 575px) 100vw, (max-width: 991px) 50vw, 33vw',
                                ])
                                <span class="psfm-project-media-badge">{{ $projectMeta['category'] }}</span>
                                <span class="psfm-project-media-caption">
                                    <span><i class="far fa-location-dot"></i> {{ $projectMeta['location'] }}</span>
                                </span>
                            </a>
                            <div class="psfm-project-card-body">
                                <h2><a href="{{ $itemUrl }}">{{ $itemTitle }}</a></h2>
                                <p>{{ $itemSummary }}</p>
                                <p><strong>{{ $projectCopy['scope_label'] }}</strong> {{ $projectMeta['scope'] }}</p>
                                <a class="theme-btn" href="{{ $itemUrl }}">
                                    {{ $projectCopy['view_project'] }} <i class="far fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $projects->links('vendor.pagination.bootstrap-5') }}
                </div>
            @else
                <div class="psfm-project-grid">
                    @foreach ($fallbackProjects as $item)
                        <article class="psfm-project-card">
                            <a class="psfm-project-media" href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()) }}" aria-label="{{ $projectCopy['request_similar'] }} {{ $item['title'] }}" data-psfm-event="quote_click" data-psfm-cta="project_index_fallback_media_{{ $loop->iteration }}">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'project',
                                    'filename' => $item['image'] ?? 'psfm-project-manpower-supply-deployment-riyadh.jpg',
                                    'fallbackDirectory' => 'project',
                                    'fallbackFilename' => 'psfm-project-manpower-supply-deployment-riyadh.jpg',
                                    'alt' => $item['title'] . ' - PSFM capability highlight in ' . $item['location'],
                                    'loading' => 'lazy',
                                    'class' => 'w-100',
                                    'width' => 640,
                                    'height' => 640,
                                ])
                                <span class="psfm-project-media-badge">{{ $item['category'] }}</span>
                                <span class="psfm-project-media-caption">
                                    <span><i class="far fa-location-dot"></i> {{ $item['location'] }}</span>
                                </span>
                            </a>
                            <div class="psfm-project-card-body">
                                <h2><a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()) }}" data-psfm-event="quote_click" data-psfm-cta="project_index_fallback_title_{{ $loop->iteration }}">{{ $item['title'] }}</a></h2>
                                <p>{{ $item['scope'] }}</p>
                                <a class="theme-btn" href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()) }}" data-psfm-event="quote_click" data-psfm-cta="project_index_fallback_quote_{{ $loop->iteration }}">
                                    {{ $projectCopy['request_similar'] }} <i class="far fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <section class="psfm-project-support" aria-labelledby="project-support-title">
                <h2 id="project-support-title">{{ $projectCopy['support_heading'] }}</h2>
                <p>{{ $projectCopy['support_copy'] }}</p>
                <div class="psfm-project-support-actions">
                    <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale()) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="project_index_support_quote">{{ $projectCopy['request_quote'] }} <i class="far fa-arrow-right"></i></a>
                    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="project_index_support_whatsapp">{{ $projectCopy['whatsapp'] }} <i class="fab fa-whatsapp"></i></a>
                    <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn-white" data-psfm-event="call_click" data-psfm-cta="project_index_call">{{ $projectCopy['call'] }} {{ $contact['phone_display'] }} <i class="far fa-phone"></i></a>
                </div>
            </section>
        </div>
    </main>
@endsection
