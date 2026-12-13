<?php
/**
 * @version 0.2.0
 */

namespace CptTreeds\\SeATRatting;

use Illuminate\\Routing\\Router;
use Seat\\Services\\AbstractSeatPlugin;

class RattingServiceProvider extends AbstractSeatPlugin
{
    /**
     * Public name shown in SeAT settings.
     */
    public function getName(): string
    {
        return 'Ratting Tracker';
    }

    /**
     * Source repository URL.
     */
    public function getPackageRepositoryUrl(): string
    {
        return 'https://github.com/cpt-treeds/ratting';
    }

    /**
     * Packagist package name (without vendor).
     */
    public function getPackagistPackageName(): string
    {
        return 'seat-ratting-tracker';
    }

    /**
     * Packagist vendor name.
     */
    public function getPackagistVendorName(): string
    {
        return 'cpt-treeds';
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../Config/package.sidebar.php', 'package.sidebar');
    }

    public function boot(Router $router): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'seat-ratting');

        if (! $this->app->routesAreCached()) {
            require __DIR__ . '/../routes/web.php';
        }
    }
}
