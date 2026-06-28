<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmVendor extends Model
{
    protected $table = 'psfm_vendors';

    protected $guarded = [];

    protected $casts = [
        'cr_expiry_date' => 'date',
        'documents' => 'array',
        'performance_rating' => 'decimal:2',
    ];
}
