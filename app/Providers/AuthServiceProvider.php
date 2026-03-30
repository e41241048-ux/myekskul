<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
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
        // Define simple gates for critical operations
        Gate::define('manage-organisasi', function ($user) {
            return ($user->role ?? '') === 'superadmin';
        });

        Gate::define('manage-superadmin-actions', function ($user) {
            return ($user->role ?? '') === 'superadmin';
        });
    }
}
