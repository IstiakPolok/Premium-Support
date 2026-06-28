<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seo_automation_settings')) {
            Schema::table('seo_automation_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('seo_automation_settings', 'language_mode')) {
                    $table->string('language_mode', 12)->default('both');
                }
            });

            if (Schema::hasColumn('seo_automation_settings', 'language_mode')) {
                DB::table('seo_automation_settings')
                    ->whereNull('language_mode')
                    ->update(['language_mode' => 'both']);
            }
        }

        if (Schema::hasTable('seo_topic_queues')) {
            Schema::table('seo_topic_queues', function (Blueprint $table) {
                foreach ($this->topicColumns() as $column => $type) {
                    if (Schema::hasColumn('seo_topic_queues', $column)) {
                        continue;
                    }

                    $this->addColumn($table, $column, $type);
                }
            });
        }

        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                foreach ($this->blogColumns() as $column => $type) {
                    if (Schema::hasColumn('blogs', $column)) {
                        continue;
                    }

                    $this->addColumn($table, $column, $type);
                }
            });
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            Schema::table('programmatic_seo_pages', function (Blueprint $table) {
                foreach ($this->programmaticColumns() as $column => $type) {
                    if (Schema::hasColumn('programmatic_seo_pages', $column)) {
                        continue;
                    }

                    $this->addColumn($table, $column, $type);
                }
            });
        }
    }

    public function down(): void
    {
        $this->dropColumns('programmatic_seo_pages', array_keys($this->programmaticColumns()));
        $this->dropColumns('blogs', array_keys($this->blogColumns()));
        $this->dropColumns('seo_topic_queues', array_keys($this->topicColumns()));
        $this->dropColumns('seo_automation_settings', ['language_mode']);
    }

    private function addColumn(Blueprint $table, string $column, string $type): void
    {
        match ($type) {
            'boolean' => $table->boolean($column)->default(false),
            'integer' => $table->unsignedSmallInteger($column)->nullable(),
            'json' => $table->json($column)->nullable(),
            'longText' => $table->longText($column)->nullable(),
            default => $table->text($column)->nullable(),
        };
    }

    private function dropColumns(string $tableName, array $columns): void
    {
        if (!Schema::hasTable($tableName)) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
            foreach ($columns as $column) {
                if (Schema::hasColumn($tableName, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    private function topicColumns(): array
    {
        return [
            'language_mode' => 'text',
            'title_ar' => 'text',
            'slug_ar' => 'text',
            'focus_keyword_ar' => 'text',
            'secondary_keywords_ar' => 'text',
            'category_ar' => 'text',
        ];
    }

    private function blogColumns(): array
    {
        return [
            'language_mode' => 'text',
            'slug_ar' => 'text',
            'h1' => 'text',
            'h1_ar' => 'text',
            'focus_keyword_ar' => 'text',
            'secondary_keywords_ar' => 'text',
            'image_alt_ar' => 'text',
            'canonical_url_ar' => 'text',
            'og_title_ar' => 'text',
            'og_description_ar' => 'text',
            'twitter_title_ar' => 'text',
            'twitter_description_ar' => 'text',
            'schema_json_ar' => 'longText',
            'seo_score_en' => 'integer',
            'seo_score_ar' => 'integer',
        ];
    }

    private function programmaticColumns(): array
    {
        return [
            'language_mode' => 'text',
            'slug_en' => 'text',
            'slug_ar' => 'text',
            'url_path_en' => 'text',
            'url_path_ar' => 'text',
            'seo_title_en' => 'text',
            'seo_title_ar' => 'text',
            'meta_description_en' => 'text',
            'meta_description_ar' => 'text',
            'meta_keywords_en' => 'text',
            'meta_keywords_ar' => 'text',
            'h1_en' => 'text',
            'h1_ar' => 'text',
            'intro_content_en' => 'longText',
            'intro_content_ar' => 'longText',
            'service_details_en' => 'longText',
            'service_details_ar' => 'longText',
            'benefits_en' => 'json',
            'benefits_ar' => 'json',
            'industries_served_en' => 'json',
            'industries_served_ar' => 'json',
            'faqs_en' => 'json',
            'faqs_ar' => 'json',
            'cta_text_en' => 'text',
            'cta_text_ar' => 'text',
            'canonical_url_en' => 'text',
            'canonical_url_ar' => 'text',
            'schema_json_en' => 'longText',
            'schema_json_ar' => 'longText',
            'seo_score_en' => 'integer',
            'seo_score_ar' => 'integer',
        ];
    }
};
