<?php

namespace Tests\Unit;

use App\Services\OpenAiResponsesClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenAiResponsesClientTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'psfm_ai.api_key' => 'test-openai-key',
            'psfm_ai.endpoint' => 'https://api.openai.com/v1/responses',
            'psfm_ai.model' => 'gpt-5.5',
            'psfm_ai.timeout' => 12,
        ]);
    }

    public function test_create_adds_model_and_reasoning_defaults(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['output_text' => 'Ready'], 200),
        ]);

        $payload = app(OpenAiResponsesClient::class)->create(['input' => 'Hello'], 'low');

        $this->assertSame('Ready', $payload['output_text']);

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $request->hasHeader('Authorization', 'Bearer test-openai-key')
                && $data['model'] === 'gpt-5.5'
                && $data['input'] === 'Hello'
                && $data['store'] === false
                && $data['reasoning']['effort'] === 'low';
        });
    }

    public function test_create_respects_explicit_store_override(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['output_text' => 'Ready'], 200),
        ]);

        app(OpenAiResponsesClient::class)->create(['input' => 'Hello', 'store' => true], 'low');

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $data['store'] === true;
        });
    }

    public function test_create_omits_reasoning_for_models_without_reasoning_effort_support(): void
    {
        config(['psfm_ai.model' => 'gpt-4.1-mini']);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['output_text' => 'Ready'], 200),
        ]);

        $payload = app(OpenAiResponsesClient::class)->create(['input' => 'Hello'], 'low');

        $this->assertSame('Ready', $payload['output_text']);

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $data['model'] === 'gpt-4.1-mini'
                && !array_key_exists('reasoning', $data);
        });
    }

    public function test_create_accepts_xhigh_reasoning_for_supported_models(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['output_text' => 'Ready'], 200),
        ]);

        app(OpenAiResponsesClient::class)->create(['input' => 'Hello'], 'xhigh');

        Http::assertSent(function ($request) {
            $data = $request->data();

            return $data['model'] === 'gpt-5.5'
                && $data['reasoning']['effort'] === 'xhigh';
        });
    }

    public function test_response_text_reads_output_text(): void
    {
        $text = app(OpenAiResponsesClient::class)->responseText([
            'output_text' => 'Direct text',
        ]);

        $this->assertSame('Direct text', $text);
    }

    public function test_response_text_reads_nested_content_text(): void
    {
        $text = app(OpenAiResponsesClient::class)->responseText([
            'output' => [
                [
                    'content' => [
                        ['text' => 'First'],
                        ['text' => 'Second'],
                    ],
                ],
            ],
        ]);

        $this->assertSame("First\n\nSecond", $text);
    }

    public function test_response_text_returns_empty_string_for_empty_payload(): void
    {
        $this->assertSame('', app(OpenAiResponsesClient::class)->responseText([]));
    }

    public function test_structured_output_decodes_json_text(): void
    {
        $structured = app(OpenAiResponsesClient::class)->structuredOutput([
            'output_text' => '{"manual_review_required":true}',
        ]);

        $this->assertSame(['manual_review_required' => true], $structured);
    }

    public function test_structured_output_returns_null_for_refusal_or_non_json_text(): void
    {
        $structured = app(OpenAiResponsesClient::class)->structuredOutput([
            'output_text' => 'I cannot comply with that request.',
        ]);

        $this->assertNull($structured);
    }

    public function test_create_returns_null_when_provider_fails(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['error' => ['message' => 'failed']], 500),
        ]);

        $this->assertNull(app(OpenAiResponsesClient::class)->create(['input' => 'Hello'], 'low'));
    }
}
