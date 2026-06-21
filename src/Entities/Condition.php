<?php

namespace kheredia04\PetDiet\Entities;

enum Condition: string
{
    case INTACT_ADULT = 'intact_adult';
    case NEUTERED_ADULT = 'neutered_adult';
    case SEDENTARY_PRONE_OBESE = 'sedentary_prone_obese';
    case WEIGHT_LOSS = 'weight_loss';
    case WEIGHT_GAIN = 'weight_gain';
    case ACTIVE_WORK = 'active_work';
    case PUPPY_YOUNG = 'puppy_young';
    case PUPPY_OLDER = 'puppy_older';
    case KITTEN = 'kitten';
}