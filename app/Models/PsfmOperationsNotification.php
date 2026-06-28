<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmOperationsNotification extends Model
{
    protected $table = 'psfm_operations_notifications';

    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
    ];
}
