<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('page_sections') && !Schema::hasColumn('page_sections', 'settings_json')) {
            Schema::table('page_sections', function (Blueprint $table) {
                $table->json('settings_json')->nullable()->after('items_json');
            });
        }

        if (Schema::hasTable('page_section_items')) {
            return;
        }

        Schema::create('page_section_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_section_id')->constrained('page_sections')->cascadeOnDelete();
            $table->string('item_key', 120)->nullable();
            $table->string('source_type', 40)->nullable()->index();
            $table->string('source_slug', 180)->nullable()->index();
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->string('subtitle_ar')->nullable();
            $table->string('tag_en')->nullable();
            $table->string('tag_ar')->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->string('cta_label_en')->nullable();
            $table->string('cta_label_ar')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('image')->nullable();
            $table->string('icon', 120)->nullable();
            $table->json('metadata_json')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedTinyInteger('status')->default(1);
            $table->timestamps();

            $table->index(['page_section_id', 'status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_section_items');

        if (Schema::hasTable('page_sections') && Schema::hasColumn('page_sections', 'settings_json')) {
            Schema::table('page_sections', function (Blueprint $table) {
                $table->dropColumn('settings_json');
            });
        }
    }
};
