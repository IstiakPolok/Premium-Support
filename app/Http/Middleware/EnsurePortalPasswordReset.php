<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalPasswordReset
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && in_array(($user->portal_type ?: 'customer'), ['employee', 'vendor'], true)
            && Schema::hasColumn('users', 'force_password_reset')
            && $user->force_password_reset
            && !$request->routeIs('portal_Password_Reset_Required')
            && !$request->routeIs('portal_Password_Reset_Update')
            && !$request->routeIs('logout')
        ) {
            return redirect()->route('portal_Password_Reset_Required');
        }

        return $next($request);
    }
}
