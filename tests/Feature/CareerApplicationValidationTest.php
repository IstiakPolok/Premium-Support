<?php

namespace Tests\Feature;

use App\Models\ApplyJob;
use App\Models\CareerOpening;
use App\Models\Country;
use App\Models\Lead;
use App\Support\LeadSecurityService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class CareerApplicationValidationTest extends TestCase
{
    private array $emails = [];
    private array $tempFiles = [];
    private ?int $careerOpeningId = null;

    protected function tearDown(): void
    {
        if ($this->emails !== []) {
            ApplyJob::whereIn('email', $this->emails)
                ->get(['photo', 'resume_file', 'additional_file'])
                ->each(function (ApplyJob $application): void {
                    foreach ([$application->photo, $application->resume_file, $application->additional_file] as $filename) {
                        $this->deleteUploadedApplicationFile($filename);
                    }
                });

            ApplyJob::whereIn('email', $this->emails)->delete();
            Lead::whereIn('email', $this->emails)->delete();
        }

        if ($this->careerOpeningId) {
            CareerOpening::where('id', $this->careerOpeningId)->delete();
        }

        foreach ($this->tempFiles as $tempFile) {
            if (is_file($tempFile)) {
                @unlink($tempFile);
            }
        }

        parent::tearDown();
    }

    public function test_current_position_is_required_for_career_application(): void
    {
        $this->fakeCareerSecurity();

        $payload = $this->validPayload();
        unset($payload['current_position']);

        $this
            ->post(route('frontend_Job_Apply_Index'), $payload)
            ->assertSessionHasErrors('current_position');
    }

    public function test_notice_period_is_required_for_career_application(): void
    {
        $this->fakeCareerSecurity();

        $payload = $this->validPayload();
        unset($payload['notice_period']);

        $this
            ->post(route('frontend_Job_Apply_Index'), $payload)
            ->assertSessionHasErrors('notice_period');
    }

    public function test_photo_is_required_for_career_application(): void
    {
        $this->fakeCareerSecurity();

        $payload = $this->validPayload();
        unset($payload['photo']);

        $this
            ->post(route('frontend_Job_Apply_Index'), $payload)
            ->assertSessionHasErrors('photo');
    }

    public function test_optional_career_fields_can_remain_blank_when_core_required_fields_are_valid(): void
    {
        Mail::fake();
        $this->fakeCareerSecurity();

        $payload = $this->validPayload([
            'current_company' => '',
            'alternative_phone' => '',
            'linkedin_url' => '',
            'portfolio_url' => '',
            'additional_file' => null,
        ]);

        $this
            ->from(route('frontend_Careers_Index'))
            ->post(route('frontend_Job_Apply_Index'), $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('apply_jobs', [
            'email' => $payload['email'],
            'current_position' => 'HVAC Technician',
            'notice_period' => 'Immediate',
        ]);
    }

    public function test_career_application_uploads_use_protected_career_folder_not_legacy_folder(): void
    {
        Mail::fake();
        $this->fakeCareerSecurity();

        $payload = $this->validPayload([
            'additional_file' => UploadedFile::fake()->create('qa-supporting-document.pdf', 80, 'application/pdf'),
        ]);

        $this
            ->from(route('frontend_Careers_Index'))
            ->post(route('frontend_Job_Apply_Index'), $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $application = ApplyJob::where('email', $payload['email'])->firstOrFail();

        foreach ([$application->photo, $application->resume_file, $application->additional_file] as $filename) {
            $this->assertNotEmpty($filename);
            $this->assertFileExists(base_path('media/career-applications/' . $filename));
            $this->assertFileDoesNotExist(base_path('media/job-applie/' . $filename));
        }
    }

    private function fakeCareerSecurity(): void
    {
        RateLimiter::clear('job-application:127.0.0.1');

        $this->mock(LeadSecurityService::class, function ($mock): void {
            $mock->shouldReceive('ensureRequestAllowed')->zeroOrMoreTimes();
            $mock->shouldReceive('verifyRecaptcha')->zeroOrMoreTimes()->andReturn([
                'success' => true,
                'score' => 0.9,
            ]);
            $mock->shouldReceive('assess')->zeroOrMoreTimes()->andReturn([
                'score' => 0,
                'hold' => false,
                'spam_status' => 'clean',
                'reasons' => [],
                'recaptcha' => ['success' => true, 'score' => 0.9],
            ]);
        });
    }

    private function validPayload(array $overrides = []): array
    {
        $opening = $this->careerOpening();
        $email = 'psfm.qa.careers.' . Str::lower(Str::random(10)) . '@gmail.com';
        $this->emails[] = $email;

        return array_merge([
            'career_opening_id' => $opening->id,
            'source_page' => route('frontend_Careers_Index'),
            'name' => 'QA Career Applicant',
            'email' => $email,
            'phone' => '+966510502530',
            'city' => 'Jeddah',
            'country' => $this->activeCountryName(),
            'experience_years' => 5,
            'current_position' => 'HVAC Technician',
            'notice_period' => 'Immediate',
            'cover_letter' => 'I am applying for this PSFM role with relevant facility maintenance experience in Saudi Arabia.',
            'photo' => $this->validPhotoUpload(),
            'resume_file' => UploadedFile::fake()->create('qa-cv.pdf', 120, 'application/pdf'),
        ], $overrides);
    }

    private function validPhotoUpload(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'psfm-career-photo-');
        file_put_contents($path, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        ));

        $this->tempFiles[] = $path;

        return new UploadedFile($path, 'qa-photo.png', 'image/png', null, true);
    }

    private function careerOpening(): CareerOpening
    {
        if ($this->careerOpeningId) {
            return CareerOpening::findOrFail($this->careerOpeningId);
        }

        $opening = CareerOpening::create([
            'title' => 'QA TEST - DO NOT PUBLISH Career Opening',
            'slug' => 'qa-test-career-opening-' . Str::lower(Str::random(8)),
            'department' => 'Operations',
            'location' => 'Jeddah',
            'employment_type' => 'Full Time',
            'experience_level' => 'Experienced',
            'summary' => 'QA-only career opening for validation tests.',
            'responsibilities' => 'Support facility management operations.',
            'requirements' => 'Relevant facility management experience.',
            'status' => 1,
            'sort_order' => 999,
        ]);

        $this->careerOpeningId = $opening->id;

        return $opening;
    }

    private function activeCountryName(): string
    {
        $country = Country::firstOrCreate(
            ['country_name' => 'Saudi Arabia'],
            ['short_name' => 'SA', 'slug' => 'saudi-arabia', 'status' => 1]
        );

        if ((string) $country->status !== '1') {
            $country->forceFill(['status' => 1])->save();
        }

        return (string) $country->country_name;
    }

    private function deleteUploadedApplicationFile(?string $filename): void
    {
        if (!$filename || $filename !== basename($filename)) {
            return;
        }

        foreach (['media/career-applications', 'media/job-applie'] as $directory) {
            File::delete(base_path($directory . '/' . $filename));
        }
    }
}
