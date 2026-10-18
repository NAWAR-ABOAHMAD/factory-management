<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Locale is applied in HTTP middleware (HandleInertiaRequests / SetFilamentLocale).
    }
}
