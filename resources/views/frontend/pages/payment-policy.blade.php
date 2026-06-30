@extends('frontend.layouts.master')
@section('title', app()->getLocale() === 'ar' ? 'سياسة الدفع' : 'Payment Policy')
@section('meta_title', app()->getLocale() === 'ar' ? 'سياسة الدفع لعروض خدمات PSFM في السعودية' : 'Payment Policy for PSFM Service Quotations in Saudi Arabia')
@section('meta_description', app()->getLocale() === 'ar' ? 'راجع سياسة الدفع لدى PSFM لعروض الأسعار والتنسيق التجاري والفواتير وشروط التعاقد مع العملاء في المملكة العربية السعودية.' : 'Review PSFM payment policy for service quotations, commercial coordination, invoice communication, and client engagement terms in Saudi Arabia.')
@section('canonical', route('frontend_PaymentPolicy_Index'))
@push('page-styles')
    @include('frontend.pages.partials.policy-page-styles')
@endpush
@section('content')
    @php
        $contact = config('psfm.contact');
        $paymentIsArabic = app()->getLocale() === 'ar';
        $paymentTitle = $paymentIsArabic ? 'سياسة الدفع' : 'Payment Policy';
        $paymentHomeLabel = $paymentIsArabic ? 'الرئيسية' : 'Home';
        $paymentIntro = $paymentIsArabic
            ? 'راجع سياسة الدفع والفوترة المرتبطة بعروض أسعار PSFM والعقود والخدمات المعتمدة.'
            : 'Review the payment and billing policy relevant to PSFM quotations, contracts, and approved service engagements.';
        $paymentAsideTitle = $paymentIsArabic ? 'دعم الفوترة' : 'Billing Support';
        $paymentAsideCopy = $paymentIsArabic
            ? 'للاستفسار عن الفواتير أو تأكيد الدفع أو شروط العرض، تواصل مع فريق PSFM عبر القنوات الرسمية.'
            : 'For invoice questions, payment confirmation, or quotation terms, contact PSFM through the official channels below.';
        $paymentReview = $paymentIsArabic ? 'آخر مراجعة: 28 يونيو 2026' : 'Last reviewed: 28 June 2026';
        $paymentScope = $paymentIsArabic ? 'النطاق: عروض الأسعار، الفواتير، الدفعات، العقود، والخدمات المعتمدة.' : 'Scope: quotations, invoices, payments, contracts, and approved service engagements.';
        $localizedHomeUrl = \App\Support\LocalizedSeoUrl::forLocale(route('home_Index'), app()->getLocale());
        $localizedContactUrl = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
        $paymentBodyText = trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) ($paymentPolicy->description ?? ''))));
        $paymentHasCustomContent = $paymentBodyText !== ''
            && !in_array(\Illuminate\Support\Str::lower($paymentBodyText), ['description', 'payment policy'], true);
        $paymentFallbackSections = $paymentIsArabic
            ? [
                [
                    'title' => 'تعليمات الدفع الرسمية',
                    'body' => 'يجب الاعتماد فقط على تعليمات الدفع الصادرة من عرض سعر أو فاتورة أو عقد رسمي من PSFM أو قناة تواصل معتمدة من الشركة.',
                ],
                [
                    'title' => 'الفواتير والتأكيد',
                    'body' => 'تخضع الفواتير وشروط الدفع للعرض أو العقد المعتمد. قد تطلب PSFM إثبات التحويل أو تأكيد الدفع لمطابقة الحسابات وتفعيل الخدمة أو استمرارها.',
                ],
                [
                    'title' => 'حماية بيانات الدفع',
                    'body' => 'لا تطلب PSFM من العملاء مشاركة بيانات البطاقات عبر نماذج الموقع العامة أو الرسائل الاجتماعية غير الرسمية. يجب مراجعة أي تعليمات دفع غير واضحة مع فريق PSFM عبر القنوات الرسمية.',
                ],
                [
                    'title' => 'الدعم التجاري',
                    'body' => 'للاستفسار عن شروط الدفع أو الفواتير أو تأكيد السداد، يمكن التواصل مع فريق PSFM عبر بيانات الاتصال الرسمية الموضحة في هذه الصفحة.',
                ],
            ]
            : [
                [
                    'title' => 'Official Payment Instructions',
                    'body' => 'Clients should rely only on payment instructions issued through an official PSFM quotation, invoice, contract, or authorized company communication channel.',
                ],
                [
                    'title' => 'Invoices and Confirmation',
                    'body' => 'Invoices and payment terms are governed by the approved quotation or contract. PSFM may request transfer proof or payment confirmation to reconcile accounts and activate or continue service delivery.',
                ],
                [
                    'title' => 'Payment Data Protection',
                    'body' => 'PSFM does not ask clients to share card details through public website forms or informal social messages. Any unclear payment instruction should be verified with the PSFM team through official channels.',
                ],
                [
                    'title' => 'Commercial Support',
                    'body' => 'For payment terms, invoice questions, or payment confirmation, contact PSFM through the official contact details shown on this page.',
                ],
            ];
    @endphp

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $paymentTitle }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedHomeUrl }}"><i class="far fa-home"></i> {{ $paymentHomeLabel }}</a></li>
                    <li class="active">{{ $paymentTitle }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <section class="psfm-policy-section">
        <div class="container">
            <div class="psfm-policy-layout">
                <article class="psfm-policy-card">
                    <span class="psfm-policy-kicker">{{ $paymentIsArabic ? 'PSFM' : 'PSFM Policy' }}</span>
                    <h1 class="h2 text-dark mt-2">{{ $paymentTitle }}</h1>
                    <p class="psfm-policy-intro">{{ $paymentIntro }}</p>
                    <div class="policy-content">
                        @if ($paymentHasCustomContent)
                            {!! $paymentPolicy->description !!}
                        @else
                            @foreach ($paymentFallbackSections as $section)
                                <h2>{{ $section['title'] }}</h2>
                                <p>{{ $section['body'] }}</p>
                            @endforeach
                        @endif
                    </div>
                </article>

                <aside class="psfm-policy-aside" aria-label="{{ $paymentAsideTitle }}">
                    <h2>{{ $paymentAsideTitle }}</h2>
                    <p>{{ $paymentAsideCopy }}</p>
                    <div class="psfm-policy-action-list">
                        <a href="{{ $localizedContactUrl }}"><i class="far fa-file-invoice-dollar" aria-hidden="true"></i> {{ $paymentIsArabic ? 'طلب دعم الفوترة' : 'Request Billing Support' }}</a>
                        <a href="mailto:{{ $contact['email'] ?? 'info@premium-sa.com' }}"><i class="far fa-envelope" aria-hidden="true"></i> <bdi dir="ltr">{{ $contact['email'] ?? 'info@premium-sa.com' }}</bdi></a>
                        <a href="tel:{{ $contact['phone_href'] ?? '+966126969308' }}" data-psfm-event="call_click" data-psfm-cta="payment_policy_call"><i class="fas fa-phone-alt" aria-hidden="true"></i> <bdi dir="ltr">{{ $contact['phone_display'] ?? '+966 12 696 9308' }}</bdi></a>
                    </div>
                    <div class="psfm-policy-meta">
                        <span><i class="far fa-calendar-check" aria-hidden="true"></i> {{ $paymentReview }}</span>
                        <span><i class="far fa-credit-card" aria-hidden="true"></i> {{ $paymentScope }}</span>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@endsection
