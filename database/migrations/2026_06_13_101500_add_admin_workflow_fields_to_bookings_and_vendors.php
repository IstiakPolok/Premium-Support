<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('service_bookings', 'pipeline_stage')) {
                $table->string('pipeline_stage')->nullable()->after('status')->index();
            }
            if (!Schema::hasColumn('service_bookings', 'assigned_staff_id')) {
                $table->unsignedBigInteger('assigned_staff_id')->nullable()->after('pipeline_stage')->index();
            }
            if (!Schema::hasColumn('service_bookings', 'follow_up_date')) {
                $table->timestamp('follow_up_date')->nullable()->after('assigned_staff_id')->index();
            }
            if (!Schema::hasColumn('service_bookings', 'internal_notes')) {
                $table->text('internal_notes')->nullable()->after('follow_up_date');
            }
            if (!Schema::hasColumn('service_bookings', 'validation_score')) {
                $table->unsignedTinyInteger('validation_score')->nullable()->after('internal_notes');
            }
            if (!Schema::hasColumn('service_bookings', 'validation_flags')) {
                $table->json('validation_flags')->nullable()->after('validation_score');
            }
            if (!Schema::hasColumn('service_bookings', 'activity_history')) {
                $table->json('activity_history')->nullable()->after('validation_flags');
            }
            if (!Schema::hasColumn('service_bookings', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('activity_history');
            }
        });

        Schema::table('vendor_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_registrations', 'assigned_reviewer_id')) {
                $table->unsignedBigInteger('assigned_reviewer_id')->nullable()->after('status')->index();
            }
            if (!Schema::hasColumn('vendor_registrations', 'follow_up_date')) {
                $table->timestamp('follow_up_date')->nullable()->after('assigned_reviewer_id')->index();
            }
            if (!Schema::hasColumn('vendor_registrations', 'internal_notes')) {
                $table->text('internal_notes')->nullable()->after('follow_up_date');
            }
            if (!Schema::hasColumn('vendor_registrations', 'supplier_score')) {
                $table->unsignedTinyInteger('supplier_score')->nullable()->after('internal_notes');
            }
            if (!Schema::hasColumn('vendor_registrations', 'review_checklist')) {
                $table->json('review_checklist')->nullable()->after('supplier_score');
            }
            if (!Schema::hasColumn('vendor_registrations', 'validation_score')) {
                $table->unsignedTinyInteger('validation_score')->nullable()->after('review_checklist');
            }
            if (!Schema::hasColumn('vendor_registrations', 'validation_flags')) {
                $table->json('validation_flags')->nullable()->after('validation_score');
            }
            if (!Schema::hasColumn('vendor_registrations', 'activity_history')) {
                $table->json('activity_history')->nullable()->after('validation_flags');
            }
            if (!Schema::hasColumn('vendor_registrations', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('activity_history');
            }
        });
    }

    public function down(): void
    {
        Schema::table('service_bookings', function (Blueprint $table) {
            foreach ([
                'pipeline_stage',
                'assigned_staff_id',
                'follow_up_date',
                'internal_notes',
                'validation_score',
                'validation_flags',
                'activity_history',
                'reviewed_at',
            ] as $column) {
                if (Schema::hasColumn('service_bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('vendor_registrations', function (Blueprint $table) {
            foreach ([
                'assigned_reviewer_id',
                'follow_up_date',
                'internal_notes',
                'supplier_score',
                'review_checklist',
                'validation_score',
                'validation_flags',
                'activity_history',
                'reviewed_at',
            ] as $column) {
                if (Schema::hasColumn('vendor_registrations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
