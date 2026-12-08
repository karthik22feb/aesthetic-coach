<?php

namespace App\Modules\Workouts\Enums;

enum ExerciseDifficulty: string
{
    case Beginner = 'beginner';
    case Intermediate = 'intermediate';
    case Advanced = 'advanced';
}
