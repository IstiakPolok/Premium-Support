<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function scopeWithoutHiddenPublicTerms(Builder $query): Builder
    {
        $hiddenTerms = config('psfm.services.hidden_terms', []);
        $searchableColumns = ['title', 'slug', 'categories', 'sort_description', 'description'];

        foreach ($hiddenTerms as $term) {
            $query->where(function (Builder $termQuery) use ($term, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $termQuery->where(function (Builder $columnQuery) use ($column, $term) {
                        $columnQuery
                            ->whereNull($column)
                            ->orWhere($column, 'not like', '%' . $term . '%');
                    });
                }
            });
        }

        return $query;
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        $mainSlugs = config('psfm.services.main_slugs', []);

        return $query
            ->where('status', 1)
            ->whereNotIn('slug', config('psfm.services.hidden_slugs', []))
            ->withoutHiddenPublicTerms()
            ->when(!empty($mainSlugs), fn (Builder $query) => $query->whereIn('slug', $mainSlugs));
    }

    public function scopeVisibleSlug(Builder $query, string $slug): Builder
    {
        return $query->publiclyVisible()->where('slug', $slug);
    }
}
