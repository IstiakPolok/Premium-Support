<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AiDraftApprovalLog;
use App\Models\Lead;
use App\Support\AdminPermissions;
use App\Support\LeadAiReviewService;
use App\Support\LeadQualityClassifier;
use App\Support\LeadOpportunityService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminLeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query()->with(['assignedStaff', 'duplicateOf', 'mergedInto']);
        $this->applySection($query, $request);
        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $leads = $query->paginate(20)->withQueryString();
        $admin = Auth::guard('admin')->user();
        $stats = $this->stats();

        return view('backend.leads.index', [
            'leads' => $leads,
            'statuses' => Lead::statusOptions(),
            'stages' => Lead::stageOptions(),
            'priorities' => Lead::priorityOptions(),
            'sections' => $this->sections($stats),
            'activeSection' => $this->activeSection($request),
            'salesIntelligence' => $this->salesIntelligence($stats),
            'domainIntelligence' => $this->domainIntelligence($stats),
            'crmAutomationOptions' => $this->crmAutomationOptions($stats),
            'actionControlChecklist' => $this->actionControlChecklist(),
            'admins' => Admin::query()->orderBy('name')->get(['id', 'name', 'email']),
            'canForceDelete' => AdminPermissions::isFullAdmin($admin),
            'stats' => $stats,
            'domains' => $this->distinctValues('domain_source'),
            'leadTypes' => $this->distinctValues('lead_type'),
            'services' => $this->distinctValues('service_requested'),
            'cities' => $this->distinctValues('city'),
            'urgencies' => $this->distinctValues('urgency'),
        ]);
    }

    public function view(Lead $lead)
    {
        $lead->load([
            'assignedStaff',
            'deliveryAttempts' => fn ($query) => $query->latest(),
            'notes.admin',
            'activities.admin',
        ]);

        return view('backend.leads.view', [
            'lead' => $lead,
            'statuses' => Lead::statusOptions(),
            'stages' => Lead::stageOptions(),
            'priorities' => Lead::priorityOptions(),
            'sections' => Lead::reviewBuckets(),
            'smartActionPlan' => $this->smartActionPlan($lead),
            'admins' => Admin::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Lead::statusOptions())],
            'pipeline_stage' => ['required', Rule::in(Lead::stageOptions())],
            'priority' => ['nullable', Rule::in(Lead::priorityOptions())],
            'review_bucket' => ['nullable', Rule::in(array_keys(Lead::reviewBuckets()))],
            'assigned_staff_id' => ['nullable', 'integer', 'exists:admins,id'],
            'follow_up_date' => ['nullable', 'date'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $beforeStatus = $lead->status;
        $beforeStage = $lead->pipeline_stage;
        $beforeAssignedStaff = $lead->assigned_staff_id;
        $beforeFollowUpDate = optional($lead->follow_up_date)->format('Y-m-d H:i:s');

        $lead->fill($validated);
        if ($lead->status === Lead::STATUS_ARCHIVED) {
            $lead->review_bucket = Lead::BUCKET_ARCHIVED;
        }
        $lead->last_action_at = now();
        $lead->save();
        $adminId = Auth::guard('admin')->id();

        $noteParts = [];
        if ($beforeStatus !== $lead->status) {
            $noteParts[] = 'Status changed from ' . $beforeStatus . ' to ' . $lead->status . '.';
            $lead->recordActivity('status_changed', 'Status changed', $noteParts[array_key_last($noteParts)], [
                'from' => $beforeStatus,
                'to' => $lead->status,
            ], $adminId);
        }

        if ($beforeStage !== $lead->pipeline_stage) {
            $description = 'Pipeline stage changed from ' . ($beforeStage ?: 'N/A') . ' to ' . $lead->pipeline_stage . '.';
            $noteParts[] = $description;
            $lead->recordActivity('stage_changed', 'Pipeline stage changed', $description, [
                'from' => $beforeStage,
                'to' => $lead->pipeline_stage,
            ], $adminId);
        }

        if ((string) $beforeAssignedStaff !== (string) $lead->assigned_staff_id) {
            $lead->recordActivity('assignment_changed', 'Assigned staff changed', null, [
                'from' => $beforeAssignedStaff,
                'to' => $lead->assigned_staff_id,
            ], $adminId);
        }

        if ($beforeFollowUpDate !== optional($lead->follow_up_date)->format('Y-m-d H:i:s')) {
            $lead->recordActivity('follow_up_changed', 'Follow-up date updated', null, [
                'from' => $beforeFollowUpDate,
                'to' => optional($lead->follow_up_date)->format('Y-m-d H:i:s'),
            ], $adminId);
        }

        if (filled($validated['internal_notes'] ?? null)) {
            $noteParts[] = $validated['internal_notes'];
            $lead->recordActivity('note_added', 'Internal summary updated', $validated['internal_notes'], [], $adminId);
        }

        if (!empty($noteParts)) {
            $lead->notes()->create([
                'admin_id' => $adminId,
                'note' => implode("\n", $noteParts),
                'status' => $lead->status,
                'follow_up_date' => $lead->follow_up_date,
            ]);
        }

        app(LeadOpportunityService::class)->apply($lead->refresh());

        return redirect()->route('backend_Leads_View', $lead)
            ->with('success_message', 'CRM lead updated successfully.');
    }

    public function storeNote(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:10000'],
            'status' => ['nullable', Rule::in(Lead::statusOptions())],
            'pipeline_stage' => ['nullable', Rule::in(Lead::stageOptions())],
            'follow_up_date' => ['nullable', 'date'],
        ]);

        if (!empty($validated['status'])) {
            $lead->status = $validated['status'];
            $lead->pipeline_stage = $validated['pipeline_stage'] ?? Lead::stageFromStatus($validated['status']);
        } elseif (!empty($validated['pipeline_stage'])) {
            $lead->pipeline_stage = $validated['pipeline_stage'];
        }

        if (!empty($validated['follow_up_date'])) {
            $lead->follow_up_date = $validated['follow_up_date'];
        }

        $lead->save();
        $adminId = Auth::guard('admin')->id();

        $lead->notes()->create([
            'admin_id' => $adminId,
            'note' => $validated['note'],
            'status' => $lead->status,
            'follow_up_date' => $lead->follow_up_date,
        ]);

        $lead->recordActivity('note_added', 'Internal note added', $validated['note'], [
            'status' => $lead->status,
            'pipeline_stage' => $lead->pipeline_stage,
            'follow_up_date' => optional($lead->follow_up_date)->format('Y-m-d H:i:s'),
        ], $adminId);

        app(LeadOpportunityService::class)->apply($lead->refresh());

        return redirect()->route('backend_Leads_View', $lead)
            ->with('success_message', 'Internal CRM note added.');
    }

    public function action(Request $request, int $lead)
    {
        $lead = Lead::withTrashed()->findOrFail($lead);
        $action = (string) $request->input('action');
        $adminId = Auth::guard('admin')->id();

        $validated = $request->validate([
            'action' => ['required', Rule::in([
                'assign',
                'change_status',
                'add_note',
                'add_follow_up',
                'create_quotation',
                'convert_customer',
                'generate_ai_review',
                'approve_send',
                'mark_valid',
                'quarantine',
                'mark_spam',
                'mark_duplicate',
                'merge_duplicate',
                'archive',
                'soft_delete',
                'restore',
            ])],
            'assigned_staff_id' => ['nullable', 'integer', 'exists:admins,id'],
            'target_lead_id' => ['nullable', 'integer', 'exists:leads,id'],
            'status' => ['nullable', Rule::in(Lead::statusOptions())],
            'priority' => ['nullable', Rule::in(Lead::priorityOptions())],
            'note' => ['nullable', 'string', 'max:10000'],
            'quarantine_reason' => ['nullable', 'string', 'max:1000'],
            'follow_up_date' => ['nullable', 'date'],
        ]);

        match ($action) {
            'assign' => $this->assignLead($lead, $validated, $adminId),
            'change_status' => $this->changeLeadStatus($lead, $validated, $adminId),
            'add_note' => $this->addLeadNote($lead, $validated, $adminId),
            'add_follow_up' => $this->addLeadFollowUp($lead, $validated, $adminId),
            'create_quotation' => $this->createQuotation($lead, $adminId),
            'convert_customer' => $this->convertToCustomer($lead, $adminId),
            'generate_ai_review' => $this->generateAiReview($lead, $adminId),
            'approve_send' => $this->approveReplyForManualSend($lead, $adminId),
            'mark_valid' => $this->markValid($lead, $adminId),
            'quarantine' => $this->quarantineLead($lead, $validated, $adminId),
            'mark_spam' => $this->markAsSpam($lead, $adminId),
            'mark_duplicate' => $this->markAsDuplicate($lead, $adminId),
            'merge_duplicate' => $this->mergeDuplicate($lead, $validated, $adminId),
            'archive' => $this->archiveLead($lead, $adminId),
            'soft_delete' => $this->softDeleteLead($lead, $adminId),
            'restore' => $this->restoreLead($lead, $adminId),
            default => null,
        };

        return back()->with('success_message', 'Lead action completed successfully.');
    }

    public function forceDelete(int $lead)
    {
        $admin = Auth::guard('admin')->user();
        abort_unless(AdminPermissions::isFullAdmin($admin), 403);

        $lead = Lead::withTrashed()->findOrFail($lead);
        $lead->recordActivity('force_deleted', 'Lead permanently deleted', 'Permanent delete by Super Admin.', [], $admin?->id);
        $lead->forceDelete();

        return redirect()->route('backend_Leads_Index', ['section' => 'trash'])
            ->with('success_message', 'Lead permanently deleted by Super Admin.');
    }

    public function export(Request $request)
    {
        $query = Lead::query()->with('assignedStaff')->oldest();
        $this->applySection($query, $request);
        $this->applyFilters($query, $request);

        $fileName = 'psfm-crm-leads-' . now()->format('Ymd-His') . '.csv';

        Log::info('PSFM CRM leads exported.', [
            'admin_id' => Auth::guard('admin')->id(),
            'filters' => $request->query(),
            'file_name' => $fileName,
        ]);

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Lead ID',
                'Created At',
                'Domain',
                'Lead Type',
                'Status',
                'Pipeline Stage',
                'Lead Score',
                'Security Score',
                'Security Status',
                'Opportunity Score',
                'Opportunity Grade',
                'Opportunity Reasons',
                'Recommended Next Action',
                'Service',
                'City',
                'Company',
                'Contact Person',
                'Mobile/WhatsApp',
                'Email',
                'Urgency',
                'Assigned Staff',
                'Follow-up Date',
                'Page URL',
                'Message',
            ]);

            $query->chunk(250, function ($leads) use ($handle) {
                foreach ($leads as $lead) {
                    fputcsv($handle, [
                        $lead->uuid,
                        optional($lead->created_at)->format('Y-m-d H:i:s'),
                        $lead->domain_source,
                        $lead->lead_type,
                        $lead->status,
                        $lead->pipeline_stage,
                        $lead->quality_score,
                        $lead->lead_score,
                        $lead->security_status,
                        $lead->opportunity_score,
                        $lead->opportunity_grade,
                        implode('; ', (array) $lead->opportunity_score_reasons),
                        $lead->recommended_next_action,
                        $lead->service_requested,
                        $lead->city,
                        $lead->company_name,
                        $lead->contact_person,
                        $lead->mobile_whatsapp,
                        $lead->email,
                        $lead->urgency,
                        $lead->assignedStaff?->name,
                        optional($lead->follow_up_date)->format('Y-m-d H:i:s'),
                        $lead->page_url,
                        Str::limit((string) $lead->message, 500, ''),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    protected function assignLead(Lead $lead, array $validated, ?int $adminId): void
    {
        $lead->assigned_staff_id = $validated['assigned_staff_id'] ?? null;
        $lead->priority = $validated['priority'] ?? $lead->priority ?? Lead::PRIORITY_MEDIUM;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('assignment_changed', 'Lead assigned', null, [
            'assigned_staff_id' => $lead->assigned_staff_id,
            'priority' => $lead->priority,
        ], $adminId);
    }

    protected function changeLeadStatus(Lead $lead, array $validated, ?int $adminId): void
    {
        $status = $validated['status'] ?? Lead::STATUS_NEW;
        $lead->status = $status;
        $lead->pipeline_stage = Lead::stageFromStatus($status);
        $lead->priority = $validated['priority'] ?? $lead->priority ?? Lead::PRIORITY_MEDIUM;
        $lead->review_bucket = $this->bucketForStatus($status, $lead->review_bucket ?: Lead::BUCKET_CLIENT);
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('status_changed', 'Status changed', 'Status changed to ' . $status . '.', [
            'status' => $status,
            'priority' => $lead->priority,
            'review_bucket' => $lead->review_bucket,
        ], $adminId);
    }

    protected function addLeadNote(Lead $lead, array $validated, ?int $adminId): void
    {
        $note = trim((string) ($validated['note'] ?? ''));
        if ($note === '') {
            return;
        }

        $lead->last_action_at = now();
        $lead->save();
        $lead->notes()->create([
            'admin_id' => $adminId,
            'note' => $note,
            'status' => $lead->status,
            'follow_up_date' => $lead->follow_up_date,
        ]);
        $lead->recordActivity('note_added', 'Internal note added', $note, [], $adminId);
    }

    protected function addLeadFollowUp(Lead $lead, array $validated, ?int $adminId): void
    {
        $lead->follow_up_date = $validated['follow_up_date'] ?? $lead->follow_up_date;
        $lead->status = Lead::STATUS_FOLLOW_UP;
        $lead->pipeline_stage = Lead::STAGE_FOLLOW_UP;
        $lead->last_action_at = now();
        $lead->save();
        $this->addLeadNote($lead, [
            'note' => $validated['note'] ?? 'Follow-up scheduled.',
        ], $adminId);
    }

    protected function createQuotation(Lead $lead, ?int $adminId): void
    {
        $service = app(LeadOpportunityService::class);
        $service->apply($lead);
        $draftContent = $this->leadQuotationDraft($lead->refresh());
        $lead->status = Lead::STATUS_QUOTATION_SENT;
        $lead->pipeline_stage = Lead::STAGE_QUOTATION_SENT;
        $lead->review_bucket = Lead::BUCKET_CLIENT;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('quotation_created', 'Quotation workflow started', 'Lead moved to quotation sent.', [], $adminId);
        $this->recordAiDraftLog([
            'draft_type' => 'quotation_draft',
            'source_module' => 'crm_lead',
            'source_id' => $lead->id,
            'status' => 'draft',
            'generated_by_admin_id' => $adminId,
            'generated_at' => now(),
            'draft_content' => $draftContent,
            'metadata' => [
                'lead_uuid' => $lead->uuid,
                'guardrail' => 'Quotation draft only; commercial terms require manual review before client sending.',
            ],
        ]);
    }

    protected function convertToCustomer(Lead $lead, ?int $adminId): void
    {
        $lead->status = Lead::STATUS_CONVERTED;
        $lead->pipeline_stage = Lead::STAGE_WON;
        $lead->review_bucket = Lead::BUCKET_CLIENT;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('converted_to_customer', 'Converted to customer', null, [], $adminId);
    }

    protected function generateAiReview(Lead $lead, ?int $adminId): void
    {
        app(LeadAiReviewService::class)->review($lead, $adminId);

        $lead->refresh();
        $this->recordAiDraftLog([
            'draft_type' => 'client_reply',
            'source_module' => 'crm_lead',
            'source_id' => $lead->id,
            'status' => 'draft',
            'generated_by_admin_id' => $adminId,
            'generated_at' => now(),
            'draft_content' => $lead->ai_reply_draft ?: $lead->ai_summary,
            'metadata' => [
                'lead_uuid' => $lead->uuid,
                'ai_reviewed_at' => optional($lead->ai_reviewed_at)->toDateTimeString(),
                'guardrail' => 'AI generated a draft only. Admin must edit and send manually.',
            ],
        ]);
    }

    protected function approveReplyForManualSend(Lead $lead, ?int $adminId): void
    {
        $lead->status = Lead::STATUS_CONTACTED;
        $lead->pipeline_stage = Lead::STAGE_CONTACTED;
        $lead->review_bucket = Lead::BUCKET_CLIENT;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('ai_reply_approved', 'AI reply approved for manual send', 'No automatic message was sent. Staff must send the approved draft manually.', [
            'reply_draft' => $lead->ai_reply_draft,
        ], $adminId);
        $this->approveLatestAiDraftLog($lead, $adminId);
    }

    protected function recordAiDraftLog(array $attributes): ?AiDraftApprovalLog
    {
        if (!Schema::hasTable('ai_draft_approval_logs')) {
            return null;
        }

        return AiDraftApprovalLog::create($attributes);
    }

    protected function approveLatestAiDraftLog(Lead $lead, ?int $adminId): void
    {
        if (!Schema::hasTable('ai_draft_approval_logs')) {
            return;
        }

        $draft = AiDraftApprovalLog::where('source_module', 'crm_lead')
            ->where('source_id', $lead->id)
            ->where('draft_type', 'client_reply')
            ->latest('id')
            ->first();

        if (!$draft) {
            $draft = $this->recordAiDraftLog([
                'draft_type' => 'client_reply',
                'source_module' => 'crm_lead',
                'source_id' => $lead->id,
                'status' => 'draft',
                'generated_by_admin_id' => $adminId,
                'generated_at' => $lead->ai_reviewed_at ?: now(),
                'draft_content' => $lead->ai_reply_draft,
                'metadata' => ['lead_uuid' => $lead->uuid],
            ]);
        }

        $draft?->update([
            'status' => 'approved_for_manual_send',
            'reviewed_by_admin_id' => $adminId,
            'approved_by_admin_id' => $adminId,
            'reviewed_at' => now(),
            'approved_at' => now(),
            'approved_content' => $lead->ai_reply_draft,
        ]);
    }

    protected function leadQuotationDraft(Lead $lead): string
    {
        $lines = [
            'Quotation draft area for CRM lead ' . ($lead->uuid ?: $lead->id),
            'Client: ' . ($lead->company_name ?: $lead->contact_person ?: 'N/A'),
            'Service: ' . ($lead->service_requested ?: 'N/A'),
            'City: ' . ($lead->city ?: 'N/A'),
            'Recommended next action: ' . ($lead->recommended_next_action ?: 'Confirm scope, site details, manpower/equipment count, and schedule before pricing.'),
            'Guardrail: Draft only. Pricing, terms, and sending require manual management approval.',
        ];

        return implode("\n", $lines);
    }

    protected function markValid(Lead $lead, ?int $adminId): void
    {
        $lead->status = Lead::STATUS_VALIDATED;
        $lead->pipeline_stage = Lead::STAGE_QUALIFIED;
        $lead->review_bucket = Lead::BUCKET_CLIENT;
        if (Schema::hasColumn('leads', 'quarantine_reason')) {
            $lead->quarantine_reason = null;
        }
        $lead->priority = $lead->priority ?: Lead::PRIORITY_MEDIUM;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('marked_valid', 'Lead marked valid', 'Lead returned to the main client pipeline.', [], $adminId);
    }

    protected function quarantineLead(Lead $lead, array $validated, ?int $adminId): void
    {
        $reason = trim((string) ($validated['quarantine_reason'] ?? $validated['note'] ?? 'Manual admin quarantine.'));
        $lead->status = Lead::STATUS_QUARANTINED;
        $lead->pipeline_stage = Lead::STAGE_SPAM_FAKE;
        $lead->review_bucket = Lead::BUCKET_SPAM;
        $lead->priority = Lead::PRIORITY_LOW;
        if (Schema::hasColumn('leads', 'quarantine_reason')) {
            $lead->quarantine_reason = $reason;
        }
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('quarantined', 'Lead quarantined for review', $reason, [], $adminId);
    }

    protected function markAsSpam(Lead $lead, ?int $adminId): void
    {
        $lead->status = Lead::STATUS_SPAM;
        $lead->pipeline_stage = Lead::STAGE_SPAM_FAKE;
        $lead->review_bucket = Lead::BUCKET_SPAM;
        $lead->priority = Lead::PRIORITY_LOW;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('marked_spam', 'Marked as spam', null, [], $adminId);
    }

    protected function markAsDuplicate(Lead $lead, ?int $adminId): void
    {
        app(LeadQualityClassifier::class)->classify($lead);
        $lead->status = Lead::STATUS_DUPLICATE;
        $lead->pipeline_stage = Lead::STAGE_SPAM_FAKE;
        $lead->review_bucket = Lead::BUCKET_DUPLICATE;
        $lead->priority = Lead::PRIORITY_LOW;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('marked_duplicate', 'Marked as duplicate', null, [
            'duplicate_of_lead_id' => $lead->duplicate_of_lead_id,
        ], $adminId);
    }

    protected function mergeDuplicate(Lead $lead, array $validated, ?int $adminId): void
    {
        $targetId = (int) ($validated['target_lead_id'] ?? $lead->duplicate_of_lead_id ?? 0);
        $target = $targetId > 0 ? Lead::whereKeyNot($lead->id)->find($targetId) : null;

        $lead->status = Lead::STATUS_DUPLICATE;
        $lead->pipeline_stage = Lead::STAGE_SPAM_FAKE;
        $lead->review_bucket = Lead::BUCKET_DUPLICATE;
        $lead->priority = Lead::PRIORITY_LOW;
        $lead->duplicate_of_lead_id = $target?->id ?: $lead->duplicate_of_lead_id;
        if (Schema::hasColumn('leads', 'merged_into_lead_id')) {
            $lead->merged_into_lead_id = $target?->id;
        }
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('duplicate_merged', 'Duplicate lead merged', $target ? 'Merged into ' . $target->uuid . '.' : 'Marked as duplicate without a selected merge target.', [
            'target_lead_id' => $target?->id,
            'target_uuid' => $target?->uuid,
        ], $adminId);
    }

    protected function archiveLead(Lead $lead, ?int $adminId): void
    {
        $lead->status = Lead::STATUS_ARCHIVED;
        $lead->pipeline_stage = Lead::STAGE_SPAM_FAKE;
        $lead->review_bucket = Lead::BUCKET_ARCHIVED;
        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('archived', 'Lead archived', null, [], $adminId);
    }

    protected function softDeleteLead(Lead $lead, ?int $adminId): void
    {
        $lead->recordActivity('soft_deleted', 'Lead soft deleted', 'Recoverable delete from CRM list.', [], $adminId);
        $lead->delete();
    }

    protected function restoreLead(Lead $lead, ?int $adminId): void
    {
        if ($lead->trashed()) {
            $lead->restore();
        }

        if (in_array($lead->status, [Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_RISK, Lead::STATUS_SPAM, Lead::STATUS_SPAM_INVALID], true)) {
            $lead->status = Lead::STATUS_REVIEW;
            $lead->pipeline_stage = Lead::STAGE_FOLLOW_UP;
            $lead->review_bucket = Lead::BUCKET_REVIEW;
            if (Schema::hasColumn('leads', 'quarantine_reason')) {
                $lead->quarantine_reason = null;
            }
        } else {
            app(LeadQualityClassifier::class)->classify($lead);
        }

        $lead->last_action_at = now();
        $lead->save();
        $lead->recordActivity('restored', 'Lead restored', null, [], $adminId);
    }

    protected function bucketForStatus(string $status, string $fallback): string
    {
        return match ($status) {
            Lead::STATUS_SPAM, Lead::STATUS_SPAM_INVALID, Lead::STATUS_QUARANTINED => Lead::BUCKET_SPAM,
            Lead::STATUS_SPAM_RISK, Lead::STATUS_REVIEW => Lead::BUCKET_REVIEW,
            Lead::STATUS_DUPLICATE => Lead::BUCKET_DUPLICATE,
            Lead::STATUS_ARCHIVED => Lead::BUCKET_ARCHIVED,
            default => $fallback === Lead::BUCKET_SPAM || $fallback === Lead::BUCKET_DUPLICATE || $fallback === Lead::BUCKET_ARCHIVED
                ? Lead::BUCKET_CLIENT
                : $fallback,
        };
    }

    protected function applySection(Builder $query, Request $request): void
    {
        match ($this->activeSection($request)) {
            'review' => $query->where('review_bucket', Lead::BUCKET_REVIEW),
            'spam' => $query->where(function ($inner) {
                $inner->where('review_bucket', Lead::BUCKET_SPAM)
                    ->orWhereIn('status', [Lead::STATUS_SPAM, Lead::STATUS_SPAM_RISK, Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_INVALID]);
            }),
            'quarantined' => $query->where('status', Lead::STATUS_QUARANTINED),
            'duplicates' => $query->where(function ($inner) {
                $inner->where('review_bucket', Lead::BUCKET_DUPLICATE)
                    ->orWhere('status', Lead::STATUS_DUPLICATE);
            }),
            'jobs' => $query->where('review_bucket', Lead::BUCKET_JOB),
            'vendors' => $query->where('review_bucket', Lead::BUCKET_VENDOR),
            'archived' => $query->where(function ($inner) {
                $inner->where('review_bucket', Lead::BUCKET_ARCHIVED)
                    ->orWhere('status', Lead::STATUS_ARCHIVED);
            }),
            'trash' => $query->onlyTrashed(),
            'all' => $query,
            default => $query->where(function ($inner) {
                $inner->where('review_bucket', Lead::BUCKET_CLIENT)
                    ->orWhereNull('review_bucket');
            })->whereNotIn('status', [
                Lead::STATUS_SPAM,
                Lead::STATUS_SPAM_RISK,
                Lead::STATUS_QUARANTINED,
                Lead::STATUS_SPAM_INVALID,
                Lead::STATUS_DUPLICATE,
                Lead::STATUS_ARCHIVED,
            ]),
        };
    }

    protected function applySorting(Builder $query, Request $request): void
    {
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';
        $allowed = ['created_at', 'updated_at', 'last_action_at', 'follow_up_date', 'quality_score', 'opportunity_score', 'ai_lead_score', 'ai_risk_score', 'priority'];

        if (!in_array($sort, $allowed, true)) {
            $sort = 'created_at';
        }

        $query->orderBy($sort, $direction);
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        $query
            ->when($request->filled('domain_source'), fn ($q) => $q->where('domain_source', $request->input('domain_source')))
            ->when($request->filled('lead_type'), fn ($q) => $q->where('lead_type', $request->input('lead_type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('pipeline_stage'), fn ($q) => $q->where('pipeline_stage', $request->input('pipeline_stage')))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->input('priority')))
            ->when($request->filled('assigned_staff_id'), fn ($q) => $q->where('assigned_staff_id', $request->input('assigned_staff_id')))
            ->when($request->filled('score_min'), function ($q) use ($request) {
                $score = (int) $request->input('score_min');
                $q->where(function ($inner) use ($score) {
                    $inner->where('quality_score', '>=', $score)->orWhere('ai_lead_score', '>=', $score);
                });
            })
            ->when($request->filled('score_max'), function ($q) use ($request) {
                $score = (int) $request->input('score_max');
                $q->where(function ($inner) use ($score) {
                    $inner->where('quality_score', '<=', $score)->orWhere('ai_lead_score', '<=', $score);
                });
            })
            ->when($request->filled('service'), function ($q) use ($request) {
                $service = $request->input('service');
                $q->where(function ($inner) use ($service) {
                    $inner->where('service_requested', $service)
                        ->orWhere('service_slug', $service);
                });
            })
            ->when($request->filled('city'), fn ($q) => $q->where('city', $request->input('city')))
            ->when($request->filled('urgency'), fn ($q) => $q->where('urgency', $request->input('urgency')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('date_to')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->input('search') . '%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('uuid', 'like', $term)
                        ->orWhere('company_name', 'like', $term)
                        ->orWhere('contact_person', 'like', $term)
                        ->orWhere('mobile_whatsapp', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('ai_summary', 'like', $term)
                        ->orWhere('ai_detected_intent', 'like', $term)
                        ->orWhere('message', 'like', $term);
                });
            });

        match ($request->input('quick')) {
            'new_leads' => $query->where('pipeline_stage', Lead::STAGE_NEW),
            'follow_up_due' => $query->whereNotNull('follow_up_date')->where('follow_up_date', '<=', now()),
            'needs_follow_up' => $query
                ->whereNotNull('follow_up_date')
                ->where('follow_up_date', '<=', now())
                ->whereNotIn('status', $this->closedStatuses()),
            'quotation_required' => $query->whereIn('status', [Lead::STATUS_QUOTATION_REQUIRED, Lead::STATUS_QUOTATION_SENT]),
            'needs_quotation' => $query
                ->whereNotIn('status', $this->closedStatuses())
                ->where(function ($inner) {
                    $inner->whereIn('status', [Lead::STATUS_QUALIFIED, Lead::STATUS_QUOTATION_REQUIRED])
                        ->orWhere('pipeline_stage', Lead::STAGE_QUOTATION_SENT);
                }),
            'quotation_needed' => $query
                ->whereNotIn('status', $this->closedStatuses())
                ->where(function ($inner) {
                    $inner->whereIn('status', [Lead::STATUS_QUALIFIED, Lead::STATUS_QUOTATION_REQUIRED])
                        ->orWhere('pipeline_stage', Lead::STAGE_QUOTATION_SENT);
                }),
            'follow_up_today' => $query
                ->whereNotNull('follow_up_date')
                ->whereDate('follow_up_date', today())
                ->whereNotIn('status', $this->closedStatuses()),
            'duplicate_spam_review' => $query->where(function ($inner) {
                $inner->whereIn('review_bucket', [Lead::BUCKET_DUPLICATE, Lead::BUCKET_SPAM])
                    ->orWhereIn('status', [
                        Lead::STATUS_DUPLICATE,
                        Lead::STATUS_SPAM,
                        Lead::STATUS_SPAM_RISK,
                        Lead::STATUS_QUARANTINED,
                        Lead::STATUS_SPAM_INVALID,
                    ]);
            }),
            'overdue_response' => $query
                ->whereNotIn('status', $this->closedStatuses())
                ->where(function ($inner) {
                    $inner->where(function ($due) {
                        $due->whereNotNull('follow_up_date')
                            ->where('follow_up_date', '<', now()->startOfDay());
                    })->orWhere(function ($stale) {
                        $stale->whereNull('follow_up_date')
                            ->where('updated_at', '<=', now()->subDays(2));
                    });
                }),
            'won_lost' => $query->whereIn('pipeline_stage', [Lead::STAGE_WON, Lead::STAGE_LOST]),
            'spam_invalid' => $query->where('status', Lead::STATUS_SPAM_INVALID),
            'quarantined' => $query->where('status', Lead::STATUS_QUARANTINED),
            'duplicates' => $query->where('review_bucket', Lead::BUCKET_DUPLICATE),
            'review' => $query->where('review_bucket', Lead::BUCKET_REVIEW),
            'on_demand' => $query->where('domain_source', 'psfm-sa.com'),
            'premium_site' => $query->whereIn('domain_source', $this->domainVariants('premium-sa.com')),
            'psfm_sa_site' => $query->whereIn('domain_source', $this->domainVariants('psfm-sa.com')),
            'psfmbd_site' => $query->whereIn('domain_source', $this->domainVariants('psfmbd.com')),
            'delivery_failed' => $query->whereHas('deliveryAttempts', fn ($attempts) => $attempts->where('status', 'failed')),
            'hot_leads' => Schema::hasColumn('leads', 'opportunity_score')
                ? $query->where('opportunity_score', '>=', 70)
                : null,
            'unassigned_hot' => Schema::hasColumn('leads', 'opportunity_score')
                ? $query->where('opportunity_score', '>=', 70)->whereNull('assigned_staff_id')->whereNotIn('status', $this->closedStatuses())
                : null,
            'stale_leads' => $query
                ->where('updated_at', '<=', now()->subDays(3))
                ->whereNotIn('status', $this->closedStatuses()),
            default => null,
        };
    }

    protected function stats(): array
    {
        return [
            'total' => Lead::count(),
            'clients' => Lead::where(function ($query) {
                $query->where('review_bucket', Lead::BUCKET_CLIENT)->orWhereNull('review_bucket');
            })->whereNotIn('status', [Lead::STATUS_SPAM, Lead::STATUS_SPAM_RISK, Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_INVALID, Lead::STATUS_DUPLICATE, Lead::STATUS_ARCHIVED])->count(),
            'review' => Lead::where('review_bucket', Lead::BUCKET_REVIEW)->count(),
            'spam' => Lead::where(function ($query) {
                $query->where('review_bucket', Lead::BUCKET_SPAM)->orWhereIn('status', [Lead::STATUS_SPAM, Lead::STATUS_SPAM_RISK, Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_INVALID]);
            })->count(),
            'quarantined' => Lead::where('status', Lead::STATUS_QUARANTINED)->count(),
            'duplicates' => Lead::where(function ($query) {
                $query->where('review_bucket', Lead::BUCKET_DUPLICATE)->orWhere('status', Lead::STATUS_DUPLICATE);
            })->count(),
            'jobs' => Lead::where('review_bucket', Lead::BUCKET_JOB)->count(),
            'vendors' => Lead::where('review_bucket', Lead::BUCKET_VENDOR)->count(),
            'archived' => Lead::where(function ($query) {
                $query->where('review_bucket', Lead::BUCKET_ARCHIVED)->orWhere('status', Lead::STATUS_ARCHIVED);
            })->count(),
            'trash' => Lead::onlyTrashed()->count(),
            'new' => Lead::where('status', Lead::STATUS_NEW)->count(),
            'today' => Lead::whereDate('created_at', today())->count(),
            'follow_up_due' => Lead::whereNotNull('follow_up_date')->where('follow_up_date', '<=', now())->count(),
            'quotation_required' => Lead::whereIn('status', [Lead::STATUS_QUOTATION_REQUIRED, Lead::STATUS_QUOTATION_SENT])->count(),
            'needs_follow_up' => Lead::whereNotNull('follow_up_date')->where('follow_up_date', '<=', now())->whereNotIn('status', $this->closedStatuses())->count(),
            'needs_quotation' => Lead::whereNotIn('status', $this->closedStatuses())
                ->where(function ($query) {
                    $query->whereIn('status', [Lead::STATUS_QUALIFIED, Lead::STATUS_QUOTATION_REQUIRED])
                        ->orWhere('pipeline_stage', Lead::STAGE_QUOTATION_SENT);
                })
                ->count(),
            'won_lost' => Lead::whereIn('pipeline_stage', [Lead::STAGE_WON, Lead::STAGE_LOST])->count(),
            'spam_invalid' => Lead::where('status', Lead::STATUS_SPAM_INVALID)->count(),
            'on_demand' => Lead::where('domain_source', 'psfm-sa.com')->count(),
            'premium_site' => Lead::whereIn('domain_source', $this->domainVariants('premium-sa.com'))->count(),
            'psfm_sa_site' => Lead::whereIn('domain_source', $this->domainVariants('psfm-sa.com'))->count(),
            'psfmbd_site' => Lead::whereIn('domain_source', $this->domainVariants('psfmbd.com'))->count(),
            'delivery_failed' => Lead::whereHas('deliveryAttempts', fn ($attempts) => $attempts->where('status', 'failed'))->count(),
            'hot_leads' => Schema::hasColumn('leads', 'opportunity_score')
                ? Lead::where('opportunity_score', '>=', 70)->count()
                : 0,
            'unassigned_hot' => Schema::hasColumn('leads', 'opportunity_score')
                ? Lead::where('opportunity_score', '>=', 70)->whereNull('assigned_staff_id')->whereNotIn('status', $this->closedStatuses())->count()
                : 0,
            'stale_leads' => Lead::where('updated_at', '<=', now()->subDays(3))->whereNotIn('status', $this->closedStatuses())->count(),
            'follow_ups_today' => Lead::whereNotNull('follow_up_date')
                ->whereDate('follow_up_date', today())
                ->whereNotIn('status', $this->closedStatuses())
                ->count(),
            'overdue_response' => Lead::whereNotIn('status', $this->closedStatuses())
                ->where(function ($query) {
                    $query->where(function ($due) {
                        $due->whereNotNull('follow_up_date')
                            ->where('follow_up_date', '<', now()->startOfDay());
                    })->orWhere(function ($stale) {
                        $stale->whereNull('follow_up_date')
                            ->where('updated_at', '<=', now()->subDays(2));
                    });
                })
                ->count(),
            'pending_quotations' => Lead::whereNotIn('status', $this->closedStatuses())
                ->whereIn('status', [Lead::STATUS_QUALIFIED, Lead::STATUS_QUOTATION_REQUIRED])
                ->count(),
            'duplicate_spam_review' => Lead::where(function ($query) {
                $query->whereIn('review_bucket', [Lead::BUCKET_DUPLICATE, Lead::BUCKET_SPAM])
                    ->orWhereIn('status', [
                        Lead::STATUS_DUPLICATE,
                        Lead::STATUS_SPAM,
                        Lead::STATUS_SPAM_RISK,
                        Lead::STATUS_QUARANTINED,
                        Lead::STATUS_SPAM_INVALID,
                    ]);
            })->count(),
            'lead_to_quote' => Lead::whereIn('status', [Lead::STATUS_QUOTATION_REQUIRED, Lead::STATUS_QUOTATION_SENT, Lead::STATUS_CONVERTED, Lead::STATUS_WON])
                ->count(),
            'quote_to_client' => Lead::whereIn('status', [Lead::STATUS_CONVERTED, Lead::STATUS_WON])
                ->count(),
        ];
    }

    protected function salesIntelligence(array $stats): array
    {
        return [
            [
                'title' => 'Hot Leads',
                'value' => $stats['hot_leads'] ?? 0,
                'tone' => 'danger',
                'detail' => 'High opportunity score records that should be reviewed first.',
                'route' => route('backend_Leads_Index', ['quick' => 'hot_leads']),
                'action' => 'Review hot leads',
            ],
            [
                'title' => 'Follow-up Today',
                'value' => $stats['follow_ups_today'] ?? 0,
                'tone' => 'warning',
                'detail' => 'Open client records with a follow-up date scheduled for today.',
                'route' => route('backend_Leads_Index', ['quick' => 'follow_up_today']),
                'action' => 'Complete follow-up',
            ],
            [
                'title' => 'Quotation Needed',
                'value' => $stats['pending_quotations'] ?? 0,
                'tone' => 'primary',
                'detail' => 'Qualified opportunities ready for pricing or quotation follow-up.',
                'route' => route('backend_Leads_Index', ['quick' => 'quotation_needed']),
                'action' => 'Prepare quote',
            ],
            [
                'title' => 'Duplicate / Spam Review',
                'value' => $stats['duplicate_spam_review'] ?? 0,
                'tone' => 'secondary',
                'detail' => 'Recoverable records that need manual review before archive or restore.',
                'route' => route('backend_Leads_Index', ['quick' => 'duplicate_spam_review']),
                'action' => 'Review safely',
            ],
        ];
    }

    protected function domainIntelligence(array $stats): array
    {
        return [
            [
                'domain' => 'premium-sa.com',
                'label' => 'Saudi Corporate',
                'count' => $stats['premium_site'] ?? 0,
                'focus' => 'Facility management, manpower, contracting, corporate enquiries',
                'route' => route('backend_Leads_Index', ['quick' => 'premium_site']),
            ],
            [
                'domain' => 'psfm-sa.com',
                'label' => 'Saudi On-Demand',
                'count' => $stats['psfm_sa_site'] ?? 0,
                'focus' => 'Jeddah on-demand maintenance, cleaning, AC, plumbing, electrical',
                'route' => route('backend_Leads_Index', ['quick' => 'psfm_sa_site']),
            ],
            [
                'domain' => 'psfmbd.com',
                'label' => 'Bangladesh',
                'count' => $stats['psfmbd_site'] ?? 0,
                'focus' => 'Recruitment, manpower, employer and candidate enquiries',
                'route' => route('backend_Leads_Index', ['quick' => 'psfmbd_site']),
            ],
        ];
    }

    protected function crmAutomationOptions(array $stats): array
    {
        return [
            [
                'option' => 'AI Lead Review Batch',
                'recommendation' => 'Run AI review for new or high-score records before assignment.',
                'status' => ($stats['new'] ?? 0) > 0 ? 'Recommended now' : 'Monitoring',
                'guardrail' => 'AI creates internal summaries and drafts only; it never sends messages automatically.',
            ],
            [
                'option' => 'Sales SLA Follow-up',
                'recommendation' => 'Prioritize leads due today, stale leads, and quotation-required records.',
                'status' => ($stats['needs_follow_up'] ?? 0) > 0 ? 'Action required' : 'Healthy',
                'guardrail' => 'Keep human owner approval for status and quotation decisions.',
            ],
            [
                'option' => 'Prospecting Connector Sync',
                'recommendation' => 'Use Apollo, Demandbase, Actively, Close, or Sales later for approved account lists and pipeline sync.',
                'status' => 'Recommended later',
                'guardrail' => 'No bulk outreach or external sync until field mapping is reviewed.',
            ],
            [
                'option' => 'Executive Lead Dashboard',
                'recommendation' => 'Add visual reporting for leads by domain, service, city, score, source, and response speed.',
                'status' => 'High-value upgrade',
                'guardrail' => 'Use aggregated reporting and protect private lead contact details.',
            ],
        ];
    }

    protected function actionControlChecklist(): array
    {
        return [
            [
                'label' => 'Client Pipeline Actions',
                'status' => Route::has('backend_Leads_Action') && Route::has('backend_Leads_Update') ? 'Ready' : 'Review',
                'tone' => Route::has('backend_Leads_Action') && Route::has('backend_Leads_Update') ? 'success' : 'warning',
                'detail' => 'Assign, status, notes, follow-up, quotation, customer conversion, and archive actions use protected admin routes.',
            ],
            [
                'label' => 'AI Review Approval',
                'status' => Route::has('backend_Leads_Action') ? 'Human approval' : 'Review',
                'tone' => Route::has('backend_Leads_Action') ? 'primary' : 'warning',
                'detail' => 'Generate Reply creates an internal AI summary and draft only; Approve/Send records approval without automatic email delivery.',
            ],
            [
                'label' => 'Spam / Duplicate Safety',
                'status' => Route::has('backend_Leads_Action') ? 'Recoverable' : 'Review',
                'tone' => Route::has('backend_Leads_Action') ? 'success' : 'warning',
                'detail' => 'Quarantine, spam, duplicate, merge, restore, and soft delete keep records recoverable for admin audit.',
            ],
            [
                'label' => 'Permanent Delete Guard',
                'status' => Route::has('backend_Leads_Force_Delete') ? 'Super Admin only' : 'Review',
                'tone' => Route::has('backend_Leads_Force_Delete') ? 'dark' : 'warning',
                'detail' => 'Permanent delete remains hidden unless the logged-in admin has full Super Admin privileges.',
            ],
        ];
    }

    protected function smartActionPlan(Lead $lead): array
    {
        $plan = [];

        if ($lead->status === Lead::STATUS_QUARANTINED || $lead->review_bucket === Lead::BUCKET_SPAM) {
            $plan[] = [
                'title' => 'Review Risk Before Contact',
                'detail' => $lead->quarantine_reason ?: 'Lead is in a risk bucket. Confirm legitimacy before any outreach.',
                'tone' => 'danger',
            ];
        }

        if (!$lead->assigned_staff_id && !in_array($lead->status, $this->closedStatuses(), true)) {
            $plan[] = [
                'title' => 'Assign Owner',
                'detail' => 'Assign a responsible employee so the enquiry has a clear next action.',
                'tone' => 'warning',
            ];
        }

        if (!$lead->ai_reviewed_at) {
            $plan[] = [
                'title' => 'Generate AI Review',
                'detail' => 'Create an internal summary, missing-information checklist, and reply draft for human approval.',
                'tone' => 'primary',
            ];
        }

        if (($lead->opportunity_score ?? 0) >= 70 && !$lead->follow_up_date) {
            $plan[] = [
                'title' => 'Schedule Follow-up',
                'detail' => 'High-opportunity lead needs a follow-up date or quotation milestone.',
                'tone' => 'danger',
            ];
        }

        if (in_array($lead->status, [Lead::STATUS_QUALIFIED, Lead::STATUS_QUOTATION_REQUIRED], true)) {
            $plan[] = [
                'title' => 'Prepare Quotation',
                'detail' => 'Confirm scope, site location, manpower/asset count, and preferred service schedule.',
                'tone' => 'success',
            ];
        }

        if ($plan === []) {
            $plan[] = [
                'title' => 'Keep Under Review',
                'detail' => 'Lead is stable. Continue normal follow-up and record the next client update.',
                'tone' => 'secondary',
            ];
        }

        return array_slice($plan, 0, 5);
    }

    protected function sections(array $stats): array
    {
        return [
            'clients' => ['label' => 'Main Leads', 'count' => $stats['clients'] ?? 0],
            'review' => ['label' => 'Review', 'count' => $stats['review'] ?? 0],
            'spam' => ['label' => 'Spam', 'count' => $stats['spam'] ?? 0],
            'quarantined' => ['label' => 'Quarantined', 'count' => $stats['quarantined'] ?? 0],
            'duplicates' => ['label' => 'Duplicates', 'count' => $stats['duplicates'] ?? 0],
            'jobs' => ['label' => 'Job Applicants', 'count' => $stats['jobs'] ?? 0],
            'vendors' => ['label' => 'Vendors', 'count' => $stats['vendors'] ?? 0],
            'archived' => ['label' => 'Archived', 'count' => $stats['archived'] ?? 0],
            'trash' => ['label' => 'Trash', 'count' => $stats['trash'] ?? 0],
            'all' => ['label' => 'All Records', 'count' => $stats['total'] ?? 0],
        ];
    }

    protected function activeSection(Request $request): string
    {
        $section = $request->input('section', 'clients');

        return array_key_exists($section, [
            'clients' => true,
            'review' => true,
            'spam' => true,
            'quarantined' => true,
            'duplicates' => true,
            'jobs' => true,
            'vendors' => true,
            'archived' => true,
            'trash' => true,
            'all' => true,
        ]) ? $section : 'clients';
    }

    protected function closedStatuses(): array
    {
        return [
            Lead::STATUS_WON,
            Lead::STATUS_CONVERTED,
            Lead::STATUS_CLOSED,
            Lead::STATUS_LOST,
            Lead::STATUS_COMPLETED,
            Lead::STATUS_CANCELLED,
            Lead::STATUS_SPAM_INVALID,
            Lead::STATUS_SPAM,
            Lead::STATUS_QUARANTINED,
            Lead::STATUS_DUPLICATE,
            Lead::STATUS_ARCHIVED,
        ];
    }

    protected function distinctValues(string $column)
    {
        return Lead::query()
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column);
    }

    protected function domainVariants(string $domain): array
    {
        $domain = strtolower($domain);

        return array_values(array_unique([
            $domain,
            'www.' . preg_replace('/^www\./', '', $domain),
        ]));
    }
}
