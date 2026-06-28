<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmCoreServiceSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('services')) {
            return;
        }

        foreach ($this->services() as $serviceData) {
            $service = Service::query()->firstOrNew(['slug' => $serviceData['slug']]);

            if (!$service->exists) {
                $service->fill($serviceData);
            } else {
                foreach (['image', 'meta_title', 'meta_description', 'meta_keywords'] as $field) {
                    if (blank($service->{$field} ?? null)) {
                        $service->{$field} = $serviceData[$field] ?? null;
                    }
                }
            }

            $service->save();
        }
    }

    private function services(): array
    {
        return [
            $this->service('facilities-management', 'Facility Management', 'Integrated facility management, cleaning, manpower, maintenance, MEP coordination, and service supervision for Saudi business sites.', 'psfm-facility-management-technical-team.jpg'),
            $this->service('manpower-supply-services', 'Manpower Supply Services', 'Supervised manpower supply for cleaning, housekeeping, warehouse, logistics, maintenance, and project support requirements.', 'psfm-manpower-supply-warehouse-team.jpg'),
            $this->service('recruitment', 'Recruitment & Workforce Supply Services', 'Recruitment and workforce support for Saudi employers that need practical manpower planning and operational readiness.', 'psfm-manpower-supply-warehouse-team.jpg'),
            $this->service('soft-services-housekeeping', 'Housekeeping Services', 'Housekeeping, janitorial, pantry, and soft FM support for commercial, hospitality, residential, and project facilities.', 'psfm-housekeeping-retail-cleaning.jpg'),
            $this->service('specialized-cleaning-services', 'Cleaning Services', 'Commercial cleaning, deep cleaning, site cleaning, and hygiene support for facilities across Saudi Arabia.', 'psfm-cleaning-commercial-site.jpg'),
            $this->service('carpet-cleaning', 'Carpet & Upholstery Cleaning Services', 'Carpet, upholstery, and floor-care support for offices, hospitality sites, and commercial facilities.', 'psfm-commercial-office-cleaning.jpg'),
            $this->service('maintenance-operation-services', 'Maintenance & Operation Services', 'Building maintenance, AC/HVAC support, planned maintenance, reactive support, and operational coordination.', 'psfm-maintenance-civil-parking-support.jpg'),
            $this->service('mep-contracting', 'MEP / Technical Maintenance Services', 'MEP support, electrical coordination, plumbing assistance, HVAC maintenance, and technical service planning.', 'psfm-mep-electrical-team-preparation.jpg'),
            $this->service('civil-construction', 'Civil Works & Contracting Support', 'Civil works, repair support, painting, masonry, fit-out support, and project-based contracting coordination.', 'psfm-civil-works-parking-support.jpg'),
            $this->service('industrial-services', 'Industrial Support Services', 'Industrial manpower, site support, warehouse coordination, logistics manpower, and technical support for operational sites.', 'psfm-industrial-container-logistics.jpg'),
            $this->service('heavy-equipments', 'Heavy Equipment Support Services', 'Heavy equipment coordination and support services for industrial, logistics, and project environments where applicable.', 'psfm-industrial-container-logistics.jpg'),
            $this->service('loading-unloading-labour-ksa', 'Loading & Unloading Labour KSA', 'Loading, unloading, material handling, warehouse labour, and logistics manpower support for Saudi operations.', 'psfm-loading-unloading-container-support.jpg'),
            $this->service('warehouse-logistics-manpower', 'Warehouse & Logistics Manpower', 'Warehouse manpower, logistics labour, material handling, site coordination, and operational support teams.', 'psfm-warehouse-logistics-support.jpg'),
            $this->service('event-management', 'Event Support & Manpower Services', 'Event manpower, site support, cleaning, setup coordination, and operational assistance for event requirements.', 'psfm-project-site-logistics-control.jpg'),
        ];
    }

    private function service(string $slug, string $title, string $summary, string $image): array
    {
        $description = <<<HTML
<h2>Saudi-Focused Service Support</h2>
<p>{$summary} PSFM reviews the site location, scope, manpower requirements, operating hours, urgency, and contract model before preparing a quotation or mobilization plan.</p>
<h2>Scope of Work</h2>
<ul>
    <li>Monthly, short-term, and project-based service support.</li>
    <li>Site supervision, workforce readiness, reporting, and practical coordination.</li>
    <li>Support for commercial, industrial, hospitality, warehouse, residential, and project environments.</li>
    <li>Service coverage across Jeddah, Riyadh, Makkah, Madinah, Dammam, Khobar, Jubail, Yanbu, Tabuk, NEOM Region, Taif, Abha, Jazan, and Najran.</li>
</ul>
<h2>Why PSFM</h2>
<p>PSFM combines practical facility support, responsive coordination, and Saudi market awareness with clear communication from quotation through mobilization.</p>
HTML;

        return [
            'image' => $image,
            'title' => $title,
            'slug' => $slug,
            'sort_description' => $summary,
            'description' => $description,
            'categories' => 'PSFM Core Services',
            'status' => 1,
            'video_url' => null,
            'website_url' => null,
            'meta_title' => $this->metaTitle($title),
            'meta_keywords' => Str::lower($title) . ', facility management Saudi Arabia, manpower supply KSA, PSFM',
            'meta_description' => $summary,
        ];
    }

    private function metaTitle(string $title): string
    {
        return match ($title) {
            'Facility Management' => 'Facility Management Company in Saudi Arabia | PSFM',
            'Manpower Supply Services' => 'Manpower Supply Company in Saudi Arabia | PSFM',
            'Industrial Support Services' => 'Industrial Support Services in Saudi Arabia | PSFM',
            default => $title . ' in Saudi Arabia | PSFM',
        };
    }
}
