@php
    $contact = config('psfm.contact');
    $localizedHome = trans('site.home');
    $companySummary = __('site.footer.company_fallback');
    $footerLogoCandidates = [
        'psfm-saudi-ambient-logo.webp',
        'psfm-saudi-ambient-logo.png',
        'frontlogo-optimized.png',
        'frontlogo-optimized.webp',
        'frontlogo.png',
        $logo->frontlogo ?? null,
        'frontlogo-header-animated.gif',
        '20250921215505-frontlogo-premium-sa.com.gif',
        $logo->backlogo ?? null,
    ];
    $footerLogoFileExists = static fn (string $candidate): bool => is_file(public_path("media/logo/{$candidate}"))
        || is_file(base_path("media/logo/{$candidate}"));
    $footerLogoFile = collect($footerLogoCandidates)
        ->filter()
        ->map(fn ($candidate) => \App\Support\PublicMedia::safeFilename($candidate))
        ->first(fn ($candidate) => $footerLogoFileExists($candidate))
        ?: 'frontlogo-optimized.png';
    $safeSocialUrl = function (?string $url, array $allowedHosts): ?string {
        if (!is_string($url) || trim($url) === '') {
            return null;
        }

        $url = trim($url);
        $host = parse_url($url, PHP_URL_HOST);
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $query = (string) parse_url($url, PHP_URL_QUERY);

        if (!$host) {
            return null;
        }

        $host = strtolower(preg_replace('/^www\./', '', $host));

        foreach ($allowedHosts as $allowedHost) {
            if ($host === $allowedHost || str_ends_with($host, '.' . $allowedHost)) {
                if ($path === '' && $query === '') {
                    return null;
                }

                return preg_replace('/^http:\/\//i', 'https://', $url);
            }
        }

        return null;
    };

    $facebookUrl = $safeSocialUrl($websiteInFo->facebook ?? null, ['facebook.com']);
    $instagramUrl = $safeSocialUrl($websiteInFo->instagram ?? null, ['instagram.com']);
    $twitterUrl = $safeSocialUrl($websiteInFo->twitter ?? null, ['x.com', 'twitter.com']);
    $youtubeUrl = $safeSocialUrl($websiteInFo->youtube ?? null, ['youtube.com', 'youtu.be']);
    $linkedinUrl = $safeSocialUrl($websiteInFo->linkdin ?? null, ['linkedin.com']);
    $tiktokUrl = $safeSocialUrl($websiteInFo->tiktok ?? null, ['tiktok.com']);
    $defaultWhatsAppChannelUrl = 'https://whatsapp.com/channel/0029Vatgm4G96H4Ybl9BEW2w';
    $whatsappChannelUrl = $safeSocialUrl($websiteInFo->whatsapp_channel ?? $defaultWhatsAppChannelUrl, ['whatsapp.com'])
        ?: $defaultWhatsAppChannelUrl;
    $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
    $officeAddress = app()->getLocale() === 'ar'
        ? __('site.footer.office_address')
        : ($contact['display_address'] ?? $contact['office']);
    $headOfficeHoursRows = app(\App\Services\GoogleBusinessProfileHoursService::class)->officeHoursRows();
    $footerPhoneDisplay = app()->getLocale() === 'ar' ? '+٩٦٦ ١٢ ٦٩٦ ٩٣٠٨' : $contact['phone_display'];
    $footerWhatsAppDisplay = app()->getLocale() === 'ar' ? '+٩٦٦ ٥١ ٠٥٠ ٢٥٣٠' : $contact['whatsapp_display'];
@endphp

