@extends('frontend.layouts.master')
@php
    $isArabic = app()->getLocale() === 'ar';
    $activeLocale = $isArabic ? 'ar' : 'en';
    $blogTitle = $blog->localized('title');
    $blogH1 = $blog->localizedH1($activeLocale);
    $blogDescription = \App\Support\PublicBlogContent::stripAdminReviewMarkers($blog->localized('description'));
    $blogSummary = \App\Support\PublicBlogContent::publicSummary($blog->localized('sort_description'));
    $blogMetaTitle = $blog->localizedMetaTitle($activeLocale);
    $blogMetaDescription = $blog->localizedMetaDescription($activeLocale);
    $blogMetaTitleOverrides = [
        'cleaning-services-yanbu-warehouses-commercial-facilities' => 'Warehouse Cleaning Services in Yanbu | PSFM Saudi Arabia',
        'professional-residential-cleaning-services' => 'Residential Compound Cleaning Services in Saudi Arabia | PSFM',
    ];

    if ($blog->slug === 'jeddah-facility-building-maintenance-risk-review') {
        $blogTitle = $isArabic
            ? 'مراجعة مخاطر صيانة المباني لمنشآت جدة'
            : 'Jeddah Facility Building Maintenance Risk Review';
        $blogH1 = $blogTitle;
        $blogMetaTitle = $isArabic
            ? 'مراجعة مخاطر صيانة المباني لمنشآت جدة | PSFM'
            : 'Jeddah Facility Building Maintenance Risk Review | PSFM';
    }

    if (! $isArabic && isset($blogMetaTitleOverrides[$blog->slug])) {
        $blogMetaTitle = $blogMetaTitleOverrides[$blog->slug];
    }

    if (!$isArabic && filled($blog->og_title)) {
        $blogMetaTitle = $blog->og_title;
    }

    if (!$isArabic && filled($blog->og_description)) {
        $blogMetaDescription = $blog->og_description;
    }

    if ($isArabic) {
        $blogMetaTitle = $blog->localizedOgTitle('ar');
        $blogMetaDescription = $blog->localizedOgDescription('ar');
    }

    $blogMetaTitle = $blog->seoSafeMetaTitle($blogMetaTitle, $activeLocale);
    $blogMetaDescription = $blog->seoSafeMetaDescription($blogMetaDescription, $activeLocale);

    $blogImageFilename = \App\Support\PublicMedia::safeFilename($blog->image ?? 'default.png');
    $blogFallbackImageFilename = 'professional-manpower-supply-services-in-ksa-premium-sa.com.jpg';
    $blogImageExists = static function (string $filename): bool {
        foreach ([base_path("media/blog/{$filename}"), public_path("media/blog/{$filename}")] as $candidate) {
            if (file_exists($candidate)) {
                return true;
            }
        }

        return false;
    };

    if (! $blogImageExists($blogImageFilename) && $blogImageExists($blogFallbackImageFilename)) {
        $blogImageFilename = $blogFallbackImageFilename;
    }

    $isGeneratedBlog = (bool) ($blog->is_generated_draft ?? false)
        || filled($blog->language_mode)
        || \Illuminate\Support\Str::startsWith((string) ($blog->generated_by ?? ''), 'seo:');
    $showBlogFeatureImage = $blogImageExists($blogImageFilename);
    $blogImage = filled($blog->og_image) && file_exists(base_path('media/blog/' . \App\Support\PublicMedia::safeFilename($blog->og_image)))
        ? asset('/media/blog') . '/' . \App\Support\PublicMedia::safeFilename($blog->og_image)
        : asset('/media/blog') . '/' . $blogImageFilename;
    $blogImageAlt = $blog->localizedImageAlt($activeLocale) ?: $blogTitle;
    $blogCanonical = $blog->canonicalForLocale($activeLocale);
    $blogHasAlternateEn = $blog->shouldExposeLocale('en');
    $blogHasAlternateAr = $blog->shouldExposeLocale('ar');
    $blogAlternateEn = $blogHasAlternateEn ? $blog->publicUrl('en') : null;
    $blogAlternateAr = $blogHasAlternateAr
        ? $blog->publicUrl('ar')
        : null;
    $blogFaqItems = [];

    if (preg_match_all('/data-psfm-faq-question="([^"]+)"\s+data-psfm-faq-answer="([^"]+)"/u', $blogDescription ?? '', $faqMatches, PREG_SET_ORDER)) {
        foreach ($faqMatches as $faqMatch) {
            $question = trim(html_entity_decode(strip_tags($faqMatch[1]), ENT_QUOTES, 'UTF-8'));
            $answer = trim(html_entity_decode(strip_tags($faqMatch[2]), ENT_QUOTES, 'UTF-8'));

            if ($question !== '' && $answer !== '') {
                $blogFaqItems[] = [
                    '@type' => 'Question',
                    'name' => $question,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $answer,
                    ],
                ];
            }
        }
    }
