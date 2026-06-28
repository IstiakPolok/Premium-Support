<?php

namespace App\Support;

class PsfmEditableSectionCoverage
{
    public static function matrix(): array
    {
        return [
            self::row('home', 'Homepage', 'Hero/banner from Banner CRUD; trust, coverage, industries, and projects via Page Sections.', 'Admin CRUD + Page Sections', 'Healthy'),
            self::row('about', 'About Page', 'Hero, overview, trust, MD message, pillars, coverage, support models, and CTA via Page Sections.', 'Page Sections', 'Healthy'),
            self::row('industries', 'Industries Page', 'Hero, process, and final CTA via Page Sections; industry cards currently use curated template data.', 'Page Sections + Static Blade', 'Partial'),
            self::row('service', 'Service Listing', 'Service records use dedicated CRUD; category and CTA support can be extended with Page Sections.', 'Admin CRUD', 'Healthy'),
            self::row('service_detail', 'Service Detail', 'Individual service content is editable through Services CRUD; supporting proof blocks remain template-driven.', 'Admin CRUD + Static Blade', 'Partial'),
            self::row('contact', 'Contact Page', 'Contact form and submissions are admin-managed; trust/CTA copy is mostly template-driven.', 'Admin CRUD + Static Blade', 'Partial'),
            self::row('blog', 'Blog Pages', 'Blog index/single records are editable through Blogs CRUD with SEO fields and status controls.', 'Admin CRUD', 'Healthy'),
            self::row('project', 'Project Pages', 'Project records are editable through Projects CRUD; supporting proof copy can use Page Sections.', 'Admin CRUD', 'Healthy'),
            self::row('careers', 'Careers / Job Apply', 'Career openings and applications have CRUD/workflow coverage; page support copy is partly static.', 'Admin CRUD + Static Blade', 'Partial'),
            self::row('vendors_registration', 'Vendor Registration', 'Vendor form support content uses Page Sections with fallback template copy.', 'Page Sections', 'Healthy'),
            self::row('locations', 'Location Pages', 'Programmatic/location pages are routed and SEO-driven; reusable proof and CTA blocks need controlled Page Section coverage.', 'Needs admin coverage', 'Needs Review'),
            self::row('policies', 'Policy Pages', 'About-style legal policy records are editable through Website Info policy controllers.', 'Admin CRUD', 'Healthy'),
            self::row('global', 'Global CTA', 'Shared CTA and trust strips can be managed through Page Sections once each template adopts the global key.', 'Needs admin coverage', 'Needs Review'),
        ];
    }

    public static function summary(): array
    {
        $matrix = collect(self::matrix());

        return [
            [
                'label' => 'Coverage Rows',
                'value' => $matrix->count(),
                'description' => 'Public page groups reviewed for admin editability.',
            ],
            [
                'label' => 'Healthy',
                'value' => $matrix->where('status', 'Healthy')->count(),
                'description' => 'Areas already covered by CRUD or Page Sections.',
            ],
            [
                'label' => 'Partial',
                'value' => $matrix->where('status', 'Partial')->count(),
                'description' => 'Areas with mixed admin and template control.',
            ],
            [
                'label' => 'Needs Review',
                'value' => $matrix->where('status', 'Needs Review')->count(),
                'description' => 'High-value gaps to extend safely with Page Sections.',
            ],
        ];
    }

    private static function row(string $pageKey, string $page, string $coverage, string $control, string $status): array
    {
        return compact('pageKey', 'page', 'coverage', 'control', 'status');
    }
}
