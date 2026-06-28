<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoTopicQueue extends Model
{
    protected $guarded = [];

    protected $casts = [
        'used_at' => 'datetime',
    ];

    public function generatedBlog()
    {
        return $this->belongsTo(Blog::class, 'generated_blog_id');
    }

    public function languageMode(): string
    {
        $mode = (string) ($this->language_mode ?: SeoAutomationSetting::LANGUAGE_BOTH);

        return array_key_exists($mode, SeoAutomationSetting::languageModes())
            ? $mode
            : SeoAutomationSetting::LANGUAGE_BOTH;
    }

    public function generatesEnglish(): bool
    {
        return in_array($this->languageMode(), [SeoAutomationSetting::LANGUAGE_ENGLISH, SeoAutomationSetting::LANGUAGE_BOTH], true);
    }

    public function generatesArabic(): bool
    {
        return in_array($this->languageMode(), [SeoAutomationSetting::LANGUAGE_ARABIC, SeoAutomationSetting::LANGUAGE_BOTH], true);
    }
}
