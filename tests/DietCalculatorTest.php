<?php

namespace kheredia04\PetDiet\Tests;

use kheredia04\PetDiet\Entities\Animal;
use kheredia04\PetDiet\Entities\Specie;
use kheredia04\PetDiet\Entities\Condition;
use kheredia04\PetDiet\Services\DietCalculator;
use InvalidArgumentException;

class DietCalculatorTest extends TestCase
{
    private DietCalculator $calculator;

    /**
     * Setup the test environment before each test method execution.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new DietCalculator();
    }

    /**
     * Test that RER formula works correctly.
     * Formula: 70 * (weight ^ 0.75)
     * For 10kg: 70 * (10 ^ 0.75) = 70 * 5.6234 = ~393.64 kcal
     */
    public function test_it_calculates_resting_energy_requirement_correctly(): void
    {
        $animal = new Animal(Specie::DOG, 10.0, Condition::NEUTERED_ADULT);
        
        $rer = $this->calculator->calculateRer($animal);
        
        // Assert the value matches with a delta precision allowance
        $this->assertEqualsWithDelta(393.64, $rer, 0.01);
    }

    /**
     * Test that MER formula applies the correct configuration factor.
     * For 10kg Neutered Dog: RER (~393.64) * Factor (1.6) = ~629.82 kcal
     */
    public function test_it_calculates_maintenance_energy_requirement_for_dogs(): void
    {
        $dog = new Animal(Specie::DOG, 10.0, Condition::NEUTERED_ADULT);
        
        $mer = $this->calculator->calculateMer($dog);
        
        $this->assertEqualsWithDelta(629.82, $mer, 0.01);
    }

    /**
     * Test that water intake calculation returns the expected volume.
     * For 10kg animal: 10 * 55ml = 550ml
     */
    public function test_it_calculates_suggested_water_intake(): void
    {
        $animal = new Animal(Specie::CAT, 10.0, Condition::NEUTERED_ADULT);
        
        $water = $this->calculator->calculateWaterIntake($animal);
        
        $this->assertEquals(550.0, $water);
    }

    /**
     * Test that creating an animal with an invalid weight throws an exception.
     */
    public function test_it_throws_exception_for_invalid_weight(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Animal weight must be a positive number greater than zero.');

        new Animal(Specie::DOG, -5.0, Condition::NEUTERED_ADULT);
    }


    /**
     * Test that activity recommendations match the expected guidelines for an active work dog.
     */
    public function test_it_returns_correct_activity_guidelines_for_active_dogs(): void
    {
        $dog = new Animal(Specie::DOG, 25.0, Condition::ACTIVE_WORK);
        
        $guidelines = $this->calculator->calculateActivityGuideline($dog);
        
        $this->assertEquals('90 - 120+', $guidelines['suggested_minutes_daily']);
        $this->assertEquals('High', $guidelines['activity_intensity']);
        $this->assertStringContainsString('rigorous structural exercise', $guidelines['description']);
    }
}