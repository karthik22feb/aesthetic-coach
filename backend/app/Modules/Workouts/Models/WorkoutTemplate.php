<?php

namespace App\Modules\Workouts\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Workouts\Enums\TemplateSource;
use Database\Factories\WorkoutTemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name', 'goal', 'source'])]
class WorkoutTemplate extends Model
{
    /** @use HasFactory<WorkoutTemplateFactory> */
    use HasFactory;

    const UPDATED_AT = null;

    protected static function newFactory(): WorkoutTemplateFactory
    {
        return WorkoutTemplateFactory::new();
    }

    protected function casts(): array
    {
        return [
            'source' => TemplateSource::class,
            'created_at' => 'datetime',
        ];
    }

    /**
     * Null for system/preset templates.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<TemplateExercise, $this>
     */
    public function templateExercises(): HasMany
    {
        return $this->hasMany(TemplateExercise::class, 'template_id')->orderBy('order');
    }
}
