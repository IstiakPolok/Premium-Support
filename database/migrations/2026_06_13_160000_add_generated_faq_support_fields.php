<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('faqs')) {
            return;
        }

        Schema::table('faqs', function (Blueprint $table) {
            if (!Schema::hasColumn('faqs', 'title_ar')) {
                $table->string('title_ar')->nullable()->after('title');
            }

            if (!Schema::hasColumn('faqs', 'description_ar')) {
                $table->text('description_ar')->nullable()->after('description');
            }

            if (!Schema::hasColumn('faqs', 'meta_title_ar')) {
                $table->text('meta_title_ar')->nullable()->after('meta_title');
            }

            if (!Schema::hasColumn('faqs', 'meta_keywords_ar')) {
                $table->text('meta_keywords_ar')->nullable()->after('meta_keywords');
            }

            if (!Schema::hasColumn('faqs', 'meta_description_ar')) {
                $table->text('meta_description_ar')->nullable()->after('meta_description');
            }

            if (!Schema::hasColumn('faqs', 'is_generated_draft')) {
                $table->boolean('is_generated_draft')->default(false)->after('status');
            }

            if (!Schema::hasColumn('faqs', 'generated_by')) {
                $table->string('generated_by')->nullable()->after('is_generated_draft');
            }

            if (!Schema::hasColumn('faqs', 'language_mode')) {
                $table->string('language_mode', 20)->nullable()->after('generated_by');
            }

            if (!Schema::hasColumn('faqs', 'source_type')) {
                $table->string('source_type')->nullable()->after('language_mode');
            }

            if (!Schema::hasColumn('faqs', 'source_id')) {
                $table->unsignedBigInteger('source_id')->nullable()->after('source_type');
            }

            if (!Schema::hasColumn('faqs', 'source_context')) {
                $table->json('source_context')->nullable()->after('source_id');
            }

            if (!Schema::hasColumn('faqs', 'review_notes')) {
                $table->text('review_notes')->nullable()->after('source_context');
            }

            if (!Schema::hasColumn('faqs', 'seo_score')) {
                $table->unsignedTinyInteger('seo_score')->nullable()->after('review_notes');
            }

            if (!Schema::hasColumn('faqs', 'seo_score_en')) {
                $table->unsignedTinyInteger('seo_score_en')->nullable()->after('seo_score');
            }

            if (!Schema::hasColumn('faqs', 'seo_score_ar')) {
                $table->unsignedTinyInteger('seo_score_ar')->nullable()->after('seo_score_en');
            }

            if (!Schema::hasColumn('faqs', 'duplicate_hash')) {
                $table->string('duplicate_hash', 64)->nullable()->after('seo_score_ar');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('faqs')) {
            return;
        }

        Schema::table('faqs', function (Blueprint $table) {
            foreach ([
                'title_ar',
                'description_ar',
                'meta_title_ar',
                'meta_keywords_ar',
                'meta_description_ar',
                'is_generated_draft',
                'generated_by',
                'language_mode',
                'source_type',
                'source_id',
                'source_context',
                'review_notes',
                'seo_score',
                'seo_score_en',
                'seo_score_ar',
                'duplicate_hash',
            ] as $column) {
                if (Schema::hasColumn('faqs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
