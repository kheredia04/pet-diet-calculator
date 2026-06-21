<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Multiplication Factors for Dogs (Canines)
    |--------------------------------------------------------------------------
    |
    | The MER is calculated by multiplying the RER (70 * weight^0.75) by a factor
    | based on the animal’s life stage, activity level, or condition.
    |
    */
    'dogs' => [
        'intact_adult'         => 1.8, // Intact Adult
        'neutered_adult'       => 1.6, // Neutered Adult
        'sedentary_prone_obese'=> 1.4, // Sedentary or Prone to Obesity
        'weight_loss'          => 1.0, // On Weight Loss Plan
        'weight_gain'          => 1.4, // On Weight Gain Plan (Undernourished)
        'active_work'          => 2.0, // Working / Active Dog
        'puppy_young'          => 3.0, // Puppy (less than 4 months)
        'puppy_older'          => 2.0, // Puppy (more than 4 months)
    ],

    /*
    |--------------------------------------------------------------------------
    | Multiplication Factors for Cats (Felines)
    |--------------------------------------------------------------------------
    */
    'cats' => [
        'intact_adult'         => 1.4,
        'neutered_adult'       => 1.2,
        'sedentary_prone_obese'=> 1.0,
        'weight_loss'          => 0.8,
        'weight_gain'          => 1.4,
        'kitten'               => 2.5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Suggested Water Intake
    |--------------------------------------------------------------------------
    | Approximate amount of milliliters of water per kilogram of body weight.
    |
    */
    'water_ml_per_kg' => 55, // Standard average (50ml - 60ml)
];