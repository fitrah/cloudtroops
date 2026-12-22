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
        // Cloudflare terminates TLS and forwards plain HTTP to the origin,
        // so generate absolute URLs (canonical, og:image) as HTTPS in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
