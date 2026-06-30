<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmAiAgentConnectionSetting extends Model
{
    protected $fillable = [
        'channel',
        'enabled',
        'mode',
        'display_name',
        'destination',
        'reply_to',
        'metadata',
        'updated_by_admin_id',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'metadata' => 'array',
    ];
}
