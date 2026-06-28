<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'portal_type')) {
                $table->string('portal_type', 40)->default('customer')->after('status')->index();
            }

            if (!Schema::hasColumn('users', 'psfm_employee_id')) {
                $table->unsignedBigInteger('psfm_employee_id')->nullable()->after('portal_type')->index();
            }

            if (!Schema::hasColumn('users', 'psfm_erp_client_id')) {
                $table->unsignedBigInteger('psfm_erp_client_id')->nullable()->after('psfm_employee_id')->index();
            }

            if (!Schema::hasColumn('users', 'psfm_vendor_id')) {
                $table->unsignedBigInteger('psfm_vendor_id')->nullable()->after('psfm_erp_client_id')->index();
            }

            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department')->nullable()->after('psfm_vendor_id');
            }

            if (!Schema::hasColumn('users', 'designation')) {
                $table->string('designation')->nullable()->after('department');
            }

            if (!Schema::hasColumn('users', 'company_name')) {
                $table->string('company_name')->nullable()->after('designation');
            }

            if (!Schema::hasColumn('users', 'preferred_locale')) {
                $table->string('preferred_locale', 5)->default('en')->after('company_name');
            }

            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('preferred_locale');
            }

            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['portal_type', 'psfm_employee_id', 'psfm_erp_client_id', 'psfm_vendor_id', 'department', 'designation', 'company_name', 'preferred_locale', 'last_login_at', 'deleted_at'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
