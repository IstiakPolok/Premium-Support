<?php

namespace App\Http\Middleware;

use App\Models\PsfmRedirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ApplyManagedRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
            return $next($request);
        }

        if ($request->is('admin/*') || $request->is('api/*') || $request->is('sse*')) {
            return $next($request);
        }

        if (!Schema::hasTable('psfm_redirects')) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/');
        $redirect = PsfmRedirect::where('active', true)
            ->whereIn('old_path', [$path, rtrim($path, '/')])
            ->first();

        if (!$redirect || $redirect->new_path === $path) {
            return $next($request);
        }

        $target = str_starts_with($redirect->new_path, 'http')
            ? $redirect->new_path
            : url('/' . ltrim($redirect->new_path, '/'));

        return redirect()->to($target, in_array((int) $redirect->redirect_type, [301, 302], true) ? (int) $redirect->redirect_type : 301);
    }
}
