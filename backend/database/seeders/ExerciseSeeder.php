<?php

namespace Database\Seeders;

use App\Modules\Workouts\Models\Exercise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Reference data, safe to run in every environment and to run again: rows are
 * matched on slug and updated in place, never truncated (docs/database-seeding.md).
 */
class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require __DIR__.'/data/exercises.php' as [$name, $primary, $secondary, $equipment, $difficulty, $instructions]) {
            $exercise = Exercise::firstOrNew(['slug' => Str::slug($name)]);

            // A user's own exercise is never overwritten by the library.
            if ($exercise->exists && $exercise->is_custom) {
                $this->command?->warn("Skipped \"{$name}\": a custom exercise already uses its slug.");

                continue;
            }

            // video_url is left out so a link added later survives a re-run.
            $exercise->fill([
                'name' => $name,
                'primary_muscle_group' => $primary,
                'secondary_muscle_groups' => $secondary,
                'equipment' => $equipment,
                'difficulty' => $difficulty,
                'instructions' => $instructions,
            ])->save();
        }
    }
}
