<?php

namespace App\Http\Middleware;

use App\Models\WebsiteView;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class WbsiteViewsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Schema::hasTable('website_views')) {
            return $next($request);
        }

        $websiteViews = WebsiteView::first();
        if ($websiteViews) {
            $websiteViews->increment('view', 1);
        }

        return $next($request);
    }
}
