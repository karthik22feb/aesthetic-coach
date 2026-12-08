<?php

namespace Database\Factories;

use App\Modules\Workouts\Models\Exercise;
use App\Modules\Workouts\Models\TemplateExercise;
use App\Modules\Workouts\Models\WorkoutTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TemplateExercise>
 */
class TemplateExerciseFactory extends Factory
{
    protected $model = TemplateExercise::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'template_id' => WorkoutTemplate::factory(),
            'exercise_id' => Exercise::factory(),
            'order' => 1,
            'target_sets' => 3,
            'target_reps' => '8-12',
            'target_rpe' => null,
            'rest_seconds' => 90,
        ];
    }
}
