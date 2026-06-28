<?php

namespace App\Support;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LeadDeliveryService
{
    public function deliver(Lead $lead): void
    {
        if (in_array($lead->status, [Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_RISK, Lead::STATUS_SPAM, Lead::STATUS_SPAM_INVALID], true)) {
            $lead->deliveryAttempts()->create([
                'channel' => 'delivery_guard',
                'status' => 'skipped',
                'target' => 'crm_review',
                'error_message' => 'Lead is held for admin review; external delivery suppressed.',
                'attempted_at' => now(),
            ]);
            $lead->recordActivity('delivery_suppressed', 'Lead delivery suppressed', 'High-risk or quarantined lead retained in CRM for admin review.');

            return;
        }

        $lead->deliveryAttempts()->create([
            'channel' => 'database',
            'status' => 'success',
            'target' => config('database.default'),
            'attempted_at' => now(),
        ]);
        $lead->recordActivity('delivery', 'Lead stored in CRM database');

        $this->deliverWebhook($lead);
        $this->deliverEmail($lead);
        $this->deliverWhatsAppAlert($lead);
    }

    protected function deliverWebhook(Lead $lead): void
    {
        $webhookUrl = trim((string) config('psfm.crm.webhook_url'));
        $payload = $this->payload($lead);

        if ($webhookUrl === '') {
            $lead->deliveryAttempts()->create([
                'channel' => 'webhook',
                'status' => 'skipped',
                'target' => null,
                'payload' => $payload,
                'attempted_at' => now(),
            ]);
            $lead->recordActivity('delivery', 'Webhook delivery skipped', 'LEAD_WEBHOOK_URL is not configured.');

            return;
        }

        try {
            $response = Http::timeout((int) config('psfm.crm.delivery_timeout', 8))
                ->acceptJson()
                ->post($webhookUrl, $payload);

            $lead->deliveryAttempts()->create([
                'channel' => 'webhook',
                'status' => $response->successful() ? 'success' : 'failed',
                'target' => Str::limit($webhookUrl, 500, ''),
                'response_code' => (string) $response->status(),
                'error_message' => $response->successful() ? null : Str::limit($response->body(), 1000, ''),
                'payload' => $payload,
                'attempted_at' => now(),
            ]);
            $lead->recordActivity(
                'delivery',
                $response->successful() ? 'Webhook delivery sent' : 'Webhook delivery failed',
                $response->successful() ? null : Str::limit($response->body(), 500, ''),
                ['response_code' => $response->status()]
            );
        } catch (\Throwable $exception) {
            $lead->deliveryAttempts()->create([
                'channel' => 'webhook',
                'status' => 'failed',
                'target' => Str::limit($webhookUrl, 500, ''),
                'error_message' => Str::limit($exception->getMessage(), 1000, ''),
                'payload' => $payload,
                'attempted_at' => now(),
            ]);

            Log::warning('PSFM CRM webhook delivery failed.', [
                'lead_id' => $lead->id,
                'error' => $exception->getMessage(),
            ]);
            $lead->recordActivity('delivery', 'Webhook delivery failed', Str::limit($exception->getMessage(), 500, ''));
        }
    }

    protected function deliverEmail(Lead $lead): void
    {
        $recipient = $this->notificationRecipient($lead);

        if (!$this->validEmail($recipient)) {
            $lead->deliveryAttempts()->create([
                'channel' => 'email',
                'status' => 'skipped',
                'target' => null,
                'attempted_at' => now(),
            ]);
            $lead->recordActivity('delivery', 'Email notification skipped', 'No valid CRM notification recipient is configured.');

            return;
        }

        $category = $this->notificationCategory($lead);
        $subject = '[PSFM CRM][' . $category . '] ' . $lead->lead_type . ' - ' . ($lead->company_name ?: $lead->contact_person ?: $lead->service_requested ?: 'New Lead');
        $success = PsfmNotificationMailer::sendWithFallback(
            'crm_lead',
            $lead->id,
            $recipient,
            $subject,
            $this->emailBody($lead),
            $lead->email,
            $lead->contact_person
        );

        $lead->deliveryAttempts()->create([
            'channel' => 'email',
            'status' => $success ? 'success' : 'failed',
            'target' => $recipient,
            'error_message' => $success ? null : 'Email notification was not sent by configured SMTP providers.',
            'attempted_at' => now(),
        ]);
        $lead->recordActivity(
            'delivery',
            $success ? 'Email notification sent' : 'Email notification failed',
            $success ? 'Lead notification was sent to ' . $recipient . '.' : 'Email notification was not sent by configured SMTP providers.'
        );
    }

