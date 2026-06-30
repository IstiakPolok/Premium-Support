<?php

namespace App\Http\Controllers;

use App\Models\PortalRequest;
use App\Support\AdminPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortalRequestDocumentController extends Controller
{
    public function portal(Request $request, PortalRequest $portalRequest): StreamedResponse
    {
        abort_unless($request->user() && (int) $portalRequest->user_id === (int) $request->user()->id, 403);

        return $this->download($portalRequest);
    }

    public function admin(PortalRequest $portalRequest): StreamedResponse
    {
        $admin = Auth::guard('admin')->user();

        abort_unless(AdminPermissions::can($admin, 'portal_requests.view'), 403);

        return $this->download($portalRequest);
    }

    private function download(PortalRequest $portalRequest): StreamedResponse
    {
        $path = (string) $portalRequest->file_path;

        abort_unless($this->isSafePortalRequestPath($path), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        $response = Storage::disk('local')->download($path, basename($path), [
            'X-Robots-Tag' => 'noindex, nofollow, noarchive',
        ]);

        $response->setPrivate();
        $response->headers->set('Cache-Control', 'private, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }

    private function isSafePortalRequestPath(string $path): bool
    {
        return $path !== ''
            && str_starts_with($path, 'portal-requests/')
            && ! str_contains($path, '..')
            && basename($path) !== '';
    }
}
