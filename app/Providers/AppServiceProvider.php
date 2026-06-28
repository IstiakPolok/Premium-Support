<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            return;
        }

        $host = request()->getHost();
        if (in_array($host, ['psfm-sa.com', 'www.psfm-sa.com'], true)) {
            redirect()->away('https://www.premium-sa.com' . request()->getRequestUri(), 301)->send();
            exit;
        }

        $publicHosts = [
            'premium-sa.com',
            'www.premium-sa.com',
        ];

        if (in_array($host, $publicHosts, true)) {
            URL::forceScheme('https');
        }
    }
}
