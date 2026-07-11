<?php

namespace Edram\LaravelInteractions;

use Illuminate\Support\ServiceProvider;

class LaravelInteractionsServiceProvider extends ServiceProvider
{
    protected string $package = 'laravel-interactions';

    public function register(): void
    {
        $this->mergeConfigFrom($this->packagePath('config/laravel-interactions.php'), $this->package);
    }

    public function boot(): void
    {
        $this->registerPublishing();
        $this->registerMigrations();
    }

    protected function registerPublishing(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            $this->packagePath('config/laravel-interactions.php') => config_path("{$this->package}.php"),
        ], "{$this->package}-config");

        $this->publishes([
            $this->packagePath('database/migrations') => database_path('migrations'),
        ], "{$this->package}-migrations");
    }

    protected function registerMigrations(): void
    {
        if (is_dir($migrations = $this->packagePath('database/migrations'))) {
            $this->loadMigrationsFrom($migrations);
        }
    }

    protected function packagePath(string $path = ''): string
    {
        return dirname(__DIR__).($path === '' ? '' : DIRECTORY_SEPARATOR.$path);
    }
}
