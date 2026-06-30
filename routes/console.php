<?php

use App\Http\Controllers\AdminSettings\SettingsSitemapController;
use App\Models\AiApprovalHistory;
use App\Models\AiApprovalItem;
use App\Models\AiDecisionEvidence;
use App\Models\Blog;
use App\Models\Lead;
use App\Models\ProgrammaticSeoPage;
use App\Models\SeoGenerationLog;
use App\Support\LeadFollowUpDigestService;
use App\Support\LeadOpportunityService;
use App\Support\MediaSpeedHealthScanner;
use App\Support\PsfmQaHubService;
use App\Support\PsfmMetaServicesCatalogueExporter;
use App\Support\PublicSeoTitleAuditService;
use App\Models\SeoAutomationSetting;
use App\Services\PsfmSaudiBlogDraftBatchService;
use App\Services\OpenAiResponsesClient;
use App\Services\SeoBlogDraftGenerator;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Schedule;
use Symfony\Component\Process\Process;

Artisan::command('psfm:ai-contract-smoke {--dry-run}', function (OpenAiResponsesClient $openAi) {
    if (!$this->option('dry-run')) {
        $this->warn('This smoke command is intentionally dry-run only. Re-run with --dry-run.');

        return 1;
    }

    $payloads = [
        'public_assistant' => [
            'model' => config('psfm_ai.models.public', config('psfm_ai.model', 'gpt-5.5')),
            'instructions' => 'PSFM public assistant contract smoke payload.',
            'input' => 'Need a quotation for cleaning service in Jeddah.',
            'max_output_tokens' => config('psfm_ai.public.max_output_tokens', config('psfm_ai.max_output_tokens', 420)),
        ],
        'structured_crm' => [
            'model' => config('psfm_ai.models.crm', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
            'instructions' => 'Return JSON only for internal PSFM review.',
            'input' => [[
                'role' => 'user',
                'content' => json_encode(['lead_id' => 'dry-run', 'service' => 'Facility Management']),
            ]],
            'text' => $openAi->jsonSchemaTextFormat('psfm_ai_contract_smoke', [
                'type' => 'object',
                'additionalProperties' => false,
                'properties' => [
                    'summary' => ['type' => 'string'],
                    'manual_review_required' => ['type' => 'boolean'],
                ],
                'required' => ['summary', 'manual_review_required'],
            ]),
        ],
    ];

    foreach ($payloads as $name => $payload) {
        $this->line($name . ': ' . json_encode([
            'model' => $payload['model'] ?? null,
            'has_input' => array_key_exists('input', $payload),
            'has_text_schema' => array_key_exists('text', $payload),
            'max_output_tokens' => $payload['max_output_tokens'] ?? null,
        ], JSON_UNESCAPED_SLASHES));
    }

    $this->info('PSFM AI contract smoke dry-run completed without calling OpenAI.');

    return 0;
})->purpose('Validate PSFM AI request payload contracts without calling OpenAI.');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('psfm:sitemap-generate', function () {
    app(SettingsSitemapController::class)->admin_Settings_Sitemap_Generate();
    $this->info('PSFM sitemap.xml regenerated.');
})->purpose('Regenerate PSFM public sitemap.xml for SEO indexing.');

Artisan::command('psfm:seo-title-audit {--url=https://www.premium-sa.com/sitemap.xml} {--limit=0} {--min=25} {--max=68} {--fail-on-warnings} {--insecure}', function () {
    $sitemapUrl = (string) $this->option('url');
    $limit = max(0, (int) $this->option('limit'));
    $min = max(1, (int) $this->option('min'));
    $max = max($min, (int) $this->option('max'));

    $report = app(PublicSeoTitleAuditService::class)->audit($sitemapUrl, $limit, $min, $max, (bool) $this->option('insecure'));

    $this->info('PSFM public SEO title audit');
    $this->line('TLS verification: ' . ($this->option('insecure') ? 'disabled for local QA' : 'enabled'));
    $this->line('Checked URLs: ' . $report['checked']);
    $this->line('Duplicate title groups: ' . count($report['duplicates']));
    $this->line('Missing titles: ' . count($report['missing']));
    $this->line("Short titles (<{$min} chars): " . count($report['short']));
    $this->line("Long titles (>{$max} chars): " . count($report['long']));
    $this->line('OG/Twitter title mismatches: ' . count($report['social_mismatches']));
    $this->line('Fetch/render errors: ' . count($report['errors']));

    foreach ($report['duplicates'] as $duplicate) {
        $this->error("[{$duplicate['locale']}] {$duplicate['title']} ({$duplicate['count']} URLs)");

        foreach ($duplicate['urls'] as $url) {
            $this->line('  - ' . $url);
        }
    }

    foreach (['missing' => 'Missing title', 'short' => 'Short title', 'long' => 'Long title', 'social_mismatches' => 'Social title mismatch', 'errors' => 'Fetch/render error'] as $key => $label) {
        foreach (array_slice($report[$key], 0, 15) as $page) {
            $detail = $page['title'] ? ' :: ' . $page['title'] : '';
            $error = $page['error'] ? ' :: ' . $page['error'] : '';
            $this->warn("{$label}: {$page['url']}{$detail}{$error}");
        }
    }

    $hasWarnings = count($report['missing'])
        || count($report['short'])
        || count($report['long'])
        || count($report['social_mismatches'])
        || count($report['errors']);

    if (count($report['duplicates']) > 0 || ($this->option('fail-on-warnings') && $hasWarnings)) {
        return 1;
    }

    return 0;
})->purpose('Audit public sitemap URLs for duplicate, missing, weak, and mismatched SEO titles.');

Artisan::command('seo:generate-daily-blog {--force}', function (SeoBlogDraftGenerator $generator) {
    $result = $generator->generate(manual: (bool) $this->option('force'));

    $line = strtoupper($result['status']) . ': ' . $result['message'];
    $result['status'] === 'generated' ? $this->info($line) : $this->warn($line);

    return in_array($result['status'], ['generated', 'skipped'], true) ? 0 : 1;
})->purpose('Generate one PSFM Saudi SEO blog draft from the approved topic queue.');

Artisan::command('psfm:prepare-saudi-blog-drafts {--count=50} {--schedule-start=} {--interval-days=2} {--dry-run}', function (PsfmSaudiBlogDraftBatchService $service) {
    $result = $service->prepare(
        (int) $this->option('count'),
        $this->option('schedule-start') ?: null,
        (int) $this->option('interval-days'),
        (bool) $this->option('dry-run')
    );

    $this->info('PSFM bilingual Saudi blog draft preparation: ' . $result['status']);
    $this->line('Requested: ' . $result['requested']);
    $this->line('Created: ' . $result['created']);
    $this->line('Skipped: ' . $result['skipped']);
    $this->line('Guardrail: ' . $result['guardrail']);

    foreach (array_slice($result['created_items'], 0, 12) as $item) {
        $schedule = $item['scheduled_publish_at'] ? ' | scheduled review: ' . $item['scheduled_publish_at'] : '';
        $this->line("- {$item['title']} [{$item['category']}]{$schedule}");
    }

    foreach (array_slice($result['skipped_items'], 0, 12) as $item) {
        $this->warn("- skipped: {$item['title']} ({$item['reason']})");
    }

    return 0;
})->purpose('Prepare EN/AR Saudi service blog drafts for admin review without publishing or touching old SEO structure.');

Artisan::command('psfm:publish-scheduled-blogs {--dry-run}', function () {
    if (!Schema::hasTable('blogs') || !Schema::hasColumn('blogs', 'scheduled_publish_at')) {
        $this->warn('Blog scheduling columns are not available.');

        return 0;
    }

    $now = Carbon::now('Asia/Riyadh');
    $query = Blog::query()
        ->where('status', '!=', 1)
        ->whereNotNull('scheduled_publish_at')
        ->where('scheduled_publish_at', '<=', $now);

    if (Schema::hasColumn('blogs', 'schedule_status')) {
        $query->where('schedule_status', 'scheduled_for_publish');
    }

    $blogs = $query->orderBy('scheduled_publish_at')->limit(25)->get();

    if ($blogs->isEmpty()) {
        $this->info('No scheduled blogs are due for publishing.');

        return 0;
    }

    foreach ($blogs as $blog) {
        $this->line("Publishing scheduled blog: {$blog->id} - {$blog->title}");
        $filename = basename(trim((string) ($blog->image ?? '')));
        $issues = [];

        if ($filename === '' || in_array(strtolower($filename), ['default.png', 'banner.png', 'logo.png'], true)) {
            $issues[] = 'missing or placeholder image';
        } elseif (!File::exists(base_path('media/blog/' . $filename))) {
            $issues[] = 'image file not found';
        }

        if (Schema::hasColumn('blogs', 'image_alt') && blank($blog->image_alt ?? null)) {
            $issues[] = 'missing image alt text';
        }

        if ($issues !== []) {
            $this->warn("Blocked scheduled blog {$blog->id}: " . implode(', ', $issues));

            if (! $this->option('dry-run') && Schema::hasColumn('blogs', 'schedule_status')) {
                $blog->update(['schedule_status' => 'schedule_blocked_media_review']);
            }

            continue;
        }

        if ($this->option('dry-run')) {
            continue;
        }

        $data = [
            'status' => 1,
            'scheduled_publish_at' => null,
        ];

        if (Schema::hasColumn('blogs', 'meta_robots')) {
            $data['meta_robots'] = 'index,follow';
        }

        if (Schema::hasColumn('blogs', 'schedule_status')) {
            $data['schedule_status'] = 'published_by_schedule';
        }

        $blog->update($data);
    }

    $this->info(($this->option('dry-run') ? 'Dry run checked' : 'Published') . ' scheduled blogs: ' . $blogs->count());

    return 0;
})->purpose('Publish approved blogs whose scheduled publish date is due.');

Artisan::command('psfm:seo-safe-next-steps-review {--dry-run}', function () {
    foreach (['ai_approval_items', 'ai_approval_histories', 'ai_decision_evidence', 'seo_generation_logs'] as $table) {
        if (!Schema::hasTable($table)) {
            $this->error("Required table missing: {$table}");

            return 1;
        }
    }

    $draftCount = Schema::hasTable('programmatic_seo_pages')
        ? ProgrammaticSeoPage::where('status', 'draft')->count()
        : 0;
    $publishedCount = Schema::hasTable('programmatic_seo_pages')
        ? ProgrammaticSeoPage::where('status', '!=', 'draft')->count()
        : 0;
    $indexedCount = Schema::hasTable('programmatic_seo_pages')
        ? ProgrammaticSeoPage::where('index_status', 'not like', 'noindex%')->count()
        : 0;

    $items = [
        [
            'key' => 'seo-city-service-draft-review-ksa-20260626',
            'initiative' => 'Saudi city-service SEO draft review',
            'area' => 'SEO Automation / Programmatic Drafts',
            'status' => 'Pending management approval',
            'owner' => 'SEO / Management',
            'approval_gate' => 'Review EN/AR wording, service-city fit, noindex status, canonical safety, and claim accuracy before any publish/index decision',
            'next_step' => 'Review the existing city-service drafts for Jeddah, Riyadh, and Dammam; approve one page at a time only after language, uniqueness, and lead-flow checks.',
            'guardrail' => 'Internal admin-review task only. No URL, slug, canonical, sitemap, robots, redirect, backlink, or public publish status changed.',
            'route_name' => 'backend_Seo_Automation_Index',
            'permission' => 'seo_automation.view',
            'tone' => 'warning',
            'sort_order' => 18,
        ],
        [
            'key' => 'seo-bilingual-blog-topic-review-saudi-20260626',
            'initiative' => 'Bilingual Saudi service blog topic review',
            'area' => 'SEO Automation / Blog Drafts',
            'status' => 'Pending management approval',
            'owner' => 'SEO / Sales',
            'approval_gate' => 'Approve keyword, city, buyer intent, Arabic wording direction, and internal link target before generating any blog draft',
            'next_step' => 'Prioritize professional topics around facility management, manpower supply, cleaning, housekeeping, AC/HVAC maintenance, MEP, and building maintenance for Jeddah, Riyadh, Dammam, Khobar, Jubail, Makkah, Madinah, and Yanbu.',
            'guardrail' => 'Topic review only. Generated blogs must remain draft/noindex until a separate admin publishes them manually.',
            'route_name' => 'backend_Seo_Automation_Index',
            'permission' => 'seo_automation.view',
            'tone' => 'primary',
            'sort_order' => 19,
        ],
        [
            'key' => 'seo-backlink-prospect-daily-review-saudi-20260626',
            'initiative' => 'Saudi backlink and citation prospect review',
            'area' => 'SEO Authority / Backlink Review',
            'status' => 'Pending management approval',
            'owner' => 'Marketing / Management',
            'approval_gate' => 'Approve source legitimacy, Saudi/GCC relevance, NAP accuracy, anchor text, target URL, and outreach owner before any manual submission',
            'next_step' => 'Build a daily review list for Saudi business directories, supplier portals, chamber/vendor profiles, FM associations, and approved partner references.',
            'guardrail' => 'No automatic backlinks, no fake profiles, no paid-link claims, no bulk outreach, and no directory submission without saved approval evidence.',
            'route_name' => 'backend_Automation_Center_Index',
            'permission' => 'automation_center.view',
            'tone' => 'warning',
            'sort_order' => 31,
        ],
    ];

    $this->line("Programmatic drafts: {$draftCount}");
    $this->line("Published programmatic pages: {$publishedCount}");
    $this->line("Indexed programmatic pages: {$indexedCount}");
    $this->line('Approval items prepared: ' . count($items));

    if ($this->option('dry-run')) {
        $this->warn('Dry run only. No records were written.');

        return 0;
    }

    $now = now();

    foreach ($items as $payload) {
        $existing = AiApprovalItem::where('key', $payload['key'])->first();
        $item = AiApprovalItem::updateOrCreate(['key' => $payload['key']], $payload);

        AiApprovalHistory::create([
            'ai_approval_item_id' => $item->id,
            'item_key' => $item->key,
            'initiative' => $item->initiative,
            'previous_status' => $existing?->status,
            'new_status' => $item->status,
            'scheduled_for' => $now->copy()->addDay()->toDateString(),
            'management_note' => 'Created by Codex after live UI hotfix. Admin-review only; SEO structure remains unchanged.',
            'changed_by' => null,
            'changed_at' => $now,
        ]);
    }

    AiDecisionEvidence::create([
        'decision_key' => 'seo-safe-next-steps-admin-review-20260626',
        'decision_title' => 'Safe SEO next steps published to admin review queue',
        'status' => 'In Review',
        'owner' => 'SEO / Management',
        'follow_up_date' => $now->copy()->addDay()->toDateString(),
        'evidence_note' => "Admin-review SEO next steps recorded after responsive hotfix. Existing programmatic drafts={$draftCount}, published={$publishedCount}, indexed={$indexedCount}. Public SEO structure was not changed.",
        'next_step' => 'Review city-service drafts, approve bilingual blog topic queue, and use backlink prospect review list manually only after management approval.',
        'created_by' => null,
    ]);

    SeoGenerationLog::create([
        'action' => 'safe_seo_next_steps_admin_review',
        'status' => 'completed',
        'message' => 'Safe SEO next steps were published to admin approval/evidence queue only. Public SEO structure unchanged.',
        'context' => [
            'programmatic_drafts' => $draftCount,
            'published_programmatic_pages' => $publishedCount,
            'indexed_programmatic_pages' => $indexedCount,
            'approval_items' => array_column($items, 'key'),
            'guardrail' => 'No URL, slug, canonical, sitemap, robots, redirect, backlink, or public publish status was changed.',
        ],
    ]);

    $this->info('Safe SEO next steps published to admin review queue.');

    return 0;
})->purpose('Publish safe SEO next steps to admin approval/evidence queue without changing public SEO structure.');

Artisan::command('psfm:backup-local', function () {
    $timestamp = now()->format('Ymd-His');
    $backupDir = storage_path('app/private/backups/' . now()->format('Y-m-d'));
    File::ensureDirectoryExists($backupDir);

    $connection = config('database.default');
    $database = config("database.connections.{$connection}");
    $databaseBackupPath = $backupDir . DIRECTORY_SEPARATOR . "psfm-db-{$timestamp}";

    if (($database['driver'] ?? '') === 'sqlite') {
        $sqlitePath = database_path($database['database'] ?? 'database.sqlite');
        if (File::exists($sqlitePath)) {
            File::copy($sqlitePath, $databaseBackupPath . '.sqlite');
            $this->info('SQLite database backup created.');
        }
    } elseif (($database['driver'] ?? '') === 'mysql') {
        $command = array_filter([
            'mysqldump',
            '-h', (string) ($database['host'] ?? '127.0.0.1'),
            '-P', (string) ($database['port'] ?? '3306'),
            '-u', (string) ($database['username'] ?? ''),
            '--single-transaction',
            '--quick',
            (string) ($database['database'] ?? ''),
        ]);

        $process = new Process(
            array_values($command),
            null,
            filled($database['password'] ?? null) ? ['MYSQL_PWD' => (string) $database['password']] : null
        );
        $process->setTimeout(900);
        $process->run();

        if ($process->isSuccessful()) {
            File::put($databaseBackupPath . '.sql', $process->getOutput());
            $this->info('MySQL database backup created.');
        } else {
            $this->warn('MySQL database backup failed. Confirm mysqldump is installed and database env values are valid.');
        }
    } else {
        $this->warn('Database backup skipped because the configured driver is not sqlite or mysql.');
    }

    if (class_exists(ZipArchive::class)) {
        $zipPath = $backupDir . DIRECTORY_SEPARATOR . "psfm-media-{$timestamp}.zip";
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ([public_path('media'), storage_path('app/public')] as $sourcePath) {
                if (!File::isDirectory($sourcePath)) {
                    continue;
                }

                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($sourcePath, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::SELF_FIRST
                );

                foreach ($files as $file) {
                    if ($file->isFile()) {
                        $relativeName = basename($sourcePath) . '/' . str_replace('\\', '/', substr($file->getPathname(), strlen($sourcePath) + 1));
                        $zip->addFile($file->getPathname(), $relativeName);
                    }
                }
            }

            $zip->close();
            $this->info('Media backup archive created.');
        }
    } else {
        $this->warn('Media zip skipped because PHP ZipArchive is not installed.');
    }
})->purpose('Create a local PSFM database and media backup archive for VPS cron.');

