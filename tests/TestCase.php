<?php

namespace kheredia04\PetDiet\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use kheredia04\PetDiet\PetDietServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    /**
     * Define environment setup.
     *
     * @param \Illuminate\Foundation\Application $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
        // Load the package default configuration into the test environment
        $config = require __DIR__ . '/../src/Config/pet-diet.php';
        $app['config']->set('pet-diet', $config);
    }

    /**
     * Get package providers.
     *
     * @param \Illuminate\Foundation\Application $app
     * @return array
     */
    protected function getPackageProviders($app)
    {
        // Register our Service Provider inside the test environment
        return [
            PetDietServiceProvider::class,
        ];
    }
}