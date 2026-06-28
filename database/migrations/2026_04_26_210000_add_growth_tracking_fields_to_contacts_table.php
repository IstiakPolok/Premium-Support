<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'inquiry_category')) {
                $table->string('inquiry_category')->nullable()->after('reason');
            }

            if (!Schema::hasColumn('contacts', 'source_page')) {
                $table->string('source_page')->nullable()->after('inquiry_category');
            }

            if (!Schema::hasColumn('contacts', 'service_slug')) {
                $table->string('service_slug')->nullable()->after('source_page');
            }

            if (!Schema::hasColumn('contacts', 'spam_status')) {
                $table->string('spam_status')->default('clean')->after('service_slug');
            }

            if (!Schema::hasColumn('contacts', 'submitted_context')) {
                $table->json('submitted_context')->nullable()->after('spam_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            foreach (['submitted_context', 'spam_status', 'service_slug', 'source_page', 'inquiry_category'] as $column) {
                if (Schema::hasColumn('contacts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
