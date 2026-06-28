<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_generated_draft' => 'boolean',
        'source_context' => 'array',
        'seo_score' => 'integer',
        'seo_score_en' => 'integer',
        'seo_score_ar' => 'integer',
    ];
}
