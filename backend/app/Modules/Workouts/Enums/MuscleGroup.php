<?php

namespace App\Modules\Workouts\Enums;

/**
 * The fixed muscle-group list for exercises. Adding a value is safe; renaming
 * or removing one needs a data migration.
 */
enum MuscleGroup: string
{
    case Chest = 'chest';
    case Back = 'back';
    case Shoulders = 'shoulders';
    case Biceps = 'biceps';
    case Triceps = 'triceps';
    case Forearms = 'forearms';
    case Core = 'core';
    case Quads = 'quads';
    case Hamstrings = 'hamstrings';
    case Glutes = 'glutes';
    case Calves = 'calves';
    case FullBody = 'full_body';
}
