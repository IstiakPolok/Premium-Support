<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsfmQaExportLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'filters' => 'array',
        'exported_at' => 'datetime',
    ];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PsfmQaCycle::class, 'psfm_qa_cycle_id');
    }
}
