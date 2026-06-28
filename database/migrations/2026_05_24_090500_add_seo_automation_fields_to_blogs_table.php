<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            foreach ($this->columns() as $column => $type) {
                if (Schema::hasColumn('blogs', $column)) {
                    continue;
                }

                match ($type) {
                    'integer' => $table->unsignedSmallInteger($column)->nullable(),
                    'boolean' => $table->boolean($column)->default(false),
                    'longText' => $table->longText($column)->nullable(),
                    default => $table->text($column)->nullable(),
                };
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            foreach (array_keys($this->columns()) as $column) {
                if (Schema::hasColumn('blogs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    private function columns(): array
    {
        return [
            'focus_keyword' => 'text',
            'secondary_keywords' => 'text',
            'image_alt' => 'text',
            'canonical_url' => 'text',
            'og_title' => 'text',
            'og_description' => 'text',
            'og_image' => 'text',
            'twitter_title' => 'text',
            'twitter_description' => 'text',
            'twitter_image' => 'text',
            'schema_json' => 'longText',
            'meta_robots' => 'text',
            'generated_by' => 'text',
            'seo_score' => 'integer',
            'is_generated_draft' => 'boolean',
        ];
    }
};
