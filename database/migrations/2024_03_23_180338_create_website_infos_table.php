<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('website_infos', function (Blueprint $table) {
            $table->id();
            $table->string('view')->default(0);
            $table->string('website_name')->nullable();
            $table->string('welcome_message')->nullable();
            $table->string('image')->nullable();
            $table->string('address')->nullable();
            $table->string('language_switcher')->nullable();
            $table->string('wattsup_number')->nullable();
            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();
            $table->string('email')->nullable();
            $table->string('number')->nullable();

            # Exprience InFo
            $table->string('years_of_experience')->default(0)->nullable();
            $table->string('project_complete')->default(0)->nullable();
            $table->string('awards_won')->default(0)->nullable();
            $table->string('total_client')->default(0)->nullable();
            $table->string('happy_client')->default(0)->nullable();
            $table->string('total_themes')->default(0)->nullable();
            $table->string('total_complete_themes')->default(0)->nullable();
            $table->text('experience_description')->nullable();

            # social media
            $table->string('facebook')->nullable();
            $table->string('messenger')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkdin')->nullable();
            $table->string('radit')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('pintarest')->nullable();
            $table->string('tumblr')->nullable();
            $table->string('ok_ru')->nullable();
            $table->string('dribbble')->nullable();
            $table->string('fiverr')->nullable();
            $table->string('upwork')->nullable();
            $table->string('freelancer')->nullable();
            $table->string('peopleperhour')->nullable();
            $table->string('youtube')->nullable();
            $table->text('sort_descroption')->nullable();

            $table->timestamps();
        });

        DB::table('website_infos')->insert([
            [
                'id' => 1,
                'image' => 1,
                'address' => "ICT Tower (14 Floor), Co-Working Space Agargaon, Dhaka-1207 1207 Dhaka, Dhaka Division, Bangladesh 1207",
                'website_name' => "Premium Support Facility Management Ltd",
                'welcome_message' => "We provide innovative digital solutions, from web development to AI and blockchain. With over 100k clients worldwide, we’re here to help your business thrive. Let’s collaborate and take your digital presence to the next level!",
                'email' => "info@premium-sa.com",
                'number' => "+8801772413272",
                'wattsup_number' => "+8801772413272",
                'sort_descroption' => "Premium Support Facility Management Ltd provides facility management, manpower supply, maintenance, and operational support services across Saudi Arabia.",
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_infos');
    }
};

