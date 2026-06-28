<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PsfmMediaAsset extends Model
{
    protected $guarded = [];

    protected $casts = [
        'file_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'last_seen_at' => 'datetime',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(PsfmMediaAssetUsage::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(PsfmMediaAuditIssue::class);
    }

    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'duplicate_of_id');
    }
}
