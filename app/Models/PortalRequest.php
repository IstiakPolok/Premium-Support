<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date_from' => 'date',
        'date_to' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
