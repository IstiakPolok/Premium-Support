<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CopyrightMonitorResult extends Model
{
    public const RISK_LEVELS = ['safe', 'low_similarity', 'medium_similarity', 'high_similarity', 'likely_copy'];
    public const STATUSES = ['new', 'reviewed', 'ignored', 'action_needed'];

    protected $guarded = [];

    protected $casts = [
        'matched_content' => 'array',
        'matched_headings' => 'array',
        'scan_payload' => 'array',
        'alert_sent_at' => 'datetime',
    ];
}
