<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ProgrammaticSeoPage;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmSeoAiAssistService
{
    public function __construct(private readonly OpenAiResponsesClient $openAi)
    {
    }

    public function snapshot(SeoAutomationSetting $settings, array $englishHealth = [], array $arabicHealth = []): array
    {
        $queuedTopics = $this->queuedTopics();
        $draftsAwaitingReview = $this->draftsAwaitingReview();
        $recentFailures = $this->recentFailures();
        $publishedGenerated = $this->publishedGenerated();
        $programmaticDrafts = $this->programmaticDrafts();
        $englishIssues = (int) data_get($englishHealth, 'counts.total_issues', 0);
        $arabicIssues = (int) data_get($arabicHealth, 'counts.total_issues', 0);
        $score = $this->readinessScore($settings, $queuedTopics, $draftsAwaitingReview, $recentFailures, $englishIssues, $arabicIssues);

        return [
            'score' => $score,
            'tone' => $score >= 80 ? 'success' : ($score >= 55 ? 'warning' : 'danger'),
            'label' => $this->scoreLabel($score),
            'summary' => $this->summary($score, $queuedTopics, $draftsAwaitingReview, $englishIssues, $arabicIssues),
            'ai_configured' => filled(config('psfm_ai.api_key')),
            'latest_ai_recommendation' => $this->latestAiRecommendation(),
            'metrics' => [
                'queued_topics' => $queuedTopics,
                'drafts_waiting_review' => $draftsAwaitingReview,
                'programmatic_drafts' => $programmaticDrafts,
                'published_generated' => $publishedGenerated,
                'recent_failures' => $recentFailures,
                'english_issue_signals' => $englishIssues,
                'arabic_issue_signals' => $arabicIssues,
            ],
            'next_actions' => $this->nextActions($settings, $queuedTopics, $draftsAwaitingReview, $recentFailures, $englishIssues, $arabicIssues),
            'guardrails' => $this->guardrails($settings),
            'content_opportunities' => $this->contentOpportunities($settings),
            'market_reach_analysis' => $this->marketReachAnalysis($settings, $englishIssues, $arabicIssues, $programmaticDrafts),
            'ai_assets' => $this->aiAssets($settings, $queuedTopics, $draftsAwaitingReview, $programmaticDrafts, $englishIssues, $arabicIssues),
            'authority_opportunities' => $this->authorityOpportunities($settings),
            'connector_recommendations' => $this->connectorRecommendations(),
        ];
    }

    public function refreshRecommendations(SeoAutomationSetting $settings, array $englishHealth = [], array $arabicHealth = []): array
    {
        $snapshot = $this->snapshot($settings, $englishHealth, $arabicHealth);
        $aiPayload = $this->generateWithOpenAi($snapshot);
        $fallbackUsed = $aiPayload === [];

        if ($fallbackUsed) {
            $aiPayload = [
                'executive_summary' => $snapshot['summary'],
                'next_actions' => $snapshot['next_actions'],
                'content_opportunities' => $snapshot['content_opportunities'],
                'market_reach_analysis' => $snapshot['market_reach_analysis'],
                'risk_notes' => $snapshot['guardrails'],
            ];
        }

        $message = $fallbackUsed
            ? 'AI SEO recommendations refreshed with rule-based fallback because OpenAI is not configured or did not return usable output.'
            : 'AI SEO recommendations refreshed successfully for admin review.';

        if (Schema::hasTable('seo_generation_logs')) {
            SeoGenerationLog::create([
                'action' => 'seo_ai_recommendations',
                'status' => $fallbackUsed ? 'fallback' : 'completed',
                'message' => $message,
                'context' => [
                    'fallback_used' => $fallbackUsed,
                    'readiness_score' => $snapshot['score'],
                    'recommendation' => $aiPayload,
                ],
            ]);
        }

        return [
            'status' => $fallbackUsed ? 'fallback' : 'completed',
            'message' => $message,
            'recommendation' => $aiPayload,
        ];
    }

    private function readinessScore(SeoAutomationSetting $settings, int $queuedTopics, int $draftsAwaitingReview, int $recentFailures, int $englishIssues, int $arabicIssues): int
    {
        $score = 100;

        if (!$settings->daily_generation_enabled) {
            $score -= 8;
        }

        if ($queuedTopics < 5) {
            $score -= 16;
        }

        if ($draftsAwaitingReview > 10) {
            $score -= 12;
        }

        if ($recentFailures > 0) {
            $score -= min(24, $recentFailures * 8);
        }

        if ($englishIssues > 0) {
            $score -= min(16, (int) ceil($englishIssues / 5));
        }

        if ($settings->generatesArabic() && $arabicIssues > 0) {
            $score -= min(16, (int) ceil($arabicIssues / 5));
        }

        if ($settings->auto_publish_enabled) {
            $score -= 20;
        }

        return max(0, min(100, $score));
    }

    private function nextActions(SeoAutomationSetting $settings, int $queuedTopics, int $draftsAwaitingReview, int $recentFailures, int $englishIssues, int $arabicIssues): array
    {
        $actions = [];

        if ($recentFailures > 0) {
            $actions[] = 'Review the latest failed automation log before generating new drafts.';
        }

        if ($queuedTopics < 5) {
            $actions[] = 'Reload or add Saudi service topics so the queue has at least five approved items.';
        }

        if ($draftsAwaitingReview > 0) {
            $actions[] = 'Review generated noindex drafts, improve any weak metadata, then publish only approved articles.';
        }

        if ($englishIssues > 0) {
            $actions[] = 'Run the English SEO check and fix duplicate titles, weak meta descriptions, or sitemap readiness gaps.';
        }

        if ($settings->generatesArabic() && $arabicIssues > 0) {
            $actions[] = 'Run Arabic safe optimization for missing Arabic fields only; do not overwrite approved English SEO.';
        }

        if ($settings->auto_publish_enabled) {
            $actions[] = 'Switch auto-publish off unless leadership has approved fully automated public publishing.';
        }

        if ($actions === []) {
            $actions[] = 'Generate one draft, review it manually, then rebuild the sitemap after publishing approved content.';
        }

        return array_slice($actions, 0, 5);
    }

    private function guardrails(SeoAutomationSetting $settings): array
    {
        return [
            $settings->auto_publish_enabled
                ? 'Risk: auto-publish is on. Keep human approval for premium PSFM content.'
                : 'Safe: generated content remains draft/noindex until an admin publishes it.',
            'Do not add unsupported claims such as guaranteed availability, official certification, or fake rankings.',
            'Protect existing routes, canonicals, sitemap URLs, and approved English metadata.',
            'Use Arabic safe optimization only for missing Arabic fields and RTL readiness.',
        ];
    }

    private function contentOpportunities(SeoAutomationSetting $settings): array
    {
        $cities = collect($settings->target_cities ?: ['Jeddah', 'Riyadh', 'Dammam'])
            ->filter()
            ->take(4)
            ->values();
        $services = collect($settings->target_services ?: ['Facility Management', 'Cleaning Services', 'Manpower Supply'])
            ->filter()
            ->take(4)
            ->values();

        $opportunities = [];

        foreach ($cities as $city) {
            foreach ($services as $service) {
                $opportunities[] = [
                    'title' => "{$service} in {$city}",
                    'intent' => $this->intentFor($service),
                    'priority' => $city === 'Jeddah' ? 'High' : 'Medium',
                ];
            }
        }

        return array_slice($opportunities, 0, 8);
    }

    private function aiAssets(SeoAutomationSetting $settings, int $queuedTopics, int $draftsAwaitingReview, int $programmaticDrafts, int $englishIssues, int $arabicIssues): array
    {
        return [
            [
                'asset' => 'SEO Draft Queue',
                'purpose' => 'Create premium English and Arabic blog drafts for Saudi facility management demand.',
                'status' => $queuedTopics > 0 ? "{$queuedTopics} queued topic(s)" : 'Queue needs approved topics',
                'next_step' => $queuedTopics > 0 ? 'Generate one draft and keep it in admin review.' : 'Reload the approved PSFM topic queue before generation.',
                'safety' => 'Draft/noindex until management publishes.',
            ],
            [
                'asset' => 'Programmatic City + Service Pages',
                'purpose' => 'Prepare Jeddah and Saudi service landing pages for review without changing live routes.',
                'status' => $programmaticDrafts > 0 ? "{$programmaticDrafts} draft page(s)" : 'No draft pages waiting',
                'next_step' => 'Review metadata, service claims, city wording, and Arabic readiness before publish.',
                'safety' => 'No slug, canonical, sitemap, or publish-status change from AI guidance.',
            ],
            [
                'asset' => 'FAQ and Schema Assets',
                'purpose' => 'Build visible FAQ ideas that can support FAQPage schema only after admin approval.',
                'status' => $settings->generatesArabic() ? 'Bilingual review mode' : 'English review mode',
                'next_step' => 'Generate FAQ drafts, remove weak claims, then approve only visible answers.',
                'safety' => 'No unsupported guarantees, ratings, or certifications.',
            ],
            [
                'asset' => 'Backlink Prospect List',
                'purpose' => 'Collect citation, directory, partner, and case-study opportunities for authority building.',
                'status' => 'Review-only',
                'next_step' => 'Approve quality prospects manually; avoid mass outreach and automated posting.',
                'safety' => 'No auto backlinks, paid link claims, fake profiles, or spam outreach.',
            ],
            [
                'asset' => 'Google Business and Social Posts',
                'purpose' => 'Draft professional Jeddah service updates for local conversion channels.',
                'status' => ($englishIssues + $arabicIssues) > 0 ? 'SEO checks recommended first' : 'Ready for draft planning',
                'next_step' => 'Use Campaign Studio for post copy, then publish manually after review.',
                'safety' => 'No automatic public posting from SEO Automation.',
            ],
        ];
    }

    private function marketReachAnalysis(SeoAutomationSetting $settings, int $englishIssues, int $arabicIssues, int $programmaticDrafts): array
    {
        $cities = collect($settings->target_cities ?: ['Jeddah', 'Riyadh', 'Dammam'])
            ->filter()
            ->take(3)
            ->values();
        $services = collect($settings->target_services ?: ['Facility Management', 'Cleaning Services', 'Manpower Supply'])
            ->filter()
            ->take(3)
            ->values();

        $rows = [];

        foreach ($cities as $index => $city) {
            $service = (string) ($services[$index] ?? $services->first() ?? 'Facility Management');
            $rows[] = [
                'market' => "{$city} - {$service}",
                'audience' => $this->audienceFor($service),
                'search_intent' => $this->intentFor($service),
                'recommended_action' => $this->marketActionFor($city, $service, $englishIssues, $arabicIssues, $programmaticDrafts),
                'language_focus' => $settings->generatesArabic()
                    ? ($arabicIssues > 0 ? 'English + Arabic readiness' : 'Bilingual conversion support')
                    : 'English priority',
                'priority' => $index === 0 || $englishIssues > 0 || $arabicIssues > 0 ? 'High' : 'Medium',
                'guardrail' => 'Admin advisory only; do not change slugs, canonicals, sitemap URLs, or publish status without separate review.',
            ];
        }

        if ($rows === []) {
            $rows[] = [
                'market' => 'Saudi Arabia - Facility Management',
                'audience' => 'Commercial, hospitality, industrial, and corporate facility decision-makers',
                'search_intent' => 'Corporate facility management and quotation intent',
                'recommended_action' => 'Confirm approved target cities and service lines before creating new draft topics.',
                'language_focus' => $settings->generatesArabic() ? 'English + Arabic readiness' : 'English priority',
                'priority' => 'High',
                'guardrail' => 'Admin advisory only; do not change slugs, canonicals, sitemap URLs, or publish status without separate review.',
            ];
        }

        return $rows;
    }

    private function audienceFor(string $service): string
    {
        $service = strtolower($service);

        return match (true) {
            str_contains($service, 'manpower'), str_contains($service, 'recruit') => 'HR, procurement, operations, and project managers needing compliant workforce support',
            str_contains($service, 'cleaning'), str_contains($service, 'housekeeping') => 'Facility, hotel, retail, office, and site managers needing reliable soft services',
            str_contains($service, 'hvac'), str_contains($service, 'electrical'), str_contains($service, 'plumbing'), str_contains($service, 'maintenance') => 'Property, maintenance, and operations managers needing technical response and planned maintenance',
            str_contains($service, 'civil'), str_contains($service, 'renovation'), str_contains($service, 'contract') => 'Project, procurement, and facility teams needing civil works and fit-out support',
            default => 'Commercial, hospitality, industrial, and corporate facility decision-makers',
        };
    }

    private function marketActionFor(string $city, string $service, int $englishIssues, int $arabicIssues, int $programmaticDrafts): string
    {
        if ($englishIssues > 0) {
            return "Resolve English SEO checks before expanding {$service} demand pages for {$city}.";
        }

        if ($arabicIssues > 0) {
            return "Complete Arabic-safe missing-field improvements before scaling bilingual {$service} content in {$city}.";
        }

        if ($programmaticDrafts > 0) {
            return "Review existing draft city-service pages and approve only unique {$city} proof, FAQs, and CTAs.";
        }

        return "Prepare one reviewed {$service} topic for {$city} with service-specific proof, internal links, and quotation CTA.";
    }

    private function connectorRecommendations(): array
    {
        return [
            [
                'tool' => 'Apollo / Demandbase / Actively',
                'use_case' => 'Find target facility, hospitality, retail, and project accounts for reviewed outreach lists.',
                'status' => 'Recommended later',
                'guardrail' => 'Export only approved prospects; do not bulk-send without sales approval.',
            ],
            [
                'tool' => 'Close / Sales',
                'use_case' => 'Sync qualified PSFM CRM leads to sales follow-up stages after admin validation.',
                'status' => 'Recommended later',
                'guardrail' => 'Keep PSFM CRM as the source of truth unless integration mapping is approved.',
            ],
            [
                'tool' => 'Notion / Linear / GitHub',
                'use_case' => 'Track content, SEO, admin UX, and technical backlog items with owner and due date.',
                'status' => 'Optional operations layer',
                'guardrail' => 'No code deployment or public content change from task notes alone.',
            ],
            [
                'tool' => 'Build Web Data Visualization',
                'use_case' => 'Create executive dashboards for leads, channels, SEO health, and site monitoring.',
                'status' => 'High-value reporting upgrade',
                'guardrail' => 'Use aggregated metrics; protect private lead contact details.',
            ],
            [
                'tool' => 'Particl Market Research / Coupler.io / Alhena AI / B12',
                'use_case' => 'Prepare reviewed market research, reporting, AI enrichment, and website ideation readiness without connecting production systems.',
                'status' => 'Readiness placeholders',
                'guardrail' => 'No API key exposure, data sync, public publishing, backlinks, alternate site deployment, or route changes without separate approval.',
            ],
        ];
    }

    private function authorityOpportunities(SeoAutomationSetting $settings): array
    {
        $primaryCity = collect($settings->target_cities ?: ['Jeddah'])->filter()->first() ?: 'Jeddah';

        return [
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
                'opportunity' => "{$primaryCity} service partner mentions",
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
            [
                'opportunity' => 'Recruitment and manpower authority listings',
                'target_page' => 'Manpower supply and career pages',
                'channel' => 'Relevant HR, recruitment, and business directories',
                'quality_check' => 'Confirm category relevance and avoid low-quality mass directories.',
                'owner' => 'HR / SEO',
                'priority' => 'Medium',
                'guardrail' => 'No candidate data sharing, spam submissions, or duplicate listings.',
            ],
        ];
    }

    private function generateWithOpenAi(array $snapshot): array
    {
        if (blank(config('psfm_ai.api_key'))) {
            return [];
        }

        $cacheKey = $this->snapshotCacheKey('seo_ai_recommendations', $snapshot);
        if ($cacheKey !== null) {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return $cached;
            }
        }

        $response = $this->openAi->create([
            'model' => config('psfm_ai.models.seo', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'You are a senior SEO strategist for Premium Support Facility Management Ltd in Saudi Arabia. Return concise JSON only. Preserve existing URLs, bilingual query-based Arabic structure, canonicals, redirects, sitemap hierarchy, and admin review workflow. Do not recommend fake ratings, unsupported certifications, guaranteed availability, keyword stuffing, auto backlinks, duplicate content, or route/canonical changes.',
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'business' => 'Premium Support Facility Management Ltd, Saudi Arabia',
                        'objective' => 'Improve SEO Automation prioritization, English and Arabic readiness, internal linking, service/blog content quality, and premium corporate lead generation without unsafe claims.',
                        'service_context' => 'Facility management, manpower supply, cleaning, housekeeping, HVAC, electrical, plumbing, civil works, renovation, contracting, commercial, industrial, hospitality, construction, and corporate clients in Saudi Arabia/GCC.',
                        'snapshot' => [
                            'score' => $snapshot['score'],
                            'label' => $snapshot['label'],
                            'metrics' => $snapshot['metrics'],
                            'rule_based_next_actions' => $snapshot['next_actions'],
                            'rule_based_opportunities' => $snapshot['content_opportunities'],
                            'market_reach_analysis' => $snapshot['market_reach_analysis'],
                            'guardrails' => $snapshot['guardrails'],
                        ],
                        'required_style' => 'Premium Saudi/GCC corporate, practical admin actions, bilingual-aware, conversion-focused, no unsupported claims.',
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
            ],
            'text' => $this->openAi->jsonSchemaTextFormat('psfm_seo_ai_recommendations', [
                'type' => 'object',
                'additionalProperties' => false,
                'properties' => [
                    'executive_summary' => ['type' => 'string'],
                    'next_actions' => [
                        'type' => 'array',
                        'items' => ['type' => 'string'],
                    ],
                    'content_opportunities' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'additionalProperties' => false,
                            'properties' => [
                                'title' => ['type' => 'string'],
                                'intent' => ['type' => 'string'],
                                'priority' => ['type' => 'string'],
                            ],
                            'required' => ['title', 'intent', 'priority'],
                        ],
                    ],
                    'risk_notes' => [
                        'type' => 'array',
                        'items' => ['type' => 'string'],
                    ],
                ],
                'required' => ['executive_summary', 'next_actions', 'content_opportunities', 'risk_notes'],
            ]),
            'max_output_tokens' => min(900, (int) config('psfm_ai.max_output_tokens', 420) + 300),
        ], (string) config('psfm_ai.reasoning_effort', 'low'), [
            'workflow' => 'seo_ai_recommendations',
            'timeout' => config('psfm_ai.structured.timeout', config('psfm_ai.timeout', 12)),
            'prompt_cache_key' => 'psfm-seo-ai-recommendations-v1',
        ]);

        $structured = is_array($response) ? $this->openAi->structuredOutput($response) : null;

        if (!is_array($structured)) {
            return [];
        }

        $result = [
            'executive_summary' => Str::limit((string) ($structured['executive_summary'] ?? ''), 500, ''),
            'next_actions' => array_slice(array_values(array_filter((array) ($structured['next_actions'] ?? []), 'is_string')), 0, 6),
            'content_opportunities' => array_slice(array_values(array_filter((array) ($structured['content_opportunities'] ?? []), 'is_array')), 0, 8),
            'risk_notes' => array_slice(array_values(array_filter((array) ($structured['risk_notes'] ?? []), 'is_string')), 0, 5),
        ];

        if ($cacheKey !== null) {
            Cache::put($cacheKey, $result, now()->addSeconds(max(60, (int) config('psfm_ai.cache.ttl_seconds', 3600))));
        }

        return $result;
    }

    private function snapshotCacheKey(string $prefix, array $snapshot): ?string
    {
        if (!config('psfm_ai.cache.enabled', true)) {
            return null;
        }

        return 'psfm_ai:' . $prefix . ':' . hash('sha256', json_encode($snapshot, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function latestAiRecommendation(): ?array
    {
        if (!Schema::hasTable('seo_generation_logs')) {
            return null;
        }

        $log = SeoGenerationLog::where('action', 'seo_ai_recommendations')->latest('id')->first();

        if (!$log) {
            return null;
        }

        return [
            'status' => $log->status,
            'message' => $log->message,
            'created_at' => optional($log->created_at)->toDateTimeString(),
            'recommendation' => (array) data_get($log->context, 'recommendation', []),
        ];
    }

    private function intentFor(string $service): string
    {
        $service = strtolower($service);

        return match (true) {
            str_contains($service, 'manpower') => 'Commercial manpower enquiry and monthly contract intent',
            str_contains($service, 'cleaning') => 'Office, retail, hotel, and facility cleaning quotation intent',
            str_contains($service, 'hvac'), str_contains($service, 'maintenance') => 'Technical maintenance and urgent support intent',
            default => 'Corporate facility management and quotation intent',
        };
    }

    private function summary(int $score, int $queuedTopics, int $draftsAwaitingReview, int $englishIssues, int $arabicIssues): string
    {
        if ($score >= 80) {
            return "SEO Automation is ready for controlled draft generation with {$queuedTopics} queued topic(s) and {$draftsAwaitingReview} draft(s) awaiting review.";
        }

        if ($score >= 55) {
            return "SEO Automation is usable, but the team should clear review items before scaling generation. Current signals: {$englishIssues} English and {$arabicIssues} Arabic issue(s).";
        }

        return 'SEO Automation needs admin attention before scaling. Resolve queue, audit, or failure signals first.';
    }

    private function scoreLabel(int $score): string
    {
        return $score >= 80 ? 'Ready' : ($score >= 55 ? 'Needs Review' : 'Action Required');
    }

    private function queuedTopics(): int
    {
        return Schema::hasTable('seo_topic_queues')
            ? SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count()
            : 0;
    }

    private function draftsAwaitingReview(): int
    {
        return Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 0)->count()
            : 0;
    }

    private function publishedGenerated(): int
    {
        return Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 1)->count()
            : 0;
    }

    private function programmaticDrafts(): int
    {
        return Schema::hasTable('programmatic_seo_pages')
            ? ProgrammaticSeoPage::where('status', 'draft')->count()
            : 0;
    }

    private function recentFailures(): int
    {
        return Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::where('status', 'failed')->where('created_at', '>=', now()->subDays(7))->count()
            : 0;
    }
}
