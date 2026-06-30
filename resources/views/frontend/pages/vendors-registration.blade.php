@extends('frontend.layouts.master')

@section('title', __('site.vendor_registration.headline'))
@section('meta_title', __('site.vendor_registration.meta_title'))
@section('meta_description', __('site.vendor_registration.meta_description'))
@section('canonical', route('frontend_Vendor_Registration_Create'))
@section('og_type', 'website')

@php
    $locale = app()->getLocale();
    $contact = config('psfm.contact', []);
    $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
    $sections = $vendorSections ?? collect();

    $sectionPayload = function (string $key, string $fallbackTitle, string $fallbackBody = '', array $fallbackItems = []) use ($sections, $locale) {
        $section = $sections->get($key);

        if (! $section) {
            return [
                'title' => $fallbackTitle,
                'body' => $fallbackBody,
                'items' => $fallbackItems,
            ];
        }

        return [
            'title' => $locale === 'ar'
                ? ($section->title_ar ?: $section->title_en ?: $fallbackTitle)
                : ($section->title_en ?: $section->title_ar ?: $fallbackTitle),
            'body' => $locale === 'ar'
                ? ($section->body_ar ?: $section->body_en ?: $fallbackBody)
                : ($section->body_en ?: $section->body_ar ?: $fallbackBody),
            'items' => $section->structuredItemsPayload() ?: $fallbackItems,
        ];
    };

    $itemText = function ($item, string $field, string $fallback = '') use ($locale) {
        $item = (array) $item;
        $localized = $field . '_' . $locale;

        return $item[$localized] ?? $item[$field] ?? $fallback;
    };

    $supplierCategoriesSection = $sectionPayload(
        'supplier_categories',
        __('site.vendor_registration.supplier_categories_title'),
        __('site.vendor_registration.supplier_categories_intro'),
        __('site.vendor_registration.supplier_cards')
    );

    $whoSection = $sectionPayload(
        'who_should_register',
        __('site.vendor_registration.who_should_register_title'),
        __('site.vendor_registration.who_should_register_body'),
        __('site.vendor_registration.who_should_register_items')
    );

    $documentSection = $sectionPayload(
        'document_checklist',
        __('site.vendor_registration.document_checklist_title'),
        __('site.vendor_registration.document_checklist_body'),
        __('site.vendor_registration.document_checklist_items')
    );

    $processSection = $sectionPayload(
        'review_process',
        __('site.vendor_registration.process_title'),
        __('site.vendor_registration.process_body'),
        __('site.vendor_registration.process')
    );

    $faqSection = $sectionPayload(
        'faqs',
        __('site.vendor_registration.faq_title'),
        __('site.vendor_registration.faq_intro'),
        __('site.vendor_registration.faqs')
    );

    $ctaSection = $sectionPayload(
        'final_cta',
        __('site.vendor_registration.final_cta_title'),
        __('site.vendor_registration.final_cta_body'),
        []
    );

    $faqSchema = collect($faqSection['items'])->map(function ($item) use ($itemText) {
        $item = (array) $item;
        $question = $itemText($item, 'title', $item['question'] ?? '');
        $answer = $itemText($item, 'body', $item['answer'] ?? $item['description'] ?? '');

        if (! $question || ! $answer) {
            return null;
        }

        return [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => strip_tags($answer),
            ],
        ];
    })->filter()->values();

    $successMessage = session('success_message') ?? session('success');
    $errorMessage = session('error_message') ?? session('error');
@endphp

