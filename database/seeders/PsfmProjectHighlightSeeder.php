<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class PsfmProjectHighlightSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->projects() as $projectData) {
            $project = Project::firstOrNew(['slug' => $projectData['slug']]);
            $project->fill($projectData);
            $project->save();
        }
    }

    private function projects(): array
    {
        return [
            $this->project(
                'hvac-maintenance-support-jeddah',
                'HVAC Maintenance Support - Jeddah',
                'HVAC',
                'Jeddah',
                'Project capability highlight for AC/HVAC maintenance coordination and technical support planning in Jeddah.',
                'maintenance-operation-services',
                ['maintenance-operation-services', 'mep-contracting', 'facilities-management'],
                ['facility-management-company-jeddah', 'hvac-maintenance-company-jeddah']
            ),
            $this->project(
                'cleaning-housekeeping-team-makkah',
                'Cleaning & Housekeeping Team - Makkah',
                'Cleaning',
                'Makkah',
                'Project capability highlight for cleaning, housekeeping, and soft service team planning for Makkah facilities.',
                'specialized-cleaning-services',
                ['specialized-cleaning-services', 'soft-services-housekeeping', 'manpower-supply-services'],
                ['facility-management-company-makkah', 'cleaning-services-makkah']
            ),
            $this->project(
                'manpower-supply-deployment-riyadh',
                'Manpower Supply Deployment - Riyadh',
                'Manpower',
                'Riyadh',
                'Project capability highlight for manpower supply planning, workforce mobilization, and operational support in Riyadh.',
                'manpower-supply-services',
                ['manpower-supply-services', 'warehouse-logistics-manpower', 'loading-unloading-labour-ksa'],
                ['facility-management-company-riyadh', 'manpower-supply-company-riyadh']
            ),
            $this->project(
                'electrical-maintenance-support-dammam',
                'Electrical Maintenance Support - Dammam',
                'Electrical',
                'Dammam',
                'Project capability highlight for electrical maintenance support planning in Dammam commercial, industrial, and project environments.',
                'mep-contracting',
                ['mep-contracting', 'maintenance-operation-services', 'industrial-services'],
                ['facility-management-company-dammam', 'facility-management-company-khobar']
            ),
            $this->project(
                'plumbing-building-maintenance-khobar',
                'Plumbing & Building Maintenance - Khobar',
                'Maintenance',
                'Khobar',
                'Project capability highlight for plumbing, building maintenance, and facility support coordination for Khobar clients.',
                'maintenance-operation-services',
                ['maintenance-operation-services', 'mep-contracting', 'civil-construction'],
                ['facility-management-company-khobar', 'facility-management-company-dammam']
            ),
            $this->project(
                'civil-works-contracting-support-jeddah',
                'Civil Works & Contracting Support - Jeddah',
                'Civil Works',
                'Jeddah',
                'Project capability highlight for civil works, fit-out support, and contracting coordination in Jeddah facility environments.',
                'civil-construction',
                ['civil-construction', 'mep-contracting', 'facilities-management'],
                ['facility-management-company-jeddah', 'facility-management-services-saudi-arabia']
            ),
        ];
    }

    private function project(
        string $slug,
        string $title,
        string $category,
        string $location,
        string $summary,
        string $imageSourcePrefix,
        array $relatedServices,
        array $relatedLocations
    ): array {
        $serviceLinks = collect($relatedServices)
            ->map(fn (string $serviceSlug) => '<li><a href="/service/' . e($serviceSlug) . '">' . e(ucwords(str_replace('-', ' ', $serviceSlug))) . '</a></li>')
            ->implode('');

        $locationLinks = collect($relatedLocations)
            ->map(fn (string $locationSlug) => '<li><a href="/locations/' . e($locationSlug) . '">' . e(ucwords(str_replace('-', ' ', $locationSlug))) . '</a></li>')
            ->implode('');

        $description = <<<HTML
<h2>Project Capability Highlight</h2>
<p>{$summary} This page is presented as a PSFM project capability highlight, not a verified completed case study. Approved client-specific references can be shared upon request where applicable.</p>
<h2>Scope PSFM Can Review</h2>
<ul>
    <li>Site requirement review based on location, scope, schedule, access, and service priority.</li>
    <li>Monthly, short-term, and project-based support planning for Saudi business environments.</li>
    <li>Coordination across manpower, facility management, cleaning, maintenance, MEP, civil works, and contracting support where relevant.</li>
    <li>Clear communication for quotation, mobilization planning, and service readiness.</li>
</ul>
<h2>Industries Supported</h2>
<p>PSFM reviews requirements for commercial buildings, hospitality facilities, retail sites, warehouses, industrial-support environments, residential compounds, and contractor-led project locations across Saudi Arabia.</p>
<h2>Related Services</h2>
<ul>{$serviceLinks}</ul>
<h2>Related Locations</h2>
<ul>{$locationLinks}</ul>
<h2>Request Similar Support</h2>
<p>Contact PSFM with your city, site type, service scope, manpower requirement, required start date, and contract model so the team can review the next step.</p>
HTML;

        return [
            'image' => $this->projectImage($slug, $imageSourcePrefix),
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'sort_description' => $summary,
            'categories' => $category,
            'status' => 1,
            'video_url' => null,
            'meta_title' => $title . ' | PSFM Saudi Arabia',
            'meta_keywords' => strtolower($category) . ', facility management Saudi Arabia, manpower support KSA, PSFM project support',
            'meta_description' => $summary,
        ];
    }

    private function projectImage(string $slug, string $sourcePrefix): ?string
    {
        $projectDirectory = $this->firstExistingDirectory([
            base_path('media/project'),
            public_path('media/project'),
        ]) ?: base_path('media/project');
        $serviceDirectory = $this->firstExistingDirectory([
            base_path('media/service'),
            public_path('media/service'),
        ]);

        if (!$serviceDirectory) {
            return null;
        }

        File::ensureDirectoryExists($projectDirectory);

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $existing = "{$projectDirectory}/psfm-project-{$slug}.{$extension}";
            if (File::exists($existing)) {
                return basename($existing);
            }
        }

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $matches = glob("{$serviceDirectory}/{$sourcePrefix}*.{$extension}");

            if (!empty($matches)) {
                $source = $matches[0];
                $destination = "{$projectDirectory}/psfm-project-{$slug}." . pathinfo($source, PATHINFO_EXTENSION);
                File::copy($source, $destination);

                return basename($destination);
            }
        }

        return null;
    }

    private function firstExistingDirectory(array $directories): ?string
    {
        foreach ($directories as $directory) {
            if (File::isDirectory($directory)) {
                return $directory;
            }
        }

        return null;
    }
}
