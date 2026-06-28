@php
    $hoursRows = $hoursRows ?? app(\App\Services\GoogleBusinessProfileHoursService::class)->officeHoursRows();
    $variant = $variant ?? 'default';
    $heading = app()->getLocale() === 'ar' ? 'ساعات عمل المكتب الرئيسي' : 'Head Office Hours';
    $closedLabel = app()->getLocale() === 'ar' ? 'مغلق' : 'Closed';
    $dayLabels = [
        'Sunday' => app()->getLocale() === 'ar' ? 'الأحد' : 'Sunday',
        'Monday' => app()->getLocale() === 'ar' ? 'الاثنين' : 'Monday',
        'Tuesday' => app()->getLocale() === 'ar' ? 'الثلاثاء' : 'Tuesday',
        'Wednesday' => app()->getLocale() === 'ar' ? 'الأربعاء' : 'Wednesday',
        'Thursday' => app()->getLocale() === 'ar' ? 'الخميس' : 'Thursday',
        'Friday' => app()->getLocale() === 'ar' ? 'الجمعة' : 'Friday',
        'Saturday' => app()->getLocale() === 'ar' ? 'السبت' : 'Saturday',
    ];
@endphp

@if (!empty($hoursRows))
    <section class="psfm-head-office-hours psfm-head-office-hours--{{ $variant }}" aria-label="{{ $heading }}">
        <div class="psfm-head-office-hours__title">
            <i class="far fa-clock" aria-hidden="true"></i>
            <span>{{ $heading }}</span>
        </div>
        <dl class="psfm-head-office-hours__list">
            @foreach ($hoursRows as $row)
                <div class="psfm-head-office-hours__row">
                    <dt>{{ $dayLabels[$row['day']] ?? $row['day'] }}</dt>
                    <dd>{{ !empty($row['is_closed']) ? $closedLabel : $row['hours'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@endif
