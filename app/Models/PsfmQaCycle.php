<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PsfmQaCycle extends Model
{
    protected $guarded = [];

    protected $casts = [
        'safe_improvement_list' => 'array',
        'risk_flags' => 'array',
        'first_checked_at' => 'datetime',
        'second_checked_at' => 'datetime',
        'last_checked_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function checks(): HasMany
    {
        return $this->hasMany(PsfmQaCycleCheck::class);
    }

    public function exports(): HasMany
    {
        return $this->hasMany(PsfmQaExportLog::class);
    }

    public function externalSyncs(): HasMany
    {
        return $this->hasMany(PsfmQaExternalSync::class);
    }
}
