<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PsfmMediaAuditRun extends Model
{
    protected $guarded = [];

    protected $casts = [
        'summary' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function issues(): HasMany
    {
        return $this->hasMany(PsfmMediaAuditIssue::class);
    }
}
