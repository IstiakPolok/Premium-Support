<?php

namespace Tests\Unit;

use App\Models\Lead;
use App\Models\Contact;
use App\Models\ServiceBooking;
use App\Support\LeadDeliveryService;
use App\Support\PsfmNotificationMailer;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use ReflectionMethod;
use Tests\TestCase;

class LeadDeliveryGuardTest extends TestCase
{
    use DatabaseTransactions;

    public function test_quarantined_lead_delivery_is_suppressed_and_logged(): void
    {
        $lead = Lead::create([
            'uuid' => 'delivery-guard-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'contact_person' => 'QA TEST - DO NOT PUBLISH',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client@example.com',
            'status' => Lead::STATUS_QUARANTINED,
            'review_bucket' => Lead::BUCKET_SPAM,
            'security_status' => 'spam',
        ]);

        app(LeadDeliveryService::class)->deliver($lead);

        $this->assertDatabaseHas('lead_delivery_attempts', [
            'lead_id' => $lead->id,
            'channel' => 'delivery_guard',
            'status' => 'skipped',
        ]);
        $this->assertDatabaseMissing('lead_delivery_attempts', [
            'lead_id' => $lead->id,
            'channel' => 'email',
        ]);
    }

    public function test_crm_and_on_demand_leads_resolve_to_sales_only_recipient(): void
    {
        config([
            'psfm.crm.lead_notification_recipient' => 'sales@premium-sa.com',
            'psfm.crm.notify_email' => 'info@premium-sa.com',
            'psfm.crm.notification_recipients.premium_default' => 'info@premium-sa.com',
            'psfm.crm.notification_recipients.premium_sales' => 'quotes@example.com',
            'psfm.crm.notification_recipients.psfm_on_demand' => 'support@psfm-sa.com',
            'psfm.mail_routing.on_demand_recipient' => 'support@psfm-sa.com',
        ]);

        $service = app(LeadDeliveryService::class);

        $this->assertSame('sales@premium-sa.com', $this->notificationRecipient($service, $this->lead([
            'uuid' => 'delivery-premium-default-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'General CRM enquiry',
            'source_event' => 'contact_form',
        ])));

        $this->assertSame('sales@premium-sa.com', $this->notificationRecipient($service, $this->lead([
            'uuid' => 'delivery-premium-sales-001',
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Quotation request',
            'source_event' => 'request_quote',
        ])));

        $this->assertSame('sales@premium-sa.com', $this->notificationRecipient($service, $this->lead([
            'uuid' => 'delivery-on-demand-001',
            'domain_source' => 'psfm-sa.com',
            'lead_type' => 'On demand lead',
            'source_event' => 'on_demand_booking',
        ])));
    }

    public function test_delivered_crm_and_on_demand_leads_record_sales_only_email_target(): void
    {
        config([
            'psfm.crm.webhook_url' => null,
            'psfm.crm.lead_notification_recipient' => 'sales@premium-sa.com',
            'psfm.crm.notify_email' => 'info@premium-sa.com',
            'psfm.crm.notification_recipients.premium_default' => 'info@premium-sa.com',
            'psfm.crm.notification_recipients.psfm_on_demand' => 'support@psfm-sa.com',
            'psfm.crm.whatsapp_alerts.enabled' => false,
        ]);

        $premiumLead = $this->lead([
            'uuid' => 'delivery-premium-record-001',
            'domain_source' => 'premium-sa.com',
        ]);
        $onDemandLead = $this->lead([
            'uuid' => 'delivery-on-demand-record-001',
            'domain_source' => 'psfm-sa.com',
            'source_event' => 'on_demand_booking',
        ]);

        app(LeadDeliveryService::class)->deliver($premiumLead);
        app(LeadDeliveryService::class)->deliver($onDemandLead);

        foreach ([$premiumLead, $onDemandLead] as $lead) {
            $this->assertDatabaseHas('lead_delivery_attempts', [
                'lead_id' => $lead->id,
                'channel' => 'email',
                'target' => 'sales@premium-sa.com',
            ]);

            $this->assertDatabaseMissing('lead_delivery_attempts', [
                'lead_id' => $lead->id,
                'channel' => 'email',
                'target' => 'info@premium-sa.com',
            ]);

            $this->assertDatabaseMissing('lead_delivery_attempts', [
                'lead_id' => $lead->id,
                'channel' => 'email',
                'target' => 'support@psfm-sa.com',
            ]);
        }
    }

