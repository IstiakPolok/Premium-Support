<?php

namespace Tests\Unit;

use App\Models\SeoGenerationLog;
use App\Services\PsfmWebsiteHealthAgentService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PsfmWebsiteHealthAgentServiceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_snapshot_is_review_first_and_preserves_seo_structure_guardrails(): void
    {
        config(['psfm_ai.api_key' => null]);

        $snapshot = app(PsfmWebsiteHealthAgentService::class)->snapshot();

        $this->assertSame('Review-first', $snapshot['agent_contract']['mode']);
        $this->assertFalse($snapshot['ai_configured']);
        $this->assertStringContainsString('Preserve existing SEO URLs', implode(' ', $snapshot['guardrails']));
        $this->assertContains('No auto-publish.', $snapshot['agent_contract']['blocked']);
        $this->assertContains('No route, slug, canonical, sitemap, robots, backlink, email, cache, or deployment action.', $snapshot['agent_contract']['blocked']);
        $this->assertContains('support_Login', collect($snapshot['route_checks'])->pluck('route')->all());
    }

    public function test_snapshot_lists_specialized_review_first_assistants_with_safe_routes(): void
    {
        config(['psfm_ai.api_key' => null]);

        $assistants = app(PsfmWebsiteHealthAgentService::class)->snapshot()['assistant_recommendations'];

        $this->assertCount(12, $assistants);
        $this->assertContains('SEO Review Assistant', collect($assistants)->pluck('name')->all());
        $this->assertContains('Blog Writing Assistant', collect($assistants)->pluck('name')->all());
        $this->assertContains('Website QA Assistant', collect($assistants)->pluck('name')->all());
        $this->assertContains('ERP Reports Assistant', collect($assistants)->pluck('name')->all());

        foreach ($assistants as $assistant) {
            $this->assertNotEmpty($assistant['approval']);
            $this->assertNotEmpty($assistant['guardrail']);
            $this->assertTrue(\Illuminate\Support\Facades\Route::has($assistant['route']), $assistant['route'] . ' route is missing.');
        }
    }

    public function test_run_review_uses_fallback_and_logs_internal_evidence_without_openai_key(): void
    {
        config(['psfm_ai.api_key' => null]);

        $result = app(PsfmWebsiteHealthAgentService::class)->runReview();

        $this->assertSame('fallback', $result['status']);
        $this->assertStringContainsString('rule-based fallback', $result['message']);

        $this->assertDatabaseHas('seo_generation_logs', [
            'action' => 'website_health_agent_review',
            'status' => 'fallback',
        ]);

        $log = SeoGenerationLog::where('action', 'website_health_agent_review')->latest('id')->first();

        $this->assertSame(true, data_get($log->context, 'fallback_used'));
        $this->assertStringContainsString('No public page', (string) data_get($log->context, 'guardrail'));
    }
}
