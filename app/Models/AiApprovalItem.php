<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiApprovalItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'scheduled_for' => 'date',
    ];

    public function histories(): HasMany
    {
        return $this->hasMany(AiApprovalHistory::class);
    }
}
