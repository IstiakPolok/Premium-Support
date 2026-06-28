<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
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
}
