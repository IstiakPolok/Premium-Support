<?php

namespace Tests\Unit;

use App\Models\PsfmEmployee;
use App\Models\User;
use App\Support\PortalProfileSummary;
use Tests\TestCase;

class PortalProfileSummaryTest extends TestCase
{
    public function test_customer_user_gets_customer_portal_summary(): void
    {
        $user = new User([
            'name' => 'PSFM Customer',
            'portal_type' => 'customer',
            'organisation_name' => 'Client Company',
            'number' => '+966 12 696 9308',
            'city' => 'Jeddah',
        ]);

        $summary = (new PortalProfileSummary())->forUser($user);

        $this->assertSame('customer', $summary['type']);
        $this->assertSame('Customer Portal', $summary['label']);
        $this->assertNotEmpty($summary['actions']);
        $this->assertNotEmpty($summary['quick_links']);
        $this->assertSame('frontend_Service_Index', $summary['quick_links'][0]['route']);
        $this->assertSame('Account Type', $summary['metrics'][0]['label']);
    }

    public function test_employee_user_uses_linked_employee_profile_data(): void
    {
        $user = new User([
            'portal_type' => 'employee',
            'department' => 'Operations',
            'designation' => 'Supervisor',
        ]);
        $user->setRelation('psfmEmployee', new PsfmEmployee([
            'id' => 10,
            'employee_id' => 'PSFM-100',
            'full_name' => 'Test Employee',
            'department' => 'Operations',
            'designation' => 'Supervisor',
            'attendance_status' => 'present',
            'leave_balance' => 4,
            'contract_status' => 'active',
        ]));

        $summary = (new PortalProfileSummary())->forUser($user);

        $this->assertSame('employee', $summary['type']);
        $this->assertSame('Employee Portal', $summary['label']);
        $this->assertSame('Employee ID', $summary['metrics'][0]['label']);
        $this->assertSame('PSFM-100', $summary['metrics'][0]['value']);
        $this->assertSame('user_My_profile', $summary['quick_links'][0]['route']);
        $this->assertSame('frontend_Careers_Index', $summary['quick_links'][2]['route']);
    }

    public function test_vendor_user_gets_supplier_actions(): void
    {
        $user = new User([
            'portal_type' => 'vendor',
            'company_name' => 'QA Vendor Company',
        ]);

        $summary = (new PortalProfileSummary())->forUser($user);

        $this->assertSame('vendor', $summary['type']);
        $this->assertSame('frontend_Vendor_Registration_Create', $summary['quick_links'][0]['route']);
        $this->assertSame('frontend_Contact_Index', $summary['quick_links'][1]['route']);
    }
}
