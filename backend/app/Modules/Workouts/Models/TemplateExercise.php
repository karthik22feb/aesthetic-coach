<?php

namespace App\Modules\Workouts\Models;

use Database\Factories\TemplateExerciseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['template_id', 'exercise_id', 'order', 'target_sets', 'target_reps', 'target_rpe', 'rest_seconds'])]
class TemplateExercise extends Model
{
    /** @use HasFactory<TemplateExerciseFactory> */
    use HasFactory;

    public $timestamps = false;

    protected static function newFactory(): TemplateExerciseFactory
    {
        return TemplateExerciseFactory::new();
    }

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'target_sets' => 'integer',
            'target_rpe' => 'decimal:1',
            'rest_seconds' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<WorkoutTemplate, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(WorkoutTemplate::class, 'template_id');
    }

    /**
     * @return BelongsTo<Exercise, $this>
     */
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
