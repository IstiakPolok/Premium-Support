@extends('frontend.layouts.master')

@section('title', $page['h1'])
@section('meta_title', $page['title'])
@section('meta_description', $page['description'])
@section('meta_keywords', $page['keywords'] ?? implode(', ', array_filter([
    $page['h1'] ?? null,
    $page['breadcrumb'] ?? null,
    'facility management Saudi Arabia',
    'manpower supply Saudi Arabia',
    'commercial cleaning Saudi Arabia',
    'maintenance services KSA',
    'facility services quotation Saudi Arabia',
    'PSFM',
])))
@section('og_type', 'website')
@section('canonical', $page['canonical'])

@push('page-styles')
    <style>
        .premium-product-page {
            background: #f7f9fb;
        }

        .premium-product-hero {
            padding: clamp(72px, 8vw, 112px) 0 64px;
            color: #fff;
            background:
                linear-gradient(135deg, rgba(8, 20, 38, .96), rgba(14, 35, 63, .9)),
                var(--psfm-premium-product-hero-bg);
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 767.98px) {
            .premium-product-hero {
                background: linear-gradient(135deg, rgba(8, 20, 38, .98), rgba(14, 35, 63, .94));
            }
        }

        .premium-product-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(300px, .8fr);
            gap: 28px;
            align-items: stretch;
        }

        .premium-product-kicker {
            display: inline-flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 16px;
            color: #ffc857;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            font-size: 13px;
        }

        .premium-product-hero h1 {
            max-width: 820px;
            margin-bottom: 18px;
            color: #fff;
            font-size: clamp(2.25rem, 4vw, 4rem);
            line-height: 1.04;
        }

        .premium-product-hero p {
            max-width: 760px;
            color: rgba(255, 255, 255, .84);
            font-size: 1.08rem;
            line-height: 1.75;
        }

        .premium-product-panel,
        .premium-product-card,
        .premium-product-section {
            border: 1px solid rgba(15, 23, 42, .08);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
        }

        .premium-product-panel {
            padding: 24px;
            color: #102033;
            background: rgba(255, 255, 255, .94);
        }

        .premium-product-panel h2 {
            margin-bottom: 12px;
            font-size: 1.35rem;
        }

        .premium-product-panel ul {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .premium-product-panel li {
            display: flex;
            gap: 10px;
            color: #516070;
        }

        .premium-product-panel i {
            margin-top: 4px;
            color: #d71920;
        }

        .premium-product-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .premium-product-body {
            padding: 70px 0;
        }

        .premium-product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .premium-product-card {
            padding: 24px;
        }

        .premium-product-card h3 {
            margin-bottom: 10px;
            color: #102033;
        }

        .premium-product-card p {
            color: #5c6875;
            line-height: 1.65;
        }

        .premium-product-section {
            padding: 30px;
            margin-top: 18px;
        }

        .premium-product-section h2 {
            margin-bottom: 10px;
        }

        .premium-product-faq {
            display: grid;
            gap: 14px;
            margin-top: 22px;
        }

        .premium-product-faq article {
            padding: 18px;
            border-radius: 12px;
            background: #f8fafc;
        }

        .premium-product-faq h3 {
            margin-bottom: 8px;
            font-size: 1.05rem;
        }

        @media (max-width: 991px) {
            .premium-product-layout,
            .premium-product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('structured-data')
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $page['h1'],
            'description' => $page['description'],
            'url' => $page['canonical'],
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => $websiteInfo->website_name ?? 'Premium Support Facility Management Ltd',
                'url' => route('home_Index'),
            ],
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('site.navigation.home'), 'item' => route('home_Index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $page['breadcrumb'] ?? $page['h1'], 'item' => $page['breadcrumb_url'] ?? $page['canonical']],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $page['h1'], 'item' => $page['canonical']],
            ],
        ];
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($page['faqs'] ?? [])->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if (!empty($page['faqs']))
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
    @php
        $isArabicPremiumPage = app()->getLocale() === 'ar';
        $reviewPanelItems = $page['review_panel_items'] ?? ($isArabicPremiumPage
            ? [
                'المدينة ونوع المنشأة وسهولة الدخول وجدول التشغيل.',
                'نطاق الخدمة ومستوى القوى العاملة والمتطلبات الفنية واحتياج الإشراف.',
                'افتراضات عرض السعر والمرفقات والجدول الزمني وبيانات المتابعة.',
            ]
            : [
                'City, facility type, access, and operating schedule.',
                'Service scope, manpower level, technical requirement, and supervision need.',
                'Quotation assumptions, attachments, timeline, and follow-up contact.',
            ]);
    @endphp
    <main class="premium-product-page">
    <section class="premium-product-hero" style="--psfm-premium-product-hero-bg: url('{{ \App\Support\PsfmMedia::websiteHeroImage() }}')">
            <div class="container">
                <div class="premium-product-layout">
                    <div>
                        <span class="premium-product-kicker">
                            <i class="fa-solid fa-building-shield"></i>{{ $page['kicker'] }}
                        </span>
                        <h1>{{ $page['h1'] }}</h1>
                        <p>{{ $page['lead'] }}</p>
                        <div class="premium-product-actions">
                            <a href="{{ $page['primary_cta_url'] }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="premium_product_primary">
                                {{ $page['primary_cta'] }} <i class="far fa-arrow-right"></i>
                            </a>
                            <a href="{{ $page['secondary_cta_url'] }}" class="theme-btn theme-btn-white" data-psfm-event="service_link_click" data-psfm-cta="premium_product_secondary">
                                {{ $page['secondary_cta'] }} <i class="far fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <aside class="premium-product-panel" aria-label="PSFM request checklist">
                        <h2>{{ $page['review_panel_title'] ?? ($isArabicPremiumPage ? 'ما الذي تراجعه PSFM أولاً' : 'What PSFM reviews first') }}</h2>
                        <ul>
                            @foreach ($reviewPanelItems as $reviewPanelItem)
                                <li><i class="fa-solid fa-circle-check"></i><span>{{ $reviewPanelItem }}</span></li>
                            @endforeach
                        </ul>
                    </aside>
                </div>
            </div>
        </section>

        <section class="premium-product-body">
            <div class="container">
                <div class="premium-product-grid">
                    @foreach ($page['cards'] as $card)
                        <article class="premium-product-card">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['body'] }}</p>
                        </article>
                    @endforeach
                </div>

                @foreach ($page['sections'] as $section)
                    <article class="premium-product-section">
                        <h2>{{ $section['title'] }}</h2>
                        <p>{{ $section['body'] }}</p>
                    </article>
                @endforeach

                @if (!empty($page['faqs']))
                    <section class="premium-product-section">
                        <h2>{{ $page['faq_title'] ?? ($isArabicPremiumPage ? 'أسئلة قبل طلب الدعم' : 'Questions before requesting support') }}</h2>
                        <div class="premium-product-faq">
                            @foreach ($page['faqs'] as $faq)
                                <article>
                                    <h3>{{ $faq['question'] }}</h3>
                                    <p>{{ $faq['answer'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </section>
    </main>
@endsection
