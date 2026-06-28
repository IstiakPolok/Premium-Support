<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiApprovalHistory extends Model
{
    protected $guarded = [];

    protected $casts = [
        'changed_at' => 'datetime',
        'scheduled_for' => 'date',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(AiApprovalItem::class, 'ai_approval_item_id');
    }
}
