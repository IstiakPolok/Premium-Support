<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Banner;
use App\Models\Currency;
use App\Models\Blog;
use App\Models\Client;
use App\Models\PageSection;
use App\Models\Project;
use App\Models\Review;
use App\Models\Service;
use App\Models\Team;
use App\Models\WebsiteInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Support\PublicMedia;

class HomeController extends Controller
{
    private const HOME_CACHE_SECONDS = 600;

    public function home_Index(Request $request)
    {
        $serviceMediaFiles = $this->cachedMediaFilenames('service');
        $reviewMediaFiles = $this->cachedMediaFilenames('review');
        $clientMediaFiles = $this->cachedMediaFilenames('client');

        $currency = Cache::remember('psfm.home.currency', self::HOME_CACHE_SECONDS, fn () => Currency::first());
        $abouts = Cache::remember('psfm.home.about', self::HOME_CACHE_SECONDS, fn () => About::where('status', 1)->first());
        $websiteInfo = Cache::remember('psfm.home.website_info', self::HOME_CACHE_SECONDS, fn () => WebsiteInfo::first());
        $allServices = Cache::remember('psfm.home.services', self::HOME_CACHE_SECONDS, fn () => Service::publiclyVisible()->orderBy('title')->get());
        $heroBanners = Cache::remember('psfm.home.hero_banners', self::HOME_CACHE_SECONDS, fn () => Banner::where('status', 1)->latest('id')->limit(8)->get());
        $heroBanner = $heroBanners->first();
        $blogs = Cache::remember('psfm.home.blogs.latest', self::HOME_CACHE_SECONDS, fn () => Blog::where('status', 1)->latest('id')->limit(3)->get());
        $projects = Cache::remember('psfm.home.projects.latest', self::HOME_CACHE_SECONDS, fn () => Project::where('status', 1)->latest('id')->limit(6)->get());
        $teams = Cache::remember('psfm.home.teams.latest', self::HOME_CACHE_SECONDS, fn () => Team::where('status', 1)->latest('id')->limit(10)->get());
        $reviews = Cache::remember('psfm.home.reviews.latest', self::HOME_CACHE_SECONDS, fn () => Review::where('status', 1)->latest('id')->limit(6)->get())->map(function ($review) use ($reviewMediaFiles) {
            $review->image_url = $this->buildMediaAssetUrl('review', $review->image, $reviewMediaFiles);
            return $review;
        });
        $clients = Cache::remember('psfm.home.clients.latest', self::HOME_CACHE_SECONDS, fn () => Client::where('status', 1)->latest('id')->limit(24)->get())->map(function ($client) use ($clientMediaFiles) {
            $client->logo_url = $this->buildMediaAssetUrl('client', $client->image, $clientMediaFiles);
            return $client;
        });

        $localizedHome = trans('site.home');
        if (!is_array($localizedHome) || empty($localizedHome)) {
            $localizedHome = config('psfm.homepage', []);
        }

        $coreServicePillars = collect($localizedHome['core_service_pillars'] ?? config('psfm.homepage.core_service_pillars', []))
            ->unique('slug')
            ->map(function (array $pillar) use ($allServices, $serviceMediaFiles) {
                $service = $allServices->firstWhere('slug', $pillar['slug']);
                $imageFilename = $service?->image;

                if (!$imageFilename || !$serviceMediaFiles->contains($imageFilename)) {
                    $imageFilename = $serviceMediaFiles->first(function (string $filename) use ($pillar, $service) {
                        $normalizedFilename = Str::lower($filename);

                        return Str::contains($normalizedFilename, Str::lower($pillar['slug']))
                            || ($service?->title && Str::contains($normalizedFilename, Str::lower(Str::slug($service->title))));
                    });
                }

                return array_merge($pillar, [
                    'service' => $service,
                    'image_url' => $imageFilename ? asset('/media/service/' . PublicMedia::safeFilename($imageFilename)) : null,
                ]);
            })
            ->filter(fn (array $pillar) => $pillar['service'])
            ->values();

        $featuredServiceCards = $coreServicePillars;
        $whyChooseUs = collect($localizedHome['why_choose_us'] ?? config('psfm.homepage.why_choose_us', []));
        $serviceCategories = collect($localizedHome['service_categories'] ?? config('psfm.homepage.service_categories', []));
        $serviceCitySectorClusters = collect($localizedHome['service_city_sector_clusters'] ?? config('psfm.homepage.service_city_sector_clusters', []));
        $industries = collect($localizedHome['industries'] ?? config('psfm.homepage.industries', []));
        $capabilities = collect($localizedHome['capabilities'] ?? config('psfm.homepage.capabilities', []));
        $processSteps = collect($localizedHome['process_steps'] ?? config('psfm.homepage.process_steps', []));
        $locations = collect($localizedHome['locations'] ?? config('psfm.homepage.locations', []))->map(function ($location) {
            if (!array_key_exists('slug', $location)) {
                $location['slug'] = \Illuminate\Support\Str::slug($location['title']);
            }

            return $location;
        });
        $homepageLocalSeoSlugs = [
            'facility-management-company-jeddah',
            'facility-management-company-riyadh',
            'facility-management-company-makkah',
            'facility-management-company-dammam',
            'facility-management-company-khobar',
            'facility-management-company-jubail',
            'facility-management-company-yanbu',
            'facility-management-services-saudi-arabia',
        ];
        $localSeoPages = collect(config('psfm_seo.local_seo_pages', []))->only($homepageLocalSeoSlugs);
        $pageSections = Cache::remember('psfm.home.page_sections', self::HOME_CACHE_SECONDS, fn () => PageSection::activeFor('home'));

        return view('frontend.home.index', compact(
            'currency',
            'abouts',
            'websiteInfo',
            'allServices',
            'heroBanner',
            'heroBanners',
            'coreServicePillars',
            'featuredServiceCards',
            'serviceCategories',
            'serviceCitySectorClusters',
            'whyChooseUs',
            'industries',
            'capabilities',
            'processSteps',
            'locations',
            'localSeoPages',
            'pageSections',
            'localizedHome',
            'blogs',
            'projects',
            'teams',
            'reviews',
            'clients',
        ));
    }

