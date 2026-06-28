<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManagedSiteCheck extends Model
{
    protected $guarded = [];

    protected $casts = [
        'homepage_ok' => 'boolean',
        'robots_ok' => 'boolean',
        'sitemap_ok' => 'boolean',
        'checked_at' => 'datetime',
    ];

    public function managedSite(): BelongsTo
    {
        return $this->belongsTo(ManagedSite::class);
    }
}
