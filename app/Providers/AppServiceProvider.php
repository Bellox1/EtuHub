<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::define('superadmin', function ($user) {
            \Illuminate\Support\Facades\Log::info('Checking superadmin for user: ' . $user->identifiant . ' role: ' . $user->role);
            return $user->role === 'superadmin';
        });

        \Illuminate\Support\Facades\Gate::define('admin', function ($user) {
            \Illuminate\Support\Facades\Log::info('Checking admin for user: ' . $user->identifiant . ' role: ' . $user->role);
            return $user->role === 'admin';
        });

        \Illuminate\Support\Facades\Gate::define('student', function ($user) {
            \Illuminate\Support\Facades\Log::info('Checking student for user: ' . $user->identifiant . ' role: ' . $user->role);
            return $user->role === 'student';
        });
    }
}
