<?php

use App\Modules\Auth\Models\User;
use App\Modules\Workouts\Enums\ExerciseDifficulty;
use App\Modules\Workouts\Enums\TemplateSource;
use App\Modules\Workouts\Models\Exercise;
use App\Modules\Workouts\Models\TemplateExercise;
use App\Modules\Workouts\Models\WorkoutTemplate;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

/*
| Sprint 3, Task 1 -- exercises, workout_templates and template_exercises
| (docs/04-database-design.md section 3.2). Migrations and models only; the
| endpoints are Tasks 3 and 14.
*/

test('the three tables have exactly the documented columns', function (string $table, array $columns) {
    expect(Schema::getColumnListing($table))->toEqualCanonicalizing($columns);
})->with([
    ['exercises', ['id', 'name', 'slug', 'primary_muscle_group', 'secondary_muscle_groups', 'equipment', 'difficulty', 'instructions', 'video_url', 'is_custom', 'created_by_user_id']],
    ['workout_templates', ['id', 'user_id', 'name', 'goal', 'source', 'created_at']],
    ['template_exercises', ['id', 'template_id', 'exercise_id', 'order', 'target_sets', 'target_reps', 'target_rpe', 'rest_seconds']],
]);

test('exercises are indexed for unique slugs and full-text name search', function () {
    $indexes = collect(Schema::getIndexes('exercises'));

    expect($indexes->contains(fn (array $i) => $i['columns'] === ['slug'] && $i['unique']))->toBeTrue();
    expect($indexes->contains(fn (array $i) => $i['columns'] === ['name'] && $i['type'] === 'fulltext'))->toBeTrue();
});

test('a duplicate exercise slug is rejected', function () {
    Exercise::factory()->create(['slug' => 'back-squat']);

    Exercise::factory()->create(['slug' => 'back-squat']);
})->throws(QueryException::class);

test('an exercise created with only the required fields gets the empty defaults', function () {
    $exercise = Exercise::create([
        'name' => 'Back Squat',
        'slug' => 'back-squat',
        'primary_muscle_group' => 'quads',
        'equipment' => 'barbell',
        'difficulty' => ExerciseDifficulty::Intermediate,
    ])->fresh();

    expect($exercise->secondary_muscle_groups)->toBe([]);
    expect($exercise->instructions)->toBe('');
    expect($exercise->is_custom)->toBeFalse();
    expect($exercise->creator)->toBeNull();
    expect($exercise->difficulty)->toBe(ExerciseDifficulty::Intermediate);
});

test('a custom exercise belongs to the user who created it', function () {
    $user = User::factory()->create();

    $exercise = Exercise::factory()->custom($user)->create()->fresh();

    expect($exercise->is_custom)->toBeTrue();
    expect($exercise->creator->is($user))->toBeTrue();
});

test('a preset template has no owner', function () {
    $template = WorkoutTemplate::factory()->preset()->create()->fresh();

    expect($template->user)->toBeNull();
    expect($template->source)->toBe(TemplateSource::Preset);
    expect($template->created_at)->not->toBeNull();
});

test('template exercises come back in their set order with their casts', function () {
    $template = WorkoutTemplate::factory()->create();
    TemplateExercise::factory()->for($template, 'template')->create(['order' => 2]);
    TemplateExercise::factory()->for($template, 'template')->create([
        'order' => 1,
        'target_reps' => '5',
        'target_rpe' => 8.5,
    ]);

    $rows = $template->templateExercises()->get();

    expect($rows->pluck('order')->all())->toBe([1, 2]);
    expect($rows->first()->target_reps)->toBe('5');
    expect($rows->first()->target_rpe)->toBe('8.5');
    expect($rows->first()->exercise)->toBeInstanceOf(Exercise::class);
});

test('deleting a template removes its rows but keeps the exercises', function () {
    $row = TemplateExercise::factory()->create();

    $row->template->delete();

    expect(TemplateExercise::count())->toBe(0);
    expect(Exercise::count())->toBe(1);
});

test('force-deleting a user removes their templates and custom exercises, even when a template uses one', function () {
    $user = User::factory()->create();
    $custom = Exercise::factory()->custom($user)->create();
    $system = Exercise::factory()->create();
    $template = WorkoutTemplate::factory()->for($user)->create();
    TemplateExercise::factory()->for($template, 'template')->for($custom, 'exercise')->create();
    $preset = WorkoutTemplate::factory()->preset()->create();
    TemplateExercise::factory()->for($preset, 'template')->for($system, 'exercise')->create();

    $user->forceDelete();

    expect(Exercise::pluck('id')->all())->toBe([$system->id]);
    expect(WorkoutTemplate::pluck('id')->all())->toBe([$preset->id]);
    expect(TemplateExercise::count())->toBe(1);
});
