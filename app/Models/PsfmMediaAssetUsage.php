<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsfmMediaAssetUsage extends Model
{
    protected $guarded = [];

    protected $casts = [
        'exists' => 'boolean',
        'last_seen_at' => 'datetime',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(PsfmMediaAsset::class, 'psfm_media_asset_id');
    }
}
