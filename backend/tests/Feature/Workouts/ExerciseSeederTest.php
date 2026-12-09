<?php

use App\Modules\Auth\Models\User;
use App\Modules\Workouts\Enums\Equipment;
use App\Modules\Workouts\Enums\ExerciseDifficulty;
use App\Modules\Workouts\Enums\MuscleGroup;
use App\Modules\Workouts\Models\Exercise;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ExerciseSeeder;
use Illuminate\Support\Str;

function curatedExercises(): array
{
    return require database_path('seeders/data/exercises.php');
}

test('the curated list is complete and uses only the fixed lists', function () {
    $rows = curatedExercises();
    $muscles = array_column(MuscleGroup::cases(), 'value');

    expect(count($rows))->toBeGreaterThanOrEqual(150);

    foreach ($rows as [$name, $primary, $secondary, $equipment, $difficulty, $instructions]) {
        expect(mb_strlen($name))->toBeBetween(2, 120)
            ->and(MuscleGroup::tryFrom($primary))->not->toBeNull("{$name}: primary muscle")
            ->and(array_diff($secondary, $muscles))->toBe([], "{$name}: secondary muscles")
            ->and($secondary)->not->toContain($primary)
            ->and(Equipment::tryFrom($equipment))->not->toBeNull("{$name}: equipment")
            ->and(ExerciseDifficulty::tryFrom($difficulty))->not->toBeNull("{$name}: difficulty")
            ->and(mb_strlen($instructions))->toBeBetween(1, 2000);
    }
});

test('no two curated exercises share a slug', function () {
    $slugs = array_map(fn (array $row) => Str::slug($row[0]), curatedExercises());

    expect(array_diff_assoc($slugs, array_unique($slugs)))->toBe([]);
});

test('every muscle group and equipment type has at least one exercise', function () {
    $rows = curatedExercises();

    expect(array_diff(array_column(MuscleGroup::cases(), 'value'), array_column($rows, 1)))->toBe([])
        ->and(array_diff(array_column(Equipment::cases(), 'value'), array_column($rows, 3)))->toBe([]);
});

test('seeding twice creates no duplicates', function () {
    $this->seed(ExerciseSeeder::class);
    $this->seed(ExerciseSeeder::class);

    expect(Exercise::count())->toBe(count(curatedExercises()))
        ->and(Exercise::where('is_custom', true)->count())->toBe(0);
});

test('a re-run corrects library text in place and keeps an added video', function () {
    $this->seed(ExerciseSeeder::class);

    $plank = Exercise::where('slug', 'plank')->firstOrFail();
    $original = $plank->instructions;
    $plank->update(['instructions' => 'Out of date', 'video_url' => 'https://example.com/plank.mp4']);

    $this->seed(ExerciseSeeder::class);

    expect($plank->fresh())
        ->instructions->toBe($original)
        ->video_url->toBe('https://example.com/plank.mp4');
});

test('a custom exercise is never overwritten', function () {
    $custom = Exercise::factory()->custom()->create(['name' => 'My Plank', 'slug' => 'plank']);

    $this->seed(ExerciseSeeder::class);

    expect($custom->fresh())
        ->name->toBe('My Plank')
        ->is_custom->toBeTrue()
        ->and(Exercise::count())->toBe(count(curatedExercises()));
});

test('the default seeder loads the library and creates no accounts', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Exercise::count())->toBe(count(curatedExercises()))
        ->and(User::count())->toBe(0);
});
