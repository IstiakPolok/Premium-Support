@extends('frontend.layouts.master')

@php
    $isArabic = app()->getLocale() === 'ar';
    $activeLocale = $isArabic ? 'ar' : 'en';
    $pageH1 = $page->localized('h1', $activeLocale) ?: $page->h1 ?: $page->slug;
    $pageSeoTitle = $page->localized('seo_title', $activeLocale) ?: $pageH1;
    $pageMetaDescription = $page->localized('meta_description', $activeLocale) ?: \Illuminate\Support\Str::limit(strip_tags($page->localized('intro_content', $activeLocale) ?: ''), 155);
    $pageMetaKeywords = $page->localized('meta_keywords', $activeLocale) ?: $page->meta_keywords;
    $pageIntro = $page->localized('intro_content', $activeLocale) ?: $page->intro_content;
    $pageDetails = $page->localized('service_details', $activeLocale) ?: $page->service_details;
    $pageBenefits = collect($page->localizedArray('benefits', $activeLocale))->filter();
    $pageIndustries = collect($page->localizedArray('industries_served', $activeLocale))->filter();
    $pageCtaText = $page->localized('cta_text', $activeLocale) ?: ($isArabic ? 'اطلب عرض سعر' : 'Request a Quote');
    $pageUrl = $page->canonicalForLocale($activeLocale);
    $pageHasAlternateEn = $page->shouldExposeLocale('en');
    $pageHasAlternateAr = $page->shouldExposeLocale('ar');
    $pageAlternateEn = $pageHasAlternateEn ? $page->publicUrl('en') : null;
    $pageAlternateAr = $pageHasAlternateAr
        ? $page->publicUrl('ar')
        : null;
    $faqs = collect($page->localizedArray('faqs', $activeLocale))->filter(fn ($faq) => !empty($faq['question']) && !empty($faq['answer']));
@endphp

@section('title', $pageH1)
@section('meta_title', $pageSeoTitle)
@section('meta_description', $pageMetaDescription)
@section('meta_keywords', $pageMetaKeywords)
@section('canonical', $pageUrl)
@section('canonical_is_localized', '1')
@section('alternate_en', $pageAlternateEn ?: '')
@section('alternate_ar', $pageAlternateAr ?: '')
@section('alternate_en_enabled', $pageHasAlternateEn ? '1' : '0')
@section('alternate_ar_enabled', $pageHasAlternateAr ? '1' : '0')
@section('meta_robots', $page->index_status ?: 'index,follow')

@push('structured-data')
    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $isArabic ? 'الرئيسية' : 'Home', 'item' => route('home_Index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $isArabic ? 'المواقع' : 'Locations', 'item' => route('frontend_Locations_Index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $pageH1, 'item' => $pageUrl],
            ],
        ];
        $schemaJson = $isArabic && !empty($page->schema_json_ar)
            ? $page->schema_json_ar
            : ($page->schema_json_en ?: $page->schema_json);
        $serviceSchema = $schemaJson ? json_decode($schemaJson, true) : [
            '@context' => 'https://schema.org',
            '@type' => $page->schema_type ?: 'Service',
            'name' => $pageH1,
            'description' => strip_tags($pageMetaDescription ?: $pageIntro),
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Premium Support Facility Management Ltd',
                'url' => 'https://www.premium-sa.com',
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => $page->city ?: 'Saudi Arabia',
            ],
            'inLanguage' => $isArabic ? 'ar-SA' : 'en-SA',
        ];
        $faqSchema = $faqs->isNotEmpty() ? [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faq['answer'])],
            ])->values()->all(),
        ] : null;
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if ($faqSchema)
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h1 class="breadcrumb-title">{{ $pageH1 }}</h1>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> {{ $isArabic ? 'الرئيسية' : 'Home' }}</a></li>
                    <li><a href="{{ route('frontend_Locations_Index') }}">{{ $isArabic ? 'المواقع' : 'Locations' }}</a></li>
                    <li class="active">{{ $page->city }}</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="service-single py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <article class="service-details">
                        <h2>{{ $pageH1 }}</h2>
                        <div>{!! $pageIntro !!}</div>
                        <h2>{{ $isArabic ? 'ما الذي تقدمه PSFM' : 'What PSFM Provides' }}</h2>
                        <div>{!! $pageDetails !!}</div>

                        @if ($pageBenefits->isNotEmpty())
                            <h2>{{ $isArabic ? 'مزايا اختيار PSFM' : 'Benefits of Choosing PSFM' }}</h2>
                            <ul>
                                @foreach ($pageBenefits as $benefit)
                                    <li>{{ is_array($benefit) ? ($benefit['text'] ?? reset($benefit)) : $benefit }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($pageIndustries->isNotEmpty())
                            <h2>{{ $isArabic ? 'القطاعات التي نخدمها' : 'Industries Served' }}</h2>
                            <ul>
                                @foreach ($pageIndustries as $industry)
                                    <li>{{ is_array($industry) ? ($industry['text'] ?? reset($industry)) : $industry }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($faqs->isNotEmpty())
                            <h2>{{ $isArabic ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}</h2>
                            @foreach ($faqs as $faq)
                                <h3>{{ $faq['question'] }}</h3>
                                <p>{{ $faq['answer'] }}</p>
                            @endforeach
                        @endif
                    </article>
                </div>
                <aside class="col-lg-4">
                    <div class="service-sidebar">
                        <h2 class="h4">{{ $isArabic ? 'اطلب دعم PSFM' : 'Request PSFM Support' }}</h2>
                        <p>{{ $isArabic ? 'شارك المدينة ونوع الموقع والخدمة المطلوبة والجدول المتوقع لمراجعة نطاق العمل.' : 'Share your city, site type, required service, manpower need if applicable, schedule, and expected start date for review.' }}</p>
                        <a href="{{ route('frontend_Contact_Index') }}" class="theme-btn w-100 mb-2">{{ $pageCtaText }} <i class="far fa-arrow-right"></i></a>
                        <a href="{{ route('frontend_Service_Index') }}" class="theme-btn theme-btn-white w-100">{{ $isArabic ? 'استكشف الخدمات' : 'Explore Services' }} <i class="far fa-list-alt"></i></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
