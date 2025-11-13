<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Run the database seeders.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SightingSeeder::class,
        ]);
    }
}