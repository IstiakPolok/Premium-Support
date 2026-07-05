<form method="POST" action="{{ route('frontend_Contact_Index_DB') }}" class="row g-3" enctype="multipart/form-data" data-psfm-event="contact_form_submit" data-psfm-cta="contact_form">
    @php
        $marketOptions = trans('site.contact.market_options');
        $marketOptions = is_array($marketOptions) ? $marketOptions : \App\Support\LeadMarket::marketOptions();
        $requestedLocation = old('address', request('location'));
        $isArabic = app()->getLocale() === 'ar';
        $contactText = static function (string $key, string $fallback): string {
            $translated = __($key);

            return $translated === $key ? $fallback : $translated;
        };
        $cityPlaceholder = $isArabic
            ? 'مثال: جدة - حي الفيصلية، الرياض، الدمام'
            : 'Example: Jeddah - Al Faisaliyyah, Riyadh, Dammam';
    @endphp
    @csrf
    <input type="text" name="_psfm_company_website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
    <input type="hidden" name="source_page" value="{{ url()->current() }}">
    <input type="hidden" name="service_slug" value="{{ request('service_slug') }}">

    <!-- form group -->
    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="fname">{{ __('site.contact.full_name') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="text" name="name" id="fname" placeholder="{{ __('site.contact.full_name') }}" autocomplete="name" required="">
    </div>

    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="company_name">{{ __('site.contact.company_name') }}</label>
        <input class="form-control" type="text" name="company_name" id="company_name" placeholder="{{ __('site.contact.company_name') }}" autocomplete="organization">
    </div>

    <!-- form group -->
    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="email">{{ __('site.contact.email') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="email" name="email" id="email" placeholder="{{ __('site.contact.email') }}" autocomplete="email" required="">
    </div>

    <!-- form group -->
    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="phone">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف أو واتساب' : 'Phone or WhatsApp Number' }} <span class="text-danger">*</span></label>
        <input class="form-control" type="tel" name="phone" id="phone" placeholder="{{ __('site.contact.phone') }}" autocomplete="tel" inputmode="tel" required="">
    </div>

    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="service_market">{{ __('site.contact.service_market') }} <span class="text-danger">*</span></label>
        <select class="form-select text-dark" id="service_market" name="service_market" autocomplete="off" required>
            @foreach ($marketOptions as $marketKey => $marketLabel)
                <option value="{{ $marketKey }}" @selected(old('service_market', 'saudi-arabia') === $marketKey)>{{ $marketLabel }}</option>
            @endforeach
        </select>
        <div class="form-text">{{ __('site.contact.service_market_help') }}</div>
    </div>

    <!-- form group -->
    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="address">{{ __('site.contact.city_location') }} <span class="text-danger">*</span></label>
        <input class="form-control" type="text" id="address" name="address" value="{{ $requestedLocation }}" placeholder="{{ $cityPlaceholder }}" autocomplete="address-level2" required>
    </div>

    <!-- form group -->
    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="purpose">{{ __('site.contact.purpose') }} <span class="text-danger">*</span></label>
        <select class="form-select text-dark" id="purpose" name="purpose" autocomplete="off" required="">
            <option value="" selected>{{ __('site.contact.purpose_options.placeholder') }}</option>
            <option value="quotation" @selected(request('purpose') === 'quotation')>{{ __('site.contact.purpose_options.quotation') }}</option>
            <option value="site-visit" @selected(request('purpose') === 'site-visit')>{{ __('site.contact.purpose_options.site_visit') }}</option>
            <option value="service-support" @selected(request('purpose') === 'service-support')>{{ __('site.contact.purpose_options.service_support') }}</option>
            <option value="general-enquiry" @selected(request('purpose') === 'general-enquiry')>{{ __('site.contact.purpose_options.general') }}</option>
        </select>
    </div>

    <!-- form group -->
    <div class="mb-3 col-12 col-md-6">
        <label class="text-dark form-label" for="reason">{{ __('site.contact.required_service') }} <span class="text-danger">*</span></label>
        <select name="reason" id="reason" class="form-select text-dark" autocomplete="off" required>
            <option value="">{{ __('site.contact.service_options.placeholder') }}</option>
            <option value="Integrated Facility Management (IFM)">{{ $contactText('site.contact.service_options.integrated_ifm', $isArabic ? 'إدارة مرافق متكاملة (IFM)' : 'Integrated Facility Management (IFM)') }}</option>
            <option value="Facility Management">{{ __('site.contact.service_options.facility_management') }}</option>
            <option value="Manpower Supply">{{ __('site.contact.service_options.manpower_supply') }}</option>
            <option value="Recruitment & Workforce Supply Services">{{ __('site.contact.service_options.recruitment_workforce') }}</option>
            <option value="Housekeeping Services">{{ __('site.contact.service_options.housekeeping') }}</option>
            <option value="Cleaning Services">{{ __('site.contact.service_options.cleaning') }}</option>
            <option value="Building Maintenance">{{ __('site.contact.service_options.building_maintenance') }}</option>
            <option value="Civil Works">{{ __('site.contact.service_options.civil_works') }}</option>
            <option value="Plumbing Services">{{ __('site.contact.service_options.plumbing') }}</option>
            <option value="Electrical Services">{{ __('site.contact.service_options.electrical') }}</option>
            <option value="AC/HVAC Maintenance">{{ __('site.contact.service_options.hvac') }}</option>
            <option value="Contracting Solutions">{{ __('site.contact.service_options.contracting') }}</option>
            <option value="Industrial Support Services">{{ __('site.contact.service_options.industrial') }}</option>
            <option value="Heavy Equipment Support Services">{{ __('site.contact.service_options.heavy_equipment') }}</option>
            <option value="Loading & Unloading Labour">{{ __('site.contact.service_options.loading') }}</option>
            <option value="Warehouse & Logistics Manpower">{{ __('site.contact.service_options.warehouse') }}</option>
            <option value="Event Support & Manpower Services">{{ __('site.contact.service_options.event_support') }}</option>
            <option value="Uniform Supply & Workwear Solutions">{{ __('site.contact.service_options.uniform_workwear') }}</option>
            <option value="Other">{{ __('site.contact.service_options.other') }}</option>
        </select>
    </div>

    <div class="col-12">
        <details class="psfm-contact-more-details" open>
            <summary>
                <span>{{ app()->getLocale() === 'ar' ? 'تفاصيل إضافية' : 'More details' }}</span>
                <small>{{ app()->getLocale() === 'ar' ? 'اختياري - يساعد في تسريع مراجعة العرض' : 'Optional - helps PSFM review the quotation faster' }}</small>
            </summary>
            <div class="row g-3 psfm-contact-more-grid">
    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="site_type">{{ app()->getLocale() === 'ar' ? 'نوع الموقع / المنشأة' : 'Site / Facility Type' }}</label>
        <select class="form-select text-dark" id="site_type" name="site_type" autocomplete="off">
            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر نوع الموقع' : 'Select site type' }}</option>
            <option value="Commercial Building" @selected(old('site_type') === 'Commercial Building')>{{ app()->getLocale() === 'ar' ? 'مبنى تجاري / مكتب' : 'Commercial building / office' }}</option>
            <option value="Industrial or Warehouse" @selected(old('site_type') === 'Industrial or Warehouse')>{{ app()->getLocale() === 'ar' ? 'منشأة صناعية / مستودع' : 'Industrial facility / warehouse' }}</option>
            <option value="Hospitality or Hotel" @selected(old('site_type') === 'Hospitality or Hotel')>{{ app()->getLocale() === 'ar' ? 'ضيافة / فندق' : 'Hospitality / hotel' }}</option>
            <option value="Residential Compound" @selected(old('site_type') === 'Residential Compound')>{{ app()->getLocale() === 'ar' ? 'مجمع سكني' : 'Residential compound' }}</option>
            <option value="Construction or Project Site" @selected(old('site_type') === 'Construction or Project Site')>{{ app()->getLocale() === 'ar' ? 'موقع مشروع / إنشاءات' : 'Construction / project site' }}</option>
            <option value="Retail or Mall" @selected(old('site_type') === 'Retail or Mall')>{{ app()->getLocale() === 'ar' ? 'تجزئة / مول' : 'Retail / mall' }}</option>
            <option value="Other" @selected(old('site_type') === 'Other')>{{ app()->getLocale() === 'ar' ? 'أخرى' : 'Other' }}</option>
        </select>
    </div>

    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="manpower_quantity">{{ __('site.contact.manpower_quantity') }}</label>
        <input class="form-control" type="number" min="1" name="manpower_quantity" id="manpower_quantity" placeholder="{{ __('site.contact.manpower_quantity') }}" autocomplete="off" inputmode="numeric">
    </div>

    <div class="mb-3 col-12">
        <label class="form-label" for="ifm_scope_details">{{ $contactText('site.contact.ifm_scope_details', $isArabic ? 'تفاصيل نطاق IFM المتكامل' : 'Turnkey IFM Scope Details') }}</label>
        <textarea class="form-control" name="ifm_scope_details" id="ifm_scope_details" rows="3" maxlength="1500" placeholder="{{ $contactText('site.contact.ifm_scope_placeholder', $isArabic ? 'مثال: تضمين مكافحة الحشرات، صيانة HVAC الشهرية، الطوارئ، المعدات، المستهلكات، النقل، السكن، التصاريح، وإنهاء الحشد.' : 'Example: include pest control, monthly HVAC PPM visits, contingency callouts, equipment, consumables, transport, accommodation, permits, and demobilization.') }}" autocomplete="off"></textarea>
        <div class="form-text">{{ $contactText('site.contact.ifm_scope_help', $isArabic ? 'لطلبات إدارة المرافق المتكاملة أو المواقع البعيدة، وضح ما يجب إدراجه أو استثناؤه قبل تجهيز عرض السعر.' : 'For integrated facility management or remote-site RFQs, confirm what must be included or excluded before PSFM prepares the quotation.') }}</div>
    </div>

    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="preferred_start_date">{{ __('site.contact.preferred_start_date') }}</label>
        <input class="form-control" type="date" name="preferred_start_date" id="preferred_start_date" autocomplete="off">
    </div>

    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="contract_duration">{{ app()->getLocale() === 'ar' ? 'مدة العقد المتوقعة' : 'Expected Contract Duration' }}</label>
        <input class="form-control" type="text" name="contract_duration" id="contract_duration" maxlength="120" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: 3 أشهر، 12 شهر، خدمة واحدة' : 'Example: 3 months, 12 months, one-time service' }}" autocomplete="off">
    </div>

    <div class="mb-3 col-12 col-md-6">
        <label class="form-label" for="urgency">{{ app()->getLocale() === 'ar' ? 'الأولوية / الموعد النهائي' : 'Urgency / Tender Timeline' }}</label>
        <select class="form-select text-dark" id="urgency" name="urgency" autocomplete="off">
            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الأولوية' : 'Select urgency' }}</option>
            <option value="Standard Planning" @selected(old('urgency') === 'Standard Planning')>{{ app()->getLocale() === 'ar' ? 'تخطيط عادي' : 'Standard planning' }}</option>
            <option value="Within 7 Days" @selected(old('urgency') === 'Within 7 Days')>{{ app()->getLocale() === 'ar' ? 'خلال 7 أيام' : 'Within 7 days' }}</option>
            <option value="Urgent Support" @selected(old('urgency') === 'Urgent Support')>{{ app()->getLocale() === 'ar' ? 'دعم عاجل' : 'Urgent support' }}</option>
            <option value="Tender or RFP Deadline" @selected(old('urgency') === 'Tender or RFP Deadline')>{{ app()->getLocale() === 'ar' ? 'موعد مناقصة / طلب عرض' : 'Tender / RFP deadline' }}</option>
        </select>
    </div>

    <div class="mb-3 col-12">
        <label class="form-label" for="attachment">{{ __('site.contact.attachment') }}</label>
        <input class="form-control" type="file" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
    </div>
            </div>
        </details>
    </div>

    <div class="mb-3 col-12">
        <label class="form-label" for="engagement_type">{{ __('site.contact.engagement_type') }} <span class="text-danger">*</span></label>
        <select class="form-select text-dark" id="engagement_type" name="engagement_type" autocomplete="off" required>
            <option value="">{{ __('site.contact.engagement_options.placeholder') }}</option>
            <option value="Monthly Contract">{{ __('site.contact.engagement_options.monthly') }}</option>
            <option value="One-Time Service">{{ __('site.contact.engagement_options.one_time') }}</option>
            <option value="Project-Based">{{ __('site.contact.engagement_options.project') }}</option>
        </select>
    </div>

    <!-- form group -->
    <div class="mb-3 col-12">
        <label class="text-dark form-label" for="messages">{{ __('site.contact.message') }} <span class="text-danger">*</span></label>
        <textarea class="form-control" name="messages" id="messages" rows="3" minlength="15" placeholder="{{ __('site.contact.message') }}" autocomplete="off" required></textarea>
    </div>

    <!-- button -->
    <div class="col-12">
        <div class="alert alert-info border-0 mb-3">
            {{ __('site.contact.urgent_cta') }}
        </div>
        <button type="submit" class="theme-btn w-100 justify-content-center" data-psfm-event="contact_form_submit" data-psfm-cta="contact_form_submit">
            {{ __('site.buttons.submit_enquiry') }} <i class="far fa-arrow-right"></i>
        </button>
    </div>
</form>

<script>
    (function() {
        var details = document.querySelector('.psfm-contact-more-details');

        if (!details || details.dataset.psfmReady === '1') {
            return;
        }

        details.dataset.psfmReady = '1';

        function syncDetailsState() {
            if (!window.matchMedia) {
                return;
            }

            details.open = !window.matchMedia('(max-width: 767.98px)').matches;
        }

        syncDetailsState();
        window.addEventListener('resize', syncDetailsState, { passive: true });
    })();
</script>
