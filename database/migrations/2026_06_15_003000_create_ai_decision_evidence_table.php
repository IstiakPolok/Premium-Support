<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ai_decision_evidence')) {
            Schema::create('ai_decision_evidence', function (Blueprint $table): void {
                $table->id();
                $table->string('decision_key');
                $table->string('decision_title');
                $table->string('status')->default('In Review');
                $table->string('owner')->nullable();
                $table->date('follow_up_date')->nullable();
                $table->text('evidence_note');
                $table->text('next_step')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index(['decision_key', 'created_at']);
                $table->index(['status', 'follow_up_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_decision_evidence');
    }
};
