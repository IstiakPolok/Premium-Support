<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('copyright_monitor_results', function (Blueprint $table) {
            $table->id();
            $table->string('target_url');
            $table->string('source_url');
            $table->unsignedTinyInteger('similarity_score')->default(0);
            $table->string('risk_level', 40)->default('safe');
            $table->json('matched_content')->nullable();
            $table->json('matched_headings')->nullable();
            $table->text('matched_layout_notes')->nullable();
            $table->text('recommended_action')->nullable();
            $table->string('status', 40)->default('new');
            $table->json('scan_payload')->nullable();
            $table->timestamp('alert_sent_at')->nullable();
            $table->timestamps();

            $table->index(['risk_level', 'status']);
            $table->index('similarity_score');
            $table->unique(['target_url', 'source_url'], 'copyright_monitor_target_source_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copyright_monitor_results');
    }
};
