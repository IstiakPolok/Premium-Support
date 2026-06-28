<?php

namespace App\Http\Middleware;

use App\Support\AdminPermissions;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminPermissionMiddleware
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $admin = Auth::guard('admin')->user();
        $permission ??= AdminPermissions::routePermission(optional($request->route())->getName());

        if (!AdminPermissions::can($admin, $permission)) {
            if ($request->expectsJson()) {
                abort(403, 'You do not have permission to access this admin area.');
            }

            return redirect()
                ->route('backend_Home_Index')
                ->with('error_message', 'Access denied. Please contact the main admin for this permission.');
        }

        return $next($request);
    }
}
