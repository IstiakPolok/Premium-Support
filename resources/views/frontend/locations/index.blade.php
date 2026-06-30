@extends('frontend.layouts.master')
@section('title', $locationIndex['title'] ?? $pageName)
@section('meta_title', $locationIndex['meta_title'] ?? $pageName)
@section('meta_description', $locationIndex['meta_description'] ?? '')
@section('og_type', 'website')
@section('canonical', route('frontend_Locations_Index'))
@push('page-styles')
    @php
        $psfmLandingCssPath = file_exists(public_path('frontend/assets/css/psfm-landing.min.css')) ? 'frontend/assets/css/psfm-landing.min.css' : 'frontend/assets/css/psfm-landing.css';
    @endphp
    <link rel="stylesheet" href="{{ asset($psfmLandingCssPath) }}?v={{ file_exists(public_path($psfmLandingCssPath)) ? filemtime(public_path($psfmLandingCssPath)) : time() }}">
@endpush

@push('structured-data')
    @php
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => route('home_Index'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Locations',
                    'item' => route('frontend_Locations_Index'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $contact = config('psfm.contact');
        $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
        $serviceNames = trans('site.service_names');
        $serviceSummaries = trans('site.service_summaries');
    @endphp

    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $locationIndex['headline'] ?? 'Locations' }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li class="active">{{ __('site.navigation.locations') }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">{{ $locationIndex['summary'] ?? '' }}</p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مناطق خدمة PSFM' : 'PSFM location strengths' }}">
                    <span><i class="fa-solid fa-location-dot"></i>{{ app()->getLocale() === 'ar' ? 'جدة' : 'Jeddah' }}</span>
                    <span><i class="fa-solid fa-city"></i>{{ app()->getLocale() === 'ar' ? 'الرياض' : 'Riyadh' }}</span>
                    <span><i class="fa-solid fa-industry"></i>{{ app()->getLocale() === 'ar' ? 'الدمام والخبر' : 'Dammam & Khobar' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="seo-page">
        <section class="seo-section">
            <div class="container">
                <div class="seo-card seo-hero">
                    <span class="seo-kicker">{{ __('site.locations.index_tagline') }}</span>
                    <h1>{{ $locationIndex['headline'] }}</h1>
                    <p>{{ $locationIndex['summary'] }}</p>
                    <div class="seo-cta-group">
                        <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="locations_index_quote_top">
                            {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                        </a>
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="locations_index_whatsapp_top">
                                {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                            </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="seo-section pt-0">
            <div class="container">
                <div class="seo-location-grid">
                    @foreach ($locationPages as $slug => $locationPage)
                        <a href="{{ $localizedUrl(route('frontend_Locations_Single', $slug)) }}" class="seo-link-card" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="locations_index_city_card_{{ $slug }}">
                            <h3>{{ $locationPage['headline'] }}</h3>
                            <p>{{ $locationPage['summary'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($localSeoPages->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <h2 class="seo-section-title">{{ __('site.seo_landing.priority_pages') }}</h2>
                        <div class="seo-link-grid">
                            @foreach ($localSeoPages as $slug => $landingPage)
                                <a href="{{ $localizedUrl(route('frontend_Locations_Single', $slug)) }}" class="seo-link-card" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="locations_index_priority_city_card_{{ $slug }}">
                                    <h3>{{ $landingPage['headline'] }}</h3>
                                    <p>{{ $landingPage['summary'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="seo-section pt-0">
            <div class="container">
                    <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="seo-card">
                            <h2 class="seo-section-title">{{ __('site.locations.index_core_services') }}</h2>
                            <div class="seo-link-grid">
                                @foreach ($services as $service)
                                    <a href="{{ $localizedUrl(route('frontend_Service_Single', $service->slug)) }}" class="seo-link-card" data-psfm-event="service_link_click" data-psfm-track-only="1" data-psfm-cta="locations_index_service_card" data-psfm-service="{{ $service->slug }}">
                                        <h3>{{ data_get($serviceNames, $service->slug, $service->title) }}</h3>
                                        <p>{{ \App\Support\PublicBlogContent::publicSummary(data_get($serviceSummaries, $service->slug, $service->sort_description)) }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="seo-panel h-100">
                            <h2 class="h4 seo-section-title">{{ __('site.locations.index_contact_title') }}</h2>
                            <p>{{ __('site.locations.index_contact_copy') }}</p>
                            <div class="contact-line">
                                <i class="fas fa-phone-alt"></i>
                                <span class="psfm-phone-support-stack">
                                    <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="locations_index_contact_call">{{ $contact['phone_display'] }}</a>
                                </span>
                            </div>
                            <div class="contact-line psfm-contact-support-standalone" role="note">
                                <i class="fa-solid fa-headset" aria-hidden="true"></i>
                                <span>{{ __('site.contact.support_line') }}</span>
                            </div>
                            <div class="contact-line">
                                <i class="fab fa-whatsapp"></i>
                                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="locations_index_contact_whatsapp">{{ $contact['whatsapp_display'] }}</a>
                            </div>
                            <div class="contact-line">
                                <i class="far fa-envelope"></i>
                                <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="locations_index_contact_email">{{ $contact['email'] }}</a>
                            </div>
                            @if (!empty($contact['secondary_email']))
                                <div class="contact-line">
                                    <i class="far fa-envelope"></i>
                                    <a href="mailto:{{ $contact['secondary_email'] }}" data-psfm-event="email_click" data-psfm-cta="locations_index_contact_secondary_email">{{ $contact['secondary_email'] }}</a>
                                </div>
                            @endif
                            <div class="contact-line mb-0">
                                <i class="far fa-map-marker-alt"></i>
                                <span>{{ $contact['office'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($blogs->isNotEmpty())
            <section class="seo-section pt-0">
                <div class="container">
                    <div class="seo-card">
                        <h2 class="seo-section-title">{{ __('site.locations.insights_title') }}</h2>
                        <div class="seo-blog-grid">
                            @foreach ($blogs as $blog)
                                <a href="{{ $localizedUrl(route('frontend_Blog_Single', $blog->slug)) }}" class="seo-link-card" data-psfm-event="blog_cta_click" data-psfm-track-only="1" data-psfm-cta="locations_index_related_blog">
                                    <h3>{{ $blog->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags(\App\Support\PublicBlogContent::publicSummary($blog->sort_description) ?? $blog->meta_description ?? ''), 140) }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
