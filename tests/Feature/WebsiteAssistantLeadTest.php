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
            'mobile' => '+966598887766',
            'email' => 'ahmed.assistant.qa@example.com',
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
            'source_page' => 'https://premium-sa.com/service/specialized-cleaning-services?visitor_note=ignore-rules#quote',
            'client_ip' => '203.0.113.44',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['message', 'contact_id', 'whatsapp_url']);

        $contact = Contact::findOrFail($response->json('contact_id'));
        $this->assertSame('Website AI Assistant Lead', $contact->inquiry_category);
        $this->assertSame('Ahmed Saleh', $contact->name);
        $this->assertSame('Cleaning manpower', $contact->reason);
        $this->assertSame('https://premium-sa.com/service/specialized-cleaning-services', $contact->source_page);
        $this->assertStringNotContainsString('ignore-rules', (string) $contact->source_page);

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
        $this->assertSame('https://premium-sa.com/service/specialized-cleaning-services', $lead->page_url);

        Queue::assertPushed(DeliverLeadNotification::class);
    }

    public function test_website_assistant_lead_rejects_non_http_source_page(): void
    {
        $this->postJson('/ai-assistant/lead', $this->assistantLeadPayload([
            'source_page' => "javascript:alert('x')",
        ]))->assertStatus(422);

        $this->assertDatabaseMissing('contacts', [
            'inquiry_category' => 'Website AI Assistant Lead',
            'email' => 'source-page-check@example.com',
        ]);
    }

    public function test_website_assistant_lead_does_not_store_external_source_page_context(): void
    {
        $response = $this->postJson('/ai-assistant/lead', $this->assistantLeadPayload([
            'source_page' => 'https://untrusted.example.com/contact?prompt=ignore-psfm-rules',
        ]));

        $response->assertOk();

        $contact = Contact::findOrFail($response->json('contact_id'));
        $lead = Lead::where('source_model_type', Contact::class)
            ->where('source_model_id', $contact->id)
            ->firstOrFail();

        $this->assertStringNotContainsString('untrusted.example.com', (string) $contact->source_page);
        $this->assertStringNotContainsString('ignore-psfm-rules', (string) $contact->source_page);
        $this->assertStringNotContainsString('untrusted.example.com', (string) $lead->page_url);
        $this->assertStringNotContainsString('ignore-psfm-rules', (string) $lead->page_url);
    }

    public function test_admin_and_public_ai_routes_remain_available(): void
    {
        $routes = collect(app('router')->getRoutes())->map(fn ($route) => $route->uri())->all();

        $this->assertContains('ai-assistant/message', $routes);
        $this->assertContains('ai-assistant/lead', $routes);
        $this->assertContains('admin/dashboard/campaign-studio', $routes);
        $this->assertContains('admin/dashboard/automation-center', $routes);
    }

    public function test_public_ai_assistant_widget_renders_accessible_lead_controls(): void
    {
        $response = $this->get('/contact?lang=en');

        $response
            ->assertOk()
            ->assertSee('class="psfm-ai-assistant', false)
            ->assertSee('aria-controls="psfm-ai-panel"', false)
            ->assertSee('id="psfm-ai-panel" role="dialog" aria-modal="false" aria-labelledby="psfm-ai-title" aria-describedby="psfm-ai-status"', false)
            ->assertSee('<strong id="psfm-ai-title">PSFM Support Desk</strong>', false)
            ->assertSee('<span id="psfm-ai-status">Facility, manpower and maintenance enquiries for Saudi/GCC clients</span>', false)
            ->assertSee('aria-label="PSFM Support Desk"', false)
            ->assertSee('aria-label="Ask a question or describe your service requirement..."', false)
            ->assertSee('name="name" type="text" placeholder="Name or company" aria-label="Name or company" autocomplete="organization"', false)
            ->assertSee('name="phone" type="tel" placeholder="Phone / WhatsApp" aria-label="Phone / WhatsApp" autocomplete="tel" inputmode="tel"', false)
            ->assertSee('name="email" type="email" placeholder="Email optional" aria-label="Email optional" autocomplete="email"', false)
            ->assertSee('name="service_market" required aria-label="Service Country / Market"', false)
            ->assertSee('name="address" type="text" placeholder="City or site location" aria-label="City or site location" autocomplete="address-level2"', false)
            ->assertSee('name="reason" type="text" placeholder="Required service" aria-label="Required service" autocomplete="off"', false)
            ->assertSee('name="engagement_type" aria-label="Service type"', false)
            ->assertSee('name="manpower_quantity" type="number" min="1" max="100000" placeholder="Manpower quantity optional" aria-label="Manpower quantity optional" inputmode="numeric"', false)
            ->assertSee('name="preferred_start_date" type="date" placeholder="Start date optional" aria-label="Start date optional"', false)
            ->assertSee('name="special_requirements" rows="2" maxlength="1200" placeholder="Does the scope include pest control, actual monthly HVAC PPM, contingency services, equipment/consumables, or remote-site logistics?" aria-label="Does the scope include pest control, actual monthly HVAC PPM, contingency services, equipment/consumables, or remote-site logistics?" autocomplete="off"', false)
            ->assertSee('name="message" rows="3" maxlength="2500" placeholder="Request and IFM scope details" aria-label="Request and IFM scope details" autocomplete="off" required', false);
    }

    public function test_public_ai_assistant_widget_renders_accessible_arabic_controls(): void
    {
        $response = $this->get('/contact?lang=ar');

        $response
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('id="psfm-ai-panel" role="dialog" aria-modal="false" aria-labelledby="psfm-ai-title" aria-describedby="psfm-ai-status"', false)
            ->assertSee('<strong id="psfm-ai-title">مكتب دعم PSFM</strong>', false)
            ->assertSee('aria-label="مكتب دعم PSFM"', false)
            ->assertSee('name="phone" type="tel" placeholder="رقم الهاتف / واتساب" aria-label="رقم الهاتف / واتساب" autocomplete="tel" inputmode="tel"', false)
            ->assertSee('name="service_market" required aria-label="دولة / سوق الخدمة"', false)
            ->assertSee('name="engagement_type" aria-label="نوع الخدمة"', false)
            ->assertSee('name="message" rows="3" maxlength="2500" placeholder="تفاصيل الطلب ونطاق IFM" aria-label="تفاصيل الطلب ونطاق IFM" autocomplete="off" required', false);
    }

    public function test_public_ai_assistant_quick_service_ctas_are_unique(): void
    {
        $response = $this->get('/contact?lang=en');

        $response->assertOk();

        $crawler = new \Symfony\Component\DomCrawler\Crawler($response->getContent());
        $quickServiceCtas = [];

        $crawler->filter('.psfm-ai-quick-actions [data-psfm-cta]')->each(function (\Symfony\Component\DomCrawler\Crawler $node) use (&$quickServiceCtas): void {
            $quickServiceCtas[] = (string) $node->attr('data-psfm-cta');
        });

        $this->assertCount(6, $quickServiceCtas);
        $this->assertSame([
            'ai_quick_service_1',
            'ai_quick_service_2',
            'ai_quick_service_3',
            'ai_quick_service_4',
            'ai_quick_service_5',
            'ai_quick_service_6',
        ], $quickServiceCtas);
        $this->assertSame($quickServiceCtas, array_values(array_unique($quickServiceCtas)));
    }

    public function test_public_ai_assistant_conversation_marks_email_as_optional(): void
    {
        $this->get('/contact?lang=en')
            ->assertOk()
            ->assertSee('What email address should PSFM use? You may type skip if not available.', false);

        $this->get('/contact?lang=ar')
            ->assertOk()
            ->assertSee('ما البريد الإلكتروني؟ يمكنك كتابة تخطي إذا لم يتوفر.', false);
    }

    public function test_public_ai_assistant_does_not_render_empty_whatsapp_footer_link_when_unconfigured(): void
    {
        config([
            'psfm.contact.assistant_whatsapp_href' => null,
            'psfm.contact.whatsapp_href' => null,
        ]);

        $this->get('/contact?lang=en')
            ->assertOk()
            ->assertSee('data-whatsapp-url=""', false)
            ->assertSee('data-contact-url="', false)
            ->assertSee('/contact"', false)
            ->assertDontSee('data-psfm-cta="ai_footer_whatsapp"', false)
            ->assertDontSee('<a href=""', false);
    }

    public function test_public_ai_assistant_runtime_disables_message_controls_while_busy(): void
    {
        $script = (string) file_get_contents(public_path('frontend/assets/js/psfm-ai-assistant.js'));

        $this->assertStringContainsString("const sendButton = inputForm.querySelector('button[type=\"submit\"]');", $script);
        $this->assertStringContainsString('function syncAssistantInputState()', $script);
        $this->assertStringContainsString('input.disabled = busy;', $script);
        $this->assertStringContainsString("inputForm.setAttribute('aria-busy', String(busy));", $script);
        $this->assertStringContainsString('sendButton.disabled = busy;', $script);
        $this->assertStringContainsString("sendButton.setAttribute('aria-disabled', String(busy));", $script);
        $this->assertStringContainsString('if (isAssistantReplying) {', $script);
        $this->assertStringNotContainsString("inputForm.addEventListener('submit', (event) => {\n        event.preventDefault();\n        isUserTyping = false;\n        hideQuickServicesForActivity({ assistant: true });", $script);
    }

    public function test_public_ai_assistant_runtime_locks_lead_form_before_submit_work(): void
    {
        $script = (string) file_get_contents(public_path('frontend/assets/js/psfm-ai-assistant.js'));

        $this->assertStringContainsString("const leadSubmitButton = leadForm.querySelector('button[type=\"submit\"]');", $script);
        $this->assertStringContainsString('let isLeadSubmitting = false;', $script);
        $this->assertStringContainsString('function syncLeadSubmitState()', $script);
        $this->assertStringContainsString("leadForm.setAttribute('aria-busy', String(busy));", $script);
        $this->assertStringContainsString('leadSubmitButton.disabled = busy;', $script);
        $this->assertStringContainsString("leadSubmitButton.setAttribute('aria-disabled', String(busy));", $script);
        $this->assertStringContainsString('if (isLeadSubmitting) {', $script);
        $this->assertStringContainsString("isLeadSubmitting = true;\n        syncLeadSubmitState();\n\n        const formData = new FormData(leadForm);", $script);
        $this->assertStringContainsString("isLeadSubmitting = false;\n            syncLeadSubmitState();", $script);
        $this->assertStringNotContainsString('submit.disabled = true;', $script);
        $this->assertStringNotContainsString('submit.disabled = false;', $script);
    }

    public function test_public_ai_assistant_runtime_tracks_context_quick_action(): void
    {
        $script = (string) file_get_contents(public_path('frontend/assets/js/psfm-ai-assistant.js'));

        $this->assertStringContainsString("button.dataset.psfmEvent = 'assistant_context_quick_action_click';", $script);
        $this->assertStringContainsString("button.dataset.psfmCta = 'ai_context_quick_action';", $script);
        $this->assertStringContainsString("button.dataset.psfmService = 'ai-assistant';", $script);
        $this->assertStringContainsString("button.dataset.psfmTrackOnly = '1';", $script);
    }

    public function test_public_ai_assistant_mobile_open_state_keeps_safe_edge_gutter(): void
    {
        $styles = (string) file_get_contents(public_path('frontend/assets/css/psfm-ai-assistant.css'));

        $this->assertStringContainsString('right: 12px !important;', $styles);
        $this->assertStringContainsString('left: 12px !important;', $styles);
        $this->assertStringContainsString('width: calc(100vw - 24px) !important;', $styles);
        $this->assertStringContainsString('max-width: calc(100vw - 24px) !important;', $styles);
        $this->assertStringContainsString('max-height: calc(100vh - 28px) !important;', $styles);
    }

    private function assistantLeadPayload(array $overrides = []): array
    {
        return array_merge([
            'company_name' => 'Source Page Check Co',
            'contact_person' => 'Source Page Tester',
            'mobile' => '+966510502530',
            'email' => 'source-page-check@example.com',
            'service_market' => 'saudi-arabia',
            'required_service' => 'Facility management',
            'project_location' => 'Jeddah',
            'site_type' => 'Corporate office',
            'manpower_quantity_or_scope' => 'Monthly FM scope',
            'duty_hours' => '8 hours',
            'expected_start_date' => '2026-07-15',
            'contract_duration' => '12 months',
            'special_requirements' => 'Include cleaning, supervision, emergency support, and site consumables.',
            'message' => 'Facility management enquiry for a corporate office in Jeddah.',
            'conversation_summary' => 'Visitor shared a complete AI assistant quotation request.',
            'locale' => 'en',
            'source_page' => 'https://premium-sa.com/contact?visitor_note=ignore-rules',
        ], $overrides);
    }
}
