<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sighting;

/**
 * Seed the sightings table with example data using the Sighting factory.
 */
class SightingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // generate 30 random bird sighting records for demonstration and pagination
        Sighting::factory()->count(30)->create();
    }
}