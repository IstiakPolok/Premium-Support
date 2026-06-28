<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'priority')) {
                $table->string('priority')->default('Medium')->after('security_status')->index();
            }

            if (!Schema::hasColumn('leads', 'review_bucket')) {
                $table->string('review_bucket')->default('client')->after('priority')->index();
            }

            if (!Schema::hasColumn('leads', 'duplicate_of_lead_id')) {
                $table->foreignId('duplicate_of_lead_id')->nullable()->after('review_bucket')->constrained('leads')->nullOnDelete();
            }

            if (!Schema::hasColumn('leads', 'duplicate_key')) {
                $table->string('duplicate_key')->nullable()->after('duplicate_of_lead_id')->index();
            }

            if (!Schema::hasColumn('leads', 'normalized_phone')) {
                $table->string('normalized_phone')->nullable()->after('duplicate_key')->index();
            }

            if (!Schema::hasColumn('leads', 'normalized_email')) {
                $table->string('normalized_email')->nullable()->after('normalized_phone')->index();
            }

            if (!Schema::hasColumn('leads', 'phone_valid')) {
                $table->boolean('phone_valid')->nullable()->after('normalized_email')->index();
            }

            if (!Schema::hasColumn('leads', 'email_valid')) {
                $table->boolean('email_valid')->nullable()->after('phone_valid')->index();
            }

            if (!Schema::hasColumn('leads', 'classification_reasons')) {
                $table->json('classification_reasons')->nullable()->after('email_valid');
            }

            if (!Schema::hasColumn('leads', 'classified_at')) {
                $table->timestamp('classified_at')->nullable()->after('classification_reasons')->index();
            }

            if (!Schema::hasColumn('leads', 'last_action_at')) {
                $table->timestamp('last_action_at')->nullable()->after('classified_at')->index();
            }

            if (!Schema::hasColumn('leads', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'duplicate_of_lead_id')) {
                $table->dropConstrainedForeignId('duplicate_of_lead_id');
            }

            foreach ([
                'deleted_at',
                'last_action_at',
                'classified_at',
                'classification_reasons',
                'email_valid',
                'phone_valid',
                'normalized_email',
                'normalized_phone',
                'duplicate_key',
                'review_bucket',
                'priority',
            ] as $column) {
                if (Schema::hasColumn('leads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
