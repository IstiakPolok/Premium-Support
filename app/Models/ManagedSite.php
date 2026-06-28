<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ManagedSite extends Model
{
    protected $guarded = [];

    public function checks(): HasMany
    {
        return $this->hasMany(ManagedSiteCheck::class)->latest('checked_at');
    }

    public function latestCheck(): HasOne
    {
        return $this->hasOne(ManagedSiteCheck::class)->latestOfMany('checked_at');
    }
}
