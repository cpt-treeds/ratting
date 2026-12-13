<?php
/**
 * @version 0.2.1
 */

namespace CptTreeds\SeATRatting;

use Illuminate\Routing\Router;
use Seat\Services\AbstractSeatPlugin;

class RattingServiceProvider extends AbstractSeatPlugin
{
    public function getName(): string
    {
        return 'Ratting Tracker';
    }

    public function getPackageRepositoryUrl(): string
    {
        return 'https://github.com/cpt-treeds/ratting';
    }

    public function getPackagistPackageName(): string
    {
        return 'seat-ratting-tracker';
    }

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