Artisan::command('psfm:crm-score-leads {--limit=500}', function () {
    if (!Schema::hasColumn('leads', 'opportunity_score')) {
        $this->warn('CRM opportunity score columns are not available. Run migrations first.');

        return 1;
    }

    $limit = max(1, (int) $this->option('limit'));
    $scored = 0;

    Lead::query()
        ->where(function ($query) {
            $query->whereNull('opportunity_score')
                ->orWhereNull('quotation_draft');

            foreach (['opportunity_grade', 'recommended_next_action', 'follow_up_draft'] as $column) {
                if (Schema::hasColumn('leads', $column)) {
                    $query->orWhereNull($column);
                }
            }
        })
        ->latest()
        ->limit($limit)
        ->get()
        ->each(function (Lead $lead) use (&$scored) {
            app(LeadOpportunityService::class)->apply($lead);
            $scored++;
        });

    $this->info("PSFM CRM opportunity scoring completed for {$scored} lead(s).");

    return 0;
})->purpose('Calculate PSFM CRM opportunity scores and internal quotation drafts for existing leads.');

Artisan::command('psfm:crm-sales-assist {--limit=250} {--force}', function () {
    if (!Schema::hasColumn('leads', 'opportunity_score')) {
        $this->warn('CRM opportunity score columns are not available. Run migrations first.');

        return 1;
    }

    $limit = max(1, (int) $this->option('limit'));
    $processed = 0;

    Lead::query()
        ->when(!$this->option('force'), function ($query) {
            $query->where(function ($inner) {
                foreach (['opportunity_score', 'opportunity_grade', 'recommended_next_action', 'quotation_draft', 'follow_up_draft'] as $column) {
                    if (Schema::hasColumn('leads', $column)) {
                        $inner->orWhereNull($column);
                    }
                }
            });
        })
        ->latest()
        ->limit($limit)
        ->get()
        ->each(function (Lead $lead) use (&$processed) {
            app(LeadOpportunityService::class)->apply($lead);
            $processed++;
        });

    $this->info("PSFM CRM sales assist completed for {$processed} lead(s).");

    return 0;
})->purpose('Generate PSFM CRM sales grades, next actions, quotation drafts, and internal follow-up drafts.');

