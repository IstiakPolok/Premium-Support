<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyJob extends Model
{
    protected $guarded = [];

    protected $casts = [
        'submitted_context' => 'array',
    ];

    public function careerOpening()
    {
        return $this->belongsTo(CareerOpening::class, 'career_opening_id');
    }
}
