<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Court;
use App\Policies\V1\CourtPolicy;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Policies\V1\UserPolicy;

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
        Gate::policy(Court::class, CourtPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
