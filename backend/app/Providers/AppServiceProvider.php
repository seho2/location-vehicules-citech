<?php

namespace App\Providers;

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
        // Sur Vercel (production), toutes les URL generees sont en HTTPS
        // (sinon le formulaire de connexion pointe vers http et le jeton CSRF est perdu).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
