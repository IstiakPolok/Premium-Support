<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Service;
use App\Services\GoogleBusinessProfileHoursService;

class SeoLandingController extends Controller
{
    public function frontend_Locations_Index()
    {
        $pageName = 'Locations';
        $locationIndex = config('psfm_seo.location_index', []);
        $locationPages = collect(config('psfm_seo.location_pages', []));
        $localSeoPages = collect(config('psfm_seo.local_seo_pages', []));
        $localizedLocationIndex = trans('site.location_index');
        $localizedLocationPages = trans('site.location_pages');
        $localizedLocalSeoPages = trans('site.local_seo_pages');

        if (is_array($localizedLocationIndex) && !empty($localizedLocationIndex)) {
            $locationIndex = array_replace_recursive($locationIndex, $localizedLocationIndex);
        }

        if (is_array($localizedLocationPages) && !empty($localizedLocationPages)) {
            $locationPages = $locationPages->map(function ($locationPage, $slug) use ($localizedLocationPages) {
                if (isset($localizedLocationPages[$slug]) && is_array($localizedLocationPages[$slug])) {
                    return array_replace_recursive($locationPage, $localizedLocationPages[$slug]);
                }

                return $locationPage;
            });
        }

        if (is_array($localizedLocalSeoPages) && !empty($localizedLocalSeoPages)) {
            $localSeoPages = $localSeoPages->map(function ($localSeoPage, $slug) use ($localizedLocalSeoPages) {
                if (isset($localizedLocalSeoPages[$slug]) && is_array($localizedLocalSeoPages[$slug])) {
                    return array_replace_recursive($localSeoPage, $localizedLocalSeoPages[$slug]);
                }

                return $localSeoPage;
            });
        }

        $serviceSlugs = $locationPages
            ->pluck('related_services')
            ->flatten()
            ->unique()
            ->values()
            ->all();

        $services = Service::publiclyVisible()
            ->whereIn('slug', $serviceSlugs)
            ->orderBy('title')
            ->get()
            ->keyBy('slug');

        $blogs = Blog::where('status', 1)->latest('id')->take(3)->get();

        return view('frontend.locations.index', compact(
            'pageName',
            'locationIndex',
            'locationPages',
            'localSeoPages',
            'services',
            'blogs',
        ));
    }

    public function frontend_Locations_Single($slug)
    {
        $locationPages = config('psfm_seo.location_pages', []);
        $locationPage = $locationPages[$slug] ?? null;
        $localizedLocationPage = trans("site.location_pages.$slug");

        if ($locationPage && is_array($localizedLocationPage) && !empty($localizedLocationPage)) {
            $locationPage = array_replace_recursive($locationPage, $localizedLocationPage);
        }

        if (!$locationPage) {
            return $this->renderLocalSeoLocationPage($slug);
        }

        $pageName = $locationPage['headline'];
        $services = Service::publiclyVisible()
            ->whereIn('slug', $locationPage['related_services'] ?? [])
            ->orderBy('title')
            ->get()
            ->keyBy('slug');

        $blogs = Blog::where('status', 1)->latest('id')->take(3)->get();
        $serviceArea = $this->resolveServiceArea($slug, $locationPage);
        $localContact = $this->buildLocalContactPayload($serviceArea);
        $schemaAreaServed = $this->buildSchemaAreaServed($serviceArea);

        return view('frontend.locations.single', compact(
            'pageName',
            'slug',
            'locationPage',
            'services',
            'blogs',
            'localContact',
            'schemaAreaServed',
        ));
    }

    public function frontend_Service_Area_Single($slug)
    {
        if (in_array($slug, config('psfm_seo.canonical_local_seo_slugs', []), true)) {
            return redirect()->route('frontend_Locations_Single', ['location' => $slug], 301);
        }

        $sectorPages = config('psfm_seo.sector_pages', []);
        $landingPage = $sectorPages[$slug] ?? null;
        $localizedLandingPage = trans("site.sector_pages.$slug");

        if ($landingPage && is_array($localizedLandingPage) && !empty($localizedLandingPage)) {
            $landingPage = array_replace_recursive($landingPage, $localizedLandingPage);
        }

        if ($landingPage) {
            $pageName = $landingPage['headline'];
            $services = Service::publiclyVisible()
                ->whereIn('slug', $landingPage['related_services'] ?? [])
                ->orderBy('title')
                ->get()
                ->keyBy('slug');

            $canonicalUrl = route('frontend_ServiceArea_Single', ['landing' => $slug]);
            $localSeoPages = config('psfm_seo.local_seo_pages', []);
            $relatedLocationPages = collect($localSeoPages)
                ->only($landingPage['related_locations'] ?? [])
                ->whenEmpty(fn ($pages) => collect($localSeoPages)->take(4));
            $localizedLocalSeoPages = trans('site.local_seo_pages');

            if (is_array($localizedLocalSeoPages) && !empty($localizedLocalSeoPages)) {
                $relatedLocationPages = $relatedLocationPages->map(function ($localSeoPage, $relatedSlug) use ($localizedLocalSeoPages) {
                    if (isset($localizedLocalSeoPages[$relatedSlug]) && is_array($localizedLocalSeoPages[$relatedSlug])) {
                        return array_replace_recursive($localSeoPage, $localizedLocalSeoPages[$relatedSlug]);
                    }

                    return $localSeoPage;
                });
            }

            $serviceArea = $this->resolveServiceArea($slug, $landingPage);
            $localContact = $this->buildLocalContactPayload($serviceArea);
            $schemaAreaServed = $this->buildSchemaAreaServed($serviceArea);
            $landingType = 'service-area';

            return view('frontend.locations.service-area', compact(
                'pageName',
                'slug',
                'landingPage',
                'services',
                'canonicalUrl',
                'relatedLocationPages',
                'localContact',
                'schemaAreaServed',
                'landingType',
            ));
        }

        $localSeoPages = config('psfm_seo.local_seo_pages', []);
        $landingPage = $localSeoPages[$slug] ?? null;

        if ($landingPage) {
            return redirect()->route('frontend_Locations_Single', ['location' => $slug], 301);
        }

        abort(404);
    }

