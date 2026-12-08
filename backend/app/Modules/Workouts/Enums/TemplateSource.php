<?php

namespace App\Modules\Workouts\Enums;

enum TemplateSource: string
{
    case User = 'user';
    case Ai = 'ai';
    case Preset = 'preset';
}
