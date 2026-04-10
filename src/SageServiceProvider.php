<?php

namespace Fr3on\Sage;

use Illuminate\Support\ServiceProvider;

class SageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/sage.php', 'sage');

        $this->app->singleton(\Fr3on\Sage\Drivers\CacheDriver::class, function ($app) {
            if (config('sage.driver') === 'redis') {
                return new \Fr3on\Sage\Drivers\RedisDriver();
            }
            return new \Fr3on\Sage\Drivers\DatabaseDriver();
        });

        $this->commands([
            \Fr3on\Sage\Commands\StatsCommand::class,
            \Fr3on\Sage\Commands\ExportCommand::class,
            \Fr3on\Sage\Commands\ClearCommand::class,
            \Fr3on\Sage\Commands\WarmCommand::class,
        ]);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'sage');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/sage.php' => config_path('sage.php'),
            ], 'sage-config');

            $this->publishes([
                __DIR__.'/../database/migrations/' => database_path('migrations'),
            ], 'sage-migrations');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/sage'),
            ], 'sage-views');
        }

        // Register the Pulse card if the environment allows it
        if (config('sage.pulse') && class_exists(\Laravel\Pulse\Pulse::class)) {
            \Livewire\Livewire::component('sage-pulse-card', \Fr3on\Sage\Pulse\SagePulseCard::class);
        }
    }
}
