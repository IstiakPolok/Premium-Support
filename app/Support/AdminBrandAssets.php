<?php

namespace App\Support;

use App\Models\Admin;
use App\Models\Logo;

class AdminBrandAssets
{
    public static function logo(): ?Logo
    {
        return Logo::query()->first();
    }

    public static function faviconUrl(?Logo $logo = null): string
    {
        return self::logoUrl($logo, 'favicon', ['favicone.png', 'favicon.ico']);
    }

    public static function frontLogoUrl(?Logo $logo = null): string
    {
        return self::logoUrl($logo, 'frontlogo', ['frontlogo-optimized.png', 'frontlogo.png', 'backlogo.png'], ['gif']);
    }

    public static function backLogoUrl(?Logo $logo = null): string
    {
        return self::logoUrl($logo, 'backlogo', ['backlogo.png', 'frontlogo-optimized.png', 'frontlogo.png']);
    }

    public static function adminAvatarUrl(?Admin $admin): string
    {
        $file = basename(trim((string) ($admin?->avatar ?: '')));

        if ($file === '' || ! is_file(base_path('media/admin/' . $file))) {
            $file = 'admin-premium-sa.com.jpg';
        }

        if (! is_file(base_path('media/admin/' . $file))) {
            return self::backLogoUrl();
        }

        return asset('/media/admin/' . $file);
    }

    private static function logoUrl(?Logo $logo, string $field, string|array $fallbacks, array $blockedExtensions = []): string
    {
        return asset('/media/logo/' . self::logoFile($logo ?? self::logo(), $field, $fallbacks, $blockedExtensions));
    }

    public static function logoFile(?Logo $logo, string $field, string|array $fallbacks, array $blockedExtensions = []): string
    {
        $fallbacks = (array) $fallbacks;
        $rawFile = $logo ? $logo->getRawOriginal($field) : null;
        $accessorFile = data_get($logo, $field);
        $candidates = array_merge([$rawFile], $fallbacks, [$accessorFile]);

        foreach ($candidates as $candidate) {
            $file = self::cleanLogoFile($candidate, $blockedExtensions);

            if ($file && self::logoExists($file)) {
                return $file;
            }
        }

        return self::cleanLogoFile($fallbacks[0] ?? 'frontlogo.png') ?: 'frontlogo.png';
    }

    private static function cleanLogoFile(mixed $candidate, array $blockedExtensions = []): ?string
    {
        $file = basename(trim((string) $candidate));
        $legacyBrandToken = implode('', ['app', 'up', 'next']);

        if ($file === '' || str_contains(strtolower($file), $legacyBrandToken)) {
            return null;
        }

        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $blockedExtensions, true)) {
            return null;
        }

        return $file;
    }

    private static function logoExists(string $file): bool
    {
        $path = public_path('media/logo/' . $file);

        return is_file($path) && @getimagesize($path) !== false;
    }
}
