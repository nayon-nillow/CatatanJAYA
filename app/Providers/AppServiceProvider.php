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
        // Paksa URL HTTPS hanya saat berjalan di production (Vercel),
        // agar AJAX tidak diblokir mixed-content, tapi tetap aman di Laragon lokal.
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
