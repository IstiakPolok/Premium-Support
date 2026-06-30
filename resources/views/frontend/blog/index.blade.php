@extends('frontend.layouts.master')
@section('title', app()->getLocale() === 'ar' ? 'المدونة' : $pageName)
@section('meta_title', app()->getLocale() === 'ar' ? 'رؤى إدارة المرافق والقوى العاملة في السعودية | مدونة PSFM' : 'Facility Management & Manpower Insights Saudi Arabia | PSFM')
@section('meta_description', app()->getLocale() === 'ar' ? 'اقرأ رؤى وتحديثات PSFM حول إدارة المرافق وتوريد القوى العاملة والتنظيف والدعم الفني في المملكة العربية السعودية.' : 'Read PSFM insights, service updates, and industry-focused articles related to facility management, manpower support, and technical operations in Saudi Arabia.')
@section('meta_keywords', app()->getLocale() === 'ar'
    ? 'مدونة إدارة مرافق السعودية, توريد قوى عاملة السعودية, تنظيف تجاري جدة, صيانة مباني السعودية, صيانة HVAC السعودية, نصائح مشتريات إدارة المرافق'
    : 'facility management blog Saudi Arabia, manpower supply Saudi Arabia, cleaning services Jeddah, building maintenance KSA, HVAC maintenance Saudi Arabia, facility procurement guides')
