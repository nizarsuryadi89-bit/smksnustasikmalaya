<?php

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Building>
 */
class BuildingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'BLD-'.fake()->unique()->numerify('###'),
            'name' => 'Gedung '.fake()->word(),
            'category' => fake()->randomElement(['bangunan', 'akses', 'infrastruktur', 'area_terbuka']),
            'wing' => fake()->randomElement(['north', 'west', 'east', 'south', 'site']),
            'floors_count' => fake()->numberBetween(1, 3),
            'description' => fake()->sentence(),
            'position_x' => 0,
            'position_y' => 0,
            'position_z' => 0,
            'size_w' => 10,
            'size_h' => 3.4,
            'size_d' => 10,
            'status' => 'aktif',
            'meta' => ['roof' => 'hipped'],
        ];
    }
}
