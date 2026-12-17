<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (!defined('STRICT_ADMIN_EMAIL')) {
            define('STRICT_ADMIN_EMAIL', env('STRICT_ADMIN_EMAIL', 'admin@gmail.com'));
        }
        if (!defined('STRICT_ADMIN_PASSWORD')) {
            define('STRICT_ADMIN_PASSWORD', env('STRICT_ADMIN_PASSWORD', '123456789'));
        }

        if ($this->app->environment('production') || request()->isSecure() || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}