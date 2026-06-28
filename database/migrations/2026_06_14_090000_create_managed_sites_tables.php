<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('managed_sites')) {
            Schema::create('managed_sites', function (Blueprint $table): void {
                $table->id();
                $table->string('label');
                $table->string('domain')->unique();
                $table->string('site_type')->default('corporate');
                $table->string('canonical_url');
                $table->string('sitemap_url')->nullable();
                $table->string('robots_url')->nullable();
                $table->string('ga4_id')->nullable();
                $table->string('gtm_id')->nullable();
                $table->string('search_console_note')->nullable();
                $table->string('status')->default('active');
                $table->unsignedInteger('sort_order')->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('managed_site_checks')) {
            Schema::create('managed_site_checks', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('managed_site_id')->constrained('managed_sites')->cascadeOnDelete();
                $table->unsignedSmallInteger('http_status')->nullable();
                $table->unsignedInteger('response_time_ms')->nullable();
                $table->boolean('homepage_ok')->default(false);
                $table->unsignedSmallInteger('robots_status')->nullable();
                $table->boolean('robots_ok')->default(false);
                $table->unsignedSmallInteger('sitemap_status')->nullable();
                $table->boolean('sitemap_ok')->default(false);
                $table->string('detected_ga4_id')->nullable();
                $table->string('detected_gtm_id')->nullable();
                $table->string('canonical_detected')->nullable();
                $table->timestamp('checked_at')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $sites = [
            [
                'label' => 'PSFM Saudi Corporate',
                'domain' => 'premium-sa.com',
                'site_type' => 'Laravel corporate site',
                'canonical_url' => 'https://www.premium-sa.com/',
                'sitemap_url' => 'https://www.premium-sa.com/sitemap.xml',
                'robots_url' => 'https://www.premium-sa.com/robots.txt',
                'ga4_id' => 'G-RK6LWFZMD1',
                'gtm_id' => 'GTM-MS6TGLWB',
                'search_console_note' => 'Domain and https://www URL-prefix property',
                'sort_order' => 10,
                'notes' => 'Primary PSFM Saudi corporate Laravel website.',
            ],
            [
                'label' => 'PSFM Saudi On-Demand',
                'domain' => 'psfm-sa.com',
                'site_type' => 'Standalone on-demand site',
                'canonical_url' => 'https://www.psfm-sa.com/',
                'sitemap_url' => 'https://www.psfm-sa.com/sitemap.xml',
                'robots_url' => 'https://www.psfm-sa.com/robots.txt',
                'ga4_id' => 'G-8QKVHKH1J5',
                'gtm_id' => null,
                'search_console_note' => 'Direct GA4 fallback while GTM false-positive review remains open',
                'sort_order' => 20,
                'notes' => 'External standalone PSFM Saudi on-demand website. Do not deploy from Laravel.',
            ],
            [
                'label' => 'PSFM Bangladesh',
                'domain' => 'psfmbd.com',
                'site_type' => 'Bangladesh recruitment site',
                'canonical_url' => 'https://www.psfmbd.com/',
                'sitemap_url' => 'https://www.psfmbd.com/sitemap.xml',
                'robots_url' => 'https://www.psfmbd.com/robots.txt',
                'ga4_id' => 'G-28K92FM3RZ',
                'gtm_id' => null,
                'search_console_note' => 'Domain and https://www URL-prefix property',
                'sort_order' => 30,
                'notes' => 'External Bangladesh website. Monitor only from premium admin.',
            ],
        ];

        foreach ($sites as $site) {
            DB::table('managed_sites')->updateOrInsert(
                ['domain' => $site['domain']],
                array_merge($site, ['status' => 'active', 'updated_at' => $now, 'created_at' => $now])
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('managed_site_checks');
        Schema::dropIfExists('managed_sites');
    }
};