    protected function deliverWhatsAppAlert(Lead $lead): void
    {
        $config = config('psfm.crm.whatsapp_alerts', []);

        if (empty($config['enabled'])) {
            return;
        }

        $webhookUrl = trim((string) ($config['webhook_url'] ?? ''));

        if ($webhookUrl === '') {
            $lead->deliveryAttempts()->create([
                'channel' => 'whatsapp_alert',
                'status' => 'skipped',
                'target' => null,
                'attempted_at' => now(),
            ]);
            $lead->recordActivity('delivery', 'WhatsApp alert skipped', 'WhatsApp alert webhook is not configured.');

            return;
        }

        $payload = [
            'provider' => $config['provider'] ?? 'webhook',
            'to' => $config['to'] ?? null,
            'lead' => $this->payload($lead),
            'message' => $this->whatsAppSummary($lead),
        ];

        try {
            $request = Http::timeout((int) config('psfm.crm.delivery_timeout', 8))
                ->acceptJson();

            if (!empty($config['token'])) {
                $request = $request->withToken((string) $config['token']);
            }

            $response = $request->post($webhookUrl, $payload);

            $lead->deliveryAttempts()->create([
                'channel' => 'whatsapp_alert',
                'status' => $response->successful() ? 'success' : 'failed',
                'target' => Str::limit($webhookUrl, 500, ''),
                'response_code' => (string) $response->status(),
                'error_message' => $response->successful() ? null : Str::limit($response->body(), 1000, ''),
                'payload' => ['provider' => $payload['provider'], 'to' => $payload['to']],
                'attempted_at' => now(),
            ]);
            $lead->recordActivity(
                'delivery',
                $response->successful() ? 'WhatsApp alert sent' : 'WhatsApp alert failed',
                null,
                ['response_code' => $response->status()]
            );
        } catch (\Throwable $exception) {
            $lead->deliveryAttempts()->create([
                'channel' => 'whatsapp_alert',
                'status' => 'failed',
                'target' => Str::limit($webhookUrl, 500, ''),
                'error_message' => Str::limit($exception->getMessage(), 1000, ''),
                'payload' => ['provider' => $payload['provider'], 'to' => $payload['to']],
                'attempted_at' => now(),
            ]);
            $lead->recordActivity('delivery', 'WhatsApp alert failed', Str::limit($exception->getMessage(), 500, ''));
        }
    }

    protected function payload(Lead $lead): array
    {
        return [
            'lead_id' => $lead->uuid,
            'domain_source' => $lead->domain_source,
            'page_url' => $this->cleanPageUrl($lead->page_url),
            'lead_type' => $lead->lead_type,
            'lead_category' => $this->notificationCategory($lead),
            'form_type' => $lead->form_type,
            'source_event' => $lead->source_event,
            'service_requested' => $lead->service_requested,
            'service_slug' => $lead->service_slug,
            'city' => $lead->city,
            'district_site_location' => $lead->district_site_location,
            'facility_property_type' => $lead->facility_property_type,
            'company_name' => $lead->company_name,
            'contact_person' => $lead->contact_person,
            'mobile_whatsapp' => $lead->mobile_whatsapp,
            'email' => $lead->email,
            'urgency' => $lead->urgency,
            'preferred_visit_time' => $lead->preferred_visit_time,
            'contract_duration' => $lead->contract_duration,
            'manpower_quantity' => $lead->manpower_quantity,
            'message' => $lead->message,
            'status' => $lead->status,
            'pipeline_stage' => $lead->pipeline_stage,
            'lead_score' => $lead->lead_score,
            'security_status' => $lead->security_status,
            'opportunity_score' => $lead->opportunity_score,
            'opportunity_score_reasons' => $lead->opportunity_score_reasons,
            'follow_up_date' => optional($lead->follow_up_date)->toIso8601String(),
            'created_at' => optional($lead->created_at)->toIso8601String(),
            'metadata' => $lead->metadata,
        ];
    }

