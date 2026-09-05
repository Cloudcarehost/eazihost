<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('domain-search', function (Request $request) {
            return Limit::perMinute(6)
                ->by($request->ip())
                ->response(fn () => response()->json([
                    'ok' => false,
                    'message' => 'Too many domain searches. Please wait a moment and try again.',
                ], 429));
        });

        RateLimiter::for('domain-suggestion-poll', function (Request $request) {
            return Limit::perMinute(30)
                ->by($request->ip())
                ->response(fn () => response()->json([
                    'ok' => false,
                    'message' => 'Suggestion lookup limit reached. Please wait before trying again.',
                ], 429));
        });
    }
}
