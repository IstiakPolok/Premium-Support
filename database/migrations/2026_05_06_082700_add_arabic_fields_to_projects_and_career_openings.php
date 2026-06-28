<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                $this->addColumnIfMissing($table, 'projects', 'title_ar', 'string');
                $this->addColumnIfMissing($table, 'projects', 'sort_description_ar', 'text');
                $this->addColumnIfMissing($table, 'projects', 'description_ar', 'longText');
                $this->addColumnIfMissing($table, 'projects', 'categories_ar', 'string');
                $this->addColumnIfMissing($table, 'projects', 'meta_title_ar', 'string');
                $this->addColumnIfMissing($table, 'projects', 'meta_keywords_ar', 'text');
                $this->addColumnIfMissing($table, 'projects', 'meta_description_ar', 'text');
            });
        }

        if (Schema::hasTable('career_openings')) {
            Schema::table('career_openings', function (Blueprint $table) {
                $this->addColumnIfMissing($table, 'career_openings', 'title_ar', 'string');
                $this->addColumnIfMissing($table, 'career_openings', 'department_ar', 'string');
                $this->addColumnIfMissing($table, 'career_openings', 'location_ar', 'string');
                $this->addColumnIfMissing($table, 'career_openings', 'employment_type_ar', 'string');
                $this->addColumnIfMissing($table, 'career_openings', 'experience_level_ar', 'string');
                $this->addColumnIfMissing($table, 'career_openings', 'summary_ar', 'text');
                $this->addColumnIfMissing($table, 'career_openings', 'responsibilities_ar', 'text');
                $this->addColumnIfMissing($table, 'career_openings', 'requirements_ar', 'text');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                $this->dropColumnIfExists($table, 'projects', [
                    'title_ar',
                    'sort_description_ar',
                    'description_ar',
                    'categories_ar',
                    'meta_title_ar',
                    'meta_keywords_ar',
                    'meta_description_ar',
                ]);
            });
        }

        if (Schema::hasTable('career_openings')) {
            Schema::table('career_openings', function (Blueprint $table) {
                $this->dropColumnIfExists($table, 'career_openings', [
                    'title_ar',
                    'department_ar',
                    'location_ar',
                    'employment_type_ar',
                    'experience_level_ar',
                    'summary_ar',
                    'responsibilities_ar',
                    'requirements_ar',
                ]);
            });
        }
    }

    private function addColumnIfMissing(Blueprint $table, string $tableName, string $column, string $type): void
    {
        if (Schema::hasColumn($tableName, $column)) {
            return;
        }

        $table->{$type}($column)->nullable();
    }

    private function dropColumnIfExists(Blueprint $table, string $tableName, array $columns): void
    {
        foreach ($columns as $column) {
            if (Schema::hasColumn($tableName, $column)) {
                $table->dropColumn($column);
            }
        }
    }
};
