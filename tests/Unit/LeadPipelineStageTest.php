<?php

namespace Tests\Unit;

use App\Models\Lead;
use PHPUnit\Framework\TestCase;

class LeadPipelineStageTest extends TestCase
{
    public function test_stage_options_match_enterprise_pipeline_order(): void
    {
        $this->assertSame([
            'New Lead',
            'Qualified',
            'Contacted',
            'Site Visit Scheduled',
            'Quotation Sent',
            'Negotiation',
            'Won',
            'Operations Started',
            'Follow-up',
            'Lost',
            'Spam/Fake',
        ], Lead::stageOptions());
    }

    public function test_operational_statuses_map_to_sales_pipeline_stages(): void
    {
        $this->assertSame(Lead::STAGE_NEW, Lead::stageFromStatus(Lead::STATUS_NEW));
        $this->assertSame(Lead::STAGE_QUALIFIED, Lead::stageFromStatus(Lead::STATUS_QUALIFIED));
        $this->assertSame(Lead::STAGE_CONTACTED, Lead::stageFromStatus(Lead::STATUS_CONTACTED));
        $this->assertSame(Lead::STAGE_SITE_VISIT_SCHEDULED, Lead::stageFromStatus(Lead::STATUS_TECHNICIAN_ASSIGNED));
        $this->assertSame(Lead::STAGE_SITE_VISIT_SCHEDULED, Lead::stageFromStatus(Lead::STATUS_ON_THE_WAY));
        $this->assertSame(Lead::STAGE_QUOTATION_SENT, Lead::stageFromStatus(Lead::STATUS_QUOTATION_REQUIRED));
        $this->assertSame(Lead::STAGE_OPERATIONS_STARTED, Lead::stageFromStatus(Lead::STATUS_WORK_STARTED));
        $this->assertSame(Lead::STAGE_WON, Lead::stageFromStatus(Lead::STATUS_COMPLETED));
        $this->assertSame(Lead::STAGE_LOST, Lead::stageFromStatus(Lead::STATUS_CANCELLED));
        $this->assertSame(Lead::STAGE_SPAM_FAKE, Lead::stageFromStatus(Lead::STATUS_SPAM_INVALID));
    }
}
