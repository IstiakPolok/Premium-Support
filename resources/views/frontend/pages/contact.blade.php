@extends('frontend.layouts.master')
@section('title', __('site.navigation.contact'))
@section('meta_title', app()->getLocale() === 'ar'
    ? 'تواصل مع PSFM جدة | عروض إدارة المرافق والقوى العاملة'
    : 'Contact PSFM Jeddah | Facility & Manpower Quote')
@section('meta_description', app()->getLocale() === 'ar'
    ? 'تواصل مع PSFM في جدة لطلب إدارة مرافق وقوى عاملة وتنظيف وصيانة وHVAC وMEP وأعمال مدنية في السعودية مع دعم 24/7.'
    : 'Contact PSFM in Jeddah for facility management, manpower, cleaning, HVAC, MEP, civil works, contracting support, and 24/7 support in Saudi Arabia.')
@section('meta_keywords', app()->getLocale() === 'ar'
    ? 'تواصل PSFM جدة, طلب عرض سعر إدارة مرافق جدة, عرض سعر توريد عمالة السعودية, خدمات تنظيف جدة, صيانة HVAC جدة, صيانة مباني السعودية'
    : 'contact PSFM Jeddah, facility management quote Jeddah, manpower supply quote Saudi Arabia, cleaning services quote Jeddah, HVAC maintenance quote Jeddah, building maintenance Saudi Arabia')
@section('canonical', route('frontend_Contact_Index'))
@php
    $contactFaqs = app()->getLocale() === 'ar'
        ? [
            [
                'question' => 'كيف أطلب عرض سعر من PSFM؟',
                'answer' => 'يمكنكم إرسال الطلب عبر نموذج التواصل أو واتساب مع توضيح نوع الخدمة والموقع وحجم النطاق المطلوب. لطلبات IFM المتكاملة، يرجى توضيح مكافحة الحشرات وصيانة HVAC الشهرية الفعلية والطوارئ والمعدات والمستهلكات ولوجستيات الموقع.',
            ],
            [
                'question' => 'ما تفاصيل النطاق المطلوبة لعروض IFM الشاملة؟',
                'answer' => 'يفضل توضيح هل الطلب عمالة فقط أم عرض شامل، ثم تحديد مكافحة الحشرات، صيانة HVAC الشهرية، خدمات الطوارئ، بدائل العمالة، المعدات، المستهلكات، السكن، النقل، التصاريح، والدخول للموقع.',
            ],
            [
                'question' => 'هل توفر PSFM زيارة موقع قبل عرض السعر؟',
                'answer' => 'نعم، تدعم PSFM مراجعة النطاق وزيارات الموقع للمشاريع والمنشآت التجارية عند الحاجة، خصوصا لعقود إدارة المرافق والتنظيف والصيانة وتوريد القوى العاملة.',
            ],
            [
                'question' => 'هل يمكن طلب دعم عاجل عبر واتساب؟',
                'answer' => 'نعم، يمكن استخدام واتساب أو الاتصال المباشر لطلبات الصيانة العاجلة أو احتياجات القوى العاملة السريعة، وسيتم توجيه الطلب للفريق المختص حسب المدينة ونوع الخدمة.',
            ],
            [
                'question' => 'ما المدن والقطاعات التي تغطيها PSFM؟',
                'answer' => 'تدعم PSFM العملاء في جدة والرياض والدمام والخبر ومناطق رئيسية أخرى في السعودية للمنشآت التجارية والفنادق والمستودعات والمجمعات السكنية والمصانع والمشاريع.',
            ],
        ]
        : [
            [
                'question' => 'How can I request a quotation from PSFM?',
                'answer' => 'You can submit the contact form or message PSFM on WhatsApp with the service type, location, site size, and required scope. For turnkey IFM, clarify pest control, actual monthly HVAC preventive maintenance, contingency services, equipment, consumables, and remote-site logistics.',
            ],
            [
                'question' => 'What scope details are needed for all-inclusive IFM quotations?',
                'answer' => 'Confirm whether the RFQ is manpower-only or turnkey IFM, then list pest control, monthly HVAC PPM, contingency callouts, replacement manpower, equipment, consumables, accommodation, transport, permits, and site access requirements.',
            ],
            [
                'question' => 'Can PSFM arrange a site visit before quotation?',
                'answer' => 'Yes. PSFM supports scope reviews and site visits for projects and commercial facilities when needed, especially for facility management, cleaning, maintenance, and manpower supply contracts.',
            ],
            [
                'question' => 'Can urgent support be requested by WhatsApp?',
                'answer' => 'Yes. WhatsApp and direct calls can be used for urgent maintenance requests or fast workforce requirements. PSFM routes the request to the relevant team by city and service type.',
            ],
            [
                'question' => 'Which cities and sectors does PSFM cover?',
                'answer' => 'PSFM supports clients in Jeddah, Riyadh, Dammam, Khobar, and other major Saudi locations for offices, hotels, warehouses, residential compounds, factories, retail sites, and project facilities.',
            ],
        ];
@endphp
@push('structured-data')
    @php
        $contactFaqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($contactFaqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ])->values()->all(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($contactFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
@section('content')
    @php
        $contact = config('psfm.contact');
        $headOfficeHoursRows = app(\App\Services\GoogleBusinessProfileHoursService::class)->officeHoursRows();
        $coverageCities = __('site.contact.coverage_cities');
        $coverageCities = is_array($coverageCities) ? $coverageCities : [];
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb psfm-corporate-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ __('site.navigation.contact') }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> {{ __('site.navigation.home') }}</a></li>
                    <li class="active">{{ __('site.navigation.contact') }}</li>
                </ul>
                <p class="psfm-breadcrumb-summary">
                    {{ app()->getLocale() === 'ar'
                        ? 'تواصل مع فريق PSFM في جدة لطلب عرض سعر أو مراجعة نطاق خدمات إدارة المرافق والقوى العاملة والصيانة.'
                        : 'Contact the PSFM team in Jeddah to request a quote or review your facility management, manpower, and maintenance scope.' }}
                </p>
                <div class="psfm-breadcrumb-chips" aria-label="{{ app()->getLocale() === 'ar' ? 'مسارات التواصل' : 'Contact options' }}">
                    <span><i class="fa-solid fa-file-signature"></i>{{ __('site.buttons.request_quote') }}</span>
                    <span><i class="fab fa-whatsapp"></i>{{ __('site.buttons.whatsapp_now') }}</span>
                    <span><i class="fa-solid fa-headset"></i>{{ app()->getLocale() === 'ar' ? 'دعم العملاء في السعودية' : 'Saudi Client Support' }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}



    <div class="contact-area py-120 psfm-contact-page">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-page-intro">
                    <span class="site-title-tagline">{{ __('site.contact.page_tagline') }}</span>
                    <h1 class="site-title">{{ __('site.contact.page_title') }}</h1>
                    <p>
                        {{ __('site.contact.page_intro') }}
                    </p>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-md-4">
                        <div class="contact-content">
                            <div class="contact-content-header">
                                <h2>{{ __('site.contact.details_title') }}</h2>
                                <p>{{ __('site.contact.service_area_statement') }}</p>
                            </div>
                            <div class="contact-info">
                                <div class="contact-info-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-info-content">
                                    <span class="contact-info-label">{{ __('site.contact.office') }}</span>
                                    <p>{{ $contact['display_address'] ?? $contact['office'] }}</p>
                                </div>
                            </div>
                            <div class="contact-info">
                                <div class="contact-info-icon">
                                    <i class="fal fa-phone"></i>
                                </div>
                                <div class="contact-info-content">
                                    <p class="psfm-phone-support-stack">
                                        <a href="tel:{{ $contact['phone_href'] }}" data-psfm-event="call_click" data-psfm-cta="contact_details_call">
                                            <span class="d-block">{{ $contact['phone_display'] }}</span>
                                        </a>
                                        <span class="psfm-contact-support-line"><i class="fas fa-headset" aria-hidden="true"></i>{{ app()->getLocale() === 'ar' ? 'خدمة العملاء على مدار الساعة' : '24/7 Customer Service' }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="contact-info">
                                <div class="contact-info-icon">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div class="contact-info-content">
                                    <span class="contact-info-label">{{ __('site.contact.whatsapp') }}</span>
                                    <p><a href="https://wa.me/{{ $contact['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="contact_details_whatsapp">{{ $contact['whatsapp_display'] }}</a></p>
                                </div>
                            </div>
                            <div class="contact-info">
                                <div class="contact-info-icon">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="contact-info-content">
                                    <span class="contact-info-label">{{ __('site.contact.email') }}</span>
                                    <p>
                                        <span class="contact-email-label">{{ app()->getLocale() === 'ar' ? 'الاستفسارات العامة' : 'General enquiries' }}</span>
                                        <a href="mailto:{{ $contact['email'] }}" data-psfm-event="email_click" data-psfm-cta="contact_general_email">{{ $contact['email'] }}</a>
                                    </p>
                                    @if (!empty($contact['secondary_email']))
                                        <p>
                                            <span class="contact-email-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني البديل' : 'Secondary email' }}</span>
                                            <a href="mailto:{{ $contact['secondary_email'] }}" data-psfm-event="email_click" data-psfm-cta="contact_secondary_email">{{ $contact['secondary_email'] }}</a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            @include('frontend.component.head-office-hours', ['variant' => 'contact', 'hoursRows' => $headOfficeHoursRows])
                        </div>
                    </div>
                    <div class="col-md-8 align-self-center">
                        <div class="contact-form">
                            <div class="contact-form-header">
                                <h2>{{ __('site.contact.form_title') }}</h2>
                                <p>
                                    {{ __('site.contact.form_intro') }}
                                </p>
                            </div>
                            {{-- <form method="post" action="https://live.themewild.com/spacex/assets/php/contact.php"
                                id="contact-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="name"
                                                placeholder="Your Name" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input type="email" class="form-control" name="email"
                                                placeholder="Your Email" required="">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="subject" placeholder="Your Subject"
                                        required="">
                                </div>
                                <div class="form-group">
                                    <textarea name="message" cols="30" rows="5" class="form-control" placeholder="Write Your Message"></textarea>
                                </div>
                                <button type="submit" class="theme-btn">Send
                                    Message <i class="far fa-paper-plane"></i></button>
                                <div class="col-md-12 mt-3">
                                    <div class="form-messege text-success"></div>
                                </div>
                            </form> --}}


                            @include('frontend.component.contact-form')

                        </div>
                    </div>

                    <div class="col-12">
                        <div class="contact-coverage-card">
                            <div>
                                <span class="site-title-tagline">{{ __('site.locations.index_tagline') }}</span>
                                <h2>{{ __('site.contact.coverage_title') }}</h2>
                                <p>{{ __('site.contact.service_area_statement') }}</p>
                                <p class="contact-coverage-note">{{ __('site.contact.coverage_note') }}</p>
                            </div>
                            @if (!empty($coverageCities))
                                <div class="contact-city-cloud" aria-label="{{ __('site.contact.coverage_title') }}">
                                    @foreach ($coverageCities as $city)
                                        <span>{{ $city }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-12">
                        @include('frontend.component.corporate-readiness', [
                            'embedded' => true,
                            'variant' => 'contact',
                            'title' => app()->getLocale() === 'ar'
                                ? 'جهز تفاصيل الطلب ليتم التواصل معك بشكل أسرع'
                                : 'Prepare Your Requirement for Faster PSFM Follow-Up',
                            'intro' => app()->getLocale() === 'ar'
                                ? 'يساعد نموذج التواصل فريق PSFM في جدة على مراجعة المدينة، نوع الخدمة، حجم النطاق، مدة العقد، ومتطلبات الموقع قبل تحديد مسار العرض أو زيارة الموقع.'
                                : 'The contact form helps PSFM’s Jeddah team review the city, service type, scope size, contract duration, and site requirements before confirming a quotation or site-visit path.',
                            'ctaUrl' => route('frontend_Contact_Index') . '?purpose=quotation-readiness',
                        ])
                    </div>

                    <div class="col-12">
                        <div class="seo-faq-card contact-faq-card">
                            <div class="seo-section-heading">
                                <span class="seo-kicker">{{ app()->getLocale() === 'ar' ? 'استشارات عروض الأسعار' : 'Proposal Support' }}</span>
                                <h2 class="seo-section-title">{{ app()->getLocale() === 'ar' ? 'أسئلة شائعة قبل التواصل مع PSFM' : 'Contact PSFM FAQ for Facility and Workforce Support' }}</h2>
                                <p>{{ app()->getLocale() === 'ar' ? 'إجابات سريعة تساعد فرق المشتريات والتشغيل على طلب عرض سعر أو زيارة موقع أو دعم عاجل.' : 'Quick answers for procurement and operations teams requesting quotations, site visits, WhatsApp support, or Saudi service coverage.' }}</p>
                            </div>
                            <div class="seo-link-grid contact-faq-grid">
                                @foreach ($contactFaqs as $faq)
                                    <article class="seo-link-card contact-faq-item">
                                        <h3>{{ $faq['question'] }}</h3>
                                        <p>{{ $faq['answer'] }}</p>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="map mt-5">

                        <h3>{{ __('site.contact.head_office') }}</h3>
                        <p>
                            {{ $contact['display_address'] ?? $contact['office'] }}
                        </p>
                        <br>

                        <iframe
                            title="{{ app()->getLocale() === 'ar' ? 'خريطة موقع مكتب PSFM في جدة' : 'Map to PSFM head office in Jeddah' }}"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3710.2766944302157!2d39.1792774!3d21.57512!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15c3d1059d18fe27%3A0xfa206db8e3db79de!2zUHJlbWl1bSBTdXBwb3J0IEZhY2lsaXR5IE1hbmFnZW1lbnQgTHRkINi02LHZg9ipINio2LHZitmF2YrZiNmFINiz2KjZiNix2Kog2YHYs9mK2YTZitiq2Yog2YXZhtmK2KzZhdmG2Kog2KfZhNmF2K3Yr9mI2K_YqQ!5e0!3m2!1sen!2sbd!4v1758231334262!5m2!1sen!2sbd"
                            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
