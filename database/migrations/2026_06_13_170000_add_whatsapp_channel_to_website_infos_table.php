<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('website_infos')) {
            return;
        }

        if (!Schema::hasColumn('website_infos', 'whatsapp_channel')) {
            Schema::table('website_infos', function (Blueprint $table): void {
                $table->string('whatsapp_channel')->nullable()->after('youtube');
            });
        }

        DB::table('website_infos')
            ->where(function ($query): void {
                $query->whereNull('whatsapp_channel')
                    ->orWhere('whatsapp_channel', '');
            })
            ->update([
                'whatsapp_channel' => 'https://whatsapp.com/channel/0029Vatgm4G96H4Ybl9BEW2w',
            ]);
    }

    public function down(): void
    {
        if (Schema::hasTable('website_infos') && Schema::hasColumn('website_infos', 'whatsapp_channel')) {
            Schema::table('website_infos', function (Blueprint $table): void {
                $table->dropColumn('whatsapp_channel');
            });
        }
    }
};
