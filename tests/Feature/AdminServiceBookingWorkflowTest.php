<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ServiceBooking;
use App\Support\LeadStatus;
use Carbon\Carbon;
use Tests\TestCase;

class AdminServiceBookingWorkflowTest extends TestCase
{
    private string $qaEmail = 'qa-service-booking-admin@premium-sa.test';

    protected function setUp(): void
    {
        parent::setUp();

        $this->cleanupQaRecords();
    }

    protected function tearDown(): void
    {
        $this->cleanupQaRecords();

        parent::tearDown();
    }

    public function test_admin_can_review_service_booking_list_and_detail(): void
    {
        $booking = $this->createQaBooking([
            'pipeline_stage' => ServiceBooking::STAGE_REVIEWED,
            'validation_score' => 84,
            'validation_flags' => ['Confirm site timing before quotation.'],
            'activity_history' => [
                [
                    'title' => 'QA workflow check',
                    'description' => 'QA TEST - DO NOT PUBLISH activity history.',
                    'created_at' => now()->toDateTimeString(),
                ],
            ],
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Service_Booking_Index'))
            ->assertOk()
            ->assertSee('Service Booking')
            ->assertSee('QA TEST - DO NOT PUBLISH Service Booking')
            ->assertSee('Quality 84/100')
            ->assertSee('serviceBookingStatusDropdown' . $booking->id, false)
            ->assertSee('aria-label="Change status for service booking ' . $booking->id . '"', false);

        $content = (string) file_get_contents(resource_path('views/backend/services/booking.blade.php'));

        $this->assertStringNotContainsString('href="#"', $content);
        $this->assertStringContainsString('serviceBookingStatusDropdown{{ $item->id }}', $content);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Service_Booking_View', $booking->id))
            ->assertOk()
            ->assertSee('Service Booking View')
            ->assertSee('Operational Workflow')
            ->assertSee('Quality Review')
            ->assertSee('Activity History');
    }

    public function test_admin_can_update_status_workflow_and_bulk_action_for_qa_booking(): void
    {
        $booking = $this->createQaBooking();
        $followUpDate = Carbon::now()->addDays(2)->format('Y-m-d H:i:s');

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Service_Booking_Status', [
                'serviceBooking' => $booking->id,
                'status' => LeadStatus::STATUS_CONTACTED,
            ]))
            ->assertRedirect();

        $booking->refresh();

        $this->assertSame(LeadStatus::STATUS_CONTACTED, (string) $booking->status);
        $this->assertSame(ServiceBooking::STAGE_REVIEWED, $booking->pipeline_stage);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Service_Booking_Workflow', $booking->id), [
                'pipeline_stage' => ServiceBooking::STAGE_QUOTATION_REQUIRED,
                'follow_up_date' => $followUpDate,
                'internal_notes' => 'QA TEST - DO NOT PUBLISH service booking workflow check.',
            ])
            ->assertRedirect();

        $booking->refresh();

        $this->assertSame(ServiceBooking::STAGE_QUOTATION_REQUIRED, $booking->pipeline_stage);
        $this->assertSame('QA TEST - DO NOT PUBLISH service booking workflow check.', $booking->internal_notes);
        $this->assertNotEmpty($booking->activity_history);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Service_Booking_Bulk_Action'), [
                'booking_ids' => [$booking->id],
                'bulk_action' => 'mark_spam',
            ])
            ->assertRedirect();

        $this->assertSame(LeadStatus::STATUS_SPAM, (string) $booking->refresh()->status);
    }

    private function admin(): Admin
    {
        return new Admin([
            'id' => 2002,
            'type' => 'admin',
            'permissions' => ['*'],
        ]);
    }

    private function createQaBooking(array $overrides = []): ServiceBooking
    {
        return ServiceBooking::create(array_merge([
            'service_id' => 'QA-SERVICE-BOOKING',
            'service_name' => 'QA TEST - DO NOT PUBLISH Service Booking',
            'name' => 'QA Service Booking Admin',
            'number' => '+966500000003',
            'email' => $this->qaEmail,
            'address' => 'Jeddah',
            'categories' => 'Facility Management',
            'description' => 'QA TEST - DO NOT PUBLISH. This record validates service booking admin list, detail, status, workflow, and bulk action behavior.',
            'status' => LeadStatus::STATUS_PENDING,
            'source_page' => 'automated-admin-qa',
            'submitted_context' => ['qa' => true],
        ], $overrides));
    }

    private function cleanupQaRecords(): void
    {
        ServiceBooking::where('email', $this->qaEmail)
            ->orWhere('service_name', 'QA TEST - DO NOT PUBLISH Service Booking')
            ->delete();
    }
}