@push('structured-data')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => __('site.vendor_registration.headline'),
            'description' => __('site.vendor_registration.meta_description'),
            'url' => route('frontend_Vendor_Registration_Create'),
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'Premium Support Facility Management Ltd',
                'url' => url('/'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => __('site.navigation.home'),
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => __('site.vendor_registration.headline'),
                    'item' => route('frontend_Vendor_Registration_Create'),
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @if($faqSchema->isNotEmpty())
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqSchema,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
@endpush

@push('page-styles')
    <style>
        .vendor-registration-page {
            background:
                radial-gradient(circle at top left, rgba(237, 28, 36, 0.08), transparent 34%),
                linear-gradient(180deg, #f7f9fd 0%, #ffffff 48%, #f5f7fb 100%);
            overflow-x: clip;
        }

        .vendor-registration-page .site-breadcrumb-wrapper {
            background-size: cover;
            background-position: center;
        }

        .vendor-registration-page *,
        .vendor-registration-page *::before,
        .vendor-registration-page *::after {
            min-width: 0;
        }

        .vendor-wrap {
            padding: clamp(52px, 6vw, 76px) 0;
        }

        .vendor-hero {
            position: relative;
            max-width: 100%;
            overflow: hidden;
            border-radius: 30px;
            padding: clamp(28px, 4vw, 54px);
            background:
                linear-gradient(135deg, rgba(4, 18, 39, 0.98), rgba(10, 39, 73, 0.96)),
                radial-gradient(circle at 88% 14%, rgba(237, 28, 36, 0.32), transparent 30%);
            color: #fff;
            box-shadow: 0 28px 70px rgba(6, 18, 36, 0.22);
            isolation: isolate;
            overflow-wrap: anywhere;
        }

        .vendor-hero::after {
            content: "";
            position: absolute;
            inset: auto -12% -42% 45%;
            height: 320px;
            background: radial-gradient(circle, rgba(216, 176, 88, 0.24), transparent 64%);
            pointer-events: none;
            z-index: -1;
        }

        .vendor-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffd9d9;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .vendor-hero h1 {
            max-width: 860px;
            margin: 18px 0 16px;
            color: #fff;
            font-size: clamp(34px, 5vw, 66px);
            line-height: 1.02;
            letter-spacing: -0.05em;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .vendor-hero p {
            max-width: 900px;
            color: rgba(255, 255, 255, 0.82);
            font-size: clamp(16px, 1.7vw, 21px);
            line-height: 1.75;
        }

        .vendor-hero-actions,
        .vendor-final-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .vendor-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 13px 20px;
            border-radius: 999px;
            font-weight: 800;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            line-height: 1.25;
            max-width: 100%;
            white-space: normal;
            text-align: center;
        }

        .vendor-btn-primary {
            background: #ed1c24;
            color: #fff;
            box-shadow: 0 18px 38px rgba(237, 28, 36, 0.25);
        }

        .vendor-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 22px 46px rgba(237, 28, 36, 0.3);
        }

        .vendor-btn-light {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.22);
        }

        .vendor-btn-light:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.18);
        }

        .vendor-trust-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 34px;
        }

        .vendor-trust-card,
        .vendor-section-card,
        .vendor-form-card {
            max-width: 100%;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(10, 35, 69, 0.1);
            border-radius: 22px;
            box-shadow: 0 18px 42px rgba(8, 25, 51, 0.08);
            overflow-wrap: anywhere;
        }

        .vendor-trust-card {
            padding: 18px;
            min-height: 100%;
        }

        .vendor-trust-card strong {
            display: block;
            color: #061226;
            margin-bottom: 6px;
            font-size: 16px;
        }

        .vendor-trust-card span {
            color: #536177;
            line-height: 1.55;
        }

        .vendor-section-card {
            padding: clamp(22px, 3vw, 32px);
            margin-top: 28px;
        }

        .vendor-section-head {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: flex-end;
            margin-bottom: 20px;
        }

        .vendor-label {
            display: inline-flex;
            width: max-content;
            padding: 7px 12px;
            border-radius: 999px;
            background: #fff0f0;
            color: #ed1c24 !important;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .vendor-section-head h2,
        .vendor-form-card h2,
        .vendor-info-panel h3 {
            margin: 10px 0 8px;
            color: #061226;
            letter-spacing: -0.035em;
        }

        .vendor-section-head p,
        .vendor-info-panel p {
            max-width: 850px;
            margin: 0;
            color: #56627a;
            line-height: 1.7;
        }

        .vendor-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            align-items: stretch;
        }

        .vendor-mini-card {
            display: flex;
            flex-direction: column;
            min-height: 100%;
            padding: 20px;
            border-radius: 20px;
            background: linear-gradient(180deg, #fff, #f8fafc);
            border: 1px solid #e4eaf2;
            box-shadow: 0 12px 28px rgba(7, 23, 45, 0.05);
            overflow-wrap: anywhere;
        }

        .vendor-mini-card .icon {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #ed1c24;
            color: #fff;
            box-shadow: 0 14px 30px rgba(237, 28, 36, 0.2);
            margin-bottom: 14px;
        }

        .vendor-mini-card h3 {
            color: #061226;
            font-size: 18px;
            line-height: 1.25;
            margin: 0 0 9px;
        }

        .vendor-mini-card p {
            margin: 0;
            color: #5b667a;
            line-height: 1.65;
            flex: 1 1 auto;
        }

        .vendor-two-col {
            display: grid;
            grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
            gap: 24px;
            align-items: stretch;
            margin-top: 28px;
        }

        .vendor-check-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .vendor-check-list li {
            display: grid;
            grid-template-columns: 28px 1fr;
            gap: 11px;
            align-items: flex-start;
            padding: 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e6ebf2;
            overflow-wrap: anywhere;
        }

        .vendor-check-list i {
            color: #ed1c24;
            margin-top: 4px;
        }

        .vendor-check-list strong {
            display: block;
            color: #061226;
            margin-bottom: 3px;
        }

        .vendor-check-list span {
            color: #59657b;
            line-height: 1.55;
        }

        .vendor-arabic-block {
            direction: rtl;
            text-align: right;
            padding: 24px;
            border-radius: 22px;
            background: linear-gradient(135deg, #07172d, #102c4d);
            color: #fff;
        }

        .vendor-arabic-block p {
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.9;
            margin-bottom: 0;
        }

        .vendor-form-grid {
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.35fr);
            gap: 26px;
            margin-top: 32px;
            align-items: start;
        }

        .vendor-info-panel {
            position: sticky;
            top: 100px;
            padding: 26px;
            border-radius: 24px;
            background: #07172d;
            color: #fff;
            box-shadow: 0 22px 54px rgba(7, 23, 45, 0.2);
            overflow: hidden;
        }

        .vendor-info-panel h3 {
            color: #fff;
        }

        .vendor-info-panel .vendor-label {
            background: #ffffff;
            color: #ed1c24 !important;
            border: 1px solid rgba(237, 28, 36, 0.22);
        }

        .vendor-info-panel p,
        .vendor-info-panel li {
            color: rgba(255, 255, 255, 0.78);
        }

        .vendor-info-panel ul {
            display: grid;
            gap: 12px;
            margin: 20px 0 0;
            padding: 0;
            list-style: none;
        }

        .vendor-info-panel li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            overflow-wrap: anywhere;
        }

        .vendor-info-panel li i {
            color: #ffb84d;
            margin-top: 4px;
        }

        .vendor-form-card {
            padding: clamp(22px, 3vw, 34px);
        }

        .vendor-form-card form {
            display: block;
        }

        .vendor-form-card .row {
            row-gap: 16px;
        }

        .vendor-form-card .form-group {
            height: 100%;
            min-width: 0;
        }

        .vendor-form-card .form-group label {
            color: #07172d;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .vendor-form-card .form-control,
        .vendor-form-card .form-select {
            width: 100%;
            min-height: 48px;
            border-radius: 14px;
            border-color: #d8e0ec;
            box-shadow: none;
            color: #07172d;
            overflow-wrap: anywhere;
        }

        .vendor-form-card input[type="file"].form-control {
            min-height: 52px;
            padding-top: 12px;
            background: #f8fafc;
            border-style: dashed;
        }

        .vendor-form-card textarea.form-control {
            min-height: 132px;
            resize: vertical;
        }

        .vendor-form-card .form-control:focus,
        .vendor-form-card .form-select:focus {
            border-color: rgba(237, 28, 36, 0.55);
            box-shadow: 0 0 0 4px rgba(237, 28, 36, 0.08);
        }

        .vendor-form-card .form-control.is-invalid,
        .vendor-form-card .form-select.is-invalid {
            border-color: #dc3545;
            background-position: right calc(0.375em + 0.1875rem) center;
        }

        .vendor-form-card .invalid-feedback {
            display: block;
            margin-top: 7px;
            font-size: 0.88rem;
            line-height: 1.45;
            font-weight: 700;
        }

        .vendor-file-note {
            display: block;
            margin-top: 7px;
            color: #667085;
            font-size: 0.86rem;
            line-height: 1.55;
        }

        .vendor-form-group-title {
            margin: 26px 0 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e6ebf2;
            color: #061226;
            font-size: 18px;
            font-weight: 900;
        }

        .vendor-note {
            padding: 15px 16px;
            border-radius: 16px;
            background: #fff7e8;
            border: 1px solid rgba(216, 176, 88, 0.32);
            color: #62502b;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .vendor-faq-list {
            display: grid;
            gap: 12px;
        }

        .vendor-faq-item {
            padding: 18px 20px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid #e5ebf3;
        }

        .vendor-faq-item h3 {
            margin: 0 0 8px;
            color: #061226;
            font-size: 18px;
        }

        .vendor-faq-item p {
            margin: 0;
            color: #59657b;
            line-height: 1.65;
        }

        .vendor-final-cta {
            margin-top: 28px;
            padding: clamp(24px, 4vw, 42px);
            border-radius: 28px;
            background: linear-gradient(135deg, #061226, #102f55);
            color: #fff;
            overflow: hidden;
        }

        .vendor-final-cta h2 {
            color: #fff;
            margin-bottom: 10px;
        }

        .vendor-final-cta p {
            color: rgba(255, 255, 255, 0.78);
            max-width: 820px;
            line-height: 1.7;
            margin: 0;
        }

        [dir="rtl"] .vendor-registration-page,
        .vendor-registration-page [dir="rtl"] {
            text-align: right;
        }

        [dir="rtl"] .vendor-check-list li {
            grid-template-columns: 1fr 28px;
        }

        [dir="rtl"] .vendor-check-list i {
            order: 2;
        }

        @media (max-width: 991px) {
            .vendor-wrap {
                padding: 46px 0;
            }

            .vendor-trust-grid,
            .vendor-card-grid,
            .vendor-two-col,
            .vendor-form-grid {
                grid-template-columns: 1fr;
            }

            .vendor-info-panel {
                position: static;
            }

            .vendor-section-head {
                align-items: flex-start;
            }

            .vendor-hero {
                border-radius: 26px;
            }
        }

        @media (max-width: 575px) {
            .vendor-wrap {
                padding: 38px 0 46px;
            }

            .vendor-hero {
                padding: 24px 20px;
            }

            .vendor-hero h1 {
                max-width: calc(100vw - 64px);
                font-size: clamp(23px, 6.8vw, 30px);
                line-height: 1.12;
                letter-spacing: -0.035em;
                overflow-wrap: anywhere;
            }

            .vendor-hero p {
                max-width: calc(100vw - 64px);
                overflow-wrap: anywhere;
                padding-inline-end: 46px;
            }

            .vendor-registration-page .breadcrumb-title {
                font-size: clamp(24px, 7.8vw, 34px);
                line-height: 1.14;
                white-space: normal;
                overflow-wrap: anywhere;
            }

            .vendor-hero p {
                font-size: 16px;
                line-height: 1.65;
            }

            .vendor-kicker {
                width: 100%;
                justify-content: center;
                text-align: center;
                white-space: normal;
            }

            .vendor-hero,
            .vendor-section-card,
            .vendor-form-card,
            .vendor-final-cta {
                border-radius: 22px;
            }

            .vendor-hero-actions .vendor-btn,
            .vendor-final-actions .vendor-btn {
                width: 100%;
            }

            .vendor-section-head {
                display: block;
            }

            .vendor-form-card .row {
                row-gap: 14px;
            }

            .vendor-section-card,
            .vendor-form-card,
            .vendor-info-panel,
            .vendor-mini-card,
            .vendor-faq-item {
                padding: 18px;
            }

            .vendor-check-list li {
                grid-template-columns: 24px 1fr;
                padding: 13px;
            }

            .vendor-form-card input[type="file"].form-control {
                font-size: 0.9rem;
            }

            .vendor-btn,
            .vendor-form-card button[type="submit"] {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <main class="vendor-registration-page">
        <div class="site-breadcrumb psfm-corporate-breadcrumb">
            <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url('{{ \App\Support\PsfmMedia::pageHeroImage('vendor') }}')">
                <div class="container">
                    <h2 class="breadcrumb-title">{{ __('site.vendor_registration.breadcrumb_title') }}</h2>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{ $localizedUrl(url('/')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                        <li class="active">{{ __('site.vendor_registration.breadcrumb_title') }}</li>
                    </ul>
                    <p class="psfm-breadcrumb-summary">{{ __('site.vendor_registration.meta_description') }}</p>
                    <div class="psfm-breadcrumb-chips" aria-label="{{ $locale === 'ar' ? 'تركيز تسجيل الموردين' : 'Vendor registration focus areas' }}">
                        <span><i class="fa-solid fa-file-shield"></i>{{ $locale === 'ar' ? 'مراجعة امتثال' : 'Compliance Review' }}</span>
                        <span><i class="fa-solid fa-people-carry-box"></i>{{ $locale === 'ar' ? 'قدرة توريد' : 'Supply Capability' }}</span>
                        <span><i class="fa-solid fa-handshake"></i>{{ $locale === 'ar' ? 'شراكة طويلة الأمد' : 'Long-Term Partnership' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <section class="vendor-wrap">
            <div class="container">
                @if($successMessage)
                    <div class="alert alert-success mb-4">{{ $successMessage }}</div>
                @endif

                @if($errorMessage)
                    <div class="alert alert-danger mb-4">{{ $errorMessage }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong>{{ __('site.vendor_registration.error_title') }}</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="vendor-hero">
                    <span class="vendor-kicker">{{ __('site.vendor_registration.kicker') }}</span>
                    <h1>{{ __('site.vendor_registration.headline') }}</h1>
                    <p>{{ __('site.vendor_registration.intro') }}</p>
                    <div class="vendor-hero-actions">
                        <a class="vendor-btn vendor-btn-primary" href="#vendor-registration-form" data-psfm-event="vendor_registration_cta_click" data-psfm-cta="vendor_hero_start">
                            <i class="far fa-file-signature"></i>
                            {{ __('site.vendor_registration.start_cta') }}
                        </a>
                        <a class="vendor-btn vendor-btn-light" href="https://wa.me/{{ config('psfm.contact.whatsapp_href', '966510502530') }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="vendor_hero_whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            {{ __('site.buttons.whatsapp_now') }}
                        </a>
                        <a class="vendor-btn vendor-btn-light" href="tel:{{ config('psfm.contact.phone_href', '+966126969308') }}" data-psfm-event="call_click" data-psfm-cta="vendor_hero_call">
                            <i class="far fa-phone"></i>
                            {{ __('site.vendor_registration.call_psfm') }}
                        </a>
                    </div>

                    <div class="vendor-trust-grid">
                        <div class="vendor-trust-card">
                            <strong>{{ __('site.vendor_registration.hero_points.category_matching_title') }}</strong>
                            <span>{{ __('site.vendor_registration.hero_points.category_matching_body') }}</span>
                        </div>
                        <div class="vendor-trust-card">
                            <strong>{{ __('site.vendor_registration.hero_points.document_review_title') }}</strong>
                            <span>{{ __('site.vendor_registration.hero_points.document_review_body') }}</span>
                        </div>
                        <div class="vendor-trust-card">
                            <strong>{{ __('site.vendor_registration.hero_points.no_guarantee_title') }}</strong>
                            <span>{{ __('site.vendor_registration.hero_points.no_guarantee_body') }}</span>
                        </div>
                    </div>
                </div>

                <section class="vendor-section-card" aria-labelledby="vendor-supplier-categories">
                    <div class="vendor-section-head">
                        <div>
                            <span class="vendor-label">{{ __('site.vendor_registration.sections_label') }}</span>
                            <h2 id="vendor-supplier-categories">{{ $supplierCategoriesSection['title'] }}</h2>
                            <p>{{ $supplierCategoriesSection['body'] }}</p>
                        </div>
                    </div>
                    <div class="vendor-card-grid">
                        @foreach($supplierCategoriesSection['items'] as $item)
                            <article class="vendor-mini-card">
                                <span class="icon"><i class="{{ $item['icon'] ?? 'far fa-layer-group' }}"></i></span>
                                <h3>{{ $itemText($item, 'title') }}</h3>
                                <p>{{ $itemText($item, 'body', $itemText($item, 'description')) }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <div class="vendor-two-col">
                    <section class="vendor-section-card mt-0" aria-labelledby="vendor-who-register">
                        <span class="vendor-label">{{ __('site.vendor_registration.prequalification_label') }}</span>
                        <h2 id="vendor-who-register">{{ $whoSection['title'] }}</h2>
                        <p>{{ $whoSection['body'] }}</p>
                        <ul class="vendor-check-list mt-4">
                            @foreach($whoSection['items'] as $item)
                                <li>
                                    <i class="far fa-check-circle"></i>
                                    <span>
                                        <strong>{{ $itemText($item, 'title') }}</strong>
                                        {{ $itemText($item, 'body', $itemText($item, 'description')) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section class="vendor-section-card mt-0" aria-labelledby="vendor-process">
                        <span class="vendor-label">{{ __('site.vendor_registration.process_label') }}</span>
                        <h2 id="vendor-process">{{ $processSection['title'] }}</h2>
                        <p>{{ $processSection['body'] }}</p>
                        <ul class="vendor-check-list mt-4">
                            @foreach($processSection['items'] as $item)
                                <li>
                                    <i class="far fa-arrow-right"></i>
                                    <span>
                                        <strong>{{ $itemText($item, 'title') }}</strong>
                                        {{ $itemText($item, 'body', $itemText($item, 'description')) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>

                <section class="vendor-section-card" aria-labelledby="vendor-documents">
                    <div class="vendor-section-head">
                        <div>
                            <span class="vendor-label">{{ __('site.vendor_registration.documents_label') }}</span>
                            <h2 id="vendor-documents">{{ $documentSection['title'] }}</h2>
                            <p>{{ $documentSection['body'] }}</p>
                        </div>
                    </div>
                    <div class="vendor-card-grid">
                        @foreach($documentSection['items'] as $item)
                            <article class="vendor-mini-card">
                                <span class="icon"><i class="{{ $item['icon'] ?? 'far fa-file-alt' }}"></i></span>
                                <h3>{{ $itemText($item, 'title') }}</h3>
                                <p>{{ $itemText($item, 'body', $itemText($item, 'description')) }}</p>
                                @if(! empty($item['tag']))
                                    <span class="vendor-label mt-3">{{ $item['tag'] }}</span>
                                @endif
                            </article>
                        @endforeach
                    </div>
                    <div class="vendor-note mt-4">
                        <strong>{{ __('site.vendor_registration.document_note_title') }}</strong>
                        {{ __('site.vendor_registration.document_note_body') }}
                    </div>
                </section>

                <section class="vendor-section-card vendor-arabic-block" lang="ar" dir="rtl" aria-labelledby="vendor-arabic-note">
                    <span class="vendor-label">{{ __('site.vendor_registration.arabic_label') }}</span>
                    <h2 id="vendor-arabic-note">{{ __('site.vendor_registration.arabic_title') }}</h2>
                    <p>{{ __('site.vendor_registration.arabic_body') }}</p>
                </section>

                @include('frontend.component.corporate-readiness', [
                    'embedded' => true,
                    'variant' => 'vendor',
                    'eyebrow' => $locale === 'ar' ? 'جاهزية الموردين' : 'Supplier Readiness',
                    'title' => $locale === 'ar'
                        ? 'ما الذي تراجعه PSFM قبل اعتماد المورد؟'
                        : 'What PSFM Reviews Before Supplier Shortlisting',
                    'intro' => $locale === 'ar'
                        ? 'تراجع PSFM فئة المورد، نطاق الخدمة، التغطية، الوثائق، جاهزية الفريق، والالتزام بالسلامة والجودة قبل إدخال المورد في مسار التقييم.'
                        : 'PSFM reviews supplier category, service scope, coverage, documents, team readiness, and safety and quality alignment before moving a supplier into evaluation.',
                    'ctaUrl' => '#vendor-registration-form',
                    'showChecklist' => false,
                ])

                <div class="vendor-form-grid" id="vendor-registration-form">
                    <aside class="vendor-info-panel">
                        <span class="vendor-label">{{ __('site.vendor_registration.compliance_label') }}</span>
                        <h3>{{ __('site.vendor_registration.compliance_title') }}</h3>
                        <p>{{ __('site.vendor_registration.compliance_body') }}</p>
                        <ul>
                            <li><i class="far fa-map-marker-alt"></i><span>{{ __('site.vendor_registration.office_line', ['office' => config('psfm.contact.office', 'Al Faisaliyyah, Jeddah, Saudi Arabia')]) }}</span></li>
                            <li><i class="far fa-envelope"></i><span>{{ config('psfm.contact.email', 'info@premium-sa.com') }}</span></li>
                            @if (config('psfm.contact.secondary_email'))
                                <li><i class="far fa-envelope"></i><span>{{ config('psfm.contact.secondary_email') }}</span></li>
                            @endif
                            <li>
                                <i class="far fa-phone"></i>
                                <span class="psfm-phone-support-stack">
                                    <a href="tel:{{ config('psfm.contact.phone_href', '+966126969308') }}" data-psfm-event="call_click" data-psfm-cta="vendor_info_panel_call">{{ config('psfm.contact.phone_display', '+966 12 696 9308') }}</a>
                                </span>
                            </li>
                            <li class="psfm-contact-support-standalone">
                                <i class="fa-solid fa-headset" aria-hidden="true"></i>
                                <span>{{ __('site.contact.support_line') }}</span>
                            </li>
                            <li>
                                <i class="fab fa-whatsapp"></i>
                                <span><a href="https://wa.me/{{ config('psfm.contact.whatsapp_href', '966510502530') }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="vendor_info_panel_whatsapp">{{ config('psfm.contact.whatsapp_display', '+966 51 050 2530') }}</a></span>
                            </li>
                        </ul>
                    </aside>

                    <section class="vendor-form-card">
                        <span class="vendor-label">{{ __('site.vendor_registration.form_label') }}</span>
                        <h2>{{ __('site.vendor_registration.form_title') }}</h2>
                        <p class="text-muted mb-4">{{ __('site.vendor_registration.form_intro') }}</p>

                        <form action="{{ route('frontend_Vendor_Registration_Store') }}" method="POST" enctype="multipart/form-data" data-psfm-event="vendor_registration_submit" data-psfm-cta="vendor_registration_form" novalidate>
                            @csrf
                            <input type="hidden" name="source_page" value="{{ request()->fullUrl() }}">
                            <input type="text" name="_psfm_vendor_website" value="" tabindex="-1" autocomplete="off" style="position:fixed;left:0;bottom:0;width:1px;height:1px;opacity:0;pointer-events:none;clip-path:inset(50%);" aria-hidden="true">

                            <div class="vendor-form-group-title">{{ __('site.vendor_registration.company_details') }}</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="company_name">{{ __('site.vendor_registration.fields.company_name') }} *</label>
                                        <input id="company_name" class="form-control @error('company_name') is-invalid @enderror" type="text" name="company_name" value="{{ old('company_name') }}" minlength="2" maxlength="180" autocomplete="organization" required>
                                        @error('company_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="contact_person">{{ __('site.vendor_registration.fields.contact_person') }} *</label>
                                        <input id="contact_person" class="form-control @error('contact_person') is-invalid @enderror" type="text" name="contact_person" value="{{ old('contact_person') }}" minlength="3" maxlength="120" autocomplete="name" required>
                                        @error('contact_person')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">{{ __('site.vendor_registration.fields.email') }} *</label>
                                        <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">{{ __('site.vendor_registration.fields.phone') }} *</label>
                                        <input id="phone" class="form-control @error('phone') is-invalid @enderror" type="tel" name="phone" value="{{ old('phone') }}" maxlength="50" autocomplete="tel" required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="city">{{ __('site.vendor_registration.fields.city') }} *</label>
                                        <input id="city" class="form-control @error('city') is-invalid @enderror" type="text" name="city" value="{{ old('city') }}" minlength="3" maxlength="150" autocomplete="address-level2" required>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="supplier_category">{{ __('site.vendor_registration.fields.supplier_category') }} *</label>
                                        <select id="supplier_category" class="form-select @error('supplier_category') is-invalid @enderror" name="supplier_category" required>
                                            <option value="">{{ __('site.vendor_registration.fields.select_category') }}</option>
                                            @foreach($supplierCategories as $category)
                                                <option value="{{ $category }}" @selected(old('supplier_category') === $category)>{{ $category }}</option>
                                            @endforeach
                                        </select>
                                        @error('supplier_category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cr_number">{{ __('site.vendor_registration.fields.cr_number') }}</label>
                                        <input id="cr_number" class="form-control @error('cr_number') is-invalid @enderror" type="text" name="cr_number" value="{{ old('cr_number') }}" maxlength="80" autocomplete="off">
                                        @error('cr_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="vat_number">{{ __('site.vendor_registration.fields.vat_number') }}</label>
                                        <input id="vat_number" class="form-control @error('vat_number') is-invalid @enderror" type="text" name="vat_number" value="{{ old('vat_number') }}" maxlength="80" autocomplete="off">
                                        @error('vat_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="website">{{ __('site.vendor_registration.fields.website') }}</label>
                                        <input id="website" class="form-control @error('website') is-invalid @enderror" type="url" name="website" value="{{ old('website') }}" maxlength="255" autocomplete="url">
                                        @error('website')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="vendor-form-group-title">{{ __('site.vendor_registration.scope_details') }}</div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="years_experience">{{ __('site.vendor_registration.fields.years_experience') }}</label>
                                        <input id="years_experience" class="form-control @error('years_experience') is-invalid @enderror" type="number" min="0" max="100" name="years_experience" value="{{ old('years_experience') }}" inputmode="numeric">
                                        @error('years_experience')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="team_size">{{ __('site.vendor_registration.fields.team_size') }}</label>
                                        <input id="team_size" class="form-control @error('team_size') is-invalid @enderror" type="number" min="1" max="100000" name="team_size" value="{{ old('team_size') }}" inputmode="numeric">
                                        @error('team_size')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="coverage_cities">{{ __('site.vendor_registration.fields.coverage_cities') }}</label>
                                        <input id="coverage_cities" class="form-control @error('coverage_cities') is-invalid @enderror" type="text" name="coverage_cities" value="{{ old('coverage_cities') }}" maxlength="1000" autocomplete="off">
                                        @error('coverage_cities')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="service_scope">{{ __('site.vendor_registration.fields.service_scope') }} *</label>
                                        <textarea id="service_scope" class="form-control @error('service_scope') is-invalid @enderror" name="service_scope" minlength="10" maxlength="1500" required>{{ old('service_scope') }}</textarea>
                                        @error('service_scope')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="message">{{ __('site.vendor_registration.fields.message') }} *</label>
                                        <textarea id="message" class="form-control @error('message') is-invalid @enderror" name="message" minlength="20" maxlength="2500" required>{{ old('message') }}</textarea>
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="vendor-form-group-title">{{ __('site.vendor_registration.uploads_title') }}</div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="company_profile_file">{{ __('site.vendor_registration.fields.company_profile_file') }} *</label>
                                        <input id="company_profile_file" class="form-control @error('company_profile_file') is-invalid @enderror" type="file" name="company_profile_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" required>
                                        <span class="vendor-file-note">{{ __('site.vendor_registration.file_note_required') }}</span>
                                        @error('company_profile_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cr_certificate_file">{{ __('site.vendor_registration.fields.cr_certificate_file') }} *</label>
                                        <input id="cr_certificate_file" class="form-control @error('cr_certificate_file') is-invalid @enderror" type="file" name="cr_certificate_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" required>
                                        <span class="vendor-file-note">{{ __('site.vendor_registration.file_note_required') }}</span>
                                        @error('cr_certificate_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="bank_account_file">{{ __('site.vendor_registration.fields.bank_account_file') }} *</label>
                                        <input id="bank_account_file" class="form-control @error('bank_account_file') is-invalid @enderror" type="file" name="bank_account_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" required>
                                        <span class="vendor-file-note">{{ __('site.vendor_registration.file_note_required') }}</span>
                                        @error('bank_account_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="saudization_certificate_file">{{ __('site.vendor_registration.fields.saudization_certificate_file') }} *</label>
                                        <input id="saudization_certificate_file" class="form-control @error('saudization_certificate_file') is-invalid @enderror" type="file" name="saudization_certificate_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" required>
                                        <span class="vendor-file-note">{{ __('site.vendor_registration.file_note_required') }}</span>
                                        @error('saudization_certificate_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="owner_id_file">{{ __('site.vendor_registration.fields.owner_id_file') }} *</label>
                                        <input id="owner_id_file" class="form-control @error('owner_id_file') is-invalid @enderror" type="file" name="owner_id_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" required>
                                        <span class="vendor-file-note">{{ __('site.vendor_registration.file_note_required') }}</span>
                                        @error('owner_id_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="vat_certificate_file">{{ __('site.vendor_registration.fields.vat_certificate_file') }}</label>
                                        <input id="vat_certificate_file" class="form-control @error('vat_certificate_file') is-invalid @enderror" type="file" name="vat_certificate_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                                        <span class="vendor-file-note">{{ __('site.vendor_registration.file_note_optional') }}</span>
                                        @error('vat_certificate_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="vendor-note mt-4">
                                {{ __('site.vendor_registration.declaration_note') }}
                            </div>

                            <button type="submit" class="vendor-btn vendor-btn-primary border-0 mt-4" data-psfm-event="vendor_registration_submit" data-psfm-cta="vendor_registration_submit">
                                <i class="far fa-paper-plane"></i>
                                {{ __('site.vendor_registration.submit') }}
                            </button>
                        </form>
                    </section>
                </div>

                <section class="vendor-section-card" aria-labelledby="vendor-faq">
                    <div class="vendor-section-head">
                        <div>
                            <span class="vendor-label">{{ __('site.vendor_registration.faq_label') }}</span>
                            <h2 id="vendor-faq">{{ $faqSection['title'] }}</h2>
                            <p>{{ $faqSection['body'] }}</p>
                        </div>
                    </div>
                    <div class="vendor-faq-list">
                        @foreach($faqSection['items'] as $item)
                            <article class="vendor-faq-item">
                                <h3>{{ $itemText($item, 'title', $item['question'] ?? '') }}</h3>
                                <p>{{ $itemText($item, 'body', $item['answer'] ?? $item['description'] ?? '') }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section class="vendor-final-cta">
                    <span class="vendor-label">{{ __('site.vendor_registration.final_cta_label') }}</span>
                    <h2>{{ $ctaSection['title'] }}</h2>
                    <p>{{ $ctaSection['body'] }}</p>
                    <div class="vendor-final-actions">
                        <a class="vendor-btn vendor-btn-primary" href="#vendor-registration-form" data-psfm-event="vendor_registration_cta_click" data-psfm-cta="vendor_final_start">{{ __('site.vendor_registration.start_cta') }}</a>
                        <a class="vendor-btn vendor-btn-light" href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" data-psfm-event="quote_click" data-psfm-cta="vendor_final_contact">{{ __('site.vendor_registration.contact_psfm') }}</a>
                        <a class="vendor-btn vendor-btn-light" href="mailto:{{ config('psfm.contact.email', 'info@premium-sa.com') }}" data-psfm-event="email_click" data-psfm-cta="vendor_final_email">{{ config('psfm.contact.email', 'info@premium-sa.com') }}</a>
                    </div>
                </section>
            </div>
        </section>
    </main>
@endsection
