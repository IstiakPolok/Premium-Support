@extends('frontend.layouts.master')
@section('title', app()->getLocale() === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy')
@section('meta_title', app()->getLocale() === 'ar' ? 'سياسة الخصوصية لخدمات PSFM في السعودية' : 'Privacy Policy for PSFM Saudi Facility Services')
@section('meta_description', app()->getLocale() === 'ar' ? 'راجع سياسة الخصوصية لخدمات PSFM في إدارة المرافق وتوريد القوى العاملة والدعم الفني في المملكة العربية السعودية.' : 'Review the privacy policy for PSFM facility management, manpower supply, and technical support services in Saudi Arabia.')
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
        $localizedHomeUrl = \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale());
        $localizedContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
        $privacyBodyText = trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) ($privacyPolicy->description ?? ''))));
        $privacyHasCustomContent = $privacyBodyText !== ''
            && !in_array(\Illuminate\Support\Str::lower($privacyBodyText), ['description', 'privacy policy'], true);
        $privacyFallbackSections = $privacyIsArabic
            ? [
                [
                    'title' => 'المعلومات التي نتعامل معها',
                    'body' => 'قد نتعامل مع بيانات الاتصال، تفاصيل طلبات عروض الأسعار، معلومات التوظيف، تسجيلات الموردين، ومراسلات الخدمة التي يرسلها العميل أو المرشح أو المورد عبر نماذج ومساعد PSFM الذكي.',
                ],
                [
                    'title' => 'كيف تستخدم PSFM المعلومات',
                    'body' => 'تستخدم PSFM هذه المعلومات للتواصل التجاري، دراسة نطاق الخدمة، إعداد عروض الأسعار، متابعة الطلبات، تحسين تجربة الموقع، ودعم جودة وسلامة العمليات داخل المملكة العربية السعودية.',
                ],
                [
                    'title' => 'المشاركة والحماية',
                    'body' => 'لا تبيع PSFM بيانات الزوار. قد تتم مشاركة المعلومات داخلياً مع الفرق المختصة أو مع مزودي خدمة موثوقين عند الحاجة لتقديم الخدمة أو الامتثال للمتطلبات النظامية.',
                ],
                [
                    'title' => 'ملفات تعريف الارتباط والتحليلات',
                    'body' => 'قد يستخدم الموقع ملفات تعريف الارتباط وأدوات التحليل لفهم أداء الصفحات وتجربة المستخدم وفعالية قنوات التواصل، مع الحفاظ على الاستخدام التجاري المشروع والآمن.',
                ],
                [
                    'title' => 'حقوق التحديث والاستفسار',
                    'body' => 'يمكن لأصحاب العلاقة طلب تحديث أو تصحيح معلوماتهم عبر قنوات التواصل الرسمية الموضحة في هذه الصفحة. ستتعامل PSFM مع الطلبات بمهنية ووفق متطلبات العمل والامتثال ذات الصلة.',
                ],
            ]
            : [
                [
                    'title' => 'Information We Handle',
                    'body' => 'PSFM may handle contact details, RFQ scope information, recruitment submissions, vendor registrations, service messages, and AI assistant enquiries shared by clients, candidates, suppliers, and website visitors.',
                ],
                [
                    'title' => 'How PSFM Uses Information',
                    'body' => 'Information is used for business communication, service scoping, quotation preparation, enquiry follow-up, website experience improvement, and safe operational support across Saudi Arabia.',
                ],
                [
                    'title' => 'Sharing and Protection',
                    'body' => 'PSFM does not sell visitor information. Information may be shared with authorized PSFM teams or trusted service providers where required to respond, deliver support, maintain records, or meet applicable business obligations.',
                ],
                [
                    'title' => 'Cookies and Analytics',
                    'body' => 'The website may use cookies and analytics tools to understand page performance, user experience, and enquiry-channel effectiveness while supporting legitimate and secure business operations.',
                ],
                [
                    'title' => 'Updates and Enquiries',
                    'body' => 'Clients, candidates, suppliers, and website users may request updates or corrections through the official contact channels on this page. PSFM reviews such requests professionally and in line with relevant business and compliance requirements.',
                ],
            ];
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $privacyTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedHomeUrl }}"><i class="far fa-home"></i> {{ $privacyHomeLabel }}</a></li>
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
                    <div class="policy-content">
                        @if ($privacyHasCustomContent)
                            {!! $privacyPolicy->description !!}
                        @else
                            @foreach ($privacyFallbackSections as $section)
                                <h2>{{ $section['title'] }}</h2>
                                <p>{{ $section['body'] }}</p>
                            @endforeach
                        @endif
                    </div>
                </article>

                <aside class="psfm-policy-aside" aria-label="{{ $privacyAsideTitle }}">
                    <h2>{{ $privacyAsideTitle }}</h2>
                    <p>{{ $privacyAsideCopy }}</p>
                    <div class="psfm-policy-action-list">
                        <a href="{{ $localizedContactUrl }}"><i class="far fa-file-signature" aria-hidden="true"></i> {{ $privacyIsArabic ? 'طلب دعم' : 'Request Support' }}</a>
                        <a href="mailto:{{ $contact['email'] ?? 'info@premium-sa.com' }}"><i class="far fa-envelope" aria-hidden="true"></i> <bdi dir="ltr">{{ $contact['email'] ?? 'info@premium-sa.com' }}</bdi></a>
                        <a href="tel:{{ $contact['phone_href'] ?? '+966126969308' }}" data-psfm-event="call_click" data-psfm-cta="privacy_policy_call"><i class="fas fa-phone-alt" aria-hidden="true"></i> <bdi dir="ltr">{{ $contact['phone_display'] ?? '+966 12 696 9308' }}</bdi></a>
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
