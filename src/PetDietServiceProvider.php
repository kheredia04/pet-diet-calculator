<?php

namespace kheredia04\PetDiet;

use Illuminate\Support\ServiceProvider;
use kheredia04\PetDiet\Services\DietCalculator;

class PetDietServiceProvider extends ServiceProvider
{
    /**
     * Register application services in the container.
     */
    public function register()
    {
        // Merge package configuration with application configuration
        $this->mergeConfigFrom(
            __DIR__ . '/Config/pet-diet.php',
            'pet-diet'
        );

        // Register the main service as a singleton in the service container
        $this->app->singleton('pet-diet', function ($app) {
            return new DietCalculator();
        });
    }

    /**
     * Execute services on application boot.
     */
    public function boot()
    {
        // Allow publishing the configuration file via artisan console
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/Config/pet-diet.php' => config_path('pet-diet.php'),
            ], 'pet-diet-config');
        }
    }
}
