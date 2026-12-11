<?php
namespace CptTreeds\\SeATRatting;
use Illuminate\\Support\\ServiceProvider;
class RattingServiceProvider extends ServiceProvider {
    public function boot(): void {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'seat-ratting');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
