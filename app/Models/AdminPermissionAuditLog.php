<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminPermissionAuditLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'old_permissions' => 'array',
        'new_permissions' => 'array',
    ];
}
