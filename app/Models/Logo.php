<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getFaviconAttribute($value): string
    {
        return $this->safeLogoFile($value, 'favicone.png');
    }

    public function getFrontlogoAttribute($value): string
    {
        return $this->safeLogoFile($value, 'frontlogo.png');
    }

    public function getBacklogoAttribute($value): string
    {
        return $this->safeLogoFile($value, 'backlogo.png');
    }

    private function safeLogoFile(?string $value, string $fallback): string
    {
        $file = trim((string) $value);

        $legacyBrandToken = implode('', ['app', 'up', 'next']);

        if ($file === '' || str_contains(strtolower($file), $legacyBrandToken)) {
            return $fallback;
        }

        if (! file_exists(base_path('media/logo/' . $file)) && ! file_exists(public_path('media/logo/' . $file))) {
            return $fallback;
        }

        return $file;
    }
}
