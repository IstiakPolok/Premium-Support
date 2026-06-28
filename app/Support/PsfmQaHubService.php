<?php

namespace App\Support;

use App\Models\Admin;
use App\Models\AiApprovalHistory;
use App\Models\AiApprovalItem;
use App\Models\PsfmQaCycle;
use App\Models\PsfmQaCycleCheck;
use App\Models\PsfmQaExternalSync;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PsfmQaHubService
{
    public const NOTION_APPROVAL_PHRASE = 'I APPROVE LIVE NOTION SYNC';

    public function summary(): array
    {
        $total = PsfmQaCycle::count();
        $needsApproval = PsfmQaCycle::where('status', 'Needs Approval')->count();
        $verified = PsfmQaCycle::where('status', 'Verified')->count();
        $blockedSync = PsfmQaExternalSync::where('status', 'blocked')->count();

        return [
            'total_cycles' => $total,
            'verified_cycles' => $verified,
            'needs_approval' => $needsApproval,
            'blocked_syncs' => $blockedSync,
            'latest_cycle' => PsfmQaCycle::latest('id')->first(),
            'guardrail' => 'No deletion, publishing, SEO structure change, campaign modification, CRM mutation, external email, DNS change, or large sync runs are triggered automatically.',
        ];
    }

    public function createCycle(array $data, ?Admin $admin): PsfmQaCycle
    {
        return PsfmQaCycle::create([
            'cycle_uid' => $data['cycle_uid'] ?? $this->newCycleUid(),
            'task_title' => $data['task_title'],
            'subsystem' => $data['subsystem'] ?? 'Admin QA Hub',
            'status' => 'In Review',
            'completed_fixes' => $data['completed_fixes'] ?? 'Cycle opened for controlled verification. No production change has been made by this QA record.',
            'duplicate_summary' => $data['duplicate_summary'] ?? 'Pending duplicate review across modules, buttons, records, files, images, reports, and external sync keys.',
            'speed_media_summary' => $data['speed_media_summary'] ?? 'Pending media and speed health review.',
            'export_summary' => $data['export_summary'] ?? 'Pending export verification.',
            'crm_seo_campaign_status' => $data['crm_seo_campaign_status'] ?? 'Pending CRM, SEO automation, campaign, inquiry, job application, and AI assistant checks.',
            'connector_sync_status' => $data['connector_sync_status'] ?? 'Not synced. External sync requires approval and dedupe evidence.',
            'particl_notes' => $data['particl_notes'] ?? 'Particl Market Research is advisory only; no private PSFM CRM, applicant, vendor, or client data is sent.',
            'approval_requirements' => $data['approval_requirements'] ?? 'Approval required before publishing, deleting, SEO structure changes, campaign changes, sensitive exports, or live external sync.',
            'next_safe_step' => $data['next_safe_step'] ?? 'Record first verification check, then second verification check before marking complete.',
            'daily_assistant_summary' => $data['daily_assistant_summary'] ?? 'Daily Operations Assistant remains internal report-only at 08:30 Asia/Riyadh.',
            'safe_improvement_list' => $this->listFromText($data['safe_improvement_list'] ?? 'Open QA cycle, log evidence, flag duplicate risks, create approval items, export internal reports.'),
            'risk_flags' => $this->listFromText($data['risk_flags'] ?? 'External sync, sensitive export, public content change, SEO structure change, record deletion.'),
            'created_by_admin_id' => $admin?->id,
        ]);
    }

    public function recordCheck(PsfmQaCycle $cycle, array $data, ?Admin $admin): PsfmQaCycleCheck
    {
        $check = $cycle->checks()->create([
            'check_stage' => $data['check_stage'],
            'result' => $data['result'],
            'summary' => $data['summary'] ?? null,
            'issues_found' => $data['issues_found'] ?? null,
            'duplicates_detected' => $data['duplicates_detected'] ?? null,
            'safe_improvements' => $this->listFromText($data['safe_improvements'] ?? ''),
            'risky_actions' => $this->listFromText($data['risky_actions'] ?? ''),
            'approval_required' => (bool) ($data['approval_required'] ?? false),
            'checked_by_admin_id' => $admin?->id,
            'checked_at' => now(),
        ]);

        $updates = [
            'last_checked_at' => now(),
            'double_check_results' => $data['summary'] ?? $cycle->double_check_results,
            'issues_found' => $data['issues_found'] ?? $cycle->issues_found,
            'next_safe_step' => $data['next_safe_step'] ?? $this->nextStepFor($cycle, $check),
            'status' => $this->statusAfterCheck($cycle, $check),
        ];

        if ($check->check_stage === 'first_check') {
            $updates['first_check_result'] = $check->result;
            $updates['first_checked_at'] = $check->checked_at;
        }

        if ($check->check_stage === 'second_check') {
            $updates['second_check_result'] = $check->result;
            $updates['second_checked_at'] = $check->checked_at;
            $updates['completed_at'] = $check->result === 'Pass' && !$check->approval_required ? now() : null;
        }

        if ($check->check_stage === 'duplicate_check') {
            $updates['duplicate_summary'] = $data['duplicates_detected'] ?: $data['summary'] ?? $cycle->duplicate_summary;
        }

        if ($check->check_stage === 'performance_check') {
            $updates['speed_media_summary'] = $data['summary'] ?? $cycle->speed_media_summary;
        }

        if ($check->check_stage === 'export_check') {
            $updates['export_summary'] = $data['summary'] ?? $cycle->export_summary;
        }

        if ($check->check_stage === 'crm_seo_campaign_check') {
            $updates['crm_seo_campaign_status'] = $data['summary'] ?? $cycle->crm_seo_campaign_status;
        }

        if ($check->check_stage === 'connector_sync_check') {
            $updates['connector_sync_status'] = $data['summary'] ?? $cycle->connector_sync_status;
        }

        if ($check->approval_required) {
            $updates['status'] = 'Needs Approval';
            $updates['approval_requirements'] = $data['risky_actions'] ?? $cycle->approval_requirements;
            $this->upsertApprovalItem($cycle, $check, $admin);
        }

        $cycle->update($updates);

        return $check;
    }

    public function syncNotion(PsfmQaCycle $cycle, ?Admin $admin, string $approvalPhrase): PsfmQaExternalSync
    {
        $externalKey = 'psfm_qa_cycle:' . $cycle->cycle_uid;
        $sync = PsfmQaExternalSync::updateOrCreate(
            ['connector' => 'notion', 'external_key' => $externalKey],
            [
                'psfm_qa_cycle_id' => $cycle->id,
                'action' => 'notion_upsert',
                'approval_phrase' => $approvalPhrase,
                'approved_by_admin_id' => $admin?->id,
                'request_summary' => 'QA Hub Notion sync requested with dedupe key ' . $externalKey . '.',
            ]
        );

        if ($approvalPhrase !== self::NOTION_APPROVAL_PHRASE) {
            $sync->update([
                'status' => 'pending_approval',
                'dedupe_checked' => false,
                'duplicate_found' => false,
                'response_summary' => 'Live Notion sync blocked until the exact approval phrase is submitted.',
            ]);
            $this->upsertConnectorApprovalItem($cycle, 'Notion live sync approval required', 'Submit exact approval phrase before any Notion write.', $admin);

            return $sync->refresh();
        }

        $apiKey = (string) config('psfm_integrations.tools.notion.required_values.NOTION_API_KEY');
        $databaseId = (string) config('psfm_integrations.tools.notion.database_id');

        if ($apiKey === '' || $databaseId === '') {
            $sync->update([
                'status' => 'blocked',
                'dedupe_checked' => false,
                'duplicate_found' => false,
                'response_summary' => 'NOTION_API_KEY or NOTION_DATABASE_ID is missing. No external record was created.',
            ]);
            $this->upsertConnectorApprovalItem($cycle, 'Notion configuration required', 'Configure approved Notion API key and QA database ID before live sync.', $admin);

            return $sync->refresh();
        }

        $headers = [
            'Authorization' => 'Bearer ' . $apiKey,
            'Notion-Version' => '2022-06-28',
            'Content-Type' => 'application/json',
        ];

        $propertyNames = (array) config('psfm_integrations.tools.notion.qa_properties', []);
        $titleProperty = (string) ($propertyNames['title'] ?? 'Name');
        $externalKeyProperty = (string) ($propertyNames['external_key'] ?? 'External Key');
        $statusProperty = (string) ($propertyNames['status'] ?? 'Status');
        $subsystemProperty = (string) ($propertyNames['subsystem'] ?? 'Subsystem');

        $queryResponse = Http::withHeaders($headers)
            ->post("https://api.notion.com/v1/databases/{$databaseId}/query", [
                'filter' => [
                    'property' => $externalKeyProperty,
                    'rich_text' => [
                        'equals' => $externalKey,
                    ],
                ],
                'page_size' => 1,
            ]);

        if (!$queryResponse->successful()) {
            $sync->update([
                'status' => 'failed',
                'dedupe_checked' => false,
                'response_summary' => Str::limit($queryResponse->body(), 1000, ''),
            ]);

            return $sync->refresh();
        }

        $existingPageId = data_get($queryResponse->json(), 'results.0.id');
        $sync->update([
            'dedupe_checked' => true,
            'duplicate_found' => filled($existingPageId),
        ]);

        $payload = [
            'properties' => [
                $titleProperty => ['title' => [['text' => ['content' => Str::limit($cycle->task_title, 120, '')]]]],
                $externalKeyProperty => ['rich_text' => [['text' => ['content' => $externalKey]]]],
                $statusProperty => ['rich_text' => [['text' => ['content' => (string) $cycle->status]]]],
                $subsystemProperty => ['rich_text' => [['text' => ['content' => (string) $cycle->subsystem]]]],
            ],
        ];

        $writeResponse = $existingPageId
            ? Http::withHeaders($headers)->patch("https://api.notion.com/v1/pages/{$existingPageId}", $payload)
            : Http::withHeaders($headers)->post('https://api.notion.com/v1/pages', $payload + ['parent' => ['database_id' => $databaseId]]);

        $sync->update([
            'external_id' => $existingPageId ?: data_get($writeResponse->json(), 'id'),
            'status' => $writeResponse->successful() ? 'synced' : 'failed',
            'response_summary' => $writeResponse->successful()
                ? ($existingPageId ? 'Updated existing Notion QA cycle record.' : 'Created Notion QA cycle record.')
                : Str::limit($writeResponse->body(), 1000, ''),
            'synced_at' => $writeResponse->successful() ? now() : null,
        ]);

        $cycle->update([
            'connector_sync_status' => $writeResponse->successful()
                ? 'Notion synced with dedupe key ' . $externalKey . '. Coupler.io remains reporting-only until field mapping approval.'
                : 'Notion sync failed; review sync log before retry.',
        ]);

        return $sync->refresh();
    }

    public function upsertConnectorApprovalItem(PsfmQaCycle $cycle, string $title, string $nextStep, ?Admin $admin): AiApprovalItem
    {
        $item = AiApprovalItem::updateOrCreate(
            ['key' => 'qa-hub-sync-' . $cycle->cycle_uid],
            [
                'initiative' => 'QA Hub Connector Governance',
                'area' => 'Notion / Coupler.io / External Sync',
                'status' => 'Pending management approval',
                'approval_gate' => 'Admin approves connector scope, dedupe key, data fields, retention, and rollback.',
                'next_step' => $nextStep,
                'guardrail' => 'No private lead, candidate, vendor, payroll, or customer data sync without separate approval.',
                'route_name' => 'backend_Qa_Hub_Index',
                'permission' => 'qa_hub.sync',
                'owner' => 'Admin / IT',
                'tone' => 'warning',
            ]
        );

        AiApprovalHistory::create([
            'ai_approval_item_id' => $item->id,
            'item_key' => $item->key,
            'initiative' => $item->initiative,
            'previous_status' => null,
            'new_status' => $item->status,
            'management_note' => $title . ' for ' . $cycle->cycle_uid,
            'changed_by' => $admin?->id,
            'changed_at' => now(),
        ]);

        return $item;
    }

    private function upsertApprovalItem(PsfmQaCycle $cycle, PsfmQaCycleCheck $check, ?Admin $admin): AiApprovalItem
    {
        $item = AiApprovalItem::updateOrCreate(
            ['key' => 'qa-hub-approval-' . $cycle->cycle_uid],
            [
                'initiative' => 'QA Hub - ' . Str::limit($cycle->task_title, 120, ''),
                'area' => 'PSFM Admin QA Hub',
                'status' => 'Pending management approval',
                'approval_gate' => 'Admin review required for risky or destructive action.',
                'next_step' => $cycle->next_safe_step ?: 'Review risky actions before any production change.',
                'guardrail' => 'Do not publish, delete, change SEO structure, modify campaigns, export sensitive data, or sync externally without approval.',
                'route_name' => 'backend_Qa_Hub_Index',
                'permission' => 'qa_hub.manage',
                'owner' => 'Admin / Management',
                'tone' => 'warning',
            ]
        );

        AiApprovalHistory::create([
            'ai_approval_item_id' => $item->id,
            'item_key' => $item->key,
            'initiative' => $item->initiative,
            'previous_status' => null,
            'new_status' => $item->status,
            'management_note' => 'QA check ' . $check->check_stage . ' requires approval: ' . Str::limit((string) $check->summary, 500, ''),
            'changed_by' => $admin?->id,
            'changed_at' => now(),
        ]);

        return $item;
    }

    private function statusAfterCheck(PsfmQaCycle $cycle, PsfmQaCycleCheck $check): string
    {
        if ($check->result === 'Blocked') {
            return 'Blocked';
        }

        if ($check->check_stage === 'second_check' && $check->result === 'Pass' && !$check->approval_required) {
            return 'Verified';
        }

        if ($check->result === 'Pass') {
            return 'In Review';
        }

        return 'Needs Review';
    }

    private function nextStepFor(PsfmQaCycle $cycle, PsfmQaCycleCheck $check): string
    {
        if ($check->check_stage === 'first_check') {
            return 'Run and record the second verification check before marking complete.';
        }

        if ($check->check_stage === 'second_check' && $check->result === 'Pass') {
            return 'Ready for management review. Keep risky pending actions listed for approval.';
        }

        return $cycle->next_safe_step ?: 'Continue the next small QA improvement cycle.';
    }

    private function newCycleUid(): string
    {
        do {
            $uid = 'psfm-qa-' . now()->format('Ymd-His') . '-' . Str::lower(Str::random(5));
        } while (PsfmQaCycle::where('cycle_uid', $uid)->exists());

        return $uid;
    }

    private function listFromText(string|array|null $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('strval', $value)));
        }

        return collect(preg_split('/\r\n|\r|\n|,/', (string) $value))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
