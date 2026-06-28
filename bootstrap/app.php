<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AdminPermissionMiddleware;
use App\Http\Middleware\AdminSuperadminMiddleware;
use App\Http\Middleware\AdminVisitorMiddleware;
use App\Http\Middleware\ApplyManagedRedirects;
use App\Http\Middleware\CheckDomainMiddleware;
use App\Http\Middleware\VisitorCounterMiddleware;
use App\Http\Middleware\WbsiteViewsMiddleware;
use App\Http\Middleware\CheckAllowedDomain;
use App\Http\Middleware\EnsurePortalPasswordReset;
use App\Http\Middleware\NormalizePublicUrls;
use App\Http\Middleware\SetFrontendLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\ServiceProvider;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        //
    ])
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // VisitorCounterMiddleware::class;
        $middleware->validateCsrfTokens(except: [
            'sse',
            'sse/message',
            'lead-capture',
            'api/lead-ingest',
        ]);

        $middleware->alias([
            // AdminMiddleware::class,
            'admin' => AdminMiddleware::class,
            'adminPermission' => AdminPermissionMiddleware::class,
            'adminVisitor' => AdminVisitorMiddleware::class,
            'adminSuperadmin' => AdminSuperadminMiddleware::class,
            'checkDomain' => CheckDomainMiddleware::class,
            'portalPasswordReset' => EnsurePortalPasswordReset::class,
        ]);
        $middleware->web([
            NormalizePublicUrls::class,
            ApplyManagedRedirects::class,
            SetFrontendLocale::class,
            // AdminMiddleware::class,
            CheckAllowedDomain::class,
            VisitorCounterMiddleware::class,
            WbsiteViewsMiddleware::class,
        ]);
        $middleware->api(prepend: [
            //
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