    public function test_crm_lead_mail_strips_cc_and_bcc_recipients(): void
    {
        $this->configureArraySmtp();

        $messages = [];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$messages): void {
            $messages[] = $event->message;
        });

        $sent = PsfmNotificationMailer::sendWithFallback(
            'crm_lead',
            null,
            'sales@premium-sa.com',
            '[PSFM CRM] Guard Test',
            'CRM lead routing guard test.',
            'client@example.com',
            'QA TEST - DO NOT PUBLISH',
            ['info@premium-sa.com', 'support@psfm-sa.com']
        );

        $this->assertTrue($sent);
        $this->assertCount(1, $messages);
        $this->assertSame(['sales@premium-sa.com'], array_map(
            fn ($address) => $address->getAddress(),
            $messages[0]->getTo()
        ));
        $this->assertSame([], $messages[0]->getCc());
        $this->assertSame([], $messages[0]->getBcc());
    }

    public function test_contact_and_service_booking_admin_recipients_remain_configured_routes(): void
    {
        $this->configureArraySmtp();
        config([
            'psfm.mail_routing.contact_recipient' => 'info@premium-sa.com',
            'psfm.mail_routing.sales_recipient' => 'sales@premium-sa.com',
            'psfm.mail_routing.cc_recipient' => null,
        ]);

        $messages = [];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$messages): void {
            $messages[] = $event->message;
        });

        $contact = new Contact([
            'name' => 'QA TEST - DO NOT PUBLISH',
            'email' => 'client@example.com',
            'phone' => '+966510502530',
            'reason' => 'Facility management enquiry',
            'messages' => 'Recipient guard test.',
        ]);
        $booking = new ServiceBooking([
            'name' => 'QA TEST - DO NOT PUBLISH',
            'email' => 'client@example.com',
            'number' => '+966510502530',
            'service_name' => 'Facilities Management',
            'description' => 'Recipient guard test.',
        ]);

        $this->invokeMailerMethod('sendContactAdmin', [$contact]);
        $this->invokeMailerMethod('sendServiceBookingAdmin', [$booking, null]);

        $this->assertCount(2, $messages);
        $this->assertSame(['info@premium-sa.com'], $this->recipientAddresses($messages[0]->getTo()));
        $this->assertSame(['sales@premium-sa.com'], $this->recipientAddresses($messages[1]->getTo()));
    }

    private function notificationRecipient(LeadDeliveryService $service, Lead $lead): ?string
    {
        $method = new ReflectionMethod($service, 'notificationRecipient');
        $method->setAccessible(true);

        return $method->invoke($service, $lead);
    }

    private function lead(array $overrides = []): Lead
    {
        return Lead::create(array_merge([
            'uuid' => 'delivery-lead-' . uniqid(),
            'domain_source' => 'premium-sa.com',
            'lead_type' => 'Contact enquiry',
            'form_type' => 'crm',
            'source_event' => 'contact_form',
            'contact_person' => 'QA TEST - DO NOT PUBLISH',
            'mobile_whatsapp' => '+966510502530',
            'email' => 'client-' . uniqid() . '@example.com',
            'status' => Lead::STATUS_NEW,
            'review_bucket' => Lead::BUCKET_CLIENT,
            'security_status' => 'clean',
        ], $overrides));
    }

    private function configureArraySmtp(): void
    {
        config([
            'mail.mailers.smtp.transport' => 'array',
            'mail.mailers.smtp.host' => 'smtp.test',
            'mail.mailers.smtp.port' => 587,
            'mail.mailers.smtp.username' => 'smtp-user',
            'mail.mailers.smtp.password' => 'smtp-pass',
            'mail.from.address' => 'no-reply@premium-sa.com',
            'mail.from.name' => 'PSFM',
        ]);
        Mail::purge('smtp');
    }

    private function invokeMailerMethod(string $methodName, array $arguments): mixed
    {
        $method = new ReflectionMethod(PsfmNotificationMailer::class, $methodName);
        $method->setAccessible(true);

        return $method->invokeArgs(null, $arguments);
    }

    private function recipientAddresses(array $addresses): array
    {
        return array_map(
            fn ($address) => $address->getAddress(),
            $addresses
        );
    }
}
