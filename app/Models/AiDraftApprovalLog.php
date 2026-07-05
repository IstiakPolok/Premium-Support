<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiDraftApprovalLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
        'generated_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'sent_manually_at' => 'datetime',
    ];
}
