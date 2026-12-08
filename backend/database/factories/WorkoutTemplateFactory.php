<?php

namespace Database\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Workouts\Enums\TemplateSource;
use App\Modules\Workouts\Models\WorkoutTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutTemplate>
 */
class WorkoutTemplateFactory extends Factory
{
    protected $model = WorkoutTemplate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(3, true),
            'goal' => null,
            'source' => TemplateSource::User,
        ];
    }

    public function preset(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'source' => TemplateSource::Preset,
        ]);
    }
}
