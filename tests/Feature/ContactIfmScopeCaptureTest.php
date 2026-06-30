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
        $email = 'procurement+' . str_replace('.', '', (string) microtime(true)) . '@premium-sa.com';
        $phone = '+96651' . random_int(1000000, 9999999);
        $clientIp = '198.51.' . random_int(1, 254) . '.' . random_int(1, 254);

        $response = $this->withServerVariables(['REMOTE_ADDR' => $clientIp])->post('/contact', [
            'name' => 'Sindalah Procurement Team',
            'company_name' => 'Sindalah Operations Co',
            'email' => $email,
            'phone' => $phone,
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
            'client_ip' => $clientIp,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success_message');

        $contact = Contact::where('email', $email)->firstOrFail();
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
        $this->assertSame($clientIp, $lead->ip_address);

        Queue::assertPushed(DeliverLeadNotification::class);
    }

    public function test_contact_form_renders_mobile_friendly_accessible_controls(): void
    {
        $response = $this->get(route('frontend_Contact_Index'));

        $response
            ->assertOk()
            ->assertSee('name="name" id="fname" placeholder="Full Name" autocomplete="name" required', false)
            ->assertSee('name="company_name" id="company_name" placeholder="Company Name" autocomplete="organization"', false)
            ->assertSee('type="email" name="email" id="email" placeholder="Email Address" autocomplete="email"', false)
            ->assertSee('type="tel" name="phone" id="phone" placeholder="Phone Number" autocomplete="tel" inputmode="tel"', false)
            ->assertSee('id="service_market" name="service_market" autocomplete="off" required', false)
            ->assertSee('id="address" name="address"', false)
            ->assertSee('autocomplete="address-level2" required', false)
            ->assertSee('name="manpower_quantity" id="manpower_quantity"', false)
            ->assertSee('autocomplete="off" inputmode="numeric"', false)
            ->assertSee('name="ifm_scope_details" id="ifm_scope_details"', false)
            ->assertSee('name="messages" id="messages" rows="3" minlength="15" placeholder="Message" autocomplete="off" required', false);
    }
}
