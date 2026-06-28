<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ai_approval_items')) {
            Schema::create('ai_approval_items', function (Blueprint $table): void {
                $table->id();
                $table->string('key')->unique();
                $table->string('initiative');
                $table->string('area');
                $table->string('status')->default('Pending');
                $table->string('owner')->nullable();
                $table->string('approval_gate')->nullable();
                $table->text('next_step')->nullable();
                $table->text('guardrail')->nullable();
                $table->string('route_name')->nullable();
                $table->string('permission')->default('automation_center.view');
                $table->string('tone')->default('secondary');
                $table->unsignedInteger('sort_order')->default(0);
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->date('scheduled_for')->nullable();
                $table->text('management_note')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $items = [
            [
                'key' => 'crm-ai-lead-review',
                'initiative' => 'Direct CRM AI lead review',
                'area' => 'Sales / CRM',
                'status' => 'Active - human approved workflow',
                'owner' => 'Sales Coordinator',
                'approval_gate' => 'Staff reviews AI summary before client contact',
                'next_step' => 'Continue using Generate Reply and Approve/Send as manual workflow controls.',
                'guardrail' => 'No AI reply is sent automatically.',
                'route_name' => 'backend_Leads_Index',
                'permission' => 'leads.view',
                'tone' => 'success',
                'sort_order' => 10,
            ],
            [
                'key' => 'seo-draft-safe-optimization',
                'initiative' => 'SEO draft generation and safe field optimization',
                'area' => 'SEO Automation',
                'status' => 'Active - review mode',
                'owner' => 'SEO / Marketing',
                'approval_gate' => 'Management reviews draft/noindex content before publishing',
                'next_step' => 'Use Generate Draft Now, English safe optimization, and Arabic checks one controlled action at a time.',
                'guardrail' => 'No slug, canonical, sitemap, redirect, or publish-status change from the approval register.',
                'route_name' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => 'primary',
                'sort_order' => 20,
            ],
            [
                'key' => 'backlink-authority-review',
                'initiative' => 'Backlink authority review',
                'area' => 'SEO / Authority',
                'status' => 'Pending management approval',
                'owner' => 'Marketing / Management',
                'approval_gate' => 'Approve source quality, anchor direction, and outreach method',
                'next_step' => 'Review directory, partner, project, and case-study opportunities manually before any submission.',
                'guardrail' => 'No automatic backlinks, mass outreach, fake reviews, or paid-link claims.',
                'route_name' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => 'warning',
                'sort_order' => 30,
            ],
            [
                'key' => 'sales-prospecting-connectors',
                'initiative' => 'Sales prospecting connectors',
                'area' => 'Apollo / Demandbase / Actively / Close',
                'status' => 'Planning only',
                'owner' => 'Sales / Management',
                'approval_gate' => 'Approve target account rules and field mapping',
                'next_step' => 'Prepare a reviewed prospecting brief for hotels, compounds, malls, offices, and project sites.',
                'guardrail' => 'No connector sync or bulk outreach until separately approved.',
                'route_name' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'secondary',
                'sort_order' => 40,
            ],
            [
                'key' => 'ops-backlog-reporting-connectors',
                'initiative' => 'Operations backlog and executive reporting connectors',
                'area' => 'Notion / Linear / GitHub / Data Visualization',
                'status' => 'Planning only',
                'owner' => 'Admin / IT',
                'approval_gate' => 'Approve labels, owners, KPI definitions, and privacy rules',
                'next_step' => 'Use current CSV export first, then decide whether dashboards or task tracking should be connected.',
                'guardrail' => 'No private lead data export or production change automation without management approval.',
                'route_name' => 'backend_Automation_Center_Report_View',
                'permission' => 'automation_center.view',
                'tone' => 'secondary',
                'sort_order' => 50,
            ],
            [
                'key' => 'hosting-dns-hr-connectors',
                'initiative' => 'Hosting, DNS, and recruitment connectors',
                'area' => 'Vercel / Network Solutions / BrightHire',
                'status' => 'Hold - separate approval required',
                'owner' => 'Management / IT / HR',
                'approval_gate' => 'Approve DNS, hosting, or candidate privacy scope separately',
                'next_step' => 'Keep as future governance options only until a specific rollout is approved.',
                'guardrail' => 'No DNS, hosting, verification, or candidate-data sync from this admin screen.',
                'route_name' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'dark',
                'sort_order' => 60,
            ],
        ];

        foreach ($items as $item) {
            DB::table('ai_approval_items')->updateOrInsert(
                ['key' => $item['key']],
                array_merge($item, ['updated_at' => $now, 'created_at' => $now])
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_approval_items');
    }
};
