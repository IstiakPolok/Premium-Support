<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizePublicUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = parse_url($request->getRequestUri(), PHP_URL_PATH) ?: '';

        if ($request->isMethod('GET') && $path === '/service/') {
            $query = $request->getQueryString();

            return redirect('/service' . ($query ? '?' . $query : ''), 301);
        }

        return $next($request);
    }
}
