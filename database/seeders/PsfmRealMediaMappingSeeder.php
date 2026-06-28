<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\PageSection;
use App\Models\PageSectionItem;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class PsfmRealMediaMappingSeeder extends Seeder
{
    public function run(): void
    {
        $this->backupCurrentImageMappings();
        $this->updateImages(Service::class, 'services', $this->serviceImages());
        $this->updateImages(Blog::class, 'blogs', $this->blogImages());
        $this->updateImages(Project::class, 'projects', $this->projectImages());
        $this->updateHomepageProjectSectionIfPresent();
    }

    private function serviceImages(): array
    {
        return [
            'facilities-management' => 'psfm-facility-management-technical-team.jpg',
            'manpower-supply-services' => 'psfm-manpower-supply-warehouse-team.jpg',
            'recruitment' => 'psfm-manpower-supply-warehouse-team.jpg',
            'soft-services-housekeeping' => 'psfm-housekeeping-retail-cleaning.jpg',
            'specialized-cleaning-services' => 'psfm-cleaning-commercial-site.jpg',
            'carpet-cleaning' => 'psfm-commercial-office-cleaning.jpg',
            'maintenance-operation-services' => 'psfm-maintenance-civil-parking-support.jpg',
            'mep-contracting' => 'psfm-mep-electrical-team-preparation.jpg',
            'civil-construction' => 'psfm-civil-works-parking-support.jpg',
            'industrial-services' => 'psfm-industrial-container-logistics.jpg',
            'heavy-equipments' => 'psfm-industrial-container-logistics.jpg',
            'loading-unloading-labour-ksa' => 'psfm-loading-unloading-container-support.jpg',
            'warehouse-logistics-manpower' => 'psfm-warehouse-logistics-support.jpg',
            'event-management' => 'psfm-project-site-logistics-control.jpg',
            'regarding-garments' => 'psfm-retail-cleaning-support.jpg',
        ];
    }

    private function blogImages(): array
    {
        return [
            'facility-management-company-jeddah-business-guide' => 'psfm-facility-management-technical-team.jpg',
            'professional-cleaning-housekeeping-services-saudi-businesses' => 'psfm-cleaning-commercial-site.jpg',
            'manpower-supply-saudi-arabia-reliable-workforce-partner' => 'psfm-manpower-supply-warehouse-team.jpg',
            'building-maintenance-services-saudi-arabia-hvac-electrical-plumbing-civil' => 'psfm-mep-electrical-team-preparation.jpg',
            'complete-facility-management-commercial-industrial-clients-ksa' => 'psfm-industrial-container-logistics.jpg',
            'psfm-reliable-facility-management-partner-saudi-arabia' => 'psfm-facility-management-technical-team.jpg',
            'facility-management-manpower-support-major-cities-saudi-arabia' => 'psfm-container-inspection-supervision.jpg',
            'cleaning-housekeeping-maintenance-commercial-facilities-jeddah' => 'psfm-commercial-office-cleaning.jpg',
            'bangladeshi-recruitment-manpower-supply-ksa-guide' => 'psfm-manpower-supply-warehouse-team.jpg',
            'recruitment-company-saudi-arabia-facility-project-workforce' => 'psfm-facility-management-technical-team.jpg',
            'recruitment-company-jeddah-cleaning-housekeeping-maintenance-teams' => 'psfm-commercial-office-cleaning.jpg',
            'manpower-recruitment-riyadh-commercial-industrial-operations' => 'psfm-industrial-container-logistics.jpg',
            'bangladeshi-manpower-recruitment-saudi-facility-management-projects' => 'psfm-manpower-supply-warehouse-team.jpg',
            'overseas-recruitment-support-saudi-employers-preparation-guide' => 'psfm-container-inspection-supervision.jpg',
            'blue-collar-workforce-recruitment-ksa-cleaning-logistics-site-support' => 'psfm-warehouse-logistics-support.jpg',
            'hospitality-housekeeping-recruitment-jeddah-makkah' => 'psfm-hospitality-front-desk-cleaning.jpg',
            'industrial-manpower-recruitment-dammam-jubail-eastern-province' => 'psfm-loading-unloading-container-support.jpg',
            'how-to-choose-facility-management-company-saudi-arabia' => 'psfm-facility-management-technical-team.jpg',
            'facility-management-services-jeddah-business-checklist' => 'psfm-hospitality-front-desk-cleaning.jpg',
            'manpower-supply-riyadh-workforce-planning-projects' => 'psfm-manpower-supply-warehouse-team.jpg',
            'cleaning-services-commercial-buildings-saudi-arabia' => 'psfm-cleaning-commercial-site.jpg',
            'hvac-maintenance-commercial-facilities-jeddah' => 'psfm-mep-electrical-team-preparation.jpg',
            'soft-fm-vs-hard-fm-services-saudi-businesses' => 'psfm-housekeeping-retail-cleaning.jpg',
            'monthly-maintenance-contracts-reduce-facility-downtime' => 'psfm-maintenance-civil-parking-support.jpg',
            'professional-housekeeping-hotels-commercial-facilities-saudi-arabia' => 'psfm-hospitality-front-desk-cleaning.jpg',
        ];
    }

    private function projectImages(): array
    {
        return [
            'hvac-maintenance-support-jeddah' => 'psfm-project-hvac-maintenance-support-jeddah.jpg',
            'cleaning-housekeeping-team-makkah' => 'psfm-project-cleaning-housekeeping-team-makkah.jpg',
            'manpower-supply-deployment-riyadh' => 'psfm-project-manpower-supply-deployment-riyadh.jpg',
            'electrical-maintenance-support-dammam' => 'psfm-project-electrical-maintenance-support-dammam.jpg',
            'plumbing-building-maintenance-khobar' => 'psfm-project-plumbing-building-maintenance-khobar.jpg',
            'civil-works-contracting-support-jeddah' => 'psfm-project-civil-works-contracting-support-jeddah.jpg',
        ];
    }

    private function updateImages(string $modelClass, string $table, array $mapping): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        foreach ($mapping as $slug => $image) {
            $modelClass::query()
                ->where('slug', $slug)
                ->update(['image' => $image]);
        }
    }

    private function updateHomepageProjectSectionIfPresent(): void
    {
        if (!Schema::hasTable('page_sections')) {
            return;
        }

        $section = PageSection::query()
            ->where('page_key', 'home')
            ->where('section_key', 'project_highlights')
            ->first();

        if (!$section) {
            return;
        }

        $section->items_json = [
            'items' => [
                $this->projectHighlightItem('HVAC', 'HVAC Maintenance Support', 'Jeddah, Saudi Arabia', 'AC/HVAC service coordination for active facility operations.', 'psfm-project-hvac-maintenance-support-jeddah.jpg', 'hvac-maintenance-support-jeddah'),
                $this->projectHighlightItem('Cleaning', 'Cleaning & Housekeeping Team', 'Makkah, Saudi Arabia', 'Supervised cleaning and housekeeping support for guest-facing facilities.', 'psfm-project-cleaning-housekeeping-team-makkah.jpg', 'cleaning-housekeeping-team-makkah'),
                $this->projectHighlightItem('Manpower', 'Manpower Supply Deployment', 'Riyadh, Saudi Arabia', 'Workforce planning and site manpower coordination for project support.', 'psfm-project-manpower-supply-deployment-riyadh.jpg', 'manpower-supply-deployment-riyadh'),
                $this->projectHighlightItem('Electrical', 'Electrical Maintenance Support', 'Dammam, Saudi Arabia', 'Electrical maintenance support for commercial and technical operations.', 'psfm-project-electrical-maintenance-support-dammam.jpg', 'electrical-maintenance-support-dammam'),
                $this->projectHighlightItem('Maintenance', 'Plumbing & Building Maintenance', 'Khobar, Saudi Arabia', 'Building maintenance and plumbing response planning for facility uptime.', 'psfm-project-plumbing-building-maintenance-khobar.jpg', 'plumbing-building-maintenance-khobar'),
                $this->projectHighlightItem('Civil Works', 'Civil Works & Contracting Support', 'Jeddah, Saudi Arabia', 'Civil works and site coordination for project-based support.', 'psfm-project-civil-works-contracting-support-jeddah.jpg', 'civil-works-contracting-support-jeddah'),
            ],
        ];
        $section->save();

        if (Schema::hasTable('page_section_items')) {
            foreach ($section->items_json['items'] as $index => $item) {
                PageSectionItem::query()->updateOrCreate(
                    [
                        'page_section_id' => $section->id,
                        'item_key' => $item['url'] ?? $item['title'],
                    ],
                    [
                        'source_type' => 'project',
                        'source_slug' => basename((string) ($item['url'] ?? '')),
                        'title_en' => $item['title'],
                        'tag_en' => $item['tag'],
                        'body_en' => $item['scope'],
                        'cta_label_en' => 'View Project',
                        'cta_url' => $item['url'],
                        'image' => $item['image'],
                        'metadata_json' => [
                            'location' => $item['location'],
                            'scope' => $item['scope'],
                            'image_type' => $item['image_type'],
                            'url' => $item['url'],
                        ],
                        'sort_order' => ($index + 1) * 10,
                        'status' => 1,
                    ]
                );
            }
        }
    }

    private function projectHighlightItem(string $tag, string $title, string $location, string $scope, string $image, string $slug): array
    {
        return [
            'tag' => $tag,
            'title' => $title,
            'location' => $location,
            'scope' => $scope,
            'image' => $image,
            'image_type' => 'project',
            'url' => '/project/' . $slug,
        ];
    }

    private function backupCurrentImageMappings(): void
    {
        $backup = [];

        if (Schema::hasTable('services')) {
            $backup['services'] = Service::query()
                ->whereIn('slug', array_keys($this->serviceImages()))
                ->get(['id', 'slug', 'title', 'image'])
                ->toArray();
        }

        if (Schema::hasTable('blogs')) {
            $backup['blogs'] = Blog::query()
                ->whereIn('slug', array_keys($this->blogImages()))
                ->get(['id', 'slug', 'title', 'image'])
                ->toArray();
        }

        if (Schema::hasTable('projects')) {
            $backup['projects'] = Project::query()
                ->whereIn('slug', array_keys($this->projectImages()))
                ->get(['id', 'slug', 'title', 'image'])
                ->toArray();
        }

        if (Schema::hasTable('page_sections')) {
            $backup['page_sections'] = PageSection::query()
                ->where('page_key', 'home')
                ->where('section_key', 'project_highlights')
                ->get(['id', 'page_key', 'section_key', 'items_json'])
                ->toArray();
        }

        if (empty(array_filter($backup))) {
            return;
        }

        $directory = storage_path('app/psfm-real-media-backups');
        File::ensureDirectoryExists($directory);
        File::put(
            $directory . '/real-media-image-backup-' . now()->format('Ymd-His') . '.json',
            json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
    }
}
