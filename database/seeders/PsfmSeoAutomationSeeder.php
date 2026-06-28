<?php

namespace Database\Seeders;

use App\Models\SeoAutomationSetting;
use App\Models\SeoTopicQueue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmSeoAutomationSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('seo_automation_settings') || !Schema::hasTable('seo_topic_queues')) {
            return;
        }

        SeoAutomationSetting::current();

        foreach ($this->topics() as $topic) {
            [$title, $focusKeyword, $secondaryKeywords, $serviceSlug, $city, $category] = $topic;

            SeoTopicQueue::firstOrCreate(
                ['title' => $title],
                [
                    'slug' => $this->uniqueSlug($title),
                    'focus_keyword' => $focusKeyword,
                    'secondary_keywords' => $secondaryKeywords,
                    'target_service_slug' => $serviceSlug,
                    'target_city' => $city,
                    'category' => $category,
                    'status' => 'queued',
                    'source' => 'seed',
                ]
            );
        }
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (SeoTopicQueue::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function topics(): array
    {
        return [
            ['Facility Management Company in Saudi Arabia: What Businesses Should Look For', 'facility management company in Saudi Arabia', 'facility management company in Jeddah, building maintenance company Saudi Arabia, commercial facility management KSA', 'facilities-management', 'Saudi Arabia', 'Facility Management'],
            ['Why Jeddah Businesses Need Professional Facility Management Services', 'facility management company in Jeddah', 'facility management services Jeddah, facility support services Jeddah, commercial building maintenance Jeddah', 'facilities-management', 'Jeddah', 'Facility Management'],
            ['Manpower Supply Company in Saudi Arabia: How to Choose the Right Partner', 'manpower supply company in Saudi Arabia', 'technical manpower supply KSA, project manpower supply Saudi Arabia, manpower outsourcing Saudi Arabia', 'manpower-supply-services', 'Saudi Arabia', 'Manpower Supply'],
            ['Commercial Cleaning Services in Jeddah for Offices and Business Facilities', 'commercial cleaning services in Jeddah', 'cleaning company in Jeddah, office cleaning Jeddah, contract cleaning company Saudi Arabia', 'specialized-cleaning-services', 'Jeddah', 'Cleaning Services'],
            ['HVAC Maintenance in Saudi Arabia: A Guide for Commercial Properties', 'HVAC maintenance company in Saudi Arabia', 'AC maintenance Saudi Arabia, MEP maintenance Saudi Arabia, preventive maintenance services Saudi Arabia', 'maintenance-operation-services', 'Saudi Arabia', 'HVAC Maintenance'],
            ['AC Maintenance in Jeddah: Why Preventive Service Matters', 'AC maintenance company in Jeddah', 'HVAC maintenance Jeddah, commercial AC service Jeddah, building maintenance Jeddah', 'maintenance-operation-services', 'Jeddah', 'HVAC Maintenance'],
            ['Electrical Maintenance Services in Saudi Arabia for Commercial Buildings', 'electrical maintenance services Saudi Arabia', 'MEP maintenance Saudi Arabia, building electrical maintenance KSA, facility maintenance KSA', 'mep-contracting', 'Saudi Arabia', 'Electrical Maintenance'],
            ['Plumbing Services in Saudi Arabia: Common Issues and Preventive Solutions', 'plumbing services Saudi Arabia', 'plumbing maintenance Saudi Arabia, building maintenance company Saudi Arabia, MEP services KSA', 'mep-contracting', 'Saudi Arabia', 'Plumbing Services'],
            ['Civil Works Contractor in Saudi Arabia: What Project Owners Should Know', 'civil works contractor Saudi Arabia', 'contracting company in Jeddah, civil renovation Saudi Arabia, facility renovation KSA', 'civil-construction', 'Saudi Arabia', 'Civil Works'],
            ['Building Maintenance Company in Saudi Arabia: Key Services Explained', 'building maintenance company Saudi Arabia', 'facility maintenance KSA, preventive maintenance Saudi Arabia, MEP maintenance Saudi Arabia', 'maintenance-operation-services', 'Saudi Arabia', 'Building Maintenance'],
            ['Industrial Facility Management in Saudi Arabia: Safety and Reliability', 'industrial facility management Saudi Arabia', 'industrial maintenance Saudi Arabia, factory facility management KSA, technical manpower Saudi Arabia', 'industrial-services', 'Saudi Arabia', 'Industrial Facility Management'],
            ['Housekeeping Services in Saudi Arabia for Hotels and Commercial Properties', 'housekeeping services in Saudi Arabia', 'hotel housekeeping Saudi Arabia, soft services Saudi Arabia, commercial housekeeping KSA', 'soft-services-housekeeping', 'Saudi Arabia', 'Housekeeping'],
            ['How Facility Management Reduces Operating Costs for Saudi Businesses', 'facility management reduces operating costs', 'preventive maintenance Saudi Arabia, facility uptime KSA, outsourced facility management Saudi Arabia', 'facilities-management', 'Saudi Arabia', 'Facility Management'],
            ['Preventive Maintenance Checklist for Commercial Buildings in KSA', 'preventive maintenance services Saudi Arabia', 'commercial building maintenance Saudi Arabia, maintenance checklist KSA, facility maintenance KSA', 'maintenance-operation-services', 'Saudi Arabia', 'Maintenance'],
            ['Why Outsourcing Maintenance Services Helps Businesses in Saudi Arabia', 'outsourcing maintenance services Saudi Arabia', 'building maintenance company Saudi Arabia, facility maintenance outsourcing KSA, MEP maintenance Saudi Arabia', 'maintenance-operation-services', 'Saudi Arabia', 'Maintenance'],
            ['MEP Maintenance Services in Saudi Arabia: Complete Business Guide', 'MEP maintenance services Saudi Arabia', 'electrical maintenance Saudi Arabia, plumbing services Saudi Arabia, HVAC maintenance Saudi Arabia', 'mep-contracting', 'Saudi Arabia', 'MEP Maintenance'],
            ['Cleaning Company in Jeddah: Choosing Quality and Reliability', 'cleaning company in Jeddah', 'commercial cleaning Jeddah, office cleaning Jeddah, contract cleaning Saudi Arabia', 'specialized-cleaning-services', 'Jeddah', 'Cleaning Services'],
            ['Facility Support Services for Retail Centers in Saudi Arabia', 'facility support services Saudi Arabia', 'retail cleaning maintenance Saudi Arabia, mall facility management KSA, manpower support retail KSA', 'facilities-management', 'Saudi Arabia', 'Retail Facility Support'],
            ['Maintenance Services for Hotels and Hospitality Facilities in KSA', 'hotel maintenance services Saudi Arabia', 'hospitality facility management Saudi Arabia, HVAC maintenance hotels KSA, housekeeping services Saudi Arabia', 'maintenance-operation-services', 'Saudi Arabia', 'Hospitality Maintenance'],
            ['Technical Manpower Supply in Saudi Arabia for Project-Based Work', 'technical manpower supply Saudi Arabia', 'project manpower supply Saudi Arabia, skilled manpower KSA, facility workforce Saudi Arabia', 'manpower-supply-services', 'Saudi Arabia', 'Technical Manpower'],
            ['Operation and Maintenance Company in Saudi Arabia: What to Expect', 'operation and maintenance company Saudi Arabia', 'O&M services Saudi Arabia, facility maintenance KSA, building maintenance company Saudi Arabia', 'maintenance-operation-services', 'Saudi Arabia', 'O&M'],
            ['Commercial Building Maintenance in Jeddah: Complete Service Overview', 'commercial building maintenance in Jeddah', 'building maintenance Jeddah, facility maintenance Jeddah, MEP maintenance Jeddah', 'maintenance-operation-services', 'Jeddah', 'Building Maintenance'],
            ['How to Maintain HVAC Systems in Saudi Arabia Climate', 'maintain HVAC systems in Saudi Arabia', 'HVAC maintenance Saudi Arabia, AC maintenance Saudi climate, preventive HVAC service KSA', 'maintenance-operation-services', 'Saudi Arabia', 'HVAC Maintenance'],
            ['Office Cleaning Services in Jeddah: Benefits for Business Workplaces', 'office cleaning services in Jeddah', 'cleaning company in Jeddah, commercial cleaning Jeddah, office hygiene Saudi Arabia', 'specialized-cleaning-services', 'Jeddah', 'Office Cleaning'],
            ['Facility Management for Industrial Sites in Saudi Arabia', 'facility management for industrial sites Saudi Arabia', 'industrial facility management Saudi Arabia, factory maintenance KSA, industrial manpower Saudi Arabia', 'industrial-services', 'Saudi Arabia', 'Industrial Facility Management'],
            ['Best Practices for Electrical Safety in Commercial Facilities', 'electrical safety commercial facilities Saudi Arabia', 'electrical maintenance services Saudi Arabia, MEP safety KSA, commercial building maintenance Saudi Arabia', 'mep-contracting', 'Saudi Arabia', 'Electrical Maintenance'],
            ['Plumbing Maintenance Checklist for Saudi Commercial Buildings', 'plumbing maintenance checklist Saudi Arabia', 'plumbing services Saudi Arabia, commercial building maintenance Saudi Arabia, MEP services KSA', 'mep-contracting', 'Saudi Arabia', 'Plumbing Services'],
            ['Civil Renovation and Maintenance Support for Business Facilities', 'civil renovation support Saudi Arabia', 'civil works contractor Saudi Arabia, renovation services Saudi Arabia, contracting company in Jeddah', 'civil-construction', 'Saudi Arabia', 'Civil Works'],
            ['Why PSFM Is a Reliable Facility Management Partner in Saudi Arabia', 'reliable facility management partner Saudi Arabia', 'facility management company in Saudi Arabia, manpower supply company Saudi Arabia, cleaning company Jeddah', 'facilities-management', 'Saudi Arabia', 'PSFM Company'],
            ['Complete Guide to Integrated Facility Management Services in KSA', 'integrated facility management services KSA', 'facility management company Saudi Arabia, soft FM Saudi Arabia, hard FM Saudi Arabia', 'facilities-management', 'Saudi Arabia', 'Facility Management'],
        ];
    }
}
