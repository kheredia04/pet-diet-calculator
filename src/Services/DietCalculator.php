<?php

namespace kheredia04\PetDiet\Services;

use kheredia04\PetDiet\Entities\Animal;
use kheredia04\PetDiet\Entities\Specie;
use kheredia04\PetDiet\Entities\Condition;
use InvalidArgumentException;

class DietCalculator
{
    /**
     * Calculate the Resting Energy Requirement (RER).
     * Formula: 70 * (weight_in_kg ^ 0.75)
     */
    public function calculateRer(Animal $animal): float
    {
        return 70 * pow($animal->getWeightInKg(), 0.75);
    }

    /**
     * Calculate the Maintenance Energy Requirement (MER) based on WSAVA factors.
     * Formula: RER * multiplier_factor
     * * @throws InvalidArgumentException If the condition is not configured for the specific specie
     */
    public function calculateMer(Animal $animal): float
    {
        $rer = $this->calculateRer($animal);

        $specieKey = $animal->getSpecie()->value;
        $conditionKey = $animal->getCondition()->value;

        // Retrieve the multiplier factor from the configuration file
        $factor = config("pet-diet.{$specieKey}.{$conditionKey}");

        if (is_null($factor)) {
            throw new InvalidArgumentException(
                "The condition '{$conditionKey}' is not valid or configured for specie '{$specieKey}'."
            );
        }

        return $rer * $factor;
    }

    /**
     * Calculate the suggested daily water intake in milliliters.
     * Formula: weight_in_kg * water_ml_per_kg_factor
     */
    public function calculateWaterIntake(Animal $animal): float
    {
        $waterFactor = config('pet-diet.water_ml_per_kg', 55);

        return $animal->getWeightInKg() * $waterFactor;
    }

    /**
     * Get tailored physical activity recommendations based on species and condition.
     *
     * @param Animal $animal
     * @return array{suggested_minutes_daily: string, activity_intensity: string, description: string}
     */
    public function calculateActivityGuideline(Animal $animal): array
    {
        $specie = $animal->getSpecie();
        $condition = $animal->getCondition();

        if ($specie === Specie::DOG) {
            return match ($condition) {
                Condition::ACTIVE_WORK => [
                    'suggested_minutes_daily' => '90 - 120+',
                    'activity_intensity'      => 'High',
                    'description'             => 'Requires rigorous structural exercise such as running, agility training, or working drills.',
                ],
                Condition::SEDENTARY_PRONE_OBESE, Condition::WEIGHT_LOSS => [
                    'suggested_minutes_daily' => '20 - 30',
                    'activity_intensity'      => 'Low-Impact',
                    'description'             => 'Controlled, steady leash walks split into two daily sessions to protect joints while burning calories.',
                ],
                Condition::PUPPY_YOUNG, Condition::PUPPY_OLDER => [
                    'suggested_minutes_daily' => '15 - 45',
                    'activity_intensity'      => 'Light / Fragmented',
                    'description'             => 'Short exploratory play sessions. Avoid heavy running or jumping to protect developing growth plates.',
                ],
                default => [
                    'suggested_minutes_daily' => '30 - 60',
                    'activity_intensity'      => 'Moderate',
                    'description'             => 'Standard daily maintenance exercise, including brisk walks, off-leash exploring, and interactive fetch.',
                ],
            };
        }

        // Default guidelines for Cats (Felinos)
        return match ($condition) {
            Condition::KITTEN, Condition::INTACT_ADULT => [
                'suggested_minutes_daily' => '20 - 30',
                'activity_intensity'      => 'Active Play',
                'description'             => 'High-energy burst activities utilizing feather wands, laser chasers, and vertical climbing elements.',
            ],
            Condition::SEDENTARY_PRONE_OBESE, Condition::WEIGHT_LOSS => [
                'suggested_minutes_daily' => '10 - 15',
                'activity_intensity'      => 'Low-Impact / Frequent',
                'description'             => 'Short 3-5 minute sessions spread throughout the day using puzzle feeders and predatory simulation games.',
            ],
            default => [
                'suggested_minutes_daily' => '15 - 20',
                'activity_intensity'      => 'Moderate Play',
                'description'             => 'Interactive daily play to stimulate predatory instincts and prevent physical stagnation.',
            ],
        };
    }
}
