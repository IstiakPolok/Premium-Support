@extends('frontend.layouts.master')
@php
    $isArabic = app()->getLocale() === 'ar';
    $clientsCopy = $isArabic ? [
        'title' => 'تعرض المشاريع والخدمات',
        'meta_title' => 'تعرض المشاريع والخدمات في السعودية | PSFM',
        'meta_description' => 'استعرض نماذج آمنة من تعرض خدمات PSFM في إدارة المرافق والقوى العاملة والدعم التشغيلي في السعودية دون ادعاءات شراكة غير موثقة.',
        'breadcrumb' => 'تعرض المشاريع والخدمات',
        'home' => 'الرئيسية',
        'tagline' => 'تعرض المشاريع والخدمات',
        'heading_before' => 'نماذج مختارة من ',
        'heading_highlight' => 'تقديم خدمات PSFM',
        'intro' => 'تعرض PSFM نماذج مختارة من نطاق الخدمات دون أي ادعاء شراكة أو عميل غير موثق. المراجع متاحة عند الطلب.',
        'logo_alt' => 'تعرض خدمة أو مشروع مرتبط بتقديم خدمات PSFM',
        'notice' => 'المراجع متاحة عند الطلب.',
    ] : [
        'title' => 'Selected Project & Service Exposure',
        'meta_title' => 'Selected Project & Service Exposure in Saudi Arabia | PSFM',
        'meta_description' => 'View selected PSFM project and service exposure for facility management, manpower coordination, and operational support in Saudi Arabia.',
        'breadcrumb' => 'Selected Project & Service Exposure',
        'home' => 'Home',
        'tagline' => 'Project & Service Exposure',
        'heading_before' => 'Selected Exposure for ',
        'heading_highlight' => 'PSFM Service Delivery',
        'intro' => 'PSFM presents selected service and project exposure without implying unverified client, store, or partnership claims. References available upon request.',
        'logo_alt' => 'Project or service exposure associated with PSFM service delivery',
        'notice' => 'References available upon request.',
    ];
    $exposureCards = $isArabic ? [
        ['icon' => 'fa-building-shield', 'title' => 'إدارة المرافق', 'body' => 'تنسيق تشغيل المواقع، دعم فرق الإدارة، ومتابعة جودة الخدمة.'],
        ['icon' => 'fa-users-gear', 'title' => 'توريد العمالة', 'body' => 'تخطيط العدد، الورديات، الإشراف، ومراجعة التجهيز قبل النشر.'],
        ['icon' => 'fa-hotel', 'title' => 'التدبير المنزلي', 'body' => 'روتين مظهر ونظافة للفنادق والمكاتب والمجمعات والمساحات المشتركة.'],
        ['icon' => 'fa-broom', 'title' => 'خدمات التنظيف', 'body' => 'تنظيف يومي وعميق وتنظيف مواقع مع نقاط تحقق ومتابعة جودة.'],
    ] : [
        ['icon' => 'fa-building-shield', 'title' => 'Facility Management', 'body' => 'Site operations coordination, management support, and service quality follow-up.'],
        ['icon' => 'fa-users-gear', 'title' => 'Manpower Supply', 'body' => 'Headcount planning, shift coverage, supervision, and deployment review.'],
        ['icon' => 'fa-hotel', 'title' => 'Housekeeping', 'body' => 'Presentation-focused routines for hotels, offices, compounds, and shared areas.'],
        ['icon' => 'fa-broom', 'title' => 'Cleaning Services', 'body' => 'Daily, deep, and site cleaning supported by practical quality checkpoints.'],
    ];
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
@section('title', $clientsCopy['title'])
@section('meta_title', $clientsCopy['meta_title'])
@section('meta_description', $clientsCopy['meta_description'])
@section('meta_keywords', $isArabic
    ? 'تعرض خدمات PSFM, مشاريع إدارة مرافق السعودية, دعم قوى عاملة السعودية, خدمات تنظيف السعودية, مراجع متاحة عند الطلب'
    : 'PSFM service exposure, facility management project exposure Saudi Arabia, manpower support Saudi Arabia, cleaning service exposure KSA, references available on request')
@section('canonical', route('frontend_clients_Index'))
@push('page-styles')
    <style>
        .client-exposure-page-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .client-exposure-page-card {
            min-height: 188px;
            padding: 22px;
            border: 1px solid rgba(7, 23, 44, 0.08);
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 16px 42px rgba(7, 23, 44, 0.07);
            display: grid;
            align-content: start;
            gap: 10px;
        }

        .client-exposure-page-card i {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            color: #ed1c24;
            background: rgba(237, 28, 36, 0.08);
        }

        .client-exposure-page-card strong {
            color: #102033;
            font-size: 1rem;
            line-height: 1.25;
        }

        .client-exposure-page-card p {
            margin: 0;
            color: #5d6a7c;
            line-height: 1.65;
        }

        .client-logo-page-card {
            min-height: 148px;
            place-items: center;
            text-align: center;
        }

        .client-logo-page-card img {
            width: min(180px, 100%);
            height: 82px;
            object-fit: contain;
            filter: saturate(0.95);
        }

        @media (max-width: 991.98px) {
            .client-exposure-page-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .client-exposure-page-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
@section('content')

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $clientsCopy['breadcrumb'] }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale()) }}"><i class="far fa-home"></i> {{ $clientsCopy['home'] }}</a></li>
                    <li class="active">{{ $clientsCopy['breadcrumb'] }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <div class="partner-area pt-70 pb-70">
        <div class="container">
            <div class="site-heading text-center mb-5">
                <span class="site-title-tagline">{{ $clientsCopy['tagline'] }}</span>
                <h1 class="site-title">{{ $clientsCopy['heading_before'] }}<span>{{ $clientsCopy['heading_highlight'] }}</span></h1>
                <p>{{ $clientsCopy['intro'] }}</p>
                <p class="client-exposure-notice">{{ $clientsCopy['notice'] }}</p>
            </div>
            @if ($clients->whereNotNull('logo_url')->isNotEmpty())
                <div class="client-exposure-page-grid" role="list">
                    @foreach ($clients->whereNotNull('logo_url') as $client)
                        @php
                            $clientUrl = $safeLogoDestination($client->url ?? null);
                        @endphp
                        @if ($clientUrl)
                            <a class="client-exposure-page-card client-logo-page-card" href="{{ $clientUrl }}" target="_blank" rel="noopener noreferrer" role="listitem" aria-label="{{ $clientsCopy['logo_alt'] }}">
                                <img src="{{ $client->logo_url }}" alt="{{ $clientsCopy['logo_alt'] }}" loading="lazy" decoding="async" width="180" height="82">
                            </a>
                        @else
                            <span class="client-exposure-page-card client-logo-page-card is-static" role="listitem" aria-label="{{ $clientsCopy['logo_alt'] }}">
                                <img src="{{ $client->logo_url }}" alt="{{ $clientsCopy['logo_alt'] }}" loading="lazy" decoding="async" width="180" height="82">
                            </span>
                        @endif
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $clients->links('vendor.pagination.bootstrap-5') }}
                </div>
            @else
                <div class="client-exposure-page-grid" role="list">
                    @foreach ($exposureCards as $card)
                        <article class="client-exposure-page-card" role="listitem">
                            <i class="fa-solid {{ $card['icon'] }}" aria-hidden="true"></i>
                            <strong>{{ $card['title'] }}</strong>
                            <p>{{ $card['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
