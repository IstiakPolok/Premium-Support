<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmRedirect extends Model
{
    protected $guarded = [];

    protected $casts = [
        'active' => 'boolean',
    ];
}
