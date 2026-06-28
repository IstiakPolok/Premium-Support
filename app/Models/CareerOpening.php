<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerOpening extends Model
{
    protected $guarded = [];

    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        if ($locale === 'ar') {
            $arabicValue = trim((string) ($this->{$field . '_ar'} ?? ''));

            if ($arabicValue !== '') {
                return $arabicValue;
            }
        }

        $value = trim((string) ($this->{$field} ?? ''));

        return $value !== '' ? $value : null;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->careerImageUrl();
    }

    public function careerImageUrl(): ?string
    {
        $filename = basename((string) $this->image);

        if ($filename === '') {
            return null;
        }

        return asset('uploads/careers/' . $filename);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function applications()
    {
        return $this->hasMany(ApplyJob::class, 'career_opening_id');
    }
}