@section('canonical', route('frontend_Blog_Index'))
@push('structured-data')
    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home_Index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('frontend_Blog_Index')],
            ],
        ];
        $blogListSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'PSFM Facility Management and Manpower Insights',
            'itemListElement' => $blogs->getCollection()->values()->map(fn($blog, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $blog->localized('title'),
                'url' => $blog->publicUrl(app()->getLocale()),
            ])->all(),
        ];
        $blogIndexFaqs = app()->getLocale() === 'ar'
            ? [
                ['question' => 'ما نوع المقالات التي تنشرها مدونة PSFM؟', 'answer' => 'تنشر PSFM رؤى عملية حول إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة الفنية ودعم المواقع التجارية والصناعية في السعودية.'],
                ['question' => 'هل توجد موضوعات مخصصة لعملاء جدة؟', 'answer' => 'نعم، تركز PSFM على موضوعات مرتبطة بجدة لأن المقر الرئيسي للشركة يقع في جدة ولأنها سوق رئيسي لخدمات إدارة المرافق والقوى العاملة والصيانة.'],
                ['question' => 'هل يمكنني استخدام المقالات لتحديد نطاق الخدمة؟', 'answer' => 'نعم، تساعد المقالات العملاء على فهم متطلبات النطاق والتشغيل والسلامة والتوريد، ثم يمكن طلب عرض سعر من فريق PSFM بناءً على تفاصيل الموقع.'],
            ]
            : [
                ['question' => 'What topics does the PSFM blog cover?', 'answer' => 'The PSFM blog covers practical insights on facility management, manpower supply, cleaning, technical maintenance, and site support for Saudi commercial and industrial clients.'],
                ['question' => 'Will there be Jeddah-focused service content?', 'answer' => 'Yes. Jeddah receives priority because PSFM is headquartered in Jeddah and the city is a primary market for facility management, manpower, cleaning, and maintenance support.'],
                ['question' => 'Can the blog help clients prepare a service enquiry?', 'answer' => 'Yes. The articles help clients understand scope, operations, safety, manpower, and service planning before requesting a quotation from the PSFM team.'],
            ];
        $blogFaqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($blogIndexFaqs)->map(fn ($faq) => [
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
    <script type="application/ld+json">{!! json_encode($blogListSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($blogFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@push('page-styles')
    <style>
        .psfm-blog-grid {
            row-gap: 22px;
        }

        .psfm-blog-area {
            padding-top: clamp(48px, 6vw, 82px) !important;
        }

        .psfm-blog-area .site-title-tagline {
            color: #c9151d !important;
        }

        .psfm-blog-quick-paths {
            margin: 0 0 clamp(28px, 4vw, 44px);
        }

        .psfm-blog-quick-card {
            display: flex;
            height: 100%;
            gap: 14px;
            padding: 18px;
            border: 1px solid rgba(9, 21, 38, 0.08);
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 14px 34px rgba(9, 21, 38, 0.07);
            color: #102038;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .psfm-blog-quick-card:hover {
            color: #102038;
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(9, 21, 38, 0.1);
        }

        .psfm-blog-quick-card span {
            display: inline-flex;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(226, 31, 38, 0.08);
            color: #e21f26;
        }

        .psfm-blog-quick-card h2,
        .psfm-blog-quick-card h3 {
            margin-bottom: 6px;
            font-size: 1rem;
            line-height: 1.25;
            color: #102038;
        }

        .psfm-blog-quick-card p {
            margin-bottom: 0;
            color: #5b6778;
            font-size: 0.92rem;
            line-height: 1.55;
        }

        .psfm-blog-grid > [class*="col-"] {
            display: flex;
        }

        .psfm-blog-card {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            overflow: hidden;
            border: 1px solid rgba(9, 21, 38, 0.08);
            border-radius: 24px;
            box-shadow: 0 18px 44px rgba(9, 21, 38, 0.08);
            background: #fff;
        }

        .psfm-blog-card .blog-item-img {
            aspect-ratio: 16 / 8.8 !important;
            max-height: 190px;
            min-height: 0;
            padding: 5px;
            background: linear-gradient(135deg, rgba(9, 21, 38, 0.08), rgba(226, 31, 38, 0.08));
            overflow: hidden;
        }

        .psfm-blog-card .blog-item-img picture,
        .psfm-blog-card .blog-item-img img {
            display: block;
            width: 100%;
            height: 100%;
        }

        .psfm-blog-card .blog-item-img picture {
            overflow: hidden;
            border-radius: 16px;
            background: #eef3f9;
        }

        .psfm-blog-card .blog-item-img img {
            border-radius: 16px;
            object-fit: cover;
            object-position: center;
            transition: transform 0.35s ease;
        }

        .psfm-blog-card:hover .blog-item-img img {
            transform: scale(1.035);
        }

        .psfm-blog-card .blog-item-info {
            display: flex;
            flex: 1 1 auto;
            flex-direction: column;
            min-width: 0;
            padding: 20px;
        }

        .psfm-blog-category-pill {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 7px;
            margin-bottom: 12px;
            padding: 7px 12px;
            border: 1px solid rgba(226, 31, 38, 0.16);
            border-radius: 999px;
            background: rgba(226, 31, 38, 0.08);
            color: #b9161c;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.01em;
        }

        .psfm-blog-card .blog-title {
            line-height: 1.32;
            margin-bottom: 8px;
        }

        .psfm-blog-card .blog-title a {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .psfm-blog-card .blog-text {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            min-height: 0;
            margin-bottom: 14px;
        }

        @media (max-width: 575px) {
            .psfm-blog-grid {
                row-gap: 18px;
            }

            .psfm-blog-card .blog-item-img {
                aspect-ratio: 16 / 9 !important;
                max-height: 180px;
            }
        }

        .psfm-blog-card .theme-btn {
            align-self: flex-start;
            margin-top: auto;
        }

        .psfm-blog-card-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: auto;
        }

        .psfm-blog-card-actions .theme-btn {
            margin-top: 0;
        }

        .psfm-blog-card-actions .blog-quote-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #102038;
            font-size: 0.9rem;
            font-weight: 800;
        }

        .psfm-blog-card-actions .blog-quote-link:hover {
            color: #c9151b;
        }

        .psfm-blog-support {
            margin-top: clamp(26px, 4vw, 40px);
            padding: 34px;
            border: 1px solid rgba(9, 21, 38, 0.08);
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(9, 21, 38, 0.04), rgba(226, 31, 38, 0.05));
        }

        .psfm-blog-support-card {
            display: block;
            height: 100%;
            padding: 22px;
            border: 1px solid rgba(9, 21, 38, 0.08);
            border-radius: 18px;
            background: #fff;
            color: #102038;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .psfm-blog-support-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 34px rgba(9, 21, 38, 0.1);
        }

        .psfm-blog-support-card span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            margin-bottom: 14px;
            border-radius: 50%;
            background: rgba(226, 31, 38, 0.1);
            color: #e21f26;
        }

        .psfm-blog-support-card h2,
        .psfm-blog-support-card h3 {
            margin-bottom: 10px;
            font-size: 1.08rem;
            color: #102038;
        }

        .psfm-blog-support-card p {
            margin-bottom: 0;
            color: #5b6778;
        }

        .psfm-blog-empty-state {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(240px, 0.85fr);
            gap: 24px;
            align-items: center;
            width: 100%;
            margin: 6px 0 clamp(28px, 4vw, 42px);
            padding: clamp(24px, 4vw, 38px);
            border: 1px solid rgba(9, 21, 38, 0.08);
            border-radius: 24px;
            background:
                linear-gradient(135deg, rgba(9, 21, 38, 0.94), rgba(16, 32, 56, 0.88)),
                url("{{ \App\Support\PsfmMedia::websiteHeroImage() }}");
            background-size: cover;
            background-position: center;
            color: #ffffff;
            overflow: hidden;
        }

        .psfm-blog-empty-state h2 {
            margin-bottom: 10px;
            color: #ffffff;
            font-size: clamp(1.35rem, 2.3vw, 2rem);
            line-height: 1.2;
        }

        .psfm-blog-empty-state p {
            margin-bottom: 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.7;
        }

        .psfm-blog-empty-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
        }

        .psfm-blog-empty-actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 11px 16px;
            border-radius: 999px;
            background: #ffffff;
            color: #102038;
            font-weight: 900;
            line-height: 1.2;
            text-align: center;
        }

        .psfm-blog-empty-actions a:first-child {
            background: #e21f26;
            color: #ffffff;
        }

        html[dir="rtl"] .psfm-blog-empty-actions {
            justify-content: flex-start;
        }

        @media (max-width: 575.98px) {
            .psfm-blog-card {
                border-radius: 20px;
            }

            .psfm-blog-card .blog-item-img {
                aspect-ratio: 16 / 9;
                max-height: 176px;
            }

            .psfm-blog-card .blog-item-info {
                padding: 18px;
            }

            .psfm-blog-quick-card {
                padding: 16px;
            }

            .psfm-blog-support {
                padding: 24px 18px;
            }

            .psfm-blog-empty-state {
                grid-template-columns: 1fr;
                border-radius: 20px;
            }

            .psfm-blog-empty-actions {
                display: grid;
                grid-template-columns: 1fr;
                justify-content: stretch;
            }
        }
    </style>
