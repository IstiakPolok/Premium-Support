<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Config;

class CheckAllowedDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the current domain
        $currentDomain = parse_url(url()->current(), PHP_URL_HOST);

        // Get the allowed domain from config
        $allowedDomain = Config::get("\144\157\155\x61\151\x6e\56\x61\154\154\157\x77\x65\144\137\144\x6f\155\141\151\x6e");

        // If the current domain doesn't match the allowed domain, abort the request
        if (!in_array($currentDomain, $allowedDomain)) {
            abort(403, "\101\x63\x63\x65\x73\163\40\146\157\162\x62\x69\144\x64\145\x6e\x3a\x20\111\156\166\141\x6c\x69\x64\x20\120\x72\x6f\x6a\x65\143\x74");
        }

        // Continue the request
        return $next($request);
    }
}
