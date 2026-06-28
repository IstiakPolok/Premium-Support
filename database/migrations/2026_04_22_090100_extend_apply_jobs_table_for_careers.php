<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('apply_jobs')) {
            return;
        }

        Schema::table('apply_jobs', function (Blueprint $table) {
            if (!Schema::hasColumn('apply_jobs', 'career_opening_id')) {
                $table->foreignId('career_opening_id')->nullable()->after('id')->constrained('career_openings')->nullOnDelete();
            }
            if (!Schema::hasColumn('apply_jobs', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('career_opening_id');
            }
            if (!Schema::hasColumn('apply_jobs', 'ip')) {
                $table->string('ip')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('apply_jobs', 'job_post_id')) {
                $table->unsignedBigInteger('job_post_id')->nullable()->after('ip');
            }
            if (!Schema::hasColumn('apply_jobs', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('apply_jobs', 'alternative_phone')) {
                $table->string('alternative_phone')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('apply_jobs', 'gender')) {
                $table->string('gender')->nullable()->after('alternative_phone');
            }
            if (!Schema::hasColumn('apply_jobs', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('apply_jobs', 'father_name')) {
                $table->string('father_name')->nullable()->after('date_of_birth');
            }
            if (!Schema::hasColumn('apply_jobs', 'mother_name')) {
                $table->string('mother_name')->nullable()->after('father_name');
            }
            if (!Schema::hasColumn('apply_jobs', 'national_id')) {
                $table->string('national_id')->nullable()->after('mother_name');
            }
            if (!Schema::hasColumn('apply_jobs', 'city')) {
                $table->string('city')->nullable()->after('address');
            }
            if (!Schema::hasColumn('apply_jobs', 'state')) {
                $table->string('state')->nullable()->after('city');
            }
            if (!Schema::hasColumn('apply_jobs', 'country')) {
                $table->string('country')->nullable()->after('state');
            }
            if (!Schema::hasColumn('apply_jobs', 'postcode')) {
                $table->string('postcode')->nullable()->after('country');
            }
            if (!Schema::hasColumn('apply_jobs', 'job_id')) {
                $table->string('job_id')->nullable()->after('postcode');
            }
            if (!Schema::hasColumn('apply_jobs', 'expected_salary')) {
                $table->string('expected_salary')->nullable()->after('job_id');
            }
            if (!Schema::hasColumn('apply_jobs', 'experience_years')) {
                $table->string('experience_years')->nullable()->after('expected_salary');
            }
            if (!Schema::hasColumn('apply_jobs', 'current_position')) {
                $table->string('current_position')->nullable()->after('experience_years');
            }
            if (!Schema::hasColumn('apply_jobs', 'current_company')) {
                $table->string('current_company')->nullable()->after('current_position');
            }
            if (!Schema::hasColumn('apply_jobs', 'notice_period')) {
                $table->string('notice_period')->nullable()->after('current_company');
            }
            if (!Schema::hasColumn('apply_jobs', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable()->after('notice_period');
            }
            if (!Schema::hasColumn('apply_jobs', 'portfolio_url')) {
                $table->string('portfolio_url')->nullable()->after('linkedin_url');
            }
            if (!Schema::hasColumn('apply_jobs', 'cover_letter')) {
                $table->longText('cover_letter')->nullable()->after('portfolio_url');
            }
            if (!Schema::hasColumn('apply_jobs', 'skills')) {
                $table->longText('skills')->nullable()->after('cover_letter');
            }
            if (!Schema::hasColumn('apply_jobs', 'education_details')) {
                $table->longText('education_details')->nullable()->after('skills');
            }
            if (!Schema::hasColumn('apply_jobs', 'experience_details')) {
                $table->longText('experience_details')->nullable()->after('education_details');
            }
            if (!Schema::hasColumn('apply_jobs', 'references')) {
                $table->longText('references')->nullable()->after('experience_details');
            }
            if (!Schema::hasColumn('apply_jobs', 'photo')) {
                $table->string('photo')->nullable()->after('references');
            }
            if (!Schema::hasColumn('apply_jobs', 'resume_file')) {
                $table->string('resume_file')->nullable()->after('photo');
            }
            if (!Schema::hasColumn('apply_jobs', 'additional_file')) {
                $table->string('additional_file')->nullable()->after('resume_file');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('apply_jobs')) {
            return;
        }

        Schema::table('apply_jobs', function (Blueprint $table) {
            if (Schema::hasColumn('apply_jobs', 'career_opening_id')) {
                $table->dropConstrainedForeignId('career_opening_id');
            }

            $columns = [
                'user_id',
                'ip',
                'job_post_id',
                'phone',
                'alternative_phone',
                'gender',
                'date_of_birth',
                'father_name',
                'mother_name',
                'national_id',
                'city',
                'state',
                'country',
                'postcode',
                'job_id',
                'expected_salary',
                'experience_years',
                'current_position',
                'current_company',
                'notice_period',
                'linkedin_url',
                'portfolio_url',
                'cover_letter',
                'skills',
                'education_details',
                'experience_details',
                'references',
                'photo',
                'resume_file',
                'additional_file',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('apply_jobs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
