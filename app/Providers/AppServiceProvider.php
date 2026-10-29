<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Court;
use App\Policies\V1\CourtPolicy;
use Illuminate\Support\Facades\Gate;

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
        // Court models are protected by CourtPolicy
        Gate::policy(Court::class, CourtPolicy::class);
    }
}
