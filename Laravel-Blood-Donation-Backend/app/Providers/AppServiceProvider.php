<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Middleware\Authenticate;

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
        // Redirect to dashboard login when authentication is required
        Authenticate::redirectUsing(function ($request) {
            if (! $request->expectsJson()) {
                return route('dashboard.login');
            }
        });
    }
}