    private function renderLocalSeoLocationPage(string $slug)
    {
        $localSeoPages = config('psfm_seo.local_seo_pages', []);
        $landingPage = $localSeoPages[$slug] ?? null;
        $localizedLandingPage = trans("site.local_seo_pages.$slug");

        if ($landingPage && is_array($localizedLandingPage) && !empty($localizedLandingPage)) {
            $landingPage = array_replace_recursive($landingPage, $localizedLandingPage);
        }

        $cityReadiness = config("psfm_seo.local_seo_city_readiness.$slug", []);
        if (!empty($cityReadiness)) {
            $landingPage = array_replace_recursive($landingPage, $cityReadiness);
        }

        if (!$landingPage) {
            abort(404);
        }

        $pageName = $landingPage['headline'];
        $services = Service::publiclyVisible()
            ->whereIn('slug', $landingPage['related_services'] ?? [])
            ->orderBy('title')
            ->get()
            ->keyBy('slug');

        $canonicalUrl = route('frontend_Locations_Single', ['location' => $slug]);
        $relatedLocationPages = collect($localSeoPages)
            ->except($slug)
            ->take(4);
        $localizedLocalSeoPages = trans('site.local_seo_pages');

        if (is_array($localizedLocalSeoPages) && !empty($localizedLocalSeoPages)) {
            $relatedLocationPages = $relatedLocationPages->map(function ($localSeoPage, $relatedSlug) use ($localizedLocalSeoPages) {
                if (isset($localizedLocalSeoPages[$relatedSlug]) && is_array($localizedLocalSeoPages[$relatedSlug])) {
                    return array_replace_recursive($localSeoPage, $localizedLocalSeoPages[$relatedSlug]);
                }

                return $localSeoPage;
            });
        }
        $serviceArea = $this->resolveServiceArea($slug, $landingPage);
        $localContact = $this->buildLocalContactPayload($serviceArea);
        $schemaAreaServed = $this->buildSchemaAreaServed($serviceArea);
        $landingType = 'location';

        return view('frontend.locations.service-area', compact(
            'pageName',
            'slug',
            'landingPage',
            'services',
            'canonicalUrl',
            'relatedLocationPages',
            'localContact',
            'schemaAreaServed',
            'landingType',
        ));
    }

    private function buildLocalContactPayload(string $serviceArea): array
    {
        $hoursService = app(GoogleBusinessProfileHoursService::class);

        return [
            'service_area' => $serviceArea,
            'service_coverage' => $this->formatServiceCoverage($serviceArea),
            'office_hours' => $hoursService->officeHoursText(),
            'online_support' => $hoursService->onlineSupportText(),
            'opening_hours_schema' => $hoursService->openingHoursSpecification(),
        ];
    }

    private function resolveServiceArea(string $slug, array $page): string
    {
        if (!empty($page['city'])) {
            return $page['city'];
        }

        $knownAreas = app()->getLocale() === 'ar'
            ? [
                'jeddah' => 'جدة',
                'riyadh' => 'الرياض',
                'makkah' => 'مكة',
                'madinah' => 'المدينة المنورة',
                'dammam' => 'الدمام',
                'khobar' => 'الخبر',
                'jubail' => 'الجبيل',
                'yanbu' => 'ينبع',
                'saudi-arabia' => 'المملكة العربية السعودية',
            ]
            : [
                'jeddah' => 'Jeddah',
                'riyadh' => 'Riyadh',
                'makkah' => 'Makkah',
                'madinah' => 'Madinah',
                'dammam' => 'Dammam',
                'khobar' => 'Khobar',
                'jubail' => 'Jubail',
                'yanbu' => 'Yanbu',
                'saudi-arabia' => 'Saudi Arabia',
            ];

        return $knownAreas[$slug] ?? ($page['service_area'] ?? $page['area'] ?? $page['headline'] ?? ucwords(str_replace('-', ' ', $slug)));
    }

    private function formatServiceCoverage(string $serviceArea): string
    {
        if ($this->isSaudiWideArea($serviceArea)) {
            return __('site.locations.local_contact.coverage_country');
        }

        return __('site.locations.local_contact.coverage_format', ['area' => $serviceArea]);
    }

    private function buildSchemaAreaServed(string $serviceArea): array
    {
        return [[
            '@type' => $this->isSaudiWideArea($serviceArea) ? 'Country' : 'City',
            'name' => $this->isSaudiWideArea($serviceArea) ? 'Saudi Arabia' : $serviceArea,
        ]];
    }

    private function isSaudiWideArea(string $serviceArea): bool
    {
        $normalized = strtolower($serviceArea);

        return str_contains($normalized, 'saudi arabia')
            || str_contains($normalized, 'ksa')
            || str_contains($serviceArea, 'السعودية')
            || str_contains($serviceArea, 'المملكة');
    }
}
