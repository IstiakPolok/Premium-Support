<?php

namespace App\Services\DigitalGrowth\Adapters;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

abstract class AbstractReadOnlyDigitalGrowthAdapter implements DigitalGrowthDataAdapter
{
    public function __construct(protected readonly string $key)
    {
    }

    public function key(): string
    {
        return $this->key;
    }

    public function label(): string
    {
        return (string) ($this->config('label') ?: Str::headline($this->key));
    }

    public function readiness(): array
    {
        $requiredValues = (array) $this->config('required_values', []);
        $requiredEnv = array_values((array) $this->config('required_env', array_keys($requiredValues)));
        $missingEnv = array_values(array_filter($requiredEnv, function (string $name) use ($requiredValues): bool {
            return blank($requiredValues[$name] ?? null);
        }));
        $enabled = (bool) $this->config('enabled', false);

        $status = match (true) {
            !$enabled => 'disabled',
            count($missingEnv) === 0 => 'configured',
            count($missingEnv) < count($requiredEnv) => 'partial',
            default => 'missing',
        };

        return [
            'key' => $this->key(),
            'label' => $this->label(),
            'status' => $status,
            'status_label' => match ($status) {
                'configured' => 'Read-only ready',
                'partial' => 'Partial / needs review',
                'missing' => 'Credentials needed',
                default => 'Disabled',
            },
            'tone' => match ($status) {
                'configured' => 'success',
                'partial' => 'warning',
                'missing' => 'secondary',
                default => 'light',
            },
            'required_env' => $requiredEnv,
            'missing_env' => $missingEnv,
            'optional_env' => array_values((array) $this->config('optional_env', [])),
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'guardrail' => (string) $this->config('guardrail', $this->writePolicy()),
        ];
    }

    protected function unavailableSnapshot(string $reason, array $extra = []): array
    {
        return array_replace([
            'source' => $this->key(),
            'label' => $this->label(),
            'status' => 'unavailable',
            'reason' => $reason,
            'read_only' => true,
            'write_policy' => $this->writePolicy(),
            'imported_at' => now()->toIso8601String(),
            'summary' => [],
            'rows' => [],
        ], $extra);
    }

    protected function readyForImport(): ?array
    {
        $readiness = $this->readiness();

        return $readiness['status'] === 'configured' ? null : $readiness;
    }

    protected function request(): PendingRequest
    {
        $request = Http::acceptJson()
            ->connectTimeout((int) config('psfm_ai.data_imports.connect_timeout', 6))
            ->timeout((int) config('psfm_ai.data_imports.timeout', 30));

        $token = (string) $this->config('access_token', '');
        if ($token !== '') {
            $request = $request->withToken($token);
        }

        $apiKey = (string) $this->config('api_key', '');
        $apiKeyHeader = (string) $this->config('api_key_header', '');
        if ($apiKey !== '' && $apiKeyHeader !== '') {
            $request = $request->withHeaders([$apiKeyHeader => $apiKey]);
        }

        return $request;
    }

    protected function config(string $path, mixed $default = null): mixed
    {
        return config("psfm_ai.data_imports.sources.{$this->key}.{$path}", $default);
    }

    protected function writePolicy(): string
    {
        return 'Read-only adapter. No CMS, SEO, Google, backlink, keyword, email, CRM, or database write action runs without separate approval.';
    }
}
