<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalInvite extends Model
{
    protected $guarded = [];

    protected $casts = [
        'expires_at' => 'datetime',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isUsable(): bool
    {
        return is_null($this->accepted_at) && $this->expires_at?->isFuture();
    }
}
