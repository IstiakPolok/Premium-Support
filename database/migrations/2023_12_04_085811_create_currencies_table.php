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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('currency_name')->nullable();
            $table->string('currency_icon')->nullable();
            $table->string('currency_position')->nullable();
            $table->string('currency_status')->nullable();
            $table->timestamps();
        });

        DB::table('currencies')->insert([
            [
                'id' => 1,
                'currency_name' => "Doller",
                'currency_icon' => "$",
                'currency_position' => "Left",
                'currency_status' => 1,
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
        Schema::dropIfExists('currencies');
    }
};
