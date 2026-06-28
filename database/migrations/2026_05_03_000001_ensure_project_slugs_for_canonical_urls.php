<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('projects')) {
            return;
        }

        if (!Schema::hasColumn('projects', 'slug')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('title');
            });
        }

        $usedSlugs = [];

        DB::table('projects')
            ->select(['id', 'title', 'slug'])
            ->orderBy('id')
            ->get()
            ->each(function ($project) use (&$usedSlugs) {
                $currentSlug = trim((string) ($project->slug ?? ''));
                $baseSlug = Str::slug($currentSlug ?: ($project->title ?: 'psfm-project-' . $project->id));
                $baseSlug = $baseSlug ?: 'psfm-project-' . $project->id;
                $slug = $baseSlug;
                $counter = 2;

                while (isset($usedSlugs[$slug])) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }

                $usedSlugs[$slug] = true;

                if ($currentSlug !== $slug) {
                    DB::table('projects')
                        ->where('id', $project->id)
                        ->update(['slug' => $slug]);
                }
            });
    }

    public function down(): void
    {
        // Keep project slugs in place. They are used for public canonical URLs.
    }
};
