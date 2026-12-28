<?php

namespace App\Providers;

use Illuminate\Auth\SessionGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /** @var SessionGuard $guard */
        $guard = Auth::guard('web');

        $guard->setRememberDuration(60 * 24 * 30);

        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });
    }
}
