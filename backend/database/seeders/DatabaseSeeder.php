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
     * Relançable : chaque seeder met à jour les données existantes au lieu de les dupliquer.
     */
    public function run(): void
    {
        $this->call([
            CompetenceSeeder::class,
            UserSeeder::class,
            DocumentSeeder::class,
            BriefSeeder::class,
        ]);
    }
}
