<?php

namespace App\Modules\Workouts\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Workouts\Enums\ExerciseDifficulty;
use Database\Factories\ExerciseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name', 'slug', 'primary_muscle_group', 'secondary_muscle_groups', 'equipment',
    'difficulty', 'instructions', 'video_url', 'is_custom', 'created_by_user_id',
])]
class Exercise extends Model
{
    /** @use HasFactory<ExerciseFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * MySQL allows no plain default on JSON or TEXT columns, so the empty
     * values live here (instructions are optional for custom exercises).
     */
    protected $attributes = [
        'secondary_muscle_groups' => '[]',
        'instructions' => '',
        'is_custom' => false,
    ];

    protected static function newFactory(): ExerciseFactory
    {
        return ExerciseFactory::new();
    }

    protected function casts(): array
    {
        return [
            'secondary_muscle_groups' => 'array',
            'difficulty' => ExerciseDifficulty::class,
            'is_custom' => 'boolean',
        ];
    }

    /**
     * Only set for custom exercises.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
