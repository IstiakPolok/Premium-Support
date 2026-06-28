<?php

use App\Models\Lead;
use App\Support\LeadQualityClassifier;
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
            if (!Schema::hasColumn('leads', 'quality_score')) {
                $table->unsignedTinyInteger('quality_score')->default(0)->after('lead_score')->index();
            }
        });

        if (Schema::hasColumn('leads', 'review_bucket')) {
            Lead::query()->orderBy('id')->chunkById(200, function ($leads) {
                $classifier = app(LeadQualityClassifier::class);

                foreach ($leads as $lead) {
                    $lead->fill($classifier->enrich($lead->getAttributes(), $lead));
                    $lead->saveQuietly();
                }
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('leads') || !Schema::hasColumn('leads', 'quality_score')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('quality_score');
        });
    }
};
