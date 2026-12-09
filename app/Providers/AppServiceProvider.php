<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->isProduction() && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('chatbot', function (Request $request) {
            $ip = $request->ip();

            return [
                Limit::perMinute(6)->by('session:'.$request->session()->getId()),
                Limit::perMinute(12)->by('minute:'.$ip),
                Limit::perDay(100)->by('day:'.$ip),
                Limit::perDay(max(1, (int) config('services.gemini.daily_chat_limit')))->by('all-chat-requests'),
            ];
        });
    }
}
