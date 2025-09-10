<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Définissez les liaisons de modèle, les filtres de modèle de pattern, etc.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Routes API → prefixées par /api et sans CSRF
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Routes Web → avec sessions et CSRF
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
