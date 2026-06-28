<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SeoAutomationSetting extends Model
{
    public const LANGUAGE_ENGLISH = 'en';
    public const LANGUAGE_ARABIC = 'ar';
    public const LANGUAGE_BOTH = 'both';

    protected $guarded = [];

    protected $casts = [
        'daily_generation_enabled' => 'boolean',
        'auto_publish_enabled' => 'boolean',
        'auto_optimization_enabled' => 'boolean',
        'target_cities' => 'array',
        'target_services' => 'array',
        'keyword_list' => 'array',
        'english_seo_health' => 'array',
        'arabic_seo_health' => 'array',
        'last_run_at' => 'datetime',
        'last_english_seo_audit_at' => 'datetime',
        'last_arabic_seo_audit_at' => 'datetime',
        'last_auto_optimization_at' => 'datetime',
    ];

    public static function languageModes(): array
    {
        return [
            self::LANGUAGE_ENGLISH => 'English',
            self::LANGUAGE_ARABIC => 'Arabic',
            self::LANGUAGE_BOTH => 'English + Arabic',
        ];
    }

    public static function current(): self
    {
        $defaults = [
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'default_generation_time' => '09:00',
            'target_country' => 'Saudi Arabia',
            'target_cities' => ['Jeddah', 'Riyadh', 'Makkah', 'Madinah', 'Dammam', 'Khobar'],
            'target_services' => ['Facility Management', 'Manpower Supply', 'Cleaning Services', 'Housekeeping', 'HVAC Maintenance', 'Electrical Maintenance', 'Plumbing Services', 'Civil Works'],
            'keyword_list' => [
                'facility management company in Saudi Arabia',
                'facility management company in Jeddah',
                'manpower supply company in Saudi Arabia',
                'cleaning company in Jeddah',
                'HVAC maintenance company in Saudi Arabia',
            ],
        ];

        if (Schema::hasColumn('seo_automation_settings', 'language_mode')) {
            $defaults['language_mode'] = self::LANGUAGE_BOTH;
        }

        if (Schema::hasColumn('seo_automation_settings', 'auto_optimization_enabled')) {
            $defaults['auto_optimization_enabled'] = false;
        }

        if (Schema::hasColumn('seo_automation_settings', 'auto_optimization_scope')) {
            $defaults['auto_optimization_scope'] = 'arabic_safe_fields';
        }

        return self::firstOrCreate([], $defaults);
    }

    public function languageMode(): string
    {
        $mode = (string) ($this->language_mode ?: self::LANGUAGE_BOTH);

        return array_key_exists($mode, self::languageModes()) ? $mode : self::LANGUAGE_BOTH;
    }

    public function languageLabel(): string
    {
        return self::languageModes()[$this->languageMode()];
    }

    public function generatesEnglish(): bool
    {
        return in_array($this->languageMode(), [self::LANGUAGE_ENGLISH, self::LANGUAGE_BOTH], true);
    }

    public function generatesArabic(): bool
    {
        return in_array($this->languageMode(), [self::LANGUAGE_ARABIC, self::LANGUAGE_BOTH], true);
    }
}
