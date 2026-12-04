<?php

namespace App\Providers;

use App\Models\Myuser;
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
        // Accès au panneau d'administration (middleware "can:admin")
        Gate::define('admin', fn (Myuser $user): bool => $user->isAdmin());
    }
}
