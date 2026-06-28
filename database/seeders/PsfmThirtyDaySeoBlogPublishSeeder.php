<?php

namespace Database\Seeders;

use App\Models\Blog;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class PsfmThirtyDaySeoBlogPublishSeeder extends Seeder
{
    public function run(): void
    {
        $publishSchedule = $this->publishSchedule();
        $slugs = array_keys($publishSchedule);
        $blogs = Blog::whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertPublishReady($slugs, $blogs);

        foreach ($publishSchedule as $slug => $publishedAt) {
            /** @var \App\Models\Blog $blog */
            $blog = $blogs[$slug];

            $blog->forceFill([
                'status' => 1,
                'created_at' => $publishedAt,
                'updated_at' => $publishedAt,
            ])->save();

            $this->command?->info("Published {$slug} at {$publishedAt->toDateTimeString()}.");
        }
    }

    private function publishSchedule(): array
    {
        return [
            'facility-management-company-selection-saudi-procurement-guide' => CarbonImmutable::parse('2026-05-10 09:00:00', config('app.timezone')),
            'facility-management-rfq-checklist-saudi-companies' => CarbonImmutable::parse('2026-05-10 09:15:00', config('app.timezone')),
            'monthly-facility-management-contract-saudi-arabia' => CarbonImmutable::parse('2026-05-10 09:30:00', config('app.timezone')),
            'manpower-supply-checklist-saudi-commercial-industrial-sites' => CarbonImmutable::parse('2026-05-10 09:45:00', config('app.timezone')),
            'request-manpower-supply-services-jeddah-buyer-guide' => CarbonImmutable::parse('2026-05-10 10:00:00', config('app.timezone')),
            'cleaning-services-contract-checklist-offices-malls-saudi-arabia' => CarbonImmutable::parse('2026-05-11 09:00:00', config('app.timezone')),
            'daily-cleaning-vs-deep-cleaning-saudi-facilities' => CarbonImmutable::parse('2026-05-11 09:15:00', config('app.timezone')),
            'housekeeping-services-hotels-compounds-saudi-arabia' => CarbonImmutable::parse('2026-05-11 09:30:00', config('app.timezone')),
            'hvac-preventive-maintenance-checklist-commercial-buildings' => CarbonImmutable::parse('2026-05-11 09:45:00', config('app.timezone')),
            'emergency-ac-maintenance-saudi-facilities-response-planning' => CarbonImmutable::parse('2026-05-11 10:00:00', config('app.timezone')),
        ];
    }

    private function assertPublishReady(array $slugs, $blogs): void
    {
        $missing = array_values(array_filter($slugs, fn (string $slug): bool => ! isset($blogs[$slug])));

        if ($missing !== []) {
            throw new RuntimeException('Cannot publish SEO batch. Missing draft slugs: ' . implode(', ', $missing));
        }

        foreach ($slugs as $slug) {
            /** @var \App\Models\Blog $blog */
            $blog = $blogs[$slug];
            $body = (string) $blog->description;

            $checks = [
                'title' => trim((string) $blog->title) !== '',
                'slug' => trim((string) $blog->slug) !== '',
                'meta title' => trim((string) $blog->meta_title) !== '' && Str::length((string) $blog->meta_title) <= 68,
                'meta description' => trim((string) $blog->meta_description) !== '' && Str::length((string) $blog->meta_description) <= 158,
                'body' => trim($body) !== '',
                'cta' => str_contains($body, '/contact'),
                'faq' => str_contains($body, '<h2>Frequently asked questions</h2>'),
                'internal links' => substr_count($body, 'href="') >= 4,
                'premium role separation' => ! str_contains($body, 'psfm-sa.com'),
                'no deferred Makkah housekeeping link' => ! str_contains($body, '/locations/housekeeping-services-makkah'),
            ];

            if ($slug === 'housekeeping-services-hotels-compounds-saudi-arabia') {
                $checks['approved Makkah cleaning link'] = str_contains($body, '/locations/cleaning-services-makkah');
            }

            $failed = array_keys(array_filter($checks, fn (bool $passed): bool => ! $passed));

            if ($failed !== []) {
                throw new RuntimeException("Cannot publish {$slug}. Failed review checks: " . implode(', ', $failed));
            }
        }
    }
}
