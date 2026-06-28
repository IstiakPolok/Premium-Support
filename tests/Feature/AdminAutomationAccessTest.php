<?php

namespace Tests\Feature;

use App\Models\AiApprovalItem;
use App\Models\AiApprovalHistory;
use App\Models\AiDecisionEvidence;
use App\Models\Admin;
use App\Models\Blog;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Support\AdminPermissions;
use App\Http\Controllers\Backend\AutomationCenterController;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Tests\TestCase;

class AdminAutomationAccessTest extends TestCase
{
    private function admin(array $permissions): Admin
    {
        return new Admin([
            'id' => 2001,
            'type' => 'limited',
            'permissions' => $permissions,
        ]);
    }

    public function test_automation_center_renders_for_authorized_admin(): void
    {
        config(['campaign_studio.api_key' => 'test-key']);
        AiDecisionEvidence::where('decision_key', 'like', 'chrome-google-work-order-%')->delete();
        AiDecisionEvidence::whereIn('decision_key', [
            'seo-psfm-sa-search-console-follow-up',
            'seo-psfmbd-search-console-follow-up',
        ])->delete();

        SeoGenerationLog::create([
            'action' => 'campaign_studio_connection_test',
            'status' => 'passed',
            'message' => 'Campaign Studio OpenAI connection verified for PSFM admin.',
        ]);

        $this
            ->actingAs($this->admin(['automation_center.view']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Automation Center')
            ->assertSee('Lead Follow-Up Automation')
            ->assertSee('PSFM AI Operations')
            ->assertSee('Download Executive Report')
            ->assertSee('Executive Quick Actions')
            ->assertSee('One place to run the approved admin actions')
            ->assertSee('Protected admin actions')
            ->assertSee('Quick actions use existing protected admin routes')
            ->assertSee('Automation Goal Completion Audit')
            ->assertSee('Automation Goal Evidence Score')
            ->assertSee('Verified items')
            ->assertSee('External proof')
            ->assertSee('Requirement-by-requirement status')
            ->assertSee('Campaign Studio connected')
            ->assertSee('Chrome / Google direct access')
            ->assertSee('External Access Required')
            ->assertSee('External account actions, Google Business publishing, social publishing')
            ->assertSee('Goal Completion Proof Matrix')
            ->assertSee('Final proof control')
            ->assertSee('Chrome/manual proof required')
            ->assertSee('evidence strength')
            ->assertSee('This matrix is an internal completion gate')
            ->assertSee('does not log into Chrome, publish Google Business or social posts, create backlinks')
            ->assertSee('Final Automation Go / No-Go Gate')
            ->assertSee('NO-GO - proof still required')
            ->assertSee('Manual Proof Items')
            ->assertSee('This final gate is advisory only')
            ->assertSee('Remaining Completion Actions')
            ->assertSee('Ranked next steps required before management can treat the automation, Chrome, Google, publishing, and authority workflow as complete')
            ->assertSee('Finish proof first')
            ->assertSee('Open Next Step')
            ->assertSee('Completion actions are internal management tasks only')
            ->assertSee('Executive Automation Command Center')
            ->assertSee('Approval-first command view')
            ->assertSee('Daily Review Draft Blogs')
            ->assertSee('AI Admin Panel and CRM Follow-up')
            ->assertSee('does not auto-send CRM replies, publish blogs, create backlinks')
            ->assertSee('AI Admin Capability Matrix')
            ->assertSee('Active / review-only / external-access status')
            ->assertSee('Connection Verified')
            ->assertSee('Latest test passed')
            ->assertSee('CRM AI Lead Review')
            ->assertSee('SEO Daily Drafts')
            ->assertSee('Backlink Authority Review')
            ->assertSee('Chrome / Google Direct Access')
            ->assertSee('Overall AI Admin Readiness')
            ->assertSee('No external connector, public publishing, backlink, DNS, hosting, Google account, WhatsApp, or website change is triggered')
            ->assertSee('Executive AI Dashboard')
            ->assertSee('Today’s Priority Automation Actions')
            ->assertSee('Fast executive view for the next safe steps')
            ->assertSee('Action-first, approval-safe')
            ->assertDontSee('Open Action')
            ->assertSee('do not auto-send replies, publish Google Business or social posts, create backlinks')
            ->assertSee('Growth Automation Control Board')
            ->assertSee('Campaign Studio Connection')
            ->assertSee('Connection Verified')
            ->assertSee('verified readiness score')
            ->assertSee('Programmatic City + Service Pages')
            ->assertSee('Daily Generated Blog Drafts')
            ->assertSee('Auto Backlink Review')
            ->assertSee('Google Business and Social Posts')
            ->assertSee('AI Admin Panel Improvement')
            ->assertSee('Approval-first automation')
            ->assertSee('does not create backlinks, publish Google Business or social posts')
            ->assertSee('Chrome / Google Manual Publishing Checklist')
            ->assertSee('Confirm official Google account')
            ->assertSee('Match approved post packet')
            ->assertSee('Publish from the live platform only')
            ->assertSee('Record completion evidence')
            ->assertSee('Browser action required')
            ->assertSee('This checklist prepares manual execution only')
            ->assertSee('does not publish Google Business posts, send WhatsApp messages, connect accounts')
            ->assertSee('Chrome Direct Access Launchpad')
            ->assertSee('Chrome Direct Access Readiness Scorecard')
            ->assertSee('Official destinations')
            ->assertSee('Work orders')
            ->assertSee('Evidence logs')
            ->assertSee('Completed proof')
            ->assertSee('No Google edit, GTM publish, Search Console verification')
            ->assertSee('Official Google destinations, account checks, and proof requirements')
            ->assertSee('Google Analytics')
            ->assertSee('Google Tag Manager')
            ->assertSee('Google Search Console')
            ->assertSee('Automation Evidence Log')
            ->assertSee('Manual external access')
            ->assertSee('Launchpad links open official destinations only')
            ->assertSee('Chrome Direct Access Execution Runbook')
            ->assertSee('Step-by-step browser sequence for approved Google Business, Analytics, GTM, Search Console, social, backlink, and evidence tasks')
            ->assertSee('Confirm approved scope and work order')
            ->assertSee('Verify logged-in account and business context')
            ->assertSee('Record evidence and follow-up')
            ->assertSee('This runbook is a staff execution guide only')
            ->assertSee('Google Measurement and Profile Verification')
            ->assertSee('Keep accounts separate')
            ->assertSee('G-RK6LWFZMD1')
            ->assertSee('G-8QKVHKH1J5')
            ->assertSee('G-28K92FM3RZ')
            ->assertSee('Premium Support Facility Management Ltd Google Business Profile')
            ->assertSee('+966 12 696 9308')
            ->assertSee('شركة بريميوم سبورت فسيليتي منيجمنت المحدودة')
            ->assertSee('This board is for verification only')
            ->assertSee('Live Rollout Readiness Board')
            ->assertSee('Backup-first deployment gate for the pending Premium admin Automation Center package')
            ->assertSee('premium-chrome-direct-access-runbook-20260620-133820')
            ->assertSee('/home/dh_8hnbj2/premium-sa.com')
            ->assertSee('Backup and checksum gate')
            ->assertSee('Live verification URLs')
            ->assertSee('This rollout board is advisory and internal')
            ->assertSee('Chrome / Google Evidence Follow-up Board')
            ->assertSee('Management follow-ups from logged Google Business, Analytics, GTM, Search Console, and SEO evidence')
            ->assertSee('No Chrome or Google evidence has been logged yet')
            ->assertSee('This board turns evidence into management follow-up only')
            ->assertSee('Google Business / Social Manual Publishing Readiness')
            ->assertSee('Publishing Readiness Scorecard')
            ->assertSee('Manual Publishing Controls')
            ->assertSee('Google Business packet')
            ->assertSee('Approval packet status, CTA, proof requirement')
            ->assertSee('Manual publish only')
            ->assertSee('No publishing evidence recorded yet')
            ->assertSee('does not publish Google Business or social posts, send WhatsApp messages, create backlinks')
            ->assertSee('Google Business / Social Ready-to-Copy Post Packets')
            ->assertSee('Professional Facility Services in Jeddah')
            ->assertSee('Facility Management and Operational Support for Saudi Businesses')
            ->assertSee('شركة بريميوم سبورت فسيليتي مانجمنت المحدودة')
            ->assertSee('Copy only - no auto publish')
            ->assertSee('Management KPI Snapshot')
            ->assertSee('Executive scorecard')
            ->assertSee('CRM Contact Base')
            ->assertSee('No contact export or external sync from this KPI')
            ->assertSee('Daily AI Operations SOP')
            ->assertSee('Repeatable staff routine for CRM, daily drafts, Campaign Studio, programmatic pages, backlink review, Google/social proof, Chrome evidence, and weekly executive review')
            ->assertSee('Morning CRM and lead hygiene')
            ->assertSee('SEO draft and cron proof')
            ->assertSee('Campaign Studio review pack')
            ->assertSee('Programmatic city/service draft review')
            ->assertSee('Backlink and citation authority review')
            ->assertSee('Google Business and social publishing proof')
            ->assertSee('Chrome / Google account evidence')
            ->assertSee('Weekly executive evidence review')
            ->assertSee('SOP rows guide internal staff execution only')
            ->assertSee('AI Operations Daily Command Queue')
            ->assertSee('Human action queue')
            ->assertSee('Ranked actions for today across CRM, SEO drafts, evidence follow-ups, email delivery, and connector governance')
            ->assertSee('Record evidence against Client Response Load')
            ->assertSee('Command rows organize admin work only')
            ->assertSee('SEO Publishing Readiness Calendar')
            ->assertSee('Review-first schedule for generated drafts, queued topics, bilingual readiness, and approval notes')
            ->assertSee('No auto-publish')
            ->assertSee('Calendar rows are planning guidance only')
            ->assertSee('Daily Draft Cron Monitor')
            ->assertSee('Executive proof for automatic daily blog draft generation')
            ->assertSee('php artisan seo:generate-daily-blog')
            ->assertSee('Latest Protected Draft')
            ->assertSee('DreamHost cron requirement')
            ->assertSee('DreamHost Cron Setup Pack')
            ->assertSee('/home/dh_8hnbj2/premium-sa.com')
            ->assertSee('php artisan seo:generate-daily-blog --force')
            ->assertSee('Check this monitor within 30 hours')
            ->assertSee('This monitor is read-only')
            ->assertSee('Weekly Executive Action Brief')
            ->assertSee('Review-only operating brief')
            ->assertSee('Protect live client response discipline')
            ->assertSee('No DNS, SMTP, Vercel, GitHub, or public website change from this brief')
            ->assertSee('Approval Governance')
            ->assertSee('Connector Readiness')
            ->assertSee('Review-only visual summary')
            ->assertSee('Management Decision Center')
            ->assertSee('Approve or schedule AI governance items')
            ->assertSee('Decision cards organize management review only')
            ->assertSee('Admin Evidence Log / Action Notes')
            ->assertSee('Overdue Follow-ups')
            ->assertSee('Next 7 Days')
            ->assertSee('AI Evidence SLA Board')
            ->assertSee('Owner-focused review commitments for overdue evidence, SEO drafts, connector approvals, and operational proof')
            ->assertSee('Review commitment board')
            ->assertSee('Clear SEO draft review evidence')
            ->assertSee('SLA rows are internal commitments only')
            ->assertSee('Manual Completion Proof Assistant')
            ->assertSee('Ready-to-use proof templates for Chrome, Google Business, Analytics, GTM, Search Console, social publishing, backlinks, and Campaign Studio review')
            ->assertSee('Google Business Profile Check')
            ->assertSee('Google Analytics Three-Site Measurement Check')
            ->assertSee('Google Tag Manager Clean Preview Check')
            ->assertSee('Premium GTM Repair Workspace Proof')
            ->assertSee('PSFM Premium Measurement Cleanup - 2026-06-20')
            ->assertSee('PSFM Premium GA4 clean measurement repair - 2026-06-20')
            ->assertSee('Search Console Ownership and Sitemap Check')
            ->assertSee('Backlink / Citation Manual Approval Proof')
            ->assertSee('Use in Evidence Form')
            ->assertSee('These templates standardize management evidence only')
            ->assertSee('Evidence logging requires Automation Center manage access')
            ->assertSee('AI Operations Risk Register')
            ->assertSee('Lead response delay')
            ->assertSee('Connector data governance')
            ->assertSee('Review-only risk control')
            ->assertSee('Management Recommendation Queue')
            ->assertSee('Protect high-intent client response first')
            ->assertSee('Prepare connector rollout brief before any integration')
            ->assertSee('Human approval first')
            ->assertSee('AI Asset Pipeline')
            ->assertSee('AI Assistant Action Queue')
            ->assertSee('Respond to priority client follow-ups')
            ->assertSee('Prepare smart connector rollout brief')
            ->assertSee('does not auto-send replies')
            ->assertSee('90-Day AI Automation Roadmap')
            ->assertSee('Stabilize CRM response and AI review discipline')
            ->assertSee('Prepare connector field mapping before external sync')
            ->assertSee('This roadmap is advisory')
            ->assertSee('AI Operations Playbook')
            ->assertSee('Sales Lead Qualification Prompt')
            ->assertSee('Connector Rollout Brief Prompt')
            ->assertSee('Copy Prompt')
            ->assertSee('Draft guidance only')
            ->assertSee('AI Approval Register')
            ->assertSee('Direct CRM AI lead review')
            ->assertSee('Sales prospecting connectors')
            ->assertSee('Hold - separate approval required')
            ->assertSee('No auto-sync')
            ->assertSee('AI Approval History')
            ->assertSee('Audit trail')
            ->assertDontSee('Save Decision')
            ->assertSee('AI Recommended Automation Roadmap')
            ->assertSee('Auto Backlink Review Queue')
            ->assertSee('Backlink Authority Scorecard')
            ->assertSee('Authority Readiness')
            ->assertSee('Approval items')
            ->assertSee('Backlink / Citation Approval Checklist')
            ->assertSee('Score / Risk')
            ->assertSee('86/100')
            ->assertSee('Proof:')
            ->assertSee('Reject if:')
            ->assertSee('Source relevance and legitimacy')
            ->assertSee('NAP and profile consistency')
            ->assertSee('Anchor and wording safety')
            ->assertSee('Outreach and submission control')
            ->assertSee('Reject paid link schemes, link farms, spam directories')
            ->assertSee('Checklist is review-only')
            ->assertSee('Backlink Outreach Approval Checklist')
            ->assertSee('Prospect legitimacy proof')
            ->assertSee('NAP and claim consistency')
            ->assertSee('Anchor and destination safety')
            ->assertSee('Human outreach control')
            ->assertSee('No automated submissions, scraped contact campaigns')
            ->assertSee('Smart Connector Rollout Planner')
            ->assertSee('Connector Rollout Work Order Builder')
            ->assertSee('Approval-ready work orders for sales intelligence, CRM, reporting, task governance, AI, HR, DNS, and hosting tools')
            ->assertSee('Apollo, Demandbase, Actively rollout work order')
            ->assertSee('Work orders prepare approvals only')
            ->assertSee('Connector Priority Matrix')
            ->assertSee('Connector Readiness Checklist')
            ->assertSee('Planning-only checklist')
            ->assertSee('Confirm business purpose and expected outcome')
            ->assertSee('Connector Approval Evidence Templates')
            ->assertSee('Evidence required before connection')
            ->assertSee('Approved business case and success metric')
            ->assertSee('Field mapping with retention limit')
            ->assertSee('Template only; no connector login, API key, webhook, data sync, outreach, DNS, or deployment action is triggered')
            ->assertSee('Impact, effort, risk, and decision guidance')
            ->assertSee('Prioritize after target account criteria approval')
            ->assertSee('Approved target account criteria')
            ->assertSee('Define target account criteria')
            ->assertSee('Keep human approval mandatory')
            ->assertSee('BrightHire')
            ->assertSee('OpenAI Developers')
            ->assertSee('Automation Safety Rules');
    }

    public function test_automation_center_executive_report_downloads_for_authorized_admin(): void
    {
        config(['campaign_studio.api_key' => 'test-key']);
        SeoGenerationLog::create([
            'action' => 'campaign_studio_connection_test',
            'status' => 'passed',
            'message' => 'Campaign Studio OpenAI connection verified for PSFM admin.',
        ]);

        $response = $this
            ->actingAs($this->admin(['automation_center.view']), 'admin')
            ->get(route('backend_Automation_Center_Report_View'));
        $content = $response->streamedContent();

        $response
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('PSFM AI Operations Executive Report', $content);
        $this->assertStringContainsString('Today’s Priority Automation Actions', $content);
        $this->assertStringContainsString('Automation Goal Evidence Score', $content);
        $this->assertStringContainsString('Automation Goal Completion Audit', $content);
        $this->assertStringContainsString('Executive Automation Command Center', $content);
        $this->assertStringContainsString('Daily Review Draft Blogs', $content);
        $this->assertStringContainsString('AI Admin Panel and CRM Follow-up', $content);
        $this->assertStringContainsString('does not auto-send CRM replies, publish blogs, create backlinks', $content);
        $this->assertStringContainsString('Proof:', $content);
        $this->assertStringContainsString('Executive AI Dashboard', $content);
        $this->assertStringContainsString('Growth Automation Control Board', $content);
        $this->assertStringContainsString('Campaign Studio Connection', $content);
        $this->assertStringContainsString('Programmatic City + Service Pages', $content);
        $this->assertStringContainsString('Daily Generated Blog Drafts', $content);
        $this->assertStringContainsString('Auto Backlink Review', $content);
        $this->assertStringContainsString('Backlink Authority Scorecard', $content);
        $this->assertStringContainsString('86/100', $content);
        $this->assertStringContainsString('Directory URL, publisher legitimacy', $content);
        $this->assertStringContainsString('Reject if', $content);
        $this->assertStringContainsString('Backlink Outreach Approval Checklist', $content);
        $this->assertStringContainsString('Prospect legitimacy proof', $content);
        $this->assertStringContainsString('NAP and claim consistency', $content);
        $this->assertStringContainsString('Anchor and destination safety', $content);
        $this->assertStringContainsString('Human outreach control', $content);
        $this->assertStringContainsString('No automated submissions, scraped contact campaigns', $content);
        $this->assertStringContainsString('Google Business and Social Posts', $content);
        $this->assertStringContainsString('AI Admin Panel Improvement', $content);
        $this->assertStringContainsString('No automatic backlinks, paid link schemes, fake profiles', $content);
        $this->assertStringContainsString('AI Admin Capability Matrix', $content);
        $this->assertStringContainsString('AI Lead Response SOP Board', $content);
        $this->assertStringContainsString('Same-day CRM response workflow', $content);
        $this->assertStringContainsString('Lead Triage', $content);
        $this->assertStringContainsString('Reply Draft Approval', $content);
        $this->assertStringContainsString('Operations Scope Review', $content);
        $this->assertStringContainsString('Notification Health Check', $content);
        $this->assertStringContainsString('No AI reply is sent automatically by the admin panel', $content);
        $this->assertStringContainsString('does not send WhatsApp/email replies, delete leads', $content);
        $this->assertStringContainsString('Connection Verified', $content);
        $this->assertStringContainsString('Latest test passed', $content);
        $this->assertStringContainsString('CRM AI Lead Review', $content);
        $this->assertStringContainsString('Backlink Authority Review', $content);
        $this->assertStringContainsString('Chrome / Google Direct Access', $content);
        $this->assertStringContainsString('This admin panel coordinates controlled work only', $content);
        $this->assertStringContainsString('Final Automation Go / No-Go Gate', $content);
        $this->assertStringContainsString('NO-GO - proof still required', $content);
        $this->assertStringContainsString('Manual proof items', $content);
        $this->assertStringContainsString('This final gate is advisory only', $content);
        $this->assertStringContainsString('Do not mark full automation goal complete until all blockers are externally proven', $content);
        $this->assertStringContainsString('Chrome / Google Manual Publishing Checklist', $content);
        $this->assertStringContainsString('Confirm official Google account', $content);
        $this->assertStringContainsString('Match approved post packet', $content);
        $this->assertStringContainsString('Publish from the live platform only', $content);
        $this->assertStringContainsString('Record completion evidence', $content);
        $this->assertStringContainsString('Laravel does not publish posts, connect accounts, send WhatsApp messages', $content);
        $this->assertStringContainsString('Chrome Direct Access Launchpad', $content);
        $this->assertStringContainsString('Chrome Direct Access Readiness Scorecard', $content);
        $this->assertStringContainsString('No Google edit, GTM publish, Search Console verification', $content);
        $this->assertStringContainsString('Google Analytics', $content);
        $this->assertStringContainsString('Google Tag Manager', $content);
        $this->assertStringContainsString('Google Search Console', $content);
        $this->assertStringContainsString('Do not publish GTM, install snippets, or enable duplicate GA4 pageviews', $content);
        $this->assertStringContainsString('Google Business / Social Manual Publishing Readiness', $content);
        $this->assertStringContainsString('Google/Social Publishing Readiness Scorecard', $content);
        $this->assertStringContainsString('Google Business Profile', $content);
        $this->assertStringContainsString('Google Business / Social Ready-to-Copy Post Packets', $content);
        $this->assertStringContainsString('Professional Facility Services in Jeddah', $content);
        $this->assertStringContainsString('Facility Management and Operational Support for Saudi Businesses', $content);
        $this->assertStringContainsString('شركة بريميوم سبورت فسيليتي مانجمنت المحدودة', $content);
        $this->assertStringContainsString('Google Business and Social Manual Launch Pack', $content);
        $this->assertStringContainsString('Paste fields, browser steps, stop conditions, and proof requirements', $content);
        $this->assertStringContainsString('Confirm the profile remains verified and no duplicate-profile, ownership, suspension, or verification-reset warning is visible', $content);
        $this->assertStringContainsString('Wrong Google account or wrong business profile appears', $content);
        $this->assertStringContainsString('Manual publish only. Laravel does not publish Google posts', $content);
        $this->assertStringContainsString('Evidence must be recorded in the Decision Evidence Log', $content);
        $this->assertStringContainsString('Manual publishing only. No Google Business post, social post, WhatsApp message, backlink', $content);
        $this->assertStringContainsString('Management KPI Snapshot', $content);
        $this->assertStringContainsString('CRM Contact Base', $content);
        $this->assertStringContainsString('No contact export or external sync from this KPI', $content);
        $this->assertStringContainsString('AI Operations Daily Command Queue', $content);
        $this->assertStringContainsString('Record evidence against Client Response Load', $content);
        $this->assertStringContainsString('Review-only action; no automation is triggered', $content);
        $this->assertStringContainsString('SEO Publishing Readiness Calendar', $content);
        $this->assertStringContainsString('No topic is published or indexed from this calendar', $content);
        $this->assertStringContainsString('Daily Draft Cron Monitor', $content);
        $this->assertStringContainsString('DreamHost cron requirement', $content);
        $this->assertStringContainsString('Draft automation creates review-first content only', $content);
        $this->assertStringContainsString('Daily Draft Cron Setup Pack', $content);
        $this->assertStringContainsString('cd /home/dh_8hnbj2/premium-sa.com && php artisan schedule:run', $content);
        $this->assertStringContainsString('php artisan seo:generate-daily-blog --force', $content);
        $this->assertStringContainsString('Weekly Executive Action Brief', $content);
        $this->assertStringContainsString('Protect live client response discipline', $content);
        $this->assertStringContainsString('No DNS, SMTP, Vercel, GitHub, or public website change from this brief', $content);
        $this->assertStringContainsString('Approval Governance', $content);
        $this->assertStringContainsString('Connector Readiness', $content);
        $this->assertStringContainsString('Management Decision Center', $content);
        $this->assertStringContainsString('Approve or schedule AI governance items', $content);
        $this->assertStringContainsString('Decision Evidence Log', $content);
        $this->assertStringContainsString('Evidence Follow-up Summary', $content);
        $this->assertStringContainsString('Overdue Follow-ups', $content);
        $this->assertStringContainsString('AI Evidence SLA Board', $content);
        $this->assertStringContainsString('Clear SEO draft review evidence', $content);
        $this->assertStringContainsString('No slug, canonical, sitemap, redirect, index, or publish-status change from the SLA board', $content);
        $this->assertStringContainsString('AI Operations Risk Register', $content);
        $this->assertStringContainsString('Lead response delay', $content);
        $this->assertStringContainsString('Connector data governance', $content);
        $this->assertStringContainsString('Management Recommendation Queue', $content);
        $this->assertStringContainsString('Protect high-intent client response first', $content);
        $this->assertStringContainsString('Prepare connector rollout brief before any integration', $content);
        $this->assertStringContainsString('AI Assistant Action Queue', $content);
        $this->assertStringContainsString('90-Day AI Automation Roadmap', $content);
        $this->assertStringContainsString('Stabilize CRM response and AI review discipline', $content);
        $this->assertStringContainsString('Prepare connector field mapping before external sync', $content);
        $this->assertStringContainsString('AI Operations Playbook', $content);
        $this->assertStringContainsString('Sales Lead Qualification Prompt', $content);
        $this->assertStringContainsString('Connector Rollout Brief Prompt', $content);
        $this->assertStringContainsString('AI Approval Register', $content);
        $this->assertStringContainsString('Direct CRM AI lead review', $content);
        $this->assertStringContainsString('Sales prospecting connectors', $content);
        $this->assertStringContainsString('AI Approval History', $content);
        $this->assertStringContainsString('Smart Connector Recommendations', $content);
        $this->assertStringContainsString('Connector Rollout Work Order Builder', $content);
        $this->assertStringContainsString('Apollo, Demandbase, Actively rollout work order', $content);
        $this->assertStringContainsString('Work order only; no connector login, API key, OAuth, webhook, export, outreach, DNS, Vercel, GitHub, or deployment action is triggered', $content);
        $this->assertStringContainsString('Connector Priority Matrix', $content);
        $this->assertStringContainsString('Connector Readiness Checklist', $content);
        $this->assertStringContainsString('Confirm business purpose and expected outcome', $content);
        $this->assertStringContainsString('Connector Approval Evidence Template', $content);
        $this->assertStringContainsString('Approved business case and success metric', $content);
        $this->assertStringContainsString('Field mapping with retention limit', $content);
        $this->assertStringContainsString('Template only; no connector login, API key, webhook, data sync, outreach, DNS, or deployment action is triggered', $content);
        $this->assertStringContainsString('Prioritize after target account criteria approval', $content);
        $this->assertStringContainsString('Approved target account criteria', $content);
        $this->assertStringContainsString('Checklist: Define target account criteria', $content);
        $this->assertStringContainsString('Keep human approval mandatory', $content);
        $this->assertStringContainsString('OpenAI Developers', $content);
        $this->assertStringContainsString('Automation Safety Rules', $content);
        $this->assertStringContainsString('Backlink / Citation Approval Checklist', $content);
        $this->assertStringContainsString('Source relevance and legitimacy', $content);
        $this->assertStringContainsString('NAP and profile consistency', $content);
        $this->assertStringContainsString('Anchor and wording safety', $content);
        $this->assertStringContainsString('Outreach and submission control', $content);
        $this->assertStringContainsString('Reject paid link schemes, link farms, spam directories', $content);
        $this->assertStringContainsString('No automated submissions, scraped contact outreach, mass emails', $content);

        $this->assertSame('automation_center.view', AdminPermissions::routePermission('backend_Automation_Center_Report_View'));
    }

    public function test_automation_center_manager_can_update_ai_approval_register(): void
    {
        $this->assertTrue(Schema::hasTable('ai_approval_items'));
        AiApprovalHistory::where('item_key', 'sales-prospecting-connectors')->delete();
        AiApprovalItem::where('key', 'sales-prospecting-connectors')->update([
            'status' => 'Planning only',
            'tone' => 'secondary',
            'scheduled_for' => null,
            'management_note' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ]);

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Save Decision')
            ->assertSee('Save Evidence Note');

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->post(route('backend_Automation_Center_Approval_Update', 'sales-prospecting-connectors'), [
                'status' => 'Scheduled',
                'scheduled_for' => '2026-07-01',
                'management_note' => 'Prepare approved account list first.',
            ])
            ->assertRedirect(route('backend_Automation_Center_Index'))
            ->assertSessionHas('success_message');

        $item = AiApprovalItem::where('key', 'sales-prospecting-connectors')->firstOrFail();

        $this->assertSame('Scheduled', $item->status);
        $this->assertSame('primary', $item->tone);
        $this->assertSame('Prepare approved account list first.', $item->management_note);
        $this->assertSame('2026-07-01', $item->scheduled_for?->format('Y-m-d'));

        $history = AiApprovalHistory::where('item_key', 'sales-prospecting-connectors')->latest('id')->firstOrFail();

        $this->assertSame('Planning only', $history->previous_status);
        $this->assertSame('Scheduled', $history->new_status);
        $this->assertSame('Prepare approved account list first.', $history->management_note);
        $this->assertSame('2026-07-01', $history->scheduled_for?->format('Y-m-d'));

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('AI Approval History')
            ->assertSee('Planning only')
            ->assertSee('Scheduled')
            ->assertSee('Prepare approved account list first.');
    }

    public function test_automation_center_manager_can_generate_backlink_prospect_review_items(): void
    {
        $this->assertTrue(Schema::hasTable('ai_approval_items'));
        AiApprovalHistory::where('item_key', 'like', 'backlink-prospect-%')->delete();
        AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->delete();

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Generate Review Prospects')
            ->assertSee('Prospect generation creates internal approval-register records only');

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->post(route('backend_Automation_Center_Backlink_Prospects_Generate'))
            ->assertRedirect(route('backend_Automation_Center_Index'))
            ->assertSessionHas('success_message');

        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'backlink-prospect-saudi-business-directories',
            'status' => 'Pending management approval',
            'permission' => 'seo_automation.view',
        ]);
        $managementNote = AiApprovalItem::where('key', 'backlink-prospect-saudi-business-directories')
            ->firstOrFail()
            ->management_note;

        $this->assertStringContainsString('Authority score: 86/100', $managementNote);
        $this->assertStringContainsString('Proof required:', $managementNote);
        $this->assertSame(4, AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->count());
        $this->assertSame(4, AiApprovalHistory::where('item_key', 'like', 'backlink-prospect-%')->count());
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Backlink_Prospects_Generate'));

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Saudi business directories prospect review')
            ->assertSee('No automatic backlinks, submissions, outreach, paid-link claims');
    }

