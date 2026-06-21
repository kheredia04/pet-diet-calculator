<?php

namespace kheredia04\PetDiet\Entities;

use InvalidArgumentException;

class Animal
{
    /**
     * Animal constructor.
     *
     * @param Specie $specie The type of animal (dog or cat)
     * @param float $weightInKg The weight of the animal in kilograms
     * @param Condition $condition The physiological or life-stage condition
     * * @throws InvalidArgumentException If the provided weight is zero or negative
     */
    public function __construct(
        private Specie $specie,
        private float $weightInKg,
        private Condition $condition
    ) {
        if ($this->weightInKg <= 0) {
            throw new InvalidArgumentException('Animal weight must be a positive number greater than zero.');
        }
    }

    /**
     * Get the animal specie.
     */
    public function getSpecie(): Specie
    {
        return $this->specie;
    }

    /**
     * Get the animal weight in kilograms.
     */
    public function getWeightInKg(): float
    {
        return $this->weightInKg;
    }

    /**
     * Get the current physiological condition of the animal.
     */
    public function getCondition(): Condition
    {
        return $this->condition;
    }
}