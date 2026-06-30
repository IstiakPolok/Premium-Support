@extends('frontend.layouts.master')
@section('title', app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions')
@section('meta_title', app()->getLocale() === 'ar' ? 'الشروط والأحكام | PSFM' : 'Terms & Conditions | PSFM')
@section('meta_description', app()->getLocale() === 'ar' ? 'راجع شروط وأحكام PSFM لاستخدام الموقع وطلبات الخدمة وعروض الأسعار والتواصل التجاري داخل المملكة العربية السعودية.' : 'Review PSFM terms and conditions for website use, service enquiries, quotation communication, client responsibilities, and Saudi business interactions.')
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
        $localizedHomeUrl = \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale());
        $localizedContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
        $termsBodyText = trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) ($termsCondition->description ?? ''))));
        $termsHasCustomContent = $termsBodyText !== ''
            && !in_array(\Illuminate\Support\Str::lower($termsBodyText), ['description', 'terms condition', 'terms conditions', 'terms and conditions'], true);
        $termsFallbackSections = $termsIsArabic
            ? [
                [
                    'title' => 'استخدام الموقع',
                    'body' => 'يقدم موقع PSFM معلومات تجارية عن إدارة المرافق، توريد القوى العاملة، الصيانة، التنظيف، وخدمات الدعم ذات الصلة في المملكة العربية السعودية. يجب استخدام الموقع لأغراض مهنية ومشروعة فقط.',
                ],
                [
                    'title' => 'الاستفسارات وعروض الأسعار',
                    'body' => 'أي طلب خدمة أو عرض سعر يتم التعامل معه كاستفسار تجاري أولي. لا يصبح نطاق العمل أو السعر أو الجدول الزمني ملزماً إلا بعد مراجعة المتطلبات، تأكيد التفاصيل، واعتماد العرض أو العقد المناسب.',
                ],
                [
                    'title' => 'مسؤوليات العميل والموقع',
                    'body' => 'قد تتطلب الخدمات معلومات دقيقة عن الموقع، الوصول، السلامة، التصاريح، ساعات العمل، ومتطلبات الإشراف. يعتمد التنفيذ المهني على وضوح هذه البيانات وتعاون جميع الأطراف المعنية.',
                ],
                [
                    'title' => 'العلامة التجارية والمحتوى',
                    'body' => 'اسم PSFM وشعارها ومحتوى الموقع والصور والمواد التجارية مملوكة أو مرخصة لشركة الدعم المتميز لإدارة المرافق المحدودة. لا يجوز نسخها أو إعادة نشرها أو استخدامها تجارياً دون موافقة كتابية مسبقة.',
                ],
                [
                    'title' => 'السلامة وجودة الخدمة',
                    'body' => 'تلتزم PSFM بالمهنية والسلامة والجودة والموثوقية. قد تختلف طريقة التنفيذ حسب نطاق الخدمة، حالة الموقع، توفر الموارد، المتطلبات النظامية، واعتمادات العميل.',
                ],
                [
                    'title' => 'الدفع والتواصل',
                    'body' => 'تخضع شروط الدفع والفوترة وأوقات الاستجابة لشروط العرض أو العقد المعتمد. للتوضيح أو المراجعة التجارية، يجب التواصل عبر القنوات الرسمية الموضحة في هذه الصفحة.',
                ],
            ]
            : [
                [
                    'title' => 'Website Use',
                    'body' => 'The PSFM website provides business information about facility management, manpower supply, maintenance, cleaning, and related support services in Saudi Arabia. The website should be used only for professional and lawful purposes.',
                ],
                [
                    'title' => 'Enquiries and Quotations',
                    'body' => 'Any service request or quotation submission is treated as an initial business enquiry. Scope, pricing, manpower allocation, timelines, and service commitments become binding only after requirements are reviewed and an appropriate quotation, purchase order, or contract is approved.',
                ],
                [
                    'title' => 'Client and Site Responsibilities',
                    'body' => 'Service delivery may require accurate information about site conditions, access, safety requirements, permits, working hours, and supervision expectations. Professional execution depends on clear information and cooperation from the relevant parties.',
                ],
                [
                    'title' => 'Brand and Content Ownership',
                    'body' => 'The PSFM name, logo, website content, images, service materials, and commercial wording are owned or licensed by Premium Support Facility Management Company Ltd. They may not be copied, republished, imitated, or used commercially without prior written approval.',
                ],
                [
                    'title' => 'Safety and Service Quality',
                    'body' => 'PSFM operates with a commitment to professionalism, safety, quality, reliability, and long-term partnerships. Delivery methods may vary based on service scope, site condition, resource availability, applicable requirements, and client approvals.',
                ],
                [
                    'title' => 'Payment and Communication',
                    'body' => 'Payment, invoicing, response times, and commercial coordination are governed by the approved quotation or contract. For clarification or commercial review, clients should use the official contact channels shown on this page.',
                ],
            ];
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $termsTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedHomeUrl }}"><i class="far fa-home"></i> {{ $termsHomeLabel }}</a></li>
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
                    <div class="policy-content">
                        @if ($termsHasCustomContent)
                            {!! $termsCondition->description !!}
                        @else
                            @foreach ($termsFallbackSections as $section)
                                <h2>{{ $section['title'] }}</h2>
                                <p>{{ $section['body'] }}</p>
                            @endforeach
                        @endif
                    </div>
                </article>

                <aside class="psfm-policy-aside" aria-label="{{ $termsAsideTitle }}">
                    <h2>{{ $termsAsideTitle }}</h2>
                    <p>{{ $termsAsideCopy }}</p>
                    <div class="psfm-policy-action-list">
                        <a href="{{ $localizedContactUrl }}"><i class="far fa-file-signature" aria-hidden="true"></i> {{ $termsIsArabic ? 'طلب عرض سعر' : 'Request a Quote' }}</a>
                        <a href="mailto:{{ $contact['email'] ?? 'info@premium-sa.com' }}"><i class="far fa-envelope" aria-hidden="true"></i> <bdi dir="ltr">{{ $contact['email'] ?? 'info@premium-sa.com' }}</bdi></a>
                        <a href="tel:{{ $contact['phone_href'] ?? '+966126969308' }}" data-psfm-event="call_click" data-psfm-cta="terms_conditions_call"><i class="fas fa-phone-alt" aria-hidden="true"></i> <bdi dir="ltr">{{ $contact['phone_display'] ?? '+966 12 696 9308' }}</bdi></a>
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
