@extends('frontend.layouts.master')
@section('title', 'Privacy Policy')
@section('meta_title', 'Privacy Policy for PSFM Saudi Facility Services')
@section('meta_description', 'Review the privacy policy for PSFM facility management, manpower supply, and technical support services in Saudi Arabia.')
@section('canonical', route('frontend_PrivacyPolicy_Index'))
@push('page-styles')
    @include('frontend.pages.partials.policy-page-styles')
@endpush
@section('content')
    @php
        $contact = config('psfm.contact');
        $privacyIsArabic = app()->getLocale() === 'ar';
        $privacyTitle = $privacyIsArabic ? 'سياسة الخصوصية' : 'Privacy Policy';
        $privacyHomeLabel = $privacyIsArabic ? 'الرئيسية' : 'Home';
        $privacyIntro = $privacyIsArabic
            ? 'تعرف على كيفية تعامل PSFM مع استفسارات الموقع، واتصالات الخدمات، والمعلومات ذات الصلة المقدمة من خلال هذا الموقع.'
            : 'Understand how PSFM handles website enquiries, service communications, and related information shared through this website.';
        $privacyAsideTitle = $privacyIsArabic ? 'مراجعة الخصوصية' : 'Privacy Support';
        $privacyAsideCopy = $privacyIsArabic
            ? 'للاستفسارات المتعلقة بالخصوصية أو تحديث البيانات، تواصل مع فريق PSFM عبر القنوات الرسمية.'
            : 'For privacy enquiries, data updates, or business-record questions, contact PSFM through the official channels below.';
        $privacyReview = $privacyIsArabic ? 'آخر مراجعة: 28 يونيو 2026' : 'Last reviewed: 28 June 2026';
        $privacyScope = $privacyIsArabic ? 'النطاق: موقع PSFM، النماذج، طلبات العروض، التوظيف، الموردون، والمساعد الذكي.' : 'Scope: PSFM website, forms, RFQs, recruitment, vendors, and AI assistant enquiries.';
        $localizedContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $privacyTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> {{ $privacyHomeLabel }}</a></li>
                    <li class="active">{{ $privacyTitle }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <section class="psfm-policy-section">
        <div class="container">
            <div class="psfm-policy-layout">
                <article class="psfm-policy-card">
                    <span class="psfm-policy-kicker">{{ $privacyIsArabic ? 'PSFM' : 'PSFM Policy' }}</span>
                    <h1 class="h2 text-dark mt-2">{{ $privacyTitle }}</h1>
                    <p class="psfm-policy-intro">{{ $privacyIntro }}</p>
                    {!! $privacyPolicy->description !!}
                </article>

                <aside class="psfm-policy-aside" aria-label="{{ $privacyAsideTitle }}">
                    <h2>{{ $privacyAsideTitle }}</h2>
                    <p>{{ $privacyAsideCopy }}</p>
                    <div class="psfm-policy-action-list">
                        <a href="{{ $localizedContactUrl }}"><i class="far fa-file-signature" aria-hidden="true"></i> {{ $privacyIsArabic ? 'طلب دعم' : 'Request Support' }}</a>
                        <a href="mailto:{{ $contact['email'] ?? 'info@premium-sa.com' }}"><i class="far fa-envelope" aria-hidden="true"></i> {{ $contact['email'] ?? 'info@premium-sa.com' }}</a>
                        <a href="tel:{{ $contact['phone_href'] ?? '+966126969308' }}"><i class="fas fa-phone-alt" aria-hidden="true"></i> {{ $contact['phone_display'] ?? '+966 12 696 9308' }}</a>
                    </div>
                    <div class="psfm-policy-meta">
                        <span><i class="far fa-calendar-check" aria-hidden="true"></i> {{ $privacyReview }}</span>
                        <span><i class="far fa-shield-check" aria-hidden="true"></i> {{ $privacyScope }}</span>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@endsection