Artisan::command('psfm:crm-followup-digest {--dry-run}', function () {
    $result = app(LeadFollowUpDigestService::class)->sendDueDigest((bool) $this->option('dry-run'));

    $this->info(($result['sent'] ? 'Sent' : 'Not sent') . ' | Leads: ' . ($result['count'] ?? 0) . ' | ' . ($result['reason'] ?? ''));

    return ($result['sent'] || ($result['reason'] ?? '') === 'No due follow-up leads found.' || (bool) $this->option('dry-run'))
        ? 0
        : 1;
})->purpose('Send the daily PSFM CRM follow-up reminder digest.');

Artisan::command('psfm:daily-operations-assistant', function (PsfmQaHubService $qaHub) {
    if (!Schema::hasTable('psfm_qa_cycles')) {
        $this->warn('QA Hub tables are not available. Run migrations before enabling the Daily Operations Assistant.');

        return 1;
    }

    $today = now('Asia/Riyadh');
    $cycleUid = 'psfm-daily-ops-' . $today->format('Ymd');

    $tableSummary = function (string $table, ?string $label = null): string {
        $label ??= $table;

        if (!Schema::hasTable($table)) {
            return "{$label}: table unavailable";
        }

        $query = DB::table($table);
        $total = (clone $query)->count();
        $todayCount = Schema::hasColumn($table, 'created_at')
            ? (clone $query)->whereDate('created_at', now('Asia/Riyadh')->toDateString())->count()
            : null;

        $parts = ["{$label}: {$total} total"];
        if ($todayCount !== null) {
            $parts[] = "{$todayCount} today";
        }

        if (Schema::hasColumn($table, 'status')) {
            $parts[] = 'open/status review ' . (clone $query)
                ->whereNotIn('status', ['closed', 'Closed', 'resolved', 'Resolved', 'spam', 'Spam'])
                ->count();
        }

        if ($table === 'email_notification_failures' && Schema::hasColumn($table, 'resolved_at')) {
            $parts[] = 'unresolved failures ' . (clone $query)->whereNull('resolved_at')->count();
        }

        return implode(', ', $parts);
    };

    $dailySummary = implode("\n", [
        $tableSummary('contacts', 'Inquiries'),
        $tableSummary('leads', 'CRM leads'),
        $tableSummary('apply_jobs', 'Job applications'),
        $tableSummary('email_notification_failures', 'Email-summary inputs'),
    ]);

    $payload = [
        'task_title' => 'PSFM Daily Operations Assistant - ' . $today->toDateString(),
        'cycle_uid' => $cycleUid,
        'subsystem' => 'Daily Operations Assistant',
        'completed_fixes' => 'Internal daily summary prepared. No external replies, deletions, CRM updates, publishing, campaign changes, or connector sync actions were performed.',
        'duplicate_summary' => 'Daily report key ' . $cycleUid . ' prevents duplicate daily records.',
        'speed_media_summary' => 'No media optimization or file cleanup executed by the daily assistant.',
        'export_summary' => 'No sensitive export executed. Management may export this QA cycle only through qa_hub.export permission.',
        'crm_seo_campaign_status' => $dailySummary,
        'connector_sync_status' => 'No Notion, Coupler.io, GitHub, Network Solutions, OpenAI, or Particl write action executed.',
        'particl_notes' => 'Use aggregated market/category observations only; no private PSFM CRM, applicant, vendor, or client data is sent.',
        'approval_requirements' => 'Approval required before external email replies, CRM record updates, campaign changes, publishing, sensitive exports, or connector sync.',
        'next_safe_step' => 'Management reviews the internal daily summary and approves any action separately.',
        'daily_assistant_summary' => $dailySummary,
        'safe_improvement_list' => 'Summarize inquiries, summarize leads, summarize job applications, summarize email failure inputs, flag approval needs.',
        'risk_flags' => 'External reply, CRM mutation, campaign modification, publishing, sensitive export, connector sync.',
    ];

    $existing = \App\Models\PsfmQaCycle::where('cycle_uid', $cycleUid)->first();
    if ($existing) {
        $existing->update([
            'task_title' => $payload['task_title'],
            'subsystem' => $payload['subsystem'],
            'completed_fixes' => $payload['completed_fixes'],
            'duplicate_summary' => $payload['duplicate_summary'],
            'speed_media_summary' => $payload['speed_media_summary'],
            'export_summary' => $payload['export_summary'],
            'crm_seo_campaign_status' => $payload['crm_seo_campaign_status'],
            'connector_sync_status' => $payload['connector_sync_status'],
            'particl_notes' => $payload['particl_notes'],
            'approval_requirements' => $payload['approval_requirements'],
            'next_safe_step' => $payload['next_safe_step'],
            'daily_assistant_summary' => $payload['daily_assistant_summary'],
            'safe_improvement_list' => ['Summarize inquiries', 'Summarize leads', 'Summarize job applications', 'Summarize email failure inputs', 'Flag approval needs'],
            'risk_flags' => ['External reply', 'CRM mutation', 'Campaign modification', 'Publishing', 'Sensitive export', 'Connector sync'],
            'last_checked_at' => now(),
        ]);
        $cycle = $existing;
    } else {
        $cycle = $qaHub->createCycle($payload, null);
    }

    $this->info('PSFM Daily Operations Assistant internal report ready: ' . $cycle->cycle_uid);
    $this->line($dailySummary);

    return 0;
})->purpose('Create or refresh the internal PSFM Daily Operations Assistant QA report without external actions.');

