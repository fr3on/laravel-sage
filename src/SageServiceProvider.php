<?php

namespace Fr3on\Sage;

use Fr3on\Sage\Commands\ClearCommand;
use Fr3on\Sage\Commands\ExportCommand;
use Fr3on\Sage\Commands\StatsCommand;
use Fr3on\Sage\Commands\WarmCommand;
use Fr3on\Sage\Drivers\CacheDriver;
use Fr3on\Sage\Drivers\DatabaseDriver;
use Fr3on\Sage\Drivers\RedisDriver;
use Fr3on\Sage\Pulse\SagePulseCard;
use Illuminate\Support\ServiceProvider;
use Laravel\Pulse\Pulse;
use Livewire\Livewire;

class SageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/sage.php', 'sage');

        $this->app->singleton(CacheDriver::class, function ($app) {
            if (config('sage.driver') === 'redis') {
                return new RedisDriver;
            }

            return new DatabaseDriver;
        });

        $this->commands([
            StatsCommand::class,
            ExportCommand::class,
            ClearCommand::class,
            WarmCommand::class,
        ]);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'sage');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/sage.php' => config_path('sage.php'),
            ], 'sage-config');

            $this->publishes([
                __DIR__.'/../database/migrations/' => database_path('migrations'),
            ], 'sage-migrations');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/sage'),
            ], 'sage-views');
        }

        // Register the Pulse card if the environment allows it
        if (config('sage.pulse') && class_exists(Pulse::class)) {
            Livewire::component('sage-pulse-card', SagePulseCard::class);
        }
    }
}
