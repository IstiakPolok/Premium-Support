@php
    $contact = config('psfm.contact');
@endphp

<section class="bg-dark py-5">
    <div class="container py-4">
        <div class="text-center text-light mx-auto" style="max-width: 760px;">
            <h2 class="text-light">Contact Premium Support Facility Management Ltd</h2>
            <p class="mb-0">
                For facility management, manpower supply, cleaning, maintenance, AC/HVAC, civil works, electrical,
                plumbing, logistics manpower, or contracting support enquiries, use the official PSFM contact details below.
            </p>
        </div>

        <div class="row g-3 mt-4 justify-content-center">
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-3 shadow-sm">
                    <div class="card-body">
                        <div class="psfm-phone-support-stack text-dark">
                            <a href="tel:{{ $contact['phone_href'] }}" class="text-dark" data-psfm-event="call_click" data-psfm-cta="shared_contact_card_call">
                                <i class="far fa-phone me-2"></i>
                                <span class="d-block">{{ $contact['phone_display'] }}</span>
                            </a>
                        </div>
                        <div class="psfm-contact-support-standalone text-dark mt-3" role="note">
                            <i class="fa-solid fa-headset" aria-hidden="true"></i>
                            <span>{{ __('site.contact.support_line') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-3 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6">Business WhatsApp</h3>
                        <a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="text-dark" data-psfm-event="whatsapp_click" data-psfm-cta="shared_contact_card_whatsapp">
                            {{ $contact['whatsapp_display'] }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-3 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6">Email Address</h3>
                        <a href="mailto:{{ $contact['email'] }}" class="text-dark" data-psfm-event="email_click" data-psfm-cta="shared_contact_card_primary_email">{{ $contact['email'] }}</a>
                        @if (!empty($contact['secondary_email']))
                            <br>
                            <a href="mailto:{{ $contact['secondary_email'] }}" class="text-dark" data-psfm-event="email_click" data-psfm-cta="shared_contact_card_secondary_email">{{ $contact['secondary_email'] }}</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 border-0 rounded-3 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6">Head Office</h3>
                        <p class="mb-0 text-dark">{{ $contact['office'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
