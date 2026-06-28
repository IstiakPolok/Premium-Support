<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'scheduled_publish_at')) {
                $table->timestamp('scheduled_publish_at')->nullable()->after('status');
            }

            if (!Schema::hasColumn('blogs', 'schedule_status')) {
                $table->string('schedule_status', 40)->nullable()->after('scheduled_publish_at');
            }

            if (!Schema::hasColumn('blogs', 'schedule_note')) {
                $table->text('schedule_note')->nullable()->after('schedule_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            foreach (['schedule_note', 'schedule_status', 'scheduled_publish_at'] as $column) {
                if (Schema::hasColumn('blogs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
