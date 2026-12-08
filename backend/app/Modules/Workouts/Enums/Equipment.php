<?php

namespace App\Modules\Workouts\Enums;

/**
 * The fixed equipment list for exercises. Adding a value is safe; renaming or
 * removing one needs a data migration.
 */
enum Equipment: string
{
    case Bodyweight = 'bodyweight';
    case Dumbbell = 'dumbbell';
    case Barbell = 'barbell';
    case Kettlebell = 'kettlebell';
    case Cable = 'cable';
    case Machine = 'machine';
    case ResistanceBand = 'resistance_band';
    case Other = 'other';
}
