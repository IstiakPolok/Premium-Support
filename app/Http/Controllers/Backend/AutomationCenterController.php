<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AiApprovalHistory;
use App\Models\AiApprovalItem;
use App\Models\AiDecisionEvidence;
use App\Models\ApplyJob;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\EmailNotificationFailure;
use App\Models\ProgrammaticSeoPage;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use App\Models\ServiceBooking;
use App\Models\VendorRegistration;
use App\Services\CampaignStudioService;
use App\Support\AdminPermissions;
use App\Support\EmailHealth;
use App\Support\IntegrationReadiness;
use App\Support\LeadFollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AutomationCenterController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Schema::hasTable('seo_automation_settings') ? SeoAutomationSetting::current() : null;
        $latestSeoLog = Schema::hasTable('seo_generation_logs') ? SeoGenerationLog::latest('id')->first() : null;
        $followUpCounts = LeadFollowUp::counts();
        $emailHealth = EmailHealth::summary();
        $draftBlogCount = Blog::where('is_generated_draft', true)->where('status', 0)->count();
        $contactCount = Contact::count();
        $openFollowUps = array_sum($followUpCounts);
        $queuedTopics = Schema::hasTable('seo_topic_queues')
            ? SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count()
            : 0;
        $emailFailures = (int) ($emailHealth['failed_today'] ?? 0);
        $automationReadinessScore = $this->readinessScore(
            $settings?->daily_generation_enabled,
            config('campaign_studio.api_key'),
            $openFollowUps,
            $emailFailures,
            File::exists(base_path('sitemap.xml'))
        );

        $cards = [
            [
                'title' => 'Lead Follow-Up Automation',
                'status' => $openFollowUps > 0 ? 'Needs Attention' : 'Healthy',
                'tone' => $openFollowUps > 0 ? 'warning' : 'success',
                'metric' => $openFollowUps,
                'metric_label' => 'pending follow-ups',
                'description' => 'Tracks CRM, booking, and application items that need a timely response.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'title' => 'Service Booking Pipeline',
                'status' => 'Active',
                'tone' => 'success',
                'metric' => $this->count(ServiceBooking::class, ['status' => 2]),
                'metric_label' => 'pending bookings',
                'description' => 'Supports request review, status control, and operations follow-up for service enquiries.',
                'route' => 'backend_Service_Booking_Index',
                'permission' => 'service_bookings.view',
            ],
            [
                'title' => 'SEO Automation',
                'status' => $settings?->daily_generation_enabled ? 'Daily Drafts On' : 'Manual Review Mode',
                'tone' => $settings?->auto_publish_enabled ? 'danger' : 'primary',
                'metric' => $queuedTopics,
                'metric_label' => 'queued topics',
                'description' => 'Generates draft/noindex SEO content for admin review. Auto-publish should remain off unless approved.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Campaign Studio',
                'status' => config('campaign_studio.api_key') ? 'API Ready' : 'Needs API Key',
                'tone' => config('campaign_studio.api_key') ? 'success' : 'warning',
                'metric' => config('campaign_studio.api_key') ? 1 : 0,
                'metric_label' => 'AI config flag',
                'description' => 'Creates campaign copy when OpenAI configuration is available and the admin has manage access.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'title' => 'HR Recruitment Pipeline',
                'status' => 'Active',
                'tone' => 'success',
                'metric' => $this->count(ApplyJob::class, ['status' => 2]),
                'metric_label' => 'pending applications',
                'description' => 'Tracks manpower applications for HR screening and status review.',
                'route' => 'backend_Job_Apply_Index',
                'permission' => 'job_applications.view',
            ],
            [
                'title' => 'Vendor Registration Review',
                'status' => 'Active',
                'tone' => 'success',
                'metric' => $this->count(VendorRegistration::class, ['status' => 2]),
                'metric_label' => 'pending vendors',
                'description' => 'Keeps supplier and subcontractor registrations visible for operations review.',
                'route' => 'backend_Vendor_Registrations_Index',
                'permission' => 'vendor_registrations.view',
            ],
            [
                'title' => 'Email Delivery Monitor',
                'status' => EmailNotificationFailure::whereNull('resolved_at')->exists() ? 'Failures Found' : 'Healthy',
                'tone' => EmailNotificationFailure::whereNull('resolved_at')->exists() ? 'danger' : 'success',
                'metric' => EmailNotificationFailure::whereNull('resolved_at')->count(),
                'metric_label' => 'unresolved failures',
                'description' => 'Shows form notification delivery issues without affecting saved admin records.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
            ],
            [
                'title' => 'Sitemap and Cache Health',
                'status' => File::exists(base_path('sitemap.xml')) ? 'Sitemap Found' : 'Sitemap Missing',
                'tone' => File::exists(base_path('sitemap.xml')) ? 'success' : 'warning',
                'metric' => File::exists(base_path('sitemap.xml')) ? 1 : 0,
                'metric_label' => 'sitemap file',
                'description' => 'Central reminder for sitemap freshness and safe Laravel cache refresh actions.',
                'route' => 'admin_Settings_Sitemap',
                'permission' => 'sitemap.view',
            ],
        ];

        $recommendations = $this->automationRecommendations($openFollowUps, $queuedTopics, $emailFailures);
        $aiAssistantPanels = $this->aiAssistantPanels($settings, $openFollowUps, $draftBlogCount);
        $aiAssetWorkflows = $this->aiAssetWorkflows($queuedTopics, $draftBlogCount, $openFollowUps);
        $aiActionQueue = $this->aiActionQueue($openFollowUps, $queuedTopics, $draftBlogCount, $emailFailures, $automationReadinessScore);
        $aiAutomationRoadmap = $this->aiAutomationRoadmap($openFollowUps, $queuedTopics, $draftBlogCount, $emailFailures, $automationReadinessScore);
        $aiOperationsPlaybooks = $this->aiOperationsPlaybooks();
        $aiApprovalRegister = $this->aiApprovalRegister();
        $aiApprovalHistory = $this->aiApprovalHistory();
        $backlinkOpportunities = $this->backlinkOpportunities();
        $backlinkApprovalChecklist = $this->backlinkApprovalChecklist();
        $backlinkAuthorityScorecard = $this->backlinkAuthorityScorecard($backlinkOpportunities);
        $backlinkOutreachApprovalChecklist = $this->backlinkOutreachApprovalChecklist(
            $backlinkOpportunities,
            $backlinkAuthorityScorecard
        );
        $campaignStudioConnectionEvidence = app(CampaignStudioService::class)->latestConnectionTest();
        $programmaticDraftCount = Schema::hasTable('programmatic_seo_pages')
            ? ProgrammaticSeoPage::where('status', 'draft')->count()
            : 0;
        $growthAutomationControlBoard = $this->growthAutomationControlBoard(
            $settings,
            $queuedTopics,
            $draftBlogCount,
            $programmaticDraftCount,
            count($backlinkOpportunities),
            $automationReadinessScore,
            $campaignStudioConnectionEvidence
        );
        $automationGoalCompletionAudit = $this->automationGoalCompletionAudit(
            $settings,
            $queuedTopics,
            $draftBlogCount,
            $programmaticDraftCount,
            count($backlinkOpportunities),
            $automationReadinessScore,
            $campaignStudioConnectionEvidence
        );
        $automationGoalEvidenceScore = $this->automationGoalEvidenceScore($automationGoalCompletionAudit);
        $aiAdminCapabilityMatrix = $this->aiAdminCapabilityMatrix(
            $settings,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $programmaticDraftCount,
            count($backlinkOpportunities),
            $automationReadinessScore,
            $campaignStudioConnectionEvidence
        );
        $aiLeadResponseSop = $this->aiLeadResponseSop($openFollowUps, $emailFailures, $contactCount);
        $chromePublishingChecklist = $this->chromePublishingChecklist();
        $chromeDirectAccessLaunchpad = $this->chromeDirectAccessLaunchpad();
        $socialPublishingReadinessBoard = $this->socialPublishingReadinessBoard();
        $socialPublishingReadinessScorecard = $this->socialPublishingReadinessScorecard($socialPublishingReadinessBoard);
        $socialPublishingContentPackets = $this->socialPublishingContentPackets();
        $socialPublishingManualLaunchPack = $this->socialPublishingManualLaunchPack($socialPublishingContentPackets);
        $chromeGoogleFollowUpBoard = $this->chromeGoogleFollowUpBoard();
        $chromeDirectAccessReadinessScorecard = $this->chromeDirectAccessReadinessScorecard(
            $chromeDirectAccessLaunchpad,
            $chromeGoogleFollowUpBoard
        );
        $executiveAutomationCommandCenter = $this->executiveAutomationCommandCenter(
            $automationGoalEvidenceScore,
            $aiAdminCapabilityMatrix,
            $growthAutomationControlBoard,
            $backlinkAuthorityScorecard,
            $socialPublishingReadinessScorecard,
            $chromeDirectAccessReadinessScorecard,
            $openFollowUps
        );
        $goalCompletionProofMatrix = $this->goalCompletionProofMatrix(
            $automationGoalCompletionAudit,
            $aiAdminCapabilityMatrix,
            $executiveAutomationCommandCenter,
            $chromeDirectAccessReadinessScorecard,
            $socialPublishingReadinessScorecard,
            $backlinkAuthorityScorecard
        );
        $remainingCompletionActions = $this->remainingCompletionActions(
            $goalCompletionProofMatrix,
            $automationGoalEvidenceScore,
            $chromeDirectAccessReadinessScorecard
        );
        $finalAutomationGoNoGoGate = $this->finalAutomationGoNoGoGate(
            $goalCompletionProofMatrix,
            $remainingCompletionActions,
            $automationGoalEvidenceScore
        );
        $connectorUpgrades = $this->connectorUpgrades();
        $connectorPriorityMatrix = $this->connectorPriorityMatrix($connectorUpgrades);
        $connectorReadinessChecklist = $this->connectorReadinessChecklist($connectorUpgrades, $connectorPriorityMatrix);
        $connectorApprovalTemplates = $this->connectorApprovalTemplates($connectorUpgrades, $connectorPriorityMatrix);
        $connectorWorkOrderBuilder = $this->connectorWorkOrderBuilder(
            $connectorUpgrades,
            $connectorPriorityMatrix,
            $connectorReadinessChecklist,
            $connectorApprovalTemplates
        );
        $managementDecisionCenter = $this->managementDecisionCenter(
            $aiApprovalRegister,
            $connectorPriorityMatrix,
            $aiAutomationRoadmap,
            $openFollowUps,
            $emailFailures,
            $draftBlogCount
        );
        $aiDecisionEvidence = $this->aiDecisionEvidence();
        $aiDecisionEvidenceSummary = $this->aiDecisionEvidenceSummary();
        $aiEvidenceSlaBoard = $this->aiEvidenceSlaBoard(
            $aiDecisionEvidenceSummary,
            $draftBlogCount,
            $emailFailures,
            $connectorPriorityMatrix
        );
        $aiOperationsRiskRegister = $this->aiOperationsRiskRegister(
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $automationReadinessScore,
            $aiDecisionEvidenceSummary,
            $connectorPriorityMatrix
        );
        $managementRecommendationQueue = $this->managementRecommendationQueue(
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $automationReadinessScore,
            $aiOperationsRiskRegister,
            $connectorPriorityMatrix
        );
        $executiveAiCharts = $this->executiveAiCharts(
            $automationReadinessScore,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $aiApprovalRegister,
            $connectorUpgrades
        );
        $weeklyExecutiveBrief = $this->weeklyExecutiveBrief(
            $automationReadinessScore,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $managementRecommendationQueue,
            $aiOperationsRiskRegister,
            $connectorPriorityMatrix
        );
        $managementKpiSnapshot = $this->managementKpiSnapshot(
            $automationReadinessScore,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $aiApprovalRegister,
            $aiDecisionEvidenceSummary,
            $connectorReadinessChecklist,
            $contactCount
        );
        $dailyCommandQueue = $this->dailyCommandQueue(
            $aiActionQueue,
            $managementKpiSnapshot,
            $aiDecisionEvidenceSummary,
            $emailFailures
        );
        $dailyAutomationOperatingSop = $this->dailyAutomationOperatingSop($settings, $automationReadinessScore);
        $seoPublishingCalendar = $this->seoPublishingReadinessCalendar($queuedTopics, $draftBlogCount);
        $dailyDraftCronMonitor = $this->dailyDraftCronMonitor($settings);
        $backlinkOutreachDraftPack = $this->backlinkOutreachDraftPack($backlinkOpportunities);
        $evidenceDecisionOptions = $this->evidenceDecisionOptions(
            $managementDecisionCenter,
            $chromeDirectAccessLaunchpad,
            $socialPublishingReadinessBoard
        );
        $manualProofAssistantTemplates = $this->manualProofAssistantTemplates(
            $chromeDirectAccessLaunchpad,
            $socialPublishingReadinessBoard,
            $backlinkOutreachApprovalChecklist,
            $campaignStudioConnectionEvidence
        );
        $chromeDirectAccessExecutionRunbook = $this->chromeDirectAccessExecutionRunbook(
            $chromeDirectAccessLaunchpad,
            $manualProofAssistantTemplates
        );
        $googleMeasurementProfileBoard = $this->googleMeasurementProfileBoard();
        $premiumGtmRepairExecutionChecklist = $this->premiumGtmRepairExecutionChecklist();
        $liveRolloutReadinessBoard = $this->liveRolloutReadinessBoard();
        $integrationReadiness = app(IntegrationReadiness::class)->all();
        $integrationReadinessSummary = app(IntegrationReadiness::class)->summary();
        $safeAutomationRules = $this->safeAutomationRules();

        return view('backend.automation-center.index', [
            'admin' => $admin,
            'cards' => $cards,
            'recommendations' => $recommendations,
            'aiAssistantPanels' => $aiAssistantPanels,
            'aiAssetWorkflows' => $aiAssetWorkflows,
            'aiActionQueue' => $aiActionQueue,
            'aiAutomationRoadmap' => $aiAutomationRoadmap,
            'aiOperationsPlaybooks' => $aiOperationsPlaybooks,
            'aiApprovalRegister' => $aiApprovalRegister,
            'aiApprovalHistory' => $aiApprovalHistory,
            'managementDecisionCenter' => $managementDecisionCenter,
            'evidenceDecisionOptions' => $evidenceDecisionOptions,
            'manualProofAssistantTemplates' => $manualProofAssistantTemplates,
            'chromeDirectAccessExecutionRunbook' => $chromeDirectAccessExecutionRunbook,
            'googleMeasurementProfileBoard' => $googleMeasurementProfileBoard,
            'premiumGtmRepairExecutionChecklist' => $premiumGtmRepairExecutionChecklist,
            'liveRolloutReadinessBoard' => $liveRolloutReadinessBoard,
            'integrationReadiness' => $integrationReadiness,
            'integrationReadinessSummary' => $integrationReadinessSummary,
            'aiDecisionEvidence' => $aiDecisionEvidence,
            'aiDecisionEvidenceSummary' => $aiDecisionEvidenceSummary,
            'aiEvidenceSlaBoard' => $aiEvidenceSlaBoard,
            'aiOperationsRiskRegister' => $aiOperationsRiskRegister,
            'managementRecommendationQueue' => $managementRecommendationQueue,
            'executiveAiCharts' => $executiveAiCharts,
            'weeklyExecutiveBrief' => $weeklyExecutiveBrief,
            'managementKpiSnapshot' => $managementKpiSnapshot,
            'dailyAutomationOperatingSop' => $dailyAutomationOperatingSop,
            'growthAutomationControlBoard' => $growthAutomationControlBoard,
            'automationGoalCompletionAudit' => $automationGoalCompletionAudit,
            'automationGoalEvidenceScore' => $automationGoalEvidenceScore,
            'aiAdminCapabilityMatrix' => $aiAdminCapabilityMatrix,
            'aiLeadResponseSop' => $aiLeadResponseSop,
            'executiveAutomationCommandCenter' => $executiveAutomationCommandCenter,
            'goalCompletionProofMatrix' => $goalCompletionProofMatrix,
            'remainingCompletionActions' => $remainingCompletionActions,
            'finalAutomationGoNoGoGate' => $finalAutomationGoNoGoGate,
            'chromePublishingChecklist' => $chromePublishingChecklist,
            'chromeDirectAccessLaunchpad' => $chromeDirectAccessLaunchpad,
            'chromeDirectAccessReadinessScorecard' => $chromeDirectAccessReadinessScorecard,
            'chromeGoogleFollowUpBoard' => $chromeGoogleFollowUpBoard,
            'socialPublishingReadinessBoard' => $socialPublishingReadinessBoard,
            'socialPublishingReadinessScorecard' => $socialPublishingReadinessScorecard,
            'socialPublishingContentPackets' => $socialPublishingContentPackets,
            'socialPublishingManualLaunchPack' => $socialPublishingManualLaunchPack,
            'dailyCommandQueue' => $dailyCommandQueue,
            'seoPublishingCalendar' => $seoPublishingCalendar,
            'dailyDraftCronMonitor' => $dailyDraftCronMonitor,
            'automationReadinessScore' => $automationReadinessScore,
            'backlinkOpportunities' => $backlinkOpportunities,
            'backlinkApprovalChecklist' => $backlinkApprovalChecklist,
            'backlinkAuthorityScorecard' => $backlinkAuthorityScorecard,
            'backlinkOutreachApprovalChecklist' => $backlinkOutreachApprovalChecklist,
            'backlinkOutreachDraftPack' => $backlinkOutreachDraftPack,
            'connectorUpgrades' => $connectorUpgrades,
            'connectorPriorityMatrix' => $connectorPriorityMatrix,
            'connectorReadinessChecklist' => $connectorReadinessChecklist,
            'connectorApprovalTemplates' => $connectorApprovalTemplates,
            'connectorWorkOrderBuilder' => $connectorWorkOrderBuilder,
            'safeAutomationRules' => $safeAutomationRules,
            'settings' => $settings,
            'latestSeoLog' => $latestSeoLog,
            'emailHealth' => $emailHealth,
            'draftBlogCount' => $draftBlogCount,
            'contactCount' => $contactCount,
        ]);
    }

    public function exportReport()
    {
        $settings = Schema::hasTable('seo_automation_settings') ? SeoAutomationSetting::current() : null;
        $latestSeoLog = Schema::hasTable('seo_generation_logs') ? SeoGenerationLog::latest('id')->first() : null;
        $followUpCounts = LeadFollowUp::counts();
        $emailHealth = EmailHealth::summary();
        $draftBlogCount = Blog::where('is_generated_draft', true)->where('status', 0)->count();
        $contactCount = Contact::count();
        $openFollowUps = array_sum($followUpCounts);
        $queuedTopics = Schema::hasTable('seo_topic_queues')
            ? SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count()
            : 0;
        $emailFailures = (int) ($emailHealth['failed_today'] ?? 0);
        $automationReadinessScore = $this->readinessScore(
            $settings?->daily_generation_enabled,
            config('campaign_studio.api_key'),
            $openFollowUps,
            $emailFailures,
            File::exists(base_path('sitemap.xml'))
        );
        $actionQueue = $this->aiActionQueue($openFollowUps, $queuedTopics, $draftBlogCount, $emailFailures, $automationReadinessScore);
        $roadmap = $this->aiAutomationRoadmap($openFollowUps, $queuedTopics, $draftBlogCount, $emailFailures, $automationReadinessScore);
        $recommendations = $this->automationRecommendations($openFollowUps, $queuedTopics, $emailFailures);
        $playbooks = $this->aiOperationsPlaybooks();
        $approvalRegister = $this->aiApprovalRegister();
        $approvalHistory = $this->aiApprovalHistory(20);
        $connectors = $this->connectorUpgrades();
        $connectorPriorityMatrix = $this->connectorPriorityMatrix($connectors);
        $connectorReadinessChecklist = $this->connectorReadinessChecklist($connectors, $connectorPriorityMatrix);
        $connectorApprovalTemplates = $this->connectorApprovalTemplates($connectors, $connectorPriorityMatrix);
        $connectorWorkOrderBuilder = $this->connectorWorkOrderBuilder(
            $connectors,
            $connectorPriorityMatrix,
            $connectorReadinessChecklist,
            $connectorApprovalTemplates
        );
        $managementDecisionCenter = $this->managementDecisionCenter(
            $approvalRegister,
            $connectorPriorityMatrix,
            $roadmap,
            $openFollowUps,
            $emailFailures,
            $draftBlogCount
        );
        $decisionEvidence = $this->aiDecisionEvidence(20);
        $decisionEvidenceSummary = $this->aiDecisionEvidenceSummary();
        $evidenceSlaBoard = $this->aiEvidenceSlaBoard(
            $decisionEvidenceSummary,
            $draftBlogCount,
            $emailFailures,
            $connectorPriorityMatrix
        );
        $riskRegister = $this->aiOperationsRiskRegister(
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $automationReadinessScore,
            $decisionEvidenceSummary,
            $connectorPriorityMatrix
        );
        $managementRecommendationQueue = $this->managementRecommendationQueue(
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $automationReadinessScore,
            $riskRegister,
            $connectorPriorityMatrix
        );
        $executiveAiCharts = $this->executiveAiCharts(
            $automationReadinessScore,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $approvalRegister,
            $connectors
        );
        $weeklyExecutiveBrief = $this->weeklyExecutiveBrief(
            $automationReadinessScore,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $managementRecommendationQueue,
            $riskRegister,
            $connectorPriorityMatrix
        );
        $managementKpiSnapshot = $this->managementKpiSnapshot(
            $automationReadinessScore,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $emailFailures,
            $approvalRegister,
            $decisionEvidenceSummary,
            $connectorReadinessChecklist,
            $contactCount
        );
        $dailyCommandQueue = $this->dailyCommandQueue(
            $actionQueue,
            $managementKpiSnapshot,
            $decisionEvidenceSummary,
            $emailFailures
        );
        $dailyAutomationOperatingSop = $this->dailyAutomationOperatingSop($settings, $automationReadinessScore);
        $seoPublishingCalendar = $this->seoPublishingReadinessCalendar($queuedTopics, $draftBlogCount);
        $dailyDraftCronMonitor = $this->dailyDraftCronMonitor($settings);
        $backlinkOpportunities = $this->backlinkOpportunities();
        $backlinkApprovalChecklist = $this->backlinkApprovalChecklist();
        $backlinkAuthorityScorecard = $this->backlinkAuthorityScorecard($backlinkOpportunities);
        $backlinkOutreachApprovalChecklist = $this->backlinkOutreachApprovalChecklist(
            $backlinkOpportunities,
            $backlinkAuthorityScorecard
        );
        $campaignStudioConnectionEvidence = app(CampaignStudioService::class)->latestConnectionTest();
        $programmaticDraftCount = Schema::hasTable('programmatic_seo_pages')
            ? ProgrammaticSeoPage::where('status', 'draft')->count()
            : 0;
        $growthAutomationControlBoard = $this->growthAutomationControlBoard(
            $settings,
            $queuedTopics,
            $draftBlogCount,
            $programmaticDraftCount,
            count($backlinkOpportunities),
            $automationReadinessScore,
            $campaignStudioConnectionEvidence
        );
        $automationGoalCompletionAudit = $this->automationGoalCompletionAudit(
            $settings,
            $queuedTopics,
            $draftBlogCount,
            $programmaticDraftCount,
            count($backlinkOpportunities),
            $automationReadinessScore,
            $campaignStudioConnectionEvidence
        );
        $automationGoalEvidenceScore = $this->automationGoalEvidenceScore($automationGoalCompletionAudit);
        $aiAdminCapabilityMatrix = $this->aiAdminCapabilityMatrix(
            $settings,
            $openFollowUps,
            $queuedTopics,
            $draftBlogCount,
            $programmaticDraftCount,
            count($backlinkOpportunities),
            $automationReadinessScore,
            $campaignStudioConnectionEvidence
        );
        $aiLeadResponseSop = $this->aiLeadResponseSop($openFollowUps, $emailFailures, $contactCount);
        $chromePublishingChecklist = $this->chromePublishingChecklist();
        $chromeDirectAccessLaunchpad = $this->chromeDirectAccessLaunchpad();
        $chromeGoogleFollowUpBoard = $this->chromeGoogleFollowUpBoard();
        $chromeDirectAccessReadinessScorecard = $this->chromeDirectAccessReadinessScorecard(
            $chromeDirectAccessLaunchpad,
            $chromeGoogleFollowUpBoard
        );
        $socialPublishingReadinessBoard = $this->socialPublishingReadinessBoard();
        $socialPublishingReadinessScorecard = $this->socialPublishingReadinessScorecard($socialPublishingReadinessBoard);
        $socialPublishingContentPackets = $this->socialPublishingContentPackets();
        $socialPublishingManualLaunchPack = $this->socialPublishingManualLaunchPack($socialPublishingContentPackets);
        $manualProofAssistantTemplates = $this->manualProofAssistantTemplates(
            $chromeDirectAccessLaunchpad,
            $socialPublishingReadinessBoard,
            $backlinkOutreachApprovalChecklist,
            $campaignStudioConnectionEvidence
        );
        $chromeDirectAccessExecutionRunbook = $this->chromeDirectAccessExecutionRunbook(
            $chromeDirectAccessLaunchpad,
            $manualProofAssistantTemplates
        );
        $googleMeasurementProfileBoard = $this->googleMeasurementProfileBoard();
        $liveRolloutReadinessBoard = $this->liveRolloutReadinessBoard();
        $executiveAutomationCommandCenter = $this->executiveAutomationCommandCenter(
            $automationGoalEvidenceScore,
            $aiAdminCapabilityMatrix,
            $growthAutomationControlBoard,
            $backlinkAuthorityScorecard,
            $socialPublishingReadinessScorecard,
            $chromeDirectAccessReadinessScorecard,
            $openFollowUps
        );
        $goalCompletionProofMatrix = $this->goalCompletionProofMatrix(
            $automationGoalCompletionAudit,
            $aiAdminCapabilityMatrix,
            $executiveAutomationCommandCenter,
            $chromeDirectAccessReadinessScorecard,
            $socialPublishingReadinessScorecard,
            $backlinkAuthorityScorecard
        );
        $remainingCompletionActions = $this->remainingCompletionActions(
            $goalCompletionProofMatrix,
            $automationGoalEvidenceScore,
            $chromeDirectAccessReadinessScorecard
        );
        $finalAutomationGoNoGoGate = $this->finalAutomationGoNoGoGate(
            $goalCompletionProofMatrix,
            $remainingCompletionActions,
            $automationGoalEvidenceScore
        );
        $safeRules = $this->safeAutomationRules();
        $filename = 'psfm-ai-operations-report-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($settings, $latestSeoLog, $emailHealth, $draftBlogCount, $contactCount, $openFollowUps, $queuedTopics, $emailFailures, $automationReadinessScore, $actionQueue, $roadmap, $recommendations, $playbooks, $approvalRegister, $approvalHistory, $managementDecisionCenter, $decisionEvidence, $decisionEvidenceSummary, $evidenceSlaBoard, $riskRegister, $managementRecommendationQueue, $executiveAiCharts, $weeklyExecutiveBrief, $managementKpiSnapshot, $dailyAutomationOperatingSop, $growthAutomationControlBoard, $automationGoalCompletionAudit, $automationGoalEvidenceScore, $aiAdminCapabilityMatrix, $aiLeadResponseSop, $executiveAutomationCommandCenter, $goalCompletionProofMatrix, $remainingCompletionActions, $finalAutomationGoNoGoGate, $chromePublishingChecklist, $chromeDirectAccessLaunchpad, $chromeDirectAccessReadinessScorecard, $chromeDirectAccessExecutionRunbook, $googleMeasurementProfileBoard, $liveRolloutReadinessBoard, $socialPublishingReadinessBoard, $socialPublishingContentPackets, $socialPublishingManualLaunchPack, $socialPublishingReadinessScorecard, $manualProofAssistantTemplates, $dailyCommandQueue, $seoPublishingCalendar, $dailyDraftCronMonitor, $backlinkOpportunities, $backlinkApprovalChecklist, $backlinkOutreachApprovalChecklist, $backlinkAuthorityScorecard, $connectors, $connectorPriorityMatrix, $connectorReadinessChecklist, $connectorApprovalTemplates, $connectorWorkOrderBuilder, $safeRules) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['PSFM AI Operations Executive Report']);
            fputcsv($handle, ['Generated At', now()->toDateTimeString()]);
            fputcsv($handle, []);
            fputcsv($handle, ['Section', 'Item', 'Priority', 'Owner', 'Status', 'Recommendation', 'Approval / Guardrail']);
            fputcsv($handle, ['Summary', 'Automation readiness', '', 'Management', $automationReadinessScore . '%', 'Review the action queue before scaling automation.', 'Human approval required']);
            fputcsv($handle, ['Summary', 'SEO language mode', '', 'SEO / Marketing', $settings?->languageLabel() ?? 'Not configured', 'Keep bilingual SEO readiness under review.', 'No public publishing from report export']);
            fputcsv($handle, ['Summary', 'Generated draft queue', '', 'SEO / Marketing', $draftBlogCount . ' draft(s)', 'Review generated noindex drafts before publishing.', 'Management content approval']);
            fputcsv($handle, ['Summary', 'Queued SEO topics', '', 'SEO / Marketing', $queuedTopics . ' topic(s)', 'Generate one controlled draft at a time.', 'No auto-publish']);
            fputcsv($handle, ['Summary', 'Lead follow-ups', '', 'Sales / Operations', $openFollowUps . ' item(s)', 'Protect same-day response for genuine enquiries.', 'Human reply approval']);
            fputcsv($handle, ['Summary', 'Website inquiries', '', 'Sales / Admin', $contactCount . ' contact record(s)', 'Keep contact triage and CRM review active.', 'No auto-send']);
            fputcsv($handle, ['Summary', 'Email failures today', '', 'Admin / IT', $emailFailures . ' failure(s)', 'Investigate delivery issues before scaling automation.', 'Admin retry approval']);
            fputcsv($handle, ['Summary', 'Latest SEO log', '', 'SEO / Admin', $latestSeoLog?->status ? ucfirst($latestSeoLog->status) : 'No run recorded', $latestSeoLog?->message ?? 'Automation log is waiting for activity.', 'Review before action']);
            fputcsv($handle, ['Summary', 'Email delivery health', '', 'Admin / IT', (string) ($emailHealth['label'] ?? 'Not available'), (string) ($emailHealth['message'] ?? 'Review mail delivery status.'), 'No SMTP provider change from export']);
            fputcsv($handle, [
                'Summary',
                'Automation Goal Evidence Score',
                $automationGoalEvidenceScore['label'],
                'Management',
                $automationGoalEvidenceScore['score'] . '%',
                $automationGoalEvidenceScore['summary'] . ' Next: ' . $automationGoalEvidenceScore['next_step'],
                $automationGoalEvidenceScore['guardrail'],
            ]);
            fputcsv($handle, [
                'Summary',
                'Backlink Authority Scorecard',
                $backlinkAuthorityScorecard['label'],
                'Marketing / Management',
                $backlinkAuthorityScorecard['score'] . '/100',
                $backlinkAuthorityScorecard['summary'] . ' Next: ' . $backlinkAuthorityScorecard['next_step'],
                $backlinkAuthorityScorecard['guardrail'],
            ]);
            fputcsv($handle, [
                'Summary',
                'Google/Social Publishing Readiness Scorecard',
                $socialPublishingReadinessScorecard['label'],
                'Marketing / Management',
                $socialPublishingReadinessScorecard['score'] . '/100',
                $socialPublishingReadinessScorecard['summary'] . ' Next: ' . $socialPublishingReadinessScorecard['next_step'],
                $socialPublishingReadinessScorecard['guardrail'],
            ]);
            fputcsv($handle, [
                'Summary',
                'Chrome Direct Access Readiness Scorecard',
                $chromeDirectAccessReadinessScorecard['label'],
                'Admin / Management',
                $chromeDirectAccessReadinessScorecard['score'] . '/100',
                $chromeDirectAccessReadinessScorecard['summary'] . ' Next: ' . $chromeDirectAccessReadinessScorecard['next_step'],
                $chromeDirectAccessReadinessScorecard['guardrail'],
            ]);

            foreach ($executiveAutomationCommandCenter as $item) {
                fputcsv($handle, [
                    'Executive Automation Command Center',
                    $item['area'],
                    $item['status'],
                    $item['owner'],
                    $item['score'] . '/100',
                    $item['next_step'],
                    $item['guardrail'],
                ]);
            }

            foreach ($goalCompletionProofMatrix as $item) {
                fputcsv($handle, [
                    'Goal Completion Proof Matrix',
                    $item['requirement'],
                    $item['completion_state'],
                    $item['owner'],
                    $item['evidence_strength'] . '/100',
                    $item['current_proof'] . ' Next: ' . $item['next_proof_action'],
                    $item['external_dependency'] . ' | ' . $item['guardrail'],
                ]);
            }

            fputcsv($handle, [
                'Final Automation Go / No-Go Gate',
                'Management decision',
                $finalAutomationGoNoGoGate['decision'],
                'Management',
                $finalAutomationGoNoGoGate['score'] . '%',
                $finalAutomationGoNoGoGate['summary'] . ' Next: ' . $finalAutomationGoNoGoGate['next_action'],
                $finalAutomationGoNoGoGate['guardrail'],
            ]);
            fputcsv($handle, [
                'Final Automation Go / No-Go Gate',
                'Proof counts',
                'Manual proof items: ' . $finalAutomationGoNoGoGate['manual_proof_count'],
                'Admin / Management',
                'Verified: ' . $finalAutomationGoNoGoGate['verified_count'] . ' | Blocked: ' . $finalAutomationGoNoGoGate['blocked_count'],
                'Lowest proof strength: ' . $finalAutomationGoNoGoGate['lowest_evidence_strength'] . '/100',
                'Do not mark full automation goal complete until all blockers are externally proven.',
            ]);

            foreach ($finalAutomationGoNoGoGate['top_blockers'] as $blocker) {
                fputcsv($handle, [
                    'Final Automation Go / No-Go Gate',
                    $blocker['requirement'],
                    $blocker['state'],
                    'Responsible owner',
                    'Proof required',
                    $blocker['next_action'],
                    $blocker['proof_required'],
                ]);
            }

            foreach ($remainingCompletionActions as $item) {
                fputcsv($handle, [
                    'Remaining Completion Actions',
                    '#' . $item['rank'] . ' ' . $item['title'],
                    $item['priority'],
                    $item['owner'],
                    $item['deadline'],
                    $item['action'] . ' Proof: ' . $item['proof_required'],
                    $item['guardrail'],
                ]);
            }

            foreach (array_slice($dailyCommandQueue, 0, 4) as $command) {
                fputcsv($handle, [
                    'Today’s Priority Automation Actions',
                    '#' . $command['rank'] . ' ' . $command['title'],
                    $command['priority'],
                    $command['owner'],
                    $command['deadline'],
                    $command['command'] . ' Proof: ' . $command['proof_required'],
                    $command['guardrail'],
                ]);
            }

            foreach ($managementDecisionCenter as $decision) {
                fputcsv($handle, [
                    'Management Decision Center',
                    $decision['decision'],
                    $decision['priority'],
                    $decision['owner'],
                    $decision['status'],
                    $decision['next_step'],
                    $decision['guardrail'],
                ]);
            }

            if (empty($decisionEvidence)) {
                fputcsv($handle, [
                    'Decision Evidence Log',
                    'No evidence notes recorded yet',
                    '',
                    'Management',
                    '',
                    'Use the Automation Center evidence form to record proof, notes, and follow-up dates.',
                    'Internal admin record only',
                ]);
            } else {
                foreach ($decisionEvidence as $evidence) {
                    fputcsv($handle, [
                        'Decision Evidence Log',
                        $evidence['decision_title'],
                        $evidence['status'],
                        $evidence['owner'] ?: 'Management',
                        $evidence['follow_up_date'] ?: 'No follow-up date',
                        $evidence['evidence_note'],
                        $evidence['next_step'] ?: 'No next step recorded',
                    ]);
                }
            }

            foreach ($decisionEvidenceSummary as $summary) {
                fputcsv($handle, [
                    'Evidence Follow-up Summary',
                    $summary['label'],
                    $summary['tone'],
                    'Management',
                    $summary['value'] . ' item(s)',
                    $summary['description'],
                    $summary['guardrail'],
                ]);
            }

            foreach ($evidenceSlaBoard as $sla) {
                fputcsv($handle, [
                    'AI Evidence SLA Board',
                    $sla['title'],
                    $sla['priority'],
                    $sla['owner'],
                    $sla['due'],
                    $sla['action'],
                    $sla['guardrail'],
                ]);
            }

            foreach ($riskRegister as $risk) {
                fputcsv($handle, [
                    'AI Operations Risk Register',
                    $risk['risk'],
                    $risk['level'],
                    $risk['owner'],
                    $risk['status'],
                    $risk['mitigation'],
                    $risk['guardrail'],
                ]);
            }

            foreach ($managementRecommendationQueue as $recommendation) {
                fputcsv($handle, [
                    'Management Recommendation Queue',
                    $recommendation['recommendation'],
                    'Rank ' . $recommendation['rank'] . ' / ' . $recommendation['priority'],
                    $recommendation['owner'],
                    $recommendation['status'],
                    $recommendation['next_action'],
                    $recommendation['approval_gate'] . ' | ' . $recommendation['guardrail'],
                ]);
            }

            foreach ($executiveAiCharts as $chart) {
                fputcsv($handle, [
                    'Executive AI Dashboard',
                    $chart['title'],
                    $chart['status'],
                    'Management',
                    $chart['summary_value'],
                    $chart['insight'],
                    $chart['guardrail'],
                ]);
            }

            foreach ($weeklyExecutiveBrief as $brief) {
                fputcsv($handle, [
                    'Weekly Executive Action Brief',
                    $brief['title'],
                    $brief['priority'],
                    $brief['owner'],
                    $brief['status'],
                    $brief['action'],
                    $brief['proof_needed'] . ' | ' . $brief['guardrail'],
                ]);
            }

            foreach ($managementKpiSnapshot as $kpi) {
                fputcsv($handle, [
                    'Management KPI Snapshot',
                    $kpi['label'],
                    $kpi['priority'],
                    $kpi['owner'],
                    $kpi['value'] . ' ' . $kpi['unit'],
                    $kpi['insight'],
                    $kpi['guardrail'],
                ]);
            }

            foreach ($dailyAutomationOperatingSop as $step) {
                fputcsv($handle, [
                    'Daily AI Operations SOP',
                    $step['sequence'] . '. ' . $step['routine'],
                    $step['frequency'],
                    $step['owner'],
                    $step['status'],
                    $step['action'],
                    $step['proof_required'] . ' | ' . $step['guardrail'],
                ]);
            }

            fputcsv($handle, [
                'AI Lead Response SOP Board',
                'Same-day CRM response workflow',
                'High',
                'Sales / Operations',
                'Human approval required',
                'Use AI-assisted review for lead triage, reply draft approval, operations scope review, and notification health.',
                'No AI reply is sent automatically by the admin panel; this export does not send WhatsApp/email replies, delete leads, or change CRM records.',
            ]);

            foreach ($aiLeadResponseSop as $stage) {
                fputcsv($handle, [
                    'AI Lead Response SOP Board',
                    $stage['stage'],
                    $stage['priority'],
                    $stage['owner'],
                    $stage['target_time'],
                    $stage['ai_assist'] . ' Human check: ' . $stage['human_check'],
                    $stage['proof_required'] . ' | ' . $stage['guardrail'],
                ]);
            }

            foreach ($growthAutomationControlBoard as $item) {
                fputcsv($handle, [
                    'Growth Automation Control Board',
                    $item['title'],
                    $item['status'],
                    $item['owner'],
                    $item['metric'] . ' ' . $item['metric_label'],
                    $item['next_action'],
                    $item['approval_gate'] . ' | ' . $item['guardrail'],
                ]);
            }

            foreach ($automationGoalCompletionAudit as $item) {
                fputcsv($handle, [
                    'Automation Goal Completion Audit',
                    $item['requirement'],
                    $item['status'],
                    'Management',
                    $item['evidence_weight'] . ' evidence weight',
                    $item['next_step'],
                    $item['guardrail'],
                ]);
            }

            foreach ($aiAdminCapabilityMatrix as $item) {
                fputcsv($handle, [
                    'AI Admin Capability Matrix',
                    $item['capability'],
                    $item['mode'],
                    $item['owner'],
                    $item['status'],
                    $item['evidence'] . ' Next: ' . $item['next_step'],
                    $item['guardrail'],
                ]);
            }

            foreach ($chromePublishingChecklist as $item) {
                fputcsv($handle, [
                    'Chrome / Google Manual Publishing Checklist',
                    $item['step'],
                    $item['priority'],
                    $item['owner'],
                    $item['status'],
                    $item['action'],
                    $item['proof'] . ' | ' . $item['guardrail'],
                ]);
            }

            foreach ($chromeDirectAccessLaunchpad as $item) {
                fputcsv($handle, [
                    'Chrome Direct Access Launchpad',
                    $item['tool'],
                    $item['priority'],
                    $item['owner'],
                    $item['account_check'],
                    $item['url'],
                    $item['proof_required'] . ' | ' . $item['guardrail'],
                ]);
            }

            foreach ($chromeDirectAccessExecutionRunbook as $step) {
                fputcsv($handle, [
                    'Chrome Direct Access Execution Runbook',
                    '#' . $step['step'] . ' ' . $step['title'],
                    $step['phase'],
                    $step['owner'],
                    $step['status'],
                    $step['instruction'] . ' Proof: ' . $step['proof_required'],
                    $step['guardrail'],
                ]);
            }

            foreach ($googleMeasurementProfileBoard['domains'] as $domain) {
                fputcsv($handle, [
                    'Google Measurement and Profile Verification',
                    $domain['domain'],
                    $domain['priority'],
                    $domain['owner'],
                    $domain['ga4_id'],
                    $domain['search_console_properties'],
                    $domain['guardrail'],
                ]);
            }

            fputcsv($handle, [
                'Google Measurement and Profile Verification',
                'Google Business Profile',
                $googleMeasurementProfileBoard['business_profile']['priority'],
                $googleMeasurementProfileBoard['business_profile']['owner'],
                $googleMeasurementProfileBoard['business_profile']['english_name'],
                $googleMeasurementProfileBoard['business_profile']['primary_phone'] . ' / ' . $googleMeasurementProfileBoard['business_profile']['secondary_phone'],
                $googleMeasurementProfileBoard['business_profile']['guardrail'],
            ]);

            foreach ($liveRolloutReadinessBoard['checks'] as $check) {
                fputcsv($handle, [
                    'Live Rollout Readiness Board',
                    $check['label'],
                    $check['status'],
                    $check['owner'],
                    $liveRolloutReadinessBoard['package'],
                    $check['detail'],
                    $check['guardrail'],
                ]);
            }

            foreach ($socialPublishingReadinessBoard as $item) {
                fputcsv($handle, [
                    'Google Business / Social Manual Publishing Readiness',
                    $item['platform'],
                    $item['priority'],
                    $item['owner'],
                    $item['status'],
                    $item['next_step'],
                    $item['proof_required'] . ' | ' . $item['guardrail'],
                ]);
            }

            foreach ($socialPublishingContentPackets as $packet) {
                fputcsv($handle, [
                    'Google Business / Social Ready-to-Copy Post Packets',
                    $packet['platform'],
                    $packet['priority'],
                    $packet['owner'],
                    $packet['title'],
                    $packet['body'] . ' Arabic: ' . $packet['arabic_body'],
                    $packet['proof_required'] . ' | CTA: ' . $packet['cta'] . ' | Guardrail: ' . $packet['guardrail'],
                ]);
            }

            fputcsv($handle, [
                'Google Business and Social Manual Launch Pack',
                'Execution guide',
                'Critical',
                'Marketing / Admin',
                'Manual publish only',
                'Paste fields, browser steps, stop conditions, and proof requirements are provided for safe Chrome execution.',
                'Evidence must be recorded in the Decision Evidence Log before the work is treated as complete.',
            ]);

            foreach ($socialPublishingManualLaunchPack as $pack) {
                fputcsv($handle, [
                    'Google Business and Social Manual Launch Pack',
                    $pack['platform'],
                    $pack['priority'],
                    'Marketing / Admin',
                    $pack['copy_source'],
                    'Paste fields: ' . implode(' | ', $pack['paste_fields']) . ' Steps: ' . implode(' | ', $pack['manual_steps']),
                    'Stop if: ' . implode(' | ', $pack['stop_if']) . ' Proof: ' . $pack['proof_required'] . ' Guardrail: ' . $pack['guardrail'],
                ]);
            }

            foreach ($manualProofAssistantTemplates as $template) {
                fputcsv($handle, [
                    'Manual Completion Proof Assistant',
                    $template['title'],
                    $template['priority'],
                    $template['owner'],
                    $template['recommended_status'],
                    $template['evidence_note_template'],
                    $template['next_step_template'] . ' | ' . $template['guardrail'],
                ]);
            }

            foreach ($backlinkOpportunities as $item) {
                fputcsv($handle, [
                    'Backlink Authority Review Queue',
                    $item['channel'],
                    $item['risk'] . ' / ' . $item['score'] . '/100',
                    'Marketing / Management',
                    'Manual review only',
                    $item['next_step'] . ' Proof: ' . $item['proof_required'],
                    'Value: ' . $item['expected_value'] . ' | Reject if: ' . $item['reject_if'] . ' | Anchor: ' . $item['anchor'],
                ]);
            }

            foreach ($backlinkApprovalChecklist as $item) {
                fputcsv($handle, [
                    'Backlink / Citation Approval Checklist',
                    $item['check'],
                    $item['priority'],
                    $item['owner'],
                    $item['status'],
                    $item['approval_rule'],
                    $item['proof'] . ' | ' . $item['guardrail'],
                ]);
            }

            foreach ($backlinkOutreachApprovalChecklist as $item) {
                fputcsv($handle, [
                    'Backlink Outreach Approval Checklist',
                    $item['label'],
                    $item['status'],
                    $item['owner'],
                    'Review-only',
                    $item['detail'] . ' Proof: ' . $item['proof'],
                    $item['guardrail'],
                ]);
            }

            foreach ($dailyCommandQueue as $command) {
                fputcsv($handle, [
                    'AI Operations Daily Command Queue',
                    '#' . $command['rank'] . ' ' . $command['title'],
                    $command['priority'],
                    $command['owner'],
                    $command['deadline'],
                    $command['command'],
                    $command['proof_required'] . ' | ' . $command['guardrail'],
                ]);
            }

            foreach ($seoPublishingCalendar as $item) {
                fputcsv($handle, [
                    'SEO Publishing Readiness Calendar',
                    $item['title'],
                    $item['priority'],
                    $item['owner'],
                    $item['review_date'],
                    $item['next_step'],
                    $item['guardrail'],
                ]);
            }

            fputcsv($handle, [
                'SEO Publishing Readiness Calendar',
                'Publishing guardrail',
                'Required',
                'SEO / Management',
                'Review-first',
                'Use this calendar to plan review work only.',
                'No topic is published or indexed from this calendar.',
            ]);

            foreach ($dailyDraftCronMonitor['checks'] as $check) {
                fputcsv($handle, [
                    'Daily Draft Cron Monitor',
                    $check['label'],
                    $check['status'],
                    'SEO / Admin',
                    $dailyDraftCronMonitor['schedule'],
                    $check['detail'],
                    $dailyDraftCronMonitor['guardrail'],
                ]);
            }

            fputcsv($handle, [
                'Daily Draft Cron Setup Pack',
                'DreamHost cron command',
                $dailyDraftCronMonitor['cron_frequency'],
                'Admin / Hosting',
                $dailyDraftCronMonitor['working_directory'],
                $dailyDraftCronMonitor['dreamhost_cron_command'],
                'Manual test: ' . $dailyDraftCronMonitor['manual_test_command'] . ' | Verification: ' . $dailyDraftCronMonitor['verification_window'],
            ]);

            foreach ($actionQueue as $action) {
                fputcsv($handle, [
                    'AI Assistant Action Queue',
                    $action['task'],
                    $action['priority'],
                    $action['owner'] . ' / ' . $action['due'],
                    $action['status'],
                    $action['recommendation'],
                    $action['approval'],
                ]);
            }

            foreach ($roadmap as $item) {
                fputcsv($handle, [
                    '90-Day AI Automation Roadmap',
                    $item['milestone'],
                    $item['phase'],
                    $item['owner'],
                    $item['status'],
                    $item['outcome'],
                    $item['guardrail'],
                ]);
            }

            foreach ($recommendations as $recommendation) {
                fputcsv($handle, [
                    'Automation Roadmap',
                    $recommendation['title'],
                    $recommendation['priority'],
                    $recommendation['owner'],
                    $recommendation['status'],
                    $recommendation['impact'],
                    'Review in admin before action',
                ]);
            }

            foreach ($playbooks as $playbook) {
                fputcsv($handle, [
                    'AI Operations Playbook',
                    $playbook['title'],
                    $playbook['priority'],
                    $playbook['owner'],
                    $playbook['approval'],
                    $playbook['prompt'],
                    $playbook['guardrail'],
                ]);
            }

            foreach ($approvalRegister as $item) {
                fputcsv($handle, [
                    'AI Approval Register',
                    $item['initiative'],
                    $item['status'],
                    $item['owner'],
                    $item['approval_gate'],
                    $item['next_step'],
                    $item['guardrail'],
                ]);
            }

            if (empty($approvalHistory)) {
                fputcsv($handle, [
                    'AI Approval History',
                    'No history recorded yet',
                    '',
                    'Management',
                    '',
                    'History will appear after a manager saves an AI approval decision.',
                    'No automated action',
                ]);
            } else {
                foreach ($approvalHistory as $history) {
                    fputcsv($handle, [
                        'AI Approval History',
                        $history['initiative'],
                        ($history['previous_status'] ?: 'N/A') . ' -> ' . $history['new_status'],
                        $history['changed_by'] ?: 'Admin',
                        $history['changed_at'],
                        $history['management_note'] ?: 'No note recorded',
                        $history['scheduled_for'] ? 'Scheduled for ' . $history['scheduled_for'] : 'No schedule',
                    ]);
                }
            }

            foreach ($connectors as $connector) {
                fputcsv($handle, [
                    'Smart Connector Recommendations',
                    $connector['name'],
                    $connector['phase'] ?? '',
                    ($connector['data_owner'] ?? $connector['category']) . ' / ' . ($connector['approval_gate'] ?? 'Management approval'),
                    $connector['readiness'] ?? 'Advisory only',
                    $connector['recommendation'],
                    $connector['guardrail'] . ' Checklist: ' . implode(' | ', $connector['checklist'] ?? []),
                ]);
            }

            foreach ($connectorPriorityMatrix as $priority) {
                fputcsv($handle, [
                    'Connector Priority Matrix',
                    $priority['name'],
                    'Impact ' . $priority['impact'] . ' / Effort ' . $priority['effort'],
                    $priority['owner'],
                    $priority['decision'],
                    $priority['recommendation'],
                    $priority['guardrail'],
                ]);
            }

            foreach ($connectorReadinessChecklist as $checklist) {
                fputcsv($handle, [
                    'Connector Readiness Checklist',
                    $checklist['connector'],
                    $checklist['risk'],
                    $checklist['owner'],
                    $checklist['readiness'],
                    implode(' | ', $checklist['required_checks']),
                    $checklist['approval_gate'] . ' | ' . $checklist['guardrail'],
                ]);
            }

            foreach ($connectorApprovalTemplates as $template) {
                fputcsv($handle, [
                    'Connector Approval Evidence Template',
                    $template['connector'],
                    $template['risk'],
                    $template['owner'],
                    $template['sign_off_gate'],
                    implode(' | ', $template['required_artifacts']),
                    $template['data_scope'] . ' | ' . $template['rollback_evidence'] . ' | ' . $template['guardrail'],
                ]);
            }

            foreach ($connectorWorkOrderBuilder as $order) {
                fputcsv($handle, [
                    'Connector Rollout Work Order Builder',
                    $order['work_order'],
                    $order['priority'],
                    $order['owner'],
                    $order['phase'],
                    $order['next_step'],
                    $order['approval_packet'] . ' | ' . $order['guardrail'],
                ]);
            }

            foreach ($safeRules as $rule) {
                fputcsv($handle, [
                    'Automation Safety Rules',
                    'Guardrail',
                    '',
                    'All teams',
                    'Active',
                    $rule,
                    'Required',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function updateApproval(Request $request, string $itemKey)
    {
        if (!Schema::hasTable('ai_approval_items')) {
            return redirect()
                ->route('backend_Automation_Center_Index')
                ->with('error_message', 'AI Approval Register database table is not ready. Please run the approved migration first.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Approved,Scheduled,Rejected,On Hold,Active - human approved workflow,Active - review mode,Planning only,Pending management approval,Hold - separate approval required'],
            'scheduled_for' => ['nullable', 'date'],
            'management_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $item = AiApprovalItem::where('key', $itemKey)->firstOrFail();
        $previousStatus = $item->status;
        $adminId = Auth::guard('admin')->id();
        $item->update([
            'status' => $validated['status'],
            'tone' => $this->approvalTone($validated['status']),
            'scheduled_for' => $validated['scheduled_for'] ?? null,
            'management_note' => $validated['management_note'] ?? null,
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
        ]);

        if (Schema::hasTable('ai_approval_histories')) {
            AiApprovalHistory::create([
                'ai_approval_item_id' => $item->id,
                'item_key' => $item->key,
                'initiative' => $item->initiative,
                'previous_status' => $previousStatus,
                'new_status' => $validated['status'],
                'scheduled_for' => $validated['scheduled_for'] ?? null,
                'management_note' => $validated['management_note'] ?? null,
                'changed_by' => $adminId,
                'changed_at' => now(),
            ]);
        }

        return redirect()
            ->route('backend_Automation_Center_Index')
            ->with('success_message', 'AI Approval Register updated for ' . $item->initiative . '.');
    }

    public function generateBacklinkProspects()
    {
        if (!Schema::hasTable('ai_approval_items')) {
            return redirect()
                ->route('backend_Automation_Center_Index')
                ->with('error_message', 'AI Approval Register database table is not ready. Please run the approved migration first.');
        }

        $adminId = Auth::guard('admin')->id();
        $created = 0;
        $updated = 0;

        foreach ($this->backlinkOpportunities() as $index => $opportunity) {
            $key = 'backlink-prospect-' . Str::slug($opportunity['channel']);
            $payload = [
                'initiative' => $opportunity['channel'] . ' prospect review',
                'area' => 'SEO / Authority',
                'status' => 'Pending management approval',
                'owner' => 'Marketing / Management',
                'approval_gate' => 'Approve source quality, NAP consistency, anchor direction, and outreach method',
                'next_step' => $opportunity['next_step'],
                'guardrail' => 'Review-only prospect. No automatic backlinks, submissions, outreach, paid-link claims, fake profiles, or review activity.',
                'route_name' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => $opportunity['risk'] === 'Low' ? 'warning' : 'dark',
                'sort_order' => 130 + ($index * 10),
                'management_note' => 'Example: ' . $opportunity['example']
                    . ' | Authority score: ' . $opportunity['score'] . '/100'
                    . ' | Anchor direction: ' . $opportunity['anchor']
                    . ' | Risk: ' . $opportunity['risk']
                    . ' | Proof required: ' . $opportunity['proof_required'],
            ];

            $item = AiApprovalItem::where('key', $key)->first();
            $previousStatus = $item?->status;
            $item = AiApprovalItem::updateOrCreate(['key' => $key], $payload);

            $item->update([
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            $item->wasRecentlyCreated ? $created++ : $updated++;

            if (Schema::hasTable('ai_approval_histories')) {
                AiApprovalHistory::create([
                    'ai_approval_item_id' => $item->id,
                    'item_key' => $item->key,
                    'initiative' => $item->initiative,
                    'previous_status' => $previousStatus ?: 'Not created',
                    'new_status' => $item->status,
                    'scheduled_for' => null,
                    'management_note' => 'Backlink prospect refreshed for review only. ' . $payload['management_note'],
                    'changed_by' => $adminId,
                    'changed_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('backend_Automation_Center_Index')
            ->with('success_message', "Backlink prospect review queue refreshed. Created {$created}, updated {$updated}. No outreach, submissions, or backlinks were created.");
    }

    public function generateSocialPostApprovalPacket()
    {
        if (!Schema::hasTable('ai_approval_items')) {
            return redirect()
                ->route('backend_Automation_Center_Index')
                ->with('error_message', 'AI Approval Register database table is not ready. Please run the approved migration first.');
        }

        $adminId = Auth::guard('admin')->id();
        $created = 0;
        $updated = 0;

        foreach ($this->socialPostApprovalChannels() as $index => $channel) {
            $key = 'social-post-approval-' . Str::slug($channel['platform']);
            $payload = [
                'initiative' => $channel['platform'] . ' post approval packet',
                'area' => 'Campaign Studio / Local SEO',
                'status' => 'Pending management approval',
                'owner' => 'Marketing / Management',
                'approval_gate' => $channel['approval_gate'],
                'next_step' => $channel['next_step'],
                'guardrail' => 'Review-only approval packet. No Google Business post, social post, message, review, rating, location change, or external account action is performed by Laravel.',
                'route_name' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
                'tone' => 'warning',
                'sort_order' => 90 + ($index * 10),
                'management_note' => 'Recommended CTA: ' . $channel['cta'] . ' | Proof required: ' . $channel['proof_required'],
            ];

            $item = AiApprovalItem::where('key', $key)->first();
            $previousStatus = $item?->status;
            $item = AiApprovalItem::updateOrCreate(['key' => $key], $payload);

            $item->update([
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            $item->wasRecentlyCreated ? $created++ : $updated++;

            if (Schema::hasTable('ai_approval_histories')) {
                AiApprovalHistory::create([
                    'ai_approval_item_id' => $item->id,
                    'item_key' => $item->key,
                    'initiative' => $item->initiative,
                    'previous_status' => $previousStatus ?: 'Not created',
                    'new_status' => $item->status,
                    'scheduled_for' => null,
                    'management_note' => 'Google Business/social approval packet refreshed for manual publishing only. ' . $payload['management_note'],
                    'changed_by' => $adminId,
                    'changed_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('backend_Automation_Center_Index')
            ->with('success_message', "Google Business/social approval packet refreshed. Created {$created}, updated {$updated}. No public post, account connection, or message was sent.");
    }

    public function generateChromeGoogleWorkOrders()
    {
        if (!Schema::hasTable('ai_approval_items')) {
            return redirect()
                ->route('backend_Automation_Center_Index')
                ->with('error_message', 'AI Approval Register database table is not ready. Please run the approved migration first.');
        }

        $adminId = Auth::guard('admin')->id();
        $created = 0;
        $updated = 0;

        foreach ($this->chromeGoogleWorkOrders() as $index => $workOrder) {
            $key = 'chrome-google-work-order-' . Str::slug($workOrder['tool']);
            $payload = [
                'initiative' => $workOrder['tool'] . ' direct access work order',
                'area' => 'Chrome / Google Direct Access',
                'status' => 'Pending management approval',
                'owner' => $workOrder['owner'],
                'approval_gate' => $workOrder['approval_gate'],
                'next_step' => $workOrder['next_step'],
                'guardrail' => $workOrder['guardrail'],
                'route_name' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => $workOrder['tone'],
                'sort_order' => 70 + ($index * 10),
                'management_note' => 'Official URL: ' . $workOrder['url']
                    . ' | Account check: ' . $workOrder['account_check']
                    . ' | Proof required: ' . $workOrder['proof_required'],
            ];

            $item = AiApprovalItem::where('key', $key)->first();
            $previousStatus = $item?->status;
            $item = AiApprovalItem::updateOrCreate(['key' => $key], $payload);

            $item->update([
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            $item->wasRecentlyCreated ? $created++ : $updated++;

            if (Schema::hasTable('ai_approval_histories')) {
                AiApprovalHistory::create([
                    'ai_approval_item_id' => $item->id,
                    'item_key' => $item->key,
                    'initiative' => $item->initiative,
                    'previous_status' => $previousStatus ?: 'Not created',
                    'new_status' => $item->status,
                    'scheduled_for' => null,
                    'management_note' => 'Chrome/Google direct access work order refreshed. ' . $payload['management_note'],
                    'changed_by' => $adminId,
                    'changed_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('backend_Automation_Center_Index')
            ->with('success_message', "Chrome/Google direct access work orders refreshed. Created {$created}, updated {$updated}. No browser login, Google edit, post, account connection, DNS change, or external action was performed.");
    }

    public function prepareCompletionWorkPack()
    {
        if (!Schema::hasTable('ai_approval_items')) {
            return redirect()
                ->route('backend_Automation_Center_Index')
                ->with('error_message', 'AI Approval Register database table is not ready. Please run the approved migration first.');
        }

        $adminId = Auth::guard('admin')->id();
        $created = 0;
        $updated = 0;

        foreach ($this->completionWorkPackItems() as $item) {
            $approvalItem = AiApprovalItem::where('key', $item['key'])->first();
            $previousStatus = $approvalItem?->status;
            $approvalItem = AiApprovalItem::updateOrCreate(['key' => $item['key']], $item['payload']);

            $approvalItem->update([
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            $approvalItem->wasRecentlyCreated ? $created++ : $updated++;

            if (Schema::hasTable('ai_approval_histories')) {
                AiApprovalHistory::create([
                    'ai_approval_item_id' => $approvalItem->id,
                    'item_key' => $approvalItem->key,
                    'initiative' => $approvalItem->initiative,
                    'previous_status' => $previousStatus ?: 'Not created',
                    'new_status' => $approvalItem->status,
                    'scheduled_for' => null,
                    'management_note' => $item['history_note'],
                    'changed_by' => $adminId,
                    'changed_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('backend_Automation_Center_Index')
            ->with('success_message', "Automation completion work pack prepared. Created {$created}, updated {$updated}. It includes backlink review, Google Business/social approval packets, and Chrome/Google work orders only. No backlinks, posts, browser login, account connection, DNS change, Search Console change, GTM publish, or website deployment was performed.");
    }

    public function storeEvidence(Request $request)
    {
        if (!Schema::hasTable('ai_decision_evidence')) {
            return redirect()
                ->route('backend_Automation_Center_Index')
                ->with('error_message', 'Decision Evidence Log database table is not ready. Please run the approved migration first.');
        }

        $validated = $request->validate([
            'decision_key' => ['required', 'string', 'max:120'],
            'decision_title' => ['required', 'string', 'max:180'],
            'status' => ['required', 'string', 'in:In Review,Approved,Scheduled,Completed,Blocked,On Hold'],
            'owner' => ['nullable', 'string', 'max:120'],
            'follow_up_date' => ['nullable', 'date'],
            'evidence_note' => ['required', 'string', 'max:1500'],
            'next_step' => ['nullable', 'string', 'max:1000'],
        ]);

        AiDecisionEvidence::create([
            'decision_key' => $validated['decision_key'],
            'decision_title' => $validated['decision_title'],
            'status' => $validated['status'],
            'owner' => $validated['owner'] ?? null,
            'follow_up_date' => $validated['follow_up_date'] ?? null,
            'evidence_note' => $validated['evidence_note'],
            'next_step' => $validated['next_step'] ?? null,
            'created_by' => Auth::guard('admin')->id(),
        ]);

        return redirect()
            ->route('backend_Automation_Center_Index')
            ->with('success_message', 'Decision evidence saved for ' . $validated['decision_title'] . '.');
    }

    private function count(string $model, array $where = []): int
    {
        $query = $model::query();

        foreach ($where as $column => $value) {
            $query->where($column, $value);
        }

        return $query->count();
    }

    private function completionWorkPackItems(): array
    {
        $items = [];

        foreach ($this->backlinkOpportunities() as $index => $opportunity) {
            $key = 'backlink-prospect-' . Str::slug($opportunity['channel']);
            $managementNote = 'Example: ' . $opportunity['example']
                . ' | Authority score: ' . $opportunity['score'] . '/100'
                . ' | Anchor direction: ' . $opportunity['anchor']
                . ' | Risk: ' . $opportunity['risk']
                . ' | Proof required: ' . $opportunity['proof_required'];

            $items[] = [
                'key' => $key,
                'payload' => [
                    'initiative' => $opportunity['channel'] . ' prospect review',
                    'area' => 'SEO / Authority',
                    'status' => 'Pending management approval',
                    'owner' => 'Marketing / Management',
                    'approval_gate' => 'Approve source quality, NAP consistency, anchor direction, and outreach method',
                    'next_step' => $opportunity['next_step'],
                    'guardrail' => 'Review-only prospect. No automatic backlinks, submissions, outreach, paid-link claims, fake profiles, or review activity.',
                    'route_name' => 'backend_Seo_Automation_Index',
                    'permission' => 'seo_automation.view',
                    'tone' => $opportunity['risk'] === 'Low' ? 'warning' : 'dark',
                    'sort_order' => 130 + ($index * 10),
                    'management_note' => $managementNote,
                ],
                'history_note' => 'Completion work pack refreshed backlink prospect for review only. ' . $managementNote,
            ];
        }

        foreach ($this->socialPostApprovalChannels() as $index => $channel) {
            $key = 'social-post-approval-' . Str::slug($channel['platform']);
            $managementNote = 'Recommended CTA: ' . $channel['cta'] . ' | Proof required: ' . $channel['proof_required'];

            $items[] = [
                'key' => $key,
                'payload' => [
                    'initiative' => $channel['platform'] . ' post approval packet',
                    'area' => 'Campaign Studio / Local SEO',
                    'status' => 'Pending management approval',
                    'owner' => 'Marketing / Management',
                    'approval_gate' => $channel['approval_gate'],
                    'next_step' => $channel['next_step'],
                    'guardrail' => 'Review-only approval packet. No Google Business post, social post, message, review, rating, location change, or external account action is performed by Laravel.',
                    'route_name' => 'backend_Campaign_Studio_Index',
                    'permission' => 'campaign_studio.view',
                    'tone' => 'warning',
                    'sort_order' => 90 + ($index * 10),
                    'management_note' => $managementNote,
                ],
                'history_note' => 'Completion work pack refreshed Google Business/social approval packet for manual publishing only. ' . $managementNote,
            ];
        }

        foreach ($this->chromeGoogleWorkOrders() as $index => $workOrder) {
            $key = 'chrome-google-work-order-' . Str::slug($workOrder['tool']);
            $managementNote = 'Official URL: ' . $workOrder['url']
                . ' | Account check: ' . $workOrder['account_check']
                . ' | Proof required: ' . $workOrder['proof_required'];

            $items[] = [
                'key' => $key,
                'payload' => [
                    'initiative' => $workOrder['tool'] . ' direct access work order',
                    'area' => 'Chrome / Google Direct Access',
                    'status' => 'Pending management approval',
                    'owner' => $workOrder['owner'],
                    'approval_gate' => $workOrder['approval_gate'],
                    'next_step' => $workOrder['next_step'],
                    'guardrail' => $workOrder['guardrail'],
                    'route_name' => 'backend_Automation_Center_Index',
                    'permission' => 'automation_center.view',
                    'tone' => $workOrder['tone'],
                    'sort_order' => 70 + ($index * 10),
                    'management_note' => $managementNote,
                ],
                'history_note' => 'Completion work pack refreshed Chrome/Google direct access work order. ' . $managementNote,
            ];
        }

        return $items;
    }

    private function readinessScore(?bool $dailySeoEnabled, mixed $campaignApiKey, int $openFollowUps, int $emailFailures, bool $sitemapExists): int
    {
        $score = 55;

        if ($dailySeoEnabled) {
            $score += 10;
        }

        if (filled($campaignApiKey)) {
            $score += 15;
        }

        if ($openFollowUps === 0) {
            $score += 10;
        }

        if ($emailFailures === 0) {
            $score += 5;
        }

        if ($sitemapExists) {
            $score += 5;
        }

        return max(0, min(100, $score));
    }

    private function automationRecommendations(int $openFollowUps, int $queuedTopics, int $emailFailures): array
    {
        return [
            [
                'title' => 'AI Lead Triage and Staff Assignment',
                'priority' => $openFollowUps > 0 ? 'High' : 'Medium',
                'impact' => 'Route high-intent Saudi enquiries to Sales, Operations, HR, or Vendor Review by domain, city, service, and score.',
                'owner' => 'Sales / Operations',
                'status' => $openFollowUps > 0 ? 'Ready to use from CRM Leads' : 'Monitoring',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'title' => 'Follow-Up SLA Automation',
                'priority' => 'High',
                'impact' => 'Flag leads and bookings that need same-day response, quotation follow-up, or management escalation.',
                'owner' => 'CRM Team',
                'status' => $openFollowUps > 0 ? 'Attention required' : 'Healthy',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'title' => 'SEO Draft and Arabic Readiness Review',
                'priority' => $queuedTopics > 0 ? 'Medium' : 'Low',
                'impact' => 'Keep English and Arabic SEO drafts in review mode before publishing to protect brand quality and search structure.',
                'owner' => 'Marketing',
                'status' => $queuedTopics . ' queued topic(s)',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Email Delivery and Failed Job Watch',
                'priority' => $emailFailures > 0 ? 'High' : 'Medium',
                'impact' => 'Protect lead response speed by monitoring failed notifications and retry needs.',
                'owner' => 'Admin / IT',
                'status' => $emailFailures > 0 ? $emailFailures . ' failure(s) today' : 'No failures today',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
            ],
            [
                'title' => 'Backlink Prospect Review Queue',
                'priority' => 'Medium',
                'impact' => 'Build authority through reviewed citations, partner mentions, project case studies, and directory listings. No automatic spam outreach.',
                'owner' => 'Marketing / Management',
                'status' => 'Human approval required',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
        ];
    }

    private function aiAssistantPanels(?SeoAutomationSetting $settings, int $openFollowUps, int $draftBlogCount): array
    {
        return [
            [
                'title' => 'Sales AI Assistant',
                'description' => 'Summarize enquiries, detect client intent, suggest next action, and draft professional replies for approval.',
                'signal' => $openFollowUps > 0 ? $openFollowUps . ' pending follow-up(s)' : 'Lead queue under control',
                'tone' => $openFollowUps > 0 ? 'warning' : 'success',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'title' => 'SEO AI Assistant',
                'description' => 'Recommend English and Arabic SEO improvements, draft topics, FAQ ideas, and safe content checks.',
                'signal' => $settings?->languageLabel() ?? 'SEO language mode not configured',
                'tone' => 'primary',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Campaign Assistant',
                'description' => 'Create premium campaign angles for facility management, manpower, maintenance, and Jeddah corporate services.',
                'signal' => config('campaign_studio.api_key') ? 'AI config ready' : 'Needs API key',
                'tone' => config('campaign_studio.api_key') ? 'success' : 'warning',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'title' => 'Content Review Assistant',
                'description' => 'Keep generated drafts noindex until reviewed, edited, and approved by management.',
                'signal' => $draftBlogCount . ' draft(s) awaiting review',
                'tone' => $draftBlogCount > 0 ? 'warning' : 'success',
                'route' => 'backend_Blogs_Index',
                'permission' => 'blogs.view',
            ],
        ];
    }

    private function aiActionQueue(int $openFollowUps, int $queuedTopics, int $draftBlogCount, int $emailFailures, int $automationReadinessScore): array
    {
        return [
            [
                'task' => 'Respond to priority client follow-ups',
                'source' => 'CRM Leads / Sales',
                'priority' => $openFollowUps > 0 ? 'High' : 'Medium',
                'owner' => 'Sales Coordinator',
                'due' => $openFollowUps > 0 ? 'Today' : 'Daily review',
                'approval' => 'Human reply approval',
                'status' => $openFollowUps > 0 ? "{$openFollowUps} item(s) waiting" : 'Queue controlled',
                'recommendation' => 'Use lead score, intent, service, city, and missing-information checks before WhatsApp, email, or quotation follow-up.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'task' => 'Review SEO drafts and authority opportunities',
                'source' => 'SEO Automation',
                'priority' => ($queuedTopics > 0 || $draftBlogCount > 0) ? 'High' : 'Medium',
                'owner' => 'SEO / Marketing',
                'due' => $draftBlogCount > 0 ? 'Before publishing' : 'Weekly',
                'approval' => 'Management content approval',
                'status' => "{$queuedTopics} queued topic(s), {$draftBlogCount} draft(s)",
                'recommendation' => 'Generate or review one safe draft at a time, then evaluate citation and backlink opportunities manually.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'task' => 'Clear email delivery risk',
                'source' => 'System Reliability',
                'priority' => $emailFailures > 0 ? 'High' : 'Low',
                'owner' => 'Admin / IT',
                'due' => $emailFailures > 0 ? 'Immediate' : 'Weekly audit',
                'approval' => 'Admin retry approval',
                'status' => $emailFailures > 0 ? "{$emailFailures} failure(s) today" : 'Healthy',
                'recommendation' => 'Retry or investigate unresolved lead notification failures before scaling automation.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
            ],
            [
                'task' => 'Monitor PSFM multi-site health',
                'source' => 'Premium / PSFM-SA / PSFMBD',
                'priority' => 'Medium',
                'owner' => 'Web Admin',
                'due' => 'Weekly',
                'approval' => 'No publish action',
                'status' => 'Health review recommended',
                'recommendation' => 'Check home, robots, sitemap, GA status, and site notes for all three PSFM domains.',
                'route' => 'backend_Multi_Site_Index',
                'permission' => 'multi_site.view',
            ],
            [
                'task' => 'Prepare smart connector rollout brief',
                'source' => 'Future Integrations',
                'priority' => $automationReadinessScore >= 75 ? 'Medium' : 'Low',
                'owner' => 'Management / IT',
                'due' => 'After approval',
                'approval' => 'Separate connector approval',
                'status' => 'Planning only',
                'recommendation' => 'Map OpenAI, Apollo, Demandbase, Actively, Close, Sales, Notion, Linear, GitHub, Vercel, Network Solutions, and Data Visualization use cases before any external sync.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
        ];
    }

    private function aiAutomationRoadmap(int $openFollowUps, int $queuedTopics, int $draftBlogCount, int $emailFailures, int $automationReadinessScore): array
    {
        return [
            [
                'phase' => 'Phase 1 / 0-30 days',
                'milestone' => 'Stabilize CRM response and AI review discipline',
                'owner' => 'Sales Coordinator / Admin',
                'status' => $openFollowUps > 0 ? 'Start with pending follow-ups' : 'Ready for daily rhythm',
                'outcome' => 'Use CRM AI summaries, lead scoring, follow-up dates, and approved reply drafts to protect same-day response quality.',
                'guardrail' => 'No AI reply is sent without staff approval.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
                'tone' => $openFollowUps > 0 ? 'warning' : 'success',
            ],
            [
                'phase' => 'Phase 1 / 0-30 days',
                'milestone' => 'Protect SEO draft quality and English/Arabic review',
                'owner' => 'SEO / Marketing',
                'status' => ($queuedTopics + $draftBlogCount) > 0 ? 'Content review active' : 'Queue ready to reload',
                'outcome' => 'Generate controlled noindex drafts, optimize safe English fields, review Arabic readiness, and publish only after management approval.',
                'guardrail' => 'No slug, canonical, sitemap, redirect, or publish-status change from this roadmap.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => ($queuedTopics + $draftBlogCount) > 0 ? 'primary' : 'secondary',
            ],
            [
                'phase' => 'Phase 2 / 31-60 days',
                'milestone' => 'Build executive KPI reporting from current admin data',
                'owner' => 'Management / Admin',
                'status' => $automationReadinessScore >= 75 ? 'Ready for dashboard definition' : 'Define KPI rules first',
                'outcome' => 'Convert export-ready signals into management views for leads by source, SEO backlog, follow-up risk, and email reliability.',
                'guardrail' => 'Use aggregated reporting and protect private lead data.',
                'route' => 'backend_Automation_Center_Report_View',
                'permission' => 'automation_center.view',
                'tone' => $automationReadinessScore >= 75 ? 'success' : 'warning',
            ],
            [
                'phase' => 'Phase 2 / 31-60 days',
                'milestone' => 'Prepare connector field mapping before external sync',
                'owner' => 'IT / Sales / Operations',
                'status' => 'Planning only',
                'outcome' => 'Map Apollo, Demandbase, Actively, Close, Sales, Notion, Linear, GitHub, and Data Visualization use cases before enabling any connector.',
                'guardrail' => 'No connector sync, data export, or bulk outreach until separately approved.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'secondary',
            ],
            [
                'phase' => 'Phase 3 / 61-90 days',
                'milestone' => 'Review HR, hosting, and domain governance options',
                'owner' => 'Management / HR / IT',
                'status' => 'Hold for separate approval',
                'outcome' => 'Evaluate BrightHire for recruitment intelligence and Vercel/Network Solutions only for governed future workflows.',
                'guardrail' => 'No candidate sync, DNS change, hosting change, or verification action from this admin page.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'dark',
            ],
            [
                'phase' => 'Continuous',
                'milestone' => 'Maintain automation safety and delivery reliability',
                'owner' => 'Admin / IT',
                'status' => $emailFailures > 0 ? 'Email risk needs review' : 'Monitor weekly',
                'outcome' => 'Keep email failures, failed jobs, form delivery, sitemap status, and public route health visible before scaling automation.',
                'guardrail' => 'No SMTP provider, DNS, or public route change without a separate deployment approval.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
                'tone' => $emailFailures > 0 ? 'danger' : 'success',
            ],
        ];
    }

    private function managementDecisionCenter(
        array $approvalRegister,
        array $connectorPriorityMatrix,
        array $roadmap,
        int $openFollowUps,
        int $emailFailures,
        int $draftBlogCount
    ): array {
        $pendingApprovalCount = count(array_filter($approvalRegister, function (array $item): bool {
            $status = strtolower((string) ($item['status'] ?? ''));

            return str_contains($status, 'pending') || str_contains($status, 'planning') || str_contains($status, 'hold');
        }));

        $topConnector = collect($connectorPriorityMatrix)->sortByDesc('priority_score')->first() ?? [
            'name' => 'Connector planning',
            'decision' => 'Review manually',
            'owner' => 'Management',
            'guardrail' => 'Separate approval required.',
        ];

        $firstRoadmap = $roadmap[0] ?? [
            'milestone' => 'Review automation roadmap',
            'owner' => 'Management',
            'status' => 'Review recommended',
            'guardrail' => 'No automatic action.',
        ];

        return [
            [
                'key' => 'ai-governance-approval',
                'decision' => 'Approve or schedule AI governance items',
                'priority' => $pendingApprovalCount > 0 ? 'High' : 'Medium',
                'owner' => 'Management',
                'status' => $pendingApprovalCount . ' item(s) need decision review',
                'next_step' => 'Use the AI Approval Register to approve, schedule, reject, or hold each initiative with a management note.',
                'guardrail' => 'Changing the register does not connect tools, publish content, or send messages.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.manage',
                'tone' => $pendingApprovalCount > 0 ? 'warning' : 'success',
            ],
            [
                'key' => 'crm-response-action',
                'decision' => 'Confirm the next CRM and operations response action',
                'priority' => $openFollowUps > 0 ? 'High' : 'Medium',
                'owner' => 'Sales Coordinator',
                'status' => $openFollowUps > 0 ? $openFollowUps . ' follow-up item(s) pending' : 'Follow-up queue controlled',
                'next_step' => 'Review lead intent, service, city, missing information, and reply draft before WhatsApp, email, or quotation action.',
                'guardrail' => 'No AI reply or client contact is automatic.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
                'tone' => $openFollowUps > 0 ? 'danger' : 'success',
            ],
            [
                'key' => 'seo-draft-review',
                'decision' => 'Review SEO draft and safe optimization queue',
                'priority' => $draftBlogCount > 0 ? 'High' : 'Medium',
                'owner' => 'SEO / Marketing',
                'status' => $draftBlogCount . ' draft(s) waiting for review',
                'next_step' => 'Review noindex drafts, safe English fields, Arabic readiness, internal links, and claims before publishing.',
                'guardrail' => 'No slug, canonical, route, sitemap, redirect, or publish-status change from this decision card.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => $draftBlogCount > 0 ? 'warning' : 'primary',
            ],
            [
                'key' => 'connector-planning-candidate',
                'decision' => 'Select next connector planning candidate',
                'priority' => 'Medium',
                'owner' => (string) ($topConnector['owner'] ?? 'Management'),
                'status' => (string) ($topConnector['decision'] ?? 'Planning review'),
                'next_step' => 'Start with ' . ($topConnector['name'] ?? 'the highest-scored connector group') . ' only after field mapping and approval rules are documented.',
                'guardrail' => (string) ($topConnector['guardrail'] ?? 'No connector sync without approval.'),
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'secondary',
            ],
            [
                'key' => 'email-delivery-reliability',
                'decision' => 'Protect email delivery before scaling automation',
                'priority' => $emailFailures > 0 ? 'High' : 'Low',
                'owner' => 'Admin / IT',
                'status' => $emailFailures > 0 ? $emailFailures . ' email failure(s) today' : 'Email delivery monitor stable',
                'next_step' => 'Investigate failed notifications before increasing automated reminders, reports, or admin alerts.',
                'guardrail' => 'No SMTP provider or DNS change without separate deployment approval.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
                'tone' => $emailFailures > 0 ? 'danger' : 'success',
            ],
            [
                'key' => 'roadmap-progress',
                'decision' => 'Keep 90-day roadmap moving',
                'priority' => 'Medium',
                'owner' => (string) ($firstRoadmap['owner'] ?? 'Management'),
                'status' => (string) ($firstRoadmap['status'] ?? 'Review recommended'),
                'next_step' => 'Use the current roadmap milestone: ' . ($firstRoadmap['milestone'] ?? 'Review automation roadmap') . '.',
                'guardrail' => (string) ($firstRoadmap['guardrail'] ?? 'No automatic action.'),
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'primary',
            ],
        ];
    }

    private function aiDecisionEvidence(int $limit = 8): array
    {
        if (!Schema::hasTable('ai_decision_evidence')) {
            return [];
        }

        return AiDecisionEvidence::query()
            ->latest('created_at')
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (AiDecisionEvidence $evidence): array => [
                'decision_key' => $evidence->decision_key,
                'decision_title' => $evidence->decision_title,
                'status' => $evidence->status,
                'owner' => $evidence->owner,
                'follow_up_date' => $evidence->follow_up_date?->format('Y-m-d'),
                'evidence_note' => $evidence->evidence_note,
                'next_step' => $evidence->next_step,
                'created_by' => $evidence->created_by ? 'Admin #' . $evidence->created_by : 'Admin',
                'created_at' => $evidence->created_at?->diffForHumans() ?? 'Recently',
            ])
            ->all();
    }

    private function aiDecisionEvidenceSummary(): array
    {
        if (!Schema::hasTable('ai_decision_evidence')) {
            return [
                [
                    'label' => 'Evidence table',
                    'value' => 0,
                    'tone' => 'secondary',
                    'description' => 'Evidence table is waiting for migration.',
                    'guardrail' => 'No public action.',
                ],
            ];
        }

        $today = now()->toDateString();
        $nextSevenDays = now()->addDays(7)->toDateString();

        $total = AiDecisionEvidence::count();
        $overdue = AiDecisionEvidence::whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', '<', $today)
            ->whereNotIn('status', ['Completed', 'Blocked'])
            ->count();
        $upcoming = AiDecisionEvidence::whereNotNull('follow_up_date')
            ->whereBetween('follow_up_date', [$today, $nextSevenDays])
            ->whereNotIn('status', ['Completed', 'Blocked'])
            ->count();
        $completed = AiDecisionEvidence::where('status', 'Completed')->count();
        $blocked = AiDecisionEvidence::whereIn('status', ['Blocked', 'On Hold'])->count();
        $openReview = AiDecisionEvidence::whereIn('status', ['In Review', 'Approved', 'Scheduled'])->count();

        return [
            [
                'label' => 'Evidence Notes',
                'value' => $total,
                'tone' => $total > 0 ? 'primary' : 'secondary',
                'description' => 'Total internal evidence notes recorded against Automation Center decisions.',
                'guardrail' => 'Internal admin record only.',
            ],
            [
                'label' => 'Overdue Follow-ups',
                'value' => $overdue,
                'tone' => $overdue > 0 ? 'danger' : 'success',
                'description' => 'Follow-up dates before today that are not completed or blocked.',
                'guardrail' => 'Escalate manually; no automatic notification is sent.',
            ],
            [
                'label' => 'Next 7 Days',
                'value' => $upcoming,
                'tone' => $upcoming > 0 ? 'warning' : 'success',
                'description' => 'Evidence items scheduled for review in the next seven days.',
                'guardrail' => 'Review in admin before action.',
            ],
            [
                'label' => 'Open Decisions',
                'value' => $openReview,
                'tone' => $openReview > 0 ? 'warning' : 'success',
                'description' => 'Evidence items still in review, approved, or scheduled status.',
                'guardrail' => 'Human approval remains required.',
            ],
            [
                'label' => 'Completed',
                'value' => $completed,
                'tone' => 'success',
                'description' => 'Evidence items marked completed by management.',
                'guardrail' => 'Completion note does not publish or sync externally.',
            ],
            [
                'label' => 'Blocked / On Hold',
                'value' => $blocked,
                'tone' => $blocked > 0 ? 'dark' : 'secondary',
                'description' => 'Evidence items blocked or held for separate approval.',
                'guardrail' => 'Separate approval required before action.',
            ],
        ];
    }

    private function aiApprovalRegister(): array
    {
        if (Schema::hasTable('ai_approval_items')) {
            $this->ensureAiApprovalDefaults();

            return AiApprovalItem::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (AiApprovalItem $item): array => [
                    'key' => $item->key,
                    'initiative' => $item->initiative,
                    'area' => $item->area,
                    'status' => $item->status,
                    'owner' => $item->owner,
                    'approval_gate' => $item->approval_gate,
                    'next_step' => $item->next_step,
                    'guardrail' => $item->guardrail,
                    'route' => $item->route_name,
                    'permission' => $item->permission,
                    'tone' => $this->approvalTone($item->status ?: $item->tone),
                    'scheduled_for' => $item->scheduled_for?->format('Y-m-d'),
                    'management_note' => $item->management_note,
                    'reviewed_at' => $item->reviewed_at?->diffForHumans(),
                ])
                ->all();
        }

        return $this->defaultAiApprovalItems();
    }

    private function aiApprovalHistory(int $limit = 8): array
    {
        if (!Schema::hasTable('ai_approval_histories')) {
            return [];
        }

        return AiApprovalHistory::query()
            ->latest('changed_at')
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (AiApprovalHistory $history): array => [
                'initiative' => $history->initiative,
                'previous_status' => $history->previous_status,
                'new_status' => $history->new_status,
                'scheduled_for' => $history->scheduled_for?->format('Y-m-d'),
                'management_note' => $history->management_note,
                'changed_by' => $history->changed_by ? 'Admin #' . $history->changed_by : 'Admin',
                'changed_at' => $history->changed_at?->diffForHumans() ?? 'Recently',
            ])
            ->all();
    }

    private function defaultAiApprovalItems(): array
    {
        return [
            [
                'key' => 'crm-ai-lead-review',
                'initiative' => 'Direct CRM AI lead review',
                'area' => 'Sales / CRM',
                'status' => 'Active - human approved workflow',
                'owner' => 'Sales Coordinator',
                'approval_gate' => 'Staff reviews AI summary before client contact',
                'next_step' => 'Continue using Generate Reply and Approve/Send as manual workflow controls.',
                'guardrail' => 'No AI reply is sent automatically.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
                'tone' => 'success',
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
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => 'primary',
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
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'tone' => 'warning',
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
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'secondary',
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
                'route' => 'backend_Automation_Center_Report_View',
                'permission' => 'automation_center.view',
                'tone' => 'secondary',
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
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'tone' => 'dark',
            ],
        ];
    }

    private function ensureAiApprovalDefaults(): void
    {
        $now = now();

        foreach ($this->defaultAiApprovalItems() as $index => $item) {
            AiApprovalItem::query()->updateOrCreate(
                ['key' => $item['key']],
                [
                    'initiative' => $item['initiative'],
                    'area' => $item['area'],
                    'owner' => $item['owner'],
                    'approval_gate' => $item['approval_gate'],
                    'next_step' => $item['next_step'],
                    'guardrail' => $item['guardrail'],
                    'route_name' => $item['route'],
                    'permission' => $item['permission'],
                    'sort_order' => ($index + 1) * 10,
                    'created_at' => $now,
                ]
            );
        }
    }

    private function approvalTone(string $status): string
    {
        return match ($status) {
            'Approved', 'Active - human approved workflow', 'Active - review mode' => 'success',
            'Scheduled' => 'primary',
            'Rejected', 'On Hold', 'Hold - separate approval required' => 'dark',
            'Pending management approval', 'Pending' => 'warning',
            default => 'secondary',
        };
    }

    private function aiOperationsPlaybooks(): array
    {
        return [
            [
                'title' => 'Sales Lead Qualification Prompt',
                'category' => 'Sales AI',
                'priority' => 'High',
                'owner' => 'Sales Coordinator',
                'approval' => 'Approve reply before WhatsApp or email',
                'prompt' => 'Summarize the client requirement, classify service intent, identify missing details, score urgency, and draft a concise PSFM reply requesting site, scope, and timing.',
                'guardrail' => 'Never send AI text directly to a client without staff review.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'title' => 'SEO Content Review Prompt',
                'category' => 'SEO AI',
                'priority' => 'High',
                'owner' => 'SEO / Marketing',
                'approval' => 'Management content approval',
                'prompt' => 'Review the draft for Saudi facility management intent, English and Arabic clarity, safe claims, CTA quality, FAQ usefulness, and noindex review status.',
                'guardrail' => 'Do not change slugs, canonicals, sitemap, redirects, or publish status from the playbook.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Operations Service Scope Prompt',
                'category' => 'Operations AI',
                'priority' => 'Medium',
                'owner' => 'Operations Supervisor',
                'approval' => 'Supervisor validates scope',
                'prompt' => 'Convert the service request into scope items, site visit questions, safety notes, manpower needs, materials assumptions, and quotation preparation checklist.',
                'guardrail' => 'Do not promise availability, price, or dispatch time until operations confirms.',
                'route' => 'backend_Service_Booking_Index',
                'permission' => 'service_bookings.view',
            ],
            [
                'title' => 'HR Screening Prompt',
                'category' => 'HR AI',
                'priority' => 'Medium',
                'owner' => 'HR Manager',
                'approval' => 'HR approves shortlist',
                'prompt' => 'Summarize candidate experience, role fit, missing documents, language readiness, and recommended screening questions for manpower recruitment.',
                'guardrail' => 'Keep candidate data inside PSFM admin and do not sync to BrightHire or external tools without privacy approval.',
                'route' => 'backend_Job_Apply_Index',
                'permission' => 'job_applications.view',
            ],
            [
                'title' => 'Connector Rollout Brief Prompt',
                'category' => 'Connector Planning',
                'priority' => 'Medium',
                'owner' => 'Management / IT',
                'approval' => 'Separate connector approval',
                'prompt' => 'Prepare a one-page rollout brief for Apollo, Demandbase, Actively, Close, Notion, Linear, GitHub, Vercel, Network Solutions, and Data Visualization with purpose, fields, owner, risk, and approval gate.',
                'guardrail' => 'No external sync, DNS change, hosting change, or bulk outreach from this admin page.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
        ];
    }

    private function aiEvidenceSlaBoard(
        array $decisionEvidenceSummary,
        int $draftBlogCount,
        int $emailFailures,
        array $connectorPriorityMatrix
    ): array {
        $summaryValue = function (string $label) use ($decisionEvidenceSummary): int {
            return (int) (collect($decisionEvidenceSummary)->firstWhere('label', $label)['value'] ?? 0);
        };

        $overdue = $summaryValue('Overdue Follow-ups');
        $upcoming = $summaryValue('Next 7 Days');
        $open = $summaryValue('Open Decisions');
        $highRiskConnectors = count(array_filter($connectorPriorityMatrix, function (array $connector): bool {
            return strtolower((string) ($connector['risk'] ?? '')) === 'high';
        }));

        $items = [
            [
                'title' => 'Close overdue evidence follow-ups',
                'priority' => $overdue > 0 ? 'High' : 'Monitor',
                'tone' => $overdue > 0 ? 'danger' : 'success',
                'owner' => 'Management / Admin',
                'due' => $overdue > 0 ? 'Today' : 'Weekly review',
                'status' => $overdue . ' overdue item(s)',
                'action' => $overdue > 0
                    ? 'Update each overdue item as completed, blocked, or rescheduled with a clear owner.'
                    : 'Keep evidence follow-up dates current and record proof after each decision.',
                'proof' => 'Updated evidence note, owner, status, and next follow-up date',
                'guardrail' => 'SLA board is advisory only and does not send reminders or change records automatically.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $overdue > 0 ? 98 : 40,
            ],
            [
                'title' => 'Review upcoming decision evidence',
                'priority' => $upcoming > 0 ? 'Medium' : 'Monitor',
                'tone' => $upcoming > 0 ? 'warning' : 'success',
                'owner' => 'Management',
                'due' => 'Next 7 days',
                'status' => $upcoming . ' upcoming item(s)',
                'action' => 'Check scheduled evidence items before the follow-up date and confirm whether the decision should continue, close, or hold.',
                'proof' => 'Management note with reviewed status',
                'guardrail' => 'No external notification, connector action, or public content change is triggered.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $upcoming > 0 ? 74 : 35,
            ],
            [
                'title' => 'Resolve open AI approval decisions',
                'priority' => $open > 0 ? 'Medium' : 'Monitor',
                'tone' => $open > 0 ? 'warning' : 'success',
                'owner' => 'Management',
                'due' => $open > 0 ? 'This week' : 'Monthly review',
                'status' => $open . ' open decision(s)',
                'action' => 'Confirm whether each open AI, connector, backlink, or operations item is approved, scheduled, blocked, or closed.',
                'proof' => 'Saved approval status and management note',
                'guardrail' => 'Human approval is required; the board does not approve or publish anything.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $open > 0 ? 70 : 34,
            ],
            [
                'title' => 'Clear SEO draft review evidence',
                'priority' => $draftBlogCount > 0 ? 'High' : 'Monitor',
                'tone' => $draftBlogCount > 0 ? 'danger' : 'secondary',
                'owner' => 'SEO / Marketing',
                'due' => $draftBlogCount > 0 ? 'Before publish approval' : 'Before next draft cycle',
                'status' => $draftBlogCount . ' generated draft(s)',
                'action' => $draftBlogCount > 0
                    ? 'Review generated drafts, confirm language readiness, claims, CTA, and noindex status, then record evidence.'
                    : 'Keep the next approved topic queue documented before generating more drafts.',
                'proof' => 'Draft review note and safe publish decision',
                'guardrail' => 'No slug, canonical, sitemap, redirect, index, or publish-status change from the SLA board.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'score' => $draftBlogCount > 0 ? 88 : 45,
            ],
            [
                'title' => 'Document connector governance evidence',
                'priority' => $highRiskConnectors > 0 ? 'High' : 'Medium',
                'tone' => $highRiskConnectors > 0 ? 'danger' : 'warning',
                'owner' => 'Management / IT',
                'due' => 'Before connector login',
                'status' => $highRiskConnectors . ' high-risk connector group(s)',
                'action' => 'Document business purpose, owner, approved fields, retention limit, rollback plan, and privacy scope before any connector setup.',
                'proof' => 'Connector approval evidence template completed',
                'guardrail' => 'No API key, OAuth login, webhook, data export, DNS, Vercel, or GitHub action is triggered.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $highRiskConnectors > 0 ? 86 : 58,
            ],
        ];

        if ($emailFailures > 0) {
            $items[] = [
                'title' => 'Record email delivery failure decision',
                'priority' => 'High',
                'tone' => 'danger',
                'owner' => 'Admin / IT',
                'due' => 'Today',
                'status' => $emailFailures . ' failure(s) today',
                'action' => 'Review failed notifications and record retry, resolve, or escalation decision before scaling automation.',
                'proof' => 'Failure review note and retry/resolve decision',
                'guardrail' => 'No SMTP, DNS, or provider change is made from this board.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
                'score' => 90,
            ];
        }

        usort($items, fn (array $a, array $b): int => ($b['score'] <=> $a['score']));

        return array_slice($items, 0, 6);
    }

    private function aiOperationsRiskRegister(
        int $openFollowUps,
        int $queuedTopics,
        int $draftBlogCount,
        int $emailFailures,
        int $automationReadinessScore,
        array $evidenceSummary,
        array $connectorPriorityMatrix
    ): array {
        $summaryValue = function (string $label) use ($evidenceSummary): int {
            $item = collect($evidenceSummary)->firstWhere('label', $label);

            return (int) ($item['value'] ?? 0);
        };

        $overdueEvidence = $summaryValue('Overdue Follow-ups');
        $upcomingEvidence = $summaryValue('Next 7 Days');
        $highRiskConnectors = count(array_filter($connectorPriorityMatrix, function (array $connector): bool {
            return strtolower((string) ($connector['risk'] ?? '')) === 'high';
        }));
        $topConnector = collect($connectorPriorityMatrix)->sortByDesc('priority_score')->first();

        $risks = [
            [
                'risk' => 'Lead response delay',
                'level' => $openFollowUps > 0 ? 'High' : 'Low',
                'owner' => 'Sales Coordinator',
                'status' => $openFollowUps > 0 ? $openFollowUps . ' follow-up item(s) pending' : 'Follow-up queue controlled',
                'mitigation' => 'Review genuine enquiries daily, confirm service intent, and schedule WhatsApp, email, or quotation follow-up manually.',
                'guardrail' => 'No AI reply is sent automatically.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'risk' => 'SEO review backlog',
                'level' => $draftBlogCount > 0 ? 'High' : ($queuedTopics > 0 ? 'Medium' : 'Low'),
                'owner' => 'SEO / Marketing',
                'status' => $draftBlogCount . ' draft(s), ' . $queuedTopics . ' queued topic(s)',
                'mitigation' => 'Review generated drafts, safe English fields, Arabic readiness, claims, and internal links before publishing.',
                'guardrail' => 'No slug, canonical, route, sitemap, redirect, or publish-status change from this register.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'risk' => 'Evidence follow-up slippage',
                'level' => $overdueEvidence > 0 ? 'High' : ($upcomingEvidence > 0 ? 'Medium' : 'Low'),
                'owner' => 'Management',
                'status' => $overdueEvidence . ' overdue, ' . $upcomingEvidence . ' due in seven days',
                'mitigation' => 'Close completed evidence notes, reschedule open reviews, and keep blocked items visible for management.',
                'guardrail' => 'Evidence notes are internal admin records only.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'risk' => 'Email delivery reliability',
                'level' => $emailFailures > 0 ? 'High' : 'Low',
                'owner' => 'Admin / IT',
                'status' => $emailFailures > 0 ? $emailFailures . ' failure(s) today' : 'Delivery monitor stable',
                'mitigation' => 'Review failed notifications before increasing automated reports, reminders, or lead alerts.',
                'guardrail' => 'No SMTP provider or DNS change from this register.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
            ],
            [
                'risk' => 'Connector data governance',
                'level' => $highRiskConnectors > 0 ? 'High' : 'Medium',
                'owner' => 'Management / IT',
                'status' => $highRiskConnectors . ' high-risk connector group(s)',
                'mitigation' => 'Document field mapping, approval gates, data owner, and rollback plan before any connector sync. Start with ' . (string) ($topConnector['name'] ?? 'the highest-priority approved connector') . '.',
                'guardrail' => 'No connector sync, export, or account change is triggered here.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'risk' => 'Automation readiness gap',
                'level' => $automationReadinessScore < 75 ? 'Medium' : 'Low',
                'owner' => 'Management',
                'status' => $automationReadinessScore . '% readiness score',
                'mitigation' => 'Use the action queue and 90-day roadmap to close high-priority review, content, and delivery gaps first.',
                'guardrail' => 'No auto-publish, auto-outreach, or external sync is enabled by this score.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'risk' => 'Infrastructure governance',
                'level' => 'Medium',
                'owner' => 'IT / Management',
                'status' => 'Hosting, DNS, and domain tasks held for separate approval',
                'mitigation' => 'Keep Vercel, Network Solutions, DNS, hosting, and verification changes in separate backup-first work orders.',
                'guardrail' => 'No DNS, hosting, verification, or deployment target is changed from Automation Center.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
        ];

        return array_map(function (array $risk): array {
            $risk['tone'] = match ($risk['level']) {
                'High' => 'danger',
                'Medium' => 'warning',
                default => 'success',
            };

            return $risk;
        }, $risks);
    }

    private function managementRecommendationQueue(
        int $openFollowUps,
        int $queuedTopics,
        int $draftBlogCount,
        int $emailFailures,
        int $automationReadinessScore,
        array $riskRegister,
        array $connectorPriorityMatrix
    ): array {
        $highRiskCount = count(array_filter($riskRegister, fn (array $risk): bool => ($risk['level'] ?? '') === 'High'));
        $topConnector = collect($connectorPriorityMatrix)->sortByDesc('priority_score')->first();

        $queue = [
            [
                'recommendation' => 'Protect high-intent client response first',
                'priority' => $openFollowUps > 0 ? 'High' : 'Medium',
                'owner' => 'Sales Coordinator',
                'status' => $openFollowUps > 0 ? $openFollowUps . ' follow-up item(s) need review' : 'Daily monitoring',
                'business_value' => 'Improves quotation speed, client confidence, and conversion discipline for Saudi facility service enquiries.',
                'next_action' => 'Open CRM Leads, validate genuine enquiries, assign owner, and approve WhatsApp, email, or quotation action manually.',
                'approval_gate' => 'Sales manager approval for client-facing reply or quotation',
                'guardrail' => 'No AI message is sent automatically.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
                'score' => $openFollowUps > 0 ? 95 : 70,
            ],
            [
                'recommendation' => 'Clear SEO and AI asset review backlog',
                'priority' => ($draftBlogCount > 0 || $queuedTopics > 0) ? 'High' : 'Medium',
                'owner' => 'SEO / Marketing',
                'status' => $draftBlogCount . ' draft(s), ' . $queuedTopics . ' queued topic(s)',
                'business_value' => 'Keeps premium English and Arabic SEO growth controlled without weakening search structure or brand claims.',
                'next_action' => 'Generate or review one draft, run safe English/Arabic checks, and approve only polished no-risk content.',
                'approval_gate' => 'Management content approval before publish',
                'guardrail' => 'No slug, canonical, sitemap, redirect, or publish status is changed by this queue.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
                'score' => ($draftBlogCount > 0 ? 35 : 0) + ($queuedTopics > 0 ? 25 : 0) + 45,
            ],
            [
                'recommendation' => 'Resolve operational risk before scaling automation',
                'priority' => $highRiskCount > 0 ? 'High' : 'Medium',
                'owner' => 'Management',
                'status' => $highRiskCount . ' high-risk item(s) in risk register',
                'business_value' => 'Prevents automation from amplifying weak response, delivery, content, or governance processes.',
                'next_action' => 'Review high-risk register rows, record evidence notes, and assign a practical owner and follow-up date.',
                'approval_gate' => 'Management review note required',
                'guardrail' => 'Risk review is advisory and does not trigger external action.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $highRiskCount > 0 ? 88 : 64,
            ],
            [
                'recommendation' => 'Stabilize email delivery and failed notification review',
                'priority' => $emailFailures > 0 ? 'High' : 'Low',
                'owner' => 'Admin / IT',
                'status' => $emailFailures > 0 ? $emailFailures . ' failure(s) today' : 'Delivery monitor stable',
                'business_value' => 'Protects lead capture reliability and prevents missed sales or operations notifications.',
                'next_action' => 'Open Email Failures, review unresolved items, and retry or escalate only after confirming cause.',
                'approval_gate' => 'Admin retry approval',
                'guardrail' => 'No SMTP, DNS, or provider change is made from this queue.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
                'score' => $emailFailures > 0 ? 86 : 42,
            ],
            [
                'recommendation' => 'Prepare connector rollout brief before any integration',
                'priority' => $automationReadinessScore >= 75 ? 'Medium' : 'Low',
                'owner' => 'Management / IT',
                'status' => 'Top candidate: ' . (string) ($topConnector['name'] ?? 'Connector planning'),
                'business_value' => 'Creates a safe path for Actively, Apollo, Demandbase, Close, Sales, Notion, Linear, GitHub, Vercel, Network Solutions, and OpenAI tools.',
                'next_action' => 'Document data owner, fields, approval gate, retention rule, rollback plan, and human review checkpoints.',
                'approval_gate' => 'Separate connector approval and field mapping required',
                'guardrail' => 'No connector account, sync, export, webhook, DNS, or deployment change is triggered.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $automationReadinessScore >= 75 ? 72 : 45,
            ],
            [
                'recommendation' => 'Maintain weekly multi-site and infrastructure governance',
                'priority' => 'Medium',
                'owner' => 'Web Admin / IT',
                'status' => 'Premium, PSFM-SA, and PSFMBD monitoring remains separate',
                'business_value' => 'Keeps the three PSFM websites visible while avoiding accidental cross-site deployment or SEO drift.',
                'next_action' => 'Review multi-site status, sitemap, robots, analytics notes, hosting notes, and backup-first deployment readiness.',
                'approval_gate' => 'Backup-first deployment approval for any file change',
                'guardrail' => 'No public site, DNS, hosting, or Vercel change is made from this queue.',
                'route' => 'backend_Multi_Site_Index',
                'permission' => 'multi_site.view',
                'score' => 58,
            ],
        ];

        usort($queue, fn (array $a, array $b): int => ($b['score'] <=> $a['score']));

        return array_map(function (array $recommendation, int $index): array {
            $recommendation['rank'] = $index + 1;
            $recommendation['tone'] = match ($recommendation['priority']) {
                'High' => 'danger',
                'Medium' => 'warning',
                default => 'secondary',
            };

            return $recommendation;
        }, $queue, array_keys($queue));
    }

    private function executiveAiCharts(
        int $automationReadinessScore,
        int $openFollowUps,
        int $queuedTopics,
        int $draftBlogCount,
        int $emailFailures,
        array $approvalRegister,
        array $connectorUpgrades
    ): array {
        $activeApprovalCount = 0;
        $pendingApprovalCount = 0;
        $planningApprovalCount = 0;
        $holdApprovalCount = 0;

        foreach ($approvalRegister as $item) {
            $status = strtolower((string) ($item['status'] ?? ''));

            if (str_contains($status, 'active') || str_contains($status, 'approved') || str_contains($status, 'scheduled')) {
                $activeApprovalCount++;
            } elseif (str_contains($status, 'hold') || str_contains($status, 'rejected')) {
                $holdApprovalCount++;
            } elseif (str_contains($status, 'planning')) {
                $planningApprovalCount++;
            } else {
                $pendingApprovalCount++;
            }
        }

        $connectorReadyCount = 0;
        $connectorMappingCount = 0;
        $connectorHoldCount = 0;

        foreach ($connectorUpgrades as $connector) {
            $readiness = strtolower((string) ($connector['readiness'] ?? ''));

            if (str_contains($readiness, 'planning ready') || str_contains($readiness, 'report export') || str_contains($readiness, 'api configured')) {
                $connectorReadyCount++;
            } elseif (str_contains($readiness, 'needs')) {
                $connectorMappingCount++;
            } else {
                $connectorHoldCount++;
            }
        }

        return [
            [
                'title' => 'Automation Readiness',
                'summary_value' => $automationReadinessScore . '%',
                'status' => $automationReadinessScore >= 80 ? 'Ready for controlled scaling' : ($automationReadinessScore >= 65 ? 'Review recommended' : 'Needs management review'),
                'tone' => $automationReadinessScore >= 80 ? 'success' : ($automationReadinessScore >= 65 ? 'warning' : 'danger'),
                'insight' => 'Current admin readiness based on SEO mode, AI configuration, follow-ups, email health, and sitemap presence.',
                'guardrail' => 'Readiness is advisory only; it does not trigger publishing, outreach, DNS, hosting, or connector changes.',
                'segments' => $this->chartSegments([
                    ['label' => 'Ready score', 'value' => $automationReadinessScore, 'tone' => 'success'],
                    ['label' => 'Review gap', 'value' => max(0, 100 - $automationReadinessScore), 'tone' => 'warning'],
                ]),
            ],
            [
                'title' => 'Approval Governance',
                'summary_value' => count($approvalRegister) . ' initiatives',
                'status' => $pendingApprovalCount > 0 ? 'Pending decisions' : 'Register controlled',
                'tone' => $pendingApprovalCount > 0 ? 'warning' : 'success',
                'insight' => 'Shows the management decision mix for AI, SEO, backlink, connector, hosting, and HR initiatives.',
                'guardrail' => 'No external connector or public action is approved from the chart; use the approval register below.',
                'segments' => $this->chartSegments([
                    ['label' => 'Active / approved', 'value' => $activeApprovalCount, 'tone' => 'success'],
                    ['label' => 'Pending', 'value' => $pendingApprovalCount, 'tone' => 'warning'],
                    ['label' => 'Planning', 'value' => $planningApprovalCount, 'tone' => 'secondary'],
                    ['label' => 'Hold', 'value' => $holdApprovalCount, 'tone' => 'dark'],
                ]),
            ],
            [
                'title' => 'CRM and SEO Workload',
                'summary_value' => ($openFollowUps + $queuedTopics + $draftBlogCount + $emailFailures) . ' open signals',
                'status' => ($openFollowUps + $emailFailures) > 0 ? 'Attention needed' : 'Operational queue stable',
                'tone' => ($openFollowUps + $emailFailures) > 0 ? 'warning' : 'success',
                'insight' => 'Combines lead follow-ups, queued SEO topics, draft review backlog, and email failure risk into one management view.',
                'guardrail' => 'The workload chart does not contact clients, publish content, retry mail, or change lead status.',
                'segments' => $this->chartSegments([
                    ['label' => 'Lead follow-ups', 'value' => $openFollowUps, 'tone' => $openFollowUps > 0 ? 'danger' : 'success'],
                    ['label' => 'Queued SEO topics', 'value' => $queuedTopics, 'tone' => 'primary'],
                    ['label' => 'Draft reviews', 'value' => $draftBlogCount, 'tone' => 'warning'],
                    ['label' => 'Email failures', 'value' => $emailFailures, 'tone' => $emailFailures > 0 ? 'danger' : 'success'],
                ]),
            ],
            [
                'title' => 'Connector Readiness',
                'summary_value' => count($connectorUpgrades) . ' connector groups',
                'status' => $connectorHoldCount > 0 ? 'Staged for approval' : 'Planning ready',
                'tone' => $connectorHoldCount > 0 ? 'secondary' : 'success',
                'insight' => 'Groups future connectors by readiness so management can approve scope before any integration work starts.',
                'guardrail' => 'No connector sync, account export, DNS update, hosting change, or private data transfer is performed.',
                'segments' => $this->chartSegments([
                    ['label' => 'Planning ready', 'value' => $connectorReadyCount, 'tone' => 'success'],
                    ['label' => 'Needs mapping/API', 'value' => $connectorMappingCount, 'tone' => 'warning'],
                    ['label' => 'Hold / future', 'value' => $connectorHoldCount, 'tone' => 'secondary'],
                ]),
            ],
        ];
    }

    private function weeklyExecutiveBrief(
        int $automationReadinessScore,
        int $openFollowUps,
        int $queuedTopics,
        int $draftBlogCount,
        int $emailFailures,
        array $managementRecommendationQueue,
        array $riskRegister,
        array $connectorPriorityMatrix
    ): array {
        $topRecommendation = collect($managementRecommendationQueue)->sortByDesc('score')->first() ?? [
            'priority' => 'Medium',
            'tone' => 'info',
            'owner' => 'Management',
            'status' => 'Pending review',
            'next_step' => 'Review the Automation Center dashboard before scaling automation.',
            'guardrail' => 'No automatic publishing, outreach, or external connector sync.',
        ];

        $topRisk = collect($riskRegister)->sortByDesc(function (array $risk): int {
            return ['High' => 3, 'Medium' => 2, 'Low' => 1][$risk['level'] ?? 'Low'] ?? 1;
        })->first() ?? [
            'level' => 'Medium',
            'owner' => 'Management',
            'status' => 'Review required',
            'mitigation' => 'Keep human approval mandatory for every AI-assisted action.',
            'guardrail' => 'No deletion, publish, or message send without admin approval.',
        ];

        $topConnector = collect($connectorPriorityMatrix)->sortByDesc('priority_score')->first() ?? [
            'name' => 'Connector planning',
            'owner' => 'Management / IT',
            'decision' => 'Hold',
            'risk' => 'Medium',
            'required_input' => 'Approved business case and data owner.',
            'guardrail' => 'No external connection until approved.',
        ];

        return [
            [
                'title' => 'Protect live client response discipline',
                'priority' => $openFollowUps > 0 ? 'High' : 'Medium',
                'tone' => $openFollowUps > 0 ? 'danger' : 'primary',
                'owner' => 'Sales / Operations',
                'status' => $openFollowUps . ' open follow-up signal(s)',
                'action' => $openFollowUps > 0
                    ? 'Review overdue and upcoming follow-ups before starting new automation work.'
                    : 'Keep the same-day response rhythm active and monitor new enquiries.',
                'proof_needed' => 'Updated CRM lead notes or follow-up completion evidence',
                'guardrail' => 'AI may draft support text only; staff approve every client message.',
            ],
            [
                'title' => 'Move one SEO or AI asset through review',
                'priority' => ($queuedTopics + $draftBlogCount) > 0 ? 'High' : 'Medium',
                'tone' => ($queuedTopics + $draftBlogCount) > 0 ? 'warning' : 'secondary',
                'owner' => 'SEO / Marketing',
                'status' => $queuedTopics . ' queued topic(s), ' . $draftBlogCount . ' draft(s)',
                'action' => ($queuedTopics + $draftBlogCount) > 0
                    ? 'Generate or review one controlled draft, then record approval evidence.'
                    : 'Reload the approved topic queue before the next draft cycle.',
                'proof_needed' => 'Admin draft review note, language check, and publish decision',
                'guardrail' => 'No slug, canonical, sitemap, redirect, or public content rewrite from this brief.',
            ],
            [
                'title' => 'Resolve the highest management recommendation',
                'priority' => $topRecommendation['priority'] ?? 'Medium',
                'tone' => $topRecommendation['tone'] ?? 'info',
                'owner' => $topRecommendation['owner'] ?? 'Management',
                'status' => $topRecommendation['status'] ?? 'Pending review',
                'action' => $topRecommendation['next_step'] ?? 'Review and schedule the next approved action.',
                'proof_needed' => 'Evidence note with owner, decision, and next follow-up date',
                'guardrail' => $topRecommendation['guardrail'] ?? 'Keep human approval mandatory.',
            ],
            [
                'title' => 'Prepare connector governance without connecting tools',
                'priority' => ($topConnector['risk'] ?? 'Medium') === 'High' ? 'High' : 'Medium',
                'tone' => ($topConnector['risk'] ?? 'Medium') === 'High' ? 'danger' : 'dark',
                'owner' => $topConnector['owner'] ?? 'Management / IT',
                'status' => ($topConnector['name'] ?? 'Connector planning') . ' - ' . ($topConnector['decision'] ?? 'Review manually'),
                'action' => 'Prepare field mapping, data owner, retention scope, and rollback plan before approval.',
                'proof_needed' => $topConnector['required_input'] ?? 'Approved data scope and business owner',
                'guardrail' => $topConnector['guardrail'] ?? 'No app connection, API key, sync, or export from this dashboard.',
            ],
            [
                'title' => 'Review active AI operations risk',
                'priority' => $topRisk['level'] ?? 'Medium',
                'tone' => ($topRisk['level'] ?? 'Medium') === 'High' ? 'danger' : 'warning',
                'owner' => $topRisk['owner'] ?? 'Management',
                'status' => $topRisk['status'] ?? 'Review required',
                'action' => $topRisk['mitigation'] ?? 'Review risk mitigation and confirm the responsible owner.',
                'proof_needed' => 'Risk decision evidence and owner confirmation',
                'guardrail' => $topRisk['guardrail'] ?? 'No unsafe automation or external data movement.',
            ],
            [
                'title' => 'Confirm readiness before scaling automation',
                'priority' => $automationReadinessScore >= 80 && $emailFailures === 0 ? 'Medium' : 'High',
                'tone' => $automationReadinessScore >= 80 && $emailFailures === 0 ? 'success' : 'warning',
                'owner' => 'Admin / IT',
                'status' => $automationReadinessScore . '% readiness, ' . $emailFailures . ' email failure(s) today',
                'action' => $automationReadinessScore >= 80 && $emailFailures === 0
                    ? 'Maintain review-first controls and document the next approved enhancement.'
                    : 'Resolve delivery, approval, or readiness gaps before expanding automation.',
                'proof_needed' => 'Clean admin check, cache health, and delivery status review',
                'guardrail' => 'No DNS, SMTP, Vercel, GitHub, or public website change from this brief.',
            ],
        ];
    }

    private function managementKpiSnapshot(
        int $automationReadinessScore,
        int $openFollowUps,
        int $queuedTopics,
        int $draftBlogCount,
        int $emailFailures,
        array $approvalRegister,
        array $decisionEvidenceSummary,
        array $connectorReadinessChecklist,
        int $contactCount
    ): array {
        $pendingApprovals = count(array_filter($approvalRegister, function (array $item): bool {
            $status = strtolower((string) ($item['status'] ?? ''));

            return str_contains($status, 'pending') || str_contains($status, 'planning') || str_contains($status, 'hold');
        }));
        $evidenceTotal = (int) (collect($decisionEvidenceSummary)->firstWhere('label', 'Total Evidence')['value'] ?? 0);
        $overdueEvidence = (int) (collect($decisionEvidenceSummary)->firstWhere('label', 'Overdue Follow-ups')['value'] ?? 0);
        $connectorReady = count(array_filter($connectorReadinessChecklist, function (array $connector): bool {
            return str_contains(strtolower((string) ($connector['readiness'] ?? '')), 'ready');
        }));
        $connectorTotal = count($connectorReadinessChecklist);

        return [
            [
                'label' => 'Automation Readiness',
                'value' => $automationReadinessScore,
                'unit' => '%',
                'priority' => $automationReadinessScore >= 80 ? 'Monitor' : 'Improve',
                'tone' => $automationReadinessScore >= 80 ? 'success' : 'warning',
                'owner' => 'Management',
                'insight' => $automationReadinessScore >= 80
                    ? 'Ready for controlled, review-first scaling.'
                    : 'Resolve approval, delivery, or readiness gaps before scaling.',
                'guardrail' => 'Score is advisory; it does not trigger automation.',
            ],
            [
                'label' => 'Client Response Load',
                'value' => $openFollowUps,
                'unit' => 'open follow-up(s)',
                'priority' => $openFollowUps > 0 ? 'High' : 'Monitor',
                'tone' => $openFollowUps > 0 ? 'danger' : 'success',
                'owner' => 'Sales / Operations',
                'insight' => $openFollowUps > 0
                    ? 'Client response backlog should be cleared before new outreach.'
                    : 'No open follow-up pressure detected in the current snapshot.',
                'guardrail' => 'No auto-reply or lead status change from this KPI.',
            ],
            [
                'label' => 'SEO and AI Asset Backlog',
                'value' => $queuedTopics + $draftBlogCount,
                'unit' => 'item(s)',
                'priority' => ($queuedTopics + $draftBlogCount) > 0 ? 'Review' : 'Prepare',
                'tone' => ($queuedTopics + $draftBlogCount) > 0 ? 'warning' : 'secondary',
                'owner' => 'SEO / Marketing',
                'insight' => $queuedTopics . ' queued topic(s) and ' . $draftBlogCount . ' draft(s) need controlled review.',
                'guardrail' => 'No publish, slug, canonical, or sitemap action from this KPI.',
            ],
            [
                'label' => 'AI Approval Queue',
                'value' => $pendingApprovals,
                'unit' => 'approval item(s)',
                'priority' => $pendingApprovals > 0 ? 'Review' : 'Monitor',
                'tone' => $pendingApprovals > 0 ? 'warning' : 'success',
                'owner' => 'Management',
                'insight' => 'Shows AI, connector, backlink, and operations items waiting for management decision.',
                'guardrail' => 'Approvals must be updated by an authorized admin only.',
            ],
            [
                'label' => 'Evidence Discipline',
                'value' => $evidenceTotal,
                'unit' => 'evidence note(s)',
                'priority' => $overdueEvidence > 0 ? 'High' : 'Monitor',
                'tone' => $overdueEvidence > 0 ? 'danger' : 'primary',
                'owner' => 'Management / Admin',
                'insight' => $overdueEvidence > 0
                    ? $overdueEvidence . ' evidence follow-up(s) are overdue.'
                    : 'Evidence tracking is available for management proof and follow-up dates.',
                'guardrail' => 'Evidence notes are internal and do not expose public content.',
            ],
            [
                'label' => 'Connector Governance Readiness',
                'value' => $connectorReady,
                'unit' => 'of ' . $connectorTotal . ' ready',
                'priority' => $connectorReady < $connectorTotal ? 'Prepare' : 'Monitor',
                'tone' => $connectorReady < $connectorTotal ? 'dark' : 'success',
                'owner' => 'Management / IT',
                'insight' => 'Tracks whether future connectors have owner, scope, rollback, and approval evidence.',
                'guardrail' => 'No connector login, API key, data sync, DNS, Vercel, or GitHub action.',
            ],
            [
                'label' => 'Email Delivery Risk',
                'value' => $emailFailures,
                'unit' => 'failure(s) today',
                'priority' => $emailFailures > 0 ? 'High' : 'Monitor',
                'tone' => $emailFailures > 0 ? 'danger' : 'success',
                'owner' => 'Admin / IT',
                'insight' => $emailFailures > 0
                    ? 'Review delivery failures before scaling notifications.'
                    : 'No same-day email delivery failure risk detected.',
                'guardrail' => 'No SMTP provider or DNS change from this KPI.',
            ],
            [
                'label' => 'CRM Contact Base',
                'value' => $contactCount,
                'unit' => 'contact record(s)',
                'priority' => 'Monitor',
                'tone' => 'secondary',
                'owner' => 'Sales / Admin',
                'insight' => 'Shows total CRM inquiry volume available for review and segmentation.',
                'guardrail' => 'No contact export or external sync from this KPI.',
            ],
        ];
    }

    private function seoPublishingReadinessCalendar(int $queuedTopics, int $draftBlogCount): array
    {
        $calendar = [];

        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'is_generated_draft')) {
            $drafts = Blog::query()
                ->where('is_generated_draft', true)
                ->where('status', 0)
                ->latest('updated_at')
                ->latest('id')
                ->limit(5)
                ->get();

            foreach ($drafts as $index => $draft) {
                $score = (int) ($draft->seo_score_en ?: $draft->seo_score ?: 0);
                $languageMode = method_exists($draft, 'languageMode') ? ($draft->languageMode() ?: 'english') : 'english';
                $needsArabic = method_exists($draft, 'includesArabic') && $draft->includesArabic() && !$draft->hasArabicSeo();
                $robots = (string) ($draft->meta_robots ?: 'noindex,follow');

                $calendar[] = [
                    'title' => $draft->title ?: 'Generated SEO draft #' . $draft->id,
                    'priority' => $score >= 75 && !$needsArabic ? 'Ready Review' : 'Needs Review',
                    'tone' => $score >= 75 && !$needsArabic ? 'success' : 'warning',
                    'owner' => 'SEO / Marketing',
                    'review_date' => now()->addDays($index)->format('Y-m-d'),
                    'language' => ucfirst(str_replace('_', ' ', $languageMode)),
                    'score' => $score > 0 ? $score . '/100' : 'Not scored',
                    'status' => $robots,
                    'next_step' => $needsArabic
                        ? 'Complete Arabic SEO fields and management review before publishing.'
                        : 'Review title, meta description, service intent, CTA, factual claims, and approval notes.',
                    'guardrail' => 'Calendar is advisory only; no publish, slug, canonical, route, sitemap, redirect, or public content change.',
                    'route' => 'backend_Blogs_Edit',
                    'route_params' => [$draft->id],
                    'permission' => 'blogs.manage',
                ];
            }
        }

        if ($queuedTopics > 0) {
            $calendar[] = [
                'title' => 'Generate next approved SEO draft',
                'priority' => 'Queue Ready',
                'tone' => 'primary',
                'owner' => 'SEO / Marketing',
                'review_date' => now()->addDays(max(1, count($calendar)))->format('Y-m-d'),
                'language' => 'Configured in SEO Automation',
                'score' => $queuedTopics . ' queued topic(s)',
                'status' => 'Queue available',
                'next_step' => 'Generate one draft, keep it noindex, and review it before any publish approval.',
                'guardrail' => 'Generate one controlled draft only; no auto-publish or public URL rewrite.',
                'route' => 'backend_Seo_Automation_Index',
                'route_params' => [],
                'permission' => 'seo_automation.generate',
            ];
        }

        if (empty($calendar)) {
            $calendar[] = [
                'title' => 'Prepare next approved SEO topic queue',
                'priority' => 'Prepare',
                'tone' => 'secondary',
                'owner' => 'SEO / Marketing',
                'review_date' => now()->addDays(1)->format('Y-m-d'),
                'language' => 'English / Arabic readiness',
                'score' => '0 draft(s)',
                'status' => 'No draft backlog',
                'next_step' => 'Use SEO Automation to restore approved topics or add reviewed service keywords before generating.',
                'guardrail' => 'No topic is published or indexed from this calendar.',
                'route' => 'backend_Seo_Automation_Index',
                'route_params' => [],
                'permission' => 'seo_automation.view',
            ];
        }

        return array_slice($calendar, 0, 6);
    }

    private function dailyDraftCronMonitor(?SeoAutomationSetting $settings): array
    {
        $latestDailyLog = Schema::hasTable('seo_generation_logs')
            ? SeoGenerationLog::whereIn('action', ['generate_daily_blog', 'manual_generate', 'daily_blog_generation', 'generate_now'])
                ->latest('id')
                ->first()
            : null;
        $latestProtectedDraft = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->latest('id')->first()
            : null;
        $lastRunAt = $latestDailyLog?->created_at;
        $hoursSinceRun = $lastRunAt ? now()->diffInHours($lastRunAt) : null;
        $dailyEnabled = (bool) ($settings?->daily_generation_enabled ?? false);
        $autoPublishEnabled = (bool) ($settings?->auto_publish_enabled ?? false);
        $latestDraftIsProtected = $latestProtectedDraft
            && (int) $latestProtectedDraft->status === 0
            && (string) $latestProtectedDraft->meta_robots === 'noindex,follow';
        $schedule = ($settings?->default_generation_time ?: '09:00') . ' Asia/Riyadh';
        $recentEvidence = $hoursSinceRun !== null && $hoursSinceRun <= 30;
        $status = !$dailyEnabled
            ? 'Manual Mode'
            : ($recentEvidence ? 'Recent Evidence' : 'Cron Review Needed');
        $tone = !$dailyEnabled
            ? 'secondary'
            : ($recentEvidence ? 'success' : 'warning');

        return [
            'status' => $status,
            'tone' => $tone,
            'command' => 'php artisan seo:generate-daily-blog',
            'cron' => 'php artisan schedule:run',
            'schedule' => $schedule,
            'working_directory' => '/home/dh_8hnbj2/premium-sa.com',
            'cron_frequency' => 'Every minute',
            'dreamhost_cron_command' => 'cd /home/dh_8hnbj2/premium-sa.com && php artisan schedule:run >> /dev/null 2>&1',
            'manual_test_command' => 'cd /home/dh_8hnbj2/premium-sa.com && php artisan seo:generate-daily-blog --force',
            'verification_window' => 'Check this monitor within 30 hours after enabling daily generation.',
            'last_run' => $lastRunAt?->timezone('Asia/Riyadh')->format('Y-m-d H:i') ?: 'No generation log recorded yet',
            'last_status' => $latestDailyLog?->status ? ucfirst($latestDailyLog->status) : 'Not recorded',
            'last_message' => $latestDailyLog?->message ?: 'Waiting for generation evidence.',
            'latest_draft' => [
                'title' => $latestProtectedDraft?->title ?: 'No generated draft recorded yet',
                'slug' => $latestProtectedDraft?->slug ?: 'Not available',
                'status' => $latestProtectedDraft ? ((int) $latestProtectedDraft->status === 1 ? 'Published' : 'Unpublished review draft') : 'No draft',
                'meta_robots' => $latestProtectedDraft?->meta_robots ?: 'Not recorded',
                'created_at' => $latestProtectedDraft?->created_at?->timezone('Asia/Riyadh')->format('Y-m-d H:i') ?: 'Not recorded',
                'protected' => (bool) $latestDraftIsProtected,
                'tone' => $latestDraftIsProtected ? 'success' : ($latestProtectedDraft ? 'danger' : 'secondary'),
                'note' => $latestDraftIsProtected
                    ? 'Latest generated draft is unpublished and noindex for management review.'
                    : ($latestProtectedDraft ? 'Latest generated draft needs publishing-safety review before relying on automation.' : 'Generate one review draft to create proof.'),
            ],
            'summary' => $dailyEnabled
                ? 'Daily draft generation is enabled in Laravel. DreamHost cron must run the Laravel scheduler from the premium-sa.com root.'
                : 'Daily draft generation is currently off. Generate Draft Now remains available for controlled draft creation.',
            'guardrail' => 'Draft automation creates review-first content only. No auto backlink, public post, sitemap rewrite, route change, canonical change, or publish action is triggered from this monitor.',
            'checks' => [
                [
                    'label' => 'Laravel schedule registration',
                    'status' => 'Configured',
                    'tone' => 'success',
                    'detail' => 'routes/console.php registers seo:generate-daily-blog and schedules it at the admin default time.',
                ],
                [
                    'label' => 'DreamHost cron requirement',
                    'status' => $dailyEnabled ? 'Required' : 'Standby',
                    'tone' => $dailyEnabled ? 'warning' : 'secondary',
                    'detail' => 'Server cron should run php artisan schedule:run every minute from /home/dh_8hnbj2/premium-sa.com when daily generation is enabled.',
                ],
                [
                    'label' => 'Latest generation evidence',
                    'status' => $recentEvidence ? 'Recent' : 'Needs Evidence',
                    'tone' => $recentEvidence ? 'success' : 'warning',
                    'detail' => $latestDailyLog?->message ?: 'No daily draft generation evidence has been logged yet.',
                ],
                [
                    'label' => 'Publishing safety',
                    'status' => $autoPublishEnabled ? 'Review Required' : 'Protected',
                    'tone' => $autoPublishEnabled ? 'danger' : 'success',
                    'detail' => $autoPublishEnabled
                        ? 'Auto-publish is enabled. Management should confirm this is intentional before scheduler runs.'
                        : 'Generated drafts remain unpublished/noindex until reviewed by an authorized admin.',
                ],
                [
                    'label' => 'Latest draft safety',
                    'status' => $latestDraftIsProtected ? 'Protected' : ($latestProtectedDraft ? 'Needs Review' : 'No Draft'),
                    'tone' => $latestDraftIsProtected ? 'success' : ($latestProtectedDraft ? 'danger' : 'secondary'),
                    'detail' => $latestProtectedDraft
                        ? Str::limit($latestProtectedDraft->title, 90) . ' | ' . ((int) $latestProtectedDraft->status === 1 ? 'published' : 'unpublished') . ' | ' . ($latestProtectedDraft->meta_robots ?: 'meta robots missing')
                        : 'No generated draft exists yet for scheduler proof.',
                ],
            ],
        ];
    }

    private function dailyCommandQueue(
        array $aiActionQueue,
        array $managementKpiSnapshot,
        array $decisionEvidenceSummary,
        int $emailFailures
    ): array {
        $overdueEvidence = (int) (collect($decisionEvidenceSummary)->firstWhere('label', 'Overdue Follow-ups')['value'] ?? 0);
        $kpiByLabel = collect($managementKpiSnapshot)->keyBy('label');

        $commands = array_map(function (array $action) use ($kpiByLabel): array {
            $relatedKpi = $this->commandRelatedKpi((string) ($action['task'] ?? ''), $kpiByLabel);

            return [
                'title' => (string) ($action['task'] ?? 'Review admin action'),
                'priority' => (string) ($action['priority'] ?? 'Medium'),
                'tone' => match ((string) ($action['priority'] ?? 'Medium')) {
                    'High' => 'danger',
                    'Medium' => 'warning',
                    default => 'secondary',
                },
                'owner' => (string) ($action['owner'] ?? 'Management'),
                'deadline' => ((string) ($action['priority'] ?? 'Medium')) === 'High' ? 'Today' : 'This week',
                'command' => (string) ($action['recommendation'] ?? $action['next_step'] ?? 'Review and record the next approved step.'),
                'proof_required' => $relatedKpi ? 'Record evidence against ' . $relatedKpi : 'Record owner, decision, and next follow-up evidence',
                'guardrail' => (string) ($action['guardrail'] ?? 'Review-only action; no automation is triggered.'),
                'route' => (string) ($action['route'] ?? 'backend_Automation_Center_Index'),
                'permission' => (string) ($action['permission'] ?? 'automation_center.view'),
                'score' => (int) ($action['score'] ?? 50),
            ];
        }, $aiActionQueue);

        if ($overdueEvidence > 0) {
            $commands[] = [
                'title' => 'Close overdue evidence follow-ups',
                'priority' => 'High',
                'tone' => 'danger',
                'owner' => 'Management / Admin',
                'deadline' => 'Today',
                'command' => 'Review overdue evidence notes and update completion, blocked, or next follow-up status.',
                'proof_required' => 'Updated evidence note with owner and next follow-up date',
                'guardrail' => 'Evidence notes are internal only and do not change public content or external accounts.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => 92,
            ];
        }

        if ($emailFailures > 0) {
            $commands[] = [
                'title' => 'Review email delivery failures',
                'priority' => 'High',
                'tone' => 'danger',
                'owner' => 'Admin / IT',
                'deadline' => 'Today',
                'command' => 'Check failed notifications before scaling lead follow-up or automated alerts.',
                'proof_required' => 'Failure review note and retry/resolve decision',
                'guardrail' => 'No SMTP, DNS, or provider change is made from the command queue.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
                'score' => 90,
            ];
        }

        usort($commands, fn (array $a, array $b): int => ($b['score'] <=> $a['score']));

        return array_map(function (array $command, int $index): array {
            $command['rank'] = $index + 1;

            return $command;
        }, array_slice($commands, 0, 8), array_keys(array_slice($commands, 0, 8)));
    }

    private function dailyAutomationOperatingSop(?SeoAutomationSetting $settings, int $automationReadinessScore): array
    {
        $dailyDraftStatus = $settings?->daily_generation_enabled ? 'Scheduler review' : 'Manual draft mode';
        $draftAction = $settings?->daily_generation_enabled
            ? 'Check the Daily Draft Cron Monitor and review the latest generated noindex draft before any publish decision.'
            : 'Use Generate Draft Now only when a reviewed topic is needed; keep generated content draft/noindex.';

        return [
            [
                'sequence' => 1,
                'routine' => 'Morning CRM and lead hygiene',
                'frequency' => 'Daily morning',
                'tone' => 'danger',
                'owner' => 'Sales / Operations',
                'status' => 'Required',
                'action' => 'Review genuine leads, bookings, applications, vendor enquiries, spam risk, duplicates, assignments, and same-day follow-ups.',
                'proof_required' => 'CRM note, owner, status, next follow-up date, and no auto-send confirmation.',
                'guardrail' => 'Do not auto-send AI replies, delete uncertain leads, export contacts, or sync external CRM tools without approval.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'sequence' => 2,
                'routine' => 'SEO draft and cron proof',
                'frequency' => 'Daily',
                'tone' => $settings?->daily_generation_enabled ? 'success' : 'warning',
                'owner' => 'SEO / Management',
                'status' => $dailyDraftStatus,
                'action' => $draftAction,
                'proof_required' => 'Draft title, generated log, noindex/unpublished status, reviewer note, and publish decision.',
                'guardrail' => 'No auto-publish, sitemap rewrite, slug change, canonical change, or public route activation from draft review.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'sequence' => 3,
                'routine' => 'Campaign Studio review pack',
                'frequency' => 'As needed',
                'tone' => 'primary',
                'owner' => 'Marketing / Sales',
                'status' => 'Review-first',
                'action' => 'Generate or review campaign ideas, post copy, channel plan, CTA, and proof requirements for approved PSFM services.',
                'proof_required' => 'Campaign title, service, audience, channels, CTA, claim-safety review, and approver.',
                'guardrail' => 'No campaign, ad, social post, email, WhatsApp message, or external publishing is sent automatically.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'sequence' => 4,
                'routine' => 'Programmatic city/service draft review',
                'frequency' => 'Weekly or per launch batch',
                'tone' => 'warning',
                'owner' => 'SEO / Content',
                'status' => 'Management review',
                'action' => 'Review English/Arabic fields, service-city claim safety, canonical/noindex status, and launch proof before any activation.',
                'proof_required' => 'Reviewed page, city/service fit, metadata check, Arabic wording check, noindex/index decision, and management approval.',
                'guardrail' => 'No route, slug, canonical, redirect, sitemap, internal link, or index status change without explicit admin approval.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'sequence' => 5,
                'routine' => 'Backlink and citation authority review',
                'frequency' => 'Weekly',
                'tone' => 'dark',
                'owner' => 'Marketing / Management',
                'status' => 'Human-only',
                'action' => 'Validate source legitimacy, NAP wording, anchor text, target URL, outreach owner, and rejection rules before any manual submission.',
                'proof_required' => 'Source URL, screenshot/reference, category fit, NAP text, anchor/destination, owner, approval/rejection note.',
                'guardrail' => 'No automated backlinks, paid links, link farms, fake profiles, fake reviews, scraped outreach, or bulk submissions.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'sequence' => 6,
                'routine' => 'Google Business and social publishing proof',
                'frequency' => 'Per approved post',
                'tone' => 'warning',
                'owner' => 'Marketing / Admin',
                'status' => 'Manual publish only',
                'action' => 'Use approved post packets, confirm official account, publish manually only after preview approval, then record URL or screenshot evidence.',
                'proof_required' => 'Approved copy, image, platform/account, CTA, final preview, public URL or screenshot, date/time, and owner.',
                'guardrail' => 'No fake claims, fake reviews, fake locations, profile edits, account connections, or automated social/WhatsApp posting.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'sequence' => 7,
                'routine' => 'Chrome / Google account evidence',
                'frequency' => 'Per browser task',
                'tone' => 'danger',
                'owner' => 'Admin / Management',
                'status' => 'External proof required',
                'action' => 'Follow the Chrome Direct Access Execution Runbook for Google Business, Analytics, GTM, Search Console, social, and evidence tasks.',
                'proof_required' => 'Logged-in account, property/container/profile, status, screenshot/URL proof, no warning, owner, and next follow-up.',
                'guardrail' => 'Do not bypass login/2FA, publish GTM, edit GBP, submit DNS/Search Console changes, or create duplicate Google assets without approval.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'sequence' => 8,
                'routine' => 'Weekly executive evidence review',
                'frequency' => 'Weekly',
                'tone' => $automationReadinessScore >= 80 ? 'success' : 'warning',
                'owner' => 'Management',
                'status' => $automationReadinessScore >= 80 ? 'Operational review' : 'Stabilize first',
                'action' => 'Download the executive CSV, review KPIs, evidence gaps, rollout readiness, and blocked external proof before expanding automation.',
                'proof_required' => 'Executive CSV, management decision note, overdue follow-up review, rollout status, and next-week owner assignments.',
                'guardrail' => 'No connector sync, deployment, DNS, Google, publishing, backlink, or public website change from the review itself.',
                'route' => 'backend_Automation_Center_Report_View',
                'permission' => 'automation_center.view',
            ],
        ];
    }

    private function aiAdminCapabilityMatrix(
        ?SeoAutomationSetting $settings,
        int $openFollowUps,
        int $queuedTopics,
        int $draftBlogCount,
        int $programmaticDraftCount,
        int $backlinkOpportunityCount,
        int $automationReadinessScore,
        array $campaignStudioConnectionEvidence
    ): array {
        $campaignReady = filled(config('campaign_studio.api_key'));
        $campaignConnectionPassed = ($campaignStudioConnectionEvidence['status'] ?? null) === 'passed';
        $backlinkProspectCount = Schema::hasTable('ai_approval_items')
            ? AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->count()
            : 0;
        $socialApprovalCount = Schema::hasTable('ai_approval_items')
            ? AiApprovalItem::where('key', 'like', 'social-post-approval-%')->count()
            : 0;
        $chromeGoogleEvidence = $this->chromeGoogleEvidenceSummary();

        return [
            [
                'capability' => 'Campaign Studio',
                'status' => $campaignConnectionPassed ? 'Connection Verified' : ($campaignReady ? 'Test Needed' : 'Needs API Key'),
                'tone' => $campaignConnectionPassed ? 'success' : ($campaignReady ? 'warning' : 'danger'),
                'mode' => $campaignConnectionPassed ? 'Verified draft generation path' : ($campaignReady ? 'Configured, awaiting live test' : 'Configuration required'),
                'owner' => 'Marketing / Sales',
                'evidence' => $campaignReady
                    ? ($campaignStudioConnectionEvidence['detail'] ?? 'Server API key is configured; run the live connection test to record proof.')
                    : 'Campaign Studio interface is present, but the server OpenAI key must be configured before generation.',
                'next_step' => $campaignConnectionPassed
                    ? 'Generate approval-ready campaign packs and record management review evidence.'
                    : ($campaignReady
                        ? 'Click Test OpenAI Connection in Campaign Studio before relying on campaign generation.'
                        : 'Configure the server key, then test one campaign pack in review-only mode.'),
                'guardrail' => 'No campaign, WhatsApp message, email, ad, or social post is sent automatically.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'capability' => 'CRM AI Lead Review',
                'status' => $openFollowUps > 0 ? 'Needs Follow-up' : 'Monitoring',
                'tone' => $openFollowUps > 0 ? 'warning' : 'success',
                'mode' => 'Human-approved CRM assistance',
                'owner' => 'Sales / Operations',
                'evidence' => "{$openFollowUps} open follow-up signal(s) across leads, bookings, applications, and vendor enquiries.",
                'next_step' => $openFollowUps > 0
                    ? 'Review high-intent leads first, approve replies manually, and log the next follow-up date.'
                    : 'Keep review discipline active and check new leads daily.',
                'guardrail' => 'AI drafts are internal only; no reply is sent without staff approval.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'capability' => 'SEO Daily Drafts',
                'status' => $settings?->daily_generation_enabled ? 'Scheduler Enabled' : 'Manual Mode',
                'tone' => $settings?->daily_generation_enabled ? 'success' : 'secondary',
                'mode' => 'Review-first content automation',
                'owner' => 'SEO / Management',
                'evidence' => "{$queuedTopics} queued topic(s) and {$draftBlogCount} unpublished generated draft(s).",
                'next_step' => $queuedTopics > 0
                    ? 'Generate one draft or let the scheduler create review-first drafts if cron is active.'
                    : 'Reload approved topics before the next draft cycle.',
                'guardrail' => 'Generated blogs remain unpublished/noindex unless an authorized admin publishes later.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'capability' => 'Programmatic City + Service Pages',
                'status' => $programmaticDraftCount > 0 ? 'Draft Review' : 'Ready for Drafts',
                'tone' => $programmaticDraftCount > 0 ? 'primary' : 'secondary',
                'mode' => 'Draft/noindex page expansion',
                'owner' => 'SEO / Content',
                'evidence' => "{$programmaticDraftCount} programmatic draft page(s) waiting for admin review.",
                'next_step' => 'Review English and Arabic fields, canonical safety, and service-city fit before activation.',
                'guardrail' => 'No slug, canonical, sitemap, redirect, index status, or public page activation happens from this matrix.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'capability' => 'Backlink Authority Review',
                'status' => $backlinkProspectCount > 0 ? 'Approval Items Ready' : 'Review Queue Only',
                'tone' => $backlinkProspectCount > 0 ? 'primary' : 'dark',
                'mode' => 'White-hat citation planning',
                'owner' => 'Marketing / Management',
                'evidence' => "{$backlinkOpportunityCount} backlink opportunity type(s) and {$backlinkProspectCount} approval item(s).",
                'next_step' => $backlinkProspectCount > 0
                    ? 'Approve only legitimate citations, partner mentions, case studies, and directories with proof.'
                    : 'Generate internal review prospects, then validate each source manually.',
                'guardrail' => 'No automated backlinks, paid link schemes, spam directories, fake profiles, or mass outreach.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'capability' => 'Google Business / Social Posts',
                'status' => $socialApprovalCount > 0 ? 'Approval Packet Ready' : 'Manual Publishing Required',
                'tone' => $socialApprovalCount > 0 ? 'primary' : 'warning',
                'mode' => 'Chrome/manual publishing workflow',
                'owner' => 'Marketing / Admin',
                'evidence' => "{$socialApprovalCount} internal social approval item(s). Official Google/social accounts require logged-in manual action.",
                'next_step' => 'Use the approved post packet, publish from the official account, then record screenshot or URL evidence.',
                'guardrail' => 'Laravel does not publish Google Business posts, change profile data, send WhatsApp messages, or create social posts automatically.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'capability' => 'Chrome / Google Direct Access',
                'status' => $chromeGoogleEvidence['count'] > 0 ? 'Evidence Logged' : 'External Login Required',
                'tone' => $chromeGoogleEvidence['count'] > 0 ? 'success' : 'dark',
                'mode' => $chromeGoogleEvidence['count'] > 0 ? 'Verified browser evidence workflow' : 'Manual account verification',
                'owner' => 'Admin / Management',
                'evidence' => $chromeGoogleEvidence['count'] > 0
                    ? $chromeGoogleEvidence['summary']
                    : 'Launchpad links are available for Google Business Profile, Analytics, Tag Manager, Search Console, and evidence logging.',
                'next_step' => $chromeGoogleEvidence['count'] > 0
                    ? 'Review logged Google evidence, close approved follow-ups, and keep any profile, GTM, Search Console, or publishing action human-approved.'
                    : 'Open the correct Chrome session, confirm account ownership, complete any 2FA/CAPTCHA manually, and record proof.',
                'guardrail' => 'No DNS, verification, GTM publish, Google profile, or account access change is made without live logged-in confirmation.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'capability' => 'Overall AI Admin Readiness',
                'status' => $automationReadinessScore >= 75 ? 'Operational' : 'Needs Review',
                'tone' => $automationReadinessScore >= 75 ? 'success' : 'warning',
                'mode' => 'Executive control layer',
                'owner' => 'Management',
                'evidence' => "{$automationReadinessScore}% readiness score across CRM follow-up, SEO drafts, email health, sitemap, and AI configuration.",
                'next_step' => 'Use the command queue, approval register, risk register, and evidence log before scaling automation.',
                'guardrail' => 'This admin panel coordinates controlled work only; external connectors, hosting, DNS, publishing, and outreach remain approval-gated.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
        ];
    }

    private function aiLeadResponseSop(int $openFollowUps, int $emailFailures, int $contactCount): array
    {
        return [
            [
                'stage' => 'Lead Triage',
                'priority' => $openFollowUps > 0 ? 'High' : 'Monitor',
                'tone' => $openFollowUps > 0 ? 'danger' : 'success',
                'owner' => 'Sales Coordinator',
                'target_time' => 'Same business day',
                'signal' => "{$openFollowUps} open follow-up signal(s); {$contactCount} contact record(s) in CRM.",
                'ai_assist' => 'Use AI summary, intent, language, urgency, missing information, duplicate/spam risk, and recommended next action.',
                'human_check' => 'Confirm the enquiry is a genuine potential client before moving it to Qualified or Contacted.',
                'proof_required' => 'Lead status, score/risk note, assigned owner, next follow-up date, and internal note.',
                'guardrail' => 'Do not auto-delete uncertain leads or auto-send replies. Quarantine spam risk for admin review.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'stage' => 'Reply Draft Approval',
                'priority' => 'High',
                'tone' => 'warning',
                'owner' => 'Sales / Operations',
                'target_time' => 'Before client contact',
                'signal' => 'AI reply draft must be reviewed against service scope, city, urgency, and missing information.',
                'ai_assist' => 'Generate a professional PSFM reply draft requesting site, service scope, timing, photos if useful, and contact details.',
                'human_check' => 'Edit tone, remove unsupported promises, confirm phone/WhatsApp/email path, then approve manually.',
                'proof_required' => 'Approved reply text, reviewer, channel, service classification, and follow-up owner.',
                'guardrail' => 'No AI reply is sent automatically by the admin panel. Human approval remains mandatory.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'stage' => 'Operations Scope Review',
                'priority' => 'Medium',
                'tone' => 'primary',
                'owner' => 'Operations Supervisor',
                'target_time' => 'After qualification',
                'signal' => 'Qualified enquiries should convert into scope questions, site visit notes, manpower assumptions, and quotation requirements.',
                'ai_assist' => 'Summarize required service, site type, manpower/equipment hints, safety considerations, missing inputs, and quotation checklist.',
                'human_check' => 'Confirm operational feasibility before promising response time, price, manpower, or dispatch.',
                'proof_required' => 'Scope note, missing inputs, site visit decision, quotation owner, and expected next action.',
                'guardrail' => 'Do not promise guaranteed availability, final price, or mobilization timing without operations approval.',
                'route' => 'backend_Service_Booking_Index',
                'permission' => 'service_bookings.view',
            ],
            [
                'stage' => 'Notification Health Check',
                'priority' => $emailFailures > 0 ? 'High' : 'Monitor',
                'tone' => $emailFailures > 0 ? 'danger' : 'success',
                'owner' => 'Admin / IT',
                'target_time' => $emailFailures > 0 ? 'Today' : 'Weekly',
                'signal' => "{$emailFailures} email notification failure(s) need review.",
                'ai_assist' => 'Use failure summaries to prioritize lead notification recovery and escalation notes.',
                'human_check' => 'Verify the saved CRM lead exists before retrying or contacting the client manually.',
                'proof_required' => 'Failure review note, retry decision, resolved status, and fallback contact owner.',
                'guardrail' => 'No SMTP, DNS, provider, or automation setting is changed from this SOP board.',
                'route' => 'backend_Email_Failures_Index',
                'permission' => 'email_failures.view',
            ],
        ];
    }

    private function growthAutomationControlBoard(
        ?SeoAutomationSetting $settings,
        int $queuedTopics,
        int $draftBlogCount,
        int $programmaticDraftCount,
        int $backlinkOpportunityCount,
        int $automationReadinessScore,
        array $campaignStudioConnectionEvidence
    ): array {
        $campaignReady = filled(config('campaign_studio.api_key'));
        $campaignConnectionPassed = ($campaignStudioConnectionEvidence['status'] ?? null) === 'passed';

        return [
            [
                'title' => 'Campaign Studio Connection',
                'status' => $campaignConnectionPassed ? 'Connection Verified' : ($campaignReady ? 'API Ready' : 'Needs API Key'),
                'tone' => $campaignConnectionPassed ? 'success' : ($campaignReady ? 'primary' : 'warning'),
                'metric' => $campaignReady ? $automationReadinessScore : 0,
                'metric_label' => $campaignConnectionPassed ? 'verified readiness score' : 'readiness score',
                'owner' => 'Marketing / Sales',
                'next_action' => $campaignConnectionPassed
                    ? 'Generate reviewed campaign concepts with CTA, channel plan, measurement plan, and risk guardrails.'
                    : ($campaignReady ? 'Run the Campaign Studio connection test and record evidence before relying on generation.' : 'Configure the OpenAI API key before live campaign concept generation.'),
                'approval_gate' => 'Human approval before any ad, WhatsApp, email, or public post.',
                'guardrail' => 'No campaign is published or sent automatically from Campaign Studio.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'title' => 'Programmatic City + Service Pages',
                'status' => $programmaticDraftCount > 0 ? 'Draft Review' : 'Ready to Create',
                'tone' => $programmaticDraftCount > 0 ? 'primary' : 'secondary',
                'metric' => $programmaticDraftCount,
                'metric_label' => 'draft page(s)',
                'owner' => 'SEO / Content',
                'next_action' => 'Create or review city-service drafts from SEO Automation, then check metadata, Arabic readiness, canonical, and sitemap safety.',
                'approval_gate' => 'SEO review before activation.',
                'guardrail' => 'No slug, route, canonical, redirect, or sitemap change without explicit admin action.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Daily Generated Blog Drafts',
                'status' => $settings?->daily_generation_enabled ? 'Daily Drafts On' : 'Manual Review Mode',
                'tone' => $settings?->daily_generation_enabled ? 'success' : 'warning',
                'metric' => $draftBlogCount + $queuedTopics,
                'metric_label' => 'draft/queue signal(s)',
                'owner' => 'SEO / Management',
                'next_action' => $queuedTopics > 0
                    ? 'Generate one safe draft, keep it noindex, and review it before publishing.'
                    : 'Reload the approved topic queue or add reviewed PSFM service keywords before generation.',
                'approval_gate' => 'Management content approval.',
                'guardrail' => 'Drafts remain unpublished/noindex unless an authorized admin publishes separately.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Auto Backlink Review',
                'status' => 'Review Queue Only',
                'tone' => 'dark',
                'metric' => $backlinkOpportunityCount,
                'metric_label' => 'opportunity type(s)',
                'owner' => 'Marketing / Management',
                'next_action' => 'Review citations, partner mentions, case studies, and directory opportunities one by one before outreach.',
                'approval_gate' => 'Manual relevance and relationship approval.',
                'guardrail' => 'No automatic backlinks, paid link schemes, fake profiles, mass outreach, or duplicate Google profiles.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Google Business and Social Posts',
                'status' => 'Draft Guidance',
                'tone' => 'primary',
                'metric' => 0,
                'metric_label' => 'auto posts',
                'owner' => 'Marketing / Admin',
                'next_action' => 'Use Campaign Studio output to prepare Jeddah service post drafts for Google Business, LinkedIn, and social channels.',
                'approval_gate' => 'Manual login and publish approval in the official account.',
                'guardrail' => 'No Google Business, social, review, rating, or location change is made from Laravel.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'title' => 'AI Admin Panel Improvement',
                'status' => $automationReadinessScore >= 75 ? 'Operational' : 'Needs Review',
                'tone' => $automationReadinessScore >= 75 ? 'success' : 'warning',
                'metric' => $automationReadinessScore,
                'metric_label' => 'automation readiness',
                'owner' => 'Management / Admin',
                'next_action' => 'Use the daily command queue, evidence log, approval register, and connector work orders before scaling automation.',
                'approval_gate' => 'Management approval for connectors, publishing, outreach, hosting, DNS, or external accounts.',
                'guardrail' => 'The admin panel organizes work; it does not connect external tools or change infrastructure automatically.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
        ];
    }

    private function automationGoalCompletionAudit(
        ?SeoAutomationSetting $settings,
        int $queuedTopics,
        int $draftBlogCount,
        int $programmaticDraftCount,
        int $backlinkOpportunityCount,
        int $automationReadinessScore,
        ?array $campaignStudioConnectionEvidence = null
    ): array {
        $campaignReady = filled(config('campaign_studio.api_key'));
        $campaignConnectionPassed = ($campaignStudioConnectionEvidence['status'] ?? null) === 'passed';
        $backlinkProspectCount = Schema::hasTable('ai_approval_items')
            ? AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->count()
            : 0;
        $socialPacketCount = Schema::hasTable('ai_approval_items')
            ? AiApprovalItem::where('key', 'like', 'social-post-approval-%')->count()
            : 0;
        $chromeGoogleEvidence = $this->chromeGoogleEvidenceSummary();

        return [
            [
                'requirement' => 'Campaign Studio connected',
                'status' => $campaignConnectionPassed ? 'Connection Verified' : ($campaignReady ? 'Live Ready' : 'Needs API Key'),
                'tone' => $campaignConnectionPassed ? 'success' : ($campaignReady ? 'primary' : 'warning'),
                'evidence_weight' => $campaignConnectionPassed ? 100 : ($campaignReady ? 80 : 35),
                'evidence' => $campaignConnectionPassed
                    ? 'Latest Campaign Studio connection test passed; OpenAI-backed campaign generation is ready for reviewed copy, image prompts, post drafts, channel plans, and guardrails.'
                    : ($campaignReady
                        ? 'OpenAI key configured; Campaign Studio can generate reviewed copy, image prompts, post drafts, channel plans, and guardrails.'
                        : 'Campaign Studio UI is present, but generation needs the server OpenAI API key.'
                    ),
                'next_step' => $campaignConnectionPassed || $campaignReady ? 'Generate campaign packs and prepare post approval packets.' : 'Configure API key in server environment.',
                'guardrail' => 'No campaign is published, sent, or posted automatically.',
            ],
            [
                'requirement' => 'Auto backlink workflow',
                'status' => $backlinkProspectCount > 0 ? 'Approval Ready' : 'Review Queue Ready',
                'tone' => $backlinkProspectCount > 0 ? 'primary' : 'warning',
                'evidence_weight' => $backlinkProspectCount > 0 ? 75 : 55,
                'evidence' => "{$backlinkOpportunityCount} authority opportunity type(s); {$backlinkProspectCount} internal backlink prospect approval item(s).",
                'next_step' => $backlinkProspectCount > 0 ? 'Approve only legitimate citation, partner, and case-study opportunities.' : 'Use Generate Review Prospects to create approval items.',
                'guardrail' => 'No automatic backlinks, directory submissions, outreach, paid-link claims, fake profiles, or fake reviews.',
            ],
            [
                'requirement' => 'Programmatic city + service pages',
                'status' => $programmaticDraftCount > 0 ? 'Draft Review Active' : 'Generator Ready',
                'tone' => $programmaticDraftCount > 0 ? 'primary' : 'secondary',
                'evidence_weight' => $programmaticDraftCount > 0 ? 80 : 60,
                'evidence' => "{$programmaticDraftCount} draft city/service page(s) currently waiting for SEO review.",
                'next_step' => $programmaticDraftCount > 0 ? 'Review metadata, Arabic readiness, internal links, and safe claim wording.' : 'Generate safe draft set from SEO Automation when management approves.',
                'guardrail' => 'No route, slug, canonical, redirect, sitemap, or publish-status change without explicit admin action.',
            ],
            [
                'requirement' => 'Google Business and social posts',
                'status' => $socialPacketCount > 0 ? 'Approval Packet Ready' : 'Draft Workflow Ready',
                'tone' => $socialPacketCount > 0 ? 'primary' : 'warning',
                'evidence_weight' => $socialPacketCount > 0 ? 75 : 50,
                'evidence' => "{$socialPacketCount} internal post approval item(s) for Google Business, LinkedIn, website/news, and WhatsApp workflows.",
                'next_step' => $socialPacketCount > 0 ? 'Approve copy and publish manually in the correct logged-in account.' : 'Prepare post approval packet from Campaign Studio or Automation Center.',
                'guardrail' => 'No Google Business post, social post, message, review, rating, location change, or account connection is made from Laravel.',
            ],
            [
                'requirement' => 'Daily generated blog drafts',
                'status' => $settings?->daily_generation_enabled ? 'Scheduled Draft Mode' : 'Manual Draft Mode',
                'tone' => $settings?->daily_generation_enabled ? 'success' : 'warning',
                'evidence_weight' => $settings?->daily_generation_enabled ? 85 : 65,
                'evidence' => "{$queuedTopics} queued topic(s), {$draftBlogCount} generated draft(s) awaiting review. Default time: " . ($settings?->default_generation_time ?: '09:00') . ' Asia/Riyadh.',
                'next_step' => $settings?->daily_generation_enabled ? 'Review generated drafts before publishing.' : 'Enable daily draft generation only when management wants scheduled draft creation.',
                'guardrail' => 'Drafts remain noindex/unpublished unless an authorized admin separately publishes them.',
            ],
            [
                'requirement' => 'AI Admin Panel improvement',
                'status' => 'Live',
                'tone' => 'success',
                'evidence_weight' => 100,
                'evidence' => "Automation readiness score: {$automationReadinessScore}%. Center includes approvals, evidence, risk register, command queue, KPI snapshot, and executive report.",
                'next_step' => 'Use the daily command queue and approval register to manage rollout decisions.',
                'guardrail' => 'Dashboard actions are review-first and do not alter public websites or external accounts automatically.',
            ],
            [
                'requirement' => 'Chrome / Google direct access',
                'status' => $chromeGoogleEvidence['count'] > 0 ? 'Evidence Logged' : 'External Access Required',
                'tone' => $chromeGoogleEvidence['count'] > 0 ? 'success' : 'dark',
                'evidence_weight' => $chromeGoogleEvidence['count'] > 0 ? 80 : 35,
                'evidence' => $chromeGoogleEvidence['count'] > 0
                    ? $chromeGoogleEvidence['summary']
                    : 'Laravel admin is prepared, but public Google Business/social publishing requires the logged-in browser account and human confirmation.',
                'next_step' => $chromeGoogleEvidence['count'] > 0
                    ? 'Use the logged evidence to resolve follow-ups such as duplicate GBP review, Search Console checks, and GTM preview decisions.'
                    : 'Open Chrome, confirm the correct Google Business/Profile account, then manually publish only approved content.',
                'guardrail' => 'Do not create duplicate profiles, change verification, or publish unsupported claims.',
            ],
        ];
    }

    private function automationGoalEvidenceScore(array $audit): array
    {
        $total = max(count($audit), 1);
        $score = (int) round(collect($audit)->avg(fn (array $item): int => (int) ($item['evidence_weight'] ?? 0)));
        $verifiedCount = collect($audit)->filter(fn (array $item): bool => in_array($item['status'], [
            'Connection Verified',
            'Live',
            'Evidence Logged',
            'Scheduled Draft Mode',
        ], true))->count();
        $reviewCount = collect($audit)->filter(fn (array $item): bool => in_array($item['status'], [
            'Live Ready',
            'Approval Ready',
            'Draft Review Active',
            'Approval Packet Ready',
            'Manual Draft Mode',
            'Review Queue Ready',
            'Generator Ready',
            'Draft Workflow Ready',
        ], true))->count();
        $externalCount = collect($audit)->filter(fn (array $item): bool => in_array($item['status'], [
            'Needs API Key',
            'External Access Required',
        ], true))->count();

        if ($score >= 85) {
            $label = 'Strong Evidence';
            $tone = 'success';
            $summary = 'Most priority automation goals have verified or management-review evidence.';
            $nextStep = 'Continue using approval packets, evidence logs, and manual publishing gates before scaling.';
        } elseif ($score >= 65) {
            $label = 'Review Evidence';
            $tone = 'warning';
            $summary = 'Core admin workflows are active, but some items still need review packets or external account proof.';
            $nextStep = 'Prioritize Campaign Studio proof, Google/social approval packets, and Chrome evidence notes.';
        } else {
            $label = 'External Proof Needed';
            $tone = 'danger';
            $summary = 'Several requested outcomes still depend on credentials, manual Google/Chrome proof, or management approvals.';
            $nextStep = 'Resolve external account access and record evidence before treating the objective as complete.';
        }

        return [
            'score' => max(0, min(100, $score)),
            'label' => $label,
            'tone' => $tone,
            'verified_count' => $verifiedCount,
            'review_count' => $reviewCount,
            'external_count' => $externalCount,
            'total' => $total,
            'summary' => $summary,
            'next_step' => $nextStep,
            'guardrail' => 'Evidence score is internal only; it does not publish content, create backlinks, change Google accounts, deploy code, or bypass human approval.',
        ];
    }

    private function executiveAutomationCommandCenter(
        array $automationGoalEvidenceScore,
        array $aiAdminCapabilityMatrix,
        array $growthAutomationControlBoard,
        array $backlinkAuthorityScorecard,
        array $socialPublishingReadinessScorecard,
        array $chromeDirectAccessReadinessScorecard,
        int $openFollowUps
    ): array {
        $capabilities = collect($aiAdminCapabilityMatrix)->keyBy('capability');
        $growthItems = collect($growthAutomationControlBoard)->keyBy('title');

        $campaign = $capabilities->get('Campaign Studio', []);
        $seoDrafts = $growthItems->get('Daily Generated Blog Drafts', []);
        $programmatic = $growthItems->get('Programmatic City + Service Pages', []);
        $crm = $capabilities->get('CRM AI Lead Review', []);
        $aiPanelScore = (int) ($automationGoalEvidenceScore['score'] ?? 0);

        return [
            [
                'area' => 'Campaign Studio Connection',
                'score' => ($campaign['status'] ?? '') === 'Connection Verified' ? 100 : (($campaign['status'] ?? '') === 'Test Needed' ? 70 : 35),
                'status' => (string) ($campaign['status'] ?? 'Review Required'),
                'tone' => (string) ($campaign['tone'] ?? 'warning'),
                'owner' => (string) ($campaign['owner'] ?? 'Marketing / Sales'),
                'next_step' => (string) ($campaign['next_step'] ?? 'Run a controlled Campaign Studio connection test and record evidence.'),
                'guardrail' => (string) ($campaign['guardrail'] ?? 'No campaign, WhatsApp message, email, ad, or social post is sent automatically.'),
                'route' => (string) ($campaign['route'] ?? 'backend_Campaign_Studio_Index'),
                'permission' => (string) ($campaign['permission'] ?? 'campaign_studio.view'),
            ],
            [
                'area' => 'Daily Review Draft Blogs',
                'score' => ($seoDrafts['status'] ?? '') === 'Live' ? 85 : 65,
                'status' => (string) ($seoDrafts['status'] ?? 'Review-first mode'),
                'tone' => (string) ($seoDrafts['tone'] ?? 'warning'),
                'owner' => (string) ($seoDrafts['owner'] ?? 'SEO / Marketing'),
                'next_step' => (string) ($seoDrafts['next_action'] ?? 'Generate and review safe noindex drafts before any publishing decision.'),
                'guardrail' => (string) ($seoDrafts['guardrail'] ?? 'No auto-publish, route rewrite, sitemap change, slug change, or canonical change.'),
                'route' => (string) ($seoDrafts['route'] ?? 'backend_Seo_Automation_Index'),
                'permission' => (string) ($seoDrafts['permission'] ?? 'seo_automation.view'),
            ],
            [
                'area' => 'Programmatic City + Service Pages',
                'score' => ($programmatic['metric'] ?? 0) > 0 ? 82 : 62,
                'status' => (string) ($programmatic['status'] ?? 'Draft generator ready'),
                'tone' => (string) ($programmatic['tone'] ?? 'warning'),
                'owner' => (string) ($programmatic['owner'] ?? 'SEO / Marketing'),
                'next_step' => (string) ($programmatic['next_action'] ?? 'Create draft city-service pages only after management approves the keyword set.'),
                'guardrail' => (string) ($programmatic['guardrail'] ?? 'Draft pages remain review-first and do not change live routes automatically.'),
                'route' => (string) ($programmatic['route'] ?? 'backend_Seo_Automation_Index'),
                'permission' => (string) ($programmatic['permission'] ?? 'seo_automation.view'),
            ],
            [
                'area' => 'Backlink Authority Review',
                'score' => (int) ($backlinkAuthorityScorecard['score'] ?? 0),
                'status' => (string) ($backlinkAuthorityScorecard['label'] ?? 'Review Required'),
                'tone' => (string) ($backlinkAuthorityScorecard['tone'] ?? 'warning'),
                'owner' => 'Marketing / Management',
                'next_step' => (string) ($backlinkAuthorityScorecard['next_step'] ?? 'Review legitimate authority prospects manually.'),
                'guardrail' => (string) ($backlinkAuthorityScorecard['guardrail'] ?? 'No automatic backlinks, paid links, fake profiles, or mass outreach.'),
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'area' => 'Google Business and Social Posts',
                'score' => (int) ($socialPublishingReadinessScorecard['score'] ?? 0),
                'status' => (string) ($socialPublishingReadinessScorecard['label'] ?? 'Approval Required'),
                'tone' => (string) ($socialPublishingReadinessScorecard['tone'] ?? 'warning'),
                'owner' => 'Marketing / Management',
                'next_step' => (string) ($socialPublishingReadinessScorecard['next_step'] ?? 'Prepare approval packets before manual publishing.'),
                'guardrail' => (string) ($socialPublishingReadinessScorecard['guardrail'] ?? 'No Google Business post, social post, review, rating, or profile edit from Laravel.'),
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'area' => 'Chrome / Google Direct Access',
                'score' => (int) ($chromeDirectAccessReadinessScorecard['score'] ?? 0),
                'status' => (string) ($chromeDirectAccessReadinessScorecard['label'] ?? 'Manual Proof Required'),
                'tone' => (string) ($chromeDirectAccessReadinessScorecard['tone'] ?? 'secondary'),
                'owner' => 'Admin / Management',
                'next_step' => (string) ($chromeDirectAccessReadinessScorecard['next_step'] ?? 'Confirm logged-in Google account context and record proof.'),
                'guardrail' => (string) ($chromeDirectAccessReadinessScorecard['guardrail'] ?? 'No Google edit, GTM publish, Search Console verification, or deployment from Laravel.'),
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'area' => 'AI Admin Panel and CRM Follow-up',
                'score' => $openFollowUps > 0 ? max(50, $aiPanelScore - 15) : $aiPanelScore,
                'status' => $openFollowUps > 0 ? 'Follow-up Review Needed' : (string) ($automationGoalEvidenceScore['label'] ?? 'Monitoring'),
                'tone' => $openFollowUps > 0 ? 'danger' : (string) ($automationGoalEvidenceScore['tone'] ?? 'success'),
                'owner' => (string) ($crm['owner'] ?? 'Sales / Operations'),
                'next_step' => $openFollowUps > 0
                    ? 'Clear same-day CRM follow-ups before expanding new automation or outreach.'
                    : (string) ($automationGoalEvidenceScore['next_step'] ?? 'Continue using approvals, evidence logs, and review-first automation.'),
                'guardrail' => 'This command center does not auto-send CRM replies, publish blogs, create backlinks, delete leads, sync external contacts, publish public posts, or connect accounts.',
                'route' => (string) ($crm['route'] ?? 'backend_Leads_Index'),
                'permission' => (string) ($crm['permission'] ?? 'leads.view'),
            ],
        ];
    }

    private function goalCompletionProofMatrix(
        array $automationGoalCompletionAudit,
        array $aiAdminCapabilityMatrix,
        array $executiveAutomationCommandCenter,
        array $chromeDirectAccessReadinessScorecard,
        array $socialPublishingReadinessScorecard,
        array $backlinkAuthorityScorecard
    ): array {
        $auditByRequirement = collect($automationGoalCompletionAudit)->keyBy('requirement');
        $capabilityByName = collect($aiAdminCapabilityMatrix)->keyBy('capability');
        $commandByArea = collect($executiveAutomationCommandCenter)->keyBy('area');

        $rows = [
            [
                'requirement' => 'Campaign Studio connected',
                'owner' => 'Marketing / Sales',
                'audit' => $auditByRequirement->get('Campaign Studio connected', []),
                'capability' => $capabilityByName->get('Campaign Studio', []),
                'command' => $commandByArea->get('Campaign Studio Connection', []),
                'external_dependency' => 'OpenAI server configuration and Campaign Studio test proof only; no public channel publishing.',
                'next_proof_action' => 'Run or review the Campaign Studio connection proof, then generate only approval-ready campaign packs.',
            ],
            [
                'requirement' => 'Review-only backlink authority workflow',
                'owner' => 'Marketing / Management',
                'audit' => $auditByRequirement->get('Auto backlink workflow', []),
                'capability' => $capabilityByName->get('Backlink Authority Review', []),
                'command' => $commandByArea->get('Backlink Authority Review', []),
                'external_dependency' => 'Manual source verification, management approval, and human outreach proof.',
                'next_proof_action' => ($backlinkAuthorityScorecard['next_step'] ?? 'Validate source legitimacy, NAP, anchor text, and outreach owner before any manual submission.'),
            ],
            [
                'requirement' => 'Programmatic city + service pages',
                'owner' => 'SEO / Content',
                'audit' => $auditByRequirement->get('Programmatic city + service pages', []),
                'capability' => $capabilityByName->get('Programmatic City + Service Pages', []),
                'command' => $commandByArea->get('Programmatic City + Service Pages', []),
                'external_dependency' => 'Management approval for indexing, internal links, sitemap inclusion, and final claim review.',
                'next_proof_action' => 'Review English and Arabic drafts, noindex protection, canonical safety, and service-city claim accuracy.',
            ],
            [
                'requirement' => 'Google Business and social posts',
                'owner' => 'Marketing / Admin',
                'audit' => $auditByRequirement->get('Google Business and social posts', []),
                'capability' => $capabilityByName->get('Google Business / Social Posts', []),
                'command' => $commandByArea->get('Google Business and Social Posts', []),
                'external_dependency' => 'Chrome/manual proof required in official Google Business, LinkedIn, website, or WhatsApp account.',
                'next_proof_action' => ($socialPublishingReadinessScorecard['next_step'] ?? 'Approve final copy, publish manually in the correct account, and record screenshot or URL proof.'),
            ],
            [
                'requirement' => 'Daily generated draft blogs',
                'owner' => 'SEO / Management',
                'audit' => $auditByRequirement->get('Daily generated blog drafts', []),
                'capability' => $capabilityByName->get('SEO Daily Drafts', []),
                'command' => $commandByArea->get('Daily Review Draft Blogs', []),
                'external_dependency' => 'DreamHost cron proof if scheduled mode is used; admin approval before publication.',
                'next_proof_action' => 'Confirm latest draft evidence, queue health, cron proof, and noindex/unpublished protection before publishing review.',
            ],
            [
                'requirement' => 'AI Admin Panel improvement',
                'owner' => 'Management',
                'audit' => $auditByRequirement->get('AI Admin Panel improvement', []),
                'capability' => $capabilityByName->get('Overall AI Admin Readiness', []),
                'command' => $commandByArea->get('AI Admin Panel and CRM Follow-up', []),
                'external_dependency' => 'Internal admin adoption, evidence discipline, and staff follow-up completion.',
                'next_proof_action' => 'Use the command queue, approval register, risk board, CRM follow-ups, and evidence log as the operating routine.',
            ],
            [
                'requirement' => 'Chrome / Google direct access',
                'owner' => 'Admin / Management',
                'audit' => $auditByRequirement->get('Chrome / Google direct access', []),
                'capability' => $capabilityByName->get('Chrome / Google Direct Access', []),
                'command' => $commandByArea->get('Chrome / Google Direct Access', []),
                'external_dependency' => 'Logged-in Chrome account, manual 2FA/CAPTCHA, Google account confirmation, and recorded evidence.',
                'next_proof_action' => ($chromeDirectAccessReadinessScorecard['next_step'] ?? 'Open official Google destinations in Chrome and record proof after each check.'),
            ],
        ];

        return collect($rows)
            ->map(function (array $row): array {
                $audit = $row['audit'];
                $capability = $row['capability'];
                $command = $row['command'];
                $auditWeight = (int) ($audit['evidence_weight'] ?? 0);
                $commandScore = (int) ($command['score'] ?? $auditWeight);
                $evidenceStrength = max(0, min(100, (int) round(($auditWeight + $commandScore) / 2)));
                $status = (string) ($audit['status'] ?? ($capability['status'] ?? 'Review Required'));
                $needsExternalProof = str_contains(Str::lower($row['external_dependency']), 'chrome')
                    || str_contains(Str::lower($status), 'external')
                    || str_contains(Str::lower($status), 'manual')
                    || str_contains(Str::lower($row['next_proof_action']), 'manual');

                if ($evidenceStrength >= 90 && !$needsExternalProof) {
                    $completionState = 'Internally Verified';
                    $tone = 'success';
                } elseif ($evidenceStrength >= 70) {
                    $completionState = $needsExternalProof ? 'Chrome/manual proof required' : 'Management review ready';
                    $tone = $needsExternalProof ? 'warning' : 'primary';
                } elseif ($evidenceStrength >= 50) {
                    $completionState = 'Prepare proof';
                    $tone = 'secondary';
                } else {
                    $completionState = 'External setup needed';
                    $tone = 'dark';
                }

                return [
                    'requirement' => $row['requirement'],
                    'owner' => $row['owner'],
                    'status' => $status,
                    'completion_state' => $completionState,
                    'tone' => $tone,
                    'evidence_strength' => $evidenceStrength,
                    'current_proof' => (string) ($audit['evidence'] ?? ($capability['evidence'] ?? 'Proof not recorded yet.')),
                    'next_proof_action' => $row['next_proof_action'],
                    'external_dependency' => $row['external_dependency'],
                    'guardrail' => (string) ($audit['guardrail'] ?? ($capability['guardrail'] ?? 'Human approval remains required.')),
                    'route' => (string) ($command['route'] ?? ($capability['route'] ?? 'backend_Automation_Center_Index')),
                    'permission' => (string) ($command['permission'] ?? ($capability['permission'] ?? 'automation_center.view')),
                ];
            })
            ->values()
            ->all();
    }

    private function remainingCompletionActions(
        array $goalCompletionProofMatrix,
        array $automationGoalEvidenceScore,
        array $chromeDirectAccessReadinessScorecard
    ): array {
        $matrix = collect($goalCompletionProofMatrix);

        $actions = $matrix
            ->reject(fn (array $item): bool => ($item['completion_state'] ?? '') === 'Internally Verified')
            ->map(function (array $item): array {
                $state = (string) ($item['completion_state'] ?? 'Review');
                $strength = (int) ($item['evidence_strength'] ?? 0);
                $requiresManualProof = str_contains(Str::lower($state), 'chrome')
                    || str_contains(Str::lower($state), 'manual')
                    || str_contains(Str::lower((string) ($item['external_dependency'] ?? '')), 'manual')
                    || str_contains(Str::lower((string) ($item['external_dependency'] ?? '')), 'logged-in');

                $priority = $requiresManualProof || $strength < 60 ? 'High' : ($strength < 80 ? 'Medium' : 'Low');
                $tone = match ($priority) {
                    'High' => 'danger',
                    'Medium' => 'warning',
                    default => 'primary',
                };

                return [
                    'title' => (string) ($item['requirement'] ?? 'Completion proof item'),
                    'priority' => $priority,
                    'tone' => $tone,
                    'owner' => (string) ($item['owner'] ?? 'Management'),
                    'deadline' => $requiresManualProof ? 'Before final completion claim' : 'Next management review',
                    'action' => (string) ($item['next_proof_action'] ?? 'Record completion evidence and management decision.'),
                    'proof_required' => (string) ($item['external_dependency'] ?? 'Evidence note with owner, status, and next action.'),
                    'guardrail' => (string) ($item['guardrail'] ?? 'Human approval remains required.'),
                    'route' => (string) ($item['route'] ?? 'backend_Automation_Center_Index'),
                    'permission' => (string) ($item['permission'] ?? 'automation_center.view'),
                    'evidence_strength' => $strength,
                ];
            })
            ->sortBy([
                fn (array $a, array $b): int => ['High' => 0, 'Medium' => 1, 'Low' => 2][$a['priority']] <=> ['High' => 0, 'Medium' => 1, 'Low' => 2][$b['priority']],
                fn (array $a, array $b): int => $a['evidence_strength'] <=> $b['evidence_strength'],
            ])
            ->values();

        if ($actions->isEmpty()) {
            $actions = collect([
                [
                    'title' => 'Maintain evidence discipline',
                    'priority' => 'Low',
                    'tone' => 'success',
                    'owner' => 'Management',
                    'deadline' => 'Weekly review',
                    'action' => 'All tracked items are internally verified. Continue weekly evidence review and approval-first publishing controls.',
                    'proof_required' => 'Weekly management evidence note and current executive CSV export.',
                    'guardrail' => (string) ($automationGoalEvidenceScore['guardrail'] ?? 'No external action without human approval.'),
                    'route' => 'backend_Automation_Center_Index',
                    'permission' => 'automation_center.view',
                    'evidence_strength' => (int) ($automationGoalEvidenceScore['score'] ?? 100),
                ],
            ]);
        }

        $chromeScore = (int) ($chromeDirectAccessReadinessScorecard['score'] ?? 0);

        return $actions
            ->take(6)
            ->values()
            ->map(function (array $item, int $index) use ($chromeScore): array {
                $manualContext = $chromeScore < 85 && str_contains(Str::lower($item['proof_required']), 'chrome')
                    ? ' Chrome readiness is below final execution level; finish account proof first.'
                    : '';

                return array_merge($item, [
                    'rank' => $index + 1,
                    'proof_required' => trim($item['proof_required'] . $manualContext),
                ]);
            })
            ->all();
    }

    private function finalAutomationGoNoGoGate(
        array $goalCompletionProofMatrix,
        array $remainingCompletionActions,
        array $automationGoalEvidenceScore
    ): array {
        $matrix = collect($goalCompletionProofMatrix);
        $blocked = $matrix->filter(fn (array $item): bool => ($item['completion_state'] ?? '') !== 'Internally Verified');
        $manualProofItems = $matrix->filter(function (array $item): bool {
            $dependency = Str::lower((string) ($item['external_dependency'] ?? ''));

            return str_contains($dependency, 'chrome')
                || str_contains($dependency, 'manual')
                || str_contains($dependency, 'logged-in')
                || str_contains($dependency, 'google');
        });
        $lowestStrength = (int) $matrix->min('evidence_strength');
        $score = (int) ($automationGoalEvidenceScore['score'] ?? 0);
        $ready = $blocked->isEmpty() && $score >= 90;

        return [
            'decision' => $ready ? 'GO - evidence verified' : 'NO-GO - proof still required',
            'tone' => $ready ? 'success' : 'danger',
            'score' => $score,
            'lowest_evidence_strength' => $lowestStrength,
            'verified_count' => $matrix->where('completion_state', 'Internally Verified')->count(),
            'blocked_count' => $blocked->count(),
            'manual_proof_count' => $manualProofItems->count(),
            'summary' => $ready
                ? 'All tracked requirements are internally verified. Continue weekly evidence discipline before scaling automation.'
                : 'The broad automation objective is not final-complete yet because some areas still need Chrome/manual proof, management approval, or external account evidence.',
            'top_blockers' => $blocked
                ->take(4)
                ->map(fn (array $item): array => [
                    'requirement' => (string) ($item['requirement'] ?? 'Completion item'),
                    'state' => (string) ($item['completion_state'] ?? 'Review required'),
                    'next_action' => (string) ($item['next_proof_action'] ?? 'Record management proof.'),
                    'proof_required' => (string) ($item['external_dependency'] ?? 'Evidence note required.'),
                ])
                ->values()
                ->all(),
            'next_action' => $remainingCompletionActions[0]['action'] ?? 'Record final management evidence and keep human approval gates active.',
            'guardrail' => 'This final gate is advisory only. It does not log into Chrome, publish posts, create backlinks, enable cron, change Google tools, deploy websites, or mark the full objective complete.',
        ];
    }

    private function chromeGoogleEvidenceSummary(): array
    {
        if (!Schema::hasTable('ai_decision_evidence')) {
            return [
                'count' => 0,
                'summary' => 'No Chrome/Google evidence table is available yet.',
            ];
        }

        $count = AiDecisionEvidence::where('decision_key', 'like', 'chrome-google-work-order-%')->count();
        $latest = AiDecisionEvidence::where('decision_key', 'like', 'chrome-google-work-order-%')->latest('id')->first();

        return [
            'count' => $count,
            'summary' => $count > 0
                ? "{$count} Chrome/Google evidence note(s) logged. Latest: " . Str::limit($latest?->evidence_note ?: 'Evidence recorded for Google account workflow.', 220)
                : 'No Chrome/Google evidence has been logged yet.',
        ];
    }

    private function chromeGoogleFollowUpBoard(): array
    {
        if (!Schema::hasTable('ai_decision_evidence')) {
            return [];
        }

        $keys = [
            'chrome-google-work-order-google-business-profile',
            'chrome-google-work-order-google-analytics',
            'chrome-google-work-order-google-tag-manager',
            'chrome-google-work-order-google-search-console',
            'seo-psfm-sa-search-console-follow-up',
            'seo-psfmbd-search-console-follow-up',
        ];

        return AiDecisionEvidence::whereIn('decision_key', $keys)
            ->latest('id')
            ->get()
            ->unique('decision_key')
            ->map(function (AiDecisionEvidence $evidence): array {
                $priority = str_contains($evidence->decision_key, 'google-business-profile')
                    || str_contains($evidence->decision_key, 'psfm-sa-search-console')
                    ? 'High'
                    : 'Medium';

                return [
                    'decision_key' => $evidence->decision_key,
                    'title' => $evidence->decision_title,
                    'status' => $evidence->status,
                    'priority' => $priority,
                    'tone' => match ($evidence->status) {
                        'Completed', 'Approved' => 'success',
                        'Blocked' => 'danger',
                        'On Hold' => 'dark',
                        default => $priority === 'High' ? 'warning' : 'primary',
                    },
                    'owner' => $evidence->owner ?: 'Management',
                    'follow_up_date' => $evidence->follow_up_date?->format('Y-m-d') ?: 'Set follow-up',
                    'evidence_note' => Str::limit($evidence->evidence_note, 220),
                    'next_step' => $evidence->next_step ?: 'Review evidence and update the next management action.',
                    'guardrail' => 'Internal evidence only. No Google edit, GTM publish, sitemap submission, social post, DNS change, backlink creation, or website deployment is triggered from this board.',
                ];
            })
            ->values()
            ->all();
    }

    private function chromeDirectAccessReadinessScorecard(array $launchpad, array $followUpBoard): array
    {
        $launchpadItems = collect($launchpad);
        $officialDestinationCount = $launchpadItems
            ->reject(fn (array $item): bool => ($item['tool'] ?? '') === 'Automation Evidence Log')
            ->count();
        $workOrderCount = $launchpadItems
            ->filter(fn (array $item): bool => ($item['work_order_status'] ?? 'Work order not prepared') !== 'Work order not prepared')
            ->count();
        $evidenceCount = $launchpadItems
            ->filter(fn (array $item): bool => ($item['last_evidence'] ?? 'No Chrome/Google evidence recorded yet.') !== 'No Chrome/Google evidence recorded yet.')
            ->count();
        $completedEvidenceCount = collect($followUpBoard)
            ->filter(fn (array $item): bool => in_array(($item['status'] ?? ''), ['Completed', 'Approved'], true))
            ->count();

        $totalItems = max($launchpadItems->count(), 1);
        $score = (int) round(
            (($workOrderCount / $totalItems) * 45)
            + (($evidenceCount / $totalItems) * 35)
            + (($completedEvidenceCount / $totalItems) * 20)
        );
        $score = max(0, min(100, $score));

        if ($score >= 85) {
            $label = 'Browser Execution Ready';
            $tone = 'success';
            $summary = 'Chrome/Google work orders, evidence notes, and completion proof are strong enough for controlled manual browser execution.';
            $nextStep = 'Open each official Google destination, confirm the logged-in account, complete the approved manual task, and record final proof.';
        } elseif ($workOrderCount > 0 || $evidenceCount > 0) {
            $label = 'Evidence Needed';
            $tone = 'warning';
            $summary = 'Chrome/Google work orders or evidence notes exist, but the proof set is not complete enough for broad manual execution.';
            $nextStep = 'Finish evidence logging for Google Business, Analytics, GTM, and Search Console before requesting final browser actions.';
        } else {
            $label = 'Prepare Work Orders';
            $tone = 'secondary';
            $summary = 'Official Google destinations are mapped, but no prepared work orders or proof logs are available yet.';
            $nextStep = 'Prepare Chrome/Google work orders, then record evidence after each logged-in browser check.';
        }

        return [
            'score' => $score,
            'label' => $label,
            'tone' => $tone,
            'official_destination_count' => $officialDestinationCount,
            'work_order_count' => $workOrderCount,
            'evidence_count' => $evidenceCount,
            'completed_evidence_count' => $completedEvidenceCount,
            'summary' => $summary,
            'next_step' => $nextStep,
            'guardrail' => 'No Google edit, GTM publish, Search Console verification, sitemap submission, Google Business post, DNS change, backlink creation, social post, or website deployment is triggered from this scorecard.',
        ];
    }

    private function chromeDirectAccessExecutionRunbook(array $launchpad, array $manualProofAssistantTemplates): array
    {
        $launchpadByTool = collect($launchpad)->keyBy('tool');
        $templateByTitle = collect($manualProofAssistantTemplates)->keyBy('title');

        $steps = [
            [
                'phase' => 'Before browser work',
                'title' => 'Confirm approved scope and work order',
                'owner' => 'Management / Admin',
                'status' => 'Required',
                'instruction' => 'Open Automation Center, review Remaining Completion Actions, confirm the related work order or approval packet, and identify the exact Google or social destination before opening Chrome.',
                'proof_required' => 'Approval item, work order, owner, target domain/profile/container/property, and management-approved scope.',
                'guardrail' => 'Do not start live Google, social, DNS, backlink, or publishing work without an internal approval item or evidence note target.',
            ],
            [
                'phase' => 'Chrome account check',
                'title' => 'Verify logged-in account and business context',
                'owner' => 'Admin / Management',
                'status' => 'Manual browser step',
                'instruction' => 'Open Chrome with the authorized PSFM Google session, complete any login, 2FA, or CAPTCHA manually, and confirm the visible account/business before any edit.',
                'proof_required' => $templateByTitle->get('Google Business Profile Check')['evidence_note_template']
                    ?? 'Screenshot or note showing the verified business/account, correct website, correct phone, no duplicate profile, and no warning.',
                'guardrail' => $launchpadByTool->get('Google Business Profile')['guardrail']
                    ?? 'Do not create duplicate profiles, change verification, edit ownership, add fake locations, or publish unsupported claims.',
            ],
            [
                'phase' => 'Measurement check',
                'title' => 'Check Analytics and GTM separately',
                'owner' => 'Marketing / Analytics',
                'status' => 'Manual browser step',
                'instruction' => 'Open Google Analytics and Tag Manager from the launchpad. Confirm the selected property/container belongs to the intended PSFM domain before preview, publish, or deployment decisions.',
                'proof_required' => 'GA4 property/stream ID, GTM container ID, preview status, one-pageview result where applicable, expected event names, and any container-quality warning.',
                'guardrail' => 'Do not create duplicate GA properties, delete historical data, publish GTM, install snippets, or enable duplicate pageviews without separate approval.',
            ],
            [
                'phase' => 'Search Console check',
                'title' => 'Verify ownership, sitemap, security, and manual actions',
                'owner' => 'SEO / Admin',
                'status' => 'Manual browser step',
                'instruction' => 'Open Search Console and inspect only the three PSFM domains and their https://www URL-prefix properties. Check sitemap status, security issues, manual actions, and one priority URL inspection result.',
                'proof_required' => $templateByTitle->get('Search Console Ownership and Sitemap Check')['evidence_note_template']
                    ?? 'Ownership status, sitemap result, security issues, manual actions, and inspected URL result for each checked property.',
                'guardrail' => $launchpadByTool->get('Google Search Console')['guardrail']
                    ?? 'Do not remove ownership, DNS records, verification files, or sitemap submissions without separate approval.',
            ],
            [
                'phase' => 'Publishing or backlink action',
                'title' => 'Execute only approved manual action',
                'owner' => 'Marketing / Admin',
                'status' => 'Approval gated',
                'instruction' => 'If the task is a Google Business/social post, backlink/citation, or campaign asset, use only approved copy and approved destinations. Confirm the final preview before any submit/post action.',
                'proof_required' => 'Approved copy/source URL, account/platform used, final preview, public URL or screenshot, submission date/time, responsible owner, and rejection reason if not completed.',
                'guardrail' => 'No fake reviews, fake ratings, unsupported claims, fake locations, paid link schemes, scraped outreach, bulk submissions, or automatic publishing.',
            ],
            [
                'phase' => 'After browser work',
                'title' => 'Record evidence and follow-up',
                'owner' => 'Admin / Management',
                'status' => 'Required',
                'instruction' => 'Return to Automation Center, use the Manual Completion Proof Assistant, fill the evidence form, set status, owner, next step, and follow-up date, then save the internal evidence note.',
                'proof_required' => 'Saved evidence note with decision key, status, owner, follow-up date, proof summary, screenshot/URL reference, and next action.',
                'guardrail' => 'Evidence logging is internal only and does not change Google, social accounts, websites, DNS, GTM, Search Console, backlinks, or hosting.',
            ],
        ];

        return collect($steps)
            ->map(fn (array $step, int $index): array => array_merge($step, [
                'step' => $index + 1,
                'tone' => match ($step['status']) {
                    'Required' => 'danger',
                    'Approval gated' => 'warning',
                    default => 'primary',
                },
            ]))
            ->all();
    }

    private function liveRolloutReadinessBoard(): array
    {
        $package = 'premium-chrome-direct-access-runbook-20260620-133820';
        $remoteRoot = '/home/dh_8hnbj2/premium-sa.com';
        $files = [
            'app/Http/Controllers/Backend/AutomationCenterController.php',
            'resources/views/backend/automation-center/index.blade.php',
        ];

        return [
            'package' => $package,
            'remote_root' => $remoteRoot,
            'scope' => 'Premium Laravel admin only',
            'files' => $files,
            'blocked_reason' => 'Live deployment is waiting for network/deployment approval availability in the execution environment.',
            'checks' => [
                [
                    'label' => 'Allowed production target',
                    'status' => 'Ready for approved deployment',
                    'tone' => 'success',
                    'owner' => 'Admin / IT',
                    'detail' => 'Deploy only to ' . $remoteRoot . ' using the premium DreamHost account. Do not use psfm1, Vercel, GitHub, DNS, psfm-sa.com, or psfmbd.com.',
                    'guardrail' => 'Stop immediately if the remote username/root is not dh_8hnbj2 / premium-sa.com.',
                ],
                [
                    'label' => 'Scoped file manifest',
                    'status' => 'Two production files',
                    'tone' => 'primary',
                    'owner' => 'Admin / Developer',
                    'detail' => 'Upload only: ' . implode(', ', $files) . '. No migrations, public website files, CRM routes, DNS, or Google configuration changes are included.',
                    'guardrail' => 'Do not upload unrelated Laravel files, PSFM-SA standalone files, Bangladesh source, .env, storage, vendor, or Vercel config.',
                ],
                [
                    'label' => 'Backup and checksum gate',
                    'status' => 'Required before live',
                    'tone' => 'danger',
                    'owner' => 'Admin / IT',
                    'detail' => 'Back up each existing remote file before replacement, upload the scoped file, read it back, compare SHA-256, and save the local deployment report.',
                    'guardrail' => 'If backup, upload, read-back, or checksum fails, stop and restore the backed-up files.',
                ],
                [
                    'label' => 'Cache clear gate',
                    'status' => 'Required after upload',
                    'tone' => 'warning',
                    'owner' => 'Admin / IT',
                    'detail' => 'Run Laravel optimize:clear, cache:clear, config:clear, route:clear, and view:clear from the premium root after upload.',
                    'guardrail' => 'Do not run migrations or database changes for this two-file admin UI package.',
                ],
                [
                    'label' => 'Live verification URLs',
                    'status' => 'Required after cache clear',
                    'tone' => 'primary',
                    'owner' => 'Admin / QA',
                    'detail' => 'Verify https://www.premium-sa.com/, /admin/login, /admin/dashboard/automation-center, /blog, /robots.txt, and /sitemap.xml remain healthy.',
                    'guardrail' => 'If a critical public/admin check fails, restore the timestamped backup and clear caches again.',
                ],
                [
                    'label' => 'Admin content proof',
                    'status' => 'Required after login',
                    'tone' => 'dark',
                    'owner' => 'Management / Admin',
                    'detail' => 'Confirm Automation Center shows Remaining Completion Actions, Goal Completion Proof Matrix, Chrome Direct Access Execution Runbook, and Manual Completion Proof Assistant.',
                    'guardrail' => 'This board confirms admin UI only; it does not perform Chrome, Google, GTM, Search Console, social, backlink, DNS, or hosting actions.',
                ],
            ],
        ];
    }

    private function googleMeasurementProfileBoard(): array
    {
        return [
            'summary' => 'Three separate PSFM Google measurement systems and the official Premium Support Facility Management Ltd Google Business Profile must remain distinct and evidence-backed.',
            'domains' => [
                [
                    'domain' => 'www.premium-sa.com',
                    'label' => 'PSFM Saudi Corporate',
                    'priority' => 'Critical',
                    'tone' => 'danger',
                    'owner' => 'Marketing / Analytics',
                    'ga4_id' => 'G-RK6LWFZMD1',
                    'gtm_status' => 'GTM-MS6TGLWB live, but GA4/Google tags are paused by Google malware scanning',
                    'search_console_properties' => 'premium-sa.com and https://www.premium-sa.com/',
                    'sitemap' => 'https://www.premium-sa.com/sitemap.xml',
                    'proof_required' => 'GA4 stream G-RK6LWFZMD1 is confirmed, but GTM must be repaired before Realtime can be trusted. Confirm one pageview after clean GTM preview.',
                    'current_issue' => 'Premium GTM container quality needs attention. GA4 Configuration Tag, GA4 Page View Tag, and Google Tag AW-17828843583 are flagged by Google malware scanning and paused. Default workspace also has old unpublished template changes.',
                    'next_step' => 'Do not publish the default workspace. Create a clean isolated workspace, remove flagged measurement path risk, rebuild native Google measurement only, preview, then publish only after container quality is clean.',
                    'guardrail' => 'Do not mix PSFM-SA or PSFMBD GA IDs, publish the flagged workspace, unpause malware-flagged tags without review, remove Search Console ownership, change DNS, or delete historical GA data.',
                ],
                [
                    'domain' => 'www.psfm-sa.com',
                    'label' => 'PSFM Saudi On-Demand',
                    'priority' => 'High',
                    'tone' => 'warning',
                    'owner' => 'Marketing / Analytics',
                    'ga4_id' => 'G-8QKVHKH1J5',
                    'gtm_status' => 'No live GTM while false-flag review remains under control',
                    'search_console_properties' => 'psfm-sa.com and https://www.psfm-sa.com/',
                    'sitemap' => 'https://www.psfm-sa.com/sitemap.xml',
                    'proof_required' => 'Direct GA4 fallback present, no live GTM snippet, Search Console sitemap success, no security issues, no manual actions, form action remains /lead-submit.',
                    'current_issue' => 'GTM remains staged because previous native Google tags were false-flagged. Live site safely uses direct GA4 fallback.',
                    'next_step' => 'Keep direct GA4 active until a clean GTM container passes preview with one pageview and the expected PSFM events.',
                    'guardrail' => 'Do not enable GTM until clean preview proves one pageview, correct events, and no malware/container-quality warning.',
                ],
                [
                    'domain' => 'www.psfmbd.com',
                    'label' => 'PSFM Bangladesh',
                    'priority' => 'High',
                    'tone' => 'primary',
                    'owner' => 'Marketing / Analytics',
                    'ga4_id' => 'G-28K92FM3RZ',
                    'gtm_status' => 'No live GTM until container ownership and preview are confirmed',
                    'search_console_properties' => 'psfmbd.com and https://www.psfmbd.com/',
                    'sitemap' => 'https://www.psfmbd.com/sitemap.xml',
                    'proof_required' => 'Existing GA4 property access confirmed, realtime signal, sitemap success, no security issues, no manual actions, no duplicate reporting property created.',
                    'current_issue' => 'Live site uses direct GA4. GTM container exists but is not installed publicly until ownership and preview are verified.',
                    'next_step' => 'Open GA Admin Data Stream and GTM preview for PSFMBD before any GTM snippet deployment decision.',
                    'guardrail' => 'Do not create duplicate Bangladesh GA4 property unless the existing owner account is unavailable and management separately approves fallback.',
                ],
            ],
            'business_profile' => [
                'title' => 'Premium Support Facility Management Ltd Google Business Profile',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Admin / Management',
                'english_name' => 'Premium Support Facility Management Ltd',
                'arabic_name' => 'شركة بريميوم سبورت فسيليتي منيجمنت المحدودة',
                'website' => 'https://www.premium-sa.com',
                'primary_phone' => '+966 12 696 9308',
                'secondary_phone' => '+966 12 616 8520',
                'location' => 'Al Faisaliyah, Jeddah, Saudi Arabia',
                'proof_required' => 'Verified public profile, correct English/Arabic name, correct phone order, correct website, Jeddah location, no duplicate profile, no verification reset, no suspension warning.',
                'guardrail' => 'Do not create duplicate PSFM profiles, change verification method, add fake locations, fake reviews, fake ratings, guaranteed claims, or unsupported service areas.',
            ],
        ];
    }

    private function premiumGtmRepairExecutionChecklist(): array
    {
        return [
            'title' => 'Premium GTM Repair Execution Checklist',
            'summary' => 'Controlled browser checklist for repairing premium-sa.com measurement without touching PSFM-SA, PSFMBD, DNS, public routes, or old flagged workspace changes.',
            'container' => 'premium-sa.com - Web / GTM-MS6TGLWB',
            'workspace' => 'PSFM Premium Measurement Cleanup - 2026-06-20',
            'version_name' => 'PSFM Premium GA4 clean measurement repair - 2026-06-20',
            'ga4_id' => 'G-RK6LWFZMD1',
            'approval_badge' => 'Management approval required',
            'steps' => [
                [
                    'label' => 'Confirm container context',
                    'owner' => 'Marketing / Analytics',
                    'status' => 'Required before editing',
                    'tone' => 'danger',
                    'detail' => 'Open Google Tag Manager under info@psfm-sa.com and confirm the active container is premium-sa.com - Web with container ID GTM-MS6TGLWB.',
                    'proof' => 'Screenshot or evidence note showing account, container ID, and Container Quality state.',
                ],
                [
                    'label' => 'Create isolated cleanup workspace',
                    'owner' => 'Marketing / Analytics',
                    'status' => 'Required before changes',
                    'tone' => 'warning',
                    'detail' => 'Create or use a clean workspace named PSFM Premium Measurement Cleanup - 2026-06-20. Do not publish the default workspace.',
                    'proof' => 'Workspace name, workspace changes count, and confirmation that default workspace template changes are not included.',
                ],
                [
                    'label' => 'Avoid old flagged measurement path',
                    'owner' => 'Analytics / QA',
                    'status' => 'Critical guardrail',
                    'tone' => 'danger',
                    'detail' => 'Do not unpause or republish old flagged tags: GA4 Configuration Tag, GA4 Page View Tag, and Google Tag AW-17828843583. Rebuild native Google measurement cleanly instead.',
                    'proof' => 'Tags list evidence showing only clean native Google measurement items in the isolated workspace.',
                ],
                [
                    'label' => 'Rebuild native GA4 only',
                    'owner' => 'Analytics',
                    'status' => 'After workspace isolation',
                    'tone' => 'primary',
                    'detail' => 'Add one native Google tag for G-RK6LWFZMD1 on all pages and PSFM event tags only after Container Quality shows no active malware or paused warning.',
                    'proof' => 'Tag Assistant Preview proof with one pageview and no duplicate GA4 pageview.',
                ],
                [
                    'label' => 'Preview and realtime validation',
                    'owner' => 'Marketing / QA',
                    'status' => 'Required before publish',
                    'tone' => 'dark',
                    'detail' => 'Use Tag Assistant Preview and GA4 Realtime/DebugView to verify one Premium pageview and expected PSFM events. Confirm no PSFM-SA or PSFMBD IDs are present.',
                    'proof' => 'Preview URL/session, GA4 Realtime timestamp, and event list evidence.',
                ],
                [
                    'label' => 'Publish only clean repair version',
                    'owner' => 'Management / Analytics',
                    'status' => 'Approval gate',
                    'tone' => 'success',
                    'detail' => 'Publish only after preview, Realtime, duplicate check, and Container Quality are clean. Use version name PSFM Premium GA4 clean measurement repair - 2026-06-20.',
                    'proof' => 'Published version summary and post-publish live-source check showing only GTM-MS6TGLWB for Premium.',
                ],
            ],
            'stop_conditions' => [
                'Stop if Google shows an active malware, paused-tag, verification, ownership, or suspicious-template warning.',
                'Stop if the workspace includes old Meta/custom template changes or unrelated unpublished changes.',
                'Stop if Tag Assistant shows duplicate GA4 pageviews or wrong-domain IDs.',
                'Stop if Search Console security/manual action issues appear for premium-sa.com.',
            ],
            'guardrail' => 'This checklist is an internal execution guide only. It does not log into Chrome, edit Google Tag Manager, publish GTM, change GA4, change DNS, create backlinks, deploy code, or touch psfm-sa.com or psfmbd.com.',
        ];
    }

    private function commandRelatedKpi(string $task, \Illuminate\Support\Collection $kpiByLabel): ?string
    {
        $task = strtolower($task);

        $map = [
            'lead' => 'Client Response Load',
            'follow' => 'Client Response Load',
            'seo' => 'SEO and AI Asset Backlog',
            'draft' => 'SEO and AI Asset Backlog',
            'email' => 'Email Delivery Risk',
            'connector' => 'Connector Governance Readiness',
            'risk' => 'Evidence Discipline',
            'evidence' => 'Evidence Discipline',
            'readiness' => 'Automation Readiness',
        ];

        foreach ($map as $needle => $label) {
            if (str_contains($task, $needle) && $kpiByLabel->has($label)) {
                return $label;
            }
        }

        return null;
    }

    private function chartSegments(array $segments): array
    {
        $total = array_sum(array_map(fn (array $segment): int => max(0, (int) ($segment['value'] ?? 0)), $segments));

        if ($total < 1) {
            return [
                [
                    'label' => 'No active backlog',
                    'value' => 0,
                    'tone' => 'success',
                    'percent' => 100,
                ],
            ];
        }

        return array_map(function (array $segment) use ($total): array {
            $value = max(0, (int) ($segment['value'] ?? 0));

            return [
                'label' => (string) ($segment['label'] ?? 'Signal'),
                'value' => $value,
                'tone' => (string) ($segment['tone'] ?? 'secondary'),
                'percent' => $value > 0 ? max(6, (int) round(($value / $total) * 100)) : 0,
            ];
        }, $segments);
    }

    private function backlinkOpportunities(): array
    {
        return [
            [
                'channel' => 'Saudi business directories',
                'example' => 'Chamber-style listings, local facility service directories, verified company profiles',
                'anchor' => 'Premium Support Facility Management Ltd',
                'risk' => 'Low',
                'score' => 86,
                'expected_value' => 'NAP consistency, local trust signal, and branded discovery for Saudi facility service searches.',
                'proof_required' => 'Directory URL, publisher legitimacy, screenshot of name/address/phone/website, and category match.',
                'reject_if' => 'Reject if the directory sells bulk links, allows fake locations, hides ownership, or lists irrelevant industries.',
                'next_step' => 'Verify listing quality, NAP consistency, and website URL before submission.',
            ],
            [
                'channel' => 'Client and project case studies',
                'example' => 'Approved client stories, facility support outcomes, industry pages',
                'anchor' => 'facility management company in Saudi Arabia',
                'risk' => 'Low',
                'score' => 82,
                'expected_value' => 'Authority through real project proof, service capability context, and sector relevance.',
                'proof_required' => 'Written client approval, approved project scope, approved wording, and approved image/logo use if any.',
                'reject_if' => 'Reject if client names, logos, photos, results, or scope details are not explicitly approved.',
                'next_step' => 'Request written client approval before publishing names, logos, or project details.',
            ],
            [
                'channel' => 'Vendor and partner profiles',
                'example' => 'Supplier pages, subcontractor capability profiles, partner mention pages',
                'anchor' => 'maintenance and manpower support in Jeddah',
                'risk' => 'Medium',
                'score' => 74,
                'expected_value' => 'Relationship-based referral authority and better supplier/client context for facility services.',
                'proof_required' => 'Partner relationship note, approved profile text, target URL, anchor wording, and responsible contact.',
                'reject_if' => 'Reject if the partner page is unrelated, low-quality, paid-only, or asks for reciprocal spam links.',
                'next_step' => 'Use relationship-based outreach only; avoid mass automated messages.',
            ],
            [
                'channel' => 'Recruitment and manpower resources',
                'example' => 'Employer profile pages, HR partnership pages, overseas recruitment references',
                'anchor' => 'manpower supply company in Saudi Arabia',
                'risk' => 'Medium',
                'score' => 72,
                'expected_value' => 'Supports manpower authority and employer credibility while keeping claims factual.',
                'proof_required' => 'Approved recruitment wording, compliance-safe service scope, target page, and HR/management approval.',
                'reject_if' => 'Reject if the page implies visa guarantees, employment guarantees, fake demand, or unverified agency claims.',
                'next_step' => 'Keep claims factual and align with approved HR/recruitment wording.',
            ],
        ];
    }

    private function backlinkAuthorityScorecard(array $opportunities): array
    {
        $opportunityCount = count($opportunities);
        $averageQualityScore = $opportunityCount > 0
            ? (int) round(collect($opportunities)->avg(fn (array $item): int => (int) ($item['score'] ?? 0)))
            : 0;
        $lowRiskCount = collect($opportunities)->where('risk', 'Low')->count();
        $mediumRiskCount = collect($opportunities)->where('risk', 'Medium')->count();
        $approvalItemCount = Schema::hasTable('ai_approval_items')
            ? AiApprovalItem::where('key', 'like', 'backlink-prospect-%')->count()
            : 0;
        $historyCount = Schema::hasTable('ai_approval_histories')
            ? AiApprovalHistory::where('item_key', 'like', 'backlink-prospect-%')->count()
            : 0;

        $readinessBoost = $approvalItemCount > 0 ? 10 : 0;
        $evidenceBoost = $historyCount > 0 ? 5 : 0;
        $riskAdjustment = $mediumRiskCount > $lowRiskCount ? -5 : 0;
        $score = max(0, min(100, $averageQualityScore + $readinessBoost + $evidenceBoost + $riskAdjustment));

        if ($approvalItemCount > 0 && $score >= 85) {
            $label = 'Approval Ready';
            $tone = 'success';
            $summary = 'Authority prospects have internal approval records and enough quality evidence for management review.';
            $nextStep = 'Review each source URL, NAP proof, anchor wording, and outreach owner before any manual submission.';
        } elseif ($opportunityCount > 0) {
            $label = 'Prospects Need Review';
            $tone = 'warning';
            $summary = 'Authority opportunities are defined, but management should generate or refresh approval records before outreach.';
            $nextStep = 'Use Generate Review Prospects, then approve only legitimate Saudi/GCC-relevant sources.';
        } else {
            $label = 'Not Prepared';
            $tone = 'secondary';
            $summary = 'No authority opportunities are currently available for review.';
            $nextStep = 'Prepare a reviewed authority opportunity list before considering any outreach.';
        }

        return [
            'score' => $score,
            'label' => $label,
            'tone' => $tone,
            'opportunity_count' => $opportunityCount,
            'approval_item_count' => $approvalItemCount,
            'history_count' => $historyCount,
            'low_risk_count' => $lowRiskCount,
            'medium_risk_count' => $mediumRiskCount,
            'summary' => $summary,
            'next_step' => $nextStep,
            'guardrail' => 'No automatic backlinks, directory submissions, paid links, fake profiles, fake reviews, mass outreach, or scraped contact campaigns.',
        ];
    }

    private function backlinkApprovalChecklist(): array
    {
        return [
            [
                'check' => 'Source relevance and legitimacy',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Marketing / Management',
                'status' => 'Required before approval',
                'approval_rule' => 'Approve only Saudi/GCC-relevant business directories, client-approved case studies, credible partner pages, or legitimate recruitment/employer listings.',
                'proof' => 'Source URL, publisher/company name, relevance note, and why the listing supports PSFM authority.',
                'guardrail' => 'Reject paid link schemes, link farms, spam directories, fake profiles, fake reviews, adult/gambling/crypto sites, and irrelevant mass listings.',
            ],
            [
                'check' => 'NAP and profile consistency',
                'priority' => 'High',
                'tone' => 'warning',
                'owner' => 'Admin / SEO',
                'status' => 'Review required',
                'approval_rule' => 'Confirm business name, website, Jeddah location wording, phone, email, and service categories match approved PSFM corporate details.',
                'proof' => 'Screenshot or draft profile showing name, address/location wording, phone, email, and website before submission.',
                'guardrail' => 'Do not create duplicate Google Business profiles, fake branch locations, unverified offices, or unsupported service-area claims.',
            ],
            [
                'check' => 'Anchor and wording safety',
                'priority' => 'High',
                'tone' => 'primary',
                'owner' => 'SEO / Content',
                'status' => 'Manual approval',
                'approval_rule' => 'Use mostly branded or natural anchors, with limited service-category wording only where editorially relevant.',
                'proof' => 'Approved anchor text, destination URL, surrounding wording, and target page fit.',
                'guardrail' => 'Avoid keyword stuffing, exact-match bulk anchors, guaranteed ranking claims, fake certifications, fake client names, or invented awards.',
            ],
            [
                'check' => 'Outreach and submission control',
                'priority' => 'Medium',
                'tone' => 'dark',
                'owner' => 'Marketing / Sales',
                'status' => 'Human-only',
                'approval_rule' => 'Submit or contact manually only after management approval and evidence logging.',
                'proof' => 'Approval item status, responsible sender, approved message, submission date, and follow-up date.',
                'guardrail' => 'No automated submissions, scraped contact outreach, mass emails, purchased backlinks, or unapproved external account connections.',
            ],
        ];
    }

    private function backlinkOutreachApprovalChecklist(array $opportunities, array $scorecard): array
    {
        $hasProspects = count($opportunities) > 0;
        $score = (int) ($scorecard['score'] ?? 0);

        return [
            [
                'label' => 'Prospect legitimacy proof',
                'owner' => 'SEO / Admin',
                'status' => $hasProspects ? 'Required before outreach' : 'Prepare prospects first',
                'tone' => $hasProspects ? 'warning' : 'secondary',
                'detail' => 'Confirm source relevance, publisher identity, Saudi/GCC fit, category match, and public URL quality before any listing, citation, or outreach action.',
                'proof' => 'Source URL, screenshot/reference, domain relevance note, PSFM service category match, and rejection reason if unsafe.',
                'guardrail' => 'No link farms, paid link schemes, spam directories, adult/gambling/crypto sites, fake profiles, fake reviews, fake locations, or irrelevant bulk listings.',
            ],
            [
                'label' => 'NAP and claim consistency',
                'owner' => 'Management / Marketing',
                'status' => 'Management approval',
                'tone' => 'danger',
                'detail' => 'Verify PSFM name, Jeddah/Saudi location wording, phone, email, website, service list, and corporate claims against approved profile details.',
                'proof' => 'Approved NAP/citation text, service category, target URL, location wording, and claim review note.',
                'guardrail' => 'No invented certifications, fake client names, fake project results, fake branches, guaranteed rankings, or unsupported service availability claims.',
            ],
            [
                'label' => 'Anchor and destination safety',
                'owner' => 'SEO / Content',
                'status' => $score >= 85 ? 'Ready for manual review' : 'Manual review',
                'tone' => $score >= 85 ? 'success' : 'primary',
                'detail' => 'Use mostly branded or natural anchor text and match each approved link to a relevant corporate, service, city, or content page.',
                'proof' => 'Anchor text, destination URL, surrounding wording, page-fit note, and confirmation that no existing route or canonical is changed.',
                'guardrail' => 'No exact-match bulk anchors, hidden links, doorway pages, irrelevant landing pages, duplicate mass submissions, or sitemap/canonical changes.',
            ],
            [
                'label' => 'Human outreach control',
                'owner' => 'Sales / Marketing',
                'status' => 'Human-only',
                'tone' => 'dark',
                'detail' => 'Contact, submit, or follow up manually only after approval evidence is recorded and the responsible team member is assigned.',
                'proof' => 'Approved sender, approved message, submission date, follow-up date, evidence note, and management approval record.',
                'guardrail' => 'No automated submissions, scraped contact campaigns, mass emails, purchased backlinks, connector-based bulk outreach, or external account changes.',
            ],
        ];
    }

    private function backlinkOutreachDraftPack(array $opportunities): array
    {
        return collect($opportunities)
            ->map(function (array $opportunity): array {
                $channel = (string) ($opportunity['channel'] ?? 'Authority opportunity');
                $anchor = (string) ($opportunity['anchor'] ?? 'Premium Support Facility Management Ltd');
                $targetPage = match ($channel) {
                    'Saudi business directories' => 'https://www.premium-sa.com/',
                    'Client and project case studies' => 'https://www.premium-sa.com/projects',
                    'Vendor and partner profiles' => 'https://www.premium-sa.com/services',
                    'Recruitment and manpower resources' => 'https://www.premium-sa.com/service/manpower-supply',
                    default => 'https://www.premium-sa.com/',
                };

                return [
                    'channel' => $channel,
                    'risk' => (string) ($opportunity['risk'] ?? 'Review'),
                    'score' => (int) ($opportunity['score'] ?? 0),
                    'target_page' => $targetPage,
                    'approved_anchor_direction' => $anchor,
                    'subject' => 'Premium Support Facility Management Ltd profile review request',
                    'message' => "Dear Team,\n\nPremium Support Facility Management Ltd is a Jeddah-based facility management, manpower supply, cleaning, maintenance, and contracting support company serving corporate, commercial, hospitality, retail, industrial, and project locations in Saudi Arabia.\n\nWe would like to request a professional profile or listing review for your platform under the most relevant facility management or business services category. Please use only the approved company name, website, service scope, and contact information shared by our team.\n\nRecommended link direction: {$targetPage}\nRecommended anchor direction: {$anchor}\n\nKindly confirm the listing/category details before publishing so our management team can approve the final public wording.\n\nRegards,\nPremium Support Facility Management Ltd",
                    'short_follow_up' => 'Dear Team, following up on the PSFM company profile/listing review request. Please share the draft listing or category placement for management approval before it is published.',
                    'profile_summary' => 'Premium Support Facility Management Ltd provides facility management, manpower supply, cleaning, AC/HVAC, MEP, civil works, and maintenance support for businesses and project sites in Saudi Arabia. PSFM is based in Jeddah and uses review-first coordination for professional service enquiries.',
                    'proof_required' => (string) ($opportunity['proof_required'] ?? 'Source URL, draft listing, approved wording, anchor text, target URL, and management approval.'),
                    'reject_if' => (string) ($opportunity['reject_if'] ?? 'Reject if source quality, claims, or public wording cannot be verified.'),
                    'guardrail' => 'Manual outreach draft only. Do not auto-send, mass-submit, buy links, use scraped contact lists, create fake profiles, publish unapproved claims, or use exact-match bulk anchors.',
                ];
            })
            ->values()
            ->all();
    }

    private function socialPostApprovalChannels(): array
    {
        return [
            [
                'platform' => 'Google Business Profile',
                'cta' => 'Call now',
                'approval_gate' => 'Confirm business profile owner, service availability, location wording, phone number, and image suitability before manual post publishing.',
                'next_step' => 'Use Campaign Studio to generate a Jeddah service post draft, then publish manually from the verified Google Business Profile after management approval.',
                'proof_required' => 'Approved post text, selected image, service scope confirmation, and no verification or suspension warning.',
            ],
            [
                'platform' => 'LinkedIn Company Page',
                'cta' => 'Request a service review',
                'approval_gate' => 'Confirm corporate tone, target sector, approved service scope, and no unsupported client/certification claims.',
                'next_step' => 'Prepare a LinkedIn-ready post from Campaign Studio and schedule it manually after management approval.',
                'proof_required' => 'Approved post text, audience, service page link, and responsible publisher.',
            ],
            [
                'platform' => 'Website News or Blog Support',
                'cta' => 'Contact PSFM',
                'approval_gate' => 'Confirm whether the draft supports an existing service page, blog draft, or noindex review asset before any public publishing.',
                'next_step' => 'Convert approved Campaign Studio copy into an internal website content task if management wants a public article or landing support block.',
                'proof_required' => 'Approved title, target service page, noindex/index decision, and SEO reviewer note.',
            ],
            [
                'platform' => 'WhatsApp Campaign Message',
                'cta' => 'Share requirement details',
                'approval_gate' => 'Confirm recipient consent, approved contact list, language, and sender responsibility before any manual WhatsApp outreach.',
                'next_step' => 'Use Campaign Studio to draft a short WhatsApp message, then send manually only to approved contacts.',
                'proof_required' => 'Approved recipient group, message text, language, and opt-out handling.',
            ],
        ];
    }

    private function socialPublishingReadinessBoard(): array
    {
        return collect($this->socialPostApprovalChannels())
            ->map(function (array $channel): array {
                $key = 'social-post-approval-' . Str::slug($channel['platform']);
                $approvalItem = Schema::hasTable('ai_approval_items')
                    ? AiApprovalItem::where('key', $key)->first()
                    : null;
                $latestEvidence = Schema::hasTable('ai_decision_evidence')
                    ? AiDecisionEvidence::where('decision_key', $key)->latest('id')->first()
                    : null;

                $status = $approvalItem?->status ?: 'Packet not generated';
                $hasEvidence = (bool) $latestEvidence;
                $tone = $hasEvidence && $latestEvidence->status === 'Completed'
                    ? 'success'
                    : ($approvalItem ? 'warning' : 'secondary');

                return [
                    'platform' => $channel['platform'],
                    'decision_key' => $key,
                    'status' => $status,
                    'priority' => $channel['platform'] === 'Google Business Profile' ? 'High' : 'Medium',
                    'tone' => $tone,
                    'owner' => 'Marketing / Management',
                    'cta' => $channel['cta'],
                    'approval_gate' => $approvalItem?->approval_gate ?: $channel['approval_gate'],
                    'next_step' => $approvalItem?->next_step ?: $channel['next_step'],
                    'proof_required' => $channel['proof_required'],
                    'last_evidence' => $latestEvidence?->evidence_note ?: 'No publishing evidence recorded yet.',
                    'follow_up_date' => $latestEvidence?->follow_up_date?->format('Y-m-d') ?: 'Add follow-up date after manual publishing.',
                    'guardrail' => 'Manual publishing only. No Google Business post, social post, WhatsApp message, backlink, review, rating, profile edit, or account connection is triggered from Laravel.',
                ];
            })
            ->values()
            ->all();
    }

    private function socialPublishingContentPackets(): array
    {
        return [
            [
                'platform' => 'Google Business Profile',
                'priority' => 'High',
                'tone' => 'danger',
                'owner' => 'Marketing / Management',
                'title' => 'Professional Facility Services in Jeddah',
                'body' => 'Premium Support Facility Management Ltd supports businesses, offices, residential compounds, retail sites, hospitality properties, and project locations in Jeddah with facility management, cleaning, manpower supply, AC/HVAC, plumbing, electrical, handyman, and on-demand maintenance coordination. Contact PSFM for a professional service review and quotation support.',
                'arabic_body' => 'تقدم شركة بريميوم سبورت فسيليتي مانجمنت المحدودة خدمات إدارة المرافق، النظافة، توريد القوى العاملة، صيانة التكييف، السباكة، الكهرباء، الأعمال اليدوية، ودعم الصيانة حسب الطلب للشركات والمكاتب والمجمعات السكنية والمواقع التجارية في جدة. تواصلوا مع فريق PSFM لطلب مراجعة الخدمة والدعم في عرض السعر.',
                'cta' => 'Call now',
                'link' => 'https://www.premium-sa.com',
                'image_guidance' => 'Use approved PSFM logo, corporate office/team image, cleaning team image, or maintenance team image only.',
                'proof_required' => 'Approved profile, approved image, final preview screenshot, posting account, and no verification or suspension warning.',
                'guardrail' => 'No fake locations, fake reviews, guaranteed availability, invented certifications, client names without approval, or profile data changes.',
            ],
            [
                'platform' => 'LinkedIn Company Page',
                'priority' => 'Medium',
                'tone' => 'primary',
                'owner' => 'Marketing / Sales',
                'title' => 'Facility Management and Operational Support for Saudi Businesses',
                'body' => 'PSFM provides professional facility management, manpower, cleaning, MEP maintenance, and contracting support for corporate offices, commercial facilities, residential compounds, retail sites, hospitality properties, and project locations across Jeddah and selected locations in Saudi Arabia. Our team focuses on reliable coordination, safety-aware service delivery, and long-term operational support.',
                'arabic_body' => 'تدعم PSFM الشركات والمرافق التجارية والمجمعات السكنية ومواقع المشاريع في جدة ومناطق مختارة داخل المملكة من خلال إدارة المرافق، توريد القوى العاملة، النظافة، صيانة الأنظمة الميكانيكية والكهربائية والسباكة، وخدمات الدعم التشغيلي.',
                'cta' => 'Request a service review',
                'link' => 'https://www.premium-sa.com/contact',
                'image_guidance' => 'Use a professional corporate service image or approved PSFM team visual; avoid client logos unless written approval exists.',
                'proof_required' => 'Approved wording, target sector, image approval, post preview, and responsible publisher.',
                'guardrail' => 'No unapproved client names, logos, certifications, hiring guarantees, ranking claims, or confidential project details.',
            ],
            [
                'platform' => 'Website News or Blog Support',
                'priority' => 'Medium',
                'tone' => 'warning',
                'owner' => 'SEO / Content',
                'title' => 'Jeddah Facility Services and Maintenance Coordination',
                'body' => 'Businesses in Jeddah need dependable facility support for daily operations, cleaning, manpower coordination, AC/HVAC maintenance, plumbing, electrical work, and general maintenance requirements. PSFM helps clients review the service scope, coordinate the right support team, and prepare quotation guidance for operational needs.',
                'arabic_body' => 'تحتاج الشركات في جدة إلى دعم موثوق لإدارة المرافق، النظافة، تنسيق القوى العاملة، صيانة التكييف، السباكة، الكهرباء، ومتطلبات الصيانة العامة. يساعد فريق PSFM العملاء في مراجعة نطاق الخدمة وتنسيق فريق الدعم المناسب وإعداد متطلبات عرض السعر.',
                'cta' => 'Contact PSFM',
                'link' => 'https://www.premium-sa.com/services',
                'image_guidance' => 'Use existing approved service imagery or create an admin-review draft asset; keep any published page review-first.',
                'proof_required' => 'Draft title, target service page, noindex/index decision, SEO reviewer note, and management approval.',
                'guardrail' => 'No public blog/page publishing, slug change, canonical change, sitemap change, or route change from this packet.',
            ],
            [
                'platform' => 'WhatsApp Campaign Message',
                'priority' => 'Medium',
                'tone' => 'dark',
                'owner' => 'Sales / Marketing',
                'title' => 'Short Service Review Message',
                'body' => 'Hello, this is Premium Support Facility Management Ltd in Jeddah. We support facility management, cleaning, manpower supply, AC/HVAC, plumbing, electrical, handyman, and on-demand maintenance requirements. If your office, facility, compound, retail site, or project location needs support, please share the service requirement and location so our team can review the scope.',
                'arabic_body' => 'مرحباً، معكم شركة بريميوم سبورت فسيليتي مانجمنت المحدودة في جدة. نقدم الدعم في إدارة المرافق، النظافة، توريد القوى العاملة، صيانة التكييف، السباكة، الكهرباء، الأعمال اليدوية، والصيانة حسب الطلب. يرجى مشاركة نوع الخدمة والموقع ليتمكن فريقنا من مراجعة المتطلبات.',
                'cta' => 'Share requirement details',
                'link' => 'https://wa.me/966126969308',
                'image_guidance' => 'Use text-only unless the recipient has consented to receive service materials.',
                'proof_required' => 'Approved recipient group, consent basis, approved language, sender name, and opt-out handling.',
                'guardrail' => 'No bulk scraped outreach, unapproved lists, auto-send, spam claims, pressure wording, or unsupported emergency guarantees.',
            ],
        ];
    }

    private function socialPublishingManualLaunchPack(array $contentPackets): array
    {
        $packetByPlatform = collect($contentPackets)->keyBy('platform');

        return [
            [
                'platform' => 'Google Business Profile',
                'priority' => 'Critical',
                'tone' => 'danger',
                'account_check' => 'Confirm the verified Premium Support Facility Management Ltd profile in Chrome before opening the post composer.',
                'copy_source' => $packetByPlatform->get('Google Business Profile')['title'] ?? 'Professional Facility Services in Jeddah',
                'paste_fields' => [
                    'Post title: Professional Facility Services in Jeddah',
                    'Body: use the approved English or Arabic body from the ready-to-copy packet.',
                    'CTA: Call now',
                    'URL: https://www.premium-sa.com',
                    'Image: approved PSFM logo, office/team, cleaning, or maintenance image only.',
                ],
                'manual_steps' => [
                    'Open the official Google Business Profile from the logged-in Google account.',
                    'Confirm the profile remains verified and no duplicate-profile, ownership, suspension, or verification-reset warning is visible.',
                    'Paste only the approved post copy, CTA, URL, and approved image.',
                    'Review the final preview with management before clicking publish.',
                    'Record evidence with screenshot or public post URL, publisher, date, and CTA.',
                ],
                'stop_if' => [
                    'Wrong Google account or wrong business profile appears.',
                    'Google shows verification reset, suspension, ownership, duplicate profile, or review-risk warning.',
                    'Image is not approved or includes client logos without approval.',
                    'Copy includes fake ratings, guaranteed availability, fake locations, invented certifications, or unsupported claims.',
                ],
                'proof_required' => 'Final preview screenshot, public post URL or screenshot, posting account, image used, CTA, and confirmation that no profile data changed.',
                'guardrail' => 'Manual publish only. Laravel does not publish Google posts, change profile data, create reviews, edit ratings, or alter verification.',
            ],
            [
                'platform' => 'LinkedIn Company Page',
                'priority' => 'High',
                'tone' => 'primary',
                'account_check' => 'Confirm the official PSFM company page and responsible publisher before composing the post.',
                'copy_source' => $packetByPlatform->get('LinkedIn Company Page')['title'] ?? 'Facility Management and Operational Support for Saudi Businesses',
                'paste_fields' => [
                    'Headline: Facility Management and Operational Support for Saudi Businesses',
                    'Body: use approved corporate copy from the LinkedIn ready-to-copy packet.',
                    'CTA: Request a service review',
                    'URL: https://www.premium-sa.com/contact',
                    'Topics: facility management, manpower supply, cleaning, MEP maintenance, Jeddah.',
                ],
                'manual_steps' => [
                    'Open the official LinkedIn company page with the assigned publisher account.',
                    'Confirm the post references only approved PSFM services and sectors.',
                    'Attach only approved corporate/service imagery.',
                    'Preview the post for tone, link, spelling, and image fit.',
                    'Publish or schedule manually only after management approval and record evidence.',
                ],
                'stop_if' => [
                    'Publisher is not authorized for the official PSFM page.',
                    'Copy contains unapproved client names, logos, certifications, hiring guarantees, or confidential project details.',
                    'Post links to the wrong domain or an unapproved landing page.',
                    'The image or sector claim has not been approved.',
                ],
                'proof_required' => 'Post preview, public URL or screenshot, publisher name, approved image, target audience note, and follow-up date.',
                'guardrail' => 'No auto-posting, connector publishing, direct messaging, scraped outreach, or unsupported corporate claims.',
            ],
            [
                'platform' => 'Website News or Blog Support',
                'priority' => 'Medium',
                'tone' => 'warning',
                'account_check' => 'Confirm whether the content is an internal draft, noindex review asset, or approved publish task before any website action.',
                'copy_source' => $packetByPlatform->get('Website News or Blog Support')['title'] ?? 'Jeddah Facility Services and Maintenance Coordination',
                'paste_fields' => [
                    'Draft title: Jeddah Facility Services and Maintenance Coordination',
                    'Body: use the approved website support packet as an admin draft only.',
                    'CTA: Contact PSFM',
                    'Internal link: https://www.premium-sa.com/services',
                    'SEO note: keep review-first until index/publish approval is recorded.',
                ],
                'manual_steps' => [
                    'Create or update only an admin-review draft when management requests website content.',
                    'Confirm slug, canonical, sitemap, robots, route, and publish status are not changed by this pack.',
                    'Review headings, claims, service scope, and CTA before any public publish decision.',
                    'Keep noindex/draft handling unless separate SEO approval exists.',
                    'Record the draft ID, reviewer, index decision, and management approval evidence.',
                ],
                'stop_if' => [
                    'The action would change a slug, canonical, sitemap, redirect, route, or public design.',
                    'The draft duplicates an existing canonical service page.',
                    'The content contains unsupported rankings, guarantees, certifications, or client claims.',
                    'The reviewer has not approved index/publish status.',
                ],
                'proof_required' => 'Draft ID or admin URL, target service page, noindex/index decision, reviewer note, and management approval.',
                'guardrail' => 'This pack does not publish pages, rewrite SEO architecture, rebuild sitemap, or change public routes.',
            ],
            [
                'platform' => 'WhatsApp Campaign Message',
                'priority' => 'Medium',
                'tone' => 'dark',
                'account_check' => 'Confirm recipient consent, sender responsibility, language, and approved contact list before any message is sent manually.',
                'copy_source' => $packetByPlatform->get('WhatsApp Campaign Message')['title'] ?? 'Short Service Review Message',
                'paste_fields' => [
                    'Opening: Hello, this is Premium Support Facility Management Ltd in Jeddah.',
                    'Service scope: facility management, cleaning, manpower supply, AC/HVAC, plumbing, electrical, handyman, and maintenance.',
                    'CTA: Share requirement details',
                    'Contact direction: ask for service requirement and location.',
                    'Language: English or Arabic based on recipient preference.',
                ],
                'manual_steps' => [
                    'Confirm the contact list is approved and consent basis is documented.',
                    'Use the approved short message only; adapt language without changing the claim boundary.',
                    'Send manually from the approved business channel only.',
                    'Do not bulk-send to scraped or unapproved contacts.',
                    'Record recipient group, sender, date, and response follow-up requirement.',
                ],
                'stop_if' => [
                    'Recipient consent or business relationship is unclear.',
                    'The list was scraped, purchased, or not approved by management.',
                    'The message creates emergency, availability, price, or guarantee claims not operationally confirmed.',
                    'There is no owner assigned for replies and follow-up.',
                ],
                'proof_required' => 'Approved recipient group, consent basis, sender, final message, language, send date, and response owner.',
                'guardrail' => 'Manual message only. No auto-send, bulk spam, scraped list, pressure wording, or unsupported emergency guarantee.',
            ],
        ];
    }

    private function evidenceDecisionOptions(array $managementDecisionCenter, array $chromeDirectAccessLaunchpad, array $socialPublishingReadinessBoard): array
    {
        $management = collect($managementDecisionCenter)
            ->map(fn (array $decision): array => [
                'group' => 'Management Decisions',
                'key' => (string) ($decision['key'] ?? Str::slug($decision['decision'] ?? 'management-decision')),
                'title' => (string) ($decision['decision'] ?? 'Management decision'),
            ]);

        $chrome = collect($chromeDirectAccessLaunchpad)
            ->map(fn (array $item): array => [
                'group' => 'Chrome / Google Work Orders',
                'key' => (string) ($item['decision_key'] ?? ('chrome-google-work-order-' . Str::slug($item['tool'] ?? 'google-work-order'))),
                'title' => 'Chrome / Google: ' . (string) ($item['tool'] ?? 'Google work order'),
            ]);

        $social = collect($socialPublishingReadinessBoard)
            ->map(fn (array $item): array => [
                'group' => 'Google Business / Social Publishing',
                'key' => (string) ($item['decision_key'] ?? ('social-post-approval-' . Str::slug($item['platform'] ?? 'social-post'))),
                'title' => 'Manual Publishing: ' . (string) ($item['platform'] ?? 'Social post'),
            ]);

        return $management
            ->merge($chrome)
            ->merge($social)
            ->unique('key')
            ->values()
            ->all();
    }

    private function manualProofAssistantTemplates(
        array $chromeDirectAccessLaunchpad,
        array $socialPublishingReadinessBoard,
        array $backlinkOutreachApprovalChecklist,
        array $campaignStudioConnectionEvidence
    ): array {
        $googleBusiness = collect($chromeDirectAccessLaunchpad)->firstWhere('tool', 'Google Business Profile');
        $analytics = collect($chromeDirectAccessLaunchpad)->firstWhere('tool', 'Google Analytics');
        $tagManager = collect($chromeDirectAccessLaunchpad)->firstWhere('tool', 'Google Tag Manager');
        $premiumGtmRepair = collect($chromeDirectAccessLaunchpad)->firstWhere('tool', 'Premium GTM Repair Workspace');
        $searchConsole = collect($chromeDirectAccessLaunchpad)->firstWhere('tool', 'Google Search Console');
        $socialBoard = collect($socialPublishingReadinessBoard);
        $backlinkProof = collect($backlinkOutreachApprovalChecklist)->pluck('label')->implode(', ');
        $campaignStatus = ($campaignStudioConnectionEvidence['status'] ?? null) === 'passed'
            ? 'Campaign Studio connection proof is available.'
            : 'Campaign Studio connection proof should be checked before relying on generated campaign assets.';

        return [
            [
                'title' => 'Google Business Profile Check',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Admin / Management',
                'decision_key' => $googleBusiness['decision_key'] ?? 'chrome-google-work-order-google-business-profile',
                'recommended_status' => 'Completed',
                'evidence_note_template' => 'Verified Google Business Profile in Chrome: Premium Support Facility Management Ltd, website https://www.premium-sa.com, primary phone +966 12 696 9308, secondary phone +966 12 616 8520, address Al Faisaliyah Jeddah, profile remains verified, no duplicate profile, no verification reset or suspension warning.',
                'next_step_template' => 'If all details are correct, keep profile under routine monitoring. If Google shows a warning, pause edits and escalate to management before saving any change.',
                'guardrail' => $googleBusiness['guardrail'] ?? 'Do not create duplicate profiles, change verification, edit ownership, add fake locations, or publish unsupported claims.',
            ],
            [
                'title' => 'Google Analytics Three-Site Measurement Check',
                'priority' => 'High',
                'tone' => 'primary',
                'owner' => 'Marketing / Analytics',
                'decision_key' => $analytics['decision_key'] ?? 'chrome-google-work-order-google-analytics',
                'recommended_status' => 'Completed',
                'evidence_note_template' => 'Checked Google Analytics under the approved account: premium-sa.com uses G-RK6LWFZMD1, psfm-sa.com uses G-8QKVHKH1J5, psfmbd.com uses G-28K92FM3RZ, no wrong-domain measurement ID observed, realtime/debug evidence reviewed where available.',
                'next_step_template' => 'Keep direct GA4 active until each domain has a clean GTM preview and duplicate pageview prevention is confirmed.',
                'guardrail' => $analytics['guardrail'] ?? 'Do not create duplicate GA properties or delete historical data without separate management approval.',
            ],
            [
                'title' => 'Google Tag Manager Clean Preview Check',
                'priority' => 'High',
                'tone' => 'warning',
                'owner' => 'Marketing / IT',
                'decision_key' => $tagManager['decision_key'] ?? 'chrome-google-work-order-google-tag-manager',
                'recommended_status' => 'In Review',
                'evidence_note_template' => 'Reviewed GTM container quality and preview status. Record container ID, preview URL/domain, one pageview result, expected event names, and whether any malware/container-quality warning appeared.',
                'next_step_template' => 'Publish or install GTM only after clean Preview confirms one pageview, expected events, no duplicate GA4 pageviews, and no active container-quality warning.',
                'guardrail' => $tagManager['guardrail'] ?? 'Do not publish GTM, install snippets, or enable duplicate GA4 pageviews until preview is clean and separately approved.',
            ],
            [
                'title' => 'Premium GTM Repair Workspace Proof',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Marketing / IT',
                'decision_key' => $premiumGtmRepair['decision_key'] ?? 'chrome-google-work-order-premium-gtm-repair-workspace',
                'recommended_status' => 'In Review',
                'evidence_note_template' => 'Reviewed premium-sa.com - Web / GTM-MS6TGLWB. Default workspace was not published. Confirmed malware-flagged paused tags: GA4 Configuration Tag, GA4 Page View Tag, and Google Tag AW-17828843583. Clean workspace used: PSFM Premium Measurement Cleanup - 2026-06-20. Native Google measurement only. Record preview URL, one pageview result, G-RK6LWFZMD1 Realtime result, remaining container-quality warning status, and management approval decision.',
                'next_step_template' => 'Publish only from the clean repair workspace after GTM Preview and GA Realtime prove one pageview, no duplicate tracking, and no active malware/container-quality warning. Use version name: PSFM Premium GA4 clean measurement repair - 2026-06-20.',
                'guardrail' => $premiumGtmRepair['guardrail'] ?? 'Do not publish the default workspace, unpause malware-flagged tags without review, or modify PSFM-SA/PSFMBD containers.',
            ],
            [
                'title' => 'Search Console Ownership and Sitemap Check',
                'priority' => 'High',
                'tone' => 'success',
                'owner' => 'SEO / Admin',
                'decision_key' => $searchConsole['decision_key'] ?? 'chrome-google-work-order-google-search-console',
                'recommended_status' => 'Completed',
                'evidence_note_template' => 'Checked Search Console properties for premium-sa.com, psfm-sa.com, and psfmbd.com. Record ownership status, sitemap success, manual actions, security issues, and priority URL inspection result for each domain.',
                'next_step_template' => 'If any sitemap, security, or manual-action issue appears, document it and fix only the affected verified property after management approval.',
                'guardrail' => $searchConsole['guardrail'] ?? 'Do not remove ownership, DNS records, verification files, or sitemap submissions without separate approval.',
            ],
            [
                'title' => 'Google Business / Social Publishing Proof',
                'priority' => 'High',
                'tone' => 'warning',
                'owner' => 'Marketing / Admin',
                'decision_key' => $socialBoard->first()['decision_key'] ?? 'social-post-approval-google-business-profile',
                'recommended_status' => 'Completed',
                'evidence_note_template' => 'Published or reviewed only management-approved copy. Record platform, account used, final title/body, CTA, image used, public URL or screenshot reference, publish date/time, and confirmation that no unsupported claims or duplicate profile changes were made.',
                'next_step_template' => 'Monitor engagement and lead enquiries. Prepare the next post only from approved Campaign Studio or Automation Center packets.',
                'guardrail' => 'No automatic Google Business post, social post, WhatsApp message, review, rating, profile edit, account connection, or verification change is allowed from Laravel.',
            ],
            [
                'title' => 'Backlink / Citation Manual Approval Proof',
                'priority' => 'Medium',
                'tone' => 'dark',
                'owner' => 'Marketing / Management',
                'decision_key' => 'backlink-prospect-manual-approval-proof',
                'recommended_status' => 'Approved',
                'evidence_note_template' => 'Reviewed backlink/citation source manually. Record source URL, publisher legitimacy, Saudi/GCC relevance, NAP wording, anchor text, target URL, rejection/approval decision, owner, submission date, and screenshot/reference. Checklist covered: ' . ($backlinkProof ?: 'source legitimacy, NAP consistency, anchor safety, human outreach control') . '.',
                'next_step_template' => 'Submit or contact manually only after approval evidence is saved and the responsible sender is assigned.',
                'guardrail' => 'No automated submissions, scraped outreach, paid links, link farms, fake profiles, fake reviews, fake locations, or bulk exact-match anchors.',
            ],
            [
                'title' => 'Campaign Studio Asset Review Proof',
                'priority' => 'Medium',
                'tone' => 'primary',
                'owner' => 'Marketing / Sales',
                'decision_key' => 'campaign-studio-asset-review-proof',
                'recommended_status' => 'Approved',
                'evidence_note_template' => $campaignStatus . ' Record campaign title, target service, target audience, approved channels, CTA, claim-safety review, language review, and responsible approver.',
                'next_step_template' => 'Move approved copy into Google Business/social/website/manual outreach packets only after management review.',
                'guardrail' => 'No campaign, WhatsApp message, email, ad, public post, or external publishing action is sent automatically.',
            ],
        ];
    }

    private function socialPublishingReadinessScorecard(array $board): array
    {
        $total = max(count($board), 1);
        $approvalReadyCount = collect($board)->filter(fn (array $item): bool => ($item['status'] ?? '') !== 'Packet not generated')->count();
        $completedEvidenceCount = collect($board)->filter(fn (array $item): bool => str_contains((string) ($item['last_evidence'] ?? ''), 'No publishing evidence recorded yet.') === false)->count();
        $googleBusinessReady = collect($board)
            ->firstWhere('platform', 'Google Business Profile');
        $googleBusinessHasPacket = $googleBusinessReady && ($googleBusinessReady['status'] ?? '') !== 'Packet not generated';

        $score = (int) round((($approvalReadyCount / $total) * 60) + (($completedEvidenceCount / $total) * 25) + ($googleBusinessHasPacket ? 15 : 0));
        $score = max(0, min(100, $score));

        if ($score >= 85) {
            $label = 'Manual Publish Ready';
            $tone = 'success';
            $summary = 'Most publishing channels have approval packets and evidence discipline for manual Chrome execution.';
            $nextStep = 'Open the official account, confirm final preview, publish manually, and record completion evidence.';
        } elseif ($approvalReadyCount > 0) {
            $label = 'Approval Packets Ready';
            $tone = 'warning';
            $summary = 'Publishing packets exist, but manual publishing evidence is still incomplete.';
            $nextStep = 'Approve final copy, confirm the correct logged-in account, and log proof after manual publishing.';
        } else {
            $label = 'Prepare Approval Packets';
            $tone = 'secondary';
            $summary = 'No Google Business or social approval packets are ready yet.';
            $nextStep = 'Generate approval packets, review copy and CTA, then publish manually only after approval.';
        }

        return [
            'score' => $score,
            'label' => $label,
            'tone' => $tone,
            'channel_count' => count($board),
            'approval_ready_count' => $approvalReadyCount,
            'evidence_count' => $completedEvidenceCount,
            'google_business_ready' => (bool) $googleBusinessHasPacket,
            'summary' => $summary,
            'next_step' => $nextStep,
            'guardrail' => 'No Google Business post, social post, WhatsApp message, review, rating, profile edit, account connection, or verification change is made from Laravel.',
        ];
    }

    private function chromePublishingChecklist(): array
    {
        return [
            [
                'step' => 'Confirm official Google account',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Admin / Management',
                'status' => 'Manual browser check',
                'action' => 'Open Chrome with info@psfm-sa.com, confirm the verified Premium Support Facility Management Ltd profile, and verify that no duplicate profile is being created.',
                'proof' => 'Visible verified profile name, correct website, correct phone, and no verification reset warning.',
                'guardrail' => 'Do not create a duplicate profile, change verification method, or edit ownership from Automation Center guidance.',
            ],
            [
                'step' => 'Match approved post packet',
                'priority' => 'High',
                'tone' => 'warning',
                'owner' => 'Marketing / Admin',
                'status' => 'Approval required',
                'action' => 'Use only Campaign Studio or Automation Center post approval items that have management-approved copy, CTA, service scope, and image guidance.',
                'proof' => 'Approval item status, approved text, selected service, selected CTA, and responsible publisher.',
                'guardrail' => 'No unsupported claims, fake reviews, fake ratings, guaranteed availability, invented certifications, or client names without approval.',
            ],
            [
                'step' => 'Publish from the live platform only',
                'priority' => 'High',
                'tone' => 'primary',
                'owner' => 'Publisher',
                'status' => 'External action',
                'action' => 'Post manually inside Google Business Profile, LinkedIn, website news, or WhatsApp only after confirming the correct logged-in account and final preview.',
                'proof' => 'Public post URL or screenshot, posting account, date/time, CTA, and page/profile used.',
                'guardrail' => 'Laravel does not publish posts, connect accounts, send WhatsApp messages, or change Google Business Profile data.',
            ],
            [
                'step' => 'Record completion evidence',
                'priority' => 'Medium',
                'tone' => 'success',
                'owner' => 'Admin / Marketing',
                'status' => 'Evidence log',
                'action' => 'After manual publishing, record the public URL or screenshot in the Admin Evidence Log with follow-up date and performance note.',
                'proof' => 'Evidence note with URL/screenshot reference, owner, next follow-up date, and platform.',
                'guardrail' => 'Evidence logging is internal only and does not update the public website, DNS, social account, or Google profile.',
            ],
        ];
    }

    private function chromeDirectAccessLaunchpad(): array
    {
        $items = [
            [
                'tool' => 'Google Business Profile',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Admin / Management',
                'url' => 'https://business.google.com/locations',
                'account_check' => 'Use info@psfm-sa.com and confirm the verified Premium Support Facility Management Ltd profile before any edit or post.',
                'proof_required' => 'Verified profile name, website, phone, no duplicate profile, and no verification reset warning.',
                'guardrail' => 'Do not create duplicate profiles, change verification method, edit ownership, add fake locations, or publish unsupported claims.',
            ],
            [
                'tool' => 'Google Analytics',
                'priority' => 'High',
                'tone' => 'primary',
                'owner' => 'Marketing / Analytics',
                'url' => 'https://analytics.google.com/analytics/web/',
                'account_check' => 'Confirm the three PSFM streams only: premium-sa.com, psfm-sa.com, and psfmbd.com.',
                'proof_required' => 'Correct GA4 property/stream name, measurement ID, realtime signal, and no cross-domain tracking mix.',
                'guardrail' => 'Do not create duplicate GA properties or delete historical data without separate management approval.',
            ],
            [
                'tool' => 'Google Tag Manager',
                'priority' => 'High',
                'tone' => 'warning',
                'owner' => 'Marketing / IT',
                'url' => 'https://tagmanager.google.com/',
                'account_check' => 'Confirm the selected container belongs to the matching PSFM domain before preview or publish.',
                'proof_required' => 'Container ID, preview result, one pageview, expected event names, and no malware/container-quality warning.',
                'guardrail' => 'Do not publish GTM, install snippets, or enable duplicate GA4 pageviews until preview is clean and separately approved.',
            ],
            [
                'tool' => 'Premium GTM Repair Workspace',
                'priority' => 'Critical',
                'tone' => 'danger',
                'owner' => 'Marketing / IT',
                'url' => 'https://tagmanager.google.com/#/container/accounts/6345957312/containers/247257259/workspaces',
                'account_check' => 'Use premium-sa.com - Web / GTM-MS6TGLWB only. Confirm the default workspace is not published because GA4 Configuration Tag, GA4 Page View Tag, and Google Tag AW-17828843583 are malware-flagged and paused. Use clean workspace name: PSFM Premium Measurement Cleanup - 2026-06-20.',
                'proof_required' => 'Clean isolated workspace name, flagged-tag list reviewed, old unpublished Meta/custom-template changes avoided, native Google measurement rebuilt, preview one pageview, GA Realtime confirmation for G-RK6LWFZMD1, no active container-quality warning, and final version name PSFM Premium GA4 clean measurement repair - 2026-06-20.',
                'guardrail' => 'Do not publish the default workspace, unpause malware-flagged tags without review, edit PSFM-SA/PSFMBD containers, create duplicate GA4 streams, or publish before clean preview and management approval.',
            ],
            [
                'tool' => 'Google Search Console',
                'priority' => 'High',
                'tone' => 'success',
                'owner' => 'SEO / Admin',
                'url' => 'https://search.google.com/search-console',
                'account_check' => 'Check domain and https://www URL-prefix properties for premium-sa.com, psfm-sa.com, and psfmbd.com.',
                'proof_required' => 'Ownership status, sitemap success, no security issues, no manual actions, and priority URL inspection result.',
                'guardrail' => 'Do not remove ownership, DNS records, verification files, or sitemap submissions without separate approval.',
            ],
            [
                'tool' => 'Automation Evidence Log',
                'priority' => 'Medium',
                'tone' => 'dark',
                'owner' => 'Admin / Management',
                'url' => route('backend_Automation_Center_Index'),
                'account_check' => 'After browser work, return to Automation Center and record what was checked or completed.',
                'proof_required' => 'Public URL, screenshot reference, account used, date/time, owner, next follow-up date, and outcome.',
                'guardrail' => 'Evidence logging is internal only and does not change Google, website, DNS, connector, social, or hosting settings.',
            ],
        ];

        return collect($items)
            ->map(function (array $item): array {
                $key = 'chrome-google-work-order-' . Str::slug($item['tool']);
                $approvalItem = Schema::hasTable('ai_approval_items')
                    ? AiApprovalItem::where('key', $key)->first()
                    : null;
                $latestEvidence = Schema::hasTable('ai_decision_evidence')
                    ? AiDecisionEvidence::where('decision_key', $key)->latest('id')->first()
                    : null;

                return array_merge($item, [
                    'decision_key' => $key,
                    'work_order_status' => $approvalItem?->status ?: 'Work order not prepared',
                    'work_order_tone' => $approvalItem ? $this->approvalTone($approvalItem->status) : 'secondary',
                    'last_evidence' => $latestEvidence?->evidence_note ?: 'No Chrome/Google evidence recorded yet.',
                    'follow_up_date' => $latestEvidence?->follow_up_date?->format('Y-m-d') ?: 'Add follow-up after account check.',
                ]);
            })
            ->values()
            ->all();
    }

    private function chromeGoogleWorkOrders(): array
    {
        return collect($this->chromeDirectAccessLaunchpad())
            ->map(function (array $item): array {
                return [
                    'tool' => $item['tool'],
                    'owner' => $item['owner'],
                    'tone' => $item['tone'],
                    'url' => $item['url'],
                    'account_check' => $item['account_check'],
                    'proof_required' => $item['proof_required'],
                    'approval_gate' => 'Management must confirm the correct logged-in account, ownership/permission context, and approved scope before any external action.',
                    'next_step' => 'Open the official URL in Chrome, complete login/2FA manually if required, verify the account context, and record outcome in the Automation Evidence Log.',
                    'guardrail' => $item['guardrail'] . ' Laravel only creates this internal work order; it does not log in, publish, connect, edit, delete, verify, submit, or deploy anything externally.',
                ];
            })
            ->values()
            ->all();
    }

    private function aiAssetWorkflows(int $queuedTopics, int $draftBlogCount, int $openFollowUps): array
    {
        return [
            [
                'title' => 'SEO Content Assets',
                'metric' => $queuedTopics,
                'metric_label' => 'queued topics',
                'description' => 'Generate draft/noindex blog, FAQ, and city-service content for admin approval.',
                'next_step' => $queuedTopics > 0 ? 'Generate one draft and review quality.' : 'Reload approved topic queue.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
            [
                'title' => 'Campaign Assets',
                'metric' => $draftBlogCount,
                'metric_label' => 'drafts waiting',
                'description' => 'Turn approved service priorities into LinkedIn, Google Ads, Email, Website, WhatsApp, and print angles.',
                'next_step' => 'Use Campaign Studio for reviewed campaign concepts.',
                'route' => 'backend_Campaign_Studio_Index',
                'permission' => 'campaign_studio.view',
            ],
            [
                'title' => 'Lead Reply Assets',
                'metric' => $openFollowUps,
                'metric_label' => 'follow-ups',
                'description' => 'Prepare professional reply drafts, qualification questions, and follow-up reminders for genuine leads.',
                'next_step' => $openFollowUps > 0 ? 'Prioritize same-day lead follow-up.' : 'Keep response templates ready.',
                'route' => 'backend_Leads_Index',
                'permission' => 'leads.view',
            ],
            [
                'title' => 'Backlink and Authority Assets',
                'metric' => 0,
                'metric_label' => 'auto posts',
                'description' => 'Maintain a review-only list of directories, partner mentions, case studies, and local citations.',
                'next_step' => 'Approve each opportunity manually before outreach or submission.',
                'route' => 'backend_Seo_Automation_Index',
                'permission' => 'seo_automation.view',
            ],
        ];
    }

    private function connectorPriorityMatrix(array $connectorUpgrades): array
    {
        $scores = [
            'Apollo, Demandbase, Actively' => [
                'impact' => 92,
                'effort' => 55,
                'risk' => 'Medium',
                'decision' => 'Prioritize after target account criteria approval',
                'recommendation' => 'Best near-term value for facility management sales prospecting and account research.',
            ],
            'Close and Sales' => [
                'impact' => 88,
                'effort' => 70,
                'risk' => 'Medium',
                'decision' => 'Plan after CRM status and field mapping',
                'recommendation' => 'Useful once PSFM finalizes lead stages, quotation status, owners, and duplicate rules.',
            ],
            'Notion, Linear, GitHub' => [
                'impact' => 76,
                'effort' => 45,
                'risk' => 'Low',
                'decision' => 'Use for internal task governance first',
                'recommendation' => 'Good for tracking SEO, admin UX, AI, and production-safe technical work without touching live sites.',
            ],
            'Build Web Data Visualization' => [
                'impact' => 82,
                'effort' => 50,
                'risk' => 'Low',
                'decision' => 'Prepare KPI definitions',
                'recommendation' => 'Strong management reporting option for leads, SEO readiness, response speed, and site health.',
            ],
            'Network Solutions and Vercel' => [
                'impact' => 58,
                'effort' => 80,
                'risk' => 'High',
                'decision' => 'Keep on hold for separate infrastructure approval',
                'recommendation' => 'Use only when PSFM formally approves DNS, domain, preview, or hosting workflow governance.',
            ],
            'BrightHire' => [
                'impact' => 52,
                'effort' => 75,
                'risk' => 'High',
                'decision' => 'Future HR option only',
                'recommendation' => 'Consider later if recruitment interviews need structured review and candidate privacy rules are approved.',
            ],
            'OpenAI Developers' => [
                'impact' => 90,
                'effort' => 60,
                'risk' => 'Medium',
                'decision' => 'Use only through approved API and logging policy',
                'recommendation' => 'Core assistant layer for summaries, drafts, classification, and executive recommendations in existing admin workflows.',
            ],
            'Particl Market Research' => [
                'impact' => 68,
                'effort' => 70,
                'risk' => 'Medium',
                'decision' => 'Use for reviewed market intelligence only after API governance',
                'recommendation' => 'Useful for competitive and demand research once PSFM defines research questions and approval scope.',
            ],
            'Coupler.io' => [
                'impact' => 80,
                'effort' => 62,
                'risk' => 'Medium',
                'decision' => 'Plan after reporting field mapping and privacy approval',
                'recommendation' => 'Good fit for controlled dashboards and executive exports when data scope is approved.',
            ],
            'Alhena AI' => [
                'impact' => 60,
                'effort' => 72,
                'risk' => 'High',
                'decision' => 'Hold until AI privacy and data-routing review',
                'recommendation' => 'Potential enrichment option only after PSFM approves what data can leave the CRM.',
            ],
            'B12 Website Generator' => [
                'impact' => 45,
                'effort' => 78,
                'risk' => 'High',
                'decision' => 'Do not connect to production structure',
                'recommendation' => 'Use only as an ideation reference; keep Laravel CMS, URLs, and SEO structure authoritative.',
            ],
        ];

        return array_map(function (array $connector) use ($scores): array {
            $name = (string) ($connector['name'] ?? 'Connector');
            $score = $scores[$name] ?? [
                'impact' => 50,
                'effort' => 50,
                'risk' => 'Medium',
                'decision' => 'Review manually',
                'recommendation' => (string) ($connector['recommendation'] ?? 'Review business value before approval.'),
            ];

            $impact = (int) $score['impact'];
            $effort = (int) $score['effort'];

            return [
                'name' => $name,
                'category' => (string) ($connector['category'] ?? 'Connector'),
                'owner' => (string) ($connector['data_owner'] ?? 'Management'),
                'impact' => $impact,
                'effort' => $effort,
                'risk' => (string) $score['risk'],
                'priority_score' => max(0, min(100, $impact - (int) round($effort / 3))),
                'decision' => (string) $score['decision'],
                'recommendation' => (string) $score['recommendation'],
                'guardrail' => (string) ($connector['guardrail'] ?? 'Separate approval required before use.'),
                'tone' => match ((string) $score['risk']) {
                    'Low' => 'success',
                    'High' => 'danger',
                    default => 'warning',
                },
            ];
        }, $connectorUpgrades);
    }

    private function connectorReadinessChecklist(array $connectorUpgrades, array $connectorPriorityMatrix): array
    {
        $priorityByName = collect($connectorPriorityMatrix)->keyBy('name');

        return array_map(function (array $connector) use ($priorityByName): array {
            $name = (string) ($connector['name'] ?? 'Connector');
            $priority = $priorityByName->get($name, []);
            $risk = (string) ($priority['risk'] ?? 'Medium');
            $readiness = (string) ($connector['readiness'] ?? 'Planning only');
            $baseChecks = [
                'Confirm business purpose and expected outcome',
                'Assign data owner and approval authority',
                'Document fields, retention, and access scope',
                'Define rollback and audit evidence',
            ];
            $requiredChecks = array_values(array_unique(array_merge($baseChecks, $connector['checklist'] ?? [])));
            $missingDecision = match (true) {
                str_contains(strtolower($readiness), 'do not connect') => 'Hold until infrastructure approval exists',
                str_contains(strtolower($readiness), 'needs') => 'Complete missing setup documentation first',
                default => 'Ready for management review only',
            };

            return [
                'connector' => $name,
                'category' => (string) ($connector['category'] ?? 'Connector'),
                'phase' => (string) ($connector['phase'] ?? 'Planning'),
                'owner' => (string) ($connector['data_owner'] ?? $priority['owner'] ?? 'Management'),
                'approval_gate' => (string) ($connector['approval_gate'] ?? 'Management approval'),
                'readiness' => $readiness,
                'risk' => $risk,
                'priority_score' => (int) ($priority['priority_score'] ?? 0),
                'required_checks' => $requiredChecks,
                'missing_decision' => $missingDecision,
                'guardrail' => (string) ($connector['guardrail'] ?? 'No connector sync without approval.'),
                'tone' => match ($risk) {
                    'Low' => 'success',
                    'High' => 'danger',
                    default => 'warning',
                },
            ];
        }, $connectorUpgrades);
    }

    private function connectorApprovalTemplates(array $connectorUpgrades, array $connectorPriorityMatrix): array
    {
        $priorityByName = collect($connectorPriorityMatrix)->keyBy('name');

        return array_map(function (array $connector) use ($priorityByName): array {
            $name = (string) ($connector['name'] ?? 'Connector');
            $priority = $priorityByName->get($name, []);
            $risk = (string) ($priority['risk'] ?? 'Medium');

            $requiredArtifacts = [
                'Approved business case and success metric',
                'Named data owner and admin approver',
                'Field mapping with retention limit',
                'Access scope and user permission note',
                'Rollback plan and audit evidence',
            ];

            if ($risk === 'High') {
                $requiredArtifacts[] = 'Security review before API key or OAuth connection';
                $requiredArtifacts[] = 'Sample export reviewed without live contact sync';
            }

            return [
                'connector' => $name,
                'category' => (string) ($connector['category'] ?? 'Future connector'),
                'phase' => (string) ($connector['phase'] ?? 'Planning'),
                'owner' => (string) ($connector['data_owner'] ?? $priority['owner'] ?? 'Management / IT'),
                'risk' => $risk,
                'tone' => match ($risk) {
                    'High' => 'danger',
                    'Medium' => 'warning',
                    default => 'success',
                },
                'sign_off_gate' => (string) ($connector['approval_gate'] ?? 'Management approval required'),
                'data_scope' => $this->connectorDataScope($name),
                'required_artifacts' => $requiredArtifacts,
                'rollback_evidence' => 'Screenshot or note proving sync/export can be disabled and access can be revoked.',
                'review_cadence' => $risk === 'High' ? 'Weekly until approved, then monthly' : 'Monthly planning review',
                'guardrail' => 'Template only; no connector login, API key, webhook, data sync, outreach, DNS, or deployment action is triggered.',
            ];
        }, $connectorUpgrades);
    }

    private function connectorWorkOrderBuilder(
        array $connectorUpgrades,
        array $connectorPriorityMatrix,
        array $connectorReadinessChecklist,
        array $connectorApprovalTemplates
    ): array {
        $priorityByName = collect($connectorPriorityMatrix)->keyBy('name');
        $readinessByName = collect($connectorReadinessChecklist)->keyBy('connector');
        $templateByName = collect($connectorApprovalTemplates)->keyBy('connector');

        $orders = array_map(function (array $connector) use ($priorityByName, $readinessByName, $templateByName): array {
            $name = (string) ($connector['name'] ?? 'Connector');
            $priority = $priorityByName->get($name, []);
            $readiness = $readinessByName->get($name, []);
            $template = $templateByName->get($name, []);
            $risk = (string) ($priority['risk'] ?? $readiness['risk'] ?? 'Medium');
            $priorityScore = (int) ($priority['priority_score'] ?? 0);

            return [
                'work_order' => $name . ' rollout work order',
                'connector' => $name,
                'category' => (string) ($connector['category'] ?? 'Future connector'),
                'phase' => (string) ($connector['phase'] ?? 'Planning'),
                'priority' => $priorityScore >= 65 ? 'High' : ($priorityScore >= 45 ? 'Medium' : 'Hold'),
                'tone' => match ($risk) {
                    'High' => 'danger',
                    'Low' => 'success',
                    default => 'warning',
                },
                'owner' => (string) ($connector['data_owner'] ?? $priority['owner'] ?? 'Management / IT'),
                'approval_gate' => (string) ($connector['approval_gate'] ?? $readiness['approval_gate'] ?? 'Management approval'),
                'business_case' => (string) ($priority['recommendation'] ?? $connector['recommendation'] ?? 'Document business value before approval.'),
                'field_policy' => (string) ($template['data_scope'] ?? $this->connectorDataScope($name)),
                'approval_packet' => implode(' + ', array_slice($template['required_artifacts'] ?? ['Approved business case and success metric'], 0, 3)),
                'rollback' => (string) ($template['rollback_evidence'] ?? 'Rollback evidence required before connection.'),
                'next_step' => (string) ($readiness['missing_decision'] ?? 'Prepare approval evidence before any connector action.'),
                'guardrail' => 'Work order only; no connector login, API key, OAuth, webhook, export, outreach, DNS, Vercel, GitHub, or deployment action is triggered.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
                'score' => $priorityScore,
            ];
        }, $connectorUpgrades);

        usort($orders, fn (array $a, array $b): int => ($b['score'] <=> $a['score']));

        return $orders;
    }

    private function connectorDataScope(string $connectorName): string
    {
        return match ($connectorName) {
            'Apollo, Demandbase, Actively' => 'Target account names, company fit notes, sector, city, role criteria, and approved outreach status only.',
            'Close, Sales, Slack' => 'CRM lead status, owner, follow-up notes, task state, and approved internal notification summaries only.',
            'Notion, Linear, GitHub' => 'Internal project notes, issue status, documentation links, and approved implementation evidence only.',
            'Vercel, Network Solutions' => 'Deployment metadata, domain renewal notes, DNS change requests, and backup approval evidence only.',
            'OpenAI Developers' => 'Prompt templates, internal draft outputs, review status, and approval logs only.',
            'Particl Market Research' => 'Aggregated market, competitor, category, and demand insights only; no private lead or customer data.',
            'Coupler.io' => 'Approved reporting fields, aggregate KPIs, source names, sync status, and rollback proof only.',
            'Alhena AI' => 'Approved internal prompt templates and non-sensitive analysis only until data privacy approval exists.',
            'B12 Website Generator' => 'Reviewed copy ideas and landing-page notes only; no production page, slug, or deployment data.',
            'Build Web Data Visualization' => 'Aggregated dashboard metrics and non-sensitive executive reporting snapshots only.',
            'BrightHire' => 'Recruitment process notes and approved interview workflow summaries only.',
            default => 'Approved business metadata only; no sensitive personal data until separately approved.',
        };
    }

    private function connectorUpgrades(): array
    {
        return [
            [
                'name' => 'Apollo, Demandbase, Actively',
                'category' => 'Account intelligence',
                'phase' => 'Phase 1 - Prospect research',
                'data_owner' => 'Sales / Management',
                'approval_gate' => 'Approved target account criteria',
                'readiness' => 'Planning ready',
                'recommendation' => 'Build approved target account lists for hotels, compounds, malls, offices, and project sites.',
                'guardrail' => 'No bulk outreach until the list is reviewed by Sales.',
                'checklist' => [
                    'Define target account criteria',
                    'Approve export fields',
                    'Review outreach compliance',
                ],
            ],
            [
                'name' => 'Close and Sales',
                'category' => 'Sales execution',
                'phase' => 'Phase 2 - CRM workflow',
                'data_owner' => 'Sales Coordinator',
                'approval_gate' => 'Lead status and field mapping approval',
                'readiness' => 'Needs field mapping',
                'recommendation' => 'Move qualified leads into pipeline stages with owner, next follow-up, and quotation status.',
                'guardrail' => 'Keep PSFM CRM records as the internal source of truth.',
                'checklist' => [
                    'Map lead statuses',
                    'Assign pipeline owners',
                    'Confirm duplicate prevention',
                ],
            ],
            [
                'name' => 'Notion, Linear, GitHub',
                'category' => 'Operations backlog',
                'phase' => 'Phase 1 - Internal task tracking',
                'data_owner' => 'Admin / IT',
                'approval_gate' => 'Backlog labels and owner workflow approval',
                'readiness' => 'Planning ready',
                'recommendation' => 'Track SEO, admin UX, AI, content, and technical improvements with owner and due date.',
                'guardrail' => 'Task tracking must not change live routes or publish content automatically.',
                'checklist' => [
                    'Approve labels and owners',
                    'Define task priority rules',
                    'Keep production changes separate',
                ],
            ],
            [
                'name' => 'Build Web Data Visualization',
                'category' => 'Executive reporting',
                'phase' => 'Phase 2 - KPI dashboard',
                'data_owner' => 'Management / Admin',
                'approval_gate' => 'Metric definitions and privacy review',
                'readiness' => 'Report export available',
                'recommendation' => 'Add dashboards for leads by domain, SEO readiness, response speed, and campaign performance.',
                'guardrail' => 'Use aggregated data and protect private lead details.',
                'checklist' => [
                    'Approve KPI definitions',
                    'Use aggregate data',
                    'Hide private lead details',
                ],
            ],
            [
                'name' => 'Network Solutions and Vercel',
                'category' => 'Domain and hosting governance',
                'phase' => 'Phase 3 - Infrastructure governance',
                'data_owner' => 'IT / Management',
                'approval_gate' => 'Separate DNS or hosting change approval',
                'readiness' => 'Do not connect yet',
                'recommendation' => 'Use only for future DNS/domain or preview workflow governance when separately approved.',
                'guardrail' => 'No DNS, Vercel, or hosting change from the admin panel.',
                'checklist' => [
                    'Confirm domain owner',
                    'Require backup and rollback',
                    'Separate production approval',
                ],
            ],
            [
                'name' => 'BrightHire',
                'category' => 'HR and recruitment intelligence',
                'phase' => 'Phase 3 - HR review enhancement',
                'data_owner' => 'HR Manager',
                'approval_gate' => 'Candidate privacy and interview workflow approval',
                'readiness' => 'Future optional',
                'recommendation' => 'Use only if PSFM wants structured interview notes and hiring review summaries for manpower recruitment.',
                'guardrail' => 'Do not sync candidate data until privacy and access rules are approved.',
                'checklist' => [
                    'Approve candidate privacy scope',
                    'Define interview stages',
                    'Limit access by HR role',
                ],
            ],
            [
                'name' => 'OpenAI Developers',
                'category' => 'AI assistant infrastructure',
                'phase' => 'Phase 1 - Controlled AI support',
                'data_owner' => 'Admin / IT',
                'approval_gate' => 'API key, prompt, logging, and human-approval policy',
                'readiness' => config('psfm_ai.api_key') ? 'API configured' : 'Needs approved API key',
                'recommendation' => 'Support AI summaries, drafts, classification, and executive recommendations inside existing admin workflows.',
                'guardrail' => 'AI output remains draft/recommendation only; no automatic public or client-facing action.',
                'checklist' => [
                    'Approve API key ownership',
                    'Log AI generations',
                    'Keep human approval mandatory',
                ],
            ],
            [
                'name' => 'Particl Market Research',
                'category' => 'Market intelligence',
                'phase' => 'Phase 2 - Research planning',
                'data_owner' => 'Marketing / Management',
                'approval_gate' => 'Approved research scope and API governance',
                'readiness' => config('psfm_integrations.tools.particl_market_research.required_values.PARTICL_API_KEY') ? 'API configured' : 'Missing API key',
                'recommendation' => 'Use only for reviewed competitor, category, and market demand research that supports PSFM service positioning.',
                'guardrail' => 'No scraped outreach, auto backlinks, public claims, or pricing changes from research output alone.',
                'checklist' => [
                    'Approve research questions',
                    'Keep outputs advisory',
                    'Review claims before website use',
                ],
            ],
            [
                'name' => 'Coupler.io',
                'category' => 'Reporting pipeline',
                'phase' => 'Phase 2 - Data export governance',
                'data_owner' => 'Admin / Management',
                'approval_gate' => 'Field mapping, retention, and privacy approval',
                'readiness' => config('psfm_integrations.tools.coupler_io.required_values.COUPLER_IO_API_KEY') ? 'API configured' : 'Missing API key',
                'recommendation' => 'Prepare controlled reporting pipelines for leads, SEO readiness, campaign evidence, and operations KPIs.',
                'guardrail' => 'No private lead export or sync until fields, destination, retention, and rollback are approved.',
                'checklist' => [
                    'Approve data fields',
                    'Confirm destination access',
                    'Record rollback proof',
                ],
            ],
            [
                'name' => 'Alhena AI',
                'category' => 'AI enrichment',
                'phase' => 'Phase 3 - Privacy review',
                'data_owner' => 'IT / Management',
                'approval_gate' => 'AI privacy and data-routing approval',
                'readiness' => config('psfm_integrations.tools.alhena_ai.required_values.ALHENA_AI_API_KEY') ? 'API configured' : 'Hold / missing API key',
                'recommendation' => 'Consider only for non-sensitive enrichment after PSFM approves external AI data handling.',
                'guardrail' => 'Do not send lead, candidate, vendor, attachment, or client data to external AI without approval.',
                'checklist' => [
                    'Approve privacy boundary',
                    'Use non-sensitive test data first',
                    'Log review evidence',
                ],
            ],
            [
                'name' => 'B12 Website Generator',
                'category' => 'Website ideation',
                'phase' => 'Phase 3 - Ideation only',
                'data_owner' => 'Marketing / IT',
                'approval_gate' => 'Management approval for ideation use only',
                'readiness' => config('psfm_integrations.tools.b12_website_generator.required_values.B12_API_KEY') ? 'API configured' : 'Hold / missing API key',
                'recommendation' => 'Use only for reviewed content ideas while keeping premium-sa.com Laravel CMS as the source of truth.',
                'guardrail' => 'No alternate website deployment, duplicate pages, slug changes, redirects, or public publishing.',
                'checklist' => [
                    'Keep current URL structure',
                    'Review all generated copy',
                    'Do not deploy external site output',
                ],
            ],
        ];
    }

    private function safeAutomationRules(): array
    {
        return [
            'AI drafts and backlink prospects stay in review mode until a human approves.',
            'No automatic backlink posting, fake reviews, paid link claims, or bulk spam outreach.',
            'No public route, DNS, SMTP, or form delivery changes from this admin screen.',
            'High-risk leads, email failures, and SEO warnings should be escalated before publishing or sending.',
        ];
    }
}
