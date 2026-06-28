@extends('frontend.layouts.master')
@php
    $isArabic = app()->getLocale() === 'ar';
    $reviewsCopy = $isArabic ? [
        'title' => 'آراء العملاء',
        'meta_title' => 'آراء العملاء حول خدمات PSFM في السعودية',
        'meta_description' => 'اقرأ آراء مختارة من عملاء PSFM حول إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة والدعم التشغيلي في السعودية.',
        'breadcrumb' => 'آراء العملاء',
        'home' => 'الرئيسية',
        'tagline' => 'آراء العملاء',
        'heading_before' => 'ثقة العملاء في ',
        'heading_highlight' => 'عمليات PSFM',
        'intro' => 'آراء مختارة من عملاء يعتمدون على PSFM للدعم التشغيلي وتنسيق القوى العاملة واستمرارية الخدمة.',
        'google_badge' => 'ملف Google التجاري',
        'google_title' => 'راجع إشارات السمعة العامة من المصدر',
        'google_body' => 'للحفاظ على المصداقية، يتم توجيه الزوار إلى ملف PSFM التجاري على Google لمراجعة إشارات السمعة العامة ومشاركة ملاحظات حقيقية.',
        'google_profile_cta' => 'عرض ملف Google التجاري',
        'google_review_cta' => 'شارك ملاحظتك على Google',
        'authenticity_note' => 'لا تعرض PSFM تقييمات مخترعة أو ترميز مراجعات غير موثق. يتم نشر ملاحظات العملاء فقط عندما تكون حقيقية ومعتمدة.',
        'fallback_title' => 'رأي عميل',
        'fallback_category' => 'شريك عميل',
        'alt_suffix' => 'رأي حول خدمات إدارة المرافق من PSFM',
    ] : [
        'title' => 'Client Feedback',
        'meta_title' => 'Client Feedback on PSFM Services | Saudi Arabia',
        'meta_description' => 'Read selected PSFM client feedback on facility management, manpower, cleaning, technical maintenance, and operational support across Saudi Arabia.',
        'breadcrumb' => 'Client Feedback',
        'home' => 'Home',
        'tagline' => 'Client Feedback',
        'heading_before' => 'Trusted Feedback from ',
        'heading_highlight' => 'Client Operations',
        'intro' => 'Read selected feedback from clients who rely on PSFM for operational support, manpower coordination, and service continuity.',
        'google_badge' => 'Google Business Profile',
        'google_title' => 'Review public reputation signals at the source',
        'google_body' => 'To keep trust signals authentic, visitors can review PSFM public reputation signals and share real feedback directly through the official Google Business Profile.',
        'google_profile_cta' => 'View Google Business Profile',
        'google_review_cta' => 'Share Feedback on Google',
        'authenticity_note' => 'PSFM does not display invented ratings or unsupported review markup. Client feedback is published only when it is genuine and approved.',
        'fallback_title' => 'Client feedback',
        'fallback_category' => 'Client Partner',
        'alt_suffix' => 'PSFM facility management service feedback',
    ];
@endphp
@section('title', $reviewsCopy['title'])
@section('meta_title', $reviewsCopy['meta_title'])
@section('meta_description', $reviewsCopy['meta_description'])
@section('canonical', route('frontend_reviews_Index'))
@section('content')

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $reviewsCopy['breadcrumb'] }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale()) }}"><i class="far fa-home"></i> {{ $reviewsCopy['home'] }}</a></li>
                    <li class="active">{{ $reviewsCopy['breadcrumb'] }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <div class="testimonial-area bg py-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="site-heading text-center">
                        <span class="site-title-tagline">{{ $reviewsCopy['tagline'] }}</span>
                        <h1 class="site-title">{{ $reviewsCopy['heading_before'] }}<span>{{ $reviewsCopy['heading_highlight'] }}</span></h1>
                        <p>{{ $reviewsCopy['intro'] }}</p>
                    </div>
                </div>
            </div>

            <div class="psfm-google-review-panel">
                <div class="psfm-google-review-icon" aria-hidden="true">
                    <i class="fab fa-google"></i>
                </div>
                <div class="psfm-google-review-copy">
                    <span>{{ $reviewsCopy['google_badge'] }}</span>
                    <h2>{{ $reviewsCopy['google_title'] }}</h2>
                    <p>{{ $reviewsCopy['google_body'] }}</p>
                    <small>{{ $reviewsCopy['authenticity_note'] }}</small>
                </div>
                <div class="psfm-google-review-actions">
                    <a href="{{ $googleBusinessProfileUrl }}" target="_blank" rel="noopener noreferrer" class="theme-btn" data-psfm-event="google_business_profile_click" data-psfm-cta="reviews_google_profile">
                        {{ $reviewsCopy['google_profile_cta'] }} <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                    <a href="{{ $googleReviewRequestUrl }}" target="_blank" rel="noopener noreferrer" class="theme-btn-white" data-psfm-event="google_review_request_click" data-psfm-cta="reviews_google_feedback">
                        {{ $reviewsCopy['google_review_cta'] }} <i class="far fa-comment-dots"></i>
                    </a>
                </div>
            </div>

            <div class="row">
                @foreach ($reviews as $item)
                    <div class="col-lg-4">
                        <div class="testimonial-item text-center">
                            <div class="testimonial-author-img1">
                                @include('frontend.component.optimized-image', [
                                    'directory' => 'review',
                                    'filename' => $item->image,
                                    'fallbackDirectory' => 'service',
                                    'fallbackFilename' => 'psfm-cleaning-commercial-site.jpg',
                                    'alt' => trim(($item->title ?: $reviewsCopy['fallback_title']) . ' - ' . $reviewsCopy['alt_suffix']),
                                    'class' => 'border border-3 border-primary rounded-circle',
                                    'width' => 80,
                                    'height' => 80,
                                ])
                            </div>
                            <div class="testimonial-rate">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p>
                                {{ $item->sort_description }}
                            </p>
                            <div class="testimonial-author-info">
                                <h4>{{ $item->title }}</h4>
                                <p>{{ $item->categories ?: $reviewsCopy['fallback_category'] }}</p>
                            </div>
                            <span class="flaticon-left-quote"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
