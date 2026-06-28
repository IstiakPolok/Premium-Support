<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ai_approval_histories')) {
            Schema::create('ai_approval_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ai_approval_item_id')->constrained('ai_approval_items')->cascadeOnDelete();
                $table->string('item_key');
                $table->string('initiative');
                $table->string('previous_status')->nullable();
                $table->string('new_status');
                $table->date('scheduled_for')->nullable();
                $table->text('management_note')->nullable();
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->timestamp('changed_at')->nullable();
                $table->timestamps();

                $table->index(['item_key', 'changed_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_approval_histories');
    }
};
