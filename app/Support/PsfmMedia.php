<?php

namespace App\Support;

use App\Models\WebsiteInfo;

class PsfmMedia
{
    private const DEFAULT_HERO_FALLBACK = 'media/banner/20260422104706-premium-sa.com.webp';

    private const HERO_BANNERS = [
        'default' => '20260422104706-premium-sa.com.webp',
        'facility' => 'complete-facility-management-solutions20260329163801-premium-sa.com.webp',
        'trusted' => 'trusted-facility-manpower-partner-across-saudi-arabia20260329155915-premium-sa.com.webp',
        'manpower' => 'skilled-workforce-ready-when-you-need-it20260329171712-premium-sa.com.webp',
        'cleaning' => 'professional-cleaning-that-reflects-your-standards20260329172833-premium-sa.com.webp',
        'industrial' => 'industrial-support-logistics-operations20260329172627-premium-sa.com.webp',
        'technical' => 'psfmreliable-support-for-complex-industrial-facilities20251118082307-premium-sa.com.webp',
        'corporate' => 'one-partner-for-facility-management-manpower-in-saudi-arabia20260329161753-premium-sa.com.webp',
        'future' => 'together-we-shape-a-sustainable-future20251008050226-premium-sa.com.webp',
    ];

    public static function assetIfExists(?string $folder, ?string $file, string $fallback = 'media/banner/20260422104706-premium-sa.com.webp'): string
    {
        $folder = trim((string) $folder, '/');
        $file = basename(trim((string) $file));

        if ($folder !== '' && $file !== '' && $file !== '0') {
            $relativePath = $folder . '/' . $file;

            if (is_file(public_path($relativePath)) || is_file(base_path($relativePath))) {
                return asset('/' . $relativePath);
            }
        }

        return asset('/' . ltrim($fallback, '/'));
    }

    public static function websiteHeroImage(string $fallback = 'media/banner/20260422104706-premium-sa.com.webp'): string
    {
        return self::pageHeroImage(null, null, $fallback);
    }

    public static function pageHeroImage(?string $context = null, ?string $subject = null, string $fallback = self::DEFAULT_HERO_FALLBACK): string
    {
        $context = $context ?: self::contextFromRoute();
        $subject = strtolower((string) $subject . ' ' . self::routeSubjectText());
        $key = self::heroKeyForContext($context, $subject);
        $filename = self::HERO_BANNERS[$key] ?? self::HERO_BANNERS['default'];

        return self::assetIfExists('media/banner', $filename, $fallback);
    }

    private static function contextFromRoute(): string
    {
        $request = request();

        return match (true) {
            $request->routeIs('frontend_Service_Index') => 'service-index',
            $request->routeIs('frontend_Service_Single') => 'service-detail',
            $request->routeIs('frontend_Blog_Index', 'frontend_Blog_Single') => 'blog',
            $request->routeIs('frontend_Project_Index', 'frontend_Project_Single') => 'project',
            $request->routeIs('frontend_About_Index') => 'about',
            $request->routeIs('frontend_clients_Index') => 'clients',
            $request->routeIs('frontend_reviews_Index') => 'reviews',
            $request->routeIs('frontend_Careers_Index', 'frontend_Job_Index', 'frontend_Jobs_Index') => 'careers',
            $request->routeIs('frontend_Contact_Index', 'frontend_Rfq_Index') => 'contact',
            $request->routeIs('frontend_Locations_Index', 'frontend_Locations_Single', 'frontend_Programmatic_Location_Service', 'frontend_ServiceArea_Single') => 'locations',
            $request->routeIs('frontend_Industries_Index', 'frontend_Industry_Single') => 'industries',
            $request->routeIs('frontend_Vendor_Registration_Index', 'frontend_Tenders_Index') => 'vendor',
            default => 'default',
        };
    }

    private static function routeSubjectText(): string
    {
        $route = request()->route();

        if (! $route) {
            return '';
        }

        return collect($route->parameters())
            ->map(function ($parameter) {
                if (is_object($parameter)) {
                    return collect(['slug', 'title', 'name', 'service', 'category'])
                        ->map(fn ($field) => $parameter->{$field} ?? null)
                        ->filter()
                        ->implode(' ');
                }

                return is_scalar($parameter) ? (string) $parameter : '';
            })
            ->filter()
            ->implode(' ');
    }

    private static function heroKeyForContext(string $context, string $subject): string
    {
        if (str_contains($subject, 'clean') || str_contains($subject, 'housekeep') || str_contains($subject, 'janitorial')) {
            return 'cleaning';
        }

        if (str_contains($subject, 'manpower') || str_contains($subject, 'workforce') || str_contains($subject, 'recruit') || str_contains($subject, 'labour') || str_contains($subject, 'labor')) {
            return 'manpower';
        }

        if (str_contains($subject, 'hvac') || str_contains($subject, 'mep') || str_contains($subject, 'electrical') || str_contains($subject, 'plumbing') || str_contains($subject, 'maintenance')) {
            return 'technical';
        }

        if (str_contains($subject, 'industrial') || str_contains($subject, 'warehouse') || str_contains($subject, 'logistics') || str_contains($subject, 'loading')) {
            return 'industrial';
        }

        if (str_contains($subject, 'civil') || str_contains($subject, 'construction') || str_contains($subject, 'contract') || str_contains($subject, 'renovation')) {
            return 'facility';
        }

        return match ($context) {
            'service-index' => 'facility',
            'service-detail' => 'trusted',
            'blog' => 'corporate',
            'project' => 'industrial',
            'about' => 'future',
            'clients', 'reviews' => 'trusted',
            'careers' => 'manpower',
            'contact', 'vendor' => 'corporate',
            'locations' => 'trusted',
            'industries' => 'industrial',
            default => 'default',
        };
    }

    public static function legacyWebsiteHeroImage(string $fallback = 'media/banner/20260422104706-premium-sa.com.webp'): string
    {
        $image = optional(WebsiteInfo::query()->first())->image;

        return self::assetIfExists('media/about', $image, $fallback);
    }
}