    private function cachedMediaFilenames(string $directory)
    {
        return Cache::remember("psfm.home.media.{$directory}", self::HOME_CACHE_SECONDS, fn () => $this->getMediaFilenames($directory));
    }

    private function getMediaFilenames(string $directory)
    {
        $path = base_path("media/{$directory}");

        if (!File::exists($path)) {
            return collect();
        }

        return collect(File::files($path))->map(function ($file) {
            return $file->getFilename();
        });
    }

    private function buildMediaAssetUrl(string $directory, ?string $filename, $availableFiles): ?string
    {
        $filename = PublicMedia::safeFilename($filename);

        if (!$filename || !$availableFiles->contains($filename)) {
            return null;
        }

        $pathInfo = pathinfo($filename);
        $webpFilename = ($pathInfo['filename'] ?? $filename) . '.webp';

        if (($pathInfo['extension'] ?? '') !== 'webp' && $availableFiles->contains($webpFilename)) {
            return $this->publicMediaAssetUrl("/media/{$directory}/" . PublicMedia::safeFilename($webpFilename));
        }

        return $this->publicMediaAssetUrl("/media/{$directory}/" . PublicMedia::safeFilename($filename));
    }

    private function publicMediaAssetUrl(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        $host = request()->getHost();

        if (Str::endsWith($host, '.premium-sa.com') && !in_array($host, ['www.premium-sa.com'], true)) {
            return 'https://www.premium-sa.com' . $path;
        }

        return asset($path);
    }


    public function home_Index_Search(Request $request)
    {

        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $productQuery = Currency::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->orWhere('code', 'like', '%' . $query . '%')
            ->orWhere('tags', 'like', '%' . $query . '%')
            ->orWhere('colors', 'like', '%' . $query . '%')
            ->orWhere('brand', 'like', '%' . $query . '%')
            ->orWhere('language', 'like', '%' . $query . '%');

        $productsCount = $productQuery->count();
        $products = $productQuery->paginate(35);
        # currency
        $currency = Currency::first();

        $shopPageName = 'Search';

        return view('frontend.home.search', compact(
            'currency',
        ));
    }
}
