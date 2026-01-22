<?php

namespace App\Providers;

use App\Services\RateLimitService;
use Illuminate\Support\ServiceProvider;

class RateLimitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(RateLimitService::class, function () {
            return new RateLimitService((int) config('rate_limits.exam_generation_per_month'));
        });
    }
}
