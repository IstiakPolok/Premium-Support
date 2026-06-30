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
            'psfm_ai.retry.max_retries' => 1,
            'psfm_ai.retry.delay_ms' => 0,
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

    public function test_create_retries_retryable_provider_failures(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::sequence()
                ->push(['error' => ['message' => 'temporary']], 500)
                ->push(['output_text' => 'Recovered'], 200, [
                    'x-request-id' => 'req_recovered',
                ]),
        ]);

        $client = app(OpenAiResponsesClient::class);
        $payload = $client->create(['input' => 'Hello'], 'low');

        $this->assertSame('Recovered', $payload['output_text']);
        $this->assertSame('req_recovered', $client->lastRequestId());
        $this->assertNull($client->lastFailure());
        Http::assertSentCount(2);
    }

    public function test_create_does_not_retry_non_retryable_provider_failures(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['error' => ['message' => 'bad request']], 400),
        ]);

        $client = app(OpenAiResponsesClient::class);

        $this->assertNull($client->create(['input' => 'Hello'], 'low'));
        $this->assertSame(400, $client->lastFailure()['status']);
        $this->assertFalse($client->lastFailure()['retryable']);
        Http::assertSentCount(1);
    }

    public function test_create_captures_request_id_and_usage(): void
    {
        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response([
                'output_text' => 'Ready',
                'usage' => [
                    'input_tokens' => 10,
                    'output_tokens' => 5,
                ],
            ], 200, [
                'x-request-id' => 'req_usage',
            ]),
        ]);

        $client = app(OpenAiResponsesClient::class);
        $client->create(['input' => 'Hello'], 'low');

        $this->assertSame('req_usage', $client->lastRequestId());
        $this->assertSame(10, $client->lastUsage()['input_tokens']);
        $this->assertSame(5, $client->lastUsage()['output_tokens']);
    }

    public function test_structured_output_detects_model_refusal(): void
    {
        $client = app(OpenAiResponsesClient::class);

        $this->assertNull($client->structuredOutput([
            'output' => [
                [
                    'content' => [
                        ['refusal' => 'I cannot help with that request.'],
                    ],
                ],
            ],
        ]));

        $this->assertSame('model_refusal', $client->lastFailure()['type']);
    }

    public function test_create_can_add_workflow_metadata_and_prompt_cache_key_when_enabled(): void
    {
        config(['psfm_ai.cache.prompt_cache_key_enabled' => true]);

        Http::fake([
            'https://api.openai.com/v1/responses' => Http::response(['output_text' => 'Ready'], 200),
        ]);

        app(OpenAiResponsesClient::class)->create(['input' => 'Hello'], 'low', [
            'workflow' => 'contract_test',
            'prompt_cache_key' => 'psfm-contract-test-v1',
        ]);

        Http::assertSent(function ($request) {
            $data = $request->data();

            return ($data['metadata']['workflow'] ?? null) === 'contract_test'
                && ($data['prompt_cache_key'] ?? null) === 'psfm-contract-test-v1';
        });
    }
}
