<?php

namespace kheredia04\PetDiet\Facades;

use Illuminate\Support\Facades\Facade;

class PetDiet extends Facade
{
    /**
     * Get the registered name of the component inside the service container.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'pet-diet';
    }
}