Artisan::command('psfm:media-speed-scan {--type=scheduled}', function (MediaSpeedHealthScanner $scanner) {
    if (!Schema::hasTable('psfm_media_audit_runs')) {
        $this->warn('Media & Speed Health tables are not available. Run migrations first.');

        return 1;
    }

    $run = $scanner->run((string) $this->option('type'));

    $this->info('PSFM Media & Speed Health scan completed.');
    $this->line('Assets checked: ' . $run->assets_checked);
    $this->line('Usage records checked: ' . $run->pages_checked);
    $this->line('Issues found: ' . $run->issues_found);
    $this->line('Missing images: ' . $run->missing_images_found);
    $this->line('Duplicate files: ' . $run->duplicates_found);
    $this->line('Large assets: ' . $run->large_assets_found);

    return 0;
})->purpose('Continuously scan PSFM media, missing images, duplicates, and speed risks.');

Artisan::command('psfm:meta-services-export {--source=} {--approval-source=} {--output=} {--manifest=} {--fail-on-warning}', function (PsfmMetaServicesCatalogueExporter $exporter) {
    try {
        $report = $exporter->export(
            $this->option('source') ?: null,
            $this->option('approval-source') ?: null,
            $this->option('output') ?: null,
            $this->option('manifest') ?: null
        );
    } catch (Throwable $exception) {
        $this->error('PSFM Meta services catalogue export failed: ' . $exception->getMessage());

        return 1;
    }

    $this->info('PSFM Meta services catalogue export completed.');
    $this->line('Approved services exported: ' . $report['exported_count']);
    $this->line('Output CSV: ' . $report['output']);
    $this->line('Manifest: ' . $report['manifest']);
    $this->line('Output SHA-256: ' . $report['output_sha256']);

    foreach ($report['warnings'] as $warning) {
        $this->warn($warning);
    }

    return $this->option('fail-on-warning') && $report['warnings'] !== [] ? 1 : 0;
})->purpose('Build a local quotation-based Meta services catalogue feed from approved PSFM June 21 source CSVs.');

