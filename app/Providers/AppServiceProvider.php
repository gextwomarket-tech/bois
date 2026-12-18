<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\LocaleManager::class);
        $this->app->singleton(\App\Services\CurrencyManager::class);
        $this->app->singleton(\App\Services\SiteSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.dark');

        // Le nom du site vient des paramètres (Admin > Paramètres du site) : il alimente titres, e-mails et en-têtes.
        if ($name = app(\App\Services\SiteSettings::class)->raw('name')) {
            config(['app.name' => $name]);
        }
    }
}
