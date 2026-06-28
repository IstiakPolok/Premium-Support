<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RecaptchaVerifier
{
    public function verify(Request $request, string $action): array
    {
        if (!config('psfm.crm.recaptcha.enabled')) {
            return [
                'success' => true,
                'skipped' => true,
                'score' => null,
                'action' => $action,
                'reason' => 'disabled',
            ];
        }

        $secret = trim((string) config('psfm.crm.recaptcha.secret_key'));
        $token = (string) ($request->input('g-recaptcha-response') ?: $request->input('recaptcha_token'));

        if ($secret === '' || $token === '') {
            return [
                'success' => false,
                'score' => 0,
                'action' => $action,
                'reason' => $secret === '' ? 'missing_secret_key' : 'missing_token',
            ];
        }

        try {
            $response = Http::asForm()
                ->timeout(6)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->input('client_ip') ?: $request->input('ip_address') ?: $request->ip(),
                ]);

            $payload = $response->json() ?: [];
            $score = (float) ($payload['score'] ?? 0);
            $minScore = (float) config('psfm.crm.recaptcha.min_score', 0.5);
            $verifiedAction = (string) ($payload['action'] ?? $action);
            $actionMatches = $verifiedAction === '' || $verifiedAction === $action || Str::startsWith($verifiedAction, 'psfm_');

            return [
                'success' => (bool) ($payload['success'] ?? false) && $score >= $minScore && $actionMatches,
                'score' => $score,
                'action' => $verifiedAction,
                'reason' => $response->successful() ? null : 'verification_http_' . $response->status(),
                'errors' => $payload['error-codes'] ?? [],
                'raw' => $payload,
            ];
        } catch (\Throwable $exception) {
            return [
                'success' => false,
                'score' => 0,
                'action' => $action,
                'reason' => 'verification_exception',
                'errors' => [$exception->getMessage()],
            ];
        }
    }
}
