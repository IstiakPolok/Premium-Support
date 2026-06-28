<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'title_ar')) {
                $table->string('title_ar')->nullable()->after('title');
            }

            if (!Schema::hasColumn('blogs', 'sort_description_ar')) {
                $table->text('sort_description_ar')->nullable()->after('sort_description');
            }

            if (!Schema::hasColumn('blogs', 'description_ar')) {
                $table->text('description_ar')->nullable()->after('description');
            }

            if (!Schema::hasColumn('blogs', 'meta_title_ar')) {
                $table->text('meta_title_ar')->nullable()->after('meta_title');
            }

            if (!Schema::hasColumn('blogs', 'meta_keywords_ar')) {
                $table->text('meta_keywords_ar')->nullable()->after('meta_keywords');
            }

            if (!Schema::hasColumn('blogs', 'meta_description_ar')) {
                $table->text('meta_description_ar')->nullable()->after('meta_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            foreach ([
                'title_ar',
                'sort_description_ar',
                'description_ar',
                'meta_title_ar',
                'meta_keywords_ar',
                'meta_description_ar',
            ] as $column) {
                if (Schema::hasColumn('blogs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