    public function test_automation_center_manager_can_prepare_social_post_approval_packet(): void
    {
        $this->assertTrue(Schema::hasTable('ai_approval_items'));
        AiApprovalHistory::where('item_key', 'like', 'social-post-approval-%')->delete();
        AiApprovalItem::where('key', 'like', 'social-post-approval-%')->delete();

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Prepare Post Approval Packet');

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->post(route('backend_Automation_Center_Social_Posts_Approval_Packet'))
            ->assertRedirect(route('backend_Automation_Center_Index'))
            ->assertSessionHas('success_message');

        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'social-post-approval-google-business-profile',
            'status' => 'Pending management approval',
            'permission' => 'campaign_studio.view',
        ]);
        $this->assertSame(4, AiApprovalItem::where('key', 'like', 'social-post-approval-%')->count());
        $this->assertSame(4, AiApprovalHistory::where('item_key', 'like', 'social-post-approval-%')->count());
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Social_Posts_Approval_Packet'));

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Google Business Profile post approval packet')
            ->assertSee('Google Business / Social Manual Publishing Readiness')
            ->assertSee('Pending management approval')
            ->assertSee('Approved post text, selected image, service scope confirmation')
            ->assertSee('No Google Business post, social post, message, review, rating, location change');
    }

    public function test_automation_center_builds_google_business_social_manual_launch_pack(): void
    {
        $controller = app(\App\Http\Controllers\Backend\AutomationCenterController::class);

        $contentPacketsMethod = new \ReflectionMethod($controller, 'socialPublishingContentPackets');
        $contentPacketsMethod->setAccessible(true);
        $contentPackets = $contentPacketsMethod->invoke($controller);

        $launchPackMethod = new \ReflectionMethod($controller, 'socialPublishingManualLaunchPack');
        $launchPackMethod->setAccessible(true);
        $launchPack = $launchPackMethod->invoke($controller, $contentPackets);

        $this->assertCount(4, $launchPack);

        $googleBusinessPack = collect($launchPack)->firstWhere('platform', 'Google Business Profile');

        $this->assertNotNull($googleBusinessPack);
        $this->assertSame('Critical', $googleBusinessPack['priority']);
        $this->assertStringContainsString('verified Premium Support Facility Management Ltd profile', $googleBusinessPack['account_check']);
        $this->assertContains('CTA: Call now', $googleBusinessPack['paste_fields']);
        $this->assertStringContainsString('duplicate-profile, ownership, suspension, or verification-reset warning', implode(' ', $googleBusinessPack['manual_steps']));
        $this->assertStringContainsString('Wrong Google account or wrong business profile appears', implode(' ', $googleBusinessPack['stop_if']));
        $this->assertStringContainsString('Laravel does not publish Google posts', $googleBusinessPack['guardrail']);

        $whatsappPack = collect($launchPack)->firstWhere('platform', 'WhatsApp Campaign Message');
        $this->assertStringContainsString('No auto-send, bulk spam, scraped list', $whatsappPack['guardrail']);
    }

    public function test_automation_center_builds_ai_lead_response_sop_board(): void
    {
        $controller = app(\App\Http\Controllers\Backend\AutomationCenterController::class);
        $method = new \ReflectionMethod($controller, 'aiLeadResponseSop');
        $method->setAccessible(true);

        $sop = $method->invoke($controller, 3, 1, 12);

        $this->assertCount(4, $sop);

        $leadTriage = collect($sop)->firstWhere('stage', 'Lead Triage');
        $this->assertSame('High', $leadTriage['priority']);
        $this->assertStringContainsString('3 open follow-up signal(s); 12 contact record(s)', $leadTriage['signal']);
        $this->assertStringContainsString('AI summary, intent, language, urgency', $leadTriage['ai_assist']);
        $this->assertStringContainsString('genuine potential client', $leadTriage['human_check']);
        $this->assertStringContainsString('Do not auto-delete uncertain leads or auto-send replies', $leadTriage['guardrail']);

        $replyApproval = collect($sop)->firstWhere('stage', 'Reply Draft Approval');
        $this->assertStringContainsString('No AI reply is sent automatically', $replyApproval['guardrail']);

        $notificationHealth = collect($sop)->firstWhere('stage', 'Notification Health Check');
        $this->assertSame('High', $notificationHealth['priority']);
        $this->assertStringContainsString('1 email notification failure', $notificationHealth['signal']);
        $this->assertSame('backend_Email_Failures_Index', $notificationHealth['route']);
    }

    public function test_automation_center_final_go_no_go_gate_requires_external_proof(): void
    {
        $controller = app(\App\Http\Controllers\Backend\AutomationCenterController::class);
        $method = new \ReflectionMethod($controller, 'finalAutomationGoNoGoGate');
        $method->setAccessible(true);

        $gate = $method->invoke($controller, [
            [
                'requirement' => 'Campaign Studio connected',
                'completion_state' => 'Internally Verified',
                'evidence_strength' => 100,
                'external_dependency' => 'No external publishing.',
                'next_proof_action' => 'Keep proof current.',
            ],
            [
                'requirement' => 'Chrome / Google direct access',
                'completion_state' => 'Chrome / Manual Proof Required',
                'evidence_strength' => 55,
                'external_dependency' => 'Logged-in Chrome account and Google proof required.',
                'next_proof_action' => 'Open Chrome and record proof.',
            ],
        ], [
            [
                'action' => 'Open Chrome and record proof.',
            ],
        ], [
            'score' => 78,
        ]);

        $this->assertSame('NO-GO - proof still required', $gate['decision']);
        $this->assertSame('danger', $gate['tone']);
        $this->assertSame(1, $gate['verified_count']);
        $this->assertSame(1, $gate['blocked_count']);
        $this->assertSame(1, $gate['manual_proof_count']);
        $this->assertSame(55, $gate['lowest_evidence_strength']);
        $this->assertStringContainsString('not final-complete yet', $gate['summary']);
        $this->assertStringContainsString('does not log into Chrome', $gate['guardrail']);
        $this->assertSame('Chrome / Google direct access', $gate['top_blockers'][0]['requirement']);
    }

    public function test_automation_center_manager_can_prepare_chrome_google_work_orders(): void
    {
        $this->assertTrue(Schema::hasTable('ai_approval_items'));
        AiApprovalHistory::where('item_key', 'like', 'chrome-google-work-order-%')->delete();
        AiApprovalItem::where('key', 'like', 'chrome-google-work-order-%')->delete();

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Prepare Chrome / Google Work Orders');

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->post(route('backend_Automation_Center_Chrome_Google_Work_Orders'))
            ->assertRedirect(route('backend_Automation_Center_Index'))
            ->assertSessionHas('success_message');

        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'chrome-google-work-order-google-business-profile',
            'status' => 'Pending management approval',
            'permission' => 'automation_center.view',
        ]);
        $this->assertSame(6, AiApprovalItem::where('key', 'like', 'chrome-google-work-order-%')->count());
        $this->assertSame(6, AiApprovalHistory::where('item_key', 'like', 'chrome-google-work-order-%')->count());
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Chrome_Google_Work_Orders'));
        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'chrome-google-work-order-premium-gtm-repair-workspace',
            'status' => 'Pending management approval',
            'owner' => 'Marketing / IT',
        ]);

        $note = AiApprovalItem::where('key', 'chrome-google-work-order-google-business-profile')
            ->firstOrFail()
            ->management_note;

        $this->assertStringContainsString('https://business.google.com/locations', $note);
        $this->assertStringContainsString('Proof required:', $note);

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Google Business Profile direct access work order')
            ->assertSee('chrome-google-work-order-google-business-profile')
            ->assertSee('Pending management approval')
            ->assertSee('Work order:')
            ->assertSee('Last evidence:')
            ->assertSee('No Chrome/Google evidence recorded yet.')
            ->assertSee('Chrome / Google Work Orders - Chrome / Google: Google Business Profile')
            ->assertSee('Chrome / Google Work Orders - Chrome / Google: Google Analytics')
            ->assertSee('Chrome / Google Work Orders - Chrome / Google: Premium GTM Repair Workspace')
            ->assertSee('Premium GTM Repair Workspace direct access work order')
            ->assertSee('PSFM Premium Measurement Cleanup - 2026-06-20')
            ->assertSee('PSFM Premium GA4 clean measurement repair - 2026-06-20')
            ->assertSee('Do not publish the default workspace')
            ->assertSee('Laravel only creates this internal work order');
    }

    public function test_automation_center_manager_can_prepare_completion_work_pack(): void
    {
        $this->assertTrue(Schema::hasTable('ai_approval_items'));
        AiApprovalHistory::where('item_key', 'like', 'backlink-prospect-%')->delete();
        AiApprovalHistory::where('item_key', 'like', 'social-post-approval-%')->delete();
        AiApprovalHistory::where('item_key', 'like', 'chrome-google-work-order-%')->delete();
        AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->delete();
        AiApprovalItem::where('key', 'like', 'social-post-approval-%')->delete();
        AiApprovalItem::where('key', 'like', 'chrome-google-work-order-%')->delete();

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage', 'campaign_studio.manage', 'seo_automation.generate']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Executive Quick Actions')
            ->assertSee('Test Campaign Studio Connection')
            ->assertSee('Generate Review Draft Now')
            ->assertSee('Generate Programmatic Drafts')
            ->assertSee('Prepare Completion Work Pack')
            ->assertSee('backlinks, Google/social approval packets, and Chrome/Google work orders');

        AiApprovalHistory::where('item_key', 'like', 'backlink-prospect-%')->delete();
        AiApprovalHistory::where('item_key', 'like', 'social-post-approval-%')->delete();
        AiApprovalHistory::where('item_key', 'like', 'chrome-google-work-order-%')->delete();

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->post(route('backend_Automation_Center_Completion_Work_Pack'))
            ->assertRedirect(route('backend_Automation_Center_Index'))
            ->assertSessionHas('success_message');

        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'backlink-prospect-saudi-business-directories',
            'status' => 'Pending management approval',
            'permission' => 'seo_automation.view',
        ]);
        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'social-post-approval-google-business-profile',
            'status' => 'Pending management approval',
            'permission' => 'campaign_studio.view',
        ]);
        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'chrome-google-work-order-google-business-profile',
            'status' => 'Pending management approval',
            'permission' => 'automation_center.view',
        ]);
        $this->assertDatabaseHas('ai_approval_items', [
            'key' => 'chrome-google-work-order-premium-gtm-repair-workspace',
            'status' => 'Pending management approval',
            'permission' => 'automation_center.view',
        ]);

        $this->assertSame(4, AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->count());
        $this->assertSame(4, AiApprovalItem::where('key', 'like', 'social-post-approval-%')->count());
        $this->assertSame(6, AiApprovalItem::where('key', 'like', 'chrome-google-work-order-%')->count());
        $workPackHistory = AiApprovalHistory::where(function ($query): void {
            $query
                ->where('item_key', 'like', 'backlink-prospect-%')
                ->orWhere('item_key', 'like', 'social-post-approval-%')
                ->orWhere('item_key', 'like', 'chrome-google-work-order-%');
        });

        $this->assertSame(14, (clone $workPackHistory)->distinct('item_key')->count('item_key'));
        $this->assertGreaterThanOrEqual(14, $workPackHistory->count());
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Completion_Work_Pack'));

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Saudi business directories prospect review')
            ->assertSee('Google Business Profile post approval packet')
            ->assertSee('Google Business Profile direct access work order')
            ->assertSee('Premium GTM Repair Workspace direct access work order')
            ->assertSee('GA4 Configuration Tag, GA4 Page View Tag, and Google Tag AW-17828843583')
            ->assertSee('No automatic backlinks, submissions, outreach, paid-link claims')
            ->assertSee('No Google Business post, social post, message, review, rating, location change');
    }

    public function test_automation_center_superadmin_sees_daily_scheduler_quick_actions(): void
    {
        $this
            ->actingAs(new Admin([
                'id' => 2002,
                'type' => 'superadmin',
                'permissions' => [
                    'automation_center.view',
                    'automation_center.manage',
                    'seo_automation.view',
                    'seo_automation.manage',
                    'seo_automation.generate',
                    'campaign_studio.manage',
                ],
            ]), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Executive Quick Actions')
            ->assertSee('Enable Review-First Daily Drafts')
            ->assertSee('Record Daily Draft Cron Proof')
            ->assertSee('Auto-publish will remain off')
            ->assertSee('This will not generate a draft, publish content, rebuild sitemap, create backlinks, or change public routes');

        $this->assertSame('seo_automation.manage', AdminPermissions::routePermission('backend_Seo_Automation_Enable_Daily_Drafts'));
        $this->assertSame('seo_automation.manage', AdminPermissions::routePermission('backend_Seo_Automation_Daily_Draft_Cron_Proof_Check'));
    }

    public function test_daily_draft_cron_monitor_reports_latest_protected_draft(): void
    {
        Blog::where('slug', 'protected-daily-proof-draft')->delete();
        SeoGenerationLog::where('message', 'like', 'Generated English draft blog: Protected Daily Proof Draft%')->delete();

        Blog::create([
            'title' => 'Protected Daily Proof Draft',
            'slug' => 'protected-daily-proof-draft',
            'status' => 0,
            'meta_robots' => 'noindex,follow',
            'is_generated_draft' => true,
        ]);

        SeoGenerationLog::create([
            'action' => 'generate_daily_blog',
            'status' => 'generated',
            'message' => 'Generated English draft blog: Protected Daily Proof Draft',
        ]);

        $settings = new SeoAutomationSetting([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => false,
            'default_generation_time' => '07:00',
        ]);

        $method = new ReflectionMethod(AutomationCenterController::class, 'dailyDraftCronMonitor');
        $method->setAccessible(true);

        $monitor = $method->invoke(new AutomationCenterController(), $settings);

        $this->assertSame('Protected Daily Proof Draft', $monitor['latest_draft']['title']);
        $this->assertSame('Unpublished review draft', $monitor['latest_draft']['status']);
        $this->assertSame('noindex,follow', $monitor['latest_draft']['meta_robots']);
        $this->assertTrue($monitor['latest_draft']['protected']);
        $this->assertSame('Protected', collect($monitor['checks'])->firstWhere('label', 'Latest draft safety')['status']);
    }

    public function test_automation_center_manager_can_store_decision_evidence(): void
    {
        $this->assertTrue(Schema::hasTable('ai_decision_evidence'));
        AiDecisionEvidence::where('decision_key', 'seo-draft-review')->delete();

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->post(route('backend_Automation_Center_Evidence_Store'), [
                'decision_key' => 'seo-draft-review',
                'decision_title' => 'Review SEO draft and safe optimization queue',
                'status' => 'Scheduled',
                'owner' => 'SEO / Marketing',
                'follow_up_date' => '2026-07-05',
                'evidence_note' => 'Management reviewed the SEO draft backlog and requested one controlled draft review.',
                'next_step' => 'Check English safe fields before publish approval.',
            ])
            ->assertRedirect(route('backend_Automation_Center_Index'))
            ->assertSessionHas('success_message');

        $evidence = AiDecisionEvidence::where('decision_key', 'seo-draft-review')->latest('id')->firstOrFail();

        $this->assertSame('Review SEO draft and safe optimization queue', $evidence->decision_title);
        $this->assertSame('Scheduled', $evidence->status);
        $this->assertSame('SEO / Marketing', $evidence->owner);
        $this->assertSame('2026-07-05', $evidence->follow_up_date?->format('Y-m-d'));
        $this->assertSame('Check English safe fields before publish approval.', $evidence->next_step);

        $this
            ->actingAs($this->admin(['automation_center.view', 'automation_center.manage']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Admin Evidence Log / Action Notes')
            ->assertSee('Management Decisions - Review SEO draft and safe optimization queue')
            ->assertSee('Chrome / Google Work Orders - Chrome / Google: Google Business Profile')
            ->assertSee('Google Business / Social Publishing - Manual Publishing: Google Business Profile')
            ->assertSee('Use this to record proof for management decisions, Chrome/Google account checks, Google Business posts, social posts, or approval evidence')
            ->assertSee('Management reviewed the SEO draft backlog')
            ->assertSee('Check English safe fields before publish approval.');
    }

    public function test_automation_center_reflects_chrome_google_evidence_in_goal_audit(): void
    {
        $this->assertTrue(Schema::hasTable('ai_decision_evidence'));
        AiDecisionEvidence::where('decision_key', 'like', 'chrome-google-work-order-%')->delete();

        AiDecisionEvidence::create([
            'decision_key' => 'chrome-google-work-order-google-search-console',
            'decision_title' => 'Chrome / Google: Google Search Console',
            'status' => 'In Review',
            'owner' => 'SEO / Admin',
            'follow_up_date' => '2026-07-05',
            'evidence_note' => 'Read-only Chrome evidence confirms Search Console access for the three PSFM URL-prefix properties.',
            'next_step' => 'Review sitemap and security evidence per property.',
        ]);

        $this
            ->actingAs($this->admin(['automation_center.view']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Chrome / Google direct access')
            ->assertSee('Evidence Logged')
            ->assertSee('1 Chrome/Google evidence note(s) logged')
            ->assertSee('Read-only Chrome evidence confirms Search Console access')
            ->assertSee('Chrome / Google Evidence Follow-up Board')
            ->assertSee('Chrome / Google: Google Search Console')
            ->assertSee('Review sitemap and security evidence per property')
            ->assertSee('Use the logged evidence to resolve follow-ups');
    }

    public function test_automation_center_shows_search_console_follow_up_evidence_board(): void
    {
        $this->assertTrue(Schema::hasTable('ai_decision_evidence'));
        AiDecisionEvidence::whereIn('decision_key', [
            'seo-psfm-sa-search-console-follow-up',
            'seo-psfmbd-search-console-follow-up',
        ])->delete();

        AiDecisionEvidence::create([
            'decision_key' => 'seo-psfm-sa-search-console-follow-up',
            'decision_title' => 'PSFM-SA Search Console SEO Follow-up',
            'status' => 'In Review',
            'owner' => 'SEO / Marketing',
            'follow_up_date' => '2026-07-06',
            'evidence_note' => 'Search Console recommendation references https://www.psfm-sa.com/khamis-mushait-services with fewer impressions.',
            'next_step' => 'Review Khamis Mushait metadata, internal links, sitemap inclusion, and query trend.',
        ]);

        $this
            ->actingAs($this->admin(['automation_center.view']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertOk()
            ->assertSee('Chrome / Google Evidence Follow-up Board')
            ->assertSee('PSFM-SA Search Console SEO Follow-up')
            ->assertSee('High priority')
            ->assertSee('khamis-mushait-services')
            ->assertSee('Review Khamis Mushait metadata, internal links, sitemap inclusion, and query trend')
            ->assertSee('No Google edit, GTM publish, sitemap submission, social post, DNS change, backlink creation, or website deployment is triggered');
    }

    public function test_automation_center_approval_update_requires_manage_permission(): void
    {
        $this
            ->actingAs($this->admin(['automation_center.view']), 'admin')
            ->post(route('backend_Automation_Center_Approval_Update', 'sales-prospecting-connectors'), [
                'status' => 'Approved',
            ])
            ->assertRedirect(route('backend_Home_Index'));

        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Approval_Update'));
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Backlink_Prospects_Generate'));
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Social_Posts_Approval_Packet'));
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Completion_Work_Pack'));
        $this->assertSame('automation_center.manage', AdminPermissions::routePermission('backend_Automation_Center_Evidence_Store'));
    }

    public function test_google_measurement_board_flags_premium_gtm_repair_need(): void
    {
        $controller = app(AutomationCenterController::class);
        $method = new ReflectionMethod($controller, 'googleMeasurementProfileBoard');
        $method->setAccessible(true);

        $board = $method->invoke($controller);
        $premium = collect($board['domains'])->firstWhere('domain', 'www.premium-sa.com');

        $this->assertSame('G-RK6LWFZMD1', $premium['ga4_id']);
        $this->assertStringContainsString('GTM-MS6TGLWB live', $premium['gtm_status']);
        $this->assertStringContainsString('GA4/Google tags are paused by Google malware scanning', $premium['gtm_status']);
        $this->assertStringContainsString('GA4 Configuration Tag', $premium['current_issue']);
        $this->assertStringContainsString('GA4 Page View Tag', $premium['current_issue']);
        $this->assertStringContainsString('Google Tag AW-17828843583', $premium['current_issue']);
        $this->assertStringContainsString('Do not publish the default workspace', $premium['next_step']);
        $this->assertStringContainsString('rebuild native Google measurement only', $premium['next_step']);
        $this->assertStringContainsString('publish the flagged workspace', $premium['guardrail']);
    }

    public function test_backlink_outreach_draft_pack_is_review_only_and_business_ready(): void
    {
        $controller = app(AutomationCenterController::class);
        $opportunitiesMethod = new ReflectionMethod($controller, 'backlinkOpportunities');
        $opportunitiesMethod->setAccessible(true);
        $draftPackMethod = new ReflectionMethod($controller, 'backlinkOutreachDraftPack');
        $draftPackMethod->setAccessible(true);

        $opportunities = $opportunitiesMethod->invoke($controller);
        $drafts = $draftPackMethod->invoke($controller, $opportunities);
        $directoryDraft = collect($drafts)->firstWhere('channel', 'Saudi business directories');

        $this->assertCount(4, $drafts);
        $this->assertSame('https://www.premium-sa.com/', $directoryDraft['target_page']);
        $this->assertStringContainsString('Premium Support Facility Management Ltd', $directoryDraft['message']);
        $this->assertStringContainsString('Jeddah-based facility management', $directoryDraft['message']);
        $this->assertStringContainsString('Recommended anchor direction', $directoryDraft['message']);
        $this->assertStringContainsString('manual outreach', strtolower($directoryDraft['guardrail']));
        $this->assertStringContainsString('Do not auto-send', $directoryDraft['guardrail']);
        $this->assertStringContainsString('buy links', $directoryDraft['guardrail']);
        $this->assertStringContainsString('fake profiles', $directoryDraft['guardrail']);
    }

    public function test_premium_gtm_repair_execution_checklist_has_safe_publish_gate(): void
    {
        $controller = app(AutomationCenterController::class);
        $method = new ReflectionMethod($controller, 'premiumGtmRepairExecutionChecklist');
        $method->setAccessible(true);

        $checklist = $method->invoke($controller);

        $this->assertSame('premium-sa.com - Web / GTM-MS6TGLWB', $checklist['container']);
        $this->assertSame('PSFM Premium Measurement Cleanup - 2026-06-20', $checklist['workspace']);
        $this->assertSame('PSFM Premium GA4 clean measurement repair - 2026-06-20', $checklist['version_name']);
        $this->assertSame('G-RK6LWFZMD1', $checklist['ga4_id']);
        $this->assertCount(6, $checklist['steps']);

        $stepDetails = collect($checklist['steps'])->pluck('detail')->implode(' ');
        $stopConditions = implode(' ', $checklist['stop_conditions']);

        $this->assertStringContainsString('Do not publish the default workspace', $stepDetails);
        $this->assertStringContainsString('GA4 Configuration Tag', $stepDetails);
        $this->assertStringContainsString('Google Tag AW-17828843583', $stepDetails);
        $this->assertStringContainsString('one Premium pageview', $stepDetails);
        $this->assertStringContainsString('duplicate GA4 pageviews', $stopConditions);
        $this->assertStringContainsString('does not log into Chrome', $checklist['guardrail']);
        $this->assertStringContainsString('touch psfm-sa.com or psfmbd.com', $checklist['guardrail']);
    }

    public function test_automation_center_blocks_admin_without_permission(): void
    {
        $this
            ->actingAs($this->admin(['leads.view']), 'admin')
            ->get(route('backend_Automation_Center_Index'))
            ->assertRedirect(route('backend_Home_Index'));
    }
}
