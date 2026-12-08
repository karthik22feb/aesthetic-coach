<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Reference data only, so this is safe to run in production. Seeders that
     * create accounts must refuse to run there (docs/database-seeding.md).
     */
    public function run(): void
    {
        $this->call(ExerciseSeeder::class);
    }
}
