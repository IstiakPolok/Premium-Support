<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Logo;
use App\Models\ProgrammaticSeoPage;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use App\Models\WebsiteInfo;
use App\Services\PsfmAutoFaqGenerator;
use App\Services\SeoBlogDraftGenerator;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Tests\TestCase;

class SeoAutomationBilingualTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(array $permissions = ['*']): Admin
    {
        return new Admin([
            'id' => 1101,
            'type' => 'custom',
            'permissions' => $permissions,
        ]);
    }

    private function typedAdmin(string $type, array $permissions = ['*']): Admin
    {
        return new Admin([
            'id' => 1102,
            'type' => $type,
            'permissions' => $permissions,
        ]);
    }

    private function ensureFrontendDefaults(): void
    {
        if (!Logo::query()->exists()) {
            Logo::create([
                'favicon' => 'favicon.png',
                'frontlogo' => 'frontlogo.png',
                'backlogo' => 'backlogo.png',
            ]);
        }

        if (!WebsiteInfo::query()->exists()) {
            WebsiteInfo::create([
                'website_name' => 'Premium Support Facility Management Ltd',
                'email' => 'info@premium-sa.com',
                'number' => '+966126969308',
                'wattsup_number' => '+966510502530',
            ]);
        }
    }

    public function test_arabic_only_topic_can_be_queued_without_english_title(): void
    {
        $suffix = Str::lower(Str::random(8));

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Seo_Automation_Topics_Store'), [
                'language_mode' => SeoAutomationSetting::LANGUAGE_ARABIC,
                'title_ar' => "خدمات إدارة المرافق في جدة {$suffix}",
                'focus_keyword_ar' => 'إدارة المرافق في جدة',
                'secondary_keywords_ar' => 'شركة إدارة مرافق في جدة، صيانة مباني في السعودية',
                'target_city' => 'Jeddah',
                'category_ar' => 'إدارة المرافق',
            ])
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $topic = SeoTopicQueue::where('title_ar', "خدمات إدارة المرافق في جدة {$suffix}")->first();

        $this->assertNotNull($topic);
        $this->assertSame(SeoAutomationSetting::LANGUAGE_ARABIC, $topic->language_mode);
        $this->assertStringStartsWith('Arabic SEO Draft -', $topic->title);
        $this->assertNotEmpty($topic->slug);
        $this->assertNotEmpty($topic->slug_ar);
    }

    public function test_manual_bilingual_generation_populates_english_and_arabic_draft_fields(): void
    {
        $suffix = Str::lower(Str::random(8));
        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
        ]);

        $topic = SeoTopicQueue::create([
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
            'title' => "Facility management buyer guide {$suffix}",
            'slug' => "facility-management-buyer-guide-{$suffix}",
            'title_ar' => "دليل اختيار إدارة المرافق {$suffix}",
            'focus_keyword' => 'facility management company in Saudi Arabia',
            'focus_keyword_ar' => 'شركة إدارة مرافق في السعودية',
            'secondary_keywords' => 'building maintenance KSA, facility support services Jeddah',
            'secondary_keywords_ar' => 'صيانة مباني في السعودية، خدمات مرافق في جدة',
            'target_city' => 'Jeddah',
            'target_service_slug' => 'facilities-management',
            'category' => 'Facility Management',
            'category_ar' => 'إدارة المرافق',
            'status' => 'queued',
            'source' => 'test',
        ]);

        $result = app(SeoBlogDraftGenerator::class)->generate($topic, manual: true);
        $blog = Blog::find($result['context']['blog_id'] ?? null);

        $this->assertSame('generated', $result['status']);
        $this->assertNotNull($blog);
        $this->assertSame(0, (int) $blog->status);
        $this->assertSame('noindex,follow', $blog->meta_robots);
        $this->assertSame(SeoAutomationSetting::LANGUAGE_BOTH, $blog->language_mode);
        $this->assertNotEmpty($blog->slug);
        $this->assertNotEmpty($blog->slug_ar);
        $this->assertNotEmpty($blog->h1);
        $this->assertNotEmpty($blog->h1_ar);
        $this->assertNotEmpty($blog->meta_title);
        $this->assertNotEmpty($blog->meta_title_ar);
        $this->assertNotEmpty($blog->canonical_url);
        $this->assertNotEmpty($blog->canonical_url_ar);
        $this->assertGreaterThan(0, (int) $blog->seo_score_en);
        $this->assertGreaterThan(0, (int) $blog->seo_score_ar);
    }

    public function test_generator_blocks_auto_publish_setting_and_keeps_generated_blog_noindex(): void
    {
        $suffix = Str::lower(Str::random(8));
        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => true,
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $topic = SeoTopicQueue::create([
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
            'title' => "Review first facility draft {$suffix}",
            'slug' => "review-first-facility-draft-{$suffix}",
            'focus_keyword' => 'facility management company in Saudi Arabia',
            'secondary_keywords' => 'facility maintenance Saudi Arabia, PSFM',
            'target_city' => 'Jeddah',
            'target_service_slug' => 'facilities-management',
            'category' => 'Facility Management',
            'status' => 'queued',
            'source' => 'test',
        ]);

        $result = app(SeoBlogDraftGenerator::class)->generate($topic, manual: false);
        $blog = Blog::find($result['context']['blog_id'] ?? null);

        $this->assertSame('generated', $result['status']);
        $this->assertNotNull($blog);
        $this->assertSame(0, (int) $blog->status);
        $this->assertSame('noindex,follow', $blog->meta_robots);
        $this->assertStringContainsString('Auto-publish was blocked', (string) $topic->fresh()->notes);
    }

    public function test_locale_exposure_rules_prevent_fallback_english_sitemap_urls_for_arabic_only_records(): void
    {
        $blog = Blog::make([
            'language_mode' => SeoAutomationSetting::LANGUAGE_ARABIC,
            'title' => 'Internal Arabic SEO Draft',
            'slug' => 'internal-arabic-seo-draft',
            'title_ar' => 'مسودة عربية لخدمات PSFM',
            'slug_ar' => 'مسودة-عربية-لخدمات-psfm',
            'meta_title_ar' => 'مسودة عربية لخدمات PSFM | السعودية',
        ]);
        $page = ProgrammaticSeoPage::make([
            'language_mode' => SeoAutomationSetting::LANGUAGE_ARABIC,
            'url_path' => '/locations/internal/fallback',
            'url_path_ar' => '/locations/جدة/إدارة-المرافق',
            'seo_title_ar' => 'إدارة المرافق في جدة | PSFM السعودية',
            'h1_ar' => 'إدارة المرافق في جدة',
            'intro_content_ar' => 'محتوى عربي مخصص لإدارة المرافق في جدة.',
        ]);

        $this->assertFalse($blog->shouldExposeLocale('en'));
        $this->assertTrue($blog->shouldExposeLocale('ar'));
        $this->assertFalse($page->shouldExposeLocale('en'));
        $this->assertTrue($page->shouldExposeLocale('ar'));
    }

    public function test_arabic_blog_slug_renders_rtl_canonical_and_hreflang(): void
    {
        $this->ensureFrontendDefaults();
        $suffix = Str::lower(Str::random(8));
        $blog = Blog::create([
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
            'title' => "Bilingual PSFM test {$suffix}",
            'slug' => "bilingual-psfm-test-{$suffix}",
            'title_ar' => "اختبار ثنائي اللغة {$suffix}",
            'slug_ar' => "اختبار-ثنائي-اللغة-{$suffix}",
            'h1' => "Bilingual PSFM test {$suffix}",
            'h1_ar' => "اختبار ثنائي اللغة {$suffix}",
            'description' => '<p>English PSFM bilingual draft content for Saudi facility management.</p>',
            'description_ar' => '<p>محتوى عربي لاختبار صفحة PSFM ثنائية اللغة لخدمات إدارة المرافق في السعودية.</p>',
            'sort_description' => 'English summary for bilingual SEO testing.',
            'sort_description_ar' => 'ملخص عربي لاختبار SEO ثنائي اللغة.',
            'meta_title' => "Bilingual PSFM test {$suffix} | PSFM",
            'meta_title_ar' => "اختبار ثنائي اللغة {$suffix} | PSFM السعودية",
            'meta_description' => 'English meta description for PSFM bilingual SEO testing in Saudi Arabia.',
            'meta_description_ar' => 'وصف عربي لاختبار SEO ثنائي اللغة لخدمات PSFM في السعودية.',
            'meta_keywords' => 'facility management Saudi Arabia, PSFM',
            'meta_keywords_ar' => 'إدارة مرافق السعودية، PSFM',
            'canonical_url' => route('frontend_Blog_Single', "bilingual-psfm-test-{$suffix}"),
            'canonical_url_ar' => route('frontend_Blog_Single', "اختبار-ثنائي-اللغة-{$suffix}"),
            'image' => 'default.png',
            'status' => 1,
            'meta_robots' => 'index,follow',
            'seo_score_en' => 80,
            'seo_score_ar' => 82,
        ]);

        $this
            ->get(route('frontend_Blog_Single', $blog->slug_ar))
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('<link rel="canonical" href="' . e($blog->canonical_url_ar) . '"', false)
            ->assertSee('hreflang="en-SA"', false)
            ->assertSee('hreflang="ar-SA"', false)
            ->assertSee('hreflang="x-default"', false)
            ->assertSee($blog->title_ar, false);
    }

    public function test_admin_can_reload_safe_seed_topic_queue_when_empty(): void
    {
        SeoTopicQueue::query()->delete();

        $this->assertSame(0, SeoTopicQueue::where('status', 'queued')->count());

        $this
            ->actingAs($this->admin(['website_settings.manage']), 'admin')
            ->post(route('backend_Seo_Automation_Topics_Reload'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $this->assertGreaterThan(0, SeoTopicQueue::where('status', 'queued')->count());
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'reload_topic_queue',
            'status' => 'completed',
        ]);
    }

    public function test_generate_draft_now_remains_available_when_topic_queue_is_empty(): void
    {
        SeoTopicQueue::query()->delete();

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->get(route('backend_Seo_Automation_Index'))
            ->assertOk()
            ->assertSee('Generate Draft Now')
            ->assertSee('Daily Draft Automation Readiness')
            ->assertSee('Daily Draft Production Proof')
            ->assertSee('Management proof view for daily generated blog drafts')
            ->assertSee('Production summary')
            ->assertSee('Latest generated draft')
            ->assertSee('Topic and intent fit')
            ->assertSee('Claim and location safety')
            ->assertSee('Technical SEO protection')
            ->assertSee('Conversion readiness')
            ->assertSee('Daily draft production proof is read-only')
            ->assertSee('Daily Draft Scheduler Health')
            ->assertSee('Operational proof for automatic SEO draft generation')
            ->assertSee('php artisan seo:generate-daily-blog')
            ->assertSee('php artisan schedule:run')
            ->assertSee('Server cron required')
            ->assertSee('DreamHost Cron Setup Pack')
            ->assertSee('Record Cron Proof Check')
            ->assertSee('/home/dh_8hnbj2/premium-sa.com')
            ->assertSee('cd /home/dh_8hnbj2/premium-sa.com &amp;&amp; php artisan schedule:run', false)
            ->assertSee('php artisan seo:generate-daily-blog --force')
            ->assertSee('proof check records internal readiness evidence only')
            ->assertSee('Check this panel within 30 hours')
            ->assertSee('Scheduled drafts remain unpublished/noindex')
            ->assertSee('Manager view for scheduled blog drafts')
            ->assertSee('Enable Daily Review Drafts')
            ->assertSee('Generate Review Draft')
            ->assertSee('This readiness panel does not publish blogs')
            ->assertSee('SEO Automation Quality Scorecard')
            ->assertSee('Quality Score')
            ->assertSee('Protected SEO structure')
            ->assertSee('Programmatic Readiness Scorecard')
            ->assertSee('Publishing Guardrail')
            ->assertSee('Next Safe Actions')
            ->assertSee('AI Asset Approval Kanban')
            ->assertSee('Draft Intake')
            ->assertSee('Authority Review')
            ->assertSee('Human approval required')
            ->assertSee('AI Asset Pipeline')
            ->assertSee('Backlink Authority Review Queue')
            ->assertSee('No auto backlinks')
            ->assertSee('does not create backlinks')
            ->assertSee('Smart Connector Recommendations')
            ->assertSee('will restore the approved PSFM topic queue automatically')
            ->assertDontSee('<button class="btn btn-primary" type="submit" disabled', false);

        $this->assertSame('seo_automation.generate', AdminPermissions::routePermission('backend_Seo_Automation_Generate_Now'));
        $this->assertSame('seo_automation.manage', AdminPermissions::routePermission('backend_Seo_Automation_Enable_Daily_Drafts'));
        $this->assertSame('seo_automation.manage', AdminPermissions::routePermission('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check'));
    }

    public function test_admin_can_record_daily_draft_cron_proof_without_generating_draft(): void
    {
        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => false,
            'default_generation_time' => '09:00',
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $draftCountBefore = Blog::where('is_generated_draft', true)->count();

        $this
            ->actingAs($this->admin(['seo_automation.manage']), 'admin')
            ->post(route('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check'))
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHasNoErrors();

        $this->assertSame($draftCountBefore, Blog::where('is_generated_draft', true)->count());
        $proofLog = SeoGenerationLog::where('action', 'daily_draft_cron_proof_check')->latest('id')->first();

        $this->assertNotNull($proofLog);
        $this->assertContains($proofLog->status, ['completed', 'review_required']);
        $this->assertStringContainsString('Daily draft cron proof check recorded', $proofLog->message);
    }

    public function test_generate_draft_now_auto_restores_empty_queue_and_creates_safe_draft(): void
    {
        SeoTopicQueue::query()->delete();
        Blog::where('title', 'Facility Management Company in Saudi Arabia: What Businesses Should Look For')->delete();

        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $response = $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Generate_Now'))
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHas('success_message')
            ->assertSessionHas('seo_action_diagnostic');

        $diagnostic = $response->baseResponse->getSession()->get('seo_action_diagnostic');

        $this->assertSame('generated', $diagnostic['status'] ?? null);
        $this->assertSame('Review draft created', $diagnostic['headline'] ?? null);
        $this->assertStringContainsString('Review-first only', (string) ($diagnostic['guardrail'] ?? ''));

        $draft = Blog::where('is_generated_draft', true)->latest('id')->first();

        $this->assertNotNull($draft);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame('noindex,follow', $draft->meta_robots);
        $this->assertNotEmpty($draft->canonical_url);
        $this->assertStringContainsString($draft->slug, $draft->canonical_url);
        $this->assertGreaterThan(0, SeoTopicQueue::where('source', 'seed')->count());
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'manual_generate',
            'status' => 'generated',
        ]);
    }

    public function test_generated_cleaning_draft_prefers_unused_relevant_blog_image(): void
    {
        $suffix = Str::lower(Str::random(8));
        $usedImage = 'psfm-office-desk-cleaning-saudi-businesses-202606.jpg';
        $unusedImage = 'psfm-office-glass-cleaning-saudi-arabia-202606.jpg';

        $this->assertFileExists(base_path("media/blog/{$usedImage}"));
        $this->assertFileExists(base_path("media/blog/{$unusedImage}"));

        Blog::create([
            'image' => $usedImage,
            'title' => "Existing PSFM cleaning media reference {$suffix}",
            'slug' => "existing-psfm-cleaning-media-reference-{$suffix}",
            'description' => 'Existing published cleaning media reference.',
            'status' => 1,
        ]);

        $topic = SeoTopicQueue::create([
            'title' => "Commercial Cleaning Planning for Saudi Offices {$suffix}",
            'slug' => "commercial-cleaning-planning-saudi-offices-{$suffix}",
            'focus_keyword' => 'commercial cleaning services Saudi Arabia',
            'secondary_keywords' => 'office cleaning, janitorial planning',
            'category' => 'Cleaning Services',
            'target_service_slug' => 'specialized-cleaning-services',
            'target_city' => 'Jeddah',
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
            'status' => 'queued',
            'source' => 'test',
        ]);

        $result = app(SeoBlogDraftGenerator::class)->generate($topic, manual: true);

        $this->assertSame('generated', $result['status'] ?? null);

        $draft = Blog::find($topic->fresh()->generated_blog_id);

        $this->assertNotNull($draft);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame($unusedImage, $draft->image);
        $this->assertSame($unusedImage, $draft->og_image);
        $this->assertSame($unusedImage, $draft->twitter_image);
    }

    public function test_generate_draft_now_is_not_blocked_for_full_admin_account(): void
    {
        SeoTopicQueue::query()->delete();

        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $this
            ->actingAs($this->typedAdmin('superadmin'), 'admin')
            ->post(route('backend_Seo_Automation_Generate_Now'))
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHas('success_message');

        $draft = Blog::where('is_generated_draft', true)->latest('id')->first();

        $this->assertNotNull($draft);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame('noindex,follow', $draft->meta_robots);
    }

    public function test_generate_draft_now_handles_exhausted_seed_queue_with_safe_fallback_topic(): void
    {
        SeoTopicQueue::query()->delete();
        $this->seed(\Database\Seeders\PsfmSeoAutomationSeeder::class);
        SeoTopicQueue::query()->update([
            'status' => 'generated',
            'generated_blog_id' => 999999,
            'used_at' => now(),
        ]);

        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Generate_Now'))
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHas('success_message');

        $fallbackTopic = SeoTopicQueue::where('source', 'approved-fallback')->latest('id')->first();
        $draft = Blog::where('is_generated_draft', true)->latest('id')->first();

        $this->assertNotNull($fallbackTopic);
        $this->assertSame('generated', $fallbackTopic->status);
        $this->assertNotNull($draft);
        $this->assertSame($fallbackTopic->generated_blog_id, $draft->id);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame('noindex,follow', $draft->meta_robots);
        $this->assertStringContainsString($draft->slug, $draft->canonical_url);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'restore_approved_topic_queue',
            'status' => 'completed',
        ]);
    }

    public function test_daily_draft_live_activation_pack_is_approval_gated(): void
    {
        $settings = SeoAutomationSetting::current();
        $settings->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'default_generation_time' => '09:00',
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->get(route('backend_Seo_Automation_Index'))
            ->assertOk()
            ->assertSee('Daily Draft Live Activation Approval Pack')
            ->assertSee('Management approval checklist for turning daily SEO draft automation into a verified live routine')
            ->assertSee('Super Admin / Management approval required')
            ->assertSee('Auto publish')
            ->assertSee('Must remain OFF')
            ->assertSee('cd /home/dh_8hnbj2/premium-sa.com &amp;&amp; php artisan schedule:run', false)
            ->assertSee('cd /home/dh_8hnbj2/premium-sa.com &amp;&amp; php artisan seo:generate-daily-blog --force', false)
            ->assertSee('Turn daily_generation_enabled OFF')
            ->assertSee('Latest generated blog has status 0 and meta_robots noindex,follow')
            ->assertSee('Live activation requires separate explicit approval');
    }

    public function test_auto_publish_setting_is_presented_as_blocked_by_review_first_guardrail(): void
    {
        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => true,
            'default_generation_time' => '07:00',
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.view']), 'admin')
            ->get(route('backend_Seo_Automation_Index'))
            ->assertOk()
            ->assertSee('Blocked')
            ->assertSee('Auto-publish is stored as requested, but the PSFM review-first guardrail blocks public publishing')
            ->assertSee('Auto-publish is stored as enabled, but generated posts remain blocked from public publishing by the review-first guardrail');

        $this
            ->actingAs($this->admin(['automation_center.view']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Auto-publish blocked');
    }

    public function test_admin_can_enable_review_first_daily_drafts_without_auto_publish(): void
    {
        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => true,
            'default_generation_time' => '10:30',
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage']), 'admin')
            ->post(route('backend_Seo_Automation_Enable_Daily_Drafts'), [
                'default_generation_time' => '09:15',
            ])
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHas('success_message');

        $settings = SeoAutomationSetting::current()->fresh();

        $this->assertTrue((bool) $settings->daily_generation_enabled);
        $this->assertFalse((bool) $settings->auto_publish_enabled);
        $this->assertSame('09:15', $settings->default_generation_time);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'daily_draft_mode_enabled',
            'status' => 'completed',
        ]);
        $this->assertSame('seo_automation.manage', AdminPermissions::routePermission('backend_Seo_Automation_Enable_Daily_Drafts'));
    }

    public function test_settings_update_forces_auto_publish_off_for_review_first_safety(): void
    {
        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'default_generation_time' => '10:30',
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage']), 'admin')
            ->post(route('backend_Seo_Automation_Settings'), [
                'daily_generation_enabled' => '1',
                'auto_publish_enabled' => '1',
                'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
                'default_generation_time' => '09:45',
                'target_country' => 'Saudi Arabia',
                'target_cities' => "Jeddah\nRiyadh",
                'target_services' => "Facility Management\nCleaning Services",
                'keyword_list' => "facility management company in Saudi Arabia\ncleaning company in Jeddah",
                'auto_optimization_scope' => 'arabic_safe_fields',
            ])
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $settings = SeoAutomationSetting::current()->fresh();

        $this->assertTrue((bool) $settings->daily_generation_enabled);
        $this->assertFalse((bool) $settings->auto_publish_enabled);
        $this->assertSame('09:45', $settings->default_generation_time);
    }

    public function test_generate_draft_now_skips_duplicate_topic_and_generates_next_available_draft(): void
    {
        SeoTopicQueue::query()->delete();
        $suffix = Str::lower(Str::random(8));

        Blog::create([
            'title' => "Existing queued duplicate {$suffix}",
            'slug' => "existing-queued-duplicate-{$suffix}",
            'sort_description' => 'Existing reviewed PSFM SEO article.',
            'description' => '<p>Existing reviewed article that should block the duplicate queued topic.</p>',
            'meta_title' => "Existing queued duplicate {$suffix} | PSFM",
            'meta_description' => 'Existing reviewed PSFM SEO article for duplicate queue guard testing.',
            'canonical_url' => url("/blog/existing-queued-duplicate-{$suffix}"),
            'image' => 'default.png',
            'status' => 1,
        ]);

        SeoTopicQueue::create([
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
            'title' => "Existing queued duplicate {$suffix}",
            'slug' => "existing-queued-duplicate-{$suffix}",
            'focus_keyword' => 'facility management company in Saudi Arabia',
            'target_city' => 'Jeddah',
            'target_service_slug' => 'facilities-management',
            'category' => 'Facility Management',
            'status' => 'queued',
            'source' => 'test',
        ]);

        $validTopic = SeoTopicQueue::create([
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
            'title' => "Valid PSFM draft topic {$suffix}",
            'slug' => "valid-psfm-draft-topic-{$suffix}",
            'focus_keyword' => 'facility management company in Jeddah',
            'target_city' => 'Jeddah',
            'target_service_slug' => 'facilities-management',
            'category' => 'Facility Management',
            'status' => 'queued',
            'source' => 'test',
        ]);

        SeoAutomationSetting::current()->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => false,
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Generate_Now'))
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHas('success_message');

        $validTopic->refresh();
        $draft = Blog::where('title', "Valid PSFM draft topic {$suffix}")->first();

        $this->assertSame('generated', $validTopic->status);
        $this->assertNotNull($draft);
        $this->assertSame(0, (int) $draft->status);
        $this->assertSame('noindex,follow', $draft->meta_robots);
        $this->assertStringContainsString($draft->slug, $draft->canonical_url);
    }

    public function test_generator_skips_duplicate_seo_slug_instead_of_creating_near_duplicate_draft(): void
    {
        $suffix = Str::lower(Str::random(8));
        $slug = "duplicate-seo-slug-{$suffix}";

        Blog::create([
            'title' => "Existing PSFM SEO article {$suffix}",
            'slug' => $slug,
            'sort_description' => 'Existing reviewed PSFM SEO article.',
            'description' => '<p>Existing reviewed article that should not receive a near-duplicate generated draft.</p>',
            'meta_title' => "Existing PSFM SEO article {$suffix} | PSFM",
            'meta_description' => 'Existing PSFM SEO article for duplicate guard testing.',
            'canonical_url' => url("/blog/{$slug}"),
            'image' => 'default.png',
            'status' => 1,
        ]);

        $topic = SeoTopicQueue::create([
            'language_mode' => SeoAutomationSetting::LANGUAGE_ENGLISH,
            'title' => "Different queued title for same slug {$suffix}",
            'slug' => $slug,
            'focus_keyword' => 'facility management company in Saudi Arabia',
            'target_city' => 'Jeddah',
            'target_service_slug' => 'facilities-management',
            'category' => 'Facility Management',
            'status' => 'queued',
        ]);

        $result = app(SeoBlogDraftGenerator::class)->generate($topic, true);
        $topic->refresh();

        $this->assertSame('skipped', $result['status']);
        $this->assertSame('skipped', $topic->status);
        $this->assertNull($topic->generated_blog_id);
        $this->assertSame(1, Blog::where('slug', $slug)->count());
        $this->assertFalse(Blog::where('slug', "{$slug}-2")->exists());
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'generate_daily_blog',
            'status' => 'skipped',
            'message' => 'Duplicate blog slug prevented.',
        ]);
    }

    public function test_auto_faq_generation_creates_bilingual_drafts_without_changing_active_faqs(): void
    {
        Config::set('psfm_ai.api_key', null);
        SeoAutomationSetting::current()->update([
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
            'target_services' => ['Facility Management'],
            'target_cities' => ['Jeddah'],
        ]);

        $activeFaq = Faq::create([
            'title' => 'Existing active PSFM FAQ',
            'slug' => 'existing-active-psfm-faq-' . Str::lower(Str::random(6)),
            'description' => '<p>This active public FAQ must remain unchanged.</p>',
            'meta_title' => 'Existing active PSFM FAQ | PSFM',
            'meta_description' => 'Protected active FAQ metadata.',
            'status' => 1,
        ]);
        $before = $this->faqProtectionPayload($activeFaq);

        $result = app(PsfmAutoFaqGenerator::class)->generate(1);
        $draft = Faq::where('is_generated_draft', true)->latest('id')->first();

        $this->assertSame('completed', $result['status']);
        $this->assertNotNull($draft);
        $this->assertSame(0, (int) $draft->status);
        $this->assertTrue((bool) $draft->is_generated_draft);
        $this->assertSame(SeoAutomationSetting::LANGUAGE_BOTH, $draft->language_mode);
        $this->assertNotEmpty($draft->title);
        $this->assertNotEmpty($draft->title_ar);
        $this->assertNotEmpty($draft->description);
        $this->assertNotEmpty($draft->description_ar);
        $this->assertNotEmpty($draft->duplicate_hash);
        $this->assertGreaterThan(0, (int) $draft->seo_score_en);
        $this->assertGreaterThan(0, (int) $draft->seo_score_ar);
        $this->assertSame($before, $this->faqProtectionPayload($activeFaq->fresh()));
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'auto_generate_faqs',
            'status' => 'completed',
        ]);

        $secondResult = app(PsfmAutoFaqGenerator::class)->generate(1);

        $this->assertSame(0, (int) ($secondResult['context']['created'] ?? -1));
        $this->assertGreaterThanOrEqual(1, (int) ($secondResult['context']['skipped_duplicates'] ?? 0));
    }

    private function faqProtectionPayload(Faq $faq): array
    {
        return [
            'title' => $faq->title,
            'slug' => $faq->slug,
            'description' => $faq->description,
            'meta_title' => $faq->meta_title,
            'meta_description' => $faq->meta_description,
            'status' => (int) $faq->status,
        ];
    }

    public function test_admin_can_run_arabic_seo_health_check_and_store_results(): void
    {
        $suffix = Str::lower(Str::random(8));

        Blog::create([
            'title' => "Arabic SEO gap check {$suffix}",
            'slug' => "arabic-seo-gap-check-{$suffix}",
            'sort_description' => 'English summary remains protected.',
            'description' => '<p>English body remains protected.</p>',
            'meta_title' => "Arabic SEO gap check {$suffix} | PSFM",
            'meta_description' => 'English meta description remains protected.',
            'image' => 'default.png',
            'status' => 1,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Arabic_Check'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $settings = SeoAutomationSetting::current()->fresh();

        $this->assertNotEmpty($settings->arabic_seo_health);
        $this->assertSame('issues_found', $settings->last_arabic_seo_audit_status);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'arabic_seo_audit',
        ]);
    }

    public function test_admin_can_run_english_seo_health_check_and_store_results(): void
    {
        $suffix = Str::lower(Str::random(8));

        Blog::create([
            'title' => "Short {$suffix}",
            'slug' => "english-seo-gap-check-{$suffix}",
            'sort_description' => 'Short summary.',
            'description' => '<p>English content remains read-only during audit.</p>',
            'meta_title' => "Short {$suffix}",
            'meta_description' => 'Short meta.',
            'image' => 'default.png',
            'status' => 1,
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_English_Check'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $settings = SeoAutomationSetting::current()->fresh();

        $this->assertNotEmpty($settings->english_seo_health);
        $this->assertSame('issues_found', $settings->last_english_seo_audit_status);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'english_seo_audit',
        ]);
    }

    public function test_english_seo_health_check_does_not_mutate_published_blog_fields(): void
    {
        $suffix = Str::lower(Str::random(8));
        $blog = Blog::create([
            'title' => "Protected English audit blog {$suffix}",
            'slug' => "protected-english-audit-blog-{$suffix}",
            'sort_description' => 'Protected English summary remains unchanged.',
            'description' => '<p>Protected English body remains unchanged during English SEO audit.</p>',
            'meta_title' => "Protected English audit blog {$suffix} | PSFM",
            'meta_description' => 'Protected English meta description for PSFM Saudi Arabia remains unchanged.',
            'canonical_url' => url("/blog/protected-english-audit-blog-{$suffix}"),
            'image' => 'default.png',
            'status' => 1,
        ]);

        $protectedFields = ['title', 'slug', 'sort_description', 'description', 'meta_title', 'meta_description', 'canonical_url'];
        $before = $blog->only($protectedFields);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_English_Check'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $blog->refresh();

        $this->assertSame($before, $blog->only($protectedFields));
    }

    public function test_admin_can_optimize_blank_english_blog_fields_without_changing_protected_seo_structure(): void
    {
        $suffix = Str::lower(Str::random(8));
        $blog = Blog::create([
            'title' => "Jeddah facility management guide {$suffix}",
            'slug' => "jeddah-facility-management-guide-{$suffix}",
            'sort_description' => null,
            'description' => '<p>PSFM helps commercial facilities review cleaning, manpower, maintenance, supervision, safety, and quotation requirements in Jeddah.</p>',
            'meta_title' => null,
            'meta_description' => null,
            'canonical_url' => url("/blog/jeddah-facility-management-guide-{$suffix}"),
            'image' => 'default.png',
            'status' => 1,
            'meta_robots' => 'index,follow',
        ]);
        $protected = $blog->only(['title', 'slug', 'description', 'canonical_url', 'status', 'meta_robots']);
        $protected['status'] = (string) $protected['status'];

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_English_Optimize'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $blog->refresh();

        $this->assertSame($protected, $blog->only(array_keys($protected)));
        $this->assertNotEmpty($blog->h1);
        $this->assertNotEmpty($blog->sort_description);
        $this->assertNotEmpty($blog->meta_title);
        $this->assertNotEmpty($blog->meta_description);
        $this->assertNotEmpty($blog->meta_keywords);
        $this->assertNotEmpty($blog->focus_keyword);
        $this->assertGreaterThan(0, (int) $blog->seo_score_en);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'english_auto_optimize',
            'status' => 'completed',
        ]);
    }

    public function test_safe_english_optimization_fills_programmatic_draft_copy_without_changing_url_or_indexing(): void
    {
        $suffix = Str::lower(Str::random(8));
        $page = ProgrammaticSeoPage::create([
            'city' => 'Jeddah',
            'service' => 'Cleaning Services',
            'slug' => "jeddah-cleaning-services-safe-{$suffix}",
            'url_path' => "/locations/jeddah/cleaning-services-safe-{$suffix}",
            'status' => 'draft',
            'index_status' => 'noindex,follow',
            'canonical_url' => url("/locations/jeddah/cleaning-services-safe-{$suffix}"),
        ]);
        $protected = $page->only(['slug', 'url_path', 'status', 'index_status', 'canonical_url']);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_English_Optimize'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $page->refresh();

        $this->assertSame($protected, $page->only(array_keys($protected)));
        $this->assertNotEmpty($page->seo_title);
        $this->assertNotEmpty($page->seo_title_en);
        $this->assertNotEmpty($page->meta_description);
        $this->assertNotEmpty($page->h1);
        $this->assertNotEmpty($page->intro_content);
        $this->assertNotEmpty($page->service_details);
        $this->assertNotEmpty($page->benefits);
        $this->assertNotEmpty($page->faqs);
        $this->assertGreaterThan(0, (int) $page->seo_score_en);
    }

    public function test_seo_automation_page_shows_safe_english_optimization_button_and_route_uses_generate_permission(): void
    {
        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->get(route('backend_Seo_Automation_Index'))
            ->assertOk()
            ->assertSee('Basic SEO Settings')
            ->assertSee(route('backend_Seo_Index'), false)
            ->assertSee('Optimize Safe English Fields')
            ->assertSee(route('backend_Seo_Automation_English_Optimize'), false);

        $this->assertSame('seo_automation.generate', AdminPermissions::routePermission('backend_Seo_Automation_English_Optimize'));
    }

    public function test_admin_can_generate_safe_programmatic_city_service_draft_set_without_publishing(): void
    {
        $prioritySlugs = [
            'jeddah-facility-management',
            'jeddah-cleaning-services',
            'jeddah-manpower-supply',
            'jeddah-achvac-maintenance',
            'jeddah-plumbing-services',
            'jeddah-electrical-services',
            'riyadh-facility-management',
            'dammam-manpower-supply',
        ];

        $priorityPairs = [
            ['Jeddah', 'Facility Management'],
            ['Jeddah', 'Cleaning Services'],
            ['Jeddah', 'Manpower Supply'],
            ['Jeddah', 'AC/HVAC Maintenance'],
            ['Jeddah', 'Plumbing Services'],
            ['Jeddah', 'Electrical Services'],
            ['Riyadh', 'Facility Management'],
            ['Dammam', 'Manpower Supply'],
        ];

        ProgrammaticSeoPage::where(function ($query) use ($prioritySlugs, $priorityPairs) {
            $query->whereIn('slug', $prioritySlugs)
                ->orWhereIn('slug_en', $prioritySlugs)
                ->orWhereIn('url_path', array_map(fn (string $slug) => '/locations/' . Str::before($slug, '-') . '/' . Str::after($slug, '-'), $prioritySlugs))
                ->orWhereIn('url_path_en', array_map(fn (string $slug) => '/locations/' . Str::before($slug, '-') . '/' . Str::after($slug, '-'), $prioritySlugs))
                ->orWhereIn('h1', [
                    'Facility Management in Jeddah',
                    'Cleaning Services in Jeddah',
                    'Manpower Supply in Jeddah',
                    'AC/HVAC Maintenance in Jeddah',
                    'Plumbing Services in Jeddah',
                    'Electrical Services in Jeddah',
                    'Facility Management in Riyadh',
                    'Manpower Supply in Dammam',
                ]);

            foreach ($priorityPairs as [$city, $service]) {
                $query->orWhere(fn ($pairQuery) => $pairQuery->where('city', $city)->where('service', $service));
            }
        })->delete();

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->get(route('backend_Seo_Automation_Index'))
            ->assertOk()
            ->assertSee('Generate City-Service Drafts')
            ->assertSee(route('backend_Seo_Automation_Programmatic_Drafts'), false)
            ->assertSee('Generate Safe Draft Set')
            ->assertSee('does not publish, rebuild sitemap, change canonicals, or overwrite existing pages')
            ->assertSee('Programmatic Publish Readiness')
            ->assertSee('Programmatic Readiness Scorecard')
            ->assertSee('Draft/noindex protection')
            ->assertSee('Arabic readiness')
            ->assertSee('Manual activation only')
            ->assertSee('Programmatic Launch Proof Board')
            ->assertSee('Draft inventory proof')
            ->assertSee('Noindex protection proof')
            ->assertSee('Bilingual content proof')
            ->assertSee('Canonical and route proof')
            ->assertSee('Launch proof is read-only')
            ->assertSee('Programmatic Launch Approval Note')
            ->assertSee('Copy Proof Note')
            ->assertSee('Programmatic City-Service Page Approval Evidence')
            ->assertSee('City-Service Approval Checklist')
            ->assertSee('Internal link map')
            ->assertSee('FAQ and schema alignment')
            ->assertSee('CTA and lead path')
            ->assertSee('Claim and location proof')
            ->assertSee('Do not create doorway-style pages')
            ->assertSee('Programmatic Internal Link &amp; CTA Map', false)
            ->assertSee('Suggested review map for recent draft city/service pages before any manual activation')
            ->assertSee('No draft city/service pages are available for internal link and CTA mapping yet')
            ->assertSee('This map is advisory only')
            ->assertSee('Programmatic Launch QA Matrix')
            ->assertSee('Final cross-functional review before any manual index, internal link, sitemap, or publication decision')
            ->assertSee('Content and search intent')
            ->assertSee('Arabic SEO readiness')
            ->assertSee('Technical SEO protection')
            ->assertSee('Lead and conversion path')
            ->assertSee('Launch decision evidence')
            ->assertSee('No automatic launch, backlink creation, Google submission, sitemap rebuild, or public publish action')
            ->assertSee('No slug, canonical, route, redirect, sitemap, or publish-status change is made here.');

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Programmatic_Drafts'))
            ->assertRedirect(route('backend_Seo_Automation_Index'))
            ->assertSessionHas('success_message');

        $createdPages = ProgrammaticSeoPage::whereIn('slug', $prioritySlugs)->get();

        $this->assertCount(8, $createdPages);
        $this->assertTrue($createdPages->every(fn (ProgrammaticSeoPage $page) => $page->status === 'draft'));
        $this->assertTrue($createdPages->every(fn (ProgrammaticSeoPage $page) => $page->index_status === 'noindex,follow'));
        $this->assertTrue($createdPages->every(fn (ProgrammaticSeoPage $page) => filled($page->canonical_url)));
        $this->assertTrue($createdPages->every(fn (ProgrammaticSeoPage $page) => filled($page->seo_title_ar)));
        $this->assertTrue($createdPages->every(fn (ProgrammaticSeoPage $page) => (int) $page->seo_score_en > 0));

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->get(route('backend_Seo_Automation_Index'))
            ->assertOk()
            ->assertSee('Programmatic Internal Link &amp; CTA Map', false)
            ->assertSee('Facility Management in Jeddah')
            ->assertSee('/locations/jeddah/facility-management')
            ->assertSee('Request a Service Review')
            ->assertSee('Reviewer must confirm service-page fit')
            ->assertSee('Stop if the link target is unrelated')
            ->assertSee('It does not create internal links, publish pages, index drafts');

        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'programmatic_city_service_drafts',
            'status' => 'completed',
        ]);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Programmatic_Drafts'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $this->assertSame(8, ProgrammaticSeoPage::whereIn('slug', $prioritySlugs)->count());
        $this->assertSame('seo_automation.generate', AdminPermissions::routePermission('backend_Seo_Automation_Programmatic_Drafts'));
    }

    public function test_programmatic_internal_link_cta_map_is_review_only(): void
    {
        ProgrammaticSeoPage::where('slug', 'jeddah-facility-management-map-test')->delete();

        ProgrammaticSeoPage::create([
            'city' => 'Jeddah',
            'service' => 'Facility Management',
            'slug' => 'jeddah-facility-management-map-test',
            'slug_en' => 'jeddah-facility-management-map-test',
            'url_path' => '/locations/jeddah/facility-management-map-test',
            'url_path_en' => '/locations/jeddah/facility-management-map-test',
            'h1' => 'Facility Management in Jeddah',
            'h1_en' => 'Facility Management in Jeddah',
            'seo_title' => 'Facility Management in Jeddah | PSFM',
            'seo_title_en' => 'Facility Management in Jeddah | PSFM',
            'meta_description' => 'PSFM reviews facility management requirements in Jeddah.',
            'meta_description_en' => 'PSFM reviews facility management requirements in Jeddah.',
            'canonical_url' => 'https://www.premium-sa.com/locations/jeddah/facility-management-map-test',
            'canonical_url_en' => 'https://www.premium-sa.com/locations/jeddah/facility-management-map-test',
            'cta_text' => 'Request a Service Review',
            'cta_text_en' => 'Request a Service Review',
            'status' => 'draft',
            'index_status' => 'noindex,follow',
        ]);

        $controller = app(\App\Http\Controllers\Backend\SeoAutomationController::class);
        $method = new \ReflectionMethod($controller, 'programmaticInternalLinkCtaMap');
        $method->setAccessible(true);

        $map = collect($method->invoke($controller));
        $item = $map->firstWhere('draft_path', '/locations/jeddah/facility-management-map-test');

        $this->assertNotNull($item);
        $this->assertSame('Facility Management in Jeddah', $item['page']);
        $this->assertStringEndsWith('/services/facilities-management', $item['target_service_url']);
        $this->assertStringEndsWith('/contact', $item['contact_cta_url']);
        $this->assertStringEndsWith('/blog', $item['supporting_content_url']);
        $this->assertSame('Facility Management in Jeddah', $item['recommended_anchor']);
        $this->assertSame('Request a Service Review', $item['cta_text']);
        $this->assertStringContainsString('Reviewer must confirm service-page fit', $item['proof_required']);
        $this->assertStringContainsString('Stop if the link target is unrelated', $item['stop_if']);
        $this->assertStringContainsString('No internal link, sitemap, route, canonical, index status, redirect, or publish action is changed here', $item['guardrail']);
    }

    public function test_seo_sidebar_uses_single_primary_automation_entry_without_duplicate_legacy_seo_page(): void
    {
        $labels = collect(AdminPermissions::menuGroups())
            ->flatten(1)
            ->pluck('label')
            ->values()
            ->all();

        $this->assertContains('SEO Automation', $labels);
        $this->assertNotContains('SEO', $labels);
        $this->assertTrue(route('backend_Seo_Index') !== route('backend_Seo_Automation_Index'));
    }

    public function test_safe_arabic_auto_optimization_fills_only_arabic_fields_for_existing_blog(): void
    {
        $suffix = Str::lower(Str::random(8));
        $blog = Blog::create([
            'title' => "Protected English blog {$suffix}",
            'slug' => "protected-english-blog-{$suffix}",
            'sort_description' => 'Protected English summary.',
            'description' => '<p>Protected English body for a Saudi facility management topic.</p>',
            'meta_title' => "Protected English blog {$suffix} | PSFM",
            'meta_description' => 'Protected English meta description for PSFM Saudi Arabia.',
            'canonical_url' => url("/blog/protected-english-blog-{$suffix}"),
            'image' => 'default.png',
            'status' => 1,
        ]);

        $before = $blog->only(['title', 'slug', 'sort_description', 'description', 'meta_title', 'meta_description', 'canonical_url']);

        $this
            ->actingAs($this->admin(['seo_automation.manage', 'seo_automation.generate']), 'admin')
            ->post(route('backend_Seo_Automation_Auto_Optimize'))
            ->assertRedirect(route('backend_Seo_Automation_Index'));

        $blog->refresh();

        $this->assertSame($before, $blog->only(array_keys($before)));
        $this->assertNull($blog->slug_ar);
        $this->assertNotEmpty($blog->title_ar);
        $this->assertNotEmpty($blog->description_ar);
        $this->assertNotEmpty($blog->meta_title_ar);
        $this->assertNotEmpty($blog->meta_description_ar);
        $this->assertNotEmpty($blog->meta_keywords_ar);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'arabic_auto_optimize',
            'status' => 'completed',
        ]);
    }
}
