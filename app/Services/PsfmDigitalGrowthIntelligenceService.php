<?php

namespace App\Services;

use App\Models\PsfmDigitalGrowthAuditRun;
use App\Models\PsfmDigitalGrowthFinding;
use App\Services\DigitalGrowth\DigitalGrowthDataImportManager;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PsfmDigitalGrowthIntelligenceService
{
    public function __construct(private readonly DigitalGrowthDataImportManager $dataImports)
    {
    }

    public function dashboard(): array
    {
        $latestRun = Schema::hasTable('psfm_digital_growth_audit_runs')
            ? PsfmDigitalGrowthAuditRun::with(['findings' => fn ($query) => $query->latest('id')->limit(12)])
                ->latest('id')
                ->first()
            : null;

        return [
            'configured' => $this->configurationStatus(),
            'sites' => $this->sites(),
            'sections' => $this->dashboardSections($latestRun),
            'latest_run' => $latestRun,
            'recent_runs' => $this->recentRuns(),
            'protected_assets' => $this->protectedAssets(),
            'guardrails' => $this->guardrails(),
            'integration_contract' => $this->integrationContract(),
            'data_imports' => $this->dataImports->readinessSnapshot(),
            'route_ready' => Route::has('backend_Digital_Growth_Intelligence_Index'),
        ];
    }

    public function runAudit(?int $adminId = null): array
    {
        $run = PsfmDigitalGrowthAuditRun::create([
            'run_uuid' => (string) Str::uuid(),
            'status' => 'running',
            'source' => 'dreamhost_laravel',
            'triggered_by_admin_id' => $adminId,
            'sites' => $this->sites(),
            'request_payload' => $this->agentRequestPayload(),
        ]);

        $agentResult = $this->callAgent($run->request_payload);
        $report = $agentResult['report'] ?? $this->fallbackReport($agentResult['message'] ?? null);
        $status = $agentResult['status'] ?? (($agentResult['ok'] ?? false) ? 'completed' : 'fallback');

        $run->update([
            'status' => $status,
            'dashboard_scores' => $report['dashboard_scores'] ?? [],
            'report_sections' => $report['report_sections'] ?? [],
            'developer_tasks' => $report['developer_tasks'] ?? [],
            'approval_items' => $report['approval_items'] ?? [],
            'access_needed' => $report['access_needed'] ?? [],
            'response_payload' => $agentResult['raw'] ?? $report,
            'executive_summary' => $report['executive_summary'] ?? null,
            'error_message' => ($agentResult['ok'] ?? false) ? null : ($agentResult['message'] ?? null),
            'completed_at' => now(),
        ]);

        $this->storeFindings($run, $report);

        return [
            'status' => $status,
            'run' => $run->fresh('findings'),
            'message' => $status === 'completed'
                ? 'Digital Growth Intelligence audit completed through the OpenAI Workspace Agent.'
                : ($status === 'queued'
                    ? 'Digital Growth Intelligence request was queued through the Workspace Agent API trigger.'
                    : 'Digital Growth Intelligence fallback report created. Configure the server-side Workspace Agent access token to run the live agent.'),
        ];
    }

    public function configurationStatus(): array
    {
        return [
            'enabled' => (bool) config('psfm_ai.digital_growth.enabled'),
            'endpoint_configured' => filled(config('psfm_ai.digital_growth.endpoint')),
            'trigger_id' => (string) config('psfm_ai.digital_growth.trigger_id'),
            'access_token_configured' => filled(config('psfm_ai.digital_growth.access_token')),
            'api_key_configured' => filled(config('psfm_ai.digital_growth.access_token')),
            'primary_tracker' => 'DreamHost Laravel database',
            'api_channel_state' => filled(config('psfm_ai.digital_growth.endpoint')) ? 'Ready for server-side call' : 'Missing endpoint',
        ];
    }

    private function callAgent(array $payload): array
    {
        if (!config('psfm_ai.digital_growth.enabled')) {
            return ['ok' => false, 'message' => 'Digital Growth Intelligence agent is disabled.'];
        }

        $accessToken = (string) config('psfm_ai.digital_growth.access_token');
        $endpoint = (string) config('psfm_ai.digital_growth.endpoint');

        if (blank($accessToken) || blank($endpoint)) {
            return ['ok' => false, 'message' => 'Agent endpoint or Workspace Agent access token is not configured on the server.'];
        }

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->connectTimeout((int) config('psfm_ai.digital_growth.connect_timeout', 6))
                ->timeout((int) config('psfm_ai.digital_growth.timeout', 45))
                ->post($endpoint, [
                    'conversation_key' => 'psfm_digital_growth_intelligence',
                    'input' => 'Run a DreamHost Laravel Digital Growth Intelligence request using this JSON payload: '
                        . json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ]);
        } catch (\Throwable $exception) {
            return [
                'ok' => false,
                'message' => Str::limit($exception->getMessage(), 300, ''),
            ];
        }

        $json = $response->json();

        if (!$response->successful()) {
            return [
                'ok' => false,
                'message' => 'Workspace Agent API request failed with status ' . $response->status() . '.',
                'raw' => is_array($json) ? $json : ['body' => Str::limit($response->body(), 1000, '')],
            ];
        }

        if ($response->status() === 202) {
            return [
                'ok' => true,
                'status' => 'queued',
                'message' => 'Workspace Agent API trigger accepted the request. The API queues the run and does not return a report body.',
                'raw' => ['status' => 202, 'accepted' => true],
                'report' => $this->fallbackReport('Workspace Agent API trigger accepted the request. Review the agent activity in ChatGPT; this API does not return the final report body to DreamHost.'),
            ];
        }

        $report = $this->normalizeAgentReport(is_array($json) ? $json : []);

        return [
            'ok' => true,
            'raw' => $json,
            'report' => $report,
        ];
    }

    private function normalizeAgentReport(array $payload): array
    {
        $structured = $this->extractStructuredArray($payload);

        if (is_array($structured)) {
            return array_replace_recursive($this->fallbackReport(), $structured);
        }

        $text = $this->extractText($payload);
        $report = $this->fallbackReport();

        if ($text !== '') {
            $report['executive_summary'] = Str::limit($text, 3000, '');
            $report['report_sections']['Monthly Report']['summary'] = Str::limit($text, 1500, '');
        }

        return $report;
    }

    private function extractStructuredArray(array $payload): ?array
    {
        foreach ([
            'report',
            'output.report',
            'result.report',
            'data.report',
            'structured',
            'output_json',
        ] as $path) {
            $value = data_get($payload, $path);

            if (is_array($value)) {
                return $value;
            }
        }

        $text = $this->extractText($payload);
        $decoded = json_decode($text, true);

        return json_last_error() === JSON_ERROR_NONE && is_array($decoded) ? $decoded : null;
    }

    private function extractText(array $payload): string
    {
        $candidates = [
            data_get($payload, 'output_text'),
            data_get($payload, 'text'),
            data_get($payload, 'message.content'),
            data_get($payload, 'result'),
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }

        $parts = [];

        foreach ((array) data_get($payload, 'output', []) as $item) {
            foreach ((array) data_get($item, 'content', []) as $content) {
                $text = data_get($content, 'text');
                if (is_string($text) && trim($text) !== '') {
                    $parts[] = trim($text);
                }
            }
        }

        return trim(implode("\n\n", $parts));
    }

    private function agentRequestPayload(): array
    {
        return [
            'request_type' => 'read_only_site_audit',
            'sites' => $this->sites(),
            'dashboard_sections' => array_keys($this->blankSections()),
            'protected_assets' => $this->protectedAssets(),
            'guardrails' => $this->guardrails(),
            'dreamhost_integration' => $this->integrationContract(),
            'data_imports' => $this->dataImports->importSnapshots($this->sites()),
            'required_output' => [
                'executive_summary',
                'dashboard_scores',
                'report_sections',
                'developer_tasks',
                'approval_items',
                'access_needed',
            ],
        ];
    }

    private function storeFindings(PsfmDigitalGrowthAuditRun $run, array $report): void
    {
        foreach ((array) ($report['developer_tasks'] ?? []) as $task) {
            $task = is_array($task) ? $task : ['title' => (string) $task];

            PsfmDigitalGrowthFinding::create([
                'audit_run_id' => $run->id,
                'site' => $task['site'] ?? null,
                'url' => $task['url'] ?? null,
                'category' => $task['category'] ?? 'Developer Task',
                'severity' => $task['severity'] ?? 'P2',
                'status' => 'open',
                'owner' => $task['owner'] ?? 'Web / SEO',
                'title' => Str::limit((string) ($task['title'] ?? 'Developer task'), 220, ''),
                'evidence' => $task['evidence'] ?? null,
                'business_impact' => $task['business_impact'] ?? null,
                'recommended_fix' => $task['recommended_fix'] ?? null,
                'codex_prompt' => $task['codex_prompt'] ?? null,
                'approval_required' => (bool) ($task['approval_required'] ?? true),
                'last_checked_at' => now(),
            ]);
        }

        foreach ((array) ($report['approval_items'] ?? []) as $item) {
            $item = is_array($item) ? $item : ['title' => (string) $item];

            PsfmDigitalGrowthFinding::create([
                'audit_run_id' => $run->id,
                'category' => $item['category'] ?? 'Approval Item',
                'severity' => $item['severity'] ?? 'P1',
                'status' => 'approval_required',
                'owner' => $item['owner'] ?? 'Management',
                'title' => Str::limit((string) ($item['title'] ?? 'Approval item'), 220, ''),
                'evidence' => $item['evidence'] ?? null,
                'business_impact' => $item['business_impact'] ?? null,
                'recommended_fix' => $item['recommended_fix'] ?? null,
                'approval_required' => true,
                'last_checked_at' => now(),
            ]);
        }
    }

    private function fallbackReport(?string $message = null): array
    {
        return [
            'executive_summary' => $message
                ? "The DreamHost dashboard is installed, but live OpenAI agent execution needs attention: {$message}"
                : 'PSFM Digital Growth Intelligence is ready for review-first audits. Configure connected data access for full GSC, GA4, backlink, keyword, and competitor reporting.',
            'dashboard_scores' => [
                'Website Health' => ['score' => 72, 'status' => 'Partial', 'note' => 'DreamHost module is ready; authenticated data tools still need connection.'],
                'SEO Score' => ['score' => 70, 'status' => 'Partial', 'note' => 'Local SEO structure can be reviewed; GSC/Semrush data may be unavailable.'],
                'Google Index Status' => ['score' => 0, 'status' => 'Access needed', 'note' => 'Connect Search Console evidence before scoring.'],
                'Backlink Opportunities' => ['score' => 0, 'status' => 'Access needed', 'note' => 'Connect backlink provider before scoring.'],
                'Blog Keyword Pipeline' => ['score' => 65, 'status' => 'Planning', 'note' => 'Saudi FM/manpower/maintenance topics can be prepared for review.'],
                'Competitor Gap' => ['score' => 0, 'status' => 'Access needed', 'note' => 'Connect keyword/competitor source before scoring.'],
                'Conversion Score' => ['score' => 68, 'status' => 'Partial', 'note' => 'CTA/form paths can be checked; GA4 conversion data needs access.'],
                'Developer Tasks' => ['score' => 80, 'status' => 'Ready', 'note' => 'Codex prompts can be generated from audit evidence.'],
                'Monthly Report' => ['score' => 75, 'status' => 'Ready', 'note' => 'Report snapshots can be stored in DreamHost.'],
            ],
            'report_sections' => $this->blankSections(),
            'developer_tasks' => [
                [
                    'title' => 'Connect server-side OpenAI Workspace Agent API credentials',
                    'category' => 'Integration',
                    'severity' => 'P1',
                    'owner' => 'Developer',
                    'evidence' => 'Digital Growth Intelligence endpoint is configured, but DreamHost must have a server-side Workspace Agent access token.',
                    'recommended_fix' => 'Set PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN in DreamHost .env using a ChatGPT Admin access token with Workspace Agents scope.',
                    'codex_prompt' => "Verify DreamHost .env has PSFM_DIGITAL_GROWTH_AGENT_ACCESS_TOKEN configured server-side only. Do not expose tokens in Blade, JavaScript, logs, or public endpoints. Run config:clear and test /admin/dashboard/digital-growth-intelligence.",
                    'approval_required' => true,
                ],
                [
                    'title' => 'Connect GSC, GA4, PageSpeed, backlink, and keyword data sources',
                    'category' => 'Data Access',
                    'severity' => 'P2',
                    'owner' => 'SEO / Admin',
                    'evidence' => 'Authenticated marketing data is required for full scoring.',
                    'recommended_fix' => 'Configure read-only adapter credentials in DreamHost .env, then enable PSFM_DIGITAL_GROWTH_IMPORT_LIVE only after management approves the source list.',
                    'codex_prompt' => 'Add read-only data import adapters for GSC, GA4, PageSpeed, backlink, and keyword sources. Keep all write actions approval-gated.',
                    'approval_required' => true,
                ],
            ],
            'approval_items' => [
                [
                    'title' => 'Approve live data-source connections',
                    'category' => 'Management Approval',
                    'severity' => 'P1',
                    'owner' => 'Management',
                    'recommended_fix' => 'Approve only read-only analytics and SEO data access first.',
                ],
            ],
            'access_needed' => [
                'ChatGPT Workspace Agent access token for the published Workspace Agent endpoint.',
                'Google Search Console read-only access for PSFM properties.',
                'GA4 read-only access for PSFM conversion and landing-page data.',
                'PageSpeed Insights API access or approved public PageSpeed fetch.',
                'Backlink and keyword provider read-only API access.',
            ],
        ];
    }

    private function blankSections(): array
    {
        return collect([
            'Website Health',
            'SEO Score',
            'Google Index Status',
            'Backlink Opportunities',
            'Blog Keyword Pipeline',
            'Competitor Gap',
            'Conversion Score',
            'Developer Tasks',
            'Monthly Report',
        ])->mapWithKeys(fn (string $section): array => [
            $section => [
                'summary' => 'Pending full live audit.',
                'status' => 'Pending',
                'priority' => 'Review',
            ],
        ])->all();
    }

    private function dashboardSections(?PsfmDigitalGrowthAuditRun $run): array
    {
        $scores = $run?->dashboard_scores ?: $this->fallbackReport()['dashboard_scores'];

        return collect($scores)->map(function ($item, string $label): array {
            return [
                'label' => $label,
                'score' => (int) data_get($item, 'score', 0),
                'status' => (string) data_get($item, 'status', 'Pending'),
                'note' => (string) data_get($item, 'note', data_get($item, 'summary', 'Awaiting audit evidence.')),
                'tone' => $this->scoreTone((int) data_get($item, 'score', 0)),
            ];
        })->values()->all();
    }

    private function recentRuns(): array
    {
        if (!Schema::hasTable('psfm_digital_growth_audit_runs')) {
            return [];
        }

        return PsfmDigitalGrowthAuditRun::latest('id')
            ->limit(6)
            ->get()
            ->all();
    }

    private function scoreTone(int $score): string
    {
        if ($score >= 80) {
            return 'success';
        }

        if ($score >= 60) {
            return 'warning';
        }

        return 'secondary';
    }

    private function sites(): array
    {
        return array_values(array_filter((array) config('psfm_ai.digital_growth.sites')));
    }

    private function protectedAssets(): array
    {
        return [
            'Existing contact details',
            'Arabic company name and approved Arabic wording',
            'Existing live URL structure, slugs, redirects, sitemap, canonical tags, and robots.txt',
            'Approved SEO content and brand identity',
        ];
    }

    private function guardrails(): array
    {
        return [
            'No live SEO, CMS, DNS, redirect, sitemap, robots, tracking, deployment, database, email, or outreach change without approval.',
            'DreamHost Laravel is the production dashboard and primary tracker.',
            'OpenAI agent output is intelligence and recommendations, not automatic execution.',
            'Data import adapters are read-only and do not store provider data or change external accounts unless a separate approved workflow is built.',
            'Every developer task must preserve approved URLs, Arabic wording, contact details, and brand identity.',
        ];
    }

    private function integrationContract(): array
    {
        return [
            'production_host' => 'DreamHost Laravel',
            'admin_route' => '/admin/dashboard/digital-growth-intelligence',
            'route_name' => 'backend_Digital_Growth_Intelligence_Index',
            'agent_trigger_id' => (string) config('psfm_ai.digital_growth.trigger_id'),
            'tracker' => 'psfm_digital_growth_audit_runs + psfm_digital_growth_findings',
            'approval_model' => 'Human approval before write actions',
            'data_import_model' => 'Read-only adapters for GSC, GA4, PageSpeed, backlink, and keyword sources',
        ];
    }
}
