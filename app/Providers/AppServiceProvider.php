<?php

namespace App\Providers;

use Aditya\LaravelH5P\Eloquents\H5pContent;
use App\Policies\H5PContentPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(H5pContent::class, H5PContentPolicy::class);

        RateLimiter::for('h5p-ajax', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip() ?? 'unknown');
        });
    }
}
