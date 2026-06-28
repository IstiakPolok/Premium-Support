<?php

namespace Tests\Feature;

use App\Jobs\DeliverLeadNotification;
use App\Models\Contact;
use App\Models\Lead;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WebsiteAssistantLeadTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'psfm.crm.recaptcha.enabled' => false,
            'psfm.mail_routing.website_assistant_recipient' => 'info@psfm-sa.com',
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

    public function test_website_assistant_lead_stores_contact_and_crm_lead(): void
    {
        $response = $this->postJson('/ai-assistant/lead', [
            'company_name' => 'Riyadh Projects Co',
            'contact_person' => 'Ahmed Saleh',
            'mobile' => '+966510502530',
            'email' => 'ahmed@example.com',
            'service_market' => 'saudi-arabia',
            'required_service' => 'Cleaning manpower',
            'project_location' => 'Riyadh',
            'site_type' => 'Corporate office',
            'manpower_quantity_or_scope' => '12 cleaners',
            'duty_hours' => '8 hours, day shift',
            'expected_start_date' => '2026-07-01',
            'contract_duration' => '12 months',
            'special_requirements' => 'Supervisor required, include pest control, monthly HVAC PPM, standby replacement manpower, consumables, and remote-site transport.',
            'message' => 'Cleaning manpower enquiry for a corporate office in Riyadh.',
            'conversation_summary' => 'Visitor requested cleaning manpower and shared full quotation details.',
            'locale' => 'en',
            'source_page' => 'https://premium-sa.com/service/specialized-cleaning-services',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['message', 'contact_id', 'whatsapp_url']);

        $contact = Contact::findOrFail($response->json('contact_id'));
        $this->assertSame('Website AI Assistant Lead', $contact->inquiry_category);
        $this->assertSame('Ahmed Saleh', $contact->name);
        $this->assertSame('Cleaning manpower', $contact->reason);

        $context = json_decode($contact->submitted_context, true);
        $this->assertSame('Riyadh Projects Co', $context['company_name']);
        $this->assertSame('New Website Enquiry', $context['crm_status']);
        $this->assertSame('12 cleaners', $context['manpower_quantity_or_scope']);
        $this->assertStringContainsString('monthly HVAC PPM', $context['special_requirements']);
        $this->assertStringContainsString('IFM Scope / Special Requirements', $contact->messages);

        $lead = Lead::where('source_model_type', Contact::class)
            ->where('source_model_id', $contact->id)
            ->firstOrFail();

        $this->assertSame(Lead::STATUS_NEW_WEBSITE_ENQUIRY, $lead->status);
        $this->assertSame('Riyadh Projects Co', $lead->company_name);
        $this->assertSame('Cleaning manpower', $lead->service_requested);

        Queue::assertPushed(DeliverLeadNotification::class);
    }

    public function test_admin_and_public_ai_routes_remain_available(): void
    {
        $routes = collect(app('router')->getRoutes())->map(fn ($route) => $route->uri())->all();

        $this->assertContains('ai-assistant/message', $routes);
        $this->assertContains('ai-assistant/lead', $routes);
        $this->assertContains('admin/dashboard/campaign-studio', $routes);
        $this->assertContains('admin/dashboard/automation-center', $routes);
    }
}
