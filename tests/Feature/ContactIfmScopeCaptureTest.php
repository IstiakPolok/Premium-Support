<?php

namespace Tests\Feature;

use App\Jobs\DeliverLeadNotification;
use App\Models\Contact;
use App\Models\Lead;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactIfmScopeCaptureTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'psfm.crm.recaptcha.enabled' => false,
            'mail.mailers.smtp.host' => 'smtp.example.test',
            'mail.mailers.smtp.port' => 587,
            'mail.mailers.smtp.username' => 'user',
            'mail.mailers.smtp.password' => 'password',
            'mail.from.address' => 'info@premium-sa.com',
            'mail.from.name' => 'PSFM',
        ]);

        Mail::fake();
        Queue::fake();
    }

    public function test_contact_form_captures_turnkey_ifm_scope_details(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Sindalah Procurement Team',
            'company_name' => 'Sindalah Operations Co',
            'email' => 'procurement@premium-sa.com',
            'phone' => '+966510502531',
            'service_market' => 'saudi-arabia',
            'address' => 'NEOM / Tabuk Region remote site',
            'purpose' => 'quotation',
            'reason' => 'Integrated Facility Management (IFM)',
            'site_type' => 'Hospitality or Hotel',
            'manpower_quantity' => 35,
            'ifm_scope_details' => 'All-inclusive RFQ: include pest control, actual monthly HVAC preventive maintenance, contingency callouts, equipment, consumables, transport, accommodation, meals, permits, and demobilization.',
            'preferred_start_date' => '2026-07-15',
            'contract_duration' => '12 months',
            'urgency' => 'Tender or RFP Deadline',
            'engagement_type' => 'Monthly Contract',
            'messages' => 'Please prepare a turnkey IFM quotation review and do not limit the scope to basic manpower only.',
            'source_page' => 'https://premium-sa.com/rfq',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $contact = Contact::where('email', 'procurement@premium-sa.com')->firstOrFail();
        $context = json_decode($contact->submitted_context, true);

        $this->assertSame('Integrated Facility Management (IFM)', $contact->reason);
        $this->assertStringContainsString('monthly HVAC preventive maintenance', $context['ifm_scope_details']);
        $this->assertStringContainsString('Turnkey IFM Scope Details', $contact->messages);

        $lead = Lead::where('source_model_type', Contact::class)
            ->where('source_model_id', $contact->id)
            ->firstOrFail();

        $this->assertSame('Integrated Facility Management (IFM)', $lead->service_requested);
        $this->assertStringContainsString('remote site', $lead->district_site_location);
        $this->assertStringContainsString('equipment, consumables', $lead->message);

        Queue::assertPushed(DeliverLeadNotification::class);
    }
}
