@php
    $aiLocale = app()->getLocale() === 'ar' ? 'ar' : 'en';
    $isAiRtl = $aiLocale === 'ar';
    $aiContact = config('psfm.contact');
    $aiWhatsAppNumber = \App\Support\WhatsAppLink::cleanNumber(
        $aiContact['assistant_whatsapp_href'] ?? ($aiContact['whatsapp_href'] ?? null)
    );
    $aiWhatsAppUrl = $aiWhatsAppNumber ? 'https://wa.me/' . $aiWhatsAppNumber : null;
    $aiLabels = $isAiRtl ? [
        'launcher' => 'مساعد PSFM',
        'title' => 'مكتب دعم PSFM',
        'status' => 'استفسارات إدارة المرافق والعمالة والصيانة في السعودية والخليج',
        'intro' => 'مرحباً، يساعدك فريق PSFM في مراجعة نطاق الخدمة، تجهيز طلب عرض السعر، والتنسيق مع فريق العمليات لإدارة المرافق، العمالة، التنظيف، الصيانة أو نطاق IFM متكامل.',
        'trustJeddah' => 'المكتب الرئيسي: جدة',
        'trustMarket' => 'استفسارات السعودية والخليج',
        'trustResponse' => 'استجابة سريعة',
        'trustQuality' => 'إشراف الجودة',
        'autoPrompt' => 'هل تحتاج مساعدة لاختيار خدمة PSFM المناسبة؟',
        'pageService' => 'مساعدة بخصوص هذه الخدمة',
        'pageLocation' => 'طلب دعم في هذه المدينة',
        'pageContact' => 'تجهيز طلب عرض سعر',
        'pageBlog' => 'ربط هذا الموضوع بخدمات PSFM',
        'placeholder' => 'اكتب سؤالك أو تفاصيل الخدمة المطلوبة...',
        'send' => 'إرسال',
        'close' => 'إغلاق',
        'quote' => 'طلب عرض سعر',
        'services' => 'خدماتنا',
        'contact' => 'تواصل مع PSFM',
        'whatsapp' => 'واتساب',
        'leadTitle' => 'إرسال تفاصيل الطلب',
        'name' => 'الاسم أو الشركة',
        'phone' => 'رقم الهاتف / واتساب',
        'email' => 'البريد الإلكتروني اختياري',
        'market' => 'دولة / سوق الخدمة',
        'marketHelp' => 'طلبات الموقع مخصصة للسعودية ودول الخليج.',
        'city' => 'المدينة أو موقع العمل',
        'service' => 'الخدمة المطلوبة',
        'type' => 'نوع الخدمة',
        'quantity' => 'عدد العمالة اختياري',
        'start' => 'تاريخ البدء اختياري',
        'details' => 'تفاصيل الطلب ونطاق IFM',
        'submitLead' => 'حفظ الطلب وفتح واتساب',
        'saved' => 'تم حفظ الطلب. يمكنك إرسال التفاصيل عبر واتساب الآن.',
        'error' => 'تعذر إكمال الطلب الآن. يرجى المحاولة مرة أخرى أو استخدام واتساب.',
        'fallback' => 'تعذر تجهيز الرد الآن. يمكنك إرسال التفاصيل عبر النموذج أو واتساب ليتابع فريق PSFM الطلب.',
        'followupQuote' => 'طلب عرض سعر',
        'followupDetails' => 'إرسال التفاصيل',
        'followupWhatsApp' => 'فتح واتساب',
        'followupTeam' => 'التحدث مع فريق PSFM',
        'summaryTitle' => 'ملخص الطلب',
        'summaryEmpty' => 'سيتم استخدام آخر تفاصيل قمت بإرسالها لتجهيز طلبك.',
        'typing' => 'يقوم PSFM بالمراجعة',
        'quickServices' => 'الخدمات السريعة',
        'monthly' => 'عقد شهري',
        'once' => 'خدمة لمرة واحدة',
        'project' => 'دعم مشروع',
        'leadStart' => 'بكل سرور. سنجمع التفاصيل خطوة بخطوة ليتمكن فريق PSFM من مراجعة النطاق الكامل وتقديم عرض سعر رسمي بدون إغفال مكونات IFM.',
        'leadSaved' => 'تم حفظ طلبكم وإرساله لفريق PSFM للمراجعة. سيتم التواصل معكم بخصوص عرض السعر الرسمي.',
        'leadQuestions' => [
            'company_name' => 'ما اسم الشركة؟',
            'contact_person' => 'ما اسم مسؤول التواصل؟',
            'mobile' => 'ما رقم الجوال أو واتساب؟',
            'email' => 'ما البريد الإلكتروني؟ يمكنك كتابة تخطي إذا لم يتوفر.',
            'required_service' => 'ما الخدمة المطلوبة؟',
            'project_location' => 'ما موقع المشروع أو المدينة؟',
            'site_type' => 'ما نوع الموقع أو القطاع؟',
            'manpower_quantity_or_scope' => 'ما عدد العمالة المطلوبة أو نطاق العمل؟',
            'duty_hours' => 'ما ساعات العمل أو نظام المناوبات؟',
            'expected_start_date' => 'ما تاريخ البدء المتوقع؟',
            'contract_duration' => 'ما مدة العقد المتوقعة؟',
            'special_requirements' => 'هل يشمل النطاق مكافحة الحشرات، صيانة HVAC شهرية فعلية، خدمات طارئة، معدات/مستهلكات، أو لوجستيات موقع بعيد؟',
        ],
    ] : [
        'launcher' => 'PSFM Assistant',
        'title' => 'PSFM Support Desk',
        'status' => 'Facility, manpower and maintenance enquiries for Saudi/GCC clients',
        'intro' => 'Hello, PSFM can help review your service scope, prepare a quotation request, and coordinate with the right operations team for facility management, manpower, cleaning, maintenance or turnkey IFM.',
        'trustJeddah' => 'Jeddah Head Office',
        'trustMarket' => 'Saudi/GCC Enquiries',
        'trustResponse' => 'Fast Response',
        'trustQuality' => 'Quality Supervision',
        'autoPrompt' => 'Need help choosing the right PSFM service?',
        'pageService' => 'Help with this service',
        'pageLocation' => 'Request support in this city',
        'pageContact' => 'Prepare a quotation request',
        'pageBlog' => 'Connect this topic to PSFM services',
        'placeholder' => 'Ask a question or describe your service requirement...',
        'send' => 'Send',
        'close' => 'Close',
        'quote' => 'Request Quote',
        'services' => 'Our Services',
        'contact' => 'Contact PSFM',
        'whatsapp' => 'WhatsApp',
        'leadTitle' => 'Send Request Details',
        'name' => 'Name or company',
        'phone' => 'Phone / WhatsApp',
        'email' => 'Email optional',
        'market' => 'Service Country / Market',
        'marketHelp' => 'Website enquiries are for Saudi Arabia and GCC site requirements.',
        'city' => 'City or site location',
        'service' => 'Required service',
        'type' => 'Service type',
        'quantity' => 'Manpower quantity optional',
        'start' => 'Start date optional',
        'details' => 'Request and IFM scope details',
        'submitLead' => 'Save Request & Open WhatsApp',
        'saved' => 'Your request has been saved. You can send the details on WhatsApp now.',
        'error' => 'Unable to complete the request now. Please try again or use WhatsApp.',
        'fallback' => 'PSFM could not prepare a reply right now. You can still send the details through the form or WhatsApp for team follow-up.',
        'followupQuote' => 'Request Quote',
        'followupDetails' => 'Send Details',
        'followupWhatsApp' => 'Open WhatsApp',
        'followupTeam' => 'Talk to PSFM Team',
        'summaryTitle' => 'Request summary',
        'summaryEmpty' => 'Your latest service details will be used to prepare this request.',
        'typing' => 'PSFM is reviewing',
        'quickServices' => 'Quick services',
        'monthly' => 'Monthly Contract',
        'once' => 'One-Time Service',
        'project' => 'Project-Based',
        'leadStart' => 'Certainly. I will collect the details step by step so the PSFM team can review the full scope and prepare a formal quotation without missing IFM inclusions.',
        'leadSaved' => 'Your enquiry has been saved and sent to the PSFM team for formal quotation review.',
        'leadQuestions' => [
            'company_name' => 'What is your company name?',
            'contact_person' => 'Who is the contact person for this enquiry?',
            'mobile' => 'What mobile or WhatsApp number should PSFM use?',
            'email' => 'What email address should PSFM use? You may type skip if not available.',
            'required_service' => 'Which service do you require?',
            'project_location' => 'What is the project location or city?',
            'site_type' => 'What is the site type or sector?',
            'manpower_quantity_or_scope' => 'What manpower quantity or project scope is required?',
            'duty_hours' => 'What duty hours or shift pattern do you prefer?',
            'expected_start_date' => 'What is the expected start date?',
            'contract_duration' => 'What contract duration do you expect?',
            'special_requirements' => 'Does the scope include pest control, actual monthly HVAC PPM, contingency services, equipment/consumables, or remote-site logistics?',
        ],
    ];
    $quickActions = $isAiRtl
        ? ['طلب عرض سعر', 'خدماتنا', 'تواصل مع PSFM', 'واتساب', 'IFM متكامل', 'توريد العمالة']
        : ['Request Quotation', 'Our Services', 'Contact PSFM', 'WhatsApp', 'Turnkey IFM', 'Manpower Supply'];
    $aiMarketOptions = trans('site.contact.market_options');
    $aiMarketOptions = is_array($aiMarketOptions) ? $aiMarketOptions : \App\Support\LeadMarket::marketOptions();
    $aiCurrentPath = '/' . trim(request()->path(), '/');
    $aiCurrentPath = $aiCurrentPath === '/' ? '/' : preg_replace('#^/(en|ar)(?=/|$)#', '', $aiCurrentPath);
    $aiCurrentPath = $aiCurrentPath === '' ? '/' : $aiCurrentPath;
    $aiCompactPaths = [
        '/',
        '/about',
        '/careers',
        '/jobs',
        '/contact',
        '/vendors-registration',
        '/vendor-registration',
        '/vendors',
        '/privacy-policy',
        '/terms-and-conditions',
        '/payment-policy',
    ];
    $aiAssistantClasses = ['psfm-ai-assistant'];
    if ($aiCurrentPath === '/') {
        $aiAssistantClasses[] = 'is-home-page';
    }
    if (in_array($aiCurrentPath, $aiCompactPaths, true)) {
        $aiAssistantClasses[] = 'is-mobile-compact-page';
        $aiAssistantClasses[] = 'is-conversion-critical-page';
    }

    $aiAssistantVisualOnly = false;
    $aiAssistantVisualHref = \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), $aiLocale);
