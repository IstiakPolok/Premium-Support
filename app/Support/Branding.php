<?php

namespace App\Support;

use App\Models\WebsiteInfo;
use Illuminate\Support\Str;

class Branding
{
    private const FALLBACK_DOMAIN = 'premium-sa.com';
    private const FALLBACK_NAME = 'Premium Support Facility Management Ltd';

    public static function displayName(): string
    {
        return trim((string) optional(WebsiteInfo::query()->first())->website_name) ?: self::FALLBACK_NAME;
    }

    public static function domain(): string
    {
        $websiteInfo = WebsiteInfo::query()->first();

        $candidates = [
            self::extractUrlHost(config('app.url')),
            request()?->getHost(),
            self::extractEmailDomain($websiteInfo?->email),
            self::FALLBACK_DOMAIN,
        ];

        foreach ($candidates as $candidate) {
            $normalized = self::normalizeDomain($candidate);

            if ($normalized !== '') {
                return $normalized;
            }
        }

        return self::FALLBACK_DOMAIN;
    }

    public static function fileToken(): string
    {
        return self::FALLBACK_DOMAIN;
    }

    public static function referencePrefix(): string
    {
        return Str::upper(preg_replace('/[^a-z0-9]/i', '', self::domain()));
    }

    public static function email(string $localPart = 'info'): string
    {
        $localPart = trim($localPart) ?: 'info';

        return $localPart . '@' . self::domain();
    }

    private static function extractEmailDomain(?string $email): string
    {
        if (!$email) {
            return '';
        }

        if (!preg_match('/[A-Z0-9._%+\-]+@([A-Z0-9.\-]+\.[A-Z]{2,})/i', $email, $matches)) {
            return '';
        }

        return (string) ($matches[1] ?? '');
    }

    private static function extractUrlHost(?string $url): string
    {
        if (!$url) {
            return '';
        }

        return (string) parse_url($url, PHP_URL_HOST);
    }

    private static function normalizeDomain(?string $domain): string
    {
        $domain = Str::lower(trim((string) $domain));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = preg_replace('#^www\.#', '', $domain);
        $domain = preg_replace('~[/?#].*$~', '', $domain);
        $domain = trim((string) $domain, " \t\n\r\0\x0B/.,;");

        if (!preg_match('/^(?:[a-z0-9-]+\.)+[a-z]{2,}$/', $domain)) {
            return '';
        }

        return $domain;
    }
}
