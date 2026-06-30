<?php

namespace Tests\Feature;

use App\Models\VendorRegistration;
use App\Support\LeadCaptureService;
use App\Support\LeadSecurityService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class VendorRegistrationSubmissionTest extends TestCase
{
    private array $emails = [];
    private array $tempFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        config(['psfm.crm.recaptcha.enabled' => false]);
        Mail::fake();
        $this->fakeVendorSecurity();
    }

    protected function tearDown(): void
    {
        $this->cleanupVendorRecords();

        foreach ($this->tempFiles as $tempFile) {
            File::delete($tempFile);
        }

        parent::tearDown();
    }

    public function test_vendor_registration_page_renders_upload_guidance_in_english_and_arabic(): void
    {
        $this
            ->get(route('frontend_Vendor_Registration_Create'))
            ->assertOk()
            ->assertSee('Accepted formats: PDF, DOC, DOCX, JPG, PNG, and WebP up to 5MB per file.')
            ->assertSee('Required for supplier prequalification')
            ->assertSee('PSFM compliance review and qualification requirements')
            ->assertDontSee('internal review')
            ->assertSee('name="company_profile_file"', false)
            ->assertSee('name="cr_certificate_file"', false)
            ->assertSee('name="bank_account_file"', false)
            ->assertSee('name="saudization_certificate_file"', false)
            ->assertSee('name="owner_id_file"', false)
            ->assertSee('name="vat_certificate_file"', false)
            ->assertSee('Bank Account / IBAN Letter')
            ->assertSee('Saudization Certificate')
            ->assertSee('Owner ID')
            ->assertSee('VAT certificate is optional')
            ->assertSee('required>', false)
            ->assertSee('accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp"', false);

        $this
            ->get(route('frontend_Vendor_Registration_Create', ['lang' => 'ar']))
            ->assertOk()
            ->assertSee('الصيغ المقبولة')
            ->assertSee('مطلوب للتأهيل الأولي للمورد')
            ->assertSee('مراجعة الامتثال والتأهيل لدى PSFM')
            ->assertSee('خطاب الحساب البنكي')
            ->assertSee('شهادة السعودة')
            ->assertSee('هوية المالك')
            ->assertDontSee('المراجعة الداخلية')
            ->assertSee('dir="rtl"', false);
    }

    public function test_vendor_registration_requires_medium_level_saudi_business_documents(): void
    {
        $payload = $this->validPayload();

        $this
            ->from(route('frontend_Vendor_Registration_Create'))
            ->post(route('frontend_Vendor_Registration_Store'), $payload)
            ->assertRedirect(route('frontend_Vendor_Registration_Create'))
            ->assertSessionHasErrors([
                'company_profile_file',
                'cr_certificate_file',
                'bank_account_file',
                'saudization_certificate_file',
                'owner_id_file',
            ])
            ->assertSessionDoesntHaveErrors(['vat_certificate_file']);

        $this->assertDatabaseMissing('vendor_registrations', [
            'email' => $payload['email'],
        ]);
    }

    public function test_vendor_registration_rejects_invalid_document_type(): void
    {
        $payload = $this->validPayload([
            'company_profile_file' => UploadedFile::fake()->create('blocked-script.exe', 4, 'application/x-msdownload'),
            'cr_certificate_file' => $this->validPngUpload('cr-certificate.png'),
            'bank_account_file' => UploadedFile::fake()->create('bank-account.pdf', 90, 'application/pdf'),
            'saudization_certificate_file' => UploadedFile::fake()->create('saudization-certificate.pdf', 90, 'application/pdf'),
            'owner_id_file' => $this->validPngUpload('owner-id.png'),
        ]);

        $this
            ->from(route('frontend_Vendor_Registration_Create'))
            ->post(route('frontend_Vendor_Registration_Store'), $payload)
            ->assertRedirect(route('frontend_Vendor_Registration_Create'))
            ->assertSessionHasErrors('company_profile_file');

        $this->assertDatabaseMissing('vendor_registrations', [
            'email' => $payload['email'],
        ]);
    }

    public function test_vendor_registration_rejects_oversized_document(): void
    {
        $payload = $this->validPayload([
            'company_profile_file' => UploadedFile::fake()->create('company-profile.pdf', 120, 'application/pdf'),
            'cr_certificate_file' => UploadedFile::fake()->create('large-cr-certificate.pdf', 5201, 'application/pdf'),
            'bank_account_file' => UploadedFile::fake()->create('bank-account.pdf', 90, 'application/pdf'),
            'saudization_certificate_file' => UploadedFile::fake()->create('saudization-certificate.pdf', 90, 'application/pdf'),
            'owner_id_file' => $this->validPngUpload('owner-id.png'),
        ]);

        $this
            ->from(route('frontend_Vendor_Registration_Create'))
            ->post(route('frontend_Vendor_Registration_Store'), $payload)
            ->assertRedirect(route('frontend_Vendor_Registration_Create'))
            ->assertSessionHasErrors('cr_certificate_file');

        $this->assertDatabaseMissing('vendor_registrations', [
            'email' => $payload['email'],
        ]);
    }

    public function test_vendor_registration_accepts_valid_document_upload_and_duplicate_guard_blocks_repeat(): void
    {
        $payload = $this->validPayload([
            'company_profile_file' => UploadedFile::fake()->create('company-profile.pdf', 120, 'application/pdf'),
            'cr_certificate_file' => $this->validPngUpload('cr-certificate.png'),
            'bank_account_file' => UploadedFile::fake()->create('bank-account.pdf', 90, 'application/pdf'),
            'saudization_certificate_file' => UploadedFile::fake()->create('saudization-certificate.pdf', 90, 'application/pdf'),
            'owner_id_file' => $this->validPngUpload('owner-id.png'),
        ]);

        $this
            ->from(route('frontend_Vendor_Registration_Create'))
            ->post(route('frontend_Vendor_Registration_Store'), $payload)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('frontend_Vendor_Registration_Create'));

        $registration = VendorRegistration::where('email', $payload['email'])->firstOrFail();

        $this->assertNotEmpty($registration->company_profile_file);
        $this->assertNotEmpty($registration->cr_certificate_file);
        $this->assertNotEmpty($registration->bank_account_file);
        $this->assertNotEmpty($registration->saudization_certificate_file);
        $this->assertNotEmpty($registration->owner_id_file);
        $this->assertEmpty($registration->vat_certificate_file);
        $this->assertFileExists(base_path('media/vendor-registration/' . $registration->company_profile_file));
        $this->assertFileExists(base_path('media/vendor-registration/' . $registration->cr_certificate_file));
        $this->assertFileExists(base_path('media/vendor-registration/' . $registration->bank_account_file));
        $this->assertFileExists(base_path('media/vendor-registration/' . $registration->saudization_certificate_file));
        $this->assertFileExists(base_path('media/vendor-registration/' . $registration->owner_id_file));

        $repeatPayload = $this->validPayload([
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'company_name' => $payload['company_name'],
            'company_profile_file' => UploadedFile::fake()->create('repeat-company-profile.pdf', 90, 'application/pdf'),
            'cr_certificate_file' => $this->validPngUpload('repeat-cr-certificate.png'),
            'bank_account_file' => UploadedFile::fake()->create('repeat-bank-account.pdf', 90, 'application/pdf'),
            'saudization_certificate_file' => UploadedFile::fake()->create('repeat-saudization.pdf', 90, 'application/pdf'),
            'owner_id_file' => $this->validPngUpload('repeat-owner-id.png'),
        ]);

        $this
            ->from(route('frontend_Vendor_Registration_Create'))
            ->post(route('frontend_Vendor_Registration_Store'), $repeatPayload)
            ->assertRedirect(route('frontend_Vendor_Registration_Create'))
            ->assertSessionHas('error_message', 'A similar vendor registration was submitted recently. Please wait before sending another registration.');

        $this->assertSame(1, VendorRegistration::where('email', $payload['email'])->count());
    }

    private function validPayload(array $overrides = []): array
    {
        $email = 'psfm.vendor.qa.' . Str::lower(Str::random(12)) . '@gmail.com';
        $this->emails[] = $email;

        return array_merge([
            'source_page' => route('frontend_Vendor_Registration_Create'),
            'company_name' => 'Premium Facilities Supply Company ' . Str::upper(Str::random(5)),
            'contact_person' => 'Supplier Manager',
            'email' => $email,
            'phone' => '+966510502530',
            'city' => 'Jeddah',
            'supplier_category' => 'Cleaning / Housekeeping Supplier',
            'service_scope' => 'Cleaning manpower, housekeeping support, consumables, and supervised facility support services.',
            'message' => 'We support commercial and facility sites in Saudi Arabia with documented cleaning teams and operations coordination.',
            'cr_number' => 'CR-' . random_int(100000, 999999),
            'vat_number' => 'VAT-' . random_int(100000, 999999),
            'website' => 'https://example.com',
            'years_experience' => 7,
            'team_size' => 48,
            'coverage_cities' => 'Jeddah, Riyadh, Dammam',
        ], $overrides);
    }

    private function fakeVendorSecurity(): void
    {
        RateLimiter::clear('vendor-registration:127.0.0.1');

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

        $this->mock(LeadCaptureService::class, function ($mock): void {
            $mock->shouldReceive('captureVendorRegistration')->zeroOrMoreTimes()->andReturn(null);
        });
    }

    private function validPngUpload(string $name): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'psfm-vendor-upload-');
        file_put_contents($path, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        ));

        $this->tempFiles[] = $path;

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function cleanupVendorRecords(): void
    {
        VendorRegistration::whereIn('email', $this->emails)
            ->orWhere('company_name', 'like', 'Premium Facilities Supply Company%')
            ->get()
            ->each(function (VendorRegistration $registration): void {
                foreach (VendorRegistration::fileFields() as $field => $label) {
                    $file = $registration->{$field};

                    if ($file) {
                        File::delete(base_path('media/vendor-registration/' . $file));
                    }
                }

                $registration->delete();
            });
    }
}