@endphp
@section('title', $blogTitle)
@section('meta_title', $blogMetaTitle)
@section('meta_description', $blogMetaDescription)
@section('meta_keywords', $blog->localizedMetaKeywords($activeLocale))
@section('meta_image', $blogImage)
@section('meta_robots', $blog->meta_robots ?: 'index,follow')
@section('og_type', 'article')
@section('canonical', $blogCanonical)
@section('canonical_is_localized', '1')
@section('alternate_en', $blogAlternateEn ?: '')
@section('alternate_ar', $blogAlternateAr ?: '')
@section('alternate_en_enabled', $blogHasAlternateEn ? '1' : '0')
@section('alternate_ar_enabled', $blogHasAlternateAr ? '1' : '0')
@push('page-styles')
    @php
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
    <style>
        .blog-detail-card > picture {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 7.6 !important;
            max-height: 430px;
            overflow: hidden;
            background: #f4f7fb;
        }

        .blog-detail-card > picture .blog-detail-image,
        .blog-detail-card > .blog-detail-image {
            display: block;
            width: 100%;
            height: 100%;
            max-height: none;
            object-fit: cover;
            object-position: center;
        }

        .blog-detail-card .blog-detail-body {
            padding-top: clamp(22px, 2.8vw, 36px);
        }

        @media (max-width: 767.98px) {
            .blog-detail-card > picture {
                aspect-ratio: 16 / 9 !important;
                max-height: 260px;
            }
        }

        .blog-share-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0;
            margin: 12px 0 0;
            list-style: none;
        }

        .blog-share-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid rgba(226, 31, 38, 0.14);
            background: #fff;
            color: #102033;
            box-shadow: 0 8px 22px rgba(16, 32, 51, 0.08);
            transition: color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .blog-share-link:hover,
        .blog-share-link:focus-visible {
            border-color: rgba(226, 31, 38, 0.42);
            color: #e21f26;
            box-shadow: 0 12px 28px rgba(226, 31, 38, 0.16);
            transform: translateY(-1px);
        }
    </style>
