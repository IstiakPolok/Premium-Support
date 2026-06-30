@php
    $contact = config('psfm.contact');
    $coverage = $localContact['service_coverage'] ?? __('site.locations.local_contact.coverage_country');
    $copy = __('site.locations.local_contact.copy', ['area' => $coverage]);
@endphp

<aside class="seo-panel local-contact-card h-100" aria-labelledby="local-service-contact-title">
    <span class="seo-kicker local-contact-card__kicker">{{ __('site.locations.local_contact.kicker') }}</span>
    <h2 class="h4 seo-section-title" id="local-service-contact-title">{{ __('site.locations.local_contact.title') }}</h2>
    <p>{{ $copy }}</p>

    <div class="local-contact-list">
        <div class="local-contact-row">
            <i class="fas fa-phone-alt"></i>
            <div class="psfm-phone-support-stack">
                <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="local_contact_card_call">
                    <span class="d-block">{{ $contact['phone_display'] }}</span>
                </a>
            </div>
        </div>
        <div class="local-contact-row psfm-contact-support-standalone" role="note">
            <i class="fa-solid fa-headset" aria-hidden="true"></i>
            <div>
                <span>{{ __('site.contact.support_line') }}</span>
            </div>
        </div>
        <div class="local-contact-row">
            <i class="fab fa-whatsapp"></i>
            <div>
                <span>{{ __('site.locations.local_contact.whatsapp') }}</span>
                <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="local_contact_card_whatsapp">{{ $contact['whatsapp_display'] }}</a>
            </div>
        </div>
        <div class="local-contact-row">
            <i class="far fa-envelope"></i>
            <div>
                <span>{{ __('site.locations.local_contact.email') }}</span>
                <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="local_contact_card_email">{{ $contact['email'] }}</a>
            </div>
        </div>
        @if (!empty($contact['secondary_email']))
            <div class="local-contact-row">
                <i class="far fa-envelope"></i>
                <div>
                    <span>{{ __('site.locations.local_contact.email') }}</span>
                    <a href="mailto:{{ $contact['secondary_email'] }}" data-psfm-event="email_click" data-psfm-cta="local_contact_card_secondary_email">{{ $contact['secondary_email'] }}</a>
                </div>
            </div>
        @endif
        <div class="local-contact-row">
            <i class="far fa-map-marker-alt"></i>
            <div>
                <span>{{ __('site.locations.local_contact.head_office') }}</span>
                <strong>{{ $contact['display_address'] ?? $contact['office'] }}</strong>
            </div>
        </div>
        <div class="local-contact-row">
            <i class="fas fa-map-location-dot"></i>
            <div>
                <span>{{ __('site.locations.local_contact.service_coverage') }}</span>
                <strong>{{ $coverage }}</strong>
            </div>
        </div>
        @if (!empty($localContact['office_hours']))
            <div class="local-contact-row">
                <i class="far fa-clock"></i>
                <div>
                    <span>{{ __('site.locations.local_contact.office_hours') }}</span>
                    <strong>{{ $localContact['office_hours'] }}</strong>
                </div>
            </div>
        @endif
    </div>
</aside>