    protected function emailBody(Lead $lead): string
    {
        $adminLink = null;

        try {
            $adminLink = route('backend_Leads_View', $lead);
        } catch (\Throwable) {
            $adminLink = url('/admin/dashboard/leads/view/' . $lead->id);
        }

        $lines = [
            'PSFM CRM Lead',
            '-------------',
            'Lead ID: ' . $lead->uuid,
            'Lead Category: ' . $this->notificationCategory($lead),
            'Lead Type: ' . $lead->lead_type,
            'Domain Source: ' . ($lead->domain_source ?: 'premium-sa.com'),
            'Status: ' . ($lead->status ?: 'New'),
            'Pipeline Stage: ' . ($lead->pipeline_stage ?: 'New Lead'),
            'Security: ' . ($lead->security_status ?: 'clean') . (is_null($lead->lead_score) ? '' : ' / Score ' . $lead->lead_score),
            'Submitted: ' . optional($lead->created_at)->timezone(config('app.timezone'))->format('Y-m-d H:i:s T'),
            'Admin CRM Link: ' . $adminLink,
        ];

        $optionalLines = [
            'Opportunity Score' => is_null($lead->opportunity_score) ? null : $lead->opportunity_score . '/100',
            'Company' => $lead->company_name,
            'Contact Person' => $lead->contact_person,
            'Mobile / WhatsApp' => $lead->mobile_whatsapp,
            'Email' => $lead->email,
            'Service Requested' => $lead->service_requested,
            'City / Site Location' => $lead->city ?: $lead->district_site_location,
            'Urgency' => $lead->urgency,
            'Preferred Visit Time' => $lead->preferred_visit_time,
            'Contract Duration' => $lead->contract_duration,
            'Manpower Quantity' => $lead->manpower_quantity,
            'Page URL' => $this->cleanPageUrl($lead->page_url),
        ];

        foreach ($optionalLines as $label => $value) {
            if (filled($value)) {
                $lines[] = $label . ': ' . $value;
            }
        }

        if (filled($lead->message)) {
            $lines[] = '';
            $lines[] = 'Message:';
            $lines[] = $lead->message;
        }

        return collect($lines)->map(fn ($line) => (string) $line)->implode("\n");
    }

    protected function whatsAppSummary(Lead $lead): string
    {
        $lines = [
            'New PSFM CRM Lead',
            'Category: ' . $this->notificationCategory($lead),
            'Type: ' . $lead->lead_type,
            'Stage: ' . ($lead->pipeline_stage ?: 'New Lead'),
            'CRM ID: ' . $lead->uuid,
        ];

        $optionalLines = [
            'Company/Name' => $lead->company_name ?: $lead->contact_person,
            'Phone' => $lead->mobile_whatsapp,
            'Service' => $lead->service_requested,
            'City' => $lead->city ?: $lead->district_site_location,
            'Urgency' => $lead->urgency,
            'Opportunity' => is_null($lead->opportunity_score) ? null : $lead->opportunity_score . '/100',
        ];

        foreach ($optionalLines as $label => $value) {
            if (filled($value)) {
                $lines[] = $label . ': ' . $value;
            }
        }

        return collect($lines)->implode("\n");
    }

    protected function notificationRecipient(Lead $lead): ?string
    {
        return trim((string) config('psfm.crm.lead_notification_recipient', 'sales@premium-sa.com'));
    }

    protected function notificationCategory(Lead $lead): string
    {
        return $this->isClickLead($lead) ? 'CTA Click Lead' : 'Full Form Submission';
    }

    protected function isPremiumSalesLead(Lead $lead): bool
    {
        $signature = Str::lower(implode(' ', array_filter([
            $lead->lead_type,
            $lead->form_type,
            $lead->source_event,
            $lead->service_requested,
        ])));

        return Str::contains($signature, [
            'quote',
            'quotation',
            'proposal',
            'service',
            'booking',
            'whatsapp',
            'call',
            'cta',
        ]);
    }

    protected function isClickLead(Lead $lead): bool
    {
        $signature = Str::lower(implode(' ', array_filter([
            $lead->lead_type,
            $lead->form_type,
            $lead->source_event,
        ])));

        return Str::contains($signature, ['click', 'whatsapp lead']);
    }

    protected function cleanPageUrl(?string $url): ?string
    {
        if (!is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url($url);

        if ($parts === false || empty($parts['host'])) {
            return $url;
        }

        $query = [];
        parse_str($parts['query'] ?? '', $query);
        $blocked = ['qa', 'test', 'debug', 'tokencheck', 'debug_submit', 'liveqa'];
        $query = collect($query)
            ->reject(fn ($value, $key) => in_array(Str::lower((string) $key), $blocked, true) || Str::startsWith(Str::lower((string) $key), ['qa_', 'test_', 'debug_']))
            ->all();

        $clean = ($parts['scheme'] ?? 'https') . '://' . $parts['host'];
        $clean .= isset($parts['port']) ? ':' . $parts['port'] : '';
        $clean .= $parts['path'] ?? '/';
        $clean .= $query ? '?' . http_build_query($query) : '';
        $clean .= isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return $clean;
    }

    protected function validEmail(?string $email): bool
    {
        return is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
