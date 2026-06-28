@extends('frontend.layouts.master')
@section('title', 'Privacy Policy')
@section('meta_title', 'Privacy Policy for PSFM Saudi Facility Services')
@section('meta_description', 'Review the privacy policy for PSFM facility management, manpower supply, and technical support services in Saudi Arabia.')
@section('canonical', route('frontend_PrivacyPolicy_Index'))
@section('content')
    @php
        $privacyIsArabic = app()->getLocale() === 'ar';
        $privacyTitle = $privacyIsArabic ? 'سياسة الخصوصية' : 'Privacy Policy';
        $privacyHomeLabel = $privacyIsArabic ? 'الرئيسية' : 'Home';
        $privacyIntro = $privacyIsArabic
            ? 'تعرف على كيفية تعامل PSFM مع استفسارات الموقع، واتصالات الخدمات، والمعلومات ذات الصلة المقدمة من خلال هذا الموقع.'
            : 'Understand how PSFM handles website enquiries, service communications, and related information shared through this website.';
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

    <section class="bg-cover bg-light py-3">
        <div class="container">
            <div class="mb-4">
                <h1 class="h2 text-dark">{{ $privacyTitle }}</h1>
                <p class="mb-0">{{ $privacyIntro }}</p>
            </div>
            {!! $privacyPolicy->description !!}
        </div>
    </section>

@endsection
