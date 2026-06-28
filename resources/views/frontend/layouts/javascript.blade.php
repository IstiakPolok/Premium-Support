@php
    $psfmTrackingJsPath = file_exists(public_path('frontend/assets/js/psfm-conversion-tracking.min.js'))
        ? 'frontend/assets/js/psfm-conversion-tracking.min.js'
        : 'frontend/assets/js/psfm-conversion-tracking.js';
    $psfmTrackingJsVersion = file_exists(public_path($psfmTrackingJsPath)) ? filemtime(public_path($psfmTrackingJsPath)) : time();
@endphp
<script>
    window.PSFM_TRACKING_CONFIG = Object.assign({}, window.PSFM_TRACKING_CONFIG || {}, {
        leadCaptureUrl: @json(route('frontend_Lead_Capture')),
        csrfToken: @json(csrf_token()),
        recaptchaSiteKey: @json(config('psfm.crm.recaptcha.site_key')),
        recaptchaEnabled: @json((bool) config('psfm.crm.recaptcha.enabled') && filled(config('psfm.crm.recaptcha.site_key'))),
        recaptchaMode: @json(config('psfm.crm.recaptcha.mode', 'classic')),
        recaptchaFailureMessage: @json(app()->getLocale() === 'ar' ? 'تعذر التحقق من هذا الطلب. يرجى تحديث الصفحة والمحاولة مرة أخرى.' : 'We could not verify this request. Please refresh the page and submit again.')
    });
</script>
<script src="{{ asset($psfmTrackingJsPath) }}?v={{ $psfmTrackingJsVersion }}" defer></script>
