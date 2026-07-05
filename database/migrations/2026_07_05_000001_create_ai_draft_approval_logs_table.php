<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_draft_approval_logs')) {
            return;
        }

        Schema::create('ai_draft_approval_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('draft_type', 80)->index();
            $table->string('source_module', 120)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('status', 80)->default('draft')->index();
            $table->unsignedBigInteger('generated_by_admin_id')->nullable()->index();
            $table->unsignedBigInteger('reviewed_by_admin_id')->nullable();
            $table->unsignedBigInteger('approved_by_admin_id')->nullable();
            $table->unsignedBigInteger('sent_manually_by_admin_id')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('sent_manually_at')->nullable();
            $table->longText('draft_content')->nullable();
            $table->longText('approved_content')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['source_module', 'source_id']);
            $table->index(['draft_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_draft_approval_logs');
    }
};
