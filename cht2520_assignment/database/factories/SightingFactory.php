<?php

namespace Database\Factories;

use App\Models\Sighting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Sighting>
 */
class SightingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Sighting>
     */
    protected $model = Sighting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'species' => $this->faker->randomElement([
                'Eurasian Blackbird',
                'European Robin',
                'House Sparrow',
                'Common Starling',
                'Great Tit',
                'Blue Tit',
                'Goldfinch',
                'Chaffinch',
                'Collared Dove'
            ]),
            'location' => $this->faker->city(),
            'sighting_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'notes' => $this->faker->boolean(50) ? $this->faker->sentence() : null,
        ];
    }
}