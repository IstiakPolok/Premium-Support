<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PsfmBlogImageRefreshSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('blogs') || !Schema::hasColumn('blogs', 'slug') || !Schema::hasColumn('blogs', 'image')) {
            return;
        }

        $availableColumns = collect(['image', 'image_alt', 'og_image', 'twitter_image'])
            ->filter(fn (string $column) => Schema::hasColumn('blogs', $column))
            ->values()
            ->all();

        foreach ($this->imageMap() as $slug => $imageData) {
            $payload = collect($availableColumns)
                ->mapWithKeys(function (string $column) use ($imageData) {
                    return match ($column) {
                        'image' => ['image' => $imageData['image']],
                        'image_alt' => ['image_alt' => $imageData['alt']],
                        'og_image' => ['og_image' => $imageData['image']],
                        'twitter_image' => ['twitter_image' => $imageData['image']],
                    };
                })
                ->all();

            DB::table('blogs')
                ->where('slug', $slug)
                ->update($payload);
        }
    }

    private function imageMap(): array
    {
        return [
            'why-professional-facility-management-important-saudi-businesses' => $this->image(
                'psfm-facility-management-team-saudi-arabia-202606.jpg',
                'PSFM facility management team ready for Saudi business site support'
            ),
            'choose-best-manpower-supply-company-jeddah' => $this->image(
                'psfm-manpower-site-support-saudi-arabia-202606.jpg',
                'PSFM manpower support team working at a Saudi facility site'
            ),
            'benefits-outsourcing-cleaning-services-commercial-buildings-ksa' => $this->image(
                'psfm-office-desk-cleaning-saudi-businesses-202606.jpg',
                'PSFM office cleaning support for Saudi commercial buildings'
            ),
            'complete-guide-hvac-maintenance-saudi-commercial-properties' => $this->image(
                'psfm-outdoor-facility-cleaning-team-saudi-arabia-202606.jpg',
                'PSFM exterior facility support team near AC service areas in Saudi Arabia'
            ),
            'preventive-maintenance-reduces-facility-operating-costs' => $this->image(
                'psfm-common-area-elevator-maintenance-saudi-arabia-202606.jpg',
                'PSFM common area maintenance support for Saudi facilities'
            ),
            'housekeeping-services-hotels-offices-commercial-facilities-saudi-arabia' => $this->image(
                'psfm-pantry-support-cleaning-saudi-arabia-202606.jpg',
                'PSFM pantry and housekeeping support for Saudi commercial facilities'
            ),
            'electrical-maintenance-safety-tips-commercial-buildings' => $this->image(
                'psfm-elevator-facility-cleaning-saudi-arabia-202606.jpg',
                'PSFM technical facility surface care in a Saudi commercial building'
            ),
            'plumbing-maintenance-solutions-residential-commercial-properties' => $this->image(
                'psfm-indoor-facility-floor-maintenance-saudi-arabia-202606.jpg',
                'PSFM indoor facility maintenance support for Saudi properties'
            ),
            'civil-works-renovation-support-business-facilities-ksa' => $this->image(
                'psfm-exterior-gate-facility-upkeep-saudi-arabia-202606.jpg',
                'PSFM exterior facility upkeep and civil support in Saudi Arabia'
            ),
            'why-psfm-trusted-facility-management-partner-saudi-arabia' => $this->image(
                'psfm-branded-reception-cleaning-saudi-arabia-202606.jpg',
                'PSFM branded reception cleaning support for Saudi business premises'
            ),
            'facility-management-company-selection-saudi-procurement-guide' => $this->image(
                'psfm-meeting-room-cleaning-saudi-businesses-202606.jpg',
                'PSFM meeting room cleaning support for Saudi procurement-ready facilities'
            ),
            'facility-management-rfq-checklist-saudi-companies' => $this->image(
                'psfm-executive-office-cleaning-saudi-arabia-202606.jpg',
                'PSFM executive office cleaning for Saudi facility management requirements'
            ),
            'monthly-facility-management-contract-saudi-arabia' => $this->image(
                'psfm-conference-room-surface-cleaning-saudi-arabia-202606.jpg',
                'PSFM conference room surface cleaning for Saudi facility contracts'
            ),
            'manpower-supply-checklist-saudi-commercial-industrial-sites' => $this->image(
                'psfm-outdoor-facility-cleaning-team-saudi-arabia-202606.jpg',
                'PSFM team coordinating outdoor facility support in Saudi Arabia'
            ),
            'request-manpower-supply-services-jeddah-buyer-guide' => $this->image(
                'psfm-manpower-site-support-saudi-arabia-202606.jpg',
                'PSFM manpower support team serving Saudi business sites'
            ),
            'cleaning-services-contract-checklist-offices-malls-saudi-arabia' => $this->image(
                'psfm-office-glass-cleaning-saudi-arabia-202606.jpg',
                'PSFM office glass cleaning for Saudi commercial sites'
            ),
            'daily-cleaning-vs-deep-cleaning-saudi-facilities' => $this->image(
                'psfm-office-corridor-mopping-saudi-arabia-202606.jpg',
                'PSFM corridor mopping for daily cleaning and deep cleaning support'
            ),
            'housekeeping-services-hotels-compounds-saudi-arabia' => $this->image(
                'psfm-room-housekeeping-cleaning-saudi-arabia-202606.jpg',
                'PSFM room housekeeping cleaning support for Saudi facilities'
            ),
            'hvac-preventive-maintenance-checklist-commercial-buildings' => $this->image(
                'psfm-exterior-facility-ac-area-cleaning-saudi-arabia-202606.jpg',
                'PSFM exterior AC area support for Saudi commercial facilities'
            ),
            'emergency-ac-maintenance-saudi-facilities-response-planning' => $this->image(
                'psfm-exterior-facility-ac-area-cleaning-saudi-arabia-202606.jpg',
                'PSFM exterior facility support near AC units for Saudi response planning'
            ),
            'facility-management-company-in-saudi-arabia-what-businesses-should-look-for' => $this->image(
                'psfm-facility-management-team-saudi-arabia-202606.jpg',
                'PSFM facility management team for Saudi business operations'
            ),
        ];
    }

    private function image(string $filename, string $alt): array
    {
        return [
            'image' => $filename,
            'alt' => $alt,
        ];
    }
}
