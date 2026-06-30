@extends('frontend.layouts.master')
@section('title', app()->getLocale() === 'ar' ? 'الأسئلة الشائعة' : 'FAQs')
@section('meta_title', app()->getLocale() === 'ar' ? 'أسئلة إدارة المرافق والقوى العاملة في السعودية | PSFM' : 'Facility Management & Manpower FAQs Saudi Arabia | PSFM')
@section('meta_description', app()->getLocale() === 'ar' ? 'اعثر على إجابات واضحة حول إدارة المرافق وتوريد القوى العاملة والتنظيف والصيانة وطلبات عروض الأسعار من PSFM في السعودية.' : 'Find clear answers about PSFM facility management, manpower supply, cleaning, maintenance, contracts, and quotation requests in Saudi Arabia.')
@section('meta_keywords', app()->getLocale() === 'ar' ? config('psfm.faq_page.keywords_ar') : config('psfm.faq_page.keywords_en'))
@section('canonical', route('frontend_Faqs_Index'))
@php
    $isArabic = app()->getLocale() === 'ar';
    $localizedUrl = static fn (string $url): string => \App\Support\LocalizedSeoUrl::forLocale($url, app()->getLocale());
    $fallbackFaqs = collect(config('psfm.faq_page.' . ($isArabic ? 'fallback_ar' : 'fallback_en'), []))
        ->map(function (array $faq, int $index) {
            return (object) [
                'id' => 'fallback-' . ($index + 1),
                'title' => $faq['question'] ?? '',
                'description' => '<p>' . e($faq['answer'] ?? '') . '</p>',
            ];
        })
        ->filter(fn ($faq) => filled($faq->title) && filled(strip_tags($faq->description)))
        ->values();
    $displayFaqs = collect($faqs ?? [])->isNotEmpty()
        ? collect($faqs)->values()
        : $fallbackFaqs;
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $displayFaqs->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => strip_tags((string) $faq->title),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => trim(strip_tags((string) $faq->description)),
            ],
        ])->values()->all(),
    ];
    $faqCategoryLabels = $isArabic
        ? [
            'services' => 'الخدمات',
            'coverage' => 'التغطية',
            'quotation' => 'عروض الأسعار',
            'contracts' => 'العقود',
            'support' => 'الدعم',
        ]
        : [
            'services' => 'Services',
            'coverage' => 'Coverage',
            'quotation' => 'Quotation',
            'contracts' => 'Contracts',
            'support' => 'Support',
        ];
    $faqCategoryIcons = [
        'services' => 'fa-screwdriver-wrench',
        'coverage' => 'fa-map-location-dot',
        'quotation' => 'fa-file-signature',
        'contracts' => 'fa-handshake',
        'support' => 'fa-headset',
    ];
    $faqGroups = $displayFaqs->groupBy(function ($faq) {
        $text = \Illuminate\Support\Str::lower(strip_tags((string) $faq->title . ' ' . (string) $faq->description));

        if (\Illuminate\Support\Str::contains($text, ['city', 'cities', 'coverage', 'serve', 'jeddah', 'riyadh', 'dammam', 'khobar', 'مدينة', 'مدن', 'تغطي', 'جدة', 'الرياض', 'الدمام', 'الخبر'])) {
            return 'coverage';
        }

        if (\Illuminate\Support\Str::contains($text, ['quote', 'quotation', 'rfq', 'proposal', 'price', 'pricing', 'عرض', 'سعر', 'تسعير', 'مناقصة'])) {
            return 'quotation';
        }

        if (\Illuminate\Support\Str::contains($text, ['contract', 'monthly', 'annual', 'one-time', 'project', 'عقد', 'شهري', 'سنوي', 'مشروع', 'مرة واحدة'])) {
            return 'contracts';
        }

        if (\Illuminate\Support\Str::contains($text, ['support', 'urgent', 'whatsapp', 'contact', 'متابعة', 'دعم', 'عاجل', 'واتساب', 'تواصل'])) {
            return 'support';
        }

        return 'services';
    })->sortBy(fn ($items, $key) => array_search($key, array_keys($faqCategoryLabels), true))->filter(fn ($items) => $items->isNotEmpty());
@endphp

