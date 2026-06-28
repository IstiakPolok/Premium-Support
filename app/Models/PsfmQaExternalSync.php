<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsfmQaExternalSync extends Model
{
    protected $guarded = [];

    protected $casts = [
        'dedupe_checked' => 'boolean',
        'duplicate_found' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PsfmQaCycle::class, 'psfm_qa_cycle_id');
    }
}