@endpush
@push('structured-data')
    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $isArabic ? 'الرئيسية' : 'Home', 'item' => route('home_Index')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $isArabic ? 'المدونة' : 'Blog', 'item' => route('frontend_Blog_Index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $blogTitle, 'item' => $blogCanonical],
            ],
        ];
        $storedArticleSchema = null;

        if ($blog->is_generated_draft || !empty($blog->language_mode)) {
            $rawSchema = $isArabic && !empty($blog->schema_json_ar)
                ? $blog->schema_json_ar
                : $blog->schema_json;
            $decodedSchema = $rawSchema ? json_decode($rawSchema, true) : null;
            $storedArticleSchema = is_array($decodedSchema) ? $decodedSchema : null;
        }

        $articleSchema = $storedArticleSchema ?: [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $blogTitle,
            'description' => $blogMetaDescription,
            'image' => $blogImage,
            'inLanguage' => $isArabic ? 'ar-SA' : 'en-SA',
            'datePublished' => optional($blog->created_at)->toAtomString(),
            'dateModified' => optional($blog->updated_at ?? $blog->created_at)->toAtomString(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'Premium Support Facility Management Ltd',
                'url' => 'https://www.premium-sa.com',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Premium Support Facility Management Ltd',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => \App\Support\AdminBrandAssets::frontLogoUrl(),
                ],
            ],
            'mainEntityOfPage' => $blogCanonical,
        ];
        $faqSchema = $blogFaqItems
            ? [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $blogFaqItems,
            ]
            : null;
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if ($faqSchema)
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush
@section('content')
    @php
        $contact = config('psfm.contact');
        $serviceNameTranslations = trans('site.service_names');
        $serviceSummaryTranslations = trans('site.service_summaries');
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper"
             style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $blogTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> {{ $isArabic ? 'الرئيسية' : 'Home' }}</a></li>
                    <li><a href="{{ route('frontend_Blog_Index') }}">{{ $isArabic ? 'المدونة' : 'Blog' }}</a></li>
                    <li class="active">{{ $blogTitle }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}


    <!-- Single Blog -->
    <section class="pt-lg-3 pb-lg-6 pt-3 pb-12 bg-gray-100">
        <div class="container">
            <!-- Card -->
            <article class="card mb-4 blog-detail-card">
                @if ($showBlogFeatureImage)
                    @include('frontend.component.optimized-image', [
                        'directory' => 'blog',
                        'filename' => $blogImageFilename,
                        'fallbackDirectory' => 'blog',
                        'fallbackFilename' => $blogFallbackImageFilename,
                        'alt' => $blogImageAlt,
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'class' => 'w-100 blog-detail-image',
                        'width' => 1200,
                        'height' => 675,
                    ])
                @endif

                <div class="card-body blog-detail-body">
                    <p class="blog-detail-eyebrow">{{ $isArabic ? 'رؤى PSFM' : 'PSFM Insight' }}</p>
                    <h1 class="h3">{{ $blogH1 }}</h1>
                    @if ($blogSummary)
                        <p class="blog-detail-summary">{{ $blogSummary }}</p>
                    @endif
                    <div class="blog-detail-content">
                        {!! $blogDescription !!}
                    </div>

                    @if (($relatedServices ?? collect())->isNotEmpty() || ($relatedLocationPages ?? collect())->isNotEmpty())
                        <div class="blog-related-links mt-4">
                            <div class="row g-3">
                                @if (($relatedServices ?? collect())->isNotEmpty())
                                    <div class="col-lg-6">
                                        <div class="blog-related-panel h-100">
                                            <span class="blog-related-eyebrow">{{ $isArabic ? 'خدمات ذات صلة' : 'Related Services' }}</span>
                                            <h2 class="h5">{{ $isArabic ? 'استكشف خدمات PSFM المرتبطة' : 'Explore Related PSFM Services' }}</h2>
                                            <div class="blog-related-list">
                                                @foreach ($relatedServices as $relatedService)
                                                    <a href="{{ route('frontend_Service_Single', $relatedService->slug) }}" data-psfm-event="service_link_click" data-psfm-track-only="1" data-psfm-cta="blog_related_service" data-psfm-service="{{ $relatedService->slug }}">
                                                        <strong>{{ data_get($serviceNameTranslations, $relatedService->slug, $relatedService->title) }}</strong>
                                                        <span>{{ \Illuminate\Support\Str::limit(strip_tags(\App\Support\PublicBlogContent::publicSummary(data_get($serviceSummaryTranslations, $relatedService->slug, $relatedService->sort_description))), 110) }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (($relatedLocationPages ?? collect())->isNotEmpty())
                                    <div class="col-lg-6">
                                        <div class="blog-related-panel h-100">
                                            <span class="blog-related-eyebrow">{{ $isArabic ? 'مناطق الخدمة' : 'Related Locations' }}</span>
                                            <h2 class="h5">{{ $isArabic ? 'صفحات محلية مرتبطة' : 'Relevant Saudi Location Pages' }}</h2>
                                            <div class="blog-related-list">
                                                @foreach ($relatedLocationPages as $locationSlug => $locationPage)
                                                    <a href="{{ route('frontend_Locations_Single', $locationSlug) }}" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="blog_related_location">
                                                        <strong>{{ $locationPage['headline'] }}</strong>
                                                        <span>{{ \Illuminate\Support\Str::limit(strip_tags($locationPage['summary'] ?? $locationPage['meta_description'] ?? ''), 110) }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="social-media mt-3">
                        @php
                            $encodedShareUrl = rawurlencode($blogCanonical);
                            $encodedShareTitle = rawurlencode($blogTitle);
                            $shareText = rawurlencode($blogTitle . ' - ' . $blogCanonical);
                            $shareLinks = [
                                [
                                    'label' => 'Facebook',
                                    'icon' => 'fab fa-facebook-f',
                                    'url' => "https://www.facebook.com/sharer/sharer.php?u={$encodedShareUrl}",
                                ],
                                [
                                    'label' => 'X',
                                    'icon' => 'fab fa-twitter',
                                    'url' => "https://twitter.com/intent/tweet?url={$encodedShareUrl}&text={$encodedShareTitle}",
                                ],
                                [
                                    'label' => 'LinkedIn',
                                    'icon' => 'fab fa-linkedin-in',
                                    'url' => "https://www.linkedin.com/sharing/share-offsite/?url={$encodedShareUrl}",
                                ],
                                [
                                    'label' => 'Reddit',
                                    'icon' => 'fab fa-reddit-alien',
                                    'url' => "https://www.reddit.com/submit?url={$encodedShareUrl}&title={$encodedShareTitle}",
                                ],
                                [
                                    'label' => 'Telegram',
                                    'icon' => 'fab fa-telegram-plane',
                                    'url' => "https://t.me/share/url?url={$encodedShareUrl}&text={$encodedShareTitle}",
                                ],
                                [
                                    'label' => 'WhatsApp',
                                    'icon' => 'fab fa-whatsapp',
                                    'url' => "https://wa.me/?text={$shareText}",
                                ],
                            ];
                        @endphp

                        <b class="">
                            {{ $isArabic ? 'شارك هذه المقالة:' : 'Share this insight:' }}
                        </b>

                        <div class="mt-2" id="social-links">
                            <ul class="blog-share-list">
                                @foreach ($shareLinks as $shareLink)
                                    <li>
                                        <a class="blog-share-link" href="{{ $shareLink['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $isArabic ? 'مشاركة عبر ' : 'Share on ' }}{{ $shareLink['label'] }}">
                                            <i class="{{ $shareLink['icon'] }}" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>

                    <div class="blog-support-cta border rounded-4 p-4 mt-4">
                        <h2 class="h5 text-dark mb-3">{{ $isArabic ? 'هل تحتاج دعما لمتطلب مشابه؟' : 'Need Support for a Similar Requirement?' }}</h2>
                        <p class="mb-3">{{ $isArabic ? 'تحدث مع PSFM حول متطلبات إدارة المرافق أو توريد القوى العاملة أو التنظيف أو الدعم الفني في المملكة العربية السعودية.' : 'Speak with PSFM about facility management, manpower supply, cleaning, or technical support requirements across Saudi Arabia.' }}</p>
                        <div class="blog-support-actions">
                            <a href="tel:{{ $contact['phone_href'] }}" class="theme-btn" data-psfm-event="call_click" data-psfm-cta="blog_support_call">
                                {{ $isArabic ? 'اتصل الآن' : 'Call PSFM' }} <i class="fas fa-phone-alt"></i>
                            </a>
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="blog_support_whatsapp">
                                {{ $isArabic ? 'واتساب الآن' : 'WhatsApp Now' }} <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="{{ route('frontend_Contact_Index') }}" class="theme-btn theme-btn-white" data-psfm-event="quote_click" data-psfm-cta="blog_support_quote">
                                {{ $isArabic ? 'طلب عرض سعر' : 'Get a Proposal' }} <i class="far fa-arrow-right"></i>
                            </a>
                            <a href="{{ route('frontend_Service_Index') }}" class="theme-btn theme-btn-white" data-psfm-event="blog_cta_click" data-psfm-cta="blog_support_services">
                                {{ $isArabic ? 'استكشف الخدمات' : 'Explore Services' }} <i class="far fa-list-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
    </section>
    <!-- Single Blog -->

    <!-- Related Blog -->

    <!-- Related Blog -->

@endsection