@endpush
@section('content')
    @php
        $locale = app()->getLocale();
        $isArabic = app()->getLocale() === 'ar';
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $jeddahGuideLinks = $isArabic
            ? [
                ['title' => 'دليل إدارة المرافق في جدة', 'summary' => 'نقاط عملية للشركات التي تحتاج إلى تشغيل موثوق ودعم محلي من PSFM في جدة.', 'icon' => 'fa-building-circle-check', 'route' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah'))],
                ['title' => 'توريد القوى العاملة في جدة', 'summary' => 'كيفية تحديد الأدوار والعدد والمدة قبل طلب عرض سعر لتوريد القوى العاملة.', 'icon' => 'fa-users-gear', 'route' => $localizedUrl(route('frontend_Locations_Single', 'manpower-supply-company-jeddah'))],
                ['title' => 'التنظيف التجاري في جدة', 'summary' => 'إرشادات لاختيار نطاق تنظيف مناسب للمكاتب والفنادق والمجمعات والمرافق التجارية.', 'icon' => 'fa-broom', 'route' => $localizedUrl(route('frontend_Locations_Single', 'commercial-cleaning-services-jeddah'))],
                ['title' => 'صيانة المباني وMEP', 'summary' => 'نقاط مراجعة للتكييف والكهرباء والسباكة والصيانة التصحيحية قبل اعتماد نطاق العمل.', 'icon' => 'fa-screwdriver-wrench', 'route' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services'))],
                ['title' => 'إدارة المرافق المتكاملة', 'summary' => 'ربط الخدمات الصلبة والناعمة والقوى العاملة والتنظيف ضمن مسار تشغيل واحد قابل للمراجعة.', 'icon' => 'fa-layer-group', 'route' => $localizedUrl(route('frontend_Service_Single', 'facilities-management'))],
                ['title' => 'طلب عرض سعر واضح', 'summary' => 'حدد المدينة ونوع المنشأة والعدد والمدة والجدول حتى يستلم فريق PSFM طلباً قابلاً للتسعير.', 'icon' => 'fa-file-signature', 'route' => $localizedUrl(route('frontend_Contact_Index'))],
            ]
            : [
                ['title' => 'Jeddah Facility Management Guide', 'summary' => 'Practical points for businesses that need reliable operations and local PSFM support in Jeddah.', 'icon' => 'fa-building-circle-check', 'route' => $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah'))],
                ['title' => 'Manpower Supply in Jeddah', 'summary' => 'How to define roles, quantity, schedule, and contract duration before requesting manpower support.', 'icon' => 'fa-users-gear', 'route' => $localizedUrl(route('frontend_Locations_Single', 'manpower-supply-company-jeddah'))],
                ['title' => 'Commercial Cleaning in Jeddah', 'summary' => 'Guidance for choosing the right cleaning scope for offices, hotels, compounds, and commercial facilities.', 'icon' => 'fa-broom', 'route' => $localizedUrl(route('frontend_Locations_Single', 'commercial-cleaning-services-jeddah'))],
                ['title' => 'Building Maintenance and MEP', 'summary' => 'Checklist points for HVAC, electrical, plumbing, and corrective maintenance before approving a scope.', 'icon' => 'fa-screwdriver-wrench', 'route' => $localizedUrl(route('frontend_Service_Single', 'maintenance-operation-services'))],
                ['title' => 'Integrated Facility Support', 'summary' => 'Connect hard FM, soft FM, manpower, and cleaning requirements through one reviewable operating path.', 'icon' => 'fa-layer-group', 'route' => $localizedUrl(route('frontend_Service_Single', 'facilities-management'))],
                ['title' => 'Prepare a Clear Quotation Request', 'summary' => 'Share the city, facility type, headcount, duration, and schedule so PSFM can review a quote-ready enquiry.', 'icon' => 'fa-file-signature', 'route' => $localizedUrl(route('frontend_Contact_Index'))],
            ];
        $blogIndexFaqs = $blogIndexFaqs ?? ($isArabic
            ? [
                ['question' => 'ما نوع المقالات التي تنشرها مدونة PSFM؟', 'answer' => 'تنشر PSFM رؤى عملية حول إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة الفنية ودعم المواقع التجارية والصناعية في السعودية.'],
                ['question' => 'هل توجد موضوعات مخصصة لعملاء جدة؟', 'answer' => 'نعم، تركز PSFM على موضوعات مرتبطة بجدة لأن المقر الرئيسي للشركة يقع في جدة ولأنها سوق رئيسي لخدمات إدارة المرافق والقوى العاملة والصيانة.'],
                ['question' => 'هل يمكنني استخدام المقالات لتحديد نطاق الخدمة؟', 'answer' => 'نعم، تساعد المقالات العملاء على فهم متطلبات النطاق والتشغيل والسلامة والتوريد، ثم يمكن طلب عرض سعر من فريق PSFM بناءً على تفاصيل الموقع.'],
            ]
            : [
                ['question' => 'What topics does the PSFM blog cover?', 'answer' => 'The PSFM blog covers practical insights on facility management, manpower supply, cleaning, technical maintenance, and site support for Saudi commercial and industrial clients.'],
                ['question' => 'Will there be Jeddah-focused service content?', 'answer' => 'Yes. Jeddah receives priority because PSFM is headquartered in Jeddah and the city is a primary market for facility management, manpower, cleaning, and maintenance support.'],
                ['question' => 'Can the blog help clients prepare a service enquiry?', 'answer' => 'Yes. The articles help clients understand scope, operations, safety, manpower, and service planning before requesting a quotation from the PSFM team.'],
            ]);
        $blogQuickPaths = $isArabic
            ? [
                ['title' => 'راجع نطاق الخدمات', 'summary' => 'ابدأ من خطوط خدمات PSFM لاختيار إدارة المرافق أو القوى العاملة أو التنظيف أو الصيانة.', 'icon' => 'fa-layer-group', 'route' => $localizedUrl(route('frontend_Service_Index'))],
                ['title' => 'جهز طلب عرض سعر', 'summary' => 'أرسل المدينة ونوع الموقع والعدد والمدة والجدول ليصل الطلب إلى فريق المبيعات بشكل واضح.', 'icon' => 'fa-file-signature', 'route' => $localizedUrl(route('frontend_Rfq_Index'))],
                ['title' => 'تحدث مع الفريق', 'summary' => 'للاستفسارات العاجلة أو نطاق العمل غير المكتمل، تواصل مع PSFM مباشرة.', 'icon' => 'fa-headset', 'route' => $localizedUrl(route('frontend_Contact_Index'))],
            ]
            : [
                ['title' => 'Review Service Scope', 'summary' => 'Start with PSFM service lines to choose facility management, manpower, cleaning, or maintenance support.', 'icon' => 'fa-layer-group', 'route' => $localizedUrl(route('frontend_Service_Index'))],
                ['title' => 'Prepare an RFQ', 'summary' => 'Share city, site type, headcount, duration, and schedule so the sales team receives a quote-ready request.', 'icon' => 'fa-file-signature', 'route' => $localizedUrl(route('frontend_Rfq_Index'))],
                ['title' => 'Speak With PSFM', 'summary' => 'For urgent enquiries or incomplete scopes, contact PSFM directly and our team will guide the next step.', 'icon' => 'fa-headset', 'route' => $localizedUrl(route('frontend_Contact_Index'))],
            ];
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper"
             style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h1 class="breadcrumb-title">{{ $isArabic ? 'الرؤى والتحديثات' : 'Insights & Updates' }}</h1>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ $isArabic ? 'الرئيسية' : 'Home' }}</a></li>
                    <li class="active">{{ $isArabic ? 'المدونة' : 'Blog' }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">
                    {{ $isArabic
                        ? 'رؤى عملية تساعد عملاء جدة والسعودية على تخطيط إدارة المرافق والقوى العاملة والتنظيف والصيانة بثقة.'
                        : 'Practical insights for Jeddah and Saudi clients planning facility management, manpower, cleaning, and maintenance support.' }}
                </p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ $isArabic ? 'محاور مدونة PSFM' : 'PSFM blog focus areas' }}">
                    <span><i class="fa-solid fa-location-dot"></i>{{ $isArabic ? 'تركيز جدة' : 'Jeddah Focus' }}</span>
                    <span><i class="fa-solid fa-shield-halved"></i>{{ $isArabic ? 'الجودة والسلامة' : 'Quality & Safety' }}</span>
                    <span><i class="fa-solid fa-people-group"></i>{{ $isArabic ? 'دعم تشغيلي' : 'Operational Support' }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}


    <div class="blog-area pt-120 psfm-blog-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="site-heading text-center">
                        <span class="site-title-tagline">{{ $isArabic ? 'الرؤى والتحديثات' : 'Insights & Updates' }}</span>
                        <h2 class="site-title">
                            {!! $isArabic ? 'رؤى تشغيلية و<span>تحديثات الخدمات</span>' : 'Operational Insights & <span>Service Updates</span>' !!}
                        </h2>
                        <p>{{ $isArabic ? 'اقرأ مقالات وملاحظات عملية وتحديثات مرتبطة بإدارة المرافق ودعم القوى العاملة والعمليات الفنية.' : 'Read articles, service notes, and practical updates related to facility management, manpower support, and technical operations.' }}</p>
                    </div>
                </div>
            </div>
            <div class="row g-4 psfm-blog-quick-paths" aria-label="{{ $isArabic ? 'مسارات سريعة قبل قراءة المقالات' : 'Quick paths before reading articles' }}">
                @foreach ($blogQuickPaths as $path)
                    <div class="col-md-4">
                        <a class="psfm-blog-quick-card" href="{{ $path['route'] }}">
                            <span><i class="fa-solid {{ $path['icon'] }}" aria-hidden="true"></i></span>
                            <div>
                                <h2>{{ $path['title'] }}</h2>
                                <p>{{ $path['summary'] }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="row psfm-blog-grid">
                @foreach ($blogs as $item)
                    @php
                        $itemTitle = $item->localized('title');
                        $itemUrl = $item->publicUrl($locale);
                        $itemImageAlt = $item->localizedImageAlt($locale) ?: $itemTitle;
                        $itemSummary = \App\Support\PublicBlogContent::publicSummary($item->localized('sort_description'));
                        $itemTitleLower = \Illuminate\Support\Str::lower($itemTitle);
                        $categoryLabel = $isArabic ? 'إدارة المرافق' : 'Facility Management';
                        if (\Illuminate\Support\Str::contains($itemTitleLower, ['manpower', 'workforce', 'labor', 'labour', 'عمال', 'قوى'])) {
                            $categoryLabel = $isArabic ? 'توريد القوى العاملة' : 'Manpower Supply';
                        } elseif (\Illuminate\Support\Str::contains($itemTitleLower, ['clean', 'housekeeping', 'تنظيف', 'تدبير'])) {
                            $categoryLabel = $isArabic ? 'تنظيف وتدبير' : 'Cleaning & Housekeeping';
                        } elseif (\Illuminate\Support\Str::contains($itemTitleLower, ['maintenance', 'hvac', 'mep', 'صيانة', 'تكييف'])) {
                            $categoryLabel = $isArabic ? 'صيانة وMEP' : 'Maintenance / MEP';
                        } elseif (\Illuminate\Support\Str::contains($itemTitleLower, ['jeddah', 'جدة'])) {
                            $categoryLabel = $isArabic ? 'تركيز جدة' : 'Jeddah Focus';
                        }
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item psfm-blog-card">
                            <div class="blog-item-img">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'blog',
                                    'filename' => $item->image,
                                    'fallbackDirectory' => 'blog',
                                    'fallbackFilename' => 'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg',
                                    'alt' => $itemImageAlt,
                                    'loading' => 'lazy',
                                    'class' => 'w-100',
                                    'width' => 640,
                                    'height' => 480,
                                    'sizes' => '(max-width: 575px) calc(100vw - 40px), (max-width: 991px) 50vw, 33vw',
                                ])
                            </div>
                            <div class="blog-item-info">
                                <span class="psfm-blog-category-pill">
                                    <i class="fa-solid fa-layer-group" aria-hidden="true"></i>{{ $categoryLabel }}
                                </span>
                                <div class="blog-item-meta">
                                    <ul>
                                        <li>
                                            <a href="{{ $itemUrl }}">
                                                <i class="far fa-user-circle"></i> {{ $isArabic ? 'الإدارة' : 'Admin' }}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $itemUrl }}">
                                                <i class="far fa-calendar-alt"></i>
                                                {{ $item->created_at->format('d F Y') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <h2 class="blog-title">
                                    <a href="{{ $itemUrl }}">{{ $itemTitle }}</a>
                                </h2>

                                <p class="blog-text">{{ $itemSummary }}</p>
                                <div class="psfm-blog-card-actions">
                                    <a class="theme-btn" href="{{ $itemUrl }}">
                                        {{ $isArabic ? 'اقرأ المقال' : 'Read the Article' }}
                                        <i class="far fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                    <a class="blog-quote-link" href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" data-psfm-event="quote_click" data-psfm-cta="blog_index_card_quote">
                                        {{ $isArabic ? 'طلب عرض سعر' : 'Request quote' }}
                                        <i class="far fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($blogs->isEmpty())
                <section class="psfm-blog-empty-state" aria-labelledby="psfm-blog-empty-heading">
                    <div>
                        <h2 id="psfm-blog-empty-heading">
                            {{ $isArabic ? 'رؤى PSFM قيد المراجعة التحريرية' : 'PSFM Insights Are Under Editorial Review' }}
                        </h2>
                        <p>
                            {{ $isArabic
                                ? 'لا توجد مقالات منشورة حالياً في قاعدة البيانات المحلية. يمكن للعملاء متابعة نطاق الخدمات أو إرسال طلب عرض سعر بينما يراجع فريق PSFM محتوى المدونة قبل النشر.'
                                : 'No published articles are available in the current local database. Clients can continue to service scope or submit a quotation request while PSFM reviews blog content before publication.' }}
                        </p>
                    </div>
                    <div class="psfm-blog-empty-actions">
                        <a href="{{ $localizedUrl(route('frontend_Service_Index')) }}">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                            {{ $isArabic ? 'استعرض الخدمات' : 'Review Services' }}
                        </a>
                        <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}">
                            <i class="fa-solid fa-headset" aria-hidden="true"></i>
                            {{ $isArabic ? 'تواصل مع PSFM' : 'Contact PSFM' }}
                        </a>
                    </div>
                </section>
            @endif

            {{ $blogs->links('vendor.pagination.bootstrap-5') }}

            <section class="psfm-blog-support" aria-labelledby="psfm-jeddah-guides">
                <div class="site-heading text-center mb-4">
                    <span class="site-title-tagline">{{ $isArabic ? 'تركيز جدة' : 'Jeddah Focus' }}</span>
                    <h2 id="psfm-jeddah-guides" class="site-title">
                        {{ $isArabic ? 'أدلة خدمية مفيدة لعملاء جدة' : 'Helpful Service Guides for Jeddah Clients' }}
                    </h2>
                    <p>{{ $isArabic ? 'روابط مختارة تساعد العملاء في جدة على مراجعة نطاق إدارة المرافق والقوى العاملة والتنظيف قبل التواصل مع PSFM.' : 'Selected links to help Jeddah clients review facility management, manpower, and cleaning requirements before contacting PSFM.' }}</p>
                </div>
                <div class="row g-4">
                    @foreach ($jeddahGuideLinks as $guide)
                        <div class="col-md-4">
                            <a href="{{ $guide['route'] }}" class="psfm-blog-support-card">
                                <span><i class="fa-solid {{ $guide['icon'] }}"></i></span>
                                <h3>{{ $guide['title'] }}</h3>
                                <p>{{ $guide['summary'] }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="row g-4 mt-2">
                    @foreach ($blogIndexFaqs as $faq)
                        <div class="col-md-4">
                            <article class="psfm-blog-support-card">
                                <span><i class="fa-solid fa-circle-question"></i></span>
                                <h3>{{ $faq['question'] }}</h3>
                                <p>{{ $faq['answer'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
