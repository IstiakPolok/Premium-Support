<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsfmDigitalGrowthFinding extends Model
{
    protected $guarded = [];

    protected $casts = [
        'approval_required' => 'boolean',
        'last_checked_at' => 'datetime',
    ];

    public function auditRun(): BelongsTo
    {
        return $this->belongsTo(PsfmDigitalGrowthAuditRun::class, 'audit_run_id');
    }
}
