<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        \App\Models\Spmb::observe(\App\Observers\SpmbObserver::class);
        // Berikan hak akses penuh secara permanen untuk role admin_sekolah
        Gate::before(function ($user, $ability) {
            return $user->hasRole('admin_sekolah') ? true : null;
        });
    }
}
