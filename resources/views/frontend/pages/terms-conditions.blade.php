@extends('frontend.layouts.master')
@section('title', 'Terms & Conditions')
@section('meta_title', 'Terms & Conditions | PSFM')
@section('meta_description', 'Review PSFM terms and conditions for website use, service enquiries, quotation communication, client responsibilities, and Saudi business interactions.')
@section('canonical', route('frontend_Terms_Conditions_Index'))
@push('page-styles')
    @include('frontend.pages.partials.policy-page-styles')
@endpush
@section('content')
    @php
        $contact = config('psfm.contact');
        $termsIsArabic = app()->getLocale() === 'ar';
        $termsTitle = $termsIsArabic ? 'الشروط والأحكام' : 'Terms & Conditions';
        $termsHomeLabel = $termsIsArabic ? 'الرئيسية' : 'Home';
        $termsIntro = $termsIsArabic
            ? 'راجع الشروط التي تنظم استخدام موقع PSFM والاستفسارات وطلبات عروض الأسعار والتواصل التجاري.'
            : 'Review the terms governing PSFM website use, enquiries, quotation requests, and related business interactions.';
        $termsAsideTitle = $termsIsArabic ? 'الدعم التجاري' : 'Commercial Support';
        $termsAsideCopy = $termsIsArabic
            ? 'للاستفسار عن الشروط أو عروض الأسعار أو نطاق الخدمة، تواصل مع فريق PSFM التجاري.'
            : 'For service terms, quotation scope, or commercial questions, contact the PSFM commercial team.';
        $termsReview = $termsIsArabic ? 'آخر مراجعة: 28 يونيو 2026' : 'Last reviewed: 28 June 2026';
        $termsScope = $termsIsArabic ? 'النطاق: استخدام الموقع، الاستفسارات، عروض الأسعار، نطاق الخدمة، السلامة، والدفع.' : 'Scope: website use, enquiries, quotation scope, service delivery, safety, and payments.';
        $localizedContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $termsTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> {{ $termsHomeLabel }}</a></li>
                    <li class="active">{{ $termsTitle }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <section class="psfm-policy-section">
        <div class="container">
            <div class="psfm-policy-layout">
                <article class="psfm-policy-card">
                    <span class="psfm-policy-kicker">{{ $termsIsArabic ? 'PSFM' : 'PSFM Policy' }}</span>
                    <h1 class="h2 text-dark mt-2">{{ $termsTitle }}</h1>
                    <p class="psfm-policy-intro">{{ $termsIntro }}</p>
                    {!! $termsCondition->description !!}
                </article>

                <aside class="psfm-policy-aside" aria-label="{{ $termsAsideTitle }}">
                    <h2>{{ $termsAsideTitle }}</h2>
                    <p>{{ $termsAsideCopy }}</p>
                    <div class="psfm-policy-action-list">
                        <a href="{{ $localizedContactUrl }}"><i class="far fa-file-signature" aria-hidden="true"></i> {{ $termsIsArabic ? 'طلب عرض سعر' : 'Request a Quote' }}</a>
                        <a href="mailto:{{ $contact['email'] ?? 'info@premium-sa.com' }}"><i class="far fa-envelope" aria-hidden="true"></i> {{ $contact['email'] ?? 'info@premium-sa.com' }}</a>
                        <a href="tel:{{ $contact['phone_href'] ?? '+966126969308' }}"><i class="fas fa-phone-alt" aria-hidden="true"></i> {{ $contact['phone_display'] ?? '+966 12 696 9308' }}</a>
                    </div>
                    <div class="psfm-policy-meta">
                        <span><i class="far fa-calendar-check" aria-hidden="true"></i> {{ $termsReview }}</span>
                        <span><i class="far fa-clipboard-check" aria-hidden="true"></i> {{ $termsScope }}</span>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@endsection