<footer class="footer-area">
    <div class="footer-widget">
        <div class="container">
            <div class="footer-shape"></div>
            <div class="row footer-widget-wrapper pt-70 pb-70">
                <div class="col-md-6 col-lg-5">
                    <div class="footer-widget-box about-us">
                        <a href="{{ $localizedUrl(route('home_Index')) }}" class="footer-logo" aria-label="{{ $websiteInFo->website_name }} {{ __('site.navigation.home') }}">
                            @include('frontend.component.optimized-image', [
                                'path' => 'media/logo/' . $footerLogoFile,
                                'alt' => $websiteInFo->website_name,
                                'width' => 220,
                                'height' => 127,
                                'loading' => 'lazy',
                                'sizes' => '220px',
                                'responsiveWidths' => [160, 220, 320, 480, 720],
                                'errorFallbackPath' => 'media/logo/' . $footerLogoFile,
                            ])
                        </a>
                        <p class="mb-20">
                            {{ $companySummary }}
                        </p>
                        <p class="mb-20">
                            {{ __('site.contact.service_area_statement') }}
                        </p>
                        <div class="footer-location-links" aria-label="{{ __('site.navigation.locations') }}">
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-jeddah')) }}">{{ __('site.navigation.location_menu.jeddah') }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-riyadh')) }}">{{ __('site.navigation.location_menu.riyadh') }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-makkah')) }}">{{ __('site.navigation.location_menu.makkah') }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-dammam')) }}">{{ __('site.navigation.location_menu.dammam') }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Single', 'facility-management-company-khobar')) }}">{{ __('site.navigation.location_menu.khobar') }}</a>
                            <a href="{{ $localizedUrl(route('frontend_Locations_Index')) }}">{{ __('site.buttons.view_locations') }}</a>
                        </div>
                        <ul class="footer-social">
                            @if ($facebookUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $facebookUrl }}" aria-label="PSFM Facebook"><i class="fab fa-facebook-f"></i></a></li>
                            @endif
                            @if ($instagramUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $instagramUrl }}" aria-label="PSFM Instagram"><i class="fab fa-instagram"></i></a></li>
                            @endif
                            @if ($whatsappChannelUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $whatsappChannelUrl }}" aria-label="{{ app()->getLocale() === 'ar' ? 'قناة PSFM على واتساب' : 'PSFM WhatsApp Channel' }}"><i class="fab fa-whatsapp"></i></a></li>
                            @endif
                            @if ($twitterUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $twitterUrl }}" aria-label="PSFM X"><i class="fab fa-x-twitter"></i></a></li>
                            @endif
                            @if ($youtubeUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $youtubeUrl }}" aria-label="PSFM YouTube"><i class="fab fa-youtube"></i></a></li>
                            @endif
                            @if ($tiktokUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $tiktokUrl }}" aria-label="PSFM TikTok"><i class="fab fa-tiktok"></i></a></li>
                            @endif
                            @if ($linkedinUrl)
                                <li><a target="_blank" rel="noopener nofollow" href="{{ $linkedinUrl }}" aria-label="PSFM LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
                            @endif
                        </ul>
                        <div class="mt-3 footer-trust-seal" aria-label="{{ __('site.footer.trust_badges') }}">
                            <span class="footer-trust-badge footer-trust-badge-ssl">
                                <span class="footer-trust-badge-icon" aria-hidden="true">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <span>{{ __('site.footer.ssl_badge') }}</span>
                            </span>
                            <span class="footer-trust-badge footer-trust-badge-vision">
                                <span class="footer-trust-badge-icon" aria-hidden="true">
                                    <i class="fas fa-seedling"></i>
                                </span>
                                <span>{{ __('site.footer.vision2030_badge') }}</span>
                            </span>
                            <span class="footer-trust-badge footer-trust-badge-saudi">
                                <span class="footer-trust-badge-icon" aria-hidden="true">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                <span>{{ __('site.footer.saudi_service_badge') }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="footer-widget-box list">
                        <h2 class="footer-widget-title">{{ __('site.footer.quick_links') }}</h2>
                        <ul class="footer-list">
                            <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.home') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_About_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.about') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_Service_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.services') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('home_Index')) }}#industries"><i class="fas fa-caret-right"></i> {{ __('site.navigation.industries') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_Locations_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.locations') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_Careers_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.careers') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_Blog_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.blog') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.navigation.contact') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_PrivacyPolicy_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.footer.privacy_policy') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_Terms_Conditions_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.footer.terms_conditions') }}</a></li>
                            <li><a href="{{ $localizedUrl(route('frontend_PaymentPolicy_Index')) }}"><i class="fas fa-caret-right"></i> {{ __('site.footer.payment_policy') }}</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-12 col-lg-4">
                    <div class="footer-widget-box list footer-contact-box">
                        <h2 class="footer-widget-title">{{ __('site.footer.contact_details') }}</h2>
                        <div class="footer-contact">
                            <ul>
                                <li>
                                    <i class="far fa-map-marker-alt"></i>{{ $officeAddress }}
                                </li>
                                <li class="footer-phone-item">
                                    <i class="far fa-phone footer-contact-icon" aria-hidden="true"></i>
                                    <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="footer_call" class="footer-phone-link">
                                        <span class="footer-contact-copy">
                                            <bdi dir="ltr" class="footer-contact-number-localized">{{ $footerPhoneDisplay }}</bdi>
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="footer_primary_email">
                                        <i class="far fa-envelope"></i>
                                        <span class="footer-contact-copy">
                                            <bdi dir="ltr">{{ $contact['email'] }}</bdi>
                                        </span>
                                    </a>
                                </li>
                                @if (!empty($contact['secondary_email']))
                                    <li>
                                        <a href="mailto:{{ $contact['secondary_email'] }}" data-psfm-event="email_click" data-psfm-cta="footer_secondary_email">
                                            <i class="far fa-envelope"></i>
                                            <span class="footer-contact-copy">
                                                <bdi dir="ltr">{{ $contact['secondary_email'] }}</bdi>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="footer_contact_whatsapp">
                                        <i class="fab fa-whatsapp"></i><bdi dir="ltr" class="footer-contact-number-localized">{{ $footerWhatsAppDisplay }}</bdi>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://{{ $contact['website'] }}" target="_blank" rel="noopener">
                                        <i class="far fa-globe"></i><bdi dir="ltr">{{ $contact['website'] }}</bdi>
                                    </a>
                                </li>
                                @if (!empty($headOfficeHoursRows))
                                    <li class="footer-contact-hours">
                                        @include('frontend.component.head-office-hours', ['variant' => 'footer', 'hoursRows' => $headOfficeHoursRows])
                                    </li>
                                @endif
                            </ul>
                            <div class="footer-support-line footer-support-line-contact-list" aria-label="{{ app()->getLocale() === 'ar' ? 'خدمة العملاء على مدار الساعة' : '24/7 Customer Service' }}">
                                <i class="fas fa-headset" aria-hidden="true"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'خدمة العملاء على مدار الساعة' : '24/7 Customer Service' }}</span>
                            </div>
                        </div>
                        <p class="mt-3 mb-3">{{ __('site.footer.team_copy') }}</p>
                        <div class="d-grid gap-2">
                            <a href="{{ $localizedUrl(route('frontend_Contact_Index')) }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="footer_request_quote">
                                {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                            </a>
                            <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="theme-btn theme-btn-white" data-psfm-event="whatsapp_click" data-psfm-cta="footer_whatsapp_cta">
                                {{ __('site.buttons.whatsapp_now') }} <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="copyright">
        <div class="container">
            <div class="footer-copyright-shell">
                <p class="copyright-text">
                    <span class="copyright-symbol">&copy;</span>
                    <span class="copyright-year">{{ now()->year }}</span>
                    <a href="{{ $localizedUrl(route('home_Index')) }}">{{ trim($websiteInFo->website_name) ?: 'Premium Support Facility Management Ltd' }}</a>
                    <span class="copyright-separator">|</span>
                    <span>{{ __('site.footer.all_rights') }}</span>
                </p>
            </div>
        </div>
    </div>
</footer>

<div class="footer-floating-contact is-email">
    <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="floating_email"
        class="btn btn-icon btn-primary btn-sm rounded-circle shadow-lg border border-3"
        aria-label="{{ app()->getLocale() === 'ar' ? 'راسل PSFM عبر البريد الإلكتروني' : 'Email PSFM' }}">
        <i class="far fa-envelope" aria-hidden="true"></i>
        <span class="footer-floating-contact-text">{{ app()->getLocale() === 'ar' ? 'بريد' : 'Email' }}</span>
    </a>
</div>

<div class="footer-floating-contact is-whatsapp">
    <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="floating_whatsapp"
        class="btn btn-icon btn-primary btn-sm rounded-circle shadow-lg border border-3"
        aria-label="{{ app()->getLocale() === 'ar' ? 'تواصل مع PSFM عبر واتساب' : 'WhatsApp PSFM' }}">
        <i class="fab fa-whatsapp" aria-hidden="true"></i>
        <span class="footer-floating-contact-text">{{ app()->getLocale() === 'ar' ? 'واتساب' : 'WhatsApp' }}</span>
    </a>
</div>
