<?php

namespace App\Http\Controllers\AdminSettings;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Project;
use App\Models\ProgrammaticSeoPage;
use App\Models\Service;
use App\Support\LocalizedSeoUrl;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class SettingsSitemapController extends Controller
{
    public function admin_Settings_Sitemap()
    {
        return view('backend.theme-option.sitemap');
    }


    public function admin_Settings_Sitemap_Generate()
    {

        $sitemapPath = 'sitemap.xml';
        # Check if the old sitemap file exists and delete it
        if (File::exists($sitemapPath)) {
            File::delete($sitemapPath);
        }

        $sitemap = Sitemap::create();

        $arabicStaticUrls = [
            route('home_Index'),
            route('frontend_Service_Index'),
            route('frontend_Locations_Index'),
            route('frontend_Contact_Index'),
        ];

        collect([
            route('home_Index'),
            route('frontend_About_Index'),
            route('frontend_Industries_Index'),
            route('frontend_Rfq_Index'),
            route('frontend_Tenders_Index'),
            route('frontend_Case_Studies_Index'),
            route('frontend_Vendor_Registration_Create'),
            route('frontend_Service_Index'),
            route('frontend_Locations_Index'),
            route('frontend_Careers_Index'),
            route('frontend_Blog_Index'),
            route('frontend_Project_Index'),
            route('frontend_Faqs_Index'),
            route('frontend_clients_Index'),
            route('frontend_reviews_Index'),
            route('frontend_Teams_Index'),
            route('frontend_Contact_Index'),
            route('frontend_PrivacyPolicy_Index'),
            route('frontend_Terms_Conditions_Index'),
            route('frontend_PaymentPolicy_Index'),
        ])->unique()->each(function (string $url) use ($sitemap, $arabicStaticUrls) {
            $this->addSitemapUrl($sitemap, $url, 0.8, Url::CHANGE_FREQUENCY_WEEKLY);

            if (in_array($url, $arabicStaticUrls, true)) {
                $this->addSitemapUrl($sitemap, LocalizedSeoUrl::forLocale($url, 'ar'), 0.78, Url::CHANGE_FREQUENCY_WEEKLY);
            }
        });

        collect([
            'corporate-offices',
            'hospitality',
            'retail',
            'industrial',
            'residential-compounds',
        ])->each(function (string $industrySlug) use ($sitemap) {
            $this->addSitemapUrl(
                $sitemap,
                route('frontend_Industry_Single', $industrySlug),
                0.78,
                Url::CHANGE_FREQUENCY_MONTHLY
            );
        });

        $mainServiceSlugs = config('psfm.services.main_slugs', []);

        Service::publiclyVisible()
            ->when(!empty($mainServiceSlugs), fn ($query) => $query->whereIn('slug', $mainServiceSlugs))
            ->orderBy('title')
            ->get()
            ->unique('slug')
            ->each(function (Service $service) use ($sitemap) {
                $url = route('frontend_Service_Single', $service->slug);
                $this->addSitemapUrl($sitemap, $url, 0.9, Url::CHANGE_FREQUENCY_WEEKLY);

                if (in_array($service->slug, $this->arabicPriorityServiceSlugs(), true)) {
                    $this->addSitemapUrl($sitemap, LocalizedSeoUrl::forLocale($url, 'ar'), 0.88, Url::CHANGE_FREQUENCY_WEEKLY);
                }
            });

        collect(config('psfm_seo.location_pages', []))
            ->keys()
            ->each(function (string $slug) use ($sitemap) {
                $url = route('frontend_Locations_Single', $slug);
                $this->addSitemapUrl($sitemap, $url, 0.75, Url::CHANGE_FREQUENCY_MONTHLY);

                if (in_array($slug, $this->arabicPriorityLocationSlugs(), true)) {
                    $this->addSitemapUrl($sitemap, LocalizedSeoUrl::forLocale($url, 'ar'), 0.74, Url::CHANGE_FREQUENCY_MONTHLY);
                }
            });

        collect(config('psfm_seo.local_seo_pages', []))
            ->reject(fn (array $page) => stripos($page['meta_robots'] ?? '', 'noindex') !== false)
            ->keys()
            ->each(function (string $slug) use ($sitemap) {
                $url = route('frontend_Locations_Single', $slug);
                $this->addSitemapUrl($sitemap, $url, 0.85, Url::CHANGE_FREQUENCY_MONTHLY);

                if (in_array($slug, $this->arabicPriorityLocalSeoSlugs(), true)) {
                    $this->addSitemapUrl($sitemap, LocalizedSeoUrl::forLocale($url, 'ar'), 0.83, Url::CHANGE_FREQUENCY_MONTHLY);
                }
            });

        collect(config('psfm_seo.sector_pages', []))
            ->keys()
            ->reject(fn (string $slug) => in_array($slug, config('psfm_seo.canonical_local_seo_slugs', []), true))
            ->each(function (string $slug) use ($sitemap) {
                $url = route('frontend_ServiceArea_Single', $slug);
                $this->addSitemapUrl($sitemap, $url, 0.82, Url::CHANGE_FREQUENCY_MONTHLY);

                if (in_array($slug, $this->arabicPrioritySectorSlugs(), true)) {
                    $this->addSitemapUrl($sitemap, LocalizedSeoUrl::forLocale($url, 'ar'), 0.8, Url::CHANGE_FREQUENCY_MONTHLY);
                }
            });

        if (\Illuminate\Support\Facades\Schema::hasTable('programmatic_seo_pages')) {
            ProgrammaticSeoPage::where('status', 'published')
                ->where(function ($query) {
                    $query->whereNull('index_status')
                        ->orWhere('index_status', 'not like', '%noindex%');
                })
                ->get()
                ->each(function (ProgrammaticSeoPage $page) use ($sitemap) {
                    if ($page->shouldExposeLocale('en')) {
                        $this->addSitemapUrl($sitemap, $page->publicUrl('en'), 0.74, Url::CHANGE_FREQUENCY_MONTHLY);
                    }

                    if ($page->shouldExposeLocale('ar')) {
                        $this->addSitemapUrl($sitemap, $page->publicUrl('ar'), 0.73, Url::CHANGE_FREQUENCY_MONTHLY);
                    }
                });
        }

        Blog::where('status', 1)
            ->where(function ($query) {
                $query->whereNull('meta_robots')
                    ->orWhere('meta_robots', 'not like', '%noindex%');
            })
            ->latest('id')
            ->get()
            ->unique('slug')
            ->each(function (Blog $blog) use ($sitemap) {
                $url = $blog->publicUrl('en');

                if ($blog->shouldExposeLocale('en')) {
                    $this->addSitemapUrl($sitemap, $url, 0.55, Url::CHANGE_FREQUENCY_MONTHLY);
                }

                if ($blog->shouldExposeLocale('ar')) {
                    $this->addSitemapUrl($sitemap, $blog->publicUrl('ar'), 0.54, Url::CHANGE_FREQUENCY_MONTHLY);
                }
            });

        Project::where('status', 1)
            ->latest('id')
            ->get()
            ->unique(fn (Project $project) => $project->slug ?: (string) $project->id)
            ->each(fn (Project $project) => $sitemap->add(
                Url::create(route('frontend_Project_Single', $project->slug ?: $project->id))
                    ->setPriority(0.5)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            ));

        $sitemap->writeToFile($sitemapPath);

        # Optionally, you can return a response or redirect the user
        return redirect()->route('admin_Settings_Sitemap')->with('success_message', 'Sitemap Generated Successfully!');
    }

    private function addSitemapUrl(Sitemap $sitemap, string $url, float $priority, string $frequency): void
    {
        $sitemap->add(
            Url::create($this->canonicalSitemapUrl($url))
                ->setPriority($priority)
                ->setChangeFrequency($frequency)
        );
    }

    private function canonicalSitemapUrl(string $url): string
    {
        $baseUrl = rtrim(config('psfm.contact.website') ?: 'https://www.premium-sa.com', '/');
        if (!preg_match('/^https?:\/\//i', $baseUrl)) {
            $baseUrl = 'https://' . ltrim($baseUrl, '/');
        }
        $path = parse_url($url, PHP_URL_PATH) ?: '';
        $query = parse_url($url, PHP_URL_QUERY);

        return $baseUrl . ($path === '/' ? '' : $path) . ($query ? '?' . $query : '');
    }

    private function arabicPriorityServiceSlugs(): array
    {
        return [
            'facilities-management',
            'manpower-supply-services',
            'specialized-cleaning-services',
            'maintenance-operation-services',
            'mep-contracting',
        ];
    }

    private function arabicPriorityLocationSlugs(): array
    {
        return ['jeddah', 'riyadh', 'dammam', 'khobar'];
    }

    private function arabicPriorityLocalSeoSlugs(): array
    {
        return [
            'facility-management-company-jeddah',
            'manpower-supply-company-jeddah',
            'cleaning-services-jeddah',
            'renovation-services-jeddah',
            'contracting-services-jeddah',
            'office-facility-management-services-jeddah',
            'hotel-facility-management-services-jeddah',
            'compound-facility-management-services-jeddah',
            'warehouse-facility-management-services-jeddah',
            'retail-facility-management-services-jeddah',
            'construction-site-facility-management-services-jeddah',
            'industrial-facility-management-services-jeddah',
            'facility-management-company-riyadh',
            'manpower-supply-company-riyadh',
            'facility-management-company-dammam',
            'facility-management-company-khobar',
        ];
    }

    private function arabicPrioritySectorSlugs(): array
    {
        return [
            'maintenance-services-jeddah',
            'electrical-maintenance-services-jeddah',
            'plumbing-services-jeddah',
            'civil-works-contractor-jeddah',
            'facility-management-hotels-hospitality-saudi-arabia',
            'office-facility-management-services-saudi-arabia',
            'warehouse-facility-management-services-saudi-arabia',
            'shopping-mall-facility-management-saudi-arabia',
            'residential-compound-facility-management-saudi-arabia',
            'factory-facility-management-services-saudi-arabia',
            'soft-fm-services-saudi-arabia',
            'hard-fm-services-saudi-arabia',
        ];
    }

    private function arabicPriorityBlogSlugs(): array
    {
        return [
            'how-to-choose-best-facility-management-company-saudi-arabia',
            'facility-management-company-jeddah-procurement-checklist',
            'manpower-supply-company-saudi-arabia-contract-staffing-guide',
            'commercial-cleaning-services-jeddah-offices-hotels-retail',
            'hvac-building-maintenance-services-saudi-arabia',
            'hard-soft-facility-management-services-ksa',
            'facility-management-cost-planning-saudi-businesses',
            'outsourced-facility-support-riyadh-jeddah-dammam',
            'jeddah-facility-management-offices-hotels-checklist',
            'jeddah-commercial-cleaning-schedules-offices-retail',
            'jeddah-hvac-maintenance-planning-commercial-buildings',
            'jeddah-manpower-mobilization-project-sites',
            'jeddah-building-maintenance-risk-checklist',
            'jeddah-office-facility-management-scope-checklist',
            'jeddah-hotel-cleaning-housekeeping-plan',
            'jeddah-commercial-building-hvac-readiness',
            'jeddah-construction-project-manpower-planning',
            'jeddah-facility-building-maintenance-risk-review',
        ];
    }
}
