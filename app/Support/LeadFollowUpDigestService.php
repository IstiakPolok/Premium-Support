<?php

namespace App\Support;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Schema;

class LeadFollowUpDigestService
{
    public function sendDueDigest(bool $dryRun = false, int $limit = 50): array
    {
        $leads = $this->dueLeads($limit);

        if ($leads->isEmpty()) {
            return [
                'sent' => false,
                'count' => 0,
                'reason' => 'No due follow-up leads found.',
            ];
        }

        if ($dryRun) {
            return [
                'sent' => false,
                'count' => $leads->count(),
                'reason' => 'Dry run only.',
                'lead_ids' => $leads->pluck('uuid')->all(),
            ];
        }

        $recipient = trim((string) config('psfm.crm.notify_email'));

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return [
                'sent' => false,
                'count' => $leads->count(),
                'reason' => 'LEAD_NOTIFY_EMAIL is not configured.',
            ];
        }

        $sent = PsfmNotificationMailer::sendWithFallback(
            'crm_followup_digest',
            null,
            $recipient,
            '[PSFM CRM] Follow-up reminders - ' . now('Asia/Riyadh')->format('Y-m-d'),
            $this->body($leads)
        );

        if ($sent && Schema::hasColumn('leads', 'last_follow_up_reminder_at')) {
            $leads->each(function (Lead $lead) {
                $lead->forceFill(['last_follow_up_reminder_at' => now()])->saveQuietly();
                $lead->recordActivity('follow_up_reminder', 'Follow-up reminder sent', 'Daily CRM follow-up digest included this lead.');
            });
        }

        return [
            'sent' => $sent,
            'count' => $leads->count(),
            'reason' => $sent ? 'Digest sent.' : 'SMTP delivery failed; failure log contains provider details.',
            'lead_ids' => $leads->pluck('uuid')->all(),
        ];
    }

    public function dueLeads(int $limit = 50): Collection
    {
        $closedStatuses = [
            Lead::STATUS_WON,
            Lead::STATUS_LOST,
            Lead::STATUS_COMPLETED,
            Lead::STATUS_CANCELLED,
            Lead::STATUS_SPAM_INVALID,
        ];

        return Lead::query()
            ->with('assignedStaff')
            ->whereNotIn('status', $closedStatuses)
            ->where(function ($query) {
                $query->where(function ($due) {
                    $due->whereNotNull('follow_up_date')
                        ->where('follow_up_date', '<=', now());
                });

                if (Schema::hasColumn('leads', 'opportunity_score')) {
                    $query->orWhere('opportunity_score', '>=', 70);
                }

                $query->orWhereIn('status', [Lead::STATUS_QUOTATION_REQUIRED, Lead::STATUS_QUOTATION_SENT])
                    ->orWhere('pipeline_stage', Lead::STAGE_QUOTATION_SENT);
            })
            ->when(Schema::hasColumn('leads', 'last_follow_up_reminder_at'), function ($query) {
                $query->where(function ($inner) {
                    $inner->whereNull('last_follow_up_reminder_at')
                        ->orWhere('last_follow_up_reminder_at', '<', now()->startOfDay());
                });
            })
            ->orderByRaw('CASE WHEN follow_up_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('follow_up_date')
            ->latest('updated_at')
            ->limit(max(1, $limit))
            ->get();
    }

    protected function body(Collection $leads): string
    {
        $lines = [
            'PSFM CRM Follow-up Reminder Digest',
            'Date: ' . now('Asia/Riyadh')->format('Y-m-d H:i T'),
            'Due Leads: ' . $leads->count(),
            '',
        ];

        foreach ($leads as $lead) {
            try {
                $adminLink = route('backend_Leads_View', $lead);
            } catch (\Throwable) {
                $adminLink = url('/admin/dashboard/leads/view/' . $lead->id);
            }

            $lines[] = 'Lead: ' . $lead->uuid;
            $lines[] = 'Client: ' . ($lead->company_name ?: $lead->contact_person ?: 'N/A');
            $lines[] = 'Service: ' . ($lead->service_requested ?: 'N/A');
            $lines[] = 'City: ' . ($lead->city ?: $lead->district_site_location ?: 'N/A');
            $lines[] = 'Stage / Status: ' . ($lead->pipeline_stage ?: 'New Lead') . ' / ' . ($lead->status ?: 'New');
            $lines[] = 'Opportunity: ' . (is_null($lead->opportunity_score) ? 'N/A' : $lead->opportunity_score . '/100') . ' / ' . ($lead->opportunity_grade ?: 'Review');
            $lines[] = 'Next Action: ' . ($lead->recommended_next_action ?: 'Review lead and confirm next step.');
            $lines[] = 'Assigned: ' . ($lead->assignedStaff?->name ?: 'Unassigned');
            $lines[] = 'Follow-up Due: ' . optional($lead->follow_up_date)->format('Y-m-d H:i');
            $lines[] = 'CRM Link: ' . $adminLink;
            $lines[] = '';
        }

        return collect($lines)->map(fn ($line) => (string) $line)->implode("\n");
    }
}
