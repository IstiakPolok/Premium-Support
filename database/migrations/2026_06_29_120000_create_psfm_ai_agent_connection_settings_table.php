<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psfm_ai_agent_connection_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('channel')->unique();
            $table->boolean('enabled')->default(false);
            $table->string('mode')->default('manual_draft');
            $table->string('display_name')->nullable();
            $table->string('destination')->nullable();
            $table->string('reply_to')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('updated_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psfm_ai_agent_connection_settings');
    }
};
