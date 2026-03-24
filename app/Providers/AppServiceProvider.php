<?php

namespace App\Providers;

use App\Models\Session;
use App\Observers\SessionObserver;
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
        // Enregistrement des observers
        Session::observe(SessionObserver::class);
    }
}
