@php
    $isArabic = app()->getLocale() === 'ar';
    $embedded = $embedded ?? false;
    $variant = $variant ?? 'default';
    $title = $title ?? ($isArabic
        ? 'جاهزية مؤسسية قبل عرض السعر'
        : 'Procurement-Ready Support Before Quotation');
    $intro = $intro ?? ($isArabic
        ? 'تساعد PSFM فرق المشتريات والتشغيل على تحويل احتياج الخدمة إلى نطاق واضح يشمل الموقع، القوى العاملة، مستوى الإشراف، السلامة، وجدول الاستجابة قبل إعداد العرض.'
        : 'PSFM helps procurement and operations teams turn a service requirement into a clear scope covering site conditions, manpower, supervision, safety, and response expectations before quotation.');
    $ctaUrl = $ctaUrl ?? \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale());
    $secondaryUrl = $secondaryUrl ?? \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'facility-management-company-jeddah'), app()->getLocale());
    $showChecklist = $showChecklist ?? true;
    $eyebrow = $eyebrow ?? ($isArabic ? 'مسار مراجعة احترافي' : 'Professional Review Path');

    $readinessCards = $readinessCards ?? ($isArabic
        ? [
            ['icon' => 'fa-clipboard-check', 'title' => 'مراجعة النطاق', 'body' => 'تحديد الخدمة، المدينة، نوع المنشأة، ساعات التشغيل، والأولوية قبل التسعير.'],
            ['icon' => 'fa-users-gear', 'title' => 'تخطيط القوى العاملة', 'body' => 'مراجعة الأدوار، العدد، مدة العقد، ونموذج الحشد المناسب للموقع.'],
            ['icon' => 'fa-user-shield', 'title' => 'الإشراف والجودة', 'body' => 'توضيح احتياج الإشراف، التقارير، ومعايير الجودة المطلوبة للعمليات اليومية.'],
            ['icon' => 'fa-shield-halved', 'title' => 'السلامة والدخول', 'body' => 'مراعاة متطلبات السلامة، تصاريح الدخول، وبيئة العمل قبل بدء الخدمة.'],
        ]
        : [
            ['icon' => 'fa-clipboard-check', 'title' => 'Scope Review', 'body' => 'Confirm service type, city, facility type, operating hours, and priority before pricing.'],
            ['icon' => 'fa-users-gear', 'title' => 'Manpower Planning', 'body' => 'Review roles, quantity, contract duration, and the right mobilization model for the site.'],
            ['icon' => 'fa-user-shield', 'title' => 'Supervision & Quality', 'body' => 'Clarify supervision needs, reporting rhythm, and quality standards for daily operations.'],
            ['icon' => 'fa-shield-halved', 'title' => 'Safety & Access', 'body' => 'Consider safety requirements, access controls, and worksite conditions before service starts.'],
        ]);

    $checklistItems = $checklistItems ?? ($isArabic
        ? [
            'المدينة وموقع المنشأة أو المشروع.',
            'نوع الخدمة المطلوبة وحجم النطاق.',
            'عدد العمالة أو الفنيين عند الحاجة.',
            'ساعات التشغيل، مدة العقد، وتاريخ البدء المتوقع.',
            'متطلبات السلامة أو الدخول أو التصاريح.',
        ]
        : [
            'City and facility or project location.',
            'Required service type and scope size.',
            'Manpower or technician quantity if needed.',
            'Operating hours, contract duration, and expected start date.',
            'Safety, access, or permit requirements.',
        ]);

    $jeddahLinks = $jeddahLinks ?? ($isArabic
        ? [
            ['label' => 'إدارة المرافق في جدة', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'facility-management-company-jeddah'), 'ar')],
            ['label' => 'توريد القوى العاملة في جدة', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'manpower-supply-company-jeddah'), 'ar')],
            ['label' => 'التنظيف التجاري في جدة', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'commercial-cleaning-services-jeddah'), 'ar')],
            ['label' => 'تواصل مع PSFM', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), 'ar')],
        ]
        : [
            ['label' => 'Facility Management in Jeddah', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'facility-management-company-jeddah'), app()->getLocale())],
            ['label' => 'Manpower Supply in Jeddah', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'manpower-supply-company-jeddah'), app()->getLocale())],
            ['label' => 'Commercial Cleaning in Jeddah', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Locations_Single', 'commercial-cleaning-services-jeddah'), app()->getLocale())],
            ['label' => 'Contact PSFM', 'url' => \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), app()->getLocale())],
        ]);
@endphp

@if (! $embedded)
    <section class="seo-section pt-0 psfm-corporate-readiness-section psfm-corporate-readiness-{{ $variant }}">
        <div class="container">
@endif
            <div class="psfm-corporate-readiness-card">
                <div class="psfm-corporate-readiness-head">
                    <span class="seo-kicker">{{ $eyebrow }}</span>
                    <h2 class="seo-section-title">{{ $title }}</h2>
                    <p>{{ $intro }}</p>
                </div>

                <div class="psfm-corporate-readiness-grid">
                    @foreach ($readinessCards as $card)
                        <article class="psfm-corporate-readiness-item">
                            <span><i class="fa-solid {{ $card['icon'] }}"></i></span>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['body'] }}</p>
                        </article>
                    @endforeach
                </div>

                @if ($showChecklist)
                    <div class="psfm-corporate-quote-checklist">
                        <div>
                            <h3>{{ $isArabic ? 'ما الذي يفضل مشاركته قبل طلب العرض؟' : 'What to Share Before Requesting a Quote' }}</h3>
                            <p>{{ $isArabic ? 'كلما كان نطاق الطلب أوضح، أصبح مسار المراجعة والحشد وعرض السعر أكثر دقة.' : 'The clearer the requirement, the stronger the review, mobilization, and quotation path.' }}</p>
                        </div>
                        <ul>
                            @foreach ($checklistItems as $item)
                                <li><i class="fa-solid fa-circle-check"></i>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="psfm-corporate-readiness-footer">
                    <div class="psfm-corporate-link-row" aria-label="{{ $isArabic ? 'روابط ذات صلة في جدة' : 'Related Jeddah service links' }}">
                        @foreach ($jeddahLinks as $link)
                            @php
                                $linkEvent = str_contains($link['url'], 'contact') ? 'quote_click' : 'city_page_click';
                            @endphp
                            <a href="{{ $link['url'] }}" data-psfm-event="{{ $linkEvent }}" @if ($linkEvent === 'city_page_click') data-psfm-track-only="1" @endif data-psfm-cta="corporate_readiness_related_link_{{ $loop->iteration }}">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                    <div class="psfm-corporate-cta-row">
                        <a href="{{ $ctaUrl }}" class="theme-btn" data-psfm-event="quote_click" data-psfm-cta="corporate_readiness_quote">
                            {{ __('site.buttons.request_quote') }} <i class="far fa-arrow-right"></i>
                        </a>
                        <a href="{{ $secondaryUrl }}" class="theme-btn theme-btn-white" data-psfm-event="city_page_click" data-psfm-track-only="1" data-psfm-cta="corporate_readiness_jeddah_support">
                            {{ $isArabic ? 'دعم جدة' : 'Jeddah Support' }} <i class="far fa-map-marker-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
@if (! $embedded)
        </div>
    </section>
@endif
