<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\CampaignStudioService;
use App\Support\AdminPermissions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use RuntimeException;

class CampaignStudioController extends Controller
{
    public function index(CampaignStudioService $studio)
    {
        return view('backend.campaign-studio.index', [
            'campaignStudioHealth' => $studio->health(),
            'psfmTracking' => config('psfm.tracking', []),
            'canGenerateCampaigns' => AdminPermissions::can(Auth::guard('admin')->user(), 'campaign_studio.manage'),
            'canPreparePostApprovalPacket' => AdminPermissions::can(Auth::guard('admin')->user(), 'automation_center.manage'),
        ]);
    }

    public function generate(Request $request, CampaignStudioService $studio): JsonResponse
    {
        $rateKey = 'campaign-studio:' . optional($request->user('admin'))->id . ':' . $request->ip();
        $limits = config('campaign_studio.rate_limit');

        if (RateLimiter::tooManyAttempts($rateKey, $limits['attempts'] ?? 12)) {
            return response()->json([
                'message' => 'Too many campaign generations were requested. Please wait and try again.',
            ], 429);
        }

        RateLimiter::hit($rateKey, $limits['decay_seconds'] ?? 900);

        $validated = $request->validate([
            'brief' => ['required', 'string', 'min:10', 'max:1500'],
            'target_audience' => ['required', 'string', 'min:3', 'max:700'],
            'product_details' => ['required', 'string', 'min:3', 'max:1200'],
            'tone' => ['required', Rule::in(['premium', 'corporate', 'bold', 'warm', 'technical'])],
            'channels' => ['required', 'array', 'min:1', 'max:7'],
            'channels.*' => [Rule::in(['Google Business Profile', 'Meta Ads', 'LinkedIn', 'Google Ads', 'Email', 'Website', 'WhatsApp', 'Print'])],
        ]);

        try {
            return response()->json($studio->generate($validated));
        } catch (RuntimeException $exception) {
            if (!str_contains($exception->getMessage(), 'OPENAI_API_KEY') && !str_contains($exception->getMessage(), 'not enabled')) {
                report($exception);
            }

            return response()->json([
                'message' => $exception->getMessage() ?: 'Campaign Studio could not complete the request.',
            ], 503);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Campaign Studio could not complete the request. Please check the admin configuration and try again.',
            ], 503);
        }
    }

    public function testConnection(CampaignStudioService $studio)
    {
        try {
            $result = $studio->testConnection();
            $studio->recordConnectionTest('passed', $result['message'], [
                'checked_at' => $result['checked_at'],
            ]);

            return redirect()
                ->route('backend_Campaign_Studio_Index')
                ->with('success_message', 'OpenAI connection verified for Campaign Studio using ' . $result['model'] . ' at ' . $result['checked_at'] . '.');
        } catch (RuntimeException $exception) {
            if (!str_contains($exception->getMessage(), 'OPENAI_API_KEY') && !str_contains($exception->getMessage(), 'not enabled')) {
                report($exception);
            }

            $studio->recordConnectionTest('failed', $exception->getMessage() ?: 'Campaign Studio connection test could not complete.');

            return redirect()
                ->route('backend_Campaign_Studio_Index')
                ->with('error_message', $exception->getMessage() ?: 'Campaign Studio connection test could not complete.');
        } catch (\Throwable $exception) {
            report($exception);

            $studio->recordConnectionTest('failed', 'Campaign Studio connection test could not complete. Please check the admin configuration and try again.');

            return redirect()
                ->route('backend_Campaign_Studio_Index')
                ->with('error_message', 'Campaign Studio connection test could not complete. Please check the admin configuration and try again.');
        }
    }
}