@push('structured-data')
    @if ($displayFaqs->isNotEmpty())
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="--psfm-breadcrumb-bg: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">{{ $isArabic ? 'الأسئلة الشائعة' : 'FAQs' }}</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ $localizedUrl(route('home_Index')) }}"><i class="far fa-home"></i> {{ $isArabic ? 'الرئيسية' : 'Home' }}</a></li>
                    <li class="active">{{ $isArabic ? 'الأسئلة الشائعة' : 'FAQs' }}</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <section class="bg-cover bg-light py-4 psfm-faq-polish-page">
        <div class="container">
            <div class="psfm-faq-polish-intro">
                <span class="site-title-tagline">{{ $isArabic ? 'مركز إجابات PSFM' : 'PSFM Answer Center' }}</span>
                <h1 class="h2 text-dark">{{ $isArabic ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}</h1>
                <p class="mb-0">{{ $isArabic ? 'راجع الأسئلة الشائعة حول نطاق الخدمات ودعم القوى العاملة والتغطية التشغيلية وآلية استقبال طلبات العملاء.' : 'Review common questions about our service scope, manpower support, operational coverage, and client enquiry process.' }}</p>
            </div>
            <div class="psfm-faq-category-strip" aria-label="{{ $isArabic ? 'تصنيفات الأسئلة الشائعة' : 'FAQ categories' }}">
                @foreach ($faqGroups as $groupKey => $items)
                    <a href="#faq-group-{{ $groupKey }}">
                        <i class="fa-solid {{ $faqCategoryIcons[$groupKey] ?? 'fa-circle-question' }}" aria-hidden="true"></i>
                        <span>{{ $faqCategoryLabels[$groupKey] ?? $groupKey }}</span>
                    </a>
                @endforeach
            </div>
            <div id="accordionExample" class="psfm-faq-group-stack">
            <!-- collapse -->
            {{-- @forelse ($faqs as $key => $faq)
                <div class="btn bg-white text-dark text-left w-100 mb-2" style="text-align: left !important;"
                    data-bs-toggle="collapse" href="#collapseExample{{ $faq->id }}" role="button"
                    aria-expanded="false" aria-controls="collapseExample{{ $faq->id }}">
                    <i class="fa-solid fa-circle-question me-1"></i> {{ $faq->title }}
                </div>
                <div class="collapse mb-3" id="collapseExample{{ $faq->id }}">
                    <div class="card card-body">
                        {!! $faq->description !!}
                    </div>
                </div>
            @empty
                No Data Found!
            @endforelse --}}

            @forelse ($faqGroups as $groupKey => $groupFaqs)
                <section class="psfm-faq-group" id="faq-group-{{ $groupKey }}" aria-labelledby="faq-group-title-{{ $groupKey }}">
                    <div class="psfm-faq-group-head">
                        <span><i class="fa-solid {{ $faqCategoryIcons[$groupKey] ?? 'fa-circle-question' }}" aria-hidden="true"></i>{{ $isArabic ? 'تصنيف الأسئلة' : 'FAQ Category' }}</span>
                        <h2 id="faq-group-title-{{ $groupKey }}">{{ $faqCategoryLabels[$groupKey] ?? $groupKey }}</h2>
                    </div>

                    @foreach ($groupFaqs as $faq)
                        @php
                            $faqIndex = $loop->parent->iteration . '-' . $loop->iteration;
                            $isFirstFaq = $loop->parent->first && $loop->first;
                        @endphp
                        <article class="psfm-faq-item" id="headingFaq{{ $faqIndex }}">
                            <h3 class="mb-0">
                                <button type="button"
                                    class="btn p-0 w-100 d-flex align-items-center text-start text-inherit text-decoration-none {{ $isFirstFaq ? 'active' : 'text-dark collapsed' }}"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFaqs{{ $faqIndex }}" aria-expanded="{{ $isFirstFaq ? 'true' : 'false' }}"
                                    aria-controls="collapseFaqs{{ $faqIndex }}">
                                    <span class="me-auto">{{ $faq->title }}</span>
                                    <span class="collapse-toggle ms-4">
                                        <i class="fe fe-plus text-primary"></i>
                                    </span>
                                </button>
                            </h3>
                            <div id="collapseFaqs{{ $faqIndex }}" class="collapse {{ $isFirstFaq ? 'show' : '' }}"
                                aria-labelledby="headingFaq{{ $faqIndex }}" data-bs-parent="#accordionExample">
                                <div class="psfm-faq-answer">
                                    {!! $faq->description !!}
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            @empty
                <div class="alert alert-warning text-center">
                    <i class="fa-solid fa-exclamation-circle me-2"></i> {{ $isArabic ? 'لا توجد أسئلة شائعة منشورة حالياً.' : 'No frequently asked questions are published yet.' }}
                </div>
            @endforelse
            </div>
        </div>
    </section>

@endsection
