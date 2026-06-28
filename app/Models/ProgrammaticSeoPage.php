<?php

namespace App\Models;

use App\Support\LocalizedSeoUrl;
use Illuminate\Database\Eloquent\Model;

class ProgrammaticSeoPage extends Model
{
    protected $guarded = [];

    protected $casts = [
        'benefits' => 'array',
        'industries_served' => 'array',
        'faqs' => 'array',
        'related_services' => 'array',
        'benefits_en' => 'array',
        'benefits_ar' => 'array',
        'industries_served_en' => 'array',
        'industries_served_ar' => 'array',
        'faqs_en' => 'array',
        'faqs_ar' => 'array',
    ];

    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        $localizedField = $field . '_' . $locale;

        if (array_key_exists($localizedField, $this->attributes)) {
            $localizedValue = $this->attributes[$localizedField] ?? null;

            if (is_string($localizedValue) && trim($localizedValue) !== '') {
                return $localizedValue;
            }
        }

        $value = $this->attributes[$field] ?? null;

        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    public function localizedArray(string $field, ?string $locale = null): array
    {
        $locale = $locale ?: app()->getLocale();
        $localizedField = $field . '_' . $locale;
        $localizedValue = $this->{$localizedField} ?? null;

        if (is_array($localizedValue) && !empty($localizedValue)) {
            return $localizedValue;
        }

        $value = $this->{$field} ?? null;

        return is_array($value) ? $value : [];
    }

    public function publicPath(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $path = $locale === 'ar' && filled($this->url_path_ar)
            ? $this->url_path_ar
            : ($this->url_path_en ?: $this->url_path);

        return '/' . ltrim((string) $path, '/');
    }

    public function publicUrl(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $url = url($this->publicPath($locale));

        if ($locale === 'ar' && filled($this->url_path_ar)) {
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

        $canonical = $locale === 'ar'
            ? $this->canonical_url_ar
            : ($this->canonical_url_en ?: $this->canonical_url);

        return filled($canonical) ? $canonical : $this->publicUrl($locale);
    }

    public function hasArabicSeo(): bool
    {
        return filled($this->url_path_ar)
            || filled($this->seo_title_ar)
            || filled($this->h1_ar)
            || filled($this->intro_content_ar);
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
