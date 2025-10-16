<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->city();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::random(4),
            'type' => $this->faker->randomElement(['airport', 'resort', 'marina', 'city']),
            'lat' => $this->faker->latitude(-10, -8),
            'lng' => $this->faker->longitude(118, 121),
            'area' => $this->faker->state(),
            'description' => $this->faker->paragraph(),
            'photos_json' => [],
        ];
    }
}
