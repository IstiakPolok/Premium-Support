<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ApplyJob;
use App\Models\CareerOpening;
use App\Support\LeadStatus;
use Illuminate\Support\Str;
use Tests\TestCase;

class CareerApplicationAdminWorkflowTest extends TestCase
{
    private array $applicationEmails = [];
    private ?int $careerOpeningId = null;

    protected function tearDown(): void
    {
        if ($this->applicationEmails !== []) {
            ApplyJob::whereIn('email', $this->applicationEmails)->delete();
        }

        if ($this->careerOpeningId) {
            CareerOpening::where('id', $this->careerOpeningId)->delete();
        }

        parent::tearDown();
    }

    public function test_job_application_admin_routes_use_hyphenated_url_with_legacy_redirect(): void
    {
        $this->assertStringContainsString('/admin/dashboard/job-apply', route('backend_Job_Apply_Index'));

        $this
            ->actingAs($this->admin(), 'admin')
            ->get('/admin/dashboard/job_apply/search?status=' . LeadStatus::STATUS_PENDING)
            ->assertRedirect('/admin/dashboard/job-apply/search?status=' . LeadStatus::STATUS_PENDING);
    }

    public function test_admin_can_filter_applications_by_search_status_opening_city_and_documents(): void
    {
        $opening = $this->careerOpening();
        $included = $this->application([
            'name' => 'QA TEST - DO NOT PUBLISH Protected CV Applicant',
            'email' => 'qa-career-admin-included-' . Str::lower(Str::random(6)) . '@premium-sa.test',
            'city' => 'Jeddah',
            'career_opening_id' => $opening->id,
            'job_post_id' => $opening->id,
            'categories' => $opening->title,
            'job_id' => $opening->reference_code,
            'resume_file' => 'qa-protected-cv-review.pdf',
            'photo' => 'qa-protected-photo-review.png',
            'status' => LeadStatus::STATUS_PENDING,
        ]);
        $excluded = $this->application([
            'name' => 'QA TEST - DO NOT PUBLISH Riyadh Applicant',
            'email' => 'qa-career-admin-excluded-' . Str::lower(Str::random(6)) . '@premium-sa.test',
            'city' => 'Riyadh',
            'career_opening_id' => null,
            'categories' => 'General application',
            'resume_file' => null,
            'photo' => null,
            'status' => LeadStatus::STATUS_CONTACTED,
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Job_Apply_Search', [
                'search' => 'protected-cv-review',
                'status' => LeadStatus::STATUS_PENDING,
                'career_opening_id' => $opening->id,
                'city' => 'Jeddah',
                'has_documents' => 1,
            ]))
            ->assertOk()
            ->assertSee($included->name)
            ->assertDontSee($excluded->name)
            ->assertSee('qa-protected-cv-review.pdf')
            ->assertSee(route('backend_Protected_Media_View', [
                'category' => 'job-application',
                'filename' => 'qa-protected-cv-review.pdf',
            ]), false)
            ->assertSee('Pending HR Review')
            ->assertSee('Has documents');
    }

    public function test_admin_bulk_actions_move_applications_through_hr_statuses(): void
    {
        $application = $this->application([
            'email' => 'qa-career-admin-status-' . Str::lower(Str::random(6)) . '@premium-sa.test',
            'status' => LeadStatus::STATUS_PENDING,
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->post(route('backend_Job_Apply_Bulk_Action'), [
                'application_ids' => [$application->id],
                'bulk_action' => 'mark_contacted',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('apply_jobs', [
            'id' => $application->id,
            'status' => LeadStatus::STATUS_CONTACTED,
            'spam_status' => 'clean',
        ]);

        $this
            ->actingAs($this->admin(), 'admin')
            ->get(route('backend_Job_Apply_Status', [
                'applyJob' => $application->id,
                'status' => LeadStatus::STATUS_SPAM,
            ]))
            ->assertRedirect();

        $this->assertDatabaseHas('apply_jobs', [
            'id' => $application->id,
            'status' => LeadStatus::STATUS_SPAM,
            'spam_status' => 'spam',
        ]);
    }

    private function admin(): Admin
    {
        return new Admin([
            'id' => 6402,
            'type' => 'admin',
            'permissions' => ['*'],
        ]);
    }

    private function careerOpening(): CareerOpening
    {
        if ($this->careerOpeningId) {
            return CareerOpening::findOrFail($this->careerOpeningId);
        }

        $opening = CareerOpening::create([
            'title' => 'QA TEST - DO NOT PUBLISH Facility Coordinator',
            'slug' => 'qa-admin-career-' . Str::lower(Str::random(8)),
            'reference_code' => 'QA-HR-ADMIN',
            'department' => 'Operations',
            'location' => 'Jeddah',
            'employment_type' => 'Full Time',
            'experience_level' => 'Experienced',
            'summary' => 'QA-only career opening for admin workflow validation.',
            'responsibilities' => 'Support facility management operations.',
            'requirements' => 'Relevant facility management experience.',
            'status' => 1,
            'sort_order' => 999,
        ]);

        $this->careerOpeningId = $opening->id;

        return $opening;
    }

    private function application(array $overrides = []): ApplyJob
    {
        $email = $overrides['email'] ?? 'qa-career-admin-' . Str::lower(Str::random(8)) . '@premium-sa.test';
        $this->applicationEmails[] = $email;

        return ApplyJob::create(array_merge([
            'uuid' => 'QA-HR-' . Str::upper(Str::random(8)),
            'name' => 'QA TEST - DO NOT PUBLISH Career Applicant',
            'email' => $email,
            'number' => '+966 55 100 2000',
            'phone' => '+966 55 100 2000',
            'address' => 'Jeddah, Saudi Arabia',
            'city' => 'Jeddah',
            'country' => 'Saudi Arabia',
            'categories' => 'Facility Management',
            'job_id' => 'QA-HR',
            'current_position' => 'Facilities Coordinator',
            'current_company' => 'QA Company',
            'experience_years' => 5,
            'notice_period' => 'Immediate',
            'cover_letter' => 'QA-only applicant record for admin workflow validation.',
            'resume_file' => 'qa-protected-cv.pdf',
            'photo' => 'qa-protected-photo.png',
            'additional_file' => null,
            'status' => LeadStatus::STATUS_PENDING,
            'spam_status' => 'clean',
        ], $overrides));
    }
}
