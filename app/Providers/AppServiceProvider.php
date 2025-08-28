<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Force Laravel to generate absolute URLs (including port) from APP_URL
        $url = config('app.url'); // e.g. http://nassima-management-app.com:8080
        if ($url) {
            URL::forceRootUrl($url);

            // If APP_URL starts with https, also force https scheme
            if (stripos($url, 'https://') === 0) {
                URL::forceScheme('https');
            }
        }
    }
}
