<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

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
        Carbon::setLocale('id');

        if (
            isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
            || (request()->header('x-forwarded-proto') === 'https')
            || (str_contains(request()->getHost(), 'ngrok') || str_contains(request()->getHost(), 'workers.dev') || (!in_array(request()->getHost(), ['127.0.0.1', 'localhost'])))
        ) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('input-harian', function ($user) {
            return in_array($user->role, ['admin', 'petugas']);
        });
    }
}
