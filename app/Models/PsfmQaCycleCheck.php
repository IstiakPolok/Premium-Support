<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsfmQaCycleCheck extends Model
{
    public const STAGES = [
        'first_check',
        'second_check',
        'duplicate_check',
        'performance_check',
        'export_check',
        'crm_seo_campaign_check',
        'connector_sync_check',
        'daily_assistant_check',
    ];

    public const RESULTS = ['Pass', 'Needs Review', 'Blocked'];

    protected $guarded = [];

    protected $casts = [
        'safe_improvements' => 'array',
        'risky_actions' => 'array',
        'approval_required' => 'boolean',
        'checked_at' => 'datetime',
    ];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PsfmQaCycle::class, 'psfm_qa_cycle_id');
    }
}
