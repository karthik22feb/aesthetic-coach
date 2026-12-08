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
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 160)->unique();
            $table->string('primary_muscle_group', 60);
            $table->json('secondary_muscle_groups');
            $table->string('equipment', 60);
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced']);
            $table->text('instructions');
            $table->string('video_url')->nullable();
            $table->boolean('is_custom')->default(false);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->cascadeOnDelete();

            $table->fullText('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
