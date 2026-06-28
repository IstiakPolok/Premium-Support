<?php

namespace App\Support;

use Illuminate\Support\Arr;

class LocalizedSeoUrl
{
    public static function forLocale(string $url, string $locale, bool $includeDefaultLocale = false): string
    {
        $parts = parse_url($url);
        $query = [];

        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        unset($query['lang']);

        if ($locale === 'ar') {
            $query['lang'] = 'ar';
        } elseif ($includeDefaultLocale && $locale === 'en') {
            $query['lang'] = 'en';
        }

        $base = self::baseUrl($parts);

        return $base . (!empty($query) ? '?' . Arr::query($query) : '');
    }

    public static function currentForLocale(string $locale): string
    {
        return self::forLocale(request()->fullUrl(), $locale);
    }

    public static function currentForSwitchLocale(string $locale): string
    {
        return self::forLocale(request()->fullUrl(), $locale, true);
    }

    private static function baseUrl(array $parts): string
    {
        $scheme = $parts['scheme'] ?? request()->getScheme();
        $host = $parts['host'] ?? request()->getHost();
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = $parts['path'] ?? '/';

        return "{$scheme}://{$host}{$port}{$path}";
    }
}
