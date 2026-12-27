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
        if ($this->app->environment('production')) {
            $applicationUrl = config('app.url');
            $scheme = is_string($applicationUrl) ? parse_url($applicationUrl, PHP_URL_SCHEME) : null;
            $host = is_string($applicationUrl) ? parse_url($applicationUrl, PHP_URL_HOST) : null;

            if (is_string($scheme) && is_string($host) && $host !== '') {
                URL::forceRootUrl($applicationUrl);
                URL::forceScheme($scheme);
            }
        }
    }
}
