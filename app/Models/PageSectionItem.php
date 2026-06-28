<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSectionItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'metadata_json' => 'array',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): ?string
    {
        $filename = basename((string) $this->image);

        return $filename !== '' ? asset('/media/page-section-items/' . $filename) : null;
    }

    public function toSectionPayload(): array
    {
        $payload = array_filter([
            'key' => $this->item_key,
            'source_type' => $this->source_type,
            'source_slug' => $this->source_slug,
            'title' => $this->title_en,
            'title_en' => $this->title_en,
            'title_ar' => $this->title_ar,
            'subtitle' => $this->subtitle_en,
            'subtitle_en' => $this->subtitle_en,
            'subtitle_ar' => $this->subtitle_ar,
            'tag' => $this->tag_en,
            'tag_en' => $this->tag_en,
            'tag_ar' => $this->tag_ar,
            'description' => $this->body_en,
            'body_en' => $this->body_en,
            'body_ar' => $this->body_ar,
            'cta_label' => $this->cta_label_en,
            'cta_label_en' => $this->cta_label_en,
            'cta_label_ar' => $this->cta_label_ar,
            'url' => $this->cta_url,
            'cta_url' => $this->cta_url,
            'image' => $this->image,
            'icon' => $this->icon,
            'status' => $this->status,
        ], fn ($value) => filled($value) || $value === 0);

        if (is_array($this->metadata_json)) {
            $payload = array_merge($payload, $this->metadata_json);
        }

        return $payload;
    }
}
