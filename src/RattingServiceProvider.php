<?php
/**
 * @version 0.3.0
 */

namespace CptTreeds\SeATRatting;

use CptTreeds\SeATRatting\Commands\SyncWalletJournal;
use CptTreeds\SeATRatting\Commands\GenerateCombatLogToken;
use Illuminate\Console\Scheduling\Schedule;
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
        $this->mergeConfigFrom(__DIR__ . '/Config/package.sidebar.php', 'package.sidebar');
    }

    public function boot(Router $router): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'seat-ratting');

        if (! $this->app->routesAreCached()) {
            require __DIR__ . '/../routes/web.php';
        }

        if ($this->app->runningInConsole()) {
            $this->commands([SyncWalletJournal::class, GenerateCombatLogToken::class]);

            $this->app->booted(function () {
                $this->app->make(Schedule::class)
                    ->command('ratting:sync-wallet-journal')
                    ->everyFiveMinutes()
                    ->withoutOverlapping();
            });
        }
    }
}
