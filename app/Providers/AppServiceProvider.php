<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <--- No olvides importar esto arriba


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

public function boot()
{
    // Forzamos a Laravel a usar el diseño de Bootstrap para las páginas
    Paginator::useBootstrapFive();
    // O usa Paginator::useBootstrapFour(); si usas Bootstrap 4
}
}
