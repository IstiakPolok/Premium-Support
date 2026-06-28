<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class PageSection extends Model
{
    protected $guarded = [];

    protected $casts = [
        'items_json' => 'array',
        'settings_json' => 'array',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PageSectionItem::class)->ordered();
    }

    public function activeItems(): HasMany
    {
        return $this->hasMany(PageSectionItem::class)->active()->ordered();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    public static function activeFor(string $pageKey): Collection
    {
        if (!Schema::hasTable('page_sections')) {
            return collect();
        }

        $query = static::query()
            ->active()
            ->where('page_key', $pageKey)
            ->orderBy('sort_order')
            ->orderBy('id');

        if (Schema::hasTable('page_section_items')) {
            $query->with(['items' => fn ($items) => $items->ordered()]);
        }

        return $query->get()
            ->keyBy('section_key');
    }

    public function imageUrl(): ?string
    {
        $filename = basename((string) $this->image);

        return $filename !== '' ? asset('/media/page-sections/' . $filename) : null;
    }

    public function structuredItemsPayload(bool $activeOnly = true): array
    {
        if (!Schema::hasTable('page_section_items')) {
            return [];
        }

        $items = $this->relationLoaded('items')
            ? $this->items
            : $this->items()->get();

        if ($activeOnly) {
            $items = $items->where('status', 1);
        }

        return $items
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->map(fn (PageSectionItem $item) => $item->toSectionPayload())
            ->values()
            ->all();
    }
}
