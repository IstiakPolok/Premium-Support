<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ProgrammaticSeoPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmArabicSeoAuditService
{
    public function __construct(private readonly PsfmBilingualSeoContentService $bilingual)
    {
    }

    public function audit(): array
    {
        $issues = [
            'missing_blogs' => $this->missingBlogArabicFields(),
            'missing_programmatic_pages' => $this->missingProgrammaticArabicFields(),
            'duplicate_arabic_titles' => $this->duplicateArabicValues([
                ['table' => 'blogs', 'column' => 'meta_title_ar', 'label' => 'Blog Arabic meta title'],
                ['table' => 'blogs', 'column' => 'title_ar', 'label' => 'Blog Arabic title'],
                ['table' => 'programmatic_seo_pages', 'column' => 'seo_title_ar', 'label' => 'City/service Arabic SEO title'],
                ['table' => 'programmatic_seo_pages', 'column' => 'h1_ar', 'label' => 'City/service Arabic H1'],
            ]),
            'duplicate_arabic_slugs' => $this->duplicateArabicValues([
                ['table' => 'blogs', 'column' => 'slug_ar', 'label' => 'Blog Arabic slug'],
                ['table' => 'programmatic_seo_pages', 'column' => 'slug_ar', 'label' => 'City/service Arabic slug'],
                ['table' => 'programmatic_seo_pages', 'column' => 'url_path_ar', 'label' => 'City/service Arabic URL path'],
            ]),
            'english_leakage' => $this->englishLeakage(),
            'sitemap_eligibility' => $this->arabicSitemapIssues(),
            'content_tables' => $this->contentTableArabicGaps(),
        ];

        $counts = [
            'missing_arabic_blog_fields' => count($issues['missing_blogs']),
            'missing_arabic_programmatic_fields' => count($issues['missing_programmatic_pages']),
            'duplicate_arabic_titles' => count($issues['duplicate_arabic_titles']),
            'duplicate_arabic_slugs' => count($issues['duplicate_arabic_slugs']),
            'english_leakage' => count($issues['english_leakage']),
            'arabic_sitemap_issues' => count($issues['sitemap_eligibility']),
            'content_table_gaps' => array_sum(array_column($issues['content_tables'], 'missing_count')),
        ];

        $counts['total_issues'] = array_sum($counts);

        return [
            'checked_at' => now()->toDateTimeString(),
            'status' => $counts['total_issues'] > 0 ? 'issues_found' : 'passed',
            'counts' => $counts,
            'issues' => $this->limitIssueSamples($issues),
        ];
    }

    public function optimizeSafeIssues(): array
    {
        $updated = [
            'blogs' => 0,
            'programmatic_drafts' => 0,
            'skipped_existing_values' => 0,
        ];

        if (Schema::hasTable('blogs')) {
            $blogColumns = $this->existingColumns('blogs', $this->blogArabicColumns());

            if ($blogColumns !== []) {
                Blog::query()
                    ->where(function (Builder $query) use ($blogColumns) {
                        foreach ($blogColumns as $column) {
                            $query->orWhereNull($column)->orWhere($column, '');
                        }
                    })
                    ->orderBy('id')
                    ->chunkById(50, function ($blogs) use (&$updated) {
                        foreach ($blogs as $blog) {
                            $payload = $this->blogArabicPayload($blog);
                            $safeUpdates = [];

                            foreach ($payload as $column => $value) {
                                if (!Schema::hasColumn('blogs', $column)) {
                                    continue;
                                }

                                if (filled($blog->{$column})) {
                                    $updated['skipped_existing_values']++;
                                    continue;
                                }

                                $safeUpdates[$column] = $value;
                            }

                            if ($safeUpdates !== []) {
                                $blog->forceFill($safeUpdates)->save();
                                $updated['blogs']++;
                            }
                        }
                    });
            }
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            $programmaticColumns = $this->existingColumns('programmatic_seo_pages', $this->programmaticArabicColumns());

            if ($programmaticColumns !== []) {
                ProgrammaticSeoPage::query()
                    ->where('status', 'draft')
                    ->orderBy('id')
                    ->chunkById(50, function ($pages) use (&$updated) {
                        foreach ($pages as $page) {
                            $defaults = $this->programmaticArabicPayload($page);
                            $safeUpdates = [];

                            foreach ($defaults as $column => $value) {
                                if (!Schema::hasColumn('programmatic_seo_pages', $column) || filled($page->{$column})) {
                                    continue;
                                }

                                $safeUpdates[$column] = $value;
                            }

                            if (Schema::hasColumn('programmatic_seo_pages', 'index_status')) {
                                $safeUpdates['index_status'] = 'noindex,follow';
                            }

                            if ($safeUpdates !== []) {
                                $page->forceFill($safeUpdates)->save();
                                $updated['programmatic_drafts']++;
                            }
                        }
                    });
            }
        }

        return [
            'optimized_at' => now()->toDateTimeString(),
            'scope' => 'arabic_safe_fields',
            'updated' => $updated,
            'audit_after' => $this->audit(),
        ];
    }

    private function missingBlogArabicFields(): array
    {
        if (!Schema::hasTable('blogs')) {
            return [];
        }

        $columns = $this->existingColumns('blogs', $this->blogArabicColumns());

        if ($columns === []) {
            return [];
        }

        return Blog::query()
            ->where(function (Builder $query) use ($columns) {
                foreach ($columns as $column) {
                    $query->orWhereNull($column)->orWhere($column, '');
                }
            })
            ->orderBy('id')
            ->limit(200)
            ->get(array_values(array_unique(array_merge(['id', 'slug', 'title', 'status'], $columns))))
            ->map(function (Blog $blog) use ($columns) {
                return [
                    'type' => 'blog',
                    'id' => $blog->id,
                    'slug' => $blog->slug,
                    'title' => $blog->title,
                    'status' => (int) $blog->status === 1 ? 'published' : 'draft',
                    'missing' => collect($columns)
                        ->filter(fn (string $column) => blank($blog->{$column}))
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn (array $issue) => $issue['missing'] !== [])
            ->values()
            ->all();
    }

    private function missingProgrammaticArabicFields(): array
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return [];
        }

        $columns = $this->existingColumns('programmatic_seo_pages', $this->programmaticArabicColumns());

        if ($columns === []) {
            return [];
        }

        return ProgrammaticSeoPage::query()
            ->where(function (Builder $query) use ($columns) {
                foreach ($columns as $column) {
                    $query->orWhereNull($column)->orWhere($column, '');
                }
            })
            ->orderBy('id')
            ->limit(200)
            ->get(array_values(array_unique(array_merge(['id', 'city', 'service', 'status', 'url_path'], $columns))))
            ->map(function (ProgrammaticSeoPage $page) use ($columns) {
                return [
                    'type' => 'programmatic_page',
                    'id' => $page->id,
                    'city' => $page->city,
                    'service' => $page->service,
                    'status' => $page->status,
                    'url_path' => $page->url_path,
                    'missing' => collect($columns)
                        ->filter(fn (string $column) => blank($page->{$column}))
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn (array $issue) => $issue['missing'] !== [])
            ->values()
            ->all();
    }

    private function duplicateArabicValues(array $targets): array
    {
        $duplicates = [];

        foreach ($targets as $target) {
            if (!Schema::hasTable($target['table']) || !Schema::hasColumn($target['table'], $target['column'])) {
                continue;
            }

            $rows = DB::table($target['table'])
                ->select('id', $target['column'])
                ->whereNotNull($target['column'])
                ->where($target['column'], '<>', '')
                ->get()
                ->groupBy(fn ($row) => Str::lower(trim((string) $row->{$target['column']})));

            foreach ($rows as $value => $group) {
                if ($value !== '' && $group->count() > 1) {
                    $duplicates[] = [
                        'label' => $target['label'],
                        'table' => $target['table'],
                        'column' => $target['column'],
                        'value' => $group->first()->{$target['column']},
                        'ids' => $group->pluck('id')->values()->all(),
                    ];
                }
            }
        }

        return $duplicates;
    }

    private function englishLeakage(): array
    {
        $checks = [
            'blogs' => ['title_ar', 'meta_title_ar', 'meta_description_ar', 'description_ar'],
            'programmatic_seo_pages' => ['seo_title_ar', 'meta_description_ar', 'h1_ar', 'intro_content_ar'],
            'page_sections' => ['title_ar', 'subtitle_ar', 'body_ar'],
            'projects' => ['title_ar', 'meta_title_ar', 'meta_description_ar'],
        ];
        $issues = [];

        foreach ($checks as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (!Schema::hasColumn($table, $column)) {
                    continue;
                }

                DB::table($table)
                    ->select('id', $column)
                    ->whereNotNull($column)
                    ->where($column, '<>', '')
                    ->orderBy('id')
                    ->limit(200)
                    ->get()
                    ->each(function ($row) use (&$issues, $table, $column) {
                        $value = (string) $row->{$column};

                        if ($this->looksEnglish($value)) {
                            $issues[] = [
                                'table' => $table,
                                'column' => $column,
                                'id' => $row->id,
                                'sample' => Str::limit(strip_tags($value), 120),
                            ];
                        }
                    });
            }
        }

        return $issues;
    }

    private function arabicSitemapIssues(): array
    {
        $issues = [];

        if (Schema::hasTable('blogs')) {
            Blog::query()
                ->where('status', 1)
                ->orderBy('id')
                ->limit(300)
                ->get()
                ->each(function (Blog $blog) use (&$issues) {
                    if ($blog->includesArabic() && !$blog->hasArabicSeo()) {
                        $issues[] = [
                            'type' => 'blog',
                            'id' => $blog->id,
                            'slug' => $blog->slug,
                            'issue' => 'Arabic locale is expected but Arabic SEO fields are incomplete.',
                        ];
                    }

                    if ($blog->hasArabicSeo() && blank($blog->meta_title_ar)) {
                        $issues[] = [
                            'type' => 'blog',
                            'id' => $blog->id,
                            'slug' => $blog->slug,
                            'issue' => 'Arabic content exists but Arabic meta title is missing.',
                        ];
                    }
                });
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            ProgrammaticSeoPage::query()
                ->where('status', 'published')
                ->where(function (Builder $query) {
                    $query->whereNull('index_status')->orWhere('index_status', 'not like', '%noindex%');
                })
                ->orderBy('id')
                ->limit(300)
                ->get()
                ->each(function (ProgrammaticSeoPage $page) use (&$issues) {
                    if ($page->includesArabic() && (!$page->hasArabicSeo() || blank($page->seo_title_ar))) {
                        $issues[] = [
                            'type' => 'programmatic_page',
                            'id' => $page->id,
                            'url_path' => $page->url_path,
                            'issue' => 'Published/indexable Arabic city-service page is missing Arabic SEO fields.',
                        ];
                    }
                });
        }

        return $issues;
    }

    private function contentTableArabicGaps(): array
    {
        $tables = [
            'page_sections' => ['title_ar', 'subtitle_ar', 'body_ar'],
            'page_section_items' => ['title_ar', 'subtitle_ar', 'body_ar'],
            'projects' => ['title_ar', 'sort_description_ar', 'description_ar', 'meta_title_ar', 'meta_description_ar'],
            'career_openings' => ['title_ar', 'department_ar'],
        ];

        return collect($tables)
            ->map(function (array $columns, string $table) {
                if (!Schema::hasTable($table)) {
                    return [
                        'table' => $table,
                        'missing_count' => 0,
                        'status' => 'table_missing',
                    ];
                }

                $count = DB::table($table)
                    ->where(function ($query) use ($table, $columns) {
                        foreach ($columns as $column) {
                            if (Schema::hasColumn($table, $column)) {
                                $query->orWhereNull($column)->orWhere($column, '');
                            }
                        }
                    })
                    ->count();

                return [
                    'table' => $table,
                    'missing_count' => $count,
                    'status' => $count > 0 ? 'review_recommended' : 'ok',
                ];
            })
            ->values()
            ->all();
    }

    private function blogArabicPayload(Blog $blog): array
    {
        $service = $this->detectService((string) ($blog->title . ' ' . $blog->slug . ' ' . $blog->meta_keywords));
        $city = $this->detectCity((string) ($blog->title . ' ' . $blog->slug . ' ' . $blog->meta_keywords));
        $payload = $this->bilingual->arabicBlogPayload(
            (string) ($blog->title ?: 'PSFM Saudi Arabia Service Guide'),
            $service,
            $city,
            $blog->title_ar,
            $blog->focus_keyword_ar,
            $blog->secondary_keywords_ar,
        );

        unset($payload['slug_ar']);

        if (Schema::hasColumn('blogs', 'canonical_url_ar') && blank($blog->canonical_url_ar)) {
            $payload['canonical_url_ar'] = method_exists($blog, 'publicUrl') ? $blog->publicUrl('ar') : null;
        }

        return collect($payload)
            ->only($this->blogArabicColumns())
            ->filter(fn ($value) => filled($value))
            ->all();
    }

    private function programmaticArabicPayload(ProgrammaticSeoPage $page): array
    {
        $defaults = $this->bilingual->arabicProgrammaticDefaults(
            (string) ($page->city ?: 'Saudi Arabia'),
            (string) ($page->service ?: 'Facility Management')
        );

        $defaults['canonical_url_ar'] = method_exists($page, 'publicUrl') ? $page->publicUrl('ar') : null;
        $defaults['seo_score_ar'] = $this->bilingual->score([
            'title' => $defaults['seo_title_ar'] ?? '',
            'meta_title' => $defaults['seo_title_ar'] ?? '',
            'meta_description' => $defaults['meta_description_ar'] ?? '',
            'h1' => $defaults['h1_ar'] ?? '',
            'content' => ($defaults['intro_content_ar'] ?? '') . ' ' . ($defaults['service_details_ar'] ?? ''),
            'focus_keyword' => $defaults['h1_ar'] ?? '',
        ], 'ar');

        unset($defaults['slug_ar'], $defaults['url_path_ar']);

        return collect($defaults)
            ->only($this->programmaticArabicColumns())
            ->filter(fn ($value) => filled($value) || is_array($value))
            ->all();
    }

    private function blogArabicColumns(): array
    {
        return [
            'title_ar',
            'h1_ar',
            'sort_description_ar',
            'description_ar',
            'meta_title_ar',
            'meta_description_ar',
            'meta_keywords_ar',
            'focus_keyword_ar',
            'secondary_keywords_ar',
            'image_alt_ar',
            'og_title_ar',
            'og_description_ar',
            'twitter_title_ar',
            'twitter_description_ar',
            'canonical_url_ar',
            'seo_score_ar',
        ];
    }

    private function existingColumns(string $table, array $columns): array
    {
        return collect($columns)
            ->filter(fn (string $column) => Schema::hasColumn($table, $column))
            ->values()
            ->all();
    }

    private function programmaticArabicColumns(): array
    {
        return [
            'seo_title_ar',
            'meta_description_ar',
            'meta_keywords_ar',
            'h1_ar',
            'intro_content_ar',
            'service_details_ar',
            'benefits_ar',
            'industries_served_ar',
            'faqs_ar',
            'cta_text_ar',
            'canonical_url_ar',
            'seo_score_ar',
        ];
    }

    private function limitIssueSamples(array $issues): array
    {
        return collect($issues)
            ->map(function ($items) {
                if (is_array($items)) {
                    return array_slice($items, 0, 20);
                }

                return $items;
            })
            ->all();
    }

    private function detectService(string $value): string
    {
        $value = Str::lower($value);

        return match (true) {
            Str::contains($value, ['manpower', 'workforce', 'staff']) => 'Manpower Supply',
            Str::contains($value, ['cleaning', 'janitorial']) => 'Cleaning Services',
            Str::contains($value, ['housekeeping', 'soft']) => 'Housekeeping Services',
            Str::contains($value, ['hvac', 'ac maintenance', 'air conditioning']) => 'HVAC Maintenance',
            Str::contains($value, ['electrical']) => 'Electrical Maintenance',
            Str::contains($value, ['plumbing']) => 'Plumbing Services',
            Str::contains($value, ['civil', 'renovation', 'contract']) => 'Civil Works',
            Str::contains($value, ['building maintenance', 'maintenance']) => 'Building Maintenance',
            default => 'Facility Management',
        };
    }

    private function detectCity(string $value): string
    {
        $value = Str::lower($value);

        foreach (['Jeddah', 'Riyadh', 'Makkah', 'Madinah', 'Dammam', 'Khobar'] as $city) {
            if (Str::contains($value, Str::lower($city))) {
                return $city;
            }
        }

        return 'Saudi Arabia';
    }

    private function looksEnglish(string $value): bool
    {
        $text = trim(strip_tags($value));

        if ($text === '' || preg_match('/\p{Arabic}/u', $text)) {
            return false;
        }

        return (bool) preg_match('/[A-Za-z]{4,}/', $text);
    }
}
