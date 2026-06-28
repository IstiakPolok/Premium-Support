<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedIp extends Model
{
    protected $guarded = [];

    protected $casts = [
        'blocked_until' => 'datetime',
    ];

    public static function isBlocked(?string $ipAddress): bool
    {
        if (!$ipAddress) {
            return false;
        }

        return static::query()
            ->where('ip_address', $ipAddress)
            ->where(function ($query) {
                $query->whereNull('blocked_until')
                    ->orWhere('blocked_until', '>', now());
            })
            ->exists();
    }
}
