<?php

namespace Database\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Workouts\Enums\ExerciseDifficulty;
use App\Modules\Workouts\Models\Exercise;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    protected $model = Exercise::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 1_000_000),
            'primary_muscle_group' => 'quads',
            'secondary_muscle_groups' => ['glutes'],
            'equipment' => 'barbell',
            'difficulty' => fake()->randomElement(ExerciseDifficulty::cases()),
            'instructions' => fake()->sentence(),
            'video_url' => null,
            'is_custom' => false,
            'created_by_user_id' => null,
        ];
    }

    public function custom(?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'is_custom' => true,
            'created_by_user_id' => $user?->id ?? User::factory(),
        ]);
    }
}
