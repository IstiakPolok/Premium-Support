<?php

namespace Tests\Unit;

use App\Models\Blog;
use App\Models\SeoAutomationSetting;
use App\Models\SeoGenerationLog;
use App\Models\SeoTopicQueue;
use App\Services\PsfmSeoAiAssistService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PsfmSeoAiAssistServiceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_snapshot_returns_readiness_guidance_and_content_opportunities(): void
    {
        SeoGenerationLog::where('status', 'failed')->delete();
        SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->delete();
        Blog::where('is_generated_draft', true)->where('status', 0)->delete();

        $settings = SeoAutomationSetting::current();
        $settings->update([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => false,
            'target_cities' => ['Jeddah', 'Riyadh'],
            'target_services' => ['Facility Management', 'Cleaning Services'],
        ]);

        for ($i = 1; $i <= 5; $i++) {
            SeoTopicQueue::create([
                'title' => "Jeddah Facility Services Topic {$i}",
                'slug' => "jeddah-facility-services-topic-{$i}",
                'status' => 'queued',
                'source' => 'test',
            ]);
        }

        $snapshot = app(PsfmSeoAiAssistService::class)->snapshot($settings, [
            'counts' => ['total_issues' => 0],
        ], [
            'counts' => ['total_issues' => 0],
        ]);

        $this->assertGreaterThanOrEqual(80, $snapshot['score']);
        $this->assertSame('Ready', $snapshot['label']);
        $this->assertSame(5, $snapshot['metrics']['queued_topics']);
        $this->assertNotEmpty($snapshot['next_actions']);
        $this->assertSame('Facility Management in Jeddah', $snapshot['content_opportunities'][0]['title']);
        $this->assertSame('High', $snapshot['content_opportunities'][0]['priority']);
        $this->assertSame('SEO Draft Queue', $snapshot['ai_assets'][0]['asset']);
        $this->assertSame('Jeddah - Facility Management', $snapshot['market_reach_analysis'][0]['market']);
        $this->assertSame('High', $snapshot['market_reach_analysis'][0]['priority']);
        $this->assertStringContainsString('do not change slugs', $snapshot['market_reach_analysis'][0]['guardrail']);
        $this->assertSame('Apollo / Demandbase / Actively', $snapshot['connector_recommendations'][0]['tool']);
        $this->assertContains('Particl Market Research / Coupler.io / Alhena AI / B12', array_column($snapshot['connector_recommendations'], 'tool'));
    }

    public function test_snapshot_flags_risky_automation_state(): void
    {
        SeoGenerationLog::where('status', 'failed')->delete();
        SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->delete();
        Blog::where('is_generated_draft', true)->where('status', 0)->delete();

        $settings = SeoAutomationSetting::current();
        $settings->update([
            'daily_generation_enabled' => false,
            'auto_publish_enabled' => true,
            'language_mode' => SeoAutomationSetting::LANGUAGE_BOTH,
        ]);

        SeoGenerationLog::create([
            'action' => 'generate_daily_blog',
            'status' => 'failed',
            'message' => 'Test failure',
            'context' => [],
        ]);

        $snapshot = app(PsfmSeoAiAssistService::class)->snapshot($settings, [
            'counts' => ['total_issues' => 35],
        ], [
            'counts' => ['total_issues' => 25],
        ]);

        $this->assertLessThan(55, $snapshot['score']);
        $this->assertSame('Action Required', $snapshot['label']);
        $this->assertContains('Review the latest failed automation log before generating new drafts.', $snapshot['next_actions']);
        $this->assertContains('Switch auto-publish off unless leadership has approved fully automated public publishing.', $snapshot['next_actions']);
    }

    public function test_refresh_recommendations_uses_rule_fallback_when_openai_is_not_configured(): void
    {
        config(['psfm_ai.api_key' => null]);

        $settings = SeoAutomationSetting::current();
        $settings->update([
            'daily_generation_enabled' => true,
            'auto_publish_enabled' => false,
        ]);

        $result = app(PsfmSeoAiAssistService::class)->refreshRecommendations($settings, [
            'counts' => ['total_issues' => 0],
        ], [
            'counts' => ['total_issues' => 0],
        ]);

        $this->assertSame('fallback', $result['status']);
        $this->assertNotEmpty($result['recommendation']['market_reach_analysis']);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'seo_ai_recommendations',
            'status' => 'fallback',
        ]);
    }

    public function test_refresh_recommendations_uses_openai_when_configured(): void
    {
        config([
            'psfm_ai.api_key' => 'test-openai-key',
            'psfm_ai.endpoint' => 'https://api.openai.com/v1/responses',
            'psfm_ai.model' => 'gpt-5.5',
        ]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'output_text' => json_encode([
                    'executive_summary' => 'Focus on Jeddah commercial SEO gaps first.',
                    'next_actions' => ['Review Jeddah pages', 'Refresh Arabic metadata'],
                    'content_opportunities' => [
                        [
                            'title' => 'Facility Management in Jeddah',
                            'intent' => 'Corporate quotation intent',
                            'priority' => 'High',
                        ],
                    ],
                    'risk_notes' => ['Keep generated content under admin review.'],
                ]),
            ], 200),
        ]);

        $settings = SeoAutomationSetting::current();
        $result = app(PsfmSeoAiAssistService::class)->refreshRecommendations($settings, [
            'counts' => ['total_issues' => 0],
        ], [
            'counts' => ['total_issues' => 0],
        ]);

        $this->assertSame('completed', $result['status']);
        $this->assertSame('Focus on Jeddah commercial SEO gaps first.', $result['recommendation']['executive_summary']);
        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'seo_ai_recommendations',
            'status' => 'completed',
        ]);

        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer test-openai-key'));
    }
}
