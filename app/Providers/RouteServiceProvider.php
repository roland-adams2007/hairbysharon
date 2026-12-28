<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

class RouteServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->configureRateLimiting();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return [
                Limit::perMinute(60)->by($key),
                Limit::perSecond(5)->by($key),
            ];
        });

        RateLimiter::for('web', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();
            return [
                Limit::perMinute(300)->by($key),
                Limit::perSecond(5)->by($key),
            ];
        });

        RateLimiter::for('login', function (Request $request) {
            $email = strtolower($request->input('email', ''));
            $ip = $request->ip();

            return [
                Limit::perMinute(5)
                    ->by($email . '|' . $ip)
                    ->response(fn() => back()->withErrors([
                        'email' => 'Too many login attempts. Please try again later.',
                    ])),

                Limit::perHour(10)->by($email),
                Limit::perMinute(20)->by($ip),
                Limit::perHour(100)->by($ip),
            ];
        });
    }

    public static function redirectTo(): string
    {
        return Auth::check()
            ? route('admin.dashboard')
            : route('admin.login');
    }
}
