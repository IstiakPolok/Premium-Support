<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\LocalizedSeoUrl;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        $localizedField = $field . '_' . $locale;

        if ($locale === 'ar' && array_key_exists($localizedField, $this->attributes)) {
            $localizedValue = $this->attributes[$localizedField] ?? null;

            if (is_string($localizedValue) && trim($localizedValue) !== '') {
                return $localizedValue;
            }
        }

        $value = $this->attributes[$field] ?? null;

        return is_string($value) ? $value : null;
    }

    public function localizedMetaTitle(?string $locale = null): string
    {
        return $this->localized('meta_title', $locale)
            ?: (($this->localized('title', $locale) ?: 'PSFM Insight') . ' | PSFM Insights');
    }

    public function seoSafeMetaTitle(string $currentTitle, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $slug = (string) ($this->slug ?? '');

        $overrides = [
            'en' => [
                'facility-management-retail-malls-riyadh-jeddah-guide' => 'Retail Mall Facility Management Guide for Riyadh and Jeddah | PSFM',
                'facility-management-retail-malls-riyadh-jeddah' => 'Facility Management for Retail Malls in Riyadh and Jeddah | PSFM',
            ],
            'ar' => [
                'manpower-supply-company-in-saudi-arabia-how-to-choose-the-right-partner' => 'توريد القوى العاملة في السعودية: اختيار الشريك المناسب | PSFM',
                'request-manpower-supply-services-jeddah-buyer-guide' => 'طلب خدمات توريد العمالة في جدة: دليل المشتري | PSFM',
                'manpower-supply-checklist-saudi-commercial-industrial-sites' => 'قائمة توريد القوى العاملة للمواقع التجارية والصناعية | PSFM',
                'ac-maintenance-in-jeddah-why-preventive-service-matters' => 'صيانة التكييف في جدة: أهمية الصيانة الوقائية | PSFM',
                'hvac-maintenance-in-saudi-arabia-a-guide-for-commercial-properties' => 'صيانة HVAC في السعودية للعقارات التجارية | PSFM',
                'emergency-ac-maintenance-saudi-facilities-response-planning' => 'صيانة التكييف الطارئة للمنشآت السعودية | PSFM',
                'monthly-facility-management-contract-saudi-arabia' => 'عقود إدارة المرافق الشهرية في السعودية | PSFM',
                'facility-management-rfq-checklist-saudi-companies' => 'قائمة طلب عروض إدارة المرافق للشركات السعودية | PSFM',
            ],
        ];

        return $overrides[$locale][$slug] ?? $currentTitle;
    }

    public function localizedMetaDescription(?string $locale = null): string
    {
        return $this->localized('meta_description', $locale)
            ?: \Illuminate\Support\Str::limit(strip_tags($this->localized('sort_description', $locale) ?: $this->localized('description', $locale) ?: ''), 155);
    }

    public function seoSafeMetaDescription(string $currentDescription, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $description = trim((string) preg_replace('/\s+/u', ' ', strip_tags($currentDescription)));

        if ($description === '' || $this->shouldRegenerateMetaDescription($description, $locale)) {
            return $this->buildSeoSafeMetaDescription($locale);
        }

        if (\Illuminate\Support\Str::length($description) > 160) {
            return \Illuminate\Support\Str::limit($description, 158, '');
        }

        return $description;
    }

    protected function shouldRegenerateMetaDescription(string $description, string $locale): bool
    {
        $patterns = $locale === 'ar'
            ? [
                'دليل من PSFM حول',
                'للمنشآت التجارية والصناعية والفندقية في السعودية، مع تركيز',
            ]
            : [
                'PSFM is headquartered in Jeddah, which makes the city a priority hub',
                'Jeddah businesses need facility partners who can respond quickly',
            ];

        foreach ($patterns as $pattern) {
            if (\Illuminate\Support\Str::contains($description, $pattern)) {
                return true;
            }
        }

        return false;
    }

    protected function buildSeoSafeMetaDescription(string $locale): string
    {
        $title = $this->seoSnippetTopic($locale);

        if ($locale === 'ar') {
            $topic = \Illuminate\Support\Str::limit($title, 76, '');

            return \Illuminate\Support\Str::limit(
                "دليل PSFM عن {$topic} مع نقاط عملية للنطاق والإشراف والسلامة وطلب عروض خدمات المرافق في السعودية.",
                158,
                ''
            );
        }

        $topic = \Illuminate\Support\Str::limit($title, 78, '');

        return \Illuminate\Support\Str::limit(
            "PSFM guide to {$topic}: practical scope, supervision, safety, and RFQ planning for Saudi facility operations.",
            158,
            ''
        );
    }

    protected function seoSnippetTopic(string $locale): string
    {
        $slug = (string) ($this->slug ?? '');
        $topics = [
            'ar' => [
                'ac-maintenance-in-jeddah-why-preventive-service-matters' => 'صيانة التكييف الوقائية في جدة',
                'hvac-maintenance-in-saudi-arabia-a-guide-for-commercial-properties' => 'صيانة HVAC للعقارات التجارية في السعودية',
                'emergency-ac-maintenance-saudi-facilities-response-planning' => 'تخطيط صيانة التكييف الطارئة للمنشآت',
                'manpower-supply-company-in-saudi-arabia-how-to-choose-the-right-partner' => 'اختيار شركة توريد القوى العاملة في السعودية',
                'request-manpower-supply-services-jeddah-buyer-guide' => 'طلب خدمات توريد العمالة في جدة',
                'manpower-supply-checklist-saudi-commercial-industrial-sites' => 'قائمة توريد القوى العاملة للمواقع التجارية والصناعية',
                'monthly-facility-management-contract-saudi-arabia' => 'عقود إدارة المرافق الشهرية في السعودية',
                'facility-management-rfq-checklist-saudi-companies' => 'قائمة طلب عروض إدارة المرافق للشركات السعودية',
            ],
        ];

        $title = $topics[$locale][$slug]
            ?? $this->localized('title', $locale)
            ?? $this->localized('meta_title', $locale)
            ?? $slug
            ?? 'PSFM facility management insight';

        return $this->cleanSeoSnippetTitle($title);
    }

    protected function cleanSeoSnippetTitle(string $title): string
    {
        $title = trim((string) preg_replace('/\s+/u', ' ', strip_tags($title)));
        $title = preg_replace('/\s*\|\s*PSFM.*$/iu', '', $title) ?: $title;
        $title = str_replace(['&amp;', '&nbsp;'], ['&', ' '], $title);

        return trim($title);
    }

    public function localizedMetaKeywords(?string $locale = null): ?string
    {
        return $this->localized('meta_keywords', $locale) ?: $this->meta_keywords;
    }

    public function localizedH1(?string $locale = null): string
    {
        return $this->localized('h1', $locale) ?: ($this->localized('title', $locale) ?: 'PSFM Insight');
    }

    public function localizedOgTitle(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        if ($locale === 'ar') {
            $value = $this->attributes['og_title_ar'] ?? null;

            return filled($value) ? $value : $this->localizedMetaTitle($locale);
        }

        return $this->localized('og_title', $locale) ?: $this->localizedMetaTitle($locale);
    }

    public function localizedOgDescription(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        if ($locale === 'ar') {
            $value = $this->attributes['og_description_ar'] ?? null;

            return filled($value) ? $value : $this->localizedMetaDescription($locale);
        }

        return $this->localized('og_description', $locale) ?: $this->localizedMetaDescription($locale);
    }

    public function localizedTwitterTitle(?string $locale = null): string
    {
        return $this->localized('twitter_title', $locale) ?: $this->localizedOgTitle($locale);
    }

    public function localizedTwitterDescription(?string $locale = null): string
    {
        return $this->localized('twitter_description', $locale) ?: $this->localizedOgDescription($locale);
    }

    public function localizedImageAlt(?string $locale = null): ?string
    {
        return $this->localized('image_alt', $locale) ?: $this->localized('title', $locale);
    }

    public function publicUrl(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $slug = $locale === 'ar' && !empty($this->slug_ar) ? $this->slug_ar : $this->slug;
        $url = route('frontend_Blog_Single', $slug ?: $this->slug);

        if ($locale === 'ar' && !empty($this->slug_ar)) {
            return $url;
        }

        return LocalizedSeoUrl::forLocale($url, $locale);
    }

    public function canonicalForLocale(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        if ($locale === 'ar' && !$this->shouldExposeLocale('ar') && $this->shouldExposeLocale('en')) {
            return $this->publicUrl('en');
        }

        if ($locale !== 'ar' && !$this->shouldExposeLocale('en') && $this->shouldExposeLocale('ar')) {
            return $this->publicUrl('ar');
        }

        if ($locale === 'ar' && !empty($this->canonical_url_ar)) {
            return $this->canonical_url_ar;
        }

        if ($locale !== 'ar' && !empty($this->canonical_url)) {
            return $this->canonical_url;
        }

        return $this->publicUrl($locale);
    }

    public function hasArabicSeo(): bool
    {
        return filled($this->title_ar)
            || filled($this->slug_ar)
            || filled($this->meta_title_ar)
            || filled($this->description_ar);
    }

    public function languageMode(): ?string
    {
        if (!array_key_exists('language_mode', $this->attributes) || blank($this->attributes['language_mode'] ?? null)) {
            return null;
        }

        $mode = (string) $this->attributes['language_mode'];

        return array_key_exists($mode, SeoAutomationSetting::languageModes())
            ? $mode
            : SeoAutomationSetting::LANGUAGE_ENGLISH;
    }

    public function includesEnglish(): bool
    {
        $mode = $this->languageMode();

        return $mode === null
            || in_array($mode, [SeoAutomationSetting::LANGUAGE_ENGLISH, SeoAutomationSetting::LANGUAGE_BOTH], true);
    }

    public function includesArabic(): bool
    {
        $mode = $this->languageMode();

        if ($mode === null) {
            return $this->hasArabicSeo();
        }

        return in_array($mode, [SeoAutomationSetting::LANGUAGE_ARABIC, SeoAutomationSetting::LANGUAGE_BOTH], true);
    }

    public function shouldExposeLocale(string $locale): bool
    {
        return $locale === 'ar'
            ? $this->includesArabic() && $this->hasArabicSeo()
            : $this->includesEnglish();
    }
}
