<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiDecisionEvidence extends Model
{
    protected $guarded = [];

    protected $casts = [
        'follow_up_date' => 'date',
    ];
}
