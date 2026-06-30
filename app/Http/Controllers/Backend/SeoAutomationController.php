<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ProgrammaticSeoPage;
use App\Models\PsfmRedirect;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use App\Services\PsfmBilingualSeoContentService;
use App\Services\PsfmArabicSeoAuditService;
use App\Services\PsfmAutoFaqGenerator;
use App\Services\PsfmEnglishSeoAuditService;
use App\Services\OpenAiResponsesClient;
use App\Services\PsfmSeoAiAssistService;
use App\Services\SeoBlogDraftGenerator;
use App\Support\AdminDashboardSnapshot;
use App\Support\AdminPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SeoAutomationController extends Controller
{
    public function index()
    {
        $settings = SeoAutomationSetting::current();
        $bilingual = app(PsfmBilingualSeoContentService::class);
        $languageModes = SeoAutomationSetting::languageModes();
        $languageModeLabel = $settings->languageLabel();
        $topics = SeoTopicQueue::latest('id')->paginate(15, ['*'], 'topics_page');
        $logs = SeoGenerationLog::latest('id')->limit(20)->get();
        $drafts = Blog::where('is_generated_draft', true)->latest('id')->limit(12)->get();
        $latestGeneratedDraft = Blog::where('is_generated_draft', true)->latest('id')->first();
        $latestLog = $logs->first();
        $latestActionDiagnostic = session('seo_action_diagnostic') ?: $this->latestManualDraftDiagnostic();
        $queuedTopicCount = SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count();
        $generatedTopicCount = SeoTopicQueue::where('status', 'generated')->count();
        $draftCount = Blog::where('is_generated_draft', true)->where('status', 0)->count();
        $publishedGeneratedCount = Blog::where('is_generated_draft', true)->where('status', 1)->count();
        $canManageSeoAutomation = AdminPermissions::can(Auth::guard('admin')->user(), 'seo_automation.manage');
        $canGenerateSeoAutomation = AdminPermissions::can(Auth::guard('admin')->user(), 'seo_automation.generate');
        $programmaticPages = Schema::hasTable('programmatic_seo_pages')
            ? ProgrammaticSeoPage::latest('id')->limit(12)->get()
            : collect();
        $redirects = Schema::hasTable('psfm_redirects')
            ? PsfmRedirect::latest('id')->limit(12)->get()
            : collect();
        $sitemapExists = File::exists(base_path('sitemap.xml'));
        $robotsExists = File::exists(base_path('robots.txt')) || File::exists(public_path('robots.txt'));
        $schemaHealth = $this->schemaHealth();
        $englishSeoHealth = $this->defaultEnglishSeoHealth((array) ($settings->english_seo_health ?? []));
        $arabicSeoHealth = $this->defaultArabicSeoHealth((array) ($settings->arabic_seo_health ?? []));
        $dashboardSnapshot = AdminDashboardSnapshot::make();
        $faqSnapshot = app(PsfmAutoFaqGenerator::class)->snapshot();
        try {
            $seoAiAssist = app(PsfmSeoAiAssistService::class)->snapshot($settings, $englishSeoHealth, $arabicSeoHealth);
        } catch (Throwable $exception) {
            report($exception);
            $seoAiAssist = $this->fallbackSeoAiAssist($settings, $englishSeoHealth, $arabicSeoHealth);
        }
        $seoQualityScorecard = $this->seoQualityScorecard(
            $settings,
            $englishSeoHealth,
            $arabicSeoHealth,
            $queuedTopicCount,
            $draftCount,
            $publishedGeneratedCount,
            $seoAiAssist
        );
        $aiAssetApprovalKanban = $this->aiAssetApprovalKanban(
            $draftCount,
            $queuedTopicCount,
            $programmaticPages->count(),
            $faqSnapshot,
            $seoAiAssist
        );
        $dailyDraftReadiness = $this->dailyDraftReadiness(
            $settings,
            $queuedTopicCount,
            $draftCount,
            $latestGeneratedDraft,
            $latestLog
        );
        $dailyDraftProductionProof = $this->dailyDraftProductionProof($settings, $draftCount, $queuedTopicCount);
        $dailyDraftSchedulerHealth = $this->dailyDraftSchedulerHealth($settings);
        $dailyDraftLiveActivationPack = $this->dailyDraftLiveActivationPack($settings, $dailyDraftSchedulerHealth);
        $programmaticPublishReadiness = $this->programmaticPublishReadiness();

        return view('backend.seo-automation.index', compact(
            'settings',
            'bilingual',
            'languageModes',
            'languageModeLabel',
            'topics',
            'logs',
            'drafts',
            'latestGeneratedDraft',
            'latestLog',
            'latestActionDiagnostic',
            'queuedTopicCount',
            'generatedTopicCount',
            'draftCount',
            'publishedGeneratedCount',
            'canManageSeoAutomation',
            'canGenerateSeoAutomation',
            'programmaticPages',
            'redirects',
            'sitemapExists',
            'robotsExists',
            'schemaHealth',
            'englishSeoHealth',
            'arabicSeoHealth',
            'dashboardSnapshot',
            'faqSnapshot',
            'seoAiAssist',
            'seoQualityScorecard',
            'aiAssetApprovalKanban',
            'dailyDraftReadiness',
            'dailyDraftProductionProof',
            'dailyDraftSchedulerHealth',
            'dailyDraftLiveActivationPack',
            'programmaticPublishReadiness',
        ));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'daily_generation_enabled' => ['nullable', 'boolean'],
            'auto_publish_enabled' => ['nullable', 'boolean'],
            'language_mode' => ['required', 'in:' . implode(',', array_keys(SeoAutomationSetting::languageModes()))],
            'default_generation_time' => ['required', 'date_format:H:i'],
            'target_country' => ['required', 'string', 'max:120'],
            'target_cities' => ['nullable', 'string'],
            'target_services' => ['nullable', 'string'],
            'keyword_list' => ['nullable', 'string'],
            'auto_optimization_enabled' => ['nullable', 'boolean'],
            'auto_optimization_scope' => ['nullable', 'in:arabic_safe_fields'],
        ]);

        $settingsData = [
            'daily_generation_enabled' => (bool) ($validated['daily_generation_enabled'] ?? false),
            'auto_publish_enabled' => false,
            'default_generation_time' => $validated['default_generation_time'],
            'target_country' => $validated['target_country'],
            'target_cities' => $this->lines($validated['target_cities'] ?? ''),
            'target_services' => $this->lines($validated['target_services'] ?? ''),
            'keyword_list' => $this->lines($validated['keyword_list'] ?? ''),
        ];

        if (Schema::hasColumn('seo_automation_settings', 'language_mode')) {
            $settingsData['language_mode'] = $validated['language_mode'];
        }

        if (Schema::hasColumn('seo_automation_settings', 'auto_optimization_enabled')) {
            $settingsData['auto_optimization_enabled'] = (bool) ($validated['auto_optimization_enabled'] ?? false);
        }

        if (Schema::hasColumn('seo_automation_settings', 'auto_optimization_scope')) {
            $settingsData['auto_optimization_scope'] = $validated['auto_optimization_scope'] ?? 'arabic_safe_fields';
        }

        SeoAutomationSetting::current()->update($this->filterSettingData($settingsData));

        return redirect()->route('backend_Seo_Automation_Index')->with('success_message', 'SEO automation settings updated.');
    }

    public function enableDailyDrafts(Request $request)
    {
        $validated = $request->validate([
            'default_generation_time' => ['nullable', 'date_format:H:i'],
        ]);

        $settings = SeoAutomationSetting::current();
        $generationTime = $validated['default_generation_time'] ?? ($settings->default_generation_time ?: '09:00');

        $settings->update($this->filterSettingData([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => false,
            'default_generation_time' => $generationTime,
        ]));

        $this->recordAutomationLog('daily_draft_mode_enabled', 'completed', "Review-first daily draft generation enabled for {$generationTime} Asia/Riyadh. Auto-publish was kept off.", [
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => false,
            'default_generation_time' => $generationTime,
            'server_cron_required' => 'cd /home/dh_8hnbj2/premium-sa.com && php artisan schedule:run >> /dev/null 2>&1',
            'guardrail' => 'Generated drafts remain unpublished/noindex until reviewed by an authorized admin.',
        ]);

        return redirect()->route('backend_Seo_Automation_Index')
            ->with('success_message', 'Review-first daily draft generation is enabled. Auto-publish remains off; confirm DreamHost cron runs the Laravel scheduler every minute.');
    }

    public function recordDailyDraftCronProofCheck()
    {
        $settings = SeoAutomationSetting::current();
        $health = $this->dailyDraftSchedulerHealth($settings);
        $status = in_array($health['status'], ['Scheduler Seen', 'Manual Mode'], true) ? 'completed' : 'review_required';
        $message = 'Daily draft cron proof check recorded: ' . $health['status'] . '. ' . $health['summary'];

        $this->recordAutomationLog('daily_draft_cron_proof_check', $status, $message, [
            'daily_generation_enabled' => (bool) $settings->daily_generation_enabled,
            'auto_publish_enabled' => (bool) $settings->auto_publish_enabled,
            'default_generation_time' => $settings->default_generation_time ?: '09:00',
            'timezone' => 'Asia/Riyadh',
            'working_directory' => $health['working_directory'],
            'scheduler_command' => $health['command'],
            'server_cron' => $health['cron'],
            'dreamhost_cron_command' => $health['dreamhost_cron_command'],
            'manual_test_command' => $health['manual_test_command'],
            'last_run' => $health['last_run'],
            'last_status' => $health['last_status'],
            'latest_message' => $health['latest_message'],
            'guardrail' => 'Proof check only. No draft is generated, no content is published, and no route, slug, canonical, sitemap, redirect, backlink, or public page is changed.',
        ]);

        $flash = $status === 'completed' ? 'success_message' : 'warning_message';

        return redirect()->route('backend_Seo_Automation_Index')->with($flash, $message);
    }

    public function storeTopic(Request $request)
    {
        $bilingual = app(PsfmBilingualSeoContentService::class);
        $languageMode = $bilingual->normalizeLanguageMode($request->input('language_mode', SeoAutomationSetting::current()->languageMode()));
        $includesEnglish = $bilingual->includesEnglish($languageMode);
        $includesArabic = $bilingual->includesArabic($languageMode);

        $validated = $request->validate([
            'language_mode' => ['required', 'in:' . implode(',', array_keys(SeoAutomationSetting::languageModes()))],
            'title' => [$includesEnglish ? 'required' : 'nullable', 'string', 'max:255'],
            'title_ar' => [$includesArabic ? 'required' : 'nullable', 'string', 'max:255'],
            'focus_keyword' => ['nullable', 'string', 'max:255'],
            'focus_keyword_ar' => ['nullable', 'string', 'max:255'],
            'secondary_keywords' => ['nullable', 'string', 'max:1000'],
            'secondary_keywords_ar' => ['nullable', 'string', 'max:1000'],
            'target_service_slug' => ['nullable', 'string', 'max:255'],
            'target_city' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'category_ar' => ['nullable', 'string', 'max:120'],
        ]);

        $storedTitle = trim((string) ($validated['title'] ?? ''));
        $titleAr = trim((string) ($validated['title_ar'] ?? ''));

        if ($storedTitle === '') {
            $storedTitle = $this->englishFallbackTopicTitle($validated, $titleAr);
        }

        if (SeoTopicQueue::whereRaw('LOWER(title) = ?', [Str::lower($storedTitle)])->exists()) {
            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'This topic is already in the queue. Please choose a more specific Saudi service topic.');
        }

        if ($includesEnglish && Blog::whereRaw('LOWER(title) = ?', [Str::lower($storedTitle)])
            ->orWhereRaw('LOWER(meta_title) = ?', [Str::lower($storedTitle . ' | PSFM Saudi Arabia')])
            ->exists()) {
            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'This topic matches an existing blog title or SEO title. Please choose a more specific Saudi service topic.');
        }

        if ($titleAr !== '' && Schema::hasColumn('blogs', 'title_ar') && Blog::whereRaw('LOWER(title_ar) = ?', [Str::lower($titleAr)])->exists()) {
            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'This Arabic topic matches an existing Arabic blog title. Please choose a more specific Arabic angle.');
        }

        if ($titleAr !== '' && Schema::hasColumn('seo_topic_queues', 'title_ar') && SeoTopicQueue::whereRaw('LOWER(title_ar) = ?', [Str::lower($titleAr)])->exists()) {
            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'This Arabic topic is already in the queue.');
        }

        SeoTopicQueue::create($this->filterTopicData(array_merge($validated, [
            'title' => $storedTitle,
            'language_mode' => $languageMode,
            'slug' => $this->uniqueTopicSlug($storedTitle),
            'slug_ar' => $titleAr !== '' ? $this->uniqueTopicSlugAr($bilingual->slugFor($titleAr, 'ar')) : null,
            'status' => 'queued',
            'source' => 'admin',
        ])));

        return redirect()->route('backend_Seo_Automation_Index')->with('success_message', 'SEO topic added to queue.');
    }

    public function prefillTopicWithAi(OpenAiResponsesClient $openAi)
    {
        $settings = SeoAutomationSetting::current();
        $bilingual = app(PsfmBilingualSeoContentService::class);
        $suggestion = $this->aiTopicAgentSuggestion($settings, $bilingual, $openAi);

        $this->recordAutomationLog('seo_topic_ai_prefill', 'completed', 'AI Topic Agent prepared a bilingual topic prefill for admin review. No blog, slug, route, sitemap, or public content was created.', [
            'title' => $suggestion['title'],
            'title_ar' => $suggestion['title_ar'],
            'suggested_slug' => $suggestion['suggested_slug'],
            'target_city' => $suggestion['target_city'],
            'target_service_slug' => $suggestion['target_service_slug'],
            'image_brief' => $suggestion['image_brief'],
            'image_alt_text' => $suggestion['image_alt_text'],
            'source' => $suggestion['ai_prefill_source'],
            'guardrail' => 'Prefill only. Final Add Topic submission re-checks duplicate title, Arabic title, and slug before queueing.',
        ]);

        return redirect()
            ->to(route('backend_Seo_Automation_Index') . '#seo-add-topic')
            ->withInput($suggestion)
            ->with('success_message', 'AI Topic Agent filled a bilingual topic suggestion. Review the English and Arabic fields, then click Add Topic if approved.');
    }

    public function storeProgrammaticPage(Request $request)
    {
        $bilingual = app(PsfmBilingualSeoContentService::class);
        $languageMode = $bilingual->normalizeLanguageMode($request->input('language_mode', SeoAutomationSetting::current()->languageMode()));
        $includesEnglish = $bilingual->includesEnglish($languageMode);
        $includesArabic = $bilingual->includesArabic($languageMode);

        $validated = $request->validate([
            'language_mode' => ['required', 'in:' . implode(',', array_keys(SeoAutomationSetting::languageModes()))],
            'city' => ['required', 'string', 'max:120'],
            'service' => ['required', 'string', 'max:160'],
            'seo_title' => [$includesEnglish ? 'required' : 'nullable', 'string', 'max:180'],
            'meta_description' => [$includesEnglish ? 'required' : 'nullable', 'string', 'max:220'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
            'h1' => [$includesEnglish ? 'required' : 'nullable', 'string', 'max:180'],
            'intro_content' => [$includesEnglish ? 'required' : 'nullable', 'string', 'min:80'],
            'service_details' => [$includesEnglish ? 'required' : 'nullable', 'string', 'min:80'],
            'benefits' => ['nullable', 'string'],
            'industries_served' => ['nullable', 'string'],
            'faqs' => ['nullable', 'string'],
            'cta_text' => ['nullable', 'string', 'max:120'],
            'seo_title_ar' => [$includesArabic ? 'required' : 'nullable', 'string', 'max:180'],
            'meta_description_ar' => [$includesArabic ? 'required' : 'nullable', 'string', 'max:220'],
            'meta_keywords_ar' => ['nullable', 'string', 'max:1000'],
            'h1_ar' => [$includesArabic ? 'required' : 'nullable', 'string', 'max:180'],
            'intro_content_ar' => [$includesArabic ? 'required' : 'nullable', 'string', 'min:60'],
            'service_details_ar' => [$includesArabic ? 'required' : 'nullable', 'string', 'min:60'],
            'benefits_ar' => ['nullable', 'string'],
            'industries_served_ar' => ['nullable', 'string'],
            'faqs_ar' => ['nullable', 'string'],
            'cta_text_ar' => ['nullable', 'string', 'max:120'],
        ]);

        $citySlug = Str::slug($validated['city']);
        $serviceSlug = Str::slug($validated['service']);
        $slug = "{$citySlug}-{$serviceSlug}";
        $urlPath = "/locations/{$citySlug}/{$serviceSlug}";
        $arabicDefaults = $bilingual->arabicProgrammaticDefaults($validated['city'], $validated['service']);
        $slugAr = $this->uniqueProgrammaticSlugAr($arabicDefaults['slug_ar']);
        $urlPathAr = $this->uniqueProgrammaticPathAr($arabicDefaults['url_path_ar']);

        if ($this->programmaticUrlExists($slug, $urlPath, $includesArabic ? $slugAr : null, $includesArabic ? $urlPathAr : null)) {
            return redirect()->route('backend_Seo_Automation_Index')->with('error_message', 'A programmatic SEO page with this city/service URL already exists.');
        }

        if ($this->programmaticTitleExists($validated['seo_title'] ?? null, $validated['h1'] ?? null, $validated['seo_title_ar'] ?? null, $validated['h1_ar'] ?? null)) {
            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'A programmatic SEO page with this SEO title or H1 already exists. Use a unique city/service angle.');
        }

        $englishContent = trim(($validated['intro_content'] ?? '') . ' ' . ($validated['service_details'] ?? ''));
        $arabicContent = trim(($validated['intro_content_ar'] ?? '') . ' ' . ($validated['service_details_ar'] ?? ''));
        $englishScore = $includesEnglish
            ? $bilingual->score([
                'title' => $validated['seo_title'] ?? '',
                'meta_title' => $validated['seo_title'] ?? '',
                'meta_description' => $validated['meta_description'] ?? '',
                'h1' => $validated['h1'] ?? '',
                'content' => $englishContent,
                'focus_keyword' => $validated['h1'] ?? $validated['seo_title'] ?? '',
            ])
            : null;
        $arabicScore = $includesArabic
            ? $bilingual->score([
                'title' => $validated['seo_title_ar'] ?? '',
                'meta_title' => $validated['seo_title_ar'] ?? '',
                'meta_description' => $validated['meta_description_ar'] ?? '',
                'h1' => $validated['h1_ar'] ?? '',
                'content' => $arabicContent,
                'focus_keyword' => $validated['h1_ar'] ?? $validated['seo_title_ar'] ?? '',
            ], 'ar')
            : null;

        ProgrammaticSeoPage::create($this->filterProgrammaticData([
            'city' => $validated['city'],
            'service' => $validated['service'],
            'slug' => $slug,
            'url_path' => $urlPath,
            'slug_en' => $slug,
            'url_path_en' => $urlPath,
            'language_mode' => $languageMode,
            'status' => 'draft',
            'index_status' => 'noindex,follow',
            'seo_title' => $validated['seo_title'] ?? null,
            'seo_title_en' => $validated['seo_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_description_en' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? $bilingual->englishProgrammaticKeywords($validated['city'], $validated['service']),
            'meta_keywords_en' => $validated['meta_keywords'] ?? $bilingual->englishProgrammaticKeywords($validated['city'], $validated['service']),
            'h1' => $validated['h1'] ?? null,
            'h1_en' => $validated['h1'] ?? null,
            'intro_content' => $validated['intro_content'] ?? null,
            'intro_content_en' => $validated['intro_content'] ?? null,
            'service_details' => $validated['service_details'] ?? null,
            'service_details_en' => $validated['service_details'] ?? null,
            'benefits' => $this->lines($validated['benefits'] ?? ''),
            'benefits_en' => $this->lines($validated['benefits'] ?? ''),
            'industries_served' => $this->lines($validated['industries_served'] ?? ''),
            'industries_served_en' => $this->lines($validated['industries_served'] ?? ''),
            'faqs' => $this->faqLines($validated['faqs'] ?? ''),
            'faqs_en' => $this->faqLines($validated['faqs'] ?? ''),
            'cta_text' => $validated['cta_text'] ?? 'Request a Quote',
            'cta_text_en' => $validated['cta_text'] ?? 'Request a Quote',
            'canonical_url' => url($urlPath),
            'canonical_url_en' => url($urlPath),
            'schema_type' => 'Service',
            'slug_ar' => $includesArabic ? $slugAr : null,
            'url_path_ar' => $includesArabic ? $urlPathAr : null,
            'seo_title_ar' => $includesArabic ? ($validated['seo_title_ar'] ?? $arabicDefaults['seo_title_ar']) : null,
            'meta_description_ar' => $includesArabic ? ($validated['meta_description_ar'] ?? $arabicDefaults['meta_description_ar']) : null,
            'meta_keywords_ar' => $includesArabic ? ($validated['meta_keywords_ar'] ?? $arabicDefaults['meta_keywords_ar']) : null,
            'h1_ar' => $includesArabic ? ($validated['h1_ar'] ?? $arabicDefaults['h1_ar']) : null,
            'intro_content_ar' => $includesArabic ? ($validated['intro_content_ar'] ?? $arabicDefaults['intro_content_ar']) : null,
            'service_details_ar' => $includesArabic ? ($validated['service_details_ar'] ?? $arabicDefaults['service_details_ar']) : null,
            'benefits_ar' => $includesArabic ? ($this->lines($validated['benefits_ar'] ?? '') ?: $arabicDefaults['benefits_ar']) : null,
            'industries_served_ar' => $includesArabic ? ($this->lines($validated['industries_served_ar'] ?? '') ?: $arabicDefaults['industries_served_ar']) : null,
            'faqs_ar' => $includesArabic ? ($this->faqLines($validated['faqs_ar'] ?? '') ?: $arabicDefaults['faqs_ar']) : null,
            'cta_text_ar' => $includesArabic ? ($validated['cta_text_ar'] ?? $arabicDefaults['cta_text_ar']) : null,
            'canonical_url_ar' => $includesArabic ? url($urlPathAr) : null,
            'seo_score_en' => $englishScore,
            'seo_score_ar' => $arabicScore,
        ]));

        return redirect()->route('backend_Seo_Automation_Index')->with('success_message', 'Programmatic SEO page created as draft.');
    }

    public function generateProgrammaticDrafts()
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'Programmatic SEO table is not available.');
        }

        $created = 0;
        $skipped = 0;
        $createdPages = [];
        $skippedPages = [];

        try {
            foreach ($this->priorityProgrammaticDrafts() as $draft) {
                $result = $this->createPriorityProgrammaticDraft($draft['city'], $draft['service']);

                if ($result['created']) {
                    $created++;
                    $createdPages[] = $result['title'];
                } else {
                    $skipped++;
                    $skippedPages[] = $result['title'];
                }
            }

            $message = "Safe city-service draft generation completed. Created {$created}, skipped {$skipped} existing item(s).";
            $this->recordAutomationLog('programmatic_city_service_drafts', 'completed', $message, [
                'created' => $created,
                'skipped' => $skipped,
                'created_pages' => $createdPages,
                'skipped_pages' => $skippedPages,
                'guardrail' => 'Created pages remain draft/noindex. No public publish, sitemap, redirect, slug overwrite, or canonical overwrite was performed.',
            ]);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $this->recordAutomationLog('programmatic_city_service_drafts', 'failed', $exception->getMessage());

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'City-service drafts could not be generated: ' . $exception->getMessage());
        }
    }

    public function generateNow(SeoBlogDraftGenerator $generator)
    {
        $queueWasEmpty = false;
        $reloadContext = null;
        $startedAt = now();

        try {
            $queueWasEmpty = $this->queuedTopicCount() < 1;

            if ($queueWasEmpty) {
                $reloadContext = $this->reloadApprovedTopicQueue();

                if ((int) ($reloadContext['after'] ?? 0) < 1) {
                    $message = 'Draft generation could not run because the approved topic queue is still empty after the automatic reload.';
                    $this->recordAutomationLog('manual_generate', 'skipped', $message, [
                        'queue_reloaded' => true,
                        'reload' => $reloadContext,
                        'diagnostic' => $this->draftActionDiagnostic(
                            'skipped',
                            'No approved topic available',
                            $message,
                            'Reload the topic queue or add one reviewed Saudi service topic before generating.',
                            [
                                'queue_was_empty' => true,
                                'queue_reloaded' => true,
                                'reload' => $reloadContext,
                                'started_at' => $startedAt->toDateTimeString(),
                            ]
                        ),
                    ]);

                    return redirect()->route('backend_Seo_Automation_Index')
                        ->with('error_message', $message)
                        ->with('seo_action_diagnostic', $this->draftActionDiagnostic(
                            'skipped',
                            'No approved topic available',
                            $message,
                            'Reload the topic queue or add one reviewed Saudi service topic before generating.',
                            [
                                'queue_was_empty' => true,
                                'queue_reloaded' => true,
                                'reload' => $reloadContext,
                                'started_at' => $startedAt->toDateTimeString(),
                            ]
                        ));
                }
            }

            $result = $this->generateFirstAvailableDraft($generator, $queueWasEmpty, $reloadContext);
        } catch (Throwable $exception) {
            report($exception);
            $diagnostic = $this->draftActionDiagnostic(
                'failed',
                'Draft generation failed',
                $this->safeAdminExceptionMessage($exception),
                'Review the latest error log, confirm the admin session is still active, then retry with one approved topic.',
                [
                    'queue_was_empty' => $queueWasEmpty,
                    'reload' => $reloadContext,
                    'started_at' => $startedAt->toDateTimeString(),
                    'exception_class' => get_class($exception),
                ]
            );
            $this->recordAutomationLog('manual_generate', 'failed', $exception->getMessage(), [
                'queue_was_empty' => $queueWasEmpty,
                'reload' => $reloadContext,
                'diagnostic' => $diagnostic,
            ]);

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'Draft generation could not run: ' . $diagnostic['summary'])
                ->with('seo_action_diagnostic', $diagnostic);
        }

        $message = $result['message'];
        $resultContext = (array) ($result['context'] ?? []);

        if ($result['status'] === 'generated' && $queueWasEmpty) {
            $message = 'Approved topic queue was empty, so it was restored automatically. ' . $message;
            $this->recordAutomationLog('manual_generate', 'generated', $message, [
                'queue_reloaded' => true,
                'reload' => $reloadContext,
                'generated' => $resultContext,
                'diagnostic' => $this->draftActionDiagnostic(
                    'generated',
                    'Review draft created',
                    $message,
                    'Open the draft, review English and Arabic fields, then publish manually only after approval.',
                    [
                        'queue_was_empty' => true,
                        'queue_reloaded' => true,
                        'reload' => $reloadContext,
                        'generated' => $resultContext,
                        'started_at' => $startedAt->toDateTimeString(),
                    ]
                ),
            ]);
        }

        $diagnostic = $this->draftActionDiagnostic(
            (string) $result['status'],
            $result['status'] === 'generated' ? 'Review draft created' : 'Draft not created',
            $message,
            $result['status'] === 'generated'
                ? 'Open the draft, review English and Arabic fields, then publish manually only after approval.'
                : 'Check skipped topics, reload the approved topic queue, or add a new reviewed Saudi service topic.',
            [
                'queue_was_empty' => $queueWasEmpty,
                'queue_reloaded' => $queueWasEmpty,
                'reload' => $reloadContext,
                'generated' => $resultContext,
                'skipped_topics' => $resultContext['skipped_topics'] ?? $resultContext['skipped'] ?? [],
                'started_at' => $startedAt->toDateTimeString(),
            ]
        );

        if ($result['status'] !== 'generated') {
            $this->recordAutomationLog('manual_generate', (string) $result['status'], $message, [
                'queue_was_empty' => $queueWasEmpty,
                'reload' => $reloadContext,
                'result' => $resultContext,
                'diagnostic' => $diagnostic,
            ]);
        }

        return redirect()->route('backend_Seo_Automation_Index')
            ->with($result['status'] === 'generated' ? 'success_message' : 'error_message', $message)
            ->with('seo_action_diagnostic', $diagnostic);
    }

    public function generateFaqs(PsfmAutoFaqGenerator $generator)
    {
        try {
            $result = $generator->generate();
        } catch (Throwable $exception) {
            report($exception);
            $this->recordAutomationLog('auto_generate_faqs', 'failed', $exception->getMessage());

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'FAQ generation could not run: ' . $exception->getMessage());
        }

        return redirect()->route('backend_Seo_Automation_Index')
            ->with($result['status'] === 'completed' ? 'success_message' : 'error_message', $result['message']);
    }

    public function refreshAiRecommendations(PsfmSeoAiAssistService $assistService)
    {
        $settings = SeoAutomationSetting::current();
        $englishSeoHealth = $this->defaultEnglishSeoHealth((array) ($settings->english_seo_health ?? []));
        $arabicSeoHealth = $this->defaultArabicSeoHealth((array) ($settings->arabic_seo_health ?? []));

        try {
            $result = $assistService->refreshRecommendations($settings, $englishSeoHealth, $arabicSeoHealth);
        } catch (Throwable $exception) {
            $this->recordAutomationLog('seo_ai_recommendations', 'failed', $exception->getMessage());

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'AI SEO recommendations failed: ' . $exception->getMessage());
        }

        return redirect()->route('backend_Seo_Automation_Index')
            ->with(($result['status'] ?? null) === 'completed' ? 'success_message' : 'warning_message', $result['message']);
    }

    public function reloadTopicQueue()
    {
        try {
            $context = $this->reloadApprovedTopicQueue();
            $before = (int) $context['before'];
            $after = (int) $context['after'];
            $message = "SEO topic queue checked safely. Queued topics: {$before} before, {$after} after.";
            $this->recordAutomationLog('reload_topic_queue', 'completed', $message, $context);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $this->recordAutomationLog('reload_topic_queue', 'failed', $exception->getMessage());

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'Topic queue could not be reloaded: ' . $exception->getMessage());
        }
    }

    private function queuedTopicCount(): int
    {
        return SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count();
    }

    private function latestManualDraftDiagnostic(): ?array
    {
        $log = SeoGenerationLog::where('action', 'manual_generate')->latest('id')->first();

        if (!$log) {
            return null;
        }

        $diagnostic = data_get($log->context, 'diagnostic');

        if (is_array($diagnostic)) {
            $diagnostic['logged_at'] ??= optional($log->created_at)->toDateTimeString();

            return $diagnostic;
        }

        return $this->draftActionDiagnostic(
            (string) $log->status,
            $log->status === 'generated' ? 'Review draft created' : 'Latest draft action needs review',
            (string) $log->message,
            $log->status === 'generated'
                ? 'Review the generated draft before publishing.'
                : 'Open the generation log and review the queue or duplicate-topic details.',
            [
                'logged_at' => optional($log->created_at)->toDateTimeString(),
            ]
        );
    }

    private function draftActionDiagnostic(string $status, string $headline, string $summary, string $nextStep, array $context = []): array
    {
        $tone = match ($status) {
            'generated', 'completed' => 'success',
            'fallback', 'review_required' => 'warning',
            'skipped' => 'info',
            default => 'danger',
        };

        $blogId = (int) data_get($context, 'generated.blog_id', data_get($context, 'blog_id', 0));
        $draftUrl = $blogId > 0 && \Illuminate\Support\Facades\Route::has('backend_Blogs_Edit')
            ? route('backend_Blogs_Edit', $blogId)
            : null;

        return [
            'status' => $status,
            'tone' => $tone,
            'headline' => $headline,
            'summary' => Str::limit($summary, 420, ''),
            'next_step' => $nextStep,
            'draft_url' => $draftUrl,
            'queue_was_empty' => (bool) data_get($context, 'queue_was_empty', false),
            'queue_reloaded' => (bool) data_get($context, 'queue_reloaded', false),
            'skipped_topics' => array_slice((array) data_get($context, 'skipped_topics', []), 0, 5),
            'guardrail' => 'Review-first only: no publish, no sitemap rebuild, no route, slug, canonical, backlink, or public SEO structure change.',
            'logged_at' => (string) data_get($context, 'logged_at', now()->toDateTimeString()),
        ];
    }

    private function safeAdminExceptionMessage(Throwable $exception): string
    {
        $message = $exception->getMessage();

        if (str_contains($message, 'CSRF') || str_contains($message, '419')) {
            return 'The admin session or CSRF token expired. Refresh the page and try again.';
        }

        if (str_contains($message, 'OPENAI_API_KEY')) {
            return 'OpenAI is not configured. Draft generation can continue only for rule-based generation paths.';
        }

        return Str::limit($message ?: 'Unexpected server error during draft generation.', 260, '');
    }

    private function generateFirstAvailableDraft(SeoBlogDraftGenerator $generator, bool $queueWasEmpty, ?array &$reloadContext): array
    {
        $attempts = 0;
        $skipped = [];

        while ($attempts < 10) {
            $attempts++;

            $topic = SeoTopicQueue::where('status', 'queued')
                ->whereNull('generated_blog_id')
                ->orderBy('id')
                ->first();

            if (!$topic) {
                if (!$queueWasEmpty && !$reloadContext) {
                    $queueWasEmpty = true;
                    $reloadContext = $this->reloadApprovedTopicQueue();

                    if ((int) ($reloadContext['after'] ?? 0) > 0) {
                        continue;
                    }
                }

                $fallbackTopicId = $this->createFallbackApprovedTopic();
                $topic = $fallbackTopicId ? SeoTopicQueue::find($fallbackTopicId) : null;

                if (!$topic) {
                    return [
                        'status' => 'skipped',
                        'message' => 'Draft generation could not run because no safe approved topic is available.',
                        'context' => [
                            'attempts' => $attempts,
                            'skipped' => $skipped,
                            'reload' => $reloadContext,
                        ],
                    ];
                }
            }

            $result = $generator->generate($topic, manual: true);

            if (($result['status'] ?? null) === 'generated') {
                if ($skipped) {
                    $result['message'] .= ' Skipped ' . count($skipped) . ' duplicate or unsafe queued topic(s) before generating this draft.';
                    $result['context']['skipped_topics'] = $skipped;
                }

                return $result;
            }

            $skipped[] = [
                'topic_id' => $topic->id,
                'title' => $topic->title,
                'message' => $result['message'] ?? 'Topic skipped.',
            ];

            if ($this->queuedTopicCount() < 1) {
                $fallbackTopicId = $this->createFallbackApprovedTopic();
                $fallbackTopic = $fallbackTopicId ? SeoTopicQueue::find($fallbackTopicId) : null;

                if ($fallbackTopic) {
                    $result = $generator->generate($fallbackTopic, manual: true);

                    if (($result['status'] ?? null) === 'generated') {
                        $result['message'] .= ' The approved queue had only duplicate or unsafe topics, so one review-only fallback draft was created.';
                        $result['context']['skipped_topics'] = $skipped;
                        $result['context']['fallback_topic_id'] = $fallbackTopic->id;

                        return $result;
                    }
                }
            }
        }

        return [
            'status' => 'skipped',
            'message' => 'Draft generation could not complete after reviewing queued topics. Please check the SEO generation log.',
            'context' => [
                'attempts' => $attempts,
                'skipped' => $skipped,
                'reload' => $reloadContext,
            ],
        ];
    }

    private function dailyDraftReadiness(
        SeoAutomationSetting $settings,
        int $queuedTopicCount,
        int $draftCount,
        ?Blog $latestGeneratedDraft,
        ?SeoGenerationLog $latestLog
    ): array {
        $checks = [
            [
                'label' => 'Daily draft switch',
                'status' => $settings->daily_generation_enabled ? 'Ready' : 'Manual mode',
                'tone' => $settings->daily_generation_enabled ? 'success' : 'secondary',
                'detail' => $settings->daily_generation_enabled
                    ? 'The scheduler may create one draft at the configured time.'
                    : 'Automatic daily draft creation is off. Generate Draft Now remains available.',
            ],
            [
                'label' => 'Approved topic queue',
                'status' => $queuedTopicCount > 0 ? 'Ready' : 'Auto-restore available',
                'tone' => $queuedTopicCount > 0 ? 'success' : 'warning',
                'detail' => $queuedTopicCount > 0
                    ? "{$queuedTopicCount} queued topic(s) are available for draft creation."
                    : 'Generate Draft Now can restore the approved PSFM topic queue before creating a draft.',
            ],
            [
                'label' => 'Publishing safety',
                'status' => $settings->auto_publish_enabled ? 'Review required' : 'Protected',
                'tone' => $settings->auto_publish_enabled ? 'danger' : 'success',
                'detail' => $settings->auto_publish_enabled
                    ? 'Auto-publish is stored as requested, but the PSFM review-first guardrail blocks public publishing. Disable the setting before scheduled runs.'
                    : 'Generated blogs remain draft/noindex for admin approval.',
            ],
            [
                'label' => 'Admin review workload',
                'status' => $draftCount > 0 ? 'Drafts waiting' : 'Clear',
                'tone' => $draftCount > 0 ? 'warning' : 'success',
                'detail' => $draftCount > 0
                    ? "{$draftCount} generated draft(s) are waiting for review."
                    : 'No generated drafts are waiting for review.',
            ],
        ];

        $ready = $settings->daily_generation_enabled && !$settings->auto_publish_enabled;
        $tone = $settings->auto_publish_enabled ? 'danger' : ($ready ? 'success' : 'primary');
        $status = $settings->auto_publish_enabled
            ? 'Auto-publish review needed'
            : ($ready ? 'Daily draft automation ready' : 'Manual draft mode');

        return [
            'status' => $status,
            'tone' => $tone,
            'next_run' => $settings->default_generation_time ?: '09:00',
            'timezone' => 'Asia/Riyadh',
            'language' => $settings->languageLabel(),
            'latest_draft' => $latestGeneratedDraft?->title,
            'latest_log' => $latestLog?->message,
            'checks' => $checks,
            'management_note' => $settings->auto_publish_enabled
                ? 'Recommended action: turn auto-publish off unless management has approved automatic public publishing.'
                : 'Recommended action: keep review-first mode active, approve drafts manually, and use Generate Draft Now when an urgent draft is needed.',
        ];
    }

    private function dailyDraftSchedulerHealth(SeoAutomationSetting $settings): array
    {
        $latestScheduledLog = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('action', 'generate_daily_blog')->latest('id')->first()
            : null;

        $lastRunAt = $latestScheduledLog?->created_at;
        $hoursSinceRun = $lastRunAt ? now()->diffInHours($lastRunAt) : null;
        $schedulerRecentlySeen = $hoursSinceRun !== null && $hoursSinceRun <= 30;

        if (!$settings->daily_generation_enabled) {
            $status = 'Manual Mode';
            $tone = 'secondary';
            $summary = 'Daily draft generation is currently off. Manual Generate Draft Now remains available for review-first draft creation.';
        } elseif ($schedulerRecentlySeen) {
            $status = 'Scheduler Seen';
            $tone = in_array($latestScheduledLog?->status, ['generated', 'skipped'], true) ? 'success' : 'warning';
            $summary = 'The daily SEO draft command has produced a recent log entry. Review the latest message before scaling publishing.';
        } else {
            $status = 'Cron Check Needed';
            $tone = 'warning';
            $summary = 'Daily draft generation is enabled, but no recent scheduled command log was found. Confirm DreamHost cron runs Laravel schedule every minute.';
        }

        return [
            'status' => $status,
            'tone' => $tone,
            'summary' => $summary,
            'command' => 'php artisan seo:generate-daily-blog',
            'schedule' => ($settings->default_generation_time ?: '09:00') . ' Asia/Riyadh',
            'cron' => 'php artisan schedule:run',
            'working_directory' => '/home/dh_8hnbj2/premium-sa.com',
            'cron_frequency' => 'Every minute',
            'dreamhost_cron_command' => 'cd /home/dh_8hnbj2/premium-sa.com && php artisan schedule:run >> /dev/null 2>&1',
            'manual_test_command' => 'cd /home/dh_8hnbj2/premium-sa.com && php artisan seo:generate-daily-blog --force',
            'verification_window' => 'Check this panel within 30 hours after enabling daily generation.',
            'last_run' => $lastRunAt?->timezone('Asia/Riyadh')->format('Y-m-d H:i') ?: 'No scheduled run recorded yet',
            'last_status' => $latestScheduledLog?->status ? ucfirst($latestScheduledLog->status) : 'Not recorded',
            'latest_message' => $latestScheduledLog?->message ?: 'Waiting for the first scheduled command log.',
            'checks' => [
                [
                    'label' => 'Command registered',
                    'status' => 'Ready',
                    'tone' => 'success',
                    'detail' => 'Laravel console route includes seo:generate-daily-blog and the schedule uses the admin default time.',
                ],
                [
                    'label' => 'Cron requirement',
                    'status' => 'Server cron required',
                    'tone' => 'dark',
                    'detail' => 'DreamHost must run php artisan schedule:run every minute from the premium-sa.com Laravel root.',
                ],
                [
                    'label' => 'Publishing safety',
                    'status' => $settings->auto_publish_enabled ? 'Review required' : 'Protected',
                    'tone' => $settings->auto_publish_enabled ? 'danger' : 'success',
                    'detail' => $settings->auto_publish_enabled
                        ? 'Auto-publish is stored as enabled, but generated posts remain blocked from public publishing by the review-first guardrail. Disable it before scheduled runs.'
                        : 'Scheduled drafts remain unpublished/noindex for admin review.',
                ],
                [
                    'label' => 'Latest scheduled log',
                    'status' => $latestScheduledLog?->status ? ucfirst($latestScheduledLog->status) : 'No log yet',
                    'tone' => $latestScheduledLog ? (in_array($latestScheduledLog->status, ['generated', 'skipped'], true) ? 'success' : 'warning') : 'secondary',
                    'detail' => $latestScheduledLog?->message ?: 'No scheduled SEO generation log is available yet.',
                ],
            ],
        ];
    }

    private function dailyDraftLiveActivationPack(SeoAutomationSetting $settings, array $schedulerHealth): array
    {
        $autoPublishEnabled = (bool) $settings->auto_publish_enabled;
        $dailyEnabled = (bool) $settings->daily_generation_enabled;

        return [
            'title' => 'Daily Draft Live Activation Approval Pack',
            'summary' => 'Management approval checklist for turning daily SEO draft automation into a verified live routine while keeping every generated blog unpublished and noindex until reviewed.',
            'status' => $autoPublishEnabled ? 'Auto-publish blocked' : ($dailyEnabled ? 'Daily draft mode safe' : 'Approval required'),
            'tone' => $autoPublishEnabled ? 'danger' : ($dailyEnabled ? 'success' : 'warning'),
            'approval_required' => 'Super Admin / Management approval required before changing production scheduler settings or running a live generation proof.',
            'safe_settings' => [
                [
                    'label' => 'Daily generation',
                    'value' => 'Enabled only after approval',
                    'detail' => 'Creates at most one generated blog draft when the Laravel scheduler runs the SEO command.',
                ],
                [
                    'label' => 'Auto publish',
                    'value' => 'Must remain OFF',
                    'detail' => 'Generated blogs must remain draft/noindex until a human reviews content, claims, links, and SEO fields.',
                ],
                [
                    'label' => 'Language mode',
                    'value' => 'English + Arabic preferred',
                    'detail' => 'Supports bilingual review-first assets when topic data and fields are available.',
                ],
                [
                    'label' => 'Generation time',
                    'value' => ($settings->default_generation_time ?: '09:00') . ' Asia/Riyadh',
                    'detail' => 'Use a morning run so the admin team can review drafts during business hours.',
                ],
            ],
            'execution_steps' => [
                [
                    'step' => 'Create backup',
                    'owner' => 'Admin / Hosting',
                    'detail' => 'Run the approved backup routine before changing live scheduler settings or creating a live proof draft.',
                    'proof' => 'Backup timestamp or storage path from psfm:backup-local.',
                ],
                [
                    'step' => 'Enable review-first settings',
                    'owner' => 'Super Admin',
                    'detail' => 'Enable daily_generation_enabled and keep auto_publish_enabled false. Do not change public routes, sitemap, redirects, or canonical URLs.',
                    'proof' => 'Screenshot or evidence note showing daily generation ON and auto publish OFF.',
                ],
                [
                    'step' => 'Confirm DreamHost cron',
                    'owner' => 'Hosting / IT',
                    'detail' => 'DreamHost must run Laravel schedule every minute from the Premium Laravel root.',
                    'proof' => $schedulerHealth['dreamhost_cron_command'],
                ],
                [
                    'step' => 'Run one live proof draft',
                    'owner' => 'SEO / Admin',
                    'detail' => 'After approval, run the manual test command once and confirm the generated blog is draft/noindex.',
                    'proof' => $schedulerHealth['manual_test_command'],
                ],
                [
                    'step' => 'Record evidence',
                    'owner' => 'SEO / Management',
                    'detail' => 'Record latest log status, generated draft title, draft ID, meta robots, queue count, and reviewer owner.',
                    'proof' => 'SeoGenerationLog entry and admin screenshot of the generated draft.',
                ],
            ],
            'rollback_steps' => [
                'Turn daily_generation_enabled OFF if cron creates unexpected logs, duplicate skips, or review workload is too high.',
                'Keep auto_publish_enabled OFF; if it is ever ON unexpectedly, disable it immediately and review generated drafts.',
                'Use the backup timestamp if a database rollback is required after a failed live activation attempt.',
                'Do not delete uncertain generated drafts automatically; leave them in draft/noindex for admin review or archive manually.',
            ],
            'success_evidence' => [
                'Latest seo_generation_logs action generate_daily_blog has status generated or skipped with a clear message.',
                'Latest generated blog has status 0 and meta_robots noindex,follow.',
                'Daily Draft Scheduler Health shows Scheduler Seen within the verification window.',
                'Admin reviewer confirms no unsupported claims, fake clients, sitemap rewrite, route change, canonical change, or backlink action.',
            ],
            'guardrail' => 'This approval pack does not enable cron, run commands, publish blogs, rebuild sitemap, create backlinks, change routes, change canonicals, or edit public design. Live activation requires separate explicit approval.',
        ];
    }

    private function dailyDraftProductionProof(SeoAutomationSetting $settings, int $draftCount, int $queuedTopicCount): array
    {
        $latestDraft = Blog::where('is_generated_draft', true)->latest('id')->first();
        $latestDailyRun = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::whereIn('action', [
                'generate_daily_blog',
                'manual_generate',
                'daily_draft_mode_enabled',
                'daily_draft_cron_proof_check',
            ])->latest('id')->first()
            : null;
        $dailyRunCount = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('action', 'generate_daily_blog')->count()
            : 0;
        $manualRunCount = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('action', 'manual_generate')->count()
            : 0;
        $proofCheckCount = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('action', 'daily_draft_cron_proof_check')->count()
            : 0;
        $safeDraftCount = Blog::where('is_generated_draft', true)
            ->where('status', 0)
            ->where('meta_robots', 'noindex,follow')
            ->count();
        $unsafeDraftCount = max(0, $draftCount - $safeDraftCount);

        $proofReady = $settings->daily_generation_enabled
            && !$settings->auto_publish_enabled
            && $queuedTopicCount > 0
            && $unsafeDraftCount === 0;

        return [
            'status' => $proofReady ? 'Production proof ready' : 'Review required',
            'tone' => $proofReady ? 'success' : 'warning',
            'summary' => $proofReady
                ? 'Daily draft production is configured for review-first operation with safe noindex draft handling.'
                : 'Review the queue, draft safety, cron proof, and publishing settings before treating daily drafts as production-ready.',
            'latest_draft_title' => $latestDraft?->title ?: 'No generated draft recorded yet',
            'latest_draft_status' => $latestDraft
                ? ((int) $latestDraft->status === 1 ? 'Published' : 'Draft / Review')
                : 'No draft yet',
            'latest_run' => $latestDailyRun?->created_at?->timezone('Asia/Riyadh')->format('Y-m-d H:i') ?: 'No daily draft evidence yet',
            'latest_run_message' => $latestDailyRun?->message ?: 'Waiting for Generate Draft Now, scheduled command, or cron proof check evidence.',
            'metrics' => [
                [
                    'label' => 'Queued topics',
                    'value' => $queuedTopicCount,
                    'tone' => $queuedTopicCount > 0 ? 'success' : 'warning',
                    'note' => $queuedTopicCount > 0 ? 'Approved topics are available.' : 'Generate Draft Now can restore the approved PSFM queue.',
                ],
                [
                    'label' => 'Review drafts',
                    'value' => $draftCount,
                    'tone' => $draftCount > 0 ? 'warning' : 'success',
                    'note' => $draftCount > 0 ? 'Generated drafts are waiting for manager review.' : 'No generated drafts are waiting.',
                ],
                [
                    'label' => 'Safe noindex drafts',
                    'value' => $safeDraftCount,
                    'tone' => $unsafeDraftCount === 0 ? 'success' : 'danger',
                    'note' => $unsafeDraftCount === 0 ? 'Draft/noindex safety is intact.' : "{$unsafeDraftCount} generated draft(s) need safety review.",
                ],
                [
                    'label' => 'Evidence logs',
                    'value' => $dailyRunCount + $manualRunCount + $proofCheckCount,
                    'tone' => ($dailyRunCount + $manualRunCount + $proofCheckCount) > 0 ? 'primary' : 'secondary',
                    'note' => "{$dailyRunCount} scheduled, {$manualRunCount} manual, {$proofCheckCount} proof check.",
                ],
            ],
            'approval_checks' => [
                [
                    'label' => 'Topic and intent fit',
                    'owner' => 'SEO / Marketing',
                    'detail' => 'Confirm the generated draft matches a real PSFM service, Saudi/GCC search intent, and an approved topic.',
                ],
                [
                    'label' => 'Claim and location safety',
                    'owner' => 'Management',
                    'detail' => 'Check city coverage, service availability wording, certifications, clients, and project claims before publication.',
                ],
                [
                    'label' => 'Technical SEO protection',
                    'owner' => 'SEO / Admin',
                    'detail' => 'Keep drafts noindex until approved; do not change slugs, canonicals, routes, redirects, sitemap URLs, or public design from daily automation.',
                ],
                [
                    'label' => 'Conversion readiness',
                    'owner' => 'Sales / Operations',
                    'detail' => 'Confirm CTA, internal links, lead path, WhatsApp/call/email context, and follow-up owner before publishing.',
                ],
            ],
            'guardrail' => 'Daily draft production proof is read-only. It does not generate a draft, publish content, rebuild sitemap, create backlinks, change routes, or modify public SEO structure.',
        ];
    }

    private function reloadApprovedTopicQueue(): array
    {
        $before = $this->queuedTopicCount();

        Artisan::call('db:seed', [
            '--class' => 'PsfmSeoAutomationSeeder',
            '--force' => true,
        ]);

        $afterSeeder = $this->queuedTopicCount();
        $fallbackTopicId = null;

        if ($afterSeeder < 1) {
            $fallbackTopicId = $this->createFallbackApprovedTopic();
        }

        return [
            'before' => $before,
            'after_seed' => $afterSeeder,
            'after' => $this->queuedTopicCount(),
            'fallback_topic_id' => $fallbackTopicId,
        ];
    }

    private function programmaticPublishReadiness(): array
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return [
                'available' => false,
                'status' => 'Not Ready',
                'tone' => 'secondary',
                'summary' => 'Programmatic SEO page storage is not available yet.',
                'counts' => [
                    'draft_pages' => 0,
                    'published_pages' => 0,
                    'safe_noindex_drafts' => 0,
                    'noindex_mismatches' => 0,
                    'missing_english_fields' => 0,
                    'missing_arabic_fields' => 0,
                    'missing_canonicals' => 0,
                ],
                'checklist' => [],
                'approval_checklist' => [],
                'launch_proof' => [
                    'status' => 'Unavailable',
                    'tone' => 'secondary',
                    'summary' => 'Programmatic page launch proof is unavailable until storage exists.',
                    'items' => [],
                    'guardrail' => 'No programmatic page action is available without storage.',
                ],
                'launch_qa_matrix' => [],
                'review_items' => [],
                'internal_link_cta_map' => [],
                'scorecard' => [
                    'score' => 0,
                    'label' => 'Unavailable',
                    'tone' => 'secondary',
                    'next_step' => 'Run migrations before programmatic page review.',
                    'guardrail' => 'No programmatic page action is available without storage.',
                ],
            ];
        }

        $draftPages = ProgrammaticSeoPage::where('status', 'draft')->count();
        $publishedPages = ProgrammaticSeoPage::where('status', '!=', 'draft')->count();
        $safeNoindexDrafts = $this->programmaticCountWhereAnyPresent(['index_status'], function ($query) {
            $query->where('status', 'draft')->where('index_status', 'like', '%noindex%');
        });
        $noindexMismatches = $this->programmaticCountWhereAnyPresent(['index_status'], function ($query) {
            $query->where('status', 'draft')->where(function ($draftQuery) {
                $draftQuery->whereNull('index_status')->orWhere('index_status', 'not like', '%noindex%');
            });
        });
        $missingEnglishFields = $this->programmaticMissingAnyCount([
            'seo_title_en',
            'meta_description_en',
            'h1_en',
            'intro_content_en',
            'service_details_en',
        ], [
            'seo_title',
            'meta_description',
            'h1',
            'intro_content',
            'service_details',
        ]);
        $missingArabicFields = $this->programmaticMissingAnyCount([
            'seo_title_ar',
            'meta_description_ar',
            'h1_ar',
            'intro_content_ar',
            'service_details_ar',
            'url_path_ar',
        ]);
        $missingCanonicals = $this->programmaticMissingAnyCount([
            'canonical_url_en',
            'canonical_url',
        ]);
        $status = $noindexMismatches > 0 || $missingCanonicals > 0
            ? 'Needs Review'
            : ($draftPages > 0 ? 'Review Queue Active' : 'Ready');
        $tone = $noindexMismatches > 0 || $missingCanonicals > 0
            ? 'warning'
            : ($draftPages > 0 ? 'primary' : 'success');
        $issueCount = $noindexMismatches + $missingCanonicals + $missingEnglishFields + $missingArabicFields;
        $readinessScore = $draftPages < 1
            ? 55
            : (int) max(0, min(100, round((($safeNoindexDrafts / max($draftPages, 1)) * 55) + ($issueCount < 1 ? 35 : max(0, 35 - min(35, $issueCount * 4))) + 10)));
        $scoreLabel = $readinessScore >= 90
            ? 'Review Ready'
            : ($readinessScore >= 70 ? 'Needs Content Review' : 'Draft Setup Needed');
        $scoreTone = $readinessScore >= 90
            ? 'success'
            : ($readinessScore >= 70 ? 'warning' : 'secondary');
        $scoreNextStep = $readinessScore >= 90
            ? 'Management can review final content, proof, and indexing decision before any manual activation.'
            : 'Resolve missing SEO fields, Arabic readiness, canonical gaps, and noindex mismatches before any publish request.';

        return [
            'available' => true,
            'status' => $status,
            'tone' => $tone,
            'summary' => 'Programmatic city/service pages stay in a controlled review workflow until management approves publishing and indexing separately.',
            'counts' => [
                'draft_pages' => $draftPages,
                'published_pages' => $publishedPages,
                'safe_noindex_drafts' => $safeNoindexDrafts,
                'noindex_mismatches' => $noindexMismatches,
                'missing_english_fields' => $missingEnglishFields,
                'missing_arabic_fields' => $missingArabicFields,
                'missing_canonicals' => $missingCanonicals,
            ],
            'scorecard' => [
                'score' => $readinessScore,
                'label' => $scoreLabel,
                'tone' => $scoreTone,
                'issue_count' => $issueCount,
                'next_step' => $scoreNextStep,
                'guardrail' => 'Scorecard is review-only. It does not publish pages, change slugs, alter canonicals, rebuild sitemap, add redirects, or index draft pages.',
            ],
            'checklist' => [
                [
                    'label' => 'Draft/noindex protection',
                    'tone' => $noindexMismatches > 0 ? 'warning' : 'success',
                    'status' => $noindexMismatches > 0 ? $noindexMismatches . ' mismatch(es)' : 'Protected',
                    'detail' => 'City/service drafts must stay draft and noindex,follow until a manager approves content quality and indexing.',
                ],
                [
                    'label' => 'URL and canonical safety',
                    'tone' => $missingCanonicals > 0 ? 'warning' : 'success',
                    'status' => $missingCanonicals > 0 ? $missingCanonicals . ' review item(s)' : 'Ready',
                    'detail' => 'No slug, canonical, route, redirect, sitemap, or publish-status change is made by this review panel.',
                ],
                [
                    'label' => 'English field readiness',
                    'tone' => $missingEnglishFields > 0 ? 'warning' : 'success',
                    'status' => $missingEnglishFields > 0 ? $missingEnglishFields . ' page(s) need review' : 'Complete',
                    'detail' => 'English SEO title, meta description, H1, intro, and service details should be complete before activation.',
                ],
                [
                    'label' => 'Arabic readiness',
                    'tone' => $missingArabicFields > 0 ? 'warning' : 'success',
                    'status' => $missingArabicFields > 0 ? $missingArabicFields . ' page(s) need review' : 'Ready',
                    'detail' => 'Arabic SEO wording, RTL-safe page copy, and Arabic URL readiness should be reviewed for bilingual pages.',
                ],
                [
                    'label' => 'Manual activation only',
                    'tone' => 'dark',
                    'status' => 'Management gate',
                    'detail' => 'Publishing, indexing, sitemap inclusion, and internal linking remain separate management approvals.',
                ],
            ],
            'approval_checklist' => [
                [
                    'label' => 'Internal link map',
                    'owner' => 'SEO / Content',
                    'status' => $draftPages > 0 ? 'Required before activation' : 'Prepare after draft creation',
                    'tone' => $draftPages > 0 ? 'warning' : 'secondary',
                    'detail' => 'Map each city/service draft to the matching service page, contact page, and one relevant blog or FAQ asset before indexing.',
                    'proof' => 'Target service URL, contact CTA URL, supporting content URL, and anchor text note.',
                    'guardrail' => 'Do not create doorway-style pages, hidden links, footer spam, duplicate anchors, or unrelated internal links.',
                ],
                [
                    'label' => 'FAQ and schema alignment',
                    'owner' => 'SEO / Technical',
                    'status' => $missingEnglishFields + $missingArabicFields > 0 ? 'Content review needed' : 'Ready for manual check',
                    'tone' => $missingEnglishFields + $missingArabicFields > 0 ? 'warning' : 'success',
                    'detail' => 'Confirm visible FAQs match any FAQ schema and that Arabic FAQ wording is readable, factual, and service-specific.',
                    'proof' => 'Visible FAQ list, schema review note, and Arabic wording approval where applicable.',
                    'guardrail' => 'No fake ratings, unsupported guarantees, invented certifications, or schema content that is not visible on the page.',
                ],
                [
                    'label' => 'CTA and lead path',
                    'owner' => 'Sales / Admin',
                    'status' => 'Manual verification',
                    'tone' => 'primary',
                    'detail' => 'Confirm every page points to the approved contact/request path and preserves existing CRM intake behavior.',
                    'proof' => 'CTA label, destination URL, lead owner, and confirmation that existing form/CRM routing is unchanged.',
                    'guardrail' => 'No public form route, CRM fallback, WhatsApp number, phone number, or lead destination change from programmatic review.',
                ],
                [
                    'label' => 'Claim and location proof',
                    'owner' => 'Management',
                    'status' => 'Approval required',
                    'tone' => 'danger',
                    'detail' => 'Review city coverage, service availability, client/project references, photos, and Arabic/English claims before publishing.',
                    'proof' => 'Management approval note confirming factual scope, coverage wording, and no unsupported claims.',
                    'guardrail' => 'No fake locations, guaranteed response claims, fake clients, fake certifications, or unapproved project references.',
                ],
            ],
            'launch_proof' => $this->programmaticLaunchProof(
                $draftPages,
                $publishedPages,
                $safeNoindexDrafts,
                $noindexMismatches,
                $missingEnglishFields,
                $missingArabicFields,
                $missingCanonicals,
                $issueCount
            ),
            'launch_qa_matrix' => $this->programmaticLaunchQaMatrix(
                $draftPages,
                $safeNoindexDrafts,
                $noindexMismatches,
                $missingEnglishFields,
                $missingArabicFields,
                $missingCanonicals,
                $issueCount
            ),
            'review_items' => $this->programmaticPublishReviewItems(),
            'internal_link_cta_map' => $this->programmaticInternalLinkCtaMap(),
        ];
    }

    private function programmaticInternalLinkCtaMap(): array
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return [];
        }

        return ProgrammaticSeoPage::where('status', 'draft')
            ->latest('id')
            ->limit(8)
            ->get()
            ->map(function (ProgrammaticSeoPage $page): array {
                $service = trim((string) ($page->service ?: ($page->h1_en ?: $page->h1 ?: 'Facility Management')));
                $city = trim((string) ($page->city ?: 'Saudi Arabia'));
                $serviceSlug = $this->programmaticServiceSlug($service);
                $citySlug = Str::slug($city ?: 'saudi-arabia');
                $draftPath = $page->url_path_en ?: ($page->url_path ?: ('/locations/' . $citySlug . '/' . Str::slug($service)));
                $anchor = trim($service . ' in ' . $city);

                return [
                    'page' => $page->h1_en ?: ($page->h1 ?: $anchor),
                    'draft_path' => '/' . ltrim((string) $draftPath, '/'),
                    'city' => $city,
                    'service' => $service,
                    'target_service_url' => url('/services/' . $serviceSlug),
                    'contact_cta_url' => url('/contact'),
                    'supporting_content_url' => url('/blog'),
                    'recommended_anchor' => $anchor,
                    'cta_text' => $page->cta_text_en ?: ($page->cta_text ?: 'Request a Service Review'),
                    'proof_required' => 'Reviewer must confirm service-page fit, contact CTA, supporting content URL, anchor text, and noindex status before activation.',
                    'stop_if' => 'Stop if the link target is unrelated, the page is a doorway duplicate, CTA bypasses CRM, or the draft is not noindex.',
                    'guardrail' => 'Recommendation only. No internal link, sitemap, route, canonical, index status, redirect, or publish action is changed here.',
                ];
            })
            ->values()
            ->all();
    }

    private function programmaticServiceSlug(string $service): string
    {
        $normalized = Str::of($service)->lower()->replace(['/', '&'], ' ')->squish()->toString();

        return match (true) {
            str_contains($normalized, 'clean') => 'cleaning-services',
            str_contains($normalized, 'manpower') => 'manpower-supply',
            str_contains($normalized, 'hvac') || preg_match('/\bac\b/', $normalized) === 1 => 'hvac-maintenance',
            str_contains($normalized, 'plumb') => 'plumbing-services',
            str_contains($normalized, 'electric') => 'electrical-services',
            str_contains($normalized, 'contract') => 'contracting-services',
            str_contains($normalized, 'maintenance') => 'maintenance-services',
            default => 'facilities-management',
        };
    }

    private function programmaticLaunchQaMatrix(
        int $draftPages,
        int $safeNoindexDrafts,
        int $noindexMismatches,
        int $missingEnglishFields,
        int $missingArabicFields,
        int $missingCanonicals,
        int $issueCount
    ): array {
        return [
            [
                'area' => 'Content and search intent',
                'owner' => 'SEO / Marketing',
                'status' => $missingEnglishFields > 0 ? 'Review required' : 'Ready for management review',
                'tone' => $missingEnglishFields > 0 ? 'warning' : 'success',
                'evidence' => "{$missingEnglishFields} English content review item(s) across {$draftPages} draft page(s).",
                'approval_rule' => 'Each page must have a real city/service purpose, unique H1, useful intro, service details, visible FAQ, and non-duplicative conversion copy.',
                'guardrail' => 'No doorway pages, keyword stuffing, duplicated city text, fake rankings, fake clients, or unsupported service guarantees.',
            ],
            [
                'area' => 'Arabic SEO readiness',
                'owner' => 'Arabic Content / Management',
                'status' => $missingArabicFields > 0 ? 'Arabic review required' : 'Arabic ready',
                'tone' => $missingArabicFields > 0 ? 'warning' : 'success',
                'evidence' => "{$missingArabicFields} Arabic review item(s), including Arabic metadata, H1, intro, service copy, and Arabic URL readiness where applicable.",
                'approval_rule' => 'Arabic copy must read naturally for Saudi/GCC buyers and remain aligned with the English service scope.',
                'guardrail' => 'No machine-looking Arabic, incorrect service claims, unsupported locations, or RTL-breaking formatting.',
            ],
            [
                'area' => 'Technical SEO protection',
                'owner' => 'SEO / Technical',
                'status' => ($noindexMismatches + $missingCanonicals) > 0 ? 'Technical review required' : 'Protected',
                'tone' => ($noindexMismatches + $missingCanonicals) > 0 ? 'danger' : 'success',
                'evidence' => "{$safeNoindexDrafts} safe noindex draft(s), {$noindexMismatches} noindex mismatch(es), {$missingCanonicals} canonical review item(s).",
                'approval_rule' => 'Draft pages must remain noindex until approved, canonicals must point to the correct PSFM URL, and routes must stay stable.',
                'guardrail' => 'No automatic slug, canonical, redirect, sitemap, index status, or route changes from this matrix.',
            ],
            [
                'area' => 'Lead and conversion path',
                'owner' => 'Sales / Admin',
                'status' => $draftPages > 0 ? 'Manual CTA check required' : 'Prepare after drafts',
                'tone' => $draftPages > 0 ? 'primary' : 'secondary',
                'evidence' => 'CTA text, contact path, service fit, and CRM lead routing must be manually checked before any public activation.',
                'approval_rule' => 'Each page should route enquiries to the approved contact/request path without changing existing forms, CRM fallback, phone, WhatsApp, or email logic.',
                'guardrail' => 'No lead destination change, no new public form route, no CRM bypass, and no WhatsApp/phone/email replacement.',
            ],
            [
                'area' => 'Launch decision evidence',
                'owner' => 'Management',
                'status' => $issueCount > 0 || $draftPages < 1 ? 'Approval blocked' : 'Evidence ready',
                'tone' => $issueCount > 0 || $draftPages < 1 ? 'warning' : 'success',
                'evidence' => "{$issueCount} tracked issue(s). Approval note must include reviewer, date, page sample, index decision, internal links, and claim-safety confirmation.",
                'approval_rule' => 'Management must approve indexing, internal links, sitemap inclusion, and publication separately after evidence review.',
                'guardrail' => 'No automatic launch, backlink creation, Google submission, sitemap rebuild, or public publish action.',
            ],
        ];
    }

    private function programmaticLaunchProof(
        int $draftPages,
        int $publishedPages,
        int $safeNoindexDrafts,
        int $noindexMismatches,
        int $missingEnglishFields,
        int $missingArabicFields,
        int $missingCanonicals,
        int $issueCount
    ): array {
        $readyForManagementReview = $draftPages > 0
            && $safeNoindexDrafts === $draftPages
            && $issueCount === 0;

        return [
            'status' => $readyForManagementReview ? 'Management review ready' : 'Launch blocked',
            'tone' => $readyForManagementReview ? 'success' : 'warning',
            'summary' => $readyForManagementReview
                ? 'City-service drafts have safe draft/noindex handling and no tracked missing fields. Management can review content proof before any manual activation.'
                : 'Programmatic city-service pages still need content, canonical, Arabic, or noindex review before indexing or internal linking.',
            'approval_note_template' => implode("\n", [
                'Programmatic City-Service Page Approval Evidence',
                "Draft pages: {$draftPages}",
                "Published/non-draft pages: {$publishedPages}",
                "Safe noindex drafts: {$safeNoindexDrafts}",
                "Noindex mismatches: {$noindexMismatches}",
                "English review items: {$missingEnglishFields}",
                "Arabic review items: {$missingArabicFields}",
                "Canonical review items: {$missingCanonicals}",
                'Approval decision needed: management must confirm service/city scope, English copy, Arabic copy, visible FAQ/schema alignment, internal link map, CTA destination, canonical URL, noindex/indexing decision, and claim safety before any manual activation.',
                'Guardrail: SEO Automation does not publish programmatic pages, change slugs, alter canonicals, add redirects, rebuild sitemap, create backlinks, or index drafts from this proof note.',
                'Owner/date/proof URL or screenshot reference:',
            ]),
            'items' => [
                [
                    'label' => 'Draft inventory proof',
                    'status' => $draftPages > 0 ? "{$draftPages} draft(s)" : 'No drafts',
                    'tone' => $draftPages > 0 ? 'primary' : 'secondary',
                    'owner' => 'SEO / Admin',
                    'proof' => "{$draftPages} draft page(s), {$publishedPages} published/non-draft page(s), {$safeNoindexDrafts} safe noindex draft(s).",
                    'next_step' => $draftPages > 0 ? 'Review latest draft pages and confirm each has a real service/city purpose.' : 'Generate the approved safe city-service draft set first.',
                ],
                [
                    'label' => 'Noindex protection proof',
                    'status' => $noindexMismatches > 0 ? "{$noindexMismatches} mismatch(es)" : 'Protected',
                    'tone' => $noindexMismatches > 0 ? 'danger' : 'success',
                    'owner' => 'SEO / Technical',
                    'proof' => $noindexMismatches > 0 ? 'One or more draft pages are missing noindex protection.' : 'All tracked draft pages preserve noindex protection.',
                    'next_step' => $noindexMismatches > 0 ? 'Fix noindex mismatches before any launch request.' : 'Keep noindex until management approves manual activation.',
                ],
                [
                    'label' => 'Bilingual content proof',
                    'status' => ($missingEnglishFields + $missingArabicFields) > 0 ? 'Content review' : 'Complete',
                    'tone' => ($missingEnglishFields + $missingArabicFields) > 0 ? 'warning' : 'success',
                    'owner' => 'Content / Translation',
                    'proof' => "{$missingEnglishFields} English review item(s), {$missingArabicFields} Arabic review item(s).",
                    'next_step' => ($missingEnglishFields + $missingArabicFields) > 0 ? 'Complete English/Arabic SEO fields and review Arabic wording.' : 'Proceed to management claim and CTA review.',
                ],
                [
                    'label' => 'Canonical and route proof',
                    'status' => $missingCanonicals > 0 ? "{$missingCanonicals} canonical item(s)" : 'Ready',
                    'tone' => $missingCanonicals > 0 ? 'warning' : 'success',
                    'owner' => 'SEO / Admin',
                    'proof' => $missingCanonicals > 0 ? 'Canonical URLs need review before activation.' : 'Canonical fields are present for tracked pages.',
                    'next_step' => $missingCanonicals > 0 ? 'Fill or review canonical URLs without changing existing route structure.' : 'Keep route, slug, canonical, redirect, and sitemap changes separate from this proof panel.',
                ],
            ],
            'guardrail' => 'Launch proof is read-only. It does not publish pages, index drafts, create internal links, rebuild sitemap, add redirects, change slugs, change canonicals, or alter public routes.',
        ];
    }

    private function programmaticCountWhereAnyPresent(array $columns, callable $callback): int
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return 0;
        }

        foreach ($columns as $column) {
            if (!Schema::hasColumn('programmatic_seo_pages', $column)) {
                return 0;
            }
        }

        return (int) ProgrammaticSeoPage::where($callback)->count();
    }

    private function programmaticMissingAnyCount(array $preferredColumns, array $fallbackColumns = []): int
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return 0;
        }

        $columns = collect($preferredColumns)
            ->filter(fn (string $column) => Schema::hasColumn('programmatic_seo_pages', $column))
            ->values()
            ->all();

        if ($columns === [] && $fallbackColumns !== []) {
            $columns = collect($fallbackColumns)
                ->filter(fn (string $column) => Schema::hasColumn('programmatic_seo_pages', $column))
                ->values()
                ->all();
        }

        if ($columns === []) {
            return 0;
        }

        return (int) ProgrammaticSeoPage::where(function ($query) use ($columns) {
            foreach ($columns as $column) {
                $query->orWhereNull($column)->orWhere($column, '');
            }
        })->count();
    }

    private function programmaticPublishReviewItems(): array
    {
        if (!Schema::hasTable('programmatic_seo_pages')) {
            return [];
        }

        return ProgrammaticSeoPage::latest('id')
            ->limit(6)
            ->get()
            ->map(function (ProgrammaticSeoPage $page): array {
                $warnings = [];

                if ((string) $page->status === 'draft' && !Str::contains(Str::lower((string) $page->index_status), 'noindex')) {
                    $warnings[] = 'Draft indexing status needs review.';
                }

                if (blank($page->canonical_url_en ?? $page->canonical_url ?? null)) {
                    $warnings[] = 'Canonical URL is missing.';
                }

                if (blank($page->seo_title_en ?? $page->seo_title ?? null) || blank($page->meta_description_en ?? $page->meta_description ?? null) || blank($page->h1_en ?? $page->h1 ?? null)) {
                    $warnings[] = 'English SEO fields need completion.';
                }

                if (blank($page->seo_title_ar ?? null) || blank($page->h1_ar ?? null) || blank($page->url_path_ar ?? null)) {
                    $warnings[] = 'Arabic readiness needs review.';
                }

                return [
                    'title' => $page->h1_en ?: ($page->h1 ?: ($page->slug ?: 'Programmatic page #' . $page->id)),
                    'path' => $page->url_path_en ?: $page->url_path,
                    'status' => $page->status ?: 'draft',
                    'index_status' => $page->index_status ?: 'noindex,follow',
                    'warnings' => $warnings ?: ['Ready for management content review.'],
                ];
            })
            ->all();
    }

    private function createFallbackApprovedTopic(): ?int
    {
        $title = 'Facility Management Company in Saudi Arabia: Admin Review Draft ' . now()->format('Ymd-His');
        $slug = $this->uniqueTopicSlug($title);

        $topic = SeoTopicQueue::create($this->filterTopicData([
            'title' => $title,
            'slug' => $slug,
            'focus_keyword' => 'facility management company in Saudi Arabia',
            'secondary_keywords' => 'facility management company in Jeddah, building maintenance company Saudi Arabia, commercial facility management KSA',
            'target_service_slug' => 'facilities-management',
            'target_city' => 'Saudi Arabia',
            'category' => 'Facility Management',
            'status' => 'queued',
            'source' => 'approved-fallback',
            'notes' => 'Created automatically because the approved seed queue was exhausted. Admin review is required before publishing.',
        ]));

        $this->recordAutomationLog('restore_approved_topic_queue', 'completed', 'Created one approved fallback SEO topic because the seeded queue was exhausted.', [
            'topic_id' => $topic->id,
            'title' => $topic->title,
            'guardrail' => 'Fallback topic only; no public URL, canonical, sitemap, redirect, or publish status changed.',
        ]);

        return $topic->id;
    }

    private function priorityProgrammaticDrafts(): array
    {
        return [
            ['city' => 'Jeddah', 'service' => 'Facility Management'],
            ['city' => 'Jeddah', 'service' => 'Cleaning Services'],
            ['city' => 'Jeddah', 'service' => 'Manpower Supply'],
            ['city' => 'Jeddah', 'service' => 'AC/HVAC Maintenance'],
            ['city' => 'Jeddah', 'service' => 'Plumbing Services'],
            ['city' => 'Jeddah', 'service' => 'Electrical Services'],
            ['city' => 'Riyadh', 'service' => 'Facility Management'],
            ['city' => 'Dammam', 'service' => 'Manpower Supply'],
        ];
    }

    private function createPriorityProgrammaticDraft(string $city, string $service): array
    {
        $bilingual = app(PsfmBilingualSeoContentService::class);
        $languageMode = SeoAutomationSetting::LANGUAGE_BOTH;
        $citySlug = Str::slug($city);
        $serviceSlug = Str::slug($service);
        $slug = "{$citySlug}-{$serviceSlug}";
        $urlPath = "/locations/{$citySlug}/{$serviceSlug}";
        $arabicDefaults = $bilingual->arabicProgrammaticDefaults($city, $service);
        $slugAr = $this->uniqueProgrammaticSlugAr($arabicDefaults['slug_ar']);
        $urlPathAr = $this->uniqueProgrammaticPathAr($arabicDefaults['url_path_ar']);
        $h1 = "{$service} in {$city}";
        $seoTitle = Str::limit("{$service} in {$city} | PSFM Saudi Arabia", 68, '');
        $metaDescription = Str::limit("PSFM reviews {$service} requirements in {$city} for offices, commercial facilities, hospitality sites, compounds, warehouses, and project locations.", 158, '');

        if ($this->programmaticUrlExists($slug, $urlPath, $slugAr, $urlPathAr)
            || $this->programmaticTitleExists($seoTitle, $h1, $arabicDefaults['seo_title_ar'], $arabicDefaults['h1_ar'])) {
            return [
                'created' => false,
                'title' => $h1,
            ];
        }

        $intro = "Premium Support Facility Management Ltd supports {$service} requirements in {$city} for clients that need reliable coordination, clear scope review, safety-aware planning, and professional service delivery. This draft page is prepared for admin review before publishing, with focus on Saudi commercial, hospitality, industrial, retail, residential compound, and project-based environments.";
        $details = "PSFM reviews each {$service} enquiry according to city, site type, schedule, manpower level where applicable, access requirements, safety expectations, reporting needs, and the preferred contract model. The team can support monthly service requirements, one-time requests, project-based support, and integrated facility service planning where scope and availability are confirmed.";
        $benefits = [
            'Structured requirement review before mobilization',
            'Support for offices, facilities, compounds, hospitality, retail, and project sites',
            'Clear quotation path based on service scope, timing, and site needs',
            'Safety-aware coordination and professional follow-up',
        ];
        $industries = [
            'Corporate offices and commercial buildings',
            'Hotels, hospitality, and retail sites',
            'Residential compounds and managed properties',
            'Warehouses, logistics, industrial, and project locations',
        ];
        $faqs = [
            [
                'question' => "Does PSFM provide {$service} in {$city}?",
                'answer' => "PSFM can review {$service} requirements in {$city} according to site type, scope, schedule, and resource availability.",
            ],
            [
                'question' => 'Can the service be requested as a monthly contract or project requirement?',
                'answer' => 'Yes. PSFM can review monthly, one-time, urgent, and project-based requirements after confirming the scope and operational details.',
            ],
        ];
        $englishScore = $bilingual->score([
            'title' => $seoTitle,
            'meta_title' => $seoTitle,
            'meta_description' => $metaDescription,
            'h1' => $h1,
            'content' => $intro . ' ' . $details,
            'focus_keyword' => $h1,
        ]);
        $arabicScore = $bilingual->score([
            'title' => $arabicDefaults['seo_title_ar'],
            'meta_title' => $arabicDefaults['seo_title_ar'],
            'meta_description' => $arabicDefaults['meta_description_ar'],
            'h1' => $arabicDefaults['h1_ar'],
            'content' => $arabicDefaults['intro_content_ar'] . ' ' . $arabicDefaults['service_details_ar'],
            'focus_keyword' => $arabicDefaults['h1_ar'],
        ], 'ar');

        ProgrammaticSeoPage::create($this->filterProgrammaticData([
            'city' => $city,
            'service' => $service,
            'slug' => $slug,
            'url_path' => $urlPath,
            'slug_en' => $slug,
            'url_path_en' => $urlPath,
            'language_mode' => $languageMode,
            'status' => 'draft',
            'index_status' => 'noindex,follow',
            'seo_title' => $seoTitle,
            'seo_title_en' => $seoTitle,
            'meta_description' => $metaDescription,
            'meta_description_en' => $metaDescription,
            'meta_keywords' => $bilingual->englishProgrammaticKeywords($city, $service),
            'meta_keywords_en' => $bilingual->englishProgrammaticKeywords($city, $service),
            'h1' => $h1,
            'h1_en' => $h1,
            'intro_content' => $intro,
            'intro_content_en' => $intro,
            'service_details' => $details,
            'service_details_en' => $details,
            'benefits' => $benefits,
            'benefits_en' => $benefits,
            'industries_served' => $industries,
            'industries_served_en' => $industries,
            'faqs' => $faqs,
            'faqs_en' => $faqs,
            'cta_text' => 'Request a Quote',
            'cta_text_en' => 'Request a Quote',
            'canonical_url' => url($urlPath),
            'canonical_url_en' => url($urlPath),
            'schema_type' => 'Service',
            'slug_ar' => $slugAr,
            'url_path_ar' => $urlPathAr,
            'seo_title_ar' => $arabicDefaults['seo_title_ar'],
            'meta_description_ar' => $arabicDefaults['meta_description_ar'],
            'meta_keywords_ar' => $arabicDefaults['meta_keywords_ar'],
            'h1_ar' => $arabicDefaults['h1_ar'],
            'intro_content_ar' => $arabicDefaults['intro_content_ar'],
            'service_details_ar' => $arabicDefaults['service_details_ar'],
            'benefits_ar' => $arabicDefaults['benefits_ar'],
            'industries_served_ar' => $arabicDefaults['industries_served_ar'],
            'faqs_ar' => $arabicDefaults['faqs_ar'],
            'cta_text_ar' => $arabicDefaults['cta_text_ar'],
            'canonical_url_ar' => url($urlPathAr),
            'seo_score_en' => $englishScore,
            'seo_score_ar' => $arabicScore,
        ]));

        return [
            'created' => true,
            'title' => $h1,
        ];
    }

    public function rebuildSitemap()
    {
        try {
            Artisan::call('psfm:sitemap-generate');
            SeoAutomationSetting::current()->update(['sitemap_status' => 'Rebuilt at ' . now()->toDateTimeString()]);
            $this->recordAutomationLog('rebuild_sitemap', 'completed', 'Sitemap rebuilt from admin SEO Automation.');
        } catch (Throwable $exception) {
            report($exception);
            SeoAutomationSetting::current()->update(['sitemap_status' => 'Failed at ' . now()->toDateTimeString()]);
            $this->recordAutomationLog('rebuild_sitemap', 'failed', $exception->getMessage());

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'Sitemap rebuild failed: ' . $exception->getMessage());
        }

        return redirect()->route('backend_Seo_Automation_Index')->with('success_message', 'Sitemap rebuild requested successfully.');
    }

    public function clearCache()
    {
        try {
            foreach (['optimize:clear', 'cache:clear', 'config:clear', 'route:clear', 'view:clear'] as $command) {
                Artisan::call($command);
            }
            $this->recordAutomationLog('clear_cache', 'completed', 'Application cache cleared from SEO Automation.');
        } catch (Throwable $exception) {
            report($exception);
            $this->recordAutomationLog('clear_cache', 'failed', $exception->getMessage());

            return redirect()->route('backend_Seo_Automation_Index')
                ->with('error_message', 'Cache clear failed: ' . $exception->getMessage());
        }

        return redirect()->route('backend_Seo_Automation_Index')->with('success_message', 'Application cache cleared safely.');
    }

    public function runArabicSeoCheck(PsfmArabicSeoAuditService $auditService)
    {
        try {
            $result = $auditService->audit();
            $counts = $result['counts'] ?? [];
            $total = (int) ($counts['total_issues'] ?? 0);
            $status = $total > 0 ? 'issues_found' : 'passed';
            $message = $total > 0
                ? "Arabic SEO check completed with {$total} issue signals for review."
                : 'Arabic SEO check completed with no issue signals.';

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'arabic_seo_health' => $result,
                'last_arabic_seo_audit_at' => now(),
                'last_arabic_seo_audit_status' => $status,
                'last_arabic_seo_audit_message' => $message,
            ]));

            $this->recordAutomationLog('arabic_seo_audit', $status, $message, [
                'counts' => $counts,
                'samples' => $result['issues'] ?? [],
            ]);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $message = 'Arabic SEO check failed: ' . $exception->getMessage();

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'last_arabic_seo_audit_at' => now(),
                'last_arabic_seo_audit_status' => 'failed',
                'last_arabic_seo_audit_message' => $message,
            ]));
            $this->recordAutomationLog('arabic_seo_audit', 'failed', $message);

            return redirect()->route('backend_Seo_Automation_Index')->with('error_message', $message);
        }
    }

    public function runEnglishSeoCheck(PsfmEnglishSeoAuditService $auditService)
    {
        try {
            $result = $auditService->audit();
            $counts = $result['counts'] ?? [];
            $total = (int) ($counts['total_issues'] ?? 0);
            $status = $total > 0 ? 'issues_found' : 'passed';
            $message = $total > 0
                ? "English SEO check completed with {$total} issue signals for review. No English content was changed."
                : 'English SEO check completed with no issue signals. No English content was changed.';

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'english_seo_health' => $result,
                'last_english_seo_audit_at' => now(),
                'last_english_seo_audit_status' => $status,
                'last_english_seo_audit_message' => $message,
            ]));

            $this->recordAutomationLog('english_seo_audit', $status, $message, [
                'counts' => $counts,
                'samples' => $result['issues'] ?? [],
            ]);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $message = 'English SEO check failed: ' . $exception->getMessage();

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'last_english_seo_audit_at' => now(),
                'last_english_seo_audit_status' => 'failed',
                'last_english_seo_audit_message' => $message,
            ]));
            $this->recordAutomationLog('english_seo_audit', 'failed', $message);

            return redirect()->route('backend_Seo_Automation_Index')->with('error_message', $message);
        }
    }

    public function optimizeEnglishFields(PsfmEnglishSeoAuditService $auditService)
    {
        try {
            $result = $auditService->optimizeSafeFields();
            $updated = $result['updated'] ?? [];
            $remainingCounts = $result['audit_after']['counts'] ?? [];
            $message = 'Safe English field optimization completed. Blogs updated: '
                . (int) ($updated['blogs'] ?? 0)
                . ', city-service drafts updated: '
                . (int) ($updated['programmatic_drafts'] ?? 0)
                . ', existing values skipped: '
                . (int) ($updated['skipped_existing_values'] ?? 0)
                . '. Protected URL, canonical, sitemap, redirect, status, and index fields were not changed.';

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'english_seo_health' => $result['audit_after'] ?? null,
                'last_auto_optimization_at' => now(),
                'last_auto_optimization_status' => 'completed',
                'last_auto_optimization_message' => $message,
                'last_english_seo_audit_at' => now(),
                'last_english_seo_audit_status' => $result['audit_after']['status'] ?? 'completed',
                'last_english_seo_audit_message' => 'English SEO health refreshed after safe fill-only optimization.',
            ]));

            $this->recordAutomationLog('english_auto_optimize', 'completed', $message, [
                'updated' => $updated,
                'remaining_counts' => $remainingCounts,
                'protected_fields' => $result['protected_fields'] ?? [],
            ]);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $message = 'Safe English field optimization failed: ' . $exception->getMessage();

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'last_auto_optimization_at' => now(),
                'last_auto_optimization_status' => 'failed',
                'last_auto_optimization_message' => $message,
            ]));
            $this->recordAutomationLog('english_auto_optimize', 'failed', $message);

            return redirect()->route('backend_Seo_Automation_Index')->with('error_message', $message);
        }
    }

    public function autoOptimizeSafeIssues(PsfmArabicSeoAuditService $auditService)
    {
        try {
            $result = $auditService->optimizeSafeIssues();
            $updated = $result['updated'] ?? [];
            $message = 'Safe Arabic auto optimization completed. Blogs updated: '
                . (int) ($updated['blogs'] ?? 0)
                . ', city-service drafts updated: '
                . (int) ($updated['programmatic_drafts'] ?? 0)
                . '.';

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'arabic_seo_health' => $result['audit_after'] ?? null,
                'last_auto_optimization_at' => now(),
                'last_auto_optimization_status' => 'completed',
                'last_auto_optimization_message' => $message,
                'last_arabic_seo_audit_at' => now(),
                'last_arabic_seo_audit_status' => $result['audit_after']['status'] ?? 'completed',
                'last_arabic_seo_audit_message' => 'Arabic SEO health refreshed after safe optimization.',
            ]));

            $this->recordAutomationLog('arabic_auto_optimize', 'completed', $message, [
                'updated' => $updated,
                'remaining_counts' => $result['audit_after']['counts'] ?? [],
            ]);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $message = 'Safe Arabic auto optimization failed: ' . $exception->getMessage();

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'last_auto_optimization_at' => now(),
                'last_auto_optimization_status' => 'failed',
                'last_auto_optimization_message' => $message,
            ]));
            $this->recordAutomationLog('arabic_auto_optimize', 'failed', $message);

            return redirect()->route('backend_Seo_Automation_Index')->with('error_message', $message);
        }
    }

    public function fixDuplicateSeoNames(PsfmEnglishSeoAuditService $englishAuditService, PsfmArabicSeoAuditService $arabicAuditService)
    {
        try {
            $result = $this->fixDuplicateSeoNameFields();
            $englishHealth = $englishAuditService->audit();
            $arabicHealth = $arabicAuditService->audit();
            $updated = (int) ($result['updated_total'] ?? 0);
            $message = $updated > 0
                ? "Duplicate SEO title/H1/H2 fixer completed. {$updated} draft-only field value(s) were renamed without deleting records or changing slugs, URLs, canonicals, sitemap, redirects, status, or public routes."
                : 'Duplicate SEO title/H1/H2 fixer completed. No safe draft-only duplicate name fields needed changes.';

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'english_seo_health' => $englishHealth,
                'arabic_seo_health' => $arabicHealth,
                'last_auto_optimization_at' => now(),
                'last_auto_optimization_status' => 'completed',
                'last_auto_optimization_message' => $message,
                'last_english_seo_audit_at' => now(),
                'last_english_seo_audit_status' => $englishHealth['status'] ?? 'completed',
                'last_english_seo_audit_message' => 'English SEO health refreshed after duplicate name fixer.',
                'last_arabic_seo_audit_at' => now(),
                'last_arabic_seo_audit_status' => $arabicHealth['status'] ?? 'completed',
                'last_arabic_seo_audit_message' => 'Arabic SEO health refreshed after duplicate name fixer.',
            ]));

            $this->recordAutomationLog('duplicate_seo_name_fix', 'completed', $message, [
                'updated' => $result,
                'english_counts_after' => $englishHealth['counts'] ?? [],
                'arabic_counts_after' => $arabicHealth['counts'] ?? [],
                'guardrail' => 'Draft/noindex name fields only. No removal, publishing, slug, URL, canonical, sitemap, redirect, backlink, or public route change.',
            ]);

            return redirect()->route('backend_Seo_Automation_Index')->with('success_message', $message);
        } catch (Throwable $exception) {
            report($exception);
            $message = 'Duplicate SEO title/H1 fixer failed: ' . $exception->getMessage();

            SeoAutomationSetting::current()->update($this->filterSettingData([
                'last_auto_optimization_at' => now(),
                'last_auto_optimization_status' => 'failed',
                'last_auto_optimization_message' => $message,
            ]));
            $this->recordAutomationLog('duplicate_seo_name_fix', 'failed', $message);

            return redirect()->route('backend_Seo_Automation_Index')->with('error_message', $message);
        }
    }

    private function lines(string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n|,/', $value) ?: [])
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    private function fixDuplicateSeoNameFields(): array
    {
        $result = [
            'updated_total' => 0,
            'blogs' => 0,
            'programmatic_drafts' => 0,
            'h2_headings' => 0,
            'skipped_protected_records' => 0,
            'fields' => [],
        ];

        if (Schema::hasTable('blogs')) {
            foreach (['title', 'meta_title', 'h1', 'title_ar', 'meta_title_ar', 'h1_ar'] as $column) {
                if (!Schema::hasColumn('blogs', $column)) {
                    continue;
                }

                $fieldResult = $this->fixDuplicateBlogNameColumn($column);
                $result['updated_total'] += $fieldResult['updated'];
                $result['blogs'] += $fieldResult['updated'];
                $result['skipped_protected_records'] += $fieldResult['skipped_protected'];
                $result['fields']["blogs.{$column}"] = $fieldResult;
            }

            foreach (['description', 'description_ar'] as $column) {
                if (!Schema::hasColumn('blogs', $column)) {
                    continue;
                }

                $fieldResult = $this->fixDuplicateBlogH2Column($column);
                $result['updated_total'] += $fieldResult['updated'];
                $result['blogs'] += $fieldResult['updated'];
                $result['h2_headings'] += $fieldResult['updated'];
                $result['skipped_protected_records'] += $fieldResult['skipped_protected'];
                $result['fields']["blogs.{$column}.h2"] = $fieldResult;
            }
        }

        if (Schema::hasTable('programmatic_seo_pages')) {
            foreach (['seo_title', 'seo_title_en', 'h1', 'h1_en', 'seo_title_ar', 'h1_ar'] as $column) {
                if (!Schema::hasColumn('programmatic_seo_pages', $column)) {
                    continue;
                }

                $fieldResult = $this->fixDuplicateProgrammaticNameColumn($column);
                $result['updated_total'] += $fieldResult['updated'];
                $result['programmatic_drafts'] += $fieldResult['updated'];
                $result['skipped_protected_records'] += $fieldResult['skipped_protected'];
                $result['fields']["programmatic_seo_pages.{$column}"] = $fieldResult;
            }

            foreach (['intro_content', 'intro_content_en', 'intro_content_ar', 'service_details', 'service_details_en', 'service_details_ar'] as $column) {
                if (!Schema::hasColumn('programmatic_seo_pages', $column)) {
                    continue;
                }

                $fieldResult = $this->fixDuplicateProgrammaticH2Column($column);
                $result['updated_total'] += $fieldResult['updated'];
                $result['programmatic_drafts'] += $fieldResult['updated'];
                $result['h2_headings'] += $fieldResult['updated'];
                $result['skipped_protected_records'] += $fieldResult['skipped_protected'];
                $result['fields']["programmatic_seo_pages.{$column}.h2"] = $fieldResult;
            }
        }

        return $result;
    }

    private function fixDuplicateBlogH2Column(string $column): array
    {
        $result = ['updated' => 0, 'records_checked' => 0, 'skipped_protected' => 0];

        Blog::query()
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->orderBy('id')
            ->chunkById(50, function ($blogs) use ($column, &$result) {
                foreach ($blogs as $blog) {
                    $result['records_checked']++;

                    if (!$this->blogCanReceiveSafeNameFix($blog)) {
                        $result['skipped_protected']++;
                        continue;
                    }

                    $updatedHtml = $this->renameDuplicateH2Headings((string) $blog->{$column}, Str::endsWith($column, '_ar'));

                    if ($updatedHtml === (string) $blog->{$column}) {
                        continue;
                    }

                    $blog->{$column} = $updatedHtml;
                    $blog->save();
                    $result['updated']++;
                }
            });

        return $result;
    }

    private function fixDuplicateProgrammaticH2Column(string $column): array
    {
        $result = ['updated' => 0, 'records_checked' => 0, 'skipped_protected' => 0];

        ProgrammaticSeoPage::query()
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->orderBy('id')
            ->chunkById(50, function ($pages) use ($column, &$result) {
                foreach ($pages as $page) {
                    $result['records_checked']++;

                    if (!$this->programmaticCanReceiveSafeNameFix($page)) {
                        $result['skipped_protected']++;
                        continue;
                    }

                    $updatedHtml = $this->renameDuplicateH2Headings((string) $page->{$column}, Str::endsWith($column, '_ar'));

                    if ($updatedHtml === (string) $page->{$column}) {
                        continue;
                    }

                    $page->{$column} = $updatedHtml;
                    $page->save();
                    $result['updated']++;
                }
            });

        return $result;
    }

    private function renameDuplicateH2Headings(string $html, bool $isArabic): string
    {
        if (!Str::contains(Str::lower($html), '<h2')) {
            return $html;
        }

        $seen = [];

        return (string) preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/isu', function (array $matches) use (&$seen, $isArabic) {
            $plain = trim((string) preg_replace('/\s+/u', ' ', strip_tags($matches[2])));
            $key = Str::lower($plain);

            if ($key === '') {
                return $matches[0];
            }

            $seen[$key] = ($seen[$key] ?? 0) + 1;

            if ($seen[$key] === 1) {
                return $matches[0];
            }

            $suffix = $isArabic
                ? ' - تفصيل النطاق ' . $seen[$key]
                : ' - Scope Detail ' . $seen[$key];
            $replacement = e(Str::limit($plain . $suffix, 180, ''));

            return '<h2' . $matches[1] . '>' . $replacement . '</h2>';
        }, $html);
    }

    private function fixDuplicateBlogNameColumn(string $column): array
    {
        $result = ['updated' => 0, 'groups' => 0, 'skipped_protected' => 0];
        $groups = Blog::query()
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->selectRaw("LOWER(TRIM({$column})) as duplicate_value, COUNT(*) as aggregate")
            ->groupBy('duplicate_value')
            ->having('aggregate', '>', 1)
            ->pluck('duplicate_value')
            ->all();

        foreach ($groups as $duplicateValue) {
            $result['groups']++;
            $records = Blog::query()
                ->whereRaw("LOWER(TRIM({$column})) = ?", [$duplicateValue])
                ->orderBy('id')
                ->get();
            $keepFirst = true;

            foreach ($records as $record) {
                if ($keepFirst) {
                    $keepFirst = false;
                    continue;
                }

                if (!$this->blogCanReceiveSafeNameFix($record)) {
                    $result['skipped_protected']++;
                    continue;
                }

                $value = $this->uniqueBlogNameValue($record, $column);
                $record->{$column} = $value;
                $record->save();
                $result['updated']++;
            }
        }

        return $result;
    }

    private function fixDuplicateProgrammaticNameColumn(string $column): array
    {
        $result = ['updated' => 0, 'groups' => 0, 'skipped_protected' => 0];
        $groups = ProgrammaticSeoPage::query()
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->selectRaw("LOWER(TRIM({$column})) as duplicate_value, COUNT(*) as aggregate")
            ->groupBy('duplicate_value')
            ->having('aggregate', '>', 1)
            ->pluck('duplicate_value')
            ->all();

        foreach ($groups as $duplicateValue) {
            $result['groups']++;
            $records = ProgrammaticSeoPage::query()
                ->whereRaw("LOWER(TRIM({$column})) = ?", [$duplicateValue])
                ->orderBy('id')
                ->get();
            $keepFirst = true;

            foreach ($records as $record) {
                if ($keepFirst) {
                    $keepFirst = false;
                    continue;
                }

                if (!$this->programmaticCanReceiveSafeNameFix($record)) {
                    $result['skipped_protected']++;
                    continue;
                }

                $value = $this->uniqueProgrammaticNameValue($record, $column);
                $record->{$column} = $value;
                $record->save();
                $result['updated']++;
            }
        }

        return $result;
    }

    private function blogCanReceiveSafeNameFix(Blog $blog): bool
    {
        $isGeneratedDraft = Schema::hasColumn('blogs', 'is_generated_draft') && (bool) ($blog->is_generated_draft ?? false);
        $isUnpublished = (string) ($blog->status ?? '0') !== '1';

        return $isGeneratedDraft || $isUnpublished;
    }

    private function programmaticCanReceiveSafeNameFix(ProgrammaticSeoPage $page): bool
    {
        $status = Str::lower((string) ($page->status ?? 'draft'));
        $indexStatus = Str::lower((string) ($page->index_status ?? 'noindex,follow'));

        return $status !== 'published' && Str::contains($indexStatus, 'noindex');
    }

    private function uniqueBlogNameValue(Blog $blog, string $column): string
    {
        $isArabic = Str::endsWith($column, '_ar');
        $baseTitle = trim((string) ($isArabic ? ($blog->title_ar ?? '') : ($blog->title ?? '')));
        $fallback = $isArabic
            ? 'مسودة مراجعة خدمات PSFM في السعودية'
            : 'PSFM Saudi Facility Services Review Draft';
        $topic = $baseTitle !== '' ? preg_replace('/\s*\|\s*PSFM.*$/iu', '', $baseTitle) : $fallback;
        $topic = preg_replace('/\s*-\s*Review Angle\s+\d+(?:\s+\d+)?$/iu', '', (string) $topic) ?: $topic;
        $topic = preg_replace('/\s*-\s*زاوية مراجعة رقم\s+\d+(?:\s+\d+)?$/u', '', (string) $topic) ?: $topic;
        $suffix = $isArabic
            ? ' - زاوية مراجعة رقم ' . $blog->id
            : ' - Review Angle ' . $blog->id;
        $brand = $isArabic ? ' | PSFM السعودية' : ' | PSFM Saudi Arabia';
        $candidate = in_array($column, ['meta_title', 'meta_title_ar'], true)
            ? Str::limit($topic . $suffix . $brand, $isArabic ? 82 : 75, '')
            : Str::limit($topic . $suffix, 255, '');
        $counter = 2;

        while ($this->blogNameValueExists($column, $candidate, (int) $blog->id)) {
            $candidate = in_array($column, ['meta_title', 'meta_title_ar'], true)
                ? Str::limit($topic . $suffix . " {$counter}" . $brand, $isArabic ? 82 : 75, '')
                : Str::limit($topic . $suffix . " {$counter}", 255, '');
            $counter++;
        }

        return $candidate;
    }

    private function uniqueProgrammaticNameValue(ProgrammaticSeoPage $page, string $column): string
    {
        $isArabic = Str::endsWith($column, '_ar');
        $bilingual = app(PsfmBilingualSeoContentService::class);
        $city = trim((string) ($page->city ?: 'Saudi Arabia'));
        $service = trim((string) ($page->service ?: 'Facility Management'));
        $cityAr = $bilingual->arabicCity($city);
        $serviceAr = $bilingual->arabicService($service);
        $base = $isArabic
            ? "{$serviceAr} في {$cityAr}"
            : "{$service} in {$city}";
        $suffix = $isArabic
            ? ' - صفحة مراجعة رقم ' . $page->id
            : ' - Review Page ' . $page->id;
        $brand = $isArabic ? ' | PSFM السعودية' : ' | PSFM Saudi Arabia';
        $candidate = Str::contains($column, 'seo_title')
            ? Str::limit($base . $suffix . $brand, $isArabic ? 82 : 75, '')
            : Str::limit($base . $suffix, 180, '');
        $counter = 2;

        while ($this->programmaticNameValueExists($column, $candidate, (int) $page->id)) {
            $candidate = Str::contains($column, 'seo_title')
                ? Str::limit($base . $suffix . " {$counter}" . $brand, $isArabic ? 82 : 75, '')
                : Str::limit($base . $suffix . " {$counter}", 180, '');
            $counter++;
        }

        return $candidate;
    }

    private function blogNameValueExists(string $column, string $value, int $exceptId): bool
    {
        return Blog::query()
            ->where('id', '<>', $exceptId)
            ->whereRaw("LOWER(TRIM({$column})) = ?", [Str::lower(trim($value))])
            ->exists();
    }

    private function programmaticNameValueExists(string $column, string $value, int $exceptId): bool
    {
        return ProgrammaticSeoPage::query()
            ->where('id', '<>', $exceptId)
            ->whereRaw("LOWER(TRIM({$column})) = ?", [Str::lower(trim($value))])
            ->exists();
    }

    private function englishFallbackTopicTitle(array $data, string $titleAr): string
    {
        $service = trim((string) ($data['category'] ?? $data['target_service_slug'] ?? 'PSFM service'));
        $city = trim((string) ($data['target_city'] ?? 'Saudi Arabia'));
        $hash = substr(sha1($titleAr . '|' . $service . '|' . $city), 0, 8);

        return Str::limit("Arabic SEO Draft - {$service} - {$city} - {$hash}", 255, '');
    }

    private function aiTopicAgentSuggestion(SeoAutomationSetting $settings, PsfmBilingualSeoContentService $bilingual, OpenAiResponsesClient $openAi): array
    {
        $aiSuggestion = $this->generateAiTopicSuggestionWithOpenAi($settings, $openAi);

        if (!empty($aiSuggestion)) {
            $normalized = $this->normalizeAiTopicSuggestion($aiSuggestion, $settings, $bilingual, 'openai_agent');

            if (!$this->topicCandidateExists($normalized['title'], $normalized['title_ar'], $normalized['suggested_slug'])) {
                return $normalized;
            }
        }

        return $this->fallbackAiTopicSuggestion($settings, $bilingual);
    }

    private function generateAiTopicSuggestionWithOpenAi(SeoAutomationSetting $settings, OpenAiResponsesClient $openAi): array
    {
        if (blank(config('psfm_ai.api_key'))) {
            return [];
        }

        $recentBlogs = Blog::latest('id')->limit(35)->get(['title', 'slug']);
        $recentTopics = SeoTopicQueue::latest('id')->limit(35)->get(['title', 'slug']);
        $services = $this->defaultTopicServices();
        $cities = $this->defaultTopicCities($settings);

        $response = $openAi->create([
            'model' => config('psfm_ai.models.seo', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'You are PSFM AI Topic Agent for Saudi Arabia facility management SEO. Return JSON only. Create one English and Arabic blog topic prefill for admin review. Do not publish, do not create a blog, do not change slugs, routes, sitemap, canonicals, redirects, backlinks, Google profile data, or public content. Avoid duplicate titles and slugs from the provided recent records. Use premium Saudi/GCC corporate wording and avoid unsupported claims.',
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'business' => 'Premium Support Facility Management Ltd, Saudi Arabia',
                        'objective' => 'Prepare one bilingual admin-reviewed SEO blog topic that can be added to the queue after human review.',
                        'approved_services' => $services,
                        'target_cities' => $cities,
                        'settings_keywords' => array_slice((array) $settings->keyword_list, 0, 20),
                        'recent_existing_blogs' => $recentBlogs->map(fn (Blog $blog) => [
                            'title' => $blog->title,
                            'slug' => $blog->slug,
                        ])->values()->all(),
                        'recent_existing_topics' => $recentTopics->map(fn (SeoTopicQueue $topic) => [
                            'title' => $topic->title,
                            'slug' => $topic->slug,
                        ])->values()->all(),
                        'required_fields' => [
                            'title',
                            'title_ar',
                            'focus_keyword',
                            'focus_keyword_ar',
                            'secondary_keywords',
                            'secondary_keywords_ar',
                            'target_service_slug',
                            'target_city',
                            'category',
                            'category_ar',
                            'image_brief',
                            'image_alt_text',
                        ],
                        'guardrails' => [
                            'English and Arabic only.',
                            'No fake rankings, guaranteed availability, unsupported certifications, or client names.',
                            'Use one approved service slug only.',
                            'Make the title specific enough to avoid duplicate SEO topics.',
                            'Image brief must describe approved PSFM-safe facility, manpower, cleaning, or maintenance visuals without client logos, faces, private sites, or unsupported claims.',
                        ],
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
            ],
            'text' => $openAi->jsonSchemaTextFormat('psfm_ai_topic_prefill', [
                'type' => 'object',
                'additionalProperties' => false,
                'properties' => [
                    'title' => ['type' => 'string'],
                    'title_ar' => ['type' => 'string'],
                    'focus_keyword' => ['type' => 'string'],
                    'focus_keyword_ar' => ['type' => 'string'],
                    'secondary_keywords' => ['type' => 'string'],
                    'secondary_keywords_ar' => ['type' => 'string'],
                    'target_service_slug' => ['type' => 'string'],
                    'target_city' => ['type' => 'string'],
                    'category' => ['type' => 'string'],
                    'category_ar' => ['type' => 'string'],
                    'image_brief' => ['type' => 'string'],
                    'image_alt_text' => ['type' => 'string'],
                ],
                'required' => [
                    'title',
                    'title_ar',
                    'focus_keyword',
                    'focus_keyword_ar',
                    'secondary_keywords',
                    'secondary_keywords_ar',
                    'target_service_slug',
                    'target_city',
                    'category',
                    'category_ar',
                    'image_brief',
                    'image_alt_text',
                ],
            ]),
            'max_output_tokens' => min(900, (int) config('psfm_ai.max_output_tokens', 420) + 300),
        ], (string) config('psfm_ai.reasoning_effort', 'low'), [
            'workflow' => 'seo_topic_ai_prefill',
            'timeout' => config('psfm_ai.structured.timeout', config('psfm_ai.timeout', 12)),
            'prompt_cache_key' => 'psfm-seo-topic-prefill-v1',
        ]);

        $structured = is_array($response) ? $openAi->structuredOutput($response) : null;

        return is_array($structured) ? $structured : [];
    }

    private function normalizeAiTopicSuggestion(array $data, SeoAutomationSetting $settings, PsfmBilingualSeoContentService $bilingual, string $source): array
    {
        $service = collect($this->defaultTopicServices())
            ->firstWhere('slug', trim((string) ($data['target_service_slug'] ?? '')))
            ?: $this->defaultTopicServices()[0];
        $city = Str::limit(trim((string) ($data['target_city'] ?? '')), 120, '') ?: $this->firstSettingValue((array) $settings->target_cities, 'Jeddah');
        $serviceLabel = $service['label'];
        $serviceAr = $bilingual->arabicService($serviceLabel);
        $cityAr = $bilingual->arabicCity($city);
        $title = Str::limit(trim((string) ($data['title'] ?? '')), 255, '') ?: "{$serviceLabel} Planning Checklist for {$city} Facilities";
        $titleAr = Str::limit(trim((string) ($data['title_ar'] ?? '')), 255, '') ?: "{$serviceAr} في {$cityAr}: قائمة مراجعة للمنشآت";
        $slug = $this->uniqueTopicSuggestionSlug($title);
        $imageBrief = trim((string) ($data['image_brief'] ?? ''));
        $imageAlt = trim((string) ($data['image_alt_text'] ?? ''));

        return [
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
            'title' => $title,
            'title_ar' => $titleAr,
            'suggested_slug' => $slug,
            'focus_keyword' => Str::limit(trim((string) ($data['focus_keyword'] ?? '')), 255, '') ?: Str::lower("{$serviceLabel} in {$city}"),
            'focus_keyword_ar' => Str::limit(trim((string) ($data['focus_keyword_ar'] ?? '')), 255, '') ?: "{$serviceAr} في {$cityAr}",
            'secondary_keywords' => Str::limit(trim((string) ($data['secondary_keywords'] ?? '')), 1000, '') ?: implode(', ', [
                "{$serviceLabel} Saudi Arabia",
                "{$serviceLabel} {$city}",
                'facility support services KSA',
                'commercial facility management Saudi Arabia',
                'PSFM Saudi Arabia',
            ]),
            'secondary_keywords_ar' => Str::limit(trim((string) ($data['secondary_keywords_ar'] ?? '')), 1000, '') ?: implode('، ', [
                "{$serviceAr} في السعودية",
                "{$serviceAr} في {$cityAr}",
                'خدمات إدارة مرافق في السعودية',
                'دعم مرافق تجارية وصناعية',
                'PSFM السعودية',
            ]),
            'target_service_slug' => $service['slug'],
            'target_city' => $city,
            'category' => Str::limit(trim((string) ($data['category'] ?? '')), 120, '') ?: $service['category'],
            'category_ar' => Str::limit(trim((string) ($data['category_ar'] ?? '')), 120, '') ?: $serviceAr,
            'image_brief' => Str::limit($imageBrief !== '' ? $imageBrief : "Create a clean corporate facility management image for {$serviceLabel} in {$city}: PSFM-safe office, maintenance, cleaning, or operations setting, no client logos, no identifiable faces, no unsafe site conditions, premium Saudi/GCC business tone.", 1000, ''),
            'image_alt_text' => Str::limit($imageAlt !== '' ? $imageAlt : "{$serviceLabel} support for facilities in {$city} by PSFM Saudi Arabia", 180, ''),
            'ai_prefill_source' => $source,
        ];
    }

    private function fallbackAiTopicSuggestion(SeoAutomationSetting $settings, PsfmBilingualSeoContentService $bilingual): array
    {
        $services = $this->defaultTopicServices();
        $cities = $this->defaultTopicCities($settings);
        $angles = [
            'Procurement Checklist',
            'Operations Planning Guide',
            'Facility Manager Review Guide',
            'Contract Scope Checklist',
            'Service Readiness Guide',
        ];

        foreach ($cities as $city) {
            foreach ($services as $service) {
                foreach ($angles as $angle) {
                    $serviceAr = $bilingual->arabicService($service['label']);
                    $cityAr = $bilingual->arabicCity($city);
                    $title = "{$service['label']} {$angle} for {$city} Facilities";
                    $titleAr = "{$serviceAr} في {$cityAr}: دليل مراجعة للمنشآت";
                    $slug = $this->uniqueTopicSuggestionSlug($title);

                    if ($this->topicCandidateExists($title, $titleAr, $slug)) {
                        continue;
                    }

                    return $this->normalizeAiTopicSuggestion([
                        'title' => $title,
                        'title_ar' => $titleAr,
                        'focus_keyword' => Str::lower("{$service['label']} in {$city}"),
                        'focus_keyword_ar' => "{$serviceAr} في {$cityAr}",
                        'secondary_keywords' => implode(', ', [
                            "{$service['label']} Saudi Arabia",
                            "{$service['label']} {$city}",
                            'facility support services KSA',
                            'commercial facility management Saudi Arabia',
                            'PSFM Saudi Arabia',
                        ]),
                        'secondary_keywords_ar' => implode('، ', [
                            "{$serviceAr} في السعودية",
                            "{$serviceAr} في {$cityAr}",
                            'شركة إدارة مرافق في السعودية',
                            'دعم مرافق تجارية وصناعية',
                            'PSFM السعودية',
                        ]),
                        'target_service_slug' => $service['slug'],
                        'target_city' => $city,
                        'category' => $service['category'],
                        'category_ar' => $serviceAr,
                        'image_brief' => "Create a clean corporate facility management image for {$service['label']} in {$city}: professional site support, maintenance or service team context, no client logos, no identifiable faces, no private site details, no unsafe work conditions.",
                        'image_alt_text' => "{$service['label']} support for facilities in {$city} by PSFM Saudi Arabia",
                    ], $settings, $bilingual, 'rule_based_agent');
                }
            }
        }

        $hash = substr(sha1(now()->toDateTimeString()), 0, 6);

        return $this->normalizeAiTopicSuggestion([
            'title' => "Facility Management Review Guide for Saudi Facilities {$hash}",
            'title_ar' => "دليل مراجعة إدارة المرافق في السعودية {$hash}",
            'target_city' => 'Jeddah',
            'target_service_slug' => 'facilities-management',
            'image_brief' => 'Create a clean corporate PSFM facility management image for Saudi business operations: office, maintenance, cleaning, or site coordination context, no client logos, no identifiable faces, no unsafe work conditions.',
            'image_alt_text' => 'PSFM facility management support for Saudi business operations',
        ], $settings, $bilingual, 'rule_based_agent');
    }

    private function topicCandidateExists(string $title, string $titleAr, string $slug): bool
    {
        $title = Str::lower(trim($title));
        $titleAr = Str::lower(trim($titleAr));
        $slug = Str::lower(trim($slug));

        if ($title !== '' && SeoTopicQueue::whereRaw('LOWER(title) = ?', [$title])->exists()) {
            return true;
        }

        if ($slug !== '' && SeoTopicQueue::whereRaw('LOWER(slug) = ?', [$slug])->exists()) {
            return true;
        }

        if ($titleAr !== '' && Schema::hasColumn('seo_topic_queues', 'title_ar') && SeoTopicQueue::whereRaw('LOWER(title_ar) = ?', [$titleAr])->exists()) {
            return true;
        }

        $blogDuplicate = Blog::query()
            ->where(function ($query) use ($title, $titleAr, $slug) {
                if ($title !== '') {
                    $query->orWhereRaw('LOWER(title) = ?', [$title])
                        ->orWhereRaw('LOWER(meta_title) = ?', [Str::lower($title . ' | PSFM Saudi Arabia')]);
                }

                if ($slug !== '') {
                    $query->orWhereRaw('LOWER(slug) = ?', [$slug]);
                }

                if ($titleAr !== '' && Schema::hasColumn('blogs', 'title_ar')) {
                    $query->orWhereRaw('LOWER(title_ar) = ?', [$titleAr]);
                }
            })
            ->exists();

        return $blogDuplicate;
    }

    private function uniqueTopicSuggestionSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'seo-topic';
        $candidate = $base;
        $counter = 2;

        while ($this->topicCandidateExists('', '', $candidate)) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function firstSettingValue(array $values, string $fallback): string
    {
        return trim((string) collect($values)->filter()->first()) ?: $fallback;
    }

    private function defaultTopicCities(SeoAutomationSetting $settings): array
    {
        $cities = collect((array) $settings->target_cities)
            ->map(fn ($city) => trim((string) $city))
            ->filter()
            ->values()
            ->all();

        return !empty($cities) ? $cities : ['Jeddah', 'Riyadh', 'Dammam', 'Makkah', 'Madinah'];
    }

    private function defaultTopicServices(): array
    {
        return [
            ['slug' => 'facilities-management', 'label' => 'Facility Management', 'category' => 'Facility Management'],
            ['slug' => 'manpower-supply-services', 'label' => 'Manpower Supply', 'category' => 'Manpower'],
            ['slug' => 'specialized-cleaning-services', 'label' => 'Commercial Cleaning Services', 'category' => 'Cleaning'],
            ['slug' => 'soft-services-housekeeping', 'label' => 'Housekeeping Services', 'category' => 'Soft Services'],
            ['slug' => 'maintenance-operation-services', 'label' => 'Maintenance and Operations Services', 'category' => 'Maintenance'],
            ['slug' => 'mep-contracting', 'label' => 'Electrical and MEP Maintenance', 'category' => 'MEP Maintenance'],
            ['slug' => 'civil-construction', 'label' => 'Civil Works and Renovation Support', 'category' => 'Civil Works'],
            ['slug' => 'industrial-services', 'label' => 'Industrial Facility Management', 'category' => 'Industrial Services'],
        ];
    }

    private function uniqueTopicSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'seo-topic';
        $slug = $base;
        $counter = 2;

        while (SeoTopicQueue::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function uniqueTopicSlugAr(string $slug): string
    {
        if (!Schema::hasColumn('seo_topic_queues', 'slug_ar')) {
            return $slug;
        }

        $base = trim($slug) ?: 'seo-topic-ar';
        $candidate = $base;
        $counter = 2;

        while (SeoTopicQueue::where('slug_ar', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function faqLines(string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $value) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function (string $line) {
                [$question, $answer] = array_pad(explode('|', $line, 2), 2, '');

                return [
                    'question' => trim($question),
                    'answer' => trim($answer),
                ];
            })
            ->filter(fn ($faq) => $faq['question'] !== '' && $faq['answer'] !== '')
            ->values()
            ->all();
    }

    private function programmaticUrlExists(string $slug, string $urlPath, ?string $slugAr, ?string $urlPathAr): bool
    {
        $query = ProgrammaticSeoPage::where('slug', $slug)->orWhere('url_path', $urlPath);

        if (Schema::hasColumn('programmatic_seo_pages', 'slug_en')) {
            $query->orWhere('slug_en', $slug);
        }

        if (Schema::hasColumn('programmatic_seo_pages', 'url_path_en')) {
            $query->orWhere('url_path_en', $urlPath);
        }

        if ($slugAr && Schema::hasColumn('programmatic_seo_pages', 'slug_ar')) {
            $query->orWhere('slug_ar', $slugAr);
        }

        if ($urlPathAr && Schema::hasColumn('programmatic_seo_pages', 'url_path_ar')) {
            $query->orWhere('url_path_ar', $urlPathAr);
        }

        return $query->exists();
    }

    private function programmaticTitleExists(?string $seoTitle, ?string $h1, ?string $seoTitleAr, ?string $h1Ar): bool
    {
        return ProgrammaticSeoPage::query()
            ->where(function ($query) use ($seoTitle, $h1, $seoTitleAr, $h1Ar) {
                if ($seoTitle) {
                    $query->orWhereRaw('LOWER(seo_title) = ?', [Str::lower($seoTitle)]);

                    if (Schema::hasColumn('programmatic_seo_pages', 'seo_title_en')) {
                        $query->orWhereRaw('LOWER(seo_title_en) = ?', [Str::lower($seoTitle)]);
                    }
                }

                if ($h1) {
                    $query->orWhereRaw('LOWER(h1) = ?', [Str::lower($h1)]);

                    if (Schema::hasColumn('programmatic_seo_pages', 'h1_en')) {
                        $query->orWhereRaw('LOWER(h1_en) = ?', [Str::lower($h1)]);
                    }
                }

                if ($seoTitleAr && Schema::hasColumn('programmatic_seo_pages', 'seo_title_ar')) {
                    $query->orWhereRaw('LOWER(seo_title_ar) = ?', [Str::lower($seoTitleAr)]);
                }

                if ($h1Ar && Schema::hasColumn('programmatic_seo_pages', 'h1_ar')) {
                    $query->orWhereRaw('LOWER(h1_ar) = ?', [Str::lower($h1Ar)]);
                }
            })
            ->exists();
    }

    private function uniqueProgrammaticSlugAr(string $slug): string
    {
        if (!Schema::hasColumn('programmatic_seo_pages', 'slug_ar')) {
            return $slug;
        }

        $base = trim($slug) ?: 'صفحة-خدمة';
        $candidate = $base;
        $counter = 2;

        while (ProgrammaticSeoPage::where('slug_ar', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function uniqueProgrammaticPathAr(string $path): string
    {
        if (!Schema::hasColumn('programmatic_seo_pages', 'url_path_ar')) {
            return $path;
        }

        $base = '/' . ltrim($path, '/');
        $candidate = $base;
        $counter = 2;

        while (ProgrammaticSeoPage::where('url_path_ar', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function filterTopicData(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column) => Schema::hasColumn('seo_topic_queues', $column))
            ->all();
    }

    private function filterProgrammaticData(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column) => Schema::hasColumn('programmatic_seo_pages', $column))
            ->all();
    }

    private function filterSettingData(array $data): array
    {
        return collect($data)
            ->filter(fn ($value, string $column) => Schema::hasColumn('seo_automation_settings', $column))
            ->all();
    }

    private function defaultEnglishSeoHealth(array $health): array
    {
        return array_replace_recursive([
            'checked_at' => null,
            'status' => 'not_run',
            'scope' => 'english_audit_only',
            'counts' => [
                'missing_english_blog_fields' => 0,
                'missing_english_programmatic_fields' => 0,
                'duplicate_english_titles' => 0,
                'duplicate_english_slugs' => 0,
                'weak_title_meta' => 0,
                'english_sitemap_issues' => 0,
                'draft_noindex_mismatches' => 0,
                'canonical_hreflang_issues' => 0,
                'total_issues' => 0,
            ],
            'issues' => [
                'missing_blogs' => [],
                'missing_programmatic_pages' => [],
                'duplicate_english_titles' => [],
                'duplicate_english_slugs' => [],
                'weak_title_meta' => [],
                'sitemap_eligibility' => [],
                'draft_noindex_mismatches' => [],
                'canonical_hreflang' => [],
            ],
        ], $health);
    }

    private function defaultArabicSeoHealth(array $health): array
    {
        return array_replace_recursive([
            'checked_at' => null,
            'status' => 'not_run',
            'counts' => [
                'missing_arabic_blog_fields' => 0,
                'missing_arabic_programmatic_fields' => 0,
                'duplicate_arabic_titles' => 0,
                'duplicate_arabic_slugs' => 0,
                'english_leakage' => 0,
                'arabic_sitemap_issues' => 0,
                'content_table_gaps' => 0,
                'total_issues' => 0,
            ],
            'issues' => [
                'missing_blogs' => [],
                'missing_programmatic_pages' => [],
                'duplicate_arabic_titles' => [],
                'duplicate_arabic_slugs' => [],
                'english_leakage' => [],
                'sitemap_eligibility' => [],
                'content_tables' => [],
            ],
        ], $health);
    }

    private function fallbackSeoAiAssist(SeoAutomationSetting $settings, array $englishSeoHealth, array $arabicSeoHealth): array
    {
        $englishIssues = (int) data_get($englishSeoHealth, 'counts.total_issues', 0);
        $arabicIssues = (int) data_get($arabicSeoHealth, 'counts.total_issues', 0);
        $queuedTopics = Schema::hasTable('seo_topic_queues')
            ? SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count()
            : 0;
        $draftsAwaitingReview = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 0)->count()
            : 0;
        $programmaticDrafts = Schema::hasTable('programmatic_seo_pages')
            ? ProgrammaticSeoPage::where('status', 'draft')->count()
            : 0;
        $publishedGenerated = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 1)->count()
            : 0;
        $recentFailures = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('status', 'failed')->where('created_at', '>=', now()->subDays(7))->count()
            : 0;
        $score = max(0, min(100, 80 - min(30, $englishIssues + $arabicIssues) - min(20, $recentFailures * 5)));

        return [
            'score' => $score,
            'tone' => $score >= 80 ? 'success' : ($score >= 55 ? 'warning' : 'danger'),
            'label' => $score >= 80 ? 'Ready' : ($score >= 55 ? 'Needs Review' : 'Action Required'),
            'summary' => 'AI SEO Assist is temporarily using safe fallback guidance. SEO Automation remains available for checks, safe field optimization, draft review, and sitemap actions.',
            'ai_configured' => false,
            'latest_ai_recommendation' => null,
            'metrics' => [
                'queued_topics' => $queuedTopics,
                'drafts_waiting_review' => $draftsAwaitingReview,
                'programmatic_drafts' => $programmaticDrafts,
                'published_generated' => $publishedGenerated,
                'recent_failures' => $recentFailures,
                'english_issue_signals' => $englishIssues,
                'arabic_issue_signals' => $arabicIssues,
            ],
            'next_actions' => [
                'Run English and Arabic SEO checks before publishing new generated content.',
                'Use safe field optimization only for blank English or Arabic fields.',
                'Keep generated drafts in admin review until leadership approves publication.',
            ],
            'guardrails' => [
                $settings->auto_publish_enabled
                    ? 'Risk: auto-publish is on. Keep human approval for premium PSFM content.'
                    : 'Safe: generated content remains draft/noindex until an admin publishes it.',
                'Protect existing routes, slugs, canonicals, redirects, sitemap URLs, and approved metadata.',
                'Do not add unsupported claims, fake ratings, guaranteed availability, or unverified certifications.',
            ],
            'content_opportunities' => [
                ['title' => 'Facility Management in Jeddah', 'intent' => 'Corporate quotation intent', 'priority' => 'High'],
                ['title' => 'Cleaning Services in Jeddah', 'intent' => 'Commercial service enquiry intent', 'priority' => 'High'],
                ['title' => 'Manpower Supply in Saudi Arabia', 'intent' => 'Monthly contract and workforce planning intent', 'priority' => 'Medium'],
            ],
            'ai_assets' => [
                [
                    'asset' => 'SEO Draft Queue',
                    'purpose' => 'Create safe English and Arabic draft/noindex content for admin review.',
                    'status' => $queuedTopics > 0 ? "{$queuedTopics} queued topic(s)" : 'Queue needs approved topics',
                    'next_step' => $queuedTopics > 0 ? 'Generate one draft and review quality.' : 'Reload the approved PSFM topic queue.',
                    'safety' => 'No auto-publish from fallback guidance.',
                ],
                [
                    'asset' => 'Backlink Prospect List',
                    'purpose' => 'Prepare authority-building ideas for manual quality review.',
                    'status' => 'Review-only',
                    'next_step' => 'Approve each prospect manually before outreach.',
                    'safety' => 'No automated backlink creation.',
                ],
                [
                    'asset' => 'Campaign and GBP Posts',
                    'purpose' => 'Draft local Jeddah service messages for marketing review.',
                    'status' => 'Manual approval',
                    'next_step' => 'Use Campaign Studio and publish only approved copy.',
                    'safety' => 'No automatic public posting.',
                ],
            ],
            'authority_opportunities' => [
                [
                    'opportunity' => 'Saudi facility management citation cleanup',
                    'target_page' => 'Home / About / Contact',
                    'channel' => 'Business directories and local citations',
                    'quality_check' => 'Confirm PSFM name, Jeddah address, phone, website, and category match the official profile.',
                    'owner' => 'SEO / Admin',
                    'priority' => 'High',
                    'guardrail' => 'No duplicate profiles, fake branches, paid link schemes, or keyword-stuffed names.',
                ],
                [
                    'opportunity' => 'Jeddah service partner mentions',
                    'target_page' => 'Facility management, cleaning, manpower, and maintenance service pages',
                    'channel' => 'Client, vendor, supplier, and association websites',
                    'quality_check' => 'Request a natural brand mention only where a real relationship exists.',
                    'owner' => 'Sales / Operations',
                    'priority' => 'High',
                    'guardrail' => 'No automated outreach, fake partnerships, or guaranteed ranking claims.',
                ],
                [
                    'opportunity' => 'Case study and project proof references',
                    'target_page' => 'Projects, clients, and service proof sections',
                    'channel' => 'Approved case studies, press notes, and partner news pages',
                    'quality_check' => 'Use only approved client/project details and remove confidential names where needed.',
                    'owner' => 'Marketing / Management',
                    'priority' => 'Medium',
                    'guardrail' => 'No invented clients, fake reviews, or unsupported performance claims.',
                ],
            ],
            'connector_recommendations' => [
                [
                    'tool' => 'Apollo / Demandbase / Actively',
                    'use_case' => 'Build reviewed target account lists for facility services.',
                    'status' => 'Recommended later',
                    'guardrail' => 'No bulk outreach without Sales approval.',
                ],
                [
                    'tool' => 'Close / Sales',
                    'use_case' => 'Sync qualified CRM leads after validation.',
                    'status' => 'Recommended later',
                    'guardrail' => 'Keep PSFM CRM as the source of truth.',
                ],
            ],
        ];
    }

    private function seoQualityScorecard(
        SeoAutomationSetting $settings,
        array $englishSeoHealth,
        array $arabicSeoHealth,
        int $queuedTopicCount,
        int $draftCount,
        int $publishedGeneratedCount,
        array $seoAiAssist
    ): array {
        $englishIssues = (int) data_get($englishSeoHealth, 'counts.total_issues', 0);
        $arabicIssues = (int) data_get($arabicSeoHealth, 'counts.total_issues', 0);
        $recentFailures = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('status', 'failed')->where('created_at', '>=', now()->subDays(7))->count()
            : 0;
        $avgDraftScore = Schema::hasTable('blogs')
            ? (int) round((float) Blog::where('is_generated_draft', true)->where('status', 0)->avg('seo_score'))
            : 0;
        $draftNoindexMismatches = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)
                ->where('status', 0)
                ->where(function ($query) {
                    $query->whereNull('meta_robots')->orWhere('meta_robots', '!=', 'noindex,follow');
                })
                ->count()
            : 0;
        $programmaticDrafts = Schema::hasTable('programmatic_seo_pages')
            ? ProgrammaticSeoPage::where('status', 'draft')->count()
            : 0;

        $score = 100;
        $score -= min(25, $englishIssues * 2);
        $score -= min(25, $arabicIssues * 2);
        $score -= min(15, $draftNoindexMismatches * 5);
        $score -= min(15, $recentFailures * 5);
        $score -= $settings->auto_publish_enabled ? 15 : 0;
        $score += $queuedTopicCount > 0 ? 3 : 0;
        $score = max(0, min(100, $score));

        $tone = $score >= 85 ? 'success' : ($score >= 65 ? 'warning' : 'danger');
        $label = $score >= 85 ? 'Strong Review Position' : ($score >= 65 ? 'Needs Admin Review' : 'Action Required');

        return [
            'score' => $score,
            'tone' => $tone,
            'label' => $label,
            'summary' => 'Quality score combines English/Arabic audit signals, draft safety, recent failures, queue readiness, and auto-publish risk.',
            'metrics' => [
                [
                    'label' => 'English Signals',
                    'value' => $englishIssues,
                    'tone' => $englishIssues > 0 ? 'warning' : 'success',
                    'note' => 'Run English check and optimize blank safe fields only.',
                ],
                [
                    'label' => 'Arabic Signals',
                    'value' => $arabicIssues,
                    'tone' => $arabicIssues > 0 ? 'warning' : 'success',
                    'note' => 'Run Arabic check before bilingual publishing.',
                ],
                [
                    'label' => 'Draft Review',
                    'value' => $draftCount,
                    'tone' => $draftCount > 0 ? 'warning' : 'success',
                    'note' => $avgDraftScore > 0 ? 'Average draft score: ' . $avgDraftScore : 'No scored drafts yet.',
                ],
                [
                    'label' => 'Queue Health',
                    'value' => $queuedTopicCount,
                    'tone' => $queuedTopicCount > 0 ? 'success' : 'secondary',
                    'note' => $queuedTopicCount > 0 ? 'Approved topics are ready.' : 'Generate Draft Now can restore approved topics.',
                ],
                [
                    'label' => 'Publishing Safety',
                    'value' => $draftNoindexMismatches,
                    'tone' => $draftNoindexMismatches > 0 || $settings->auto_publish_enabled ? 'danger' : 'success',
                    'note' => $settings->auto_publish_enabled ? 'Auto-publish is ON. Management review recommended.' : 'Draft/noindex guardrail active.',
                ],
                [
                    'label' => 'AI Assets',
                    'value' => count($seoAiAssist['ai_assets'] ?? []),
                    'tone' => 'primary',
                    'note' => 'Review assets before publish, outreach, or public posting.',
                ],
            ],
            'next_actions' => [
                'Review English and Arabic audit signals before publishing generated content.',
                'Keep drafts noindex until a manager approves content quality, claims, internal links, and target service fit.',
                'Use backlink opportunities as a manual review queue only; no automated submissions or outreach.',
                'Protect slugs, canonicals, route paths, redirects, sitemap URLs, and public design.',
            ],
            'status' => [
                'published_generated' => $publishedGeneratedCount,
                'programmatic_drafts' => $programmaticDrafts,
                'recent_failures' => $recentFailures,
            ],
        ];
    }

    private function aiAssetApprovalKanban(
        int $draftCount,
        int $queuedTopicCount,
        int $programmaticPageCount,
        array $faqSnapshot,
        array $seoAiAssist
    ): array {
        $authorityCount = count($seoAiAssist['authority_opportunities'] ?? []);
        $assetCount = count($seoAiAssist['ai_assets'] ?? []);
        $faqDraftCount = (int) ($faqSnapshot['draft_count'] ?? $faqSnapshot['generated_drafts'] ?? 0);

        return [
            [
                'stage' => 'Draft Intake',
                'tone' => 'secondary',
                'count' => $queuedTopicCount,
                'owner' => 'SEO / Marketing',
                'asset_type' => 'Queued SEO topics',
                'approval_gate' => 'Generate one draft at a time',
                'next_step' => $queuedTopicCount > 0 ? 'Select one approved topic and generate a draft for review.' : 'Use Generate Draft Now to restore the approved topic queue if needed.',
                'guardrail' => 'Queue actions do not publish content or change public URLs.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'stage' => 'Content Review',
                'tone' => $draftCount > 0 ? 'warning' : 'success',
                'count' => $draftCount,
                'owner' => 'SEO / Management',
                'asset_type' => 'Generated blog drafts',
                'approval_gate' => 'Management content approval',
                'next_step' => $draftCount > 0 ? 'Review claim safety, English/Arabic quality, internal links, and target service fit.' : 'No generated blog drafts waiting.',
                'guardrail' => 'Drafts remain noindex until separately published by an authorized admin.',
                'route' => 'backend_Blogs_Index',
                'permission' => 'blogs.view',
            ],
            [
                'stage' => 'City / FAQ Assets',
                'tone' => ($programmaticPageCount + $faqDraftCount) > 0 ? 'primary' : 'secondary',
                'count' => $programmaticPageCount + $faqDraftCount,
                'owner' => 'SEO / Content',
                'asset_type' => 'City-service drafts and FAQ drafts',
                'approval_gate' => 'SEO and language review',
                'next_step' => 'Check city/service wording, Arabic readiness, FAQ visibility, and schema-safe answers before activation.',
                'guardrail' => 'No route, sitemap, canonical, or public FAQ change is made from this Kanban.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'stage' => 'Campaign / Reply Drafts',
                'tone' => $assetCount > 0 ? 'primary' : 'secondary',
                'count' => $assetCount,
                'owner' => 'Sales / Marketing',
                'asset_type' => 'Campaign, GBP, and reply draft guidance',
                'approval_gate' => 'Human approval before send or post',
                'next_step' => 'Use AI assets as draft guidance for campaign copy, local posts, and client replies.',
                'guardrail' => 'No email, WhatsApp, GBP post, social post, or campaign is sent automatically.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'stage' => 'Authority Review',
                'tone' => $authorityCount > 0 ? 'dark' : 'secondary',
                'count' => $authorityCount,
                'owner' => 'Marketing / Management',
                'asset_type' => 'Backlink and citation opportunities',
                'approval_gate' => 'Manual relevance and relationship check',
                'next_step' => 'Review citations, partner mentions, project proof, and recruitment listings before any outreach.',
                'guardrail' => 'No auto backlinks, directory submissions, purchased links, fake reviews, or duplicate profiles.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
        ];
    }

    private function schemaHealth(): array
    {
        return [
            'settings_table' => Schema::hasTable('seo_automation_settings'),
            'topics_table' => Schema::hasTable('seo_topic_queues'),
            'logs_table' => Schema::hasTable('seo_generation_logs'),
            'programmatic_table' => Schema::hasTable('programmatic_seo_pages'),
            'blog_bilingual_fields' => Schema::hasTable('blogs')
                && Schema::hasColumn('blogs', 'slug_ar')
                && Schema::hasColumn('blogs', 'seo_score_ar'),
            'topic_bilingual_fields' => Schema::hasTable('seo_topic_queues')
                && Schema::hasColumn('seo_topic_queues', 'title_ar')
                && Schema::hasColumn('seo_topic_queues', 'language_mode'),
            'programmatic_bilingual_fields' => Schema::hasTable('programmatic_seo_pages')
                && Schema::hasColumn('programmatic_seo_pages', 'url_path_ar')
                && Schema::hasColumn('programmatic_seo_pages', 'seo_score_ar'),
            'faq_generated_fields' => Schema::hasTable('faqs')
                && Schema::hasColumn('faqs', 'is_generated_draft')
                && Schema::hasColumn('faqs', 'title_ar')
                && Schema::hasColumn('faqs', 'duplicate_hash'),
        ];
    }

    private function recordAutomationLog(string $action, string $status, string $message, array $context = []): void
    {
        if (!Schema::hasTable('seo_generation_logs')) {
            return;
        }

        SeoGenerationLog::create([
            'action' => $action,
            'status' => $status,
            'message' => $message,
            'context' => $context,
        ]);
    }
}
