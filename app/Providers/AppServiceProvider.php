<?php

namespace App\Providers;

use App\Models\Ormawa;
use App\Models\User;
use App\Policies\OrmawaPolicy;
use Illuminate\Support\Facades\Gate;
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
        // Register Policy
        Gate::policy(Ormawa::class, OrmawaPolicy::class);

        // Register Gates untuk Role-Based Access Control (RBAC)
        Gate::define('admin', fn (User $user): bool => $user->isAdmin());
        Gate::define('mahasiswa', fn (User $user): bool => $user->isMahasiswa());
        Gate::define('pembina', fn (User $user): bool => $user->isPembina());
        Gate::define('dpm-f', fn (User $user): bool => $user->isDpmF());
        Gate::define('dekan', fn (User $user): bool => $user->isDekan());
        Gate::define('bauak', fn (User $user): bool => $user->isBauak());
    }
}