@endphp

@if (config('psfm_ai.enabled', true))
    <section
        class="{{ implode(' ', $aiAssistantClasses) }}"
        dir="{{ $isAiRtl ? 'rtl' : 'ltr' }}"
        data-locale="{{ $aiLocale }}"
        data-message-url="{{ route('frontend_Ai_Assistant_Message') }}"
        data-lead-url="{{ route('frontend_Ai_Assistant_Lead') }}"
        data-whatsapp-url="{{ $aiWhatsAppUrl }}"
        data-services-url="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Index'), $aiLocale) }}"
        data-contact-url="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), $aiLocale) }}"
        data-assistant-mode="{{ $aiAssistantVisualOnly ? 'visual' : 'chat' }}"
        data-request-timeout="{{ (int) config('psfm_ai.public.request_timeout_ms', 14000) }}"
        data-labels='@json($aiLabels, JSON_UNESCAPED_UNICODE)'
        aria-label="{{ $aiLabels['title'] }}"
    >
        @if ($aiAssistantVisualOnly)
        <a class="psfm-ai-launcher" href="{{ $aiAssistantVisualHref }}" aria-label="{{ $aiLabels['launcher'] }}" data-psfm-event="assistant_visual_cta_click" data-psfm-track-only="1" data-psfm-cta="ai_visual_launcher" data-psfm-service="ai-assistant">
            <span class="psfm-ai-launcher-icon"><i class="fa-solid fa-comments"></i></span>
            <span class="psfm-ai-launcher-text">{{ $aiLabels['launcher'] }}</span>
        </a>
        @else
        <button class="psfm-ai-launcher" type="button" aria-label="{{ $aiLabels['launcher'] }}" aria-expanded="false" aria-controls="psfm-ai-panel" data-psfm-event="assistant_launcher_click" data-psfm-track-only="1" data-psfm-cta="ai_launcher" data-psfm-service="ai-assistant">
            <span class="psfm-ai-launcher-icon"><i class="fa-solid fa-comments"></i></span>
            <span class="psfm-ai-launcher-text">{{ $aiLabels['launcher'] }}</span>
        </button>

        <div class="psfm-ai-panel" id="psfm-ai-panel" role="dialog" aria-modal="false" aria-labelledby="psfm-ai-title" aria-describedby="psfm-ai-status" hidden>
            <header class="psfm-ai-header">
                <div class="psfm-ai-header-main">
                    <span class="psfm-ai-header-icon" aria-hidden="true"><i class="fa-solid fa-headset"></i></span>
                    <div>
                        <strong id="psfm-ai-title">{{ $aiLabels['title'] }}</strong>
                        <span id="psfm-ai-status">{{ $aiLabels['status'] }}</span>
                    </div>
                </div>
                <button class="psfm-ai-close" type="button" aria-label="{{ $aiLabels['close'] }}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </header>

            <div class="psfm-ai-trust-row" aria-label="{{ $aiLabels['title'] }}">
                <span><i class="fa-solid fa-location-dot"></i>{{ $aiLabels['trustJeddah'] }}</span>
                <span><i class="fa-solid fa-shield-halved"></i>{{ $aiLabels['trustMarket'] }}</span>
                <span><i class="fa-solid fa-clock"></i>{{ $aiLabels['trustResponse'] }}</span>
            </div>

            <div class="psfm-ai-messages" aria-live="polite">
                <article class="psfm-ai-message is-bot">{{ $aiLabels['intro'] }}</article>
            </div>

            <div class="psfm-ai-quick-actions-wrap">
                <div class="psfm-ai-quick-actions-toolbar">
                    <button
                        class="psfm-ai-quick-actions-toggle"
                        type="button"
                        aria-expanded="true"
                        aria-controls="psfm-ai-quick-actions"
                        aria-label="{{ $aiLabels['quickServices'] }}"
                    >
                        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                        <span>{{ $aiLabels['quickServices'] }}</span>
                    </button>
                </div>

                    <div class="psfm-ai-quick-actions" id="psfm-ai-quick-actions" aria-label="{{ $aiLabels['quickServices'] }}">
                    @foreach ($quickActions as $action)
                        <button type="button" data-ai-prompt="{{ $action }}" data-psfm-event="assistant_quick_service_click" data-psfm-track-only="1" data-psfm-cta="ai_quick_service_{{ $loop->iteration }}" data-psfm-service="ai-assistant">{{ $action }}</button>
                    @endforeach
                </div>
            </div>

            <form class="psfm-ai-input-row">
                <textarea name="message" rows="2" maxlength="900" placeholder="{{ $aiLabels['placeholder'] }}" aria-label="{{ $aiLabels['placeholder'] }}" autocomplete="off" required></textarea>
                <button type="submit" aria-label="{{ $aiLabels['send'] }}"><i class="fa-solid fa-paper-plane"></i></button>
            </form>

            <form class="psfm-ai-lead-form" hidden>
                <strong>{{ $aiLabels['leadTitle'] }}</strong>
                <p class="psfm-ai-lead-summary" hidden>
                    <span>{{ $aiLabels['summaryTitle'] }}</span>
                    <em>{{ $aiLabels['summaryEmpty'] }}</em>
                </p>
                <div class="psfm-ai-lead-grid">
                    <input name="name" type="text" placeholder="{{ $aiLabels['name'] }}" aria-label="{{ $aiLabels['name'] }}" autocomplete="organization" required>
                    <input name="phone" type="tel" placeholder="{{ $aiLabels['phone'] }}" aria-label="{{ $aiLabels['phone'] }}" autocomplete="tel" inputmode="tel" required>
                    <input name="email" type="email" placeholder="{{ $aiLabels['email'] }}" aria-label="{{ $aiLabels['email'] }}" autocomplete="email">
                    <select name="service_market" required aria-label="{{ $aiLabels['market'] }}" title="{{ $aiLabels['marketHelp'] }}">
                        @foreach ($aiMarketOptions as $marketKey => $marketLabel)
                            <option value="{{ $marketKey }}" @selected($marketKey === 'saudi-arabia')>{{ $marketLabel }}</option>
                        @endforeach
                    </select>
                    <input name="address" type="text" placeholder="{{ $aiLabels['city'] }}" aria-label="{{ $aiLabels['city'] }}" autocomplete="address-level2" required>
                    <input name="reason" type="text" placeholder="{{ $aiLabels['service'] }}" aria-label="{{ $aiLabels['service'] }}" autocomplete="off" required>
                    <select name="engagement_type" aria-label="{{ $aiLabels['type'] }}">
                        <option value="Monthly Contract">{{ $aiLabels['monthly'] }}</option>
                        <option value="One-Time Service">{{ $aiLabels['once'] }}</option>
                        <option value="Project-Based">{{ $aiLabels['project'] }}</option>
                    </select>
                    <input name="manpower_quantity" type="number" min="1" max="100000" placeholder="{{ $aiLabels['quantity'] }}" aria-label="{{ $aiLabels['quantity'] }}" inputmode="numeric">
                    <input name="preferred_start_date" type="date" placeholder="{{ $aiLabels['start'] }}" aria-label="{{ $aiLabels['start'] }}">
                </div>
                <textarea name="special_requirements" rows="2" maxlength="1200" placeholder="{{ $aiLabels['leadQuestions']['special_requirements'] }}" aria-label="{{ $aiLabels['leadQuestions']['special_requirements'] }}" autocomplete="off"></textarea>
                <textarea name="message" rows="3" maxlength="2500" placeholder="{{ $aiLabels['details'] }}" aria-label="{{ $aiLabels['details'] }}" autocomplete="off" required></textarea>
                <button type="submit" class="psfm-ai-lead-submit">{{ $aiLabels['submitLead'] }}</button>
            </form>

            <footer class="psfm-ai-footer">
                <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), $aiLocale) }}" data-psfm-event="quote_click" data-psfm-cta="ai_footer_quote" data-psfm-service="ai-assistant">{{ $aiLabels['quote'] }}</a>
                <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Service_Index'), $aiLocale) }}" data-psfm-event="services_click" data-psfm-cta="ai_footer_services" data-psfm-service="ai-assistant">{{ $aiLabels['services'] }}</a>
                <a href="{{ \App\Support\LocalizedSeoUrl::forLocale(route('frontend_Contact_Index'), $aiLocale) }}" data-psfm-event="contact_click" data-psfm-cta="ai_footer_contact" data-psfm-service="ai-assistant">{{ $aiLabels['contact'] }}</a>
                @if ($aiWhatsAppUrl)
                    <a href="{{ $aiWhatsAppUrl }}" target="_blank" rel="noopener noreferrer" data-psfm-event="whatsapp_click" data-psfm-cta="ai_footer_whatsapp" data-psfm-service="ai-assistant">{{ $aiLabels['whatsapp'] }}</a>
                @endif
            </footer>
        </div>
        @endif
    </section>
@endif
