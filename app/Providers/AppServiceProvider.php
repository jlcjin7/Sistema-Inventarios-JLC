<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            if ($user->roles()->whereIn('nombre', ['Super Admin', 'Administrador'])->exists()) {
                return true;
            }
            return $user->hasPermission($ability) ? true : null;
        });

        // Share global configuration with all views
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('configuraciones')) {
                $configuraciones = \App\Models\Configuracion::all()->pluck('valor', 'clave')->toArray();
                \Illuminate\Support\Facades\View::share('global_config', $configuraciones);
            }
        } catch (\Exception $e) {
            // Database not available, skip sharing global config
        }
    }
}
