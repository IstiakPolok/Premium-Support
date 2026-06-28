<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsfmMediaAuditIssue extends Model
{
    public const STATUSES = ['New', 'In Review', 'Fixed', 'Needs Approval', 'Rejected', 'Rechecked'];

    protected $guarded = [];

    protected $casts = [
        'new_asset_needed' => 'boolean',
        'approval_required' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(PsfmMediaAuditRun::class, 'psfm_media_audit_run_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(PsfmMediaAsset::class, 'psfm_media_asset_id');
    }
}
