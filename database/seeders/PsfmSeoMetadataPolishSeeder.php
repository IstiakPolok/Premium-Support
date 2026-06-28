<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PsfmSeoMetadataPolishSeeder extends Seeder
{
    public function run(): void
    {
        $this->polishBlogs();
        $this->polishOlderBlogMetadata();
        $this->polishServices();
    }

    private function polishBlogs(): void
    {
        $blogMetadata = [
            'jeddah-facility-building-maintenance-risk-review' => [
                'title' => 'Jeddah Facility Building Maintenance Risk Review',
                'meta_title_ar' => 'مراجعة مخاطر صيانة منشآت جدة | PSFM',
                'meta_title' => 'Jeddah Facility Building Maintenance Risk Review | PSFM',
                'meta_description' => 'PSFM reviews building maintenance risks for Jeddah facilities, with practical checks for safety, uptime, and site readiness.',
            ],
            'facility-management-warehouses-logistics-dammam-khobar-jubail' => [
                'meta_title' => 'Warehouse FM in Dammam, Khobar & Jubail | PSFM',
                'meta_description' => 'PSFM explains facility and manpower support for warehouse and logistics sites in Dammam, Khobar, and Jubail.',
            ],
            'facility-management-retail-malls-riyadh-jeddah' => [
                'meta_title' => 'Retail Mall Facility Management Riyadh & Jeddah | PSFM',
                'meta_description' => 'PSFM explains FM planning for retail malls and high-traffic commercial properties in Riyadh and Jeddah.',
            ],
            'carpet-upholstery-cleaning-hotels-jeddah-makkah-madinah' => [
                'meta_title' => 'Hotel Carpet & Upholstery Cleaning KSA | PSFM',
                'meta_description' => 'PSFM explains carpet and upholstery cleaning planning for hotels in Jeddah, Makkah, and Madinah.',
            ],
            'recruitment-workforce-supply-services-saudi-projects' => [
                'meta_title' => 'Recruitment & Workforce Supply for Saudi Projects | PSFM',
                'meta_description' => 'PSFM explains recruitment and workforce supply planning for Saudi facility, cleaning, logistics, and project teams.',
            ],
            'event-support-manpower-riyadh-jeddah-corporate-operations' => [
                'meta_title' => 'Event Support Manpower Riyadh & Jeddah | PSFM',
                'meta_description' => 'PSFM explains event manpower, cleaning support, setup assistance, and site coordination in Riyadh and Jeddah.',
            ],
            'how-to-choose-facility-management-company-saudi-arabia' => [
                'meta_title' => 'Choosing FM Company in Saudi Arabia | PSFM',
            ],
            'facility-management-manpower-cleaning-services-saudi-arabia-ksa' => [
                'meta_title' => 'FM, Manpower & Cleaning in Saudi Arabia | PSFM',
            ],
            'future-of-facility-management-services-in-saudi-arabia' => [
                'meta_title' => 'Future of FM Services in Saudi Arabia | PSFM',
            ],
            'best-facility-management-company-saudi-arabia' => [
                'meta_title' => 'Facility Management Provider in Saudi Arabia | PSFM',
            ],
            'best-facility-management-company-in-saudi-arabia-ksa' => [
                'meta_title' => 'B2B Facility Management in Saudi Arabia | PSFM',
            ],
        ];

        foreach ($blogMetadata as $slug => $metadata) {
            Blog::where('slug', $slug)->update($metadata);
        }
    }

    private function polishOlderBlogMetadata(): void
    {
        $blogs = Blog::query()
            ->where('status', 1)
            ->get(['id', 'slug', 'title', 'sort_description', 'description', 'meta_title', 'meta_description']);

        $assignedTitles = [];

        foreach ($blogs as $blog) {
            $effectiveTitle = $this->effectiveBlogTitle($blog);

            if (Str::length($effectiveTitle) <= 60) {
                $assignedTitles[Str::lower($effectiveTitle)] = true;
            }
        }

        foreach ($blogs as $blog) {
            $effectiveTitle = $this->effectiveBlogTitle($blog);
            $effectiveDescription = $this->effectiveBlogDescription($blog);
            $updates = [];

            if (Str::length($effectiveTitle) > 60) {
                $newTitle = $this->uniqueBlogMetaTitle($blog, $assignedTitles);
                $updates['meta_title'] = $newTitle;
                $assignedTitles[Str::lower($newTitle)] = true;
            }

            if (Str::length($effectiveDescription) > 160) {
                $updates['meta_description'] = $this->compactBlogMetaDescription($blog);
            }

            if (! empty($updates)) {
                $blog->update($updates);
            }
        }
    }

    private function effectiveBlogTitle(Blog $blog): string
    {
        $title = trim((string) ($blog->meta_title ?: $blog->title));

        return $title !== '' ? $title : 'PSFM Insight | PSFM';
    }

    private function effectiveBlogDescription(Blog $blog): string
    {
        $description = trim((string) ($blog->meta_description ?: $blog->sort_description ?: strip_tags((string) $blog->description)));

        return preg_replace('/\s+/u', ' ', $description) ?: '';
    }

    private function uniqueBlogMetaTitle(Blog $blog, array $assignedTitles): string
    {
        $base = $this->compactBlogTitleBase($blog);
        $title = $this->fitBlogTitle($base);

        if (! isset($assignedTitles[Str::lower($title)])) {
            return $title;
        }

        $suffix = $this->blogTitleSuffix((string) $blog->slug);
        $baseWithSuffix = trim($base . ' ' . $suffix);

        return $this->fitBlogTitle($baseWithSuffix);
    }

    private function compactBlogTitleBase(Blog $blog): string
    {
        $slug = Str::lower((string) $blog->slug);
        $market = $this->blogMarket($slug);
        $topic = $this->blogTopic($slug, $this->effectiveBlogTitle($blog));

        $base = $market !== '' ? "{$topic} in {$market}" : "{$topic} Guide";

        return preg_replace('/\s+/u', ' ', trim($base));
    }

    private function fitBlogTitle(string $base): string
    {
        $base = str_replace(
            [' Services', ' Company', ' Professional', ' Commercial and ', ' Facility Management'],
            ['', '', '', ' Commercial & ', ' FM'],
            $base
        );

        $base = trim(preg_replace('/\s+/u', ' ', $base));

        while (Str::length($base . ' | PSFM') > 60 && str_contains($base, ' and ')) {
            $base = preg_replace('/\s+and\s+/u', ' & ', $base, 1);
        }

        $maxBaseLength = 53;

        if (Str::length($base) > $maxBaseLength) {
            $words = preg_split('/\s+/u', $base) ?: [];
            $short = '';

            foreach ($words as $word) {
                $candidate = trim($short . ' ' . $word);

                if (Str::length($candidate) > $maxBaseLength) {
                    break;
                }

                $short = $candidate;
            }

            $base = $short !== '' ? $short : Str::substr($base, 0, $maxBaseLength);
        }

        return trim($base) . ' | PSFM';
    }

    private function compactBlogMetaDescription(Blog $blog): string
    {
        $slug = Str::lower((string) $blog->slug);
        $market = $this->blogMarket($slug) ?: 'Saudi Arabia';
        $topic = Str::lower($this->blogTopic($slug, $this->effectiveBlogTitle($blog)));

        return "PSFM explains {$topic} for {$market} clients, covering scope, supervision, service planning, and quotation readiness.";
    }

    private function blogMarket(string $slug): string
    {
        $cities = [
            'jeddah' => 'Jeddah',
            'riyadh' => 'Riyadh',
            'dammam' => 'Dammam',
            'khobar' => 'Khobar',
            'jubail' => 'Jubail',
            'yanbu' => 'Yanbu',
            'makkah' => 'Makkah',
            'madinah' => 'Madinah',
        ];

        $matched = [];

        foreach ($cities as $needle => $city) {
            if (str_contains($slug, $needle)) {
                $matched[] = $city;
            }
        }

        if (count($matched) >= 2) {
            return implode(', ', array_slice($matched, 0, -1)) . ' & ' . end($matched);
        }

        if (count($matched) === 1) {
            return $matched[0];
        }

        return str_contains($slug, 'ksa') || str_contains($slug, 'saudi-arabia')
            ? 'Saudi Arabia'
            : '';
    }

    private function blogTopic(string $slug, string $currentTitle): string
    {
        $topicRules = [
            'facility-management-cost' => 'FM Cost Planning',
            'jeddah-commercial-facility-management-checklist' => 'Commercial FM Checklist',
            'facility-management-offices-hotels-checklist' => 'FM Checklist for Offices & Hotels',
            'facility-management-services-jeddah-business-checklist' => 'FM Business Checklist',
            'facility-management-cleaning-hvac-manpower' => 'FM, Cleaning & Manpower',
            'best-facility-management-company-in-saudi-arabia-riyadh-jeddah-dammam' => 'Facility Management Coverage',
            'facility-management' => 'Facility Management',
            'warehouse-manpower-facility' => 'Warehouse FM & Manpower',
            'warehouse-manpower' => 'Warehouse Manpower',
            'loading-unloading' => 'Loading Labour',
            'heavy-labour' => 'Loading Labour',
            'industrial-manpower' => 'Industrial Manpower',
            'manpower-supply-planning' => 'Manpower Planning',
            'manpower-recruitment' => 'Manpower Recruitment',
            'manpower-supply' => 'Manpower Supply',
            'choose-manpower' => 'Choosing Manpower Supply',
            'outsourcing-manpower' => 'Outsourced Manpower',
            'recruitment-company' => 'Recruitment Support',
            'recruitment-workforce' => 'Recruitment & Workforce',
            'overseas-recruitment' => 'Recruitment Mobilization',
            'cleaning-services-commercial' => 'Commercial Cleaning',
            'commercial-cleaning' => 'Commercial Cleaning',
            'best-cleaning' => 'Commercial Cleaning',
            'professional-cleaning' => 'Professional Cleaning',
            'office-cleaning' => 'Office Cleaning',
            'monthly-cleaning' => 'Monthly Cleaning Contracts',
            'post-construction-cleaning' => 'Post-Construction Cleaning',
            'cleaning-services' => 'Cleaning Services',
            'home-cleaning' => 'Cleaning & Housekeeping',
            'residential-cleaning' => 'Residential Cleaning',
            'housekeeping-hotels' => 'Hotel Housekeeping',
            'hotel-housekeeping' => 'Hotel Housekeeping & Soft FM',
            'housekeeping' => 'Housekeeping Services',
            'soft-fm-vs-hard-fm' => 'Soft FM vs Hard FM',
            'hospitality-staffing' => 'Hospitality Staffing',
            'professional-baristas' => 'Hospitality Manpower',
            'event-support' => 'Event Support Manpower',
            'summer-hvac' => 'Summer HVAC Maintenance',
            'hvac-maintenance' => 'HVAC Maintenance',
            'mep-maintenance' => 'MEP Maintenance',
            'plumbing-maintenance' => 'Plumbing Maintenance',
            'electrical-maintenance' => 'Electrical Maintenance',
            'electrical-technician' => 'Electrical Maintenance',
            'building-maintenance' => 'Building Maintenance',
            'monthly-maintenance' => 'Monthly Maintenance',
            'maintenance-operation' => 'Maintenance Operations',
            'home-repair-maintenance' => 'Building Repair & Maintenance',
            'civil-works' => 'Civil Works',
            'civil-and-mechanical' => 'Civil & Technical Works',
            'painting' => 'Painting & Civil Works',
            'welding' => 'Technical Workforce',
            'construction-consultancy' => 'Contracting Support',
            'uniform-workwear' => 'Workwear Supply',
            'pantry-office-boy' => 'Office Support Manpower',
            'retail-mall' => 'Retail Mall Facility Support',
            'future-of-facility' => 'Future of Facility Management',
            'apply-jobs' => 'Facility Careers',
            'message-from-the-managing-director' => 'PSFM Service Commitment',
            'psfm-journey' => 'PSFM Facility Management Journey',
            'from-struggle-to-strength' => 'PSFM Company Journey',
            'how-psfm-delivers' => 'PSFM Operational Support',
        ];

        foreach ($topicRules as $needle => $topic) {
            if (str_contains($slug, $needle)) {
                return $topic;
            }
        }

        $baseTitle = preg_replace('/\s*\|\s*PSFM.*$/iu', '', $currentTitle) ?: $currentTitle;

        return trim((string) $baseTitle);
    }

    private function blogTitleSuffix(string $slug): string
    {
        foreach (['Checklist', 'Planning', 'Operations', 'Commercial', 'Project', 'Support', 'Guide'] as $suffix) {
            if (str_contains(Str::lower($slug), Str::lower($suffix))) {
                return $suffix;
            }
        }

        return 'Insight';
    }

    private function polishServices(): void
    {
        $serviceMetadata = [
            'facilities-management' => [
                'meta_description' => 'PSFM provides facility management, manpower, cleaning, HVAC, MEP, civil works, and maintenance across Saudi Arabia.',
            ],
            'civil-construction' => [
                'meta_description' => 'PSFM supports civil works and contracting needs in Saudi Arabia for commercial, industrial, and project environments.',
            ],
            'heavy-equipments' => [
                'meta_description' => 'PSFM supports heavy equipment coordination, material handling, industrial site support, and project equipment needs in Saudi Arabia.',
            ],
            'maintenance-operation-services' => [
                'meta_description' => 'PSFM supports planned and reactive maintenance, HVAC, MEP, electrical, plumbing, and building support in Saudi Arabia.',
            ],
            'mep-contracting' => [
                'meta_description' => 'PSFM supports MEP, electrical, plumbing, HVAC, and building maintenance coordination for Saudi facilities.',
            ],
            'industrial-services' => [
                'meta_description' => 'PSFM provides industrial manpower and support services for warehouses, logistics sites, industrial facilities, and projects in Saudi Arabia.',
            ],
            'recruitment-and-workforce-supply' => [
                'meta_description' => 'PSFM supports recruitment and workforce supply planning for Saudi facility, cleaning, logistics, and project operations.',
            ],
        ];

        foreach ($serviceMetadata as $slug => $metadata) {
            Service::where('slug', $slug)->update($metadata);
        }
    }
}
