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
        // Support split shared-hosting layout (e.g. core in /home/pipracom/pipra_core, web root in /home/pipracom/public_html)
        $customPublicPath = env('APP_PUBLIC_PATH');
        if ($customPublicPath && is_dir($customPublicPath)) {
            $this->app->usePublicPath($customPublicPath);
        } elseif (!is_dir(base_path('public')) && is_dir(dirname(base_path()) . DIRECTORY_SEPARATOR . 'public_html')) {
            $this->app->usePublicPath(dirname(base_path()) . DIRECTORY_SEPARATOR . 'public_html');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
