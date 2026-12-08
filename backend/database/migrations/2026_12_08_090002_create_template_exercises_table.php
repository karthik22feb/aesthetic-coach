<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('template_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('workout_templates')->cascadeOnDelete();
            // Cascade, not restrict: removing a user deletes their custom
            // exercises and templates together, and a restrict here could
            // block that depending on the order MySQL cascades in.
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('order');
            $table->unsignedSmallInteger('target_sets');
            // A string so that ranges such as "8-12" fit.
            $table->string('target_reps', 20);
            $table->decimal('target_rpe', 3, 1)->nullable();
            $table->unsignedSmallInteger('rest_seconds');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_exercises');
    }
};
