<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ProgrammaticSeoPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmEnglishSeoAuditService
{
    public function __construct(private readonly PsfmBilingualSeoContentService $bilingual)
    {
    }

    public function audit(): array
    {
        $issues = [
            'missing_blogs' => $this->missingBlogEnglishFields(),
            'missing_programmatic_pages' => $this->missingProgrammaticEnglishFields(),
            'duplicate_english_titles' => $this->duplicateEnglishValues([
                ['table' => 'blogs', 'column' => 'title', 'label' => 'Blog title'],
                ['table' => 'blogs', 'column' => 'meta_title', 'label' => 'Blog SEO title'],
                ['table' => 'programmatic_seo_pages', 'column' => 'seo_title', 'label' => 'City/service SEO title'],
                ['table' => 'programmatic_seo_pages', 'column' => 'seo_title_en', 'label' => 'City/service English SEO title'],
                ['table' => 'programmatic_seo_pages', 'column' => 'h1', 'label' => 'City/service H1'],
                ['table' => 'programmatic_seo_pages', 'column' => 'h1_en', 'label' => 'City/service English H1'],
            ]),
            'duplicate_english_slugs' => $this->duplicateEnglishValues([
                ['table' => 'blogs', 'column' => 'slug', 'label' => 'Blog slug'],
                ['table' => 'blogs', 'column' => 'canonical_url', 'label' => 'Blog canonical'],
                ['table' => 'programmatic_seo_pages', 'column' => 'slug', 'label' => 'City/service slug'],
                ['table' => 'programmatic_seo_pages', 'column' => 'slug_en', 'label' => 'City/service English slug'],
                ['table' => 'programmatic_seo_pages', 'column' => 'url_path', 'label' => 'City/service URL path'],
                ['table' => 'programmatic_seo_pages', 'column' => 'url_path_en', 'label' => 'City/service English URL path'],
                ['table' => 'programmatic_seo_pages', 'column' => 'canonical_url', 'label' => 'City/service canonical'],
                ['table' => 'programmatic_seo_pages', 'column' => 'canonical_url_en', 'label' => 'City/service English canonical'],
            ]),
            'weak_title_meta' => $this->weakTitleMetaSignals(),
            'sitemap_eligibility' => $this->englishSitemapIssues(),
            'draft_noindex_mismatches' => $this->draftNoindexMismatches(),
            'canonical_hreflang' => $this->canonicalHreflangIssues(),
        ];

        $counts = [
            'missing_english_blog_fields' => count($issues['missing_blogs']),
            'missing_english_programmatic_fields' => count($issues['missing_programmatic_pages']),
            'duplicate_english_titles' => count($issues['duplicate_english_titles']),
            'duplicate_english_slugs' => count($issues['duplicate_english_slugs']),
            'weak_title_meta' => count($issues['weak_title_meta']),
            'english_sitemap_issues' => count($issues['sitemap_eligibility']),
            'draft_noindex_mismatches' => count($issues['draft_noindex_mismatches']),
            'canonical_hreflang_issues' => count($issues['canonical_hreflang']),
        ];

        $counts['total_issues'] = array_sum($counts);

        return [
            'checked_at' => now()->toDateTimeString(),
            'status' => $counts['total_issues'] > 0 ? 'issues_found' : 'passed',
            'scope' => 'english_audit_only',
            'counts' => $counts,
            'issues' => $this->limitIssueSamples($issues),
        ];
    }

    public function optimizeSafeFields(): array
    {
        $updated = [
            'blogs' => 0,
            'programmatic_drafts' => 0,
            'skipped_existing_values' => 0,
            'skipped_without_source' => 0,
        ];

        if (Schema::hasTable('blogs')) {
            $blogColumns = $this->existingColumns('blogs', $this->blogEnglishOptimizableColumns());

            if ($blogColumns !== []) {
                Blog::query()
                    ->where(function (Builder $query) use ($blogColumns) {
                        foreach ($blogColumns as $column) {
                            $query->orWhereNull($column);

                            if ($this->canCompareBlankString($column)) {
                                $query->orWhere($column, '');
                            }
                        }
                    })
                    ->orderBy('id')
                    ->chunkById(50, function ($blogs) use (&$updated) {
                        foreach ($blogs as $blog) {
                            $payload = $this->blogEnglishPayload($blog);

                            if ($payload === []) {
                                $updated['skipped_without_source']++;
                                continue;
                            }

                            $safeUpdates = [];

                            foreach ($payload as $column => $value) {
                                if (!Schema::hasColumn('blogs', $column)) {
                                    continue;
                                }

                                if ($this->valueIsFilled($blog->{$column})) {
                                    $updated['skipped_existing_values']++;
                                    continue;
                                }

                                if ($this->valueIsFilled($value)) {
                                    $safeUpdates[$column] = $value;
                                }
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
            $programmaticColumns = $this->existingColumns('programmatic_seo_pages', $this->programmaticEnglishOptimizableColumns());

            if ($programmaticColumns !== []) {
                ProgrammaticSeoPage::query()
                    ->where('status', 'draft')
                    ->where(function (Builder $query) use ($programmaticColumns) {
                        foreach ($programmaticColumns as $column) {
                            $query->orWhereNull($column);

                            if ($this->canCompareBlankString($column)) {
                                $query->orWhere($column, '');
                            }
                        }
                    })
                    ->orderBy('id')
                    ->chunkById(50, function ($pages) use (&$updated) {
                        foreach ($pages as $page) {
                            $payload = $this->programmaticEnglishPayload($page);

                            if ($payload === []) {
                                $updated['skipped_without_source']++;
                                continue;
                            }

                            $safeUpdates = [];

                            foreach ($payload as $column => $value) {
                                if (!Schema::hasColumn('programmatic_seo_pages', $column)) {
                                    continue;
                                }

                                if ($this->valueIsFilled($page->{$column})) {
                                    $updated['skipped_existing_values']++;
                                    continue;
                                }

                                if ($this->valueIsFilled($value)) {
                                    $safeUpdates[$column] = $value;
                                }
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
            'scope' => 'english_safe_fields_fill_only',
            'protected_fields' => ['slug', 'slug_en', 'url_path', 'url_path_en', 'canonical_url', 'canonical_url_en', 'status', 'index_status', 'redirects', 'sitemap'],
            'updated' => $updated,
            'audit_after' => $this->audit(),
        ];
    }

    private function missingBlogEnglishFields(): array
    {
        if (!Schema::hasTable('blogs')) {
            return [];
        }

        $columns = $this->existingColumns('blogs', [
            'title',
            'slug',
            'sort_description',
            'description',
            'meta_title',
            'meta_description',
            'canonical_url',
            'h1',
        ]);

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

    private function missingProgrammaticEnglishFields(): array
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return [];
        }

        $columns = $this->existingColumns('programmatic_seo_pages', [
            'seo_title',
            'meta_description',
            'h1',
            'intro_content',
            'service_details',
            'url_path',
            'canonical_url',
        ]);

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

    private function duplicateEnglishValues(array $targets): array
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

    private function weakTitleMetaSignals(): array
    {
        $issues = [];

        if (Schema::hasTable('blogs')) {
            $columns = $this->existingColumns('blogs', ['title', 'meta_title', 'meta_description']);
            Blog::query()
                ->orderBy('id')
                ->limit(500)
                ->get(array_values(array_unique(array_merge(['id', 'slug', 'title'], $columns))))
                ->each(function (Blog $blog) use (&$issues, $columns) {
                    $this->appendWeakSignals($issues, 'blog', (int) $blog->id, $blog->slug, $columns, [
                        'title' => $blog->title,
                        'meta_title' => $blog->meta_title ?? null,
                        'meta_description' => $blog->meta_description ?? null,
                    ]);
                });
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            $columns = $this->existingColumns('programmatic_seo_pages', ['seo_title', 'meta_description']);
            ProgrammaticSeoPage::query()
                ->orderBy('id')
                ->limit(500)
                ->get(array_values(array_unique(array_merge(['id', 'url_path'], $columns))))
                ->each(function (ProgrammaticSeoPage $page) use (&$issues, $columns) {
                    $this->appendWeakSignals($issues, 'programmatic_page', (int) $page->id, $page->url_path, $columns, [
                        'seo_title' => $page->seo_title ?? null,
                        'meta_description' => $page->meta_description ?? null,
                    ]);
                });
        }

        return $issues;
    }

    private function appendWeakSignals(array &$issues, string $type, int $id, ?string $slug, array $columns, array $values): void
    {
        foreach ($values as $column => $value) {
            if (!in_array($column, $columns, true) || blank($value)) {
                continue;
            }

            $length = Str::length(strip_tags((string) $value));
            $isTitle = in_array($column, ['title', 'meta_title', 'seo_title'], true);
            $min = $isTitle ? 25 : 95;
            $max = $isTitle ? 75 : 170;

            if ($length < $min || $length > $max) {
                $issues[] = [
                    'type' => $type,
                    'id' => $id,
                    'slug' => $slug,
                    'field' => $column,
                    'length' => $length,
                    'recommended' => "{$min}-{$max} characters",
                ];
            }
        }
    }

    private function englishSitemapIssues(): array
    {
        $issues = [];

        if (Schema::hasTable('blogs')) {
            Blog::query()
                ->where('status', 1)
                ->orderBy('id')
                ->limit(500)
                ->get(['id', 'slug', 'title', 'meta_title', 'meta_description'])
                ->each(function (Blog $blog) use (&$issues) {
                    if (blank($blog->slug) || blank($blog->title) || blank($blog->meta_title) || blank($blog->meta_description)) {
                        $issues[] = [
                            'type' => 'blog',
                            'id' => $blog->id,
                            'slug' => $blog->slug,
                            'issue' => 'Published English blog is missing sitemap-critical title, slug, meta title, or meta description.',
                        ];
                    }
                });
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            ProgrammaticSeoPage::query()
                ->where('status', 'published')
                ->orderBy('id')
                ->limit(500)
                ->get(['id', 'url_path', 'seo_title', 'meta_description'])
                ->each(function (ProgrammaticSeoPage $page) use (&$issues) {
                    if (blank($page->url_path) || blank($page->seo_title) || blank($page->meta_description)) {
                        $issues[] = [
                            'type' => 'programmatic_page',
                            'id' => $page->id,
                            'url_path' => $page->url_path,
                            'issue' => 'Published English city-service page is missing sitemap-critical URL, SEO title, or meta description.',
                        ];
                    }
                });
        }

        return $issues;
    }

    private function draftNoindexMismatches(): array
    {
        $issues = [];

        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'meta_robots')) {
            Blog::query()
                ->where('status', '<>', 1)
                ->orderBy('id')
                ->limit(500)
                ->get(['id', 'slug', 'status', 'meta_robots'])
                ->each(function (Blog $blog) use (&$issues) {
                    if (!Str::contains(Str::lower((string) $blog->meta_robots), 'noindex')) {
                        $issues[] = [
                            'type' => 'blog',
                            'id' => $blog->id,
                            'slug' => $blog->slug,
                            'issue' => 'Draft blog should remain noindex,follow.',
                        ];
                    }
                });
        }

        if (Schema::hasTable('programmatic_seo_pages') && Schema::hasColumn('programmatic_seo_pages', 'index_status')) {
            ProgrammaticSeoPage::query()
                ->where('status', '<>', 'published')
                ->orderBy('id')
                ->limit(500)
                ->get(['id', 'url_path', 'status', 'index_status'])
                ->each(function (ProgrammaticSeoPage $page) use (&$issues) {
                    if (!Str::contains(Str::lower((string) $page->index_status), 'noindex')) {
                        $issues[] = [
                            'type' => 'programmatic_page',
                            'id' => $page->id,
                            'url_path' => $page->url_path,
                            'issue' => 'Draft city-service page should remain noindex,follow.',
                        ];
                    }
                });
        }

        return $issues;
    }

    private function canonicalHreflangIssues(): array
    {
        $issues = [];

        if (Schema::hasTable('blogs')) {
            $blogColumns = $this->existingColumns('blogs', ['id', 'slug', 'canonical_url', 'canonical_url_ar', 'title_ar', 'meta_title_ar']);

            if (
                in_array('canonical_url', $blogColumns, true)
                && in_array('canonical_url_ar', $blogColumns, true)
                && (in_array('title_ar', $blogColumns, true) || in_array('meta_title_ar', $blogColumns, true))
            ) {
                Blog::query()
                ->where('status', 1)
                ->where(function (Builder $query) {
                    $hasCondition = false;

                    if (Schema::hasColumn('blogs', 'title_ar')) {
                        $query->whereNotNull('title_ar')->where('title_ar', '<>', '');
                        $hasCondition = true;
                    }

                    if (Schema::hasColumn('blogs', 'meta_title_ar')) {
                        $method = $hasCondition ? 'orWhere' : 'where';
                        $query->{$method}(function (Builder $nested) {
                            $nested->whereNotNull('meta_title_ar')->where('meta_title_ar', '<>', '');
                        });
                    }
                })
                ->orderBy('id')
                ->limit(300)
                ->get(array_values(array_intersect(['id', 'slug', 'canonical_url', 'canonical_url_ar'], $blogColumns)))
                ->each(function (Blog $blog) use (&$issues) {
                    if (blank($blog->canonical_url) || blank($blog->canonical_url_ar)) {
                        $issues[] = [
                            'type' => 'blog',
                            'id' => $blog->id,
                            'slug' => $blog->slug,
                            'issue' => 'Bilingual blog should have English and Arabic canonical alternates for hreflang review.',
                        ];
                    }
                });
            }
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            $pageColumns = $this->existingColumns('programmatic_seo_pages', ['id', 'url_path', 'canonical_url', 'canonical_url_en', 'canonical_url_ar', 'seo_title_ar', 'url_path_ar']);

            if (
                in_array('canonical_url_ar', $pageColumns, true)
                && (in_array('canonical_url', $pageColumns, true) || in_array('canonical_url_en', $pageColumns, true))
                && (in_array('seo_title_ar', $pageColumns, true) || in_array('url_path_ar', $pageColumns, true))
            ) {
                ProgrammaticSeoPage::query()
                ->where('status', 'published')
                ->where(function (Builder $query) {
                    $hasCondition = false;

                    if (Schema::hasColumn('programmatic_seo_pages', 'seo_title_ar')) {
                        $query->whereNotNull('seo_title_ar')->where('seo_title_ar', '<>', '');
                        $hasCondition = true;
                    }

                    if (Schema::hasColumn('programmatic_seo_pages', 'url_path_ar')) {
                        $method = $hasCondition ? 'orWhere' : 'where';
                        $query->{$method}(function (Builder $nested) {
                            $nested->whereNotNull('url_path_ar')->where('url_path_ar', '<>', '');
                        });
                    }
                })
                ->orderBy('id')
                ->limit(300)
                ->get(array_values(array_intersect(['id', 'url_path', 'canonical_url', 'canonical_url_en', 'canonical_url_ar'], $pageColumns)))
                ->each(function (ProgrammaticSeoPage $page) use (&$issues) {
                    $englishCanonical = $page->canonical_url_en ?: $page->canonical_url;
                    if (blank($englishCanonical) || blank($page->canonical_url_ar)) {
                        $issues[] = [
                            'type' => 'programmatic_page',
                            'id' => $page->id,
                            'url_path' => $page->url_path,
                            'issue' => 'Bilingual city-service page should have English and Arabic canonical alternates for hreflang review.',
                        ];
                    }
                });
            }
        }

        return $issues;
    }

    private function blogEnglishPayload(Blog $blog): array
    {
        $title = trim(strip_tags((string) $blog->title));

        if ($title === '') {
            return [];
        }

        $sourceText = trim(implode(' ', [
            $blog->title,
            $blog->slug,
            $blog->meta_keywords ?? '',
            $blog->focus_keyword ?? '',
            strip_tags((string) ($blog->description ?? '')),
        ]));
        $service = $this->detectService($sourceText);
        $city = $this->detectCity($sourceText);
        $focusKeyword = trim((string) ($blog->focus_keyword ?? ''))
            ?: ($city === 'Saudi Arabia' ? "{$service} company in Saudi Arabia" : "{$service} in {$city}");
        $secondaryKeywords = $this->englishKeywords($service, $city);
        $metaTitle = $this->metaTitle($title);
        $metaDescription = $this->blogMetaDescription($service, $city, $focusKeyword, $blog);
        $summary = $this->blogSummary($service, $city, $blog);
        $content = trim(strip_tags((string) ($blog->description ?? '')));
        $score = $this->bilingual->score([
            'title' => $title,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'h1' => $title,
            'content' => $content !== '' ? $content : $summary,
            'focus_keyword' => $focusKeyword,
        ]);

        return collect([
            'h1' => $title,
            'sort_description' => $summary,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
            'meta_keywords' => implode(', ', array_slice($secondaryKeywords, 0, 8)),
            'focus_keyword' => $focusKeyword,
            'secondary_keywords' => implode(', ', array_slice(array_diff($secondaryKeywords, [$focusKeyword]), 0, 7)),
            'image_alt' => "{$title} - PSFM Saudi Arabia",
            'og_title' => $metaTitle,
            'og_description' => $metaDescription,
            'twitter_title' => $metaTitle,
            'twitter_description' => $metaDescription,
            'seo_score_en' => $score,
        ])->filter(fn ($value) => $this->valueIsFilled($value))->all();
    }

    private function programmaticEnglishPayload(ProgrammaticSeoPage $page): array
    {
        $city = trim((string) ($page->city ?: 'Saudi Arabia'));
        $service = trim((string) ($page->service ?: 'Facility Management'));

        if ($city === '' || $service === '') {
            return [];
        }

        $focusKeyword = "{$service} in {$city}";
        $h1 = $focusKeyword;
        $seoTitle = $this->metaTitle("{$focusKeyword} | PSFM");
        $metaDescription = Str::limit("PSFM supports {$service} requirements in {$city} for offices, commercial facilities, residential compounds, hospitality properties, and project sites with professional scope review and quotation support.", 165, '');
        $intro = "Premium Support Facility Management Ltd supports {$focusKeyword} for clients that need structured facility support, clear scope review, and professional coordination before service delivery. PSFM reviews the site type, service requirement, schedule, manpower level when applicable, access conditions, and safety expectations before confirming the most suitable quotation path.";
        $details = "Service requests can cover facility management, cleaning, manpower support, AC/HVAC maintenance, plumbing, electrical work, handyman support, building maintenance, and related operational requirements. Each request is reviewed according to the facility type, urgency, location, operating hours, and supervision needs so the client receives practical next steps from the PSFM team.";
        $keywords = $this->englishKeywords($service, $city);
        $score = $this->bilingual->score([
            'title' => $seoTitle,
            'meta_title' => $seoTitle,
            'meta_description' => $metaDescription,
            'h1' => $h1,
            'content' => $intro . ' ' . $details,
            'focus_keyword' => $focusKeyword,
        ]);

        return collect([
            'seo_title' => $seoTitle,
            'seo_title_en' => $seoTitle,
            'meta_description' => $metaDescription,
            'meta_description_en' => $metaDescription,
            'meta_keywords' => implode(', ', array_slice($keywords, 0, 8)),
            'meta_keywords_en' => implode(', ', array_slice($keywords, 0, 8)),
            'h1' => $h1,
            'h1_en' => $h1,
            'intro_content' => $intro,
            'intro_content_en' => $intro,
            'service_details' => $details,
            'service_details_en' => $details,
            'benefits' => $this->englishBenefits(),
            'benefits_en' => $this->englishBenefits(),
            'industries_served' => $this->englishIndustries(),
            'industries_served_en' => $this->englishIndustries(),
            'faqs' => $this->englishFaqs($service, $city),
            'faqs_en' => $this->englishFaqs($service, $city),
            'cta_text' => 'Request a Quote',
            'cta_text_en' => 'Request a Quote',
            'seo_score_en' => $score,
        ])->filter(fn ($value) => $this->valueIsFilled($value))->all();
    }

    private function blogEnglishOptimizableColumns(): array
    {
        return [
            'h1',
            'sort_description',
            'meta_title',
            'meta_description',
            'meta_keywords',
            'focus_keyword',
            'secondary_keywords',
            'image_alt',
            'og_title',
            'og_description',
            'twitter_title',
            'twitter_description',
            'seo_score_en',
        ];
    }

    private function programmaticEnglishOptimizableColumns(): array
    {
        return [
            'seo_title',
            'seo_title_en',
            'meta_description',
            'meta_description_en',
            'meta_keywords',
            'meta_keywords_en',
            'h1',
            'h1_en',
            'intro_content',
            'intro_content_en',
            'service_details',
            'service_details_en',
            'benefits',
            'benefits_en',
            'industries_served',
            'industries_served_en',
            'faqs',
            'faqs_en',
            'cta_text',
            'cta_text_en',
            'seo_score_en',
        ];
    }

    private function metaTitle(string $title): string
    {
        $title = trim($title);

        if (!Str::contains(Str::lower($title), ['psfm', 'premium support'])) {
            $title .= ' | PSFM Saudi Arabia';
        }

        return Str::limit($title, 74, '');
    }

    private function blogSummary(string $service, string $city, Blog $blog): string
    {
        $existingSource = trim(strip_tags((string) ($blog->sort_description ?: $blog->meta_description ?: '')));

        if ($existingSource !== '') {
            return Str::limit($existingSource, 165, '');
        }

        return Str::limit("PSFM provides professional {$service} guidance and facility support coordination for clients in {$city}, with practical scope review, safety-aware planning, and quotation support.", 165, '');
    }

    private function blogMetaDescription(string $service, string $city, string $focusKeyword, Blog $blog): string
    {
        $content = trim(strip_tags((string) ($blog->description ?? '')));

        if ($content !== '') {
            return Str::limit($content, 158, '');
        }

        return Str::limit("Learn about {$focusKeyword} with PSFM Saudi Arabia, including scope review, service coordination, safety-aware planning, and quotation support for facilities in {$city}.", 158, '');
    }

    private function englishKeywords(string $service, string $city): array
    {
        return collect([
            Str::lower("{$service} in {$city}"),
            Str::lower("{$service} company Saudi Arabia"),
            'facility management company in Saudi Arabia',
            'facility management company in Jeddah',
            'building maintenance KSA',
            'commercial facility support Saudi Arabia',
            'manpower supply company Saudi Arabia',
            'PSFM Saudi Arabia',
        ])->map(fn (string $keyword) => trim($keyword))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function englishBenefits(): array
    {
        return [
            'Structured scope review before quotation',
            'Safety-aware coordination for operational sites',
            'Support for commercial, residential, hospitality, and project locations',
            'Professional communication for facility and maintenance requirements',
        ];
    }

    private function englishIndustries(): array
    {
        return [
            'Corporate offices and commercial buildings',
            'Residential compounds and hospitality properties',
            'Retail, restaurants, and customer-facing sites',
            'Industrial, logistics, and project locations',
        ];
    }

    private function englishFaqs(string $service, string $city): array
    {
        return [
            [
                'question' => "Can PSFM support {$service} in {$city}?",
                'answer' => "PSFM can review {$service} requests in {$city} based on the site type, scope, schedule, manpower needs, and service readiness.",
            ],
            [
                'question' => 'What information helps PSFM prepare a quotation?',
                'answer' => 'Useful details include the facility type, city, service scope, expected start date, working hours, access requirements, urgency, and any safety or supervision expectations.',
            ],
        ];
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

        foreach (['Jeddah', 'Riyadh', 'Makkah', 'Madinah', 'Dammam', 'Khobar', 'Jubail', 'Yanbu'] as $city) {
            if (Str::contains($value, Str::lower($city))) {
                return $city;
            }
        }

        return 'Saudi Arabia';
    }

    private function valueIsFilled(mixed $value): bool
    {
        if (is_array($value)) {
            return $value !== [];
        }

        return filled($value);
    }

    private function canCompareBlankString(string $column): bool
    {
        return !in_array($column, [
            'seo_score_en',
            'benefits',
            'benefits_en',
            'industries_served',
            'industries_served_en',
            'faqs',
            'faqs_en',
        ], true);
    }

    private function existingColumns(string $table, array $columns): array
    {
        if (!Schema::hasTable($table)) {
            return [];
        }

        return array_values(array_filter($columns, fn (string $column) => Schema::hasColumn($table, $column)));
    }

    private function limitIssueSamples(array $issues): array
    {
        return collect($issues)
            ->map(fn ($items) => is_array($items) ? array_slice($items, 0, 25) : $items)
            ->all();
    }
}