Schedule::command('psfm:sitemap-generate')->dailyAt('02:10')->withoutOverlapping();
Schedule::command('psfm:backup-local')->dailyAt('02:30')->withoutOverlapping();
Schedule::command('psfm:crm-score-leads --limit=250')->dailyAt('03:00')->timezone('Asia/Riyadh')->withoutOverlapping();
Schedule::command('psfm:crm-sales-assist --limit=250')->dailyAt('03:10')->timezone('Asia/Riyadh')->withoutOverlapping();
Schedule::command('psfm:crm-followup-digest')->dailyAt('08:00')->timezone('Asia/Riyadh')->withoutOverlapping();
Schedule::command('psfm:daily-operations-assistant')->dailyAt('08:30')->timezone('Asia/Riyadh')->withoutOverlapping();
Schedule::command('psfm:media-speed-scan --type=scheduled')->weeklyOn(1, '05:40')->timezone('Asia/Riyadh')->withoutOverlapping();
Schedule::command('psfm:publish-scheduled-blogs')->everyTenMinutes()->timezone('Asia/Riyadh')->withoutOverlapping();
$seoGenerationTime = '09:00';
try {
    if (Schema::hasTable('seo_automation_settings')) {
        $seoGenerationTime = SeoAutomationSetting::current()->default_generation_time ?: '09:00';
    }
} catch (\Throwable $exception) {
    $seoGenerationTime = '09:00';
}
Schedule::command('seo:generate-daily-blog')
    ->dailyAt($seoGenerationTime)
    ->timezone('Asia/Riyadh')
    ->withoutOverlapping();
