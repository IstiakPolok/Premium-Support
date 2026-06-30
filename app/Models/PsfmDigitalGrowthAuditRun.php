<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PsfmDigitalGrowthAuditRun extends Model
{
    protected $guarded = [];

    protected $casts = [
        'sites' => 'array',
        'dashboard_scores' => 'array',
        'report_sections' => 'array',
        'developer_tasks' => 'array',
        'approval_items' => 'array',
        'access_needed' => 'array',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'completed_at' => 'datetime',
    ];

    public function findings(): HasMany
    {
        return $this->hasMany(PsfmDigitalGrowthFinding::class, 'audit_run_id');
    }
}
