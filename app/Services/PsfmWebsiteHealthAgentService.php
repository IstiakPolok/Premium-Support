<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\SeoGenerationLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmWebsiteHealthAgentService
{
    public function __construct(private readonly OpenAiResponsesClient $openAi)
    {
    }

    public function snapshot(): array
    {
        $routeChecks = $this->routeChecks();
        $seoSignals = $this->seoSignals();
        $draftCopy = $this->saudiMarketDrafts();
        $guardrails = $this->guardrails();
        $issues = collect($routeChecks)->where('status', '!=', 'Ready')->count()
            + collect($seoSignals)->where('status', '!=', 'Ready')->count();
        $score = max(0, 100 - ($issues * 8));

        return [
            'score' => $score,
            'tone' => $score >= 85 ? 'success' : ($score >= 65 ? 'warning' : 'danger'),
            'status' => $score >= 85 ? 'Ready for review' : ($score >= 65 ? 'Needs admin review' : 'Action required'),
            'ai_configured' => filled(config('psfm_ai.api_key')),
            'summary' => $this->summary($score, $issues),
            'route_checks' => $routeChecks,
            'seo_signals' => $seoSignals,
            'draft_copy' => $draftCopy,
            'guardrails' => $guardrails,
            'assistant_recommendations' => $this->specializedAssistants(),
            'next_actions' => $this->nextActions($issues, $routeChecks, $seoSignals),
            'agent_contract' => [
                'mode' => 'Review-first',
                'allowed' => [
                    'Read Laravel routes and admin readiness signals.',
                    'Summarize SEO automation, public-page, English, Arabic, and market-positioning opportunities.',
                    'Create internal review evidence in SEO generation logs.',
                ],
                'blocked' => [
                    'No auto-publish.',
                    'No delete.',
                    'No route, slug, canonical, sitemap, robots, backlink, email, cache, or deployment action.',
                    'No public content rewrite without admin approval.',
                ],
            ],
        ];
    }

    public function runReview(): array
    {
        $snapshot = $this->snapshot();
        $aiRecommendation = $this->generateAiRecommendation($snapshot);
        $fallbackUsed = $aiRecommendation === [];

        if ($fallbackUsed) {
            $aiRecommendation = [
                'executive_summary' => $snapshot['summary'],
                'priority_actions' => $snapshot['next_actions'],
                'content_drafts' => $snapshot['draft_copy'],
                'guardrails' => $snapshot['guardrails'],
            ];
        }

        $status = $fallbackUsed ? 'fallback' : 'completed';
        $message = $fallbackUsed
            ? 'Website Health Agent completed with rule-based fallback because OpenAI is not configured or returned no usable structured output.'
            : 'Website Health Agent completed a review-first AI recommendation.';

        if (Schema::hasTable('seo_generation_logs')) {
            SeoGenerationLog::create([
                'action' => 'website_health_agent_review',
                'status' => $status,
                'message' => $message,
                'context' => [
                    'score' => $snapshot['score'],
                    'fallback_used' => $fallbackUsed,
                    'recommendation' => $aiRecommendation,
                    'guardrail' => 'Review-first only. No public page, SEO URL, slug, canonical, sitemap, robots, cache, backlink, email, or deployment action was changed.',
                ],
            ]);
        }

        return [
            'status' => $status,
            'message' => $message,
            'snapshot' => $snapshot,
            'recommendation' => $aiRecommendation,
            'openai_failure' => $this->adminOpenAiFailure(),
        ];
    }

    public function latestReview(): ?array
    {
        if (!Schema::hasTable('seo_generation_logs')) {
            return null;
        }

        $log = SeoGenerationLog::where('action', 'website_health_agent_review')->latest('id')->first();

        if (!$log) {
            return null;
        }

        return [
            'status' => $log->status,
            'message' => $log->message,
            'created_at' => optional($log->created_at)->toDateTimeString(),
            'recommendation' => data_get($log->context, 'recommendation', []),
            'fallback_used' => (bool) data_get($log->context, 'fallback_used', false),
        ];
    }

    private function routeChecks(): array
    {
        $routes = [
            ['label' => 'Home', 'route' => 'home_Index', 'scope' => 'Public'],
            ['label' => 'Services', 'route' => 'frontend_Service_Index', 'scope' => 'Public'],
            ['label' => 'Contact', 'route' => 'frontend_Contact_Index', 'scope' => 'Public'],
            ['label' => 'Vendor Registration', 'route' => 'frontend_Vendor_Registration_Create', 'scope' => 'Public'],
            ['label' => 'RFQ', 'route' => 'frontend_Rfq_Index', 'scope' => 'Public'],
            ['label' => 'Blog', 'route' => 'frontend_Blog_Index', 'scope' => 'Public'],
            ['label' => 'Website AI Message', 'route' => 'frontend_Ai_Assistant_Message', 'scope' => 'Public API'],
            ['label' => 'Website AI Lead', 'route' => 'frontend_Ai_Assistant_Lead', 'scope' => 'Public API'],
            ['label' => 'Employee Login', 'route' => 'employee_Login', 'scope' => 'Portal'],
            ['label' => 'Supplier Login', 'route' => 'supplier_Login', 'scope' => 'Portal'],
            ['label' => 'Support Login', 'route' => 'support_Login', 'scope' => 'Portal'],
            ['label' => 'SEO Automation', 'route' => 'backend_Seo_Automation_Index', 'scope' => 'Admin'],
            ['label' => 'Automation Center', 'route' => 'backend_Automation_Center_Index', 'scope' => 'Admin'],
            ['label' => 'Website Health Agent', 'route' => 'backend_Website_Health_Agent_Index', 'scope' => 'Admin'],
        ];

        return collect($routes)->map(function (array $item): array {
            $exists = Route::has($item['route']);

            return [
                'label' => $item['label'],
                'scope' => $item['scope'],
                'route' => $item['route'],
                'status' => $exists ? 'Ready' : 'Missing route',
                'tone' => $exists ? 'success' : 'danger',
                'next_step' => $exists ? 'Route name resolves.' : 'Fix the route name or menu link before publishing related admin guidance.',
            ];
        })->values()->all();
    }

    private function seoSignals(): array
    {
        $draftsAwaitingReview = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 0)->count()
            : 0;
        $publishedGenerated = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 1)->count()
            : 0;

        return [
            [
                'label' => 'Review-first draft safety',
                'status' => $publishedGenerated === 0 ? 'Ready' : 'Review',
                'tone' => $publishedGenerated === 0 ? 'success' : 'warning',
                'detail' => $publishedGenerated === 0
                    ? 'Generated drafts are not being auto-published.'
                    : "{$publishedGenerated} generated post(s) are published; confirm each was manually approved.",
            ],
            [
                'label' => 'Draft review workload',
                'status' => $draftsAwaitingReview <= 10 ? 'Ready' : 'Review',
                'tone' => $draftsAwaitingReview <= 10 ? 'success' : 'warning',
                'detail' => "{$draftsAwaitingReview} generated draft(s) are waiting for admin review.",
            ],
            [
                'label' => 'OpenAI configuration',
                'status' => filled(config('psfm_ai.api_key')) ? 'Ready' : 'Fallback',
                'tone' => filled(config('psfm_ai.api_key')) ? 'success' : 'secondary',
                'detail' => filled(config('psfm_ai.api_key'))
                    ? 'OPENAI_API_KEY is configured for approved review workflows.'
                    : 'Rule-based fallback remains available until OPENAI_API_KEY is configured.',
            ],
        ];
    }

    private function nextActions(int $issues, array $routeChecks, array $seoSignals): array
    {
        $actions = [];

        foreach (array_merge($routeChecks, $seoSignals) as $check) {
            if (($check['status'] ?? 'Ready') !== 'Ready') {
                $actions[] = $check['next_step'] ?? $check['detail'] ?? 'Review this signal before public changes.';
            }
        }

        if ($issues === 0) {
            $actions[] = 'Run visual QA on home, services, RFQ, vendor registration, and Arabic pages before approving copy changes.';
            $actions[] = 'Prepare Saudi-market H1 and CTA copy as admin-review drafts only.';
        }

        return array_slice(array_values(array_unique($actions)), 0, 6);
    }

    private function saudiMarketDrafts(): array
    {
        return [
            [
                'surface' => 'Home H1 draft',
                'english' => 'Premium Facility Management, Manpower Supply and Maintenance Services in Saudi Arabia',
                'arabic' => 'خدمات إدارة المرافق وتوريد العمالة والصيانة باحترافية في المملكة العربية السعودية',
                'review_note' => 'Draft only. Preserve the current URL and canonical structure.',
            ],
            [
                'surface' => 'RFQ CTA draft',
                'english' => 'Request a reviewed proposal for your facility, manpower, cleaning, maintenance, or contracting requirement.',
                'arabic' => 'اطلب عرضاً مدروساً لاحتياجك في إدارة المرافق أو العمالة أو التنظيف أو الصيانة أو المقاولات.',
                'review_note' => 'Draft only. Use after management approves wording and service scope.',
            ],
            [
                'surface' => 'Vendor trust copy draft',
                'english' => 'Register as a PSFM vendor for compliant supplier review, document validation, and long-term project readiness.',
                'arabic' => 'سجل كمورد لدى PSFM للمراجعة النظامية والتحقق من المستندات والاستعداد للمشاريع طويلة الأجل.',
                'review_note' => 'Draft only. Do not change vendor upload validation or public form route without separate QA.',
            ],
        ];
    }

    private function guardrails(): array
    {
        return [
            'Preserve existing SEO URLs, slugs, canonicals, sitemap, robots, and indexed structure unless a confirmed technical defect is fixed.',
            'Keep AI output as admin-review guidance or draft copy; never publish automatically.',
            'Do not create backlinks, outreach, public posts, emails, cache clears, sitemap rebuilds, or deployments from the agent.',
            'Use competitor research for positioning only; never copy competitor content or unsupported claims.',
        ];
    }

    private function specializedAssistants(): array
    {
        return [
            [
                'name' => 'SEO Review Assistant',
                'owner' => 'Marketing',
                'workflow' => 'Draft keyword, internal-link, alt-text, and bilingual SEO recommendations for admin approval.',
                'route' => 'backend_Seo_Automation_Index',
                'approval' => 'SEO manager approval before publish or optimization action.',
                'guardrail' => 'No URL, slug, canonical, sitemap, robots, redirect, or publish-status change.',
            ],
            [
                'name' => 'Blog Writing Assistant',
                'owner' => 'Marketing',
                'workflow' => 'Prepare English and Arabic blog drafts, outlines, FAQs, and image briefs for review.',
                'route' => 'backend_Blogs_Index',
                'approval' => 'Editor approval before publishing.',
                'guardrail' => 'Draft/noindex only until manual approval; no duplicate title or topic generation.',
            ],
            [
                'name' => 'Service Content Assistant',
                'owner' => 'Operations / Marketing',
                'workflow' => 'Recommend premium Saudi service copy improvements and city-service positioning.',
                'route' => 'backend_Services_Index',
                'approval' => 'Operations approval for scope accuracy before content update.',
                'guardrail' => 'No route, slug, canonical, service hierarchy, or pricing commitment change.',
            ],
            [
                'name' => 'Inquiry Reply Assistant',
                'owner' => 'Sales',
                'workflow' => 'Summarize lead intent and draft professional WhatsApp/email replies.',
                'route' => 'backend_Leads_Index',
                'approval' => 'Sales coordinator sends only after review.',
                'guardrail' => 'No automatic sending, pricing promise, dispatch commitment, or unsupported claim.',
            ],
            [
                'name' => 'Quotation Assistant',
                'owner' => 'Sales / Management',
                'workflow' => 'Prepare quotation scope notes, missing-information checklists, and proposal drafts.',
                'route' => 'backend_Leads_Index',
                'approval' => 'Management approval before any quotation is shared.',
                'guardrail' => 'No final price, contract, or commercial commitment without human approval.',
            ],
            [
                'name' => 'HR Assistant',
                'owner' => 'HR',
                'workflow' => 'Summarize applications, workforce needs, onboarding gaps, and employee portal requests.',
                'route' => 'backend_Erp_Employees_Index',
                'approval' => 'HR approval before contacting candidates or changing records.',
                'guardrail' => 'No hiring, termination, payroll, or private HR record action automatically.',
            ],
            [
                'name' => 'Operations Assistant',
                'owner' => 'Operations',
                'workflow' => 'Review service bookings, manpower readiness, documents, attendance, and escalation notes.',
                'route' => 'backend_Erp_Dashboard',
                'approval' => 'Operations supervisor approval before field action.',
                'guardrail' => 'No schedule, dispatch, vendor, attendance, or payroll update automatically.',
            ],
            [
                'name' => 'Media Library Assistant',
                'owner' => 'Web Admin',
                'workflow' => 'Review duplicate, oversized, missing, hidden useful, orphan, and unused assets.',
                'route' => 'backend_Media_Speed_Health_Index',
                'approval' => 'Web admin approval before reconnecting, replacing, or quarantine planning.',
                'guardrail' => 'No automatic delete or file movement; backup/quarantine review first.',
            ],
            [
                'name' => 'Admin Help Assistant',
                'owner' => 'Admin',
                'workflow' => 'Explain where to manage CMS, ERP, SEO, leads, vendors, and portal settings.',
                'route' => 'backend_Home_Index',
                'approval' => 'Admin chooses each action manually.',
                'guardrail' => 'No permission, role, route, or database update from guidance alone.',
            ],
            [
                'name' => 'Translation Assistant',
                'owner' => 'Marketing / Admin',
                'workflow' => 'Draft Arabic and English wording with corporate Saudi tone.',
                'route' => 'backend_Page_Sections_Index',
                'approval' => 'Bilingual reviewer approval before public use.',
                'guardrail' => 'No automatic overwrite of admin-managed content or SEO metadata.',
            ],
            [
                'name' => 'Website QA Assistant',
                'owner' => 'Web Admin',
                'workflow' => 'Create review tasks for visual layout, forms, broken links, EN/AR rendering, and mobile QA.',
                'route' => 'backend_Website_Health_Agent_Index',
                'approval' => 'Developer/admin approval before fixes or deployment.',
                'guardrail' => 'No cache clear, deployment, sitemap rebuild, or public change automatically.',
            ],
            [
                'name' => 'ERP Reports Assistant',
                'owner' => 'Management',
                'workflow' => 'Summarize ERP vendors, employees, documents, payroll, attendance, and client operations into review reports.',
                'route' => 'backend_Erp_Dashboard',
                'approval' => 'Management approval before exporting or sharing.',
                'guardrail' => 'No private data export, external sync, payroll update, or vendor status change automatically.',
            ],
        ];
    }

    private function summary(int $score, int $issues): string
    {
        if ($issues === 0) {
            return "Website Health Agent readiness is {$score}%. Current signals support a controlled visual QA and draft-only Saudi market copy review.";
        }

        return "Website Health Agent readiness is {$score}%. {$issues} signal(s) need admin review before scaling SEO automation or public copy updates.";
    }

    private function generateAiRecommendation(array $snapshot): array
    {
        if (blank(config('psfm_ai.api_key'))) {
            return [];
        }

        $cacheKey = $this->snapshotCacheKey('website_health_agent_review', $snapshot);
        if ($cacheKey !== null) {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return $cached;
            }
        }

        $schema = [
            'type' => 'object',
            'additionalProperties' => false,
            'properties' => [
                'executive_summary' => ['type' => 'string'],
                'priority_actions' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
                'content_drafts' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'properties' => [
                            'surface' => ['type' => 'string'],
                            'english' => ['type' => 'string'],
                            'arabic' => ['type' => 'string'],
                            'review_note' => ['type' => 'string'],
                        ],
                        'required' => ['surface', 'english', 'arabic', 'review_note'],
                    ],
                ],
                'risk_notes' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
            ],
            'required' => ['executive_summary', 'priority_actions', 'content_drafts', 'risk_notes'],
        ];

        $payload = $this->openAi->create([
            'model' => config('psfm_ai.models.health_agent', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
            'input' => [
                [
                    'role' => 'system',
                    'content' => 'You are a review-first PSFM Saudi facility management website health agent. Recommend admin-reviewed fixes only. Do not instruct auto-publish, URL changes, sitemap changes, backlinks, emails, cache clears, deployments, or public content changes without approval.',
                ],
                [
                    'role' => 'user',
                    'content' => 'Review this PSFM website/admin readiness snapshot and return concise Saudi/GCC corporate recommendations for admin review: ' . json_encode($snapshot, JSON_UNESCAPED_SLASHES),
                ],
            ],
            'text' => $this->openAi->jsonSchemaTextFormat('psfm_website_health_agent_review', $schema),
            'max_output_tokens' => min(1000, (int) config('psfm_ai.max_output_tokens', 420) + 400),
        ], (string) config('psfm_ai.reasoning_effort', 'low'), [
            'workflow' => 'website_health_agent_review',
            'timeout' => config('psfm_ai.structured.timeout', config('psfm_ai.timeout', 12)),
            'prompt_cache_key' => 'psfm-website-health-agent-v1',
        ]);

        $structured = is_array($payload) ? $this->openAi->structuredOutput($payload) : null;

        if (!is_array($structured)) {
            return [];
        }

        if ($cacheKey !== null) {
            Cache::put($cacheKey, $structured, now()->addSeconds(max(60, (int) config('psfm_ai.cache.ttl_seconds', 3600))));
        }

        return $structured;
    }

    private function snapshotCacheKey(string $prefix, array $snapshot): ?string
    {
        if (!config('psfm_ai.cache.enabled', true)) {
            return null;
        }

        return 'psfm_ai:' . $prefix . ':' . hash('sha256', json_encode($snapshot, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function adminOpenAiFailure(): ?string
    {
        $failure = $this->openAi->lastFailure();

        if (!$failure) {
            return null;
        }

        if (($failure['type'] ?? null) === 'configuration') {
            return 'OPENAI_API_KEY is not configured. Rule-based fallback was used.';
        }

        $status = (int) ($failure['status'] ?? 0);

        if ($status === 401 || $status === 403) {
            return 'OpenAI authentication or model access failed. Check the server OPENAI_API_KEY and project/model permissions.';
        }

        if ($status === 429) {
            return 'OpenAI quota or rate limit was reached. Try again later or review project limits.';
        }

        if ($status >= 500) {
            return 'OpenAI service returned a temporary server error. Rule-based fallback was used.';
        }

        return Str::limit((string) data_get($failure, 'message', data_get($failure, 'body', 'OpenAI request failed.')), 220, '');
    }
}
