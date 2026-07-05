<?php

namespace App\Services;

use App\Models\AiDraftApprovalLog;
use App\Models\PsfmAiAgentConnectionSetting;
use App\Services\DigitalGrowth\DigitalGrowthDataImportManager;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class PsfmAiAgentsHubService
{
    public function __construct(private readonly DigitalGrowthDataImportManager $dataImports)
    {
    }

    public function dashboard(): array
    {
        return [
            'enabled' => (bool) config('psfm_ai.workspace_agents.enabled'),
            'access_token_configured' => filled(config('psfm_ai.workspace_agents.access_token')),
            'draft_ready' => (bool) config('psfm_ai.workspace_agents.enabled')
                && filled(config('psfm_ai.workspace_agents.access_token')),
            'agents' => $this->agents(),
            'draft_agents' => $this->draftAgents(),
            'connections' => $this->connectionSettings(),
            'manual_channels' => $this->manualChannels(),
            'data_import_sources' => $this->dataImports->readiness(),
            'guardrails' => $this->guardrails(),
            'draft_areas' => $this->draftAreas(),
            'latest_draft_logs' => $this->latestDraftLogs(),
        ];
    }

    public function connectionSettings(): array
    {
        $whatsappDestination = $this->whatsappDisplayNumber((string) config(
            'psfm.contact.assistant_whatsapp_href',
            config('psfm.contact.whatsapp_href', '966510502530')
        ));

        $defaults = [
            'email' => [
                'channel' => 'email',
                'enabled' => false,
                'mode' => 'manual_draft',
                'display_name' => 'PSFM Email Drafting',
                'destination' => config('mail.from.address', 'info@premium-sa.com'),
                'reply_to' => 'info@premium-sa.com',
                'metadata' => ['note' => 'Draft only. No automatic sending.'],
            ],
            'whatsapp' => [
                'channel' => 'whatsapp',
                'enabled' => false,
                'mode' => 'manual_draft',
                'display_name' => 'PSFM WhatsApp Drafting',
                'destination' => $whatsappDestination,
                'reply_to' => $whatsappDestination,
                'metadata' => ['note' => 'Draft only. Open manual WhatsApp link after approval.'],
            ],
        ];

        if (!Schema::hasTable('psfm_ai_agent_connection_settings')) {
            return $defaults;
        }

        foreach (PsfmAiAgentConnectionSetting::whereIn('channel', array_keys($defaults))->get() as $setting) {
            $defaults[$setting->channel] = array_replace($defaults[$setting->channel], $setting->toArray());
        }

        return $defaults;
    }

    public function updateConnection(string $channel, array $data, ?int $adminId = null): PsfmAiAgentConnectionSetting
    {
        if (!in_array($channel, ['email', 'whatsapp'], true)) {
            abort(404);
        }

        return PsfmAiAgentConnectionSetting::updateOrCreate(
            ['channel' => $channel],
            [
                'enabled' => (bool) ($data['enabled'] ?? false),
                'mode' => 'manual_draft',
                'display_name' => Str::limit((string) ($data['display_name'] ?? ''), 120, ''),
                'destination' => Str::limit((string) ($data['destination'] ?? ''), 180, ''),
                'reply_to' => Str::limit((string) ($data['reply_to'] ?? ''), 180, ''),
                'metadata' => [
                    'note' => Str::limit((string) ($data['note'] ?? ''), 500, ''),
                ],
                'updated_by_admin_id' => $adminId,
            ]
        );
    }

    public function draft(string $agentKey, string $input, ?int $adminId = null): array
    {
        if (!(bool) config('psfm_ai.workspace_agents.enabled')) {
            return ['ok' => false, 'message' => 'PSFM Workspace Agents are disabled in the server environment.'];
        }

        $agent = $this->agents()[$agentKey] ?? null;

        if (!$agent || !in_array($agentKey, $this->callableAgentKeys(), true)) {
            return ['ok' => false, 'message' => 'This agent is not connected for admin-panel draft calls yet.'];
        }

        if (blank($agent['api_endpoint'] ?? null)) {
            return ['ok' => false, 'message' => 'This agent does not have a Workspace Agent API endpoint configured.'];
        }

        $accessToken = (string) config('psfm_ai.workspace_agents.access_token');
        if (blank($accessToken)) {
            return ['ok' => false, 'message' => 'PSFM_WORKSPACE_AGENT_ACCESS_TOKEN is not configured server-side.'];
        }

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->connectTimeout((int) config('psfm_ai.workspace_agents.connect_timeout', 6))
                ->timeout((int) config('psfm_ai.workspace_agents.timeout', 45))
                ->post((string) $agent['api_endpoint'], [
                    'conversation_key' => 'psfm_admin_' . $agentKey,
                    'input' => $this->agentInput($agent, $input, $adminId),
                ]);
        } catch (\Throwable $exception) {
            return ['ok' => false, 'message' => Str::limit($exception->getMessage(), 300, '')];
        }

        if (!$response->successful()) {
            return [
                'ok' => false,
                'message' => 'Workspace Agent API request failed with status ' . $response->status() . '.',
            ];
        }

        return [
            'ok' => true,
            'queued' => $response->status() === 202,
            'message' => $response->status() === 202
                ? Arr::get($agent, 'name', 'Workspace Agent') . ' draft request queued. Review the Workspace Agent activity in ChatGPT.'
                : Arr::get($agent, 'name', 'Workspace Agent') . ' draft request completed.',
        ];
    }

    public function agents(): array
    {
        return collect((array) config('psfm_ai.workspace_agents.agents'))
            ->map(function (array $agent, string $key): array {
                $agent['key'] = $key;
                $agent['api_ready'] = filled($agent['api_endpoint'] ?? null);
                $agent['admin_callable'] = !empty($agent['published'])
                    && !empty($agent['admin_enabled'])
                    && $agent['api_ready'];

                return $agent;
            })
            ->all();
    }

    public function callableAgentKeys(): array
    {
        return collect($this->agents())
            ->filter(fn (array $agent): bool => !empty($agent['admin_callable']))
            ->keys()
            ->values()
            ->all();
    }

    private function draftAgents(): array
    {
        $priority = [
            'quotation_tender' => 0,
            'operations_site_visit' => 1,
            'lead_whatsapp' => 2,
            'email_attention' => 3,
        ];

        return collect($this->agents())
            ->filter(fn (array $agent): bool => !empty($agent['admin_callable']))
            ->sortBy(fn (array $agent): int => $priority[$agent['key']] ?? 50)
            ->values()
            ->all();
    }

    private function manualChannels(): array
    {
        return [
            'email' => [
                'label' => 'Email',
                'agent_key' => 'email_attention',
                'instruction' => 'Paste an email or inquiry. The agent drafts a reply and task notes only.',
            ],
            'whatsapp' => [
                'label' => 'WhatsApp',
                'agent_key' => 'lead_whatsapp',
                'instruction' => 'Paste a WhatsApp inquiry. The agent drafts reply text; admin sends manually after approval.',
            ],
        ];
    }

    private function guardrails(): array
    {
        return [
            'Draft-only mode: no automatic email or WhatsApp sending.',
            'GSC, GA4, PageSpeed, backlink, and keyword adapters are read-only; any write/sync/publish action requires separate approval.',
            'All Workspace Agent calls stay server-side with access tokens stored in .env only.',
            'Finance, HR, CRM, contract, and procurement outputs require management approval before action.',
            'Existing contact details, Arabic company name, live URL structure, approved SEO content, and brand identity stay protected.',
        ];
    }

    private function draftAreas(): array
    {
        return [
            'client_reply' => 'Client reply',
            'quotation_draft' => 'Quotation draft',
            'follow_up_message' => 'Follow-up message',
            'hr_candidate_reply' => 'HR candidate reply',
            'complaint_response' => 'Complaint response',
        ];
    }

    private function latestDraftLogs(): array
    {
        if (!Schema::hasTable('ai_draft_approval_logs')) {
            return [];
        }

        return AiDraftApprovalLog::latest('id')
            ->limit(10)
            ->get()
            ->map(fn (AiDraftApprovalLog $log): array => [
                'draft_type' => $log->draft_type,
                'source_module' => $log->source_module,
                'source_id' => $log->source_id,
                'status' => $log->status,
                'generated_by_admin_id' => $log->generated_by_admin_id,
                'reviewed_by_admin_id' => $log->reviewed_by_admin_id,
                'approved_by_admin_id' => $log->approved_by_admin_id,
                'sent_manually_by_admin_id' => $log->sent_manually_by_admin_id,
                'generated_at' => optional($log->generated_at ?: $log->created_at)->format('d M Y H:i'),
            ])
            ->all();
    }

    private function agentInput(array $agent, string $input, ?int $adminId): string
    {
        return 'Create a PSFM admin-panel draft only. Do not send, submit, publish, update CRM, or claim external action. '
            . 'Admin ID: ' . ($adminId ?: 'unknown') . '. Agent: ' . Arr::get($agent, 'name') . ".\n\n"
            . Str::limit($input, 6000, '');
    }

    private function whatsappDisplayNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?: '966510502530';

        return '+' . $digits;
    }
}
