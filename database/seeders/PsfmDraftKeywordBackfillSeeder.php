<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\ProgrammaticSeoPage;
use App\Services\PsfmDraftKeywordService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PsfmDraftKeywordBackfillSeeder extends Seeder
{
    public function run(): void
    {
        $keywords = app(PsfmDraftKeywordService::class);

        $this->backfillGeneratedBlogDrafts($keywords);
        $this->backfillDraftProgrammaticPages($keywords);
    }

    private function backfillGeneratedBlogDrafts(PsfmDraftKeywordService $keywords): void
    {
        if (!Schema::hasTable('blogs') || !Schema::hasColumn('blogs', 'is_generated_draft')) {
            return;
        }

        Blog::where('is_generated_draft', true)
            ->orderBy('id')
            ->chunkById(50, function ($blogs) use ($keywords) {
                foreach ($blogs as $blog) {
                    $payload = $keywords->payloadForBlog($blog);
                    $updates = [];

                    foreach (['focus_keyword', 'secondary_keywords', 'meta_keywords', 'meta_keywords_ar'] as $field) {
                        if (!Schema::hasColumn('blogs', $field)) {
                            continue;
                        }

                        $shouldImprove = $field === 'meta_keywords_ar'
                            ? $keywords->shouldImproveArabicKeywords($blog->{$field}, $payload[$field])
                            : $keywords->shouldImprove($blog->{$field});

                        if ($shouldImprove) {
                            $updates[$field] = $payload[$field];
                        }
                    }

                    if ($updates !== []) {
                        $blog->forceFill($updates)->save();
                    }
                }
            });
    }

    private function backfillDraftProgrammaticPages(PsfmDraftKeywordService $keywords): void
    {
        if (!Schema::hasTable('programmatic_seo_pages') || !Schema::hasColumn('programmatic_seo_pages', 'meta_keywords')) {
            return;
        }

        ProgrammaticSeoPage::where('status', 'draft')
            ->orderBy('id')
            ->chunkById(50, function ($pages) use ($keywords) {
                foreach ($pages as $page) {
                    if (!$keywords->shouldImprove($page->meta_keywords)) {
                        continue;
                    }

                    $page->forceFill([
                        'meta_keywords' => $keywords->programmaticKeywords($page),
                    ])->save();
                }
            });
    }
}
