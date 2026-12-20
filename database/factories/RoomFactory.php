<?php

namespace Database\Factories;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'building_id' => Building::factory(),
            'code' => 'R.'.fake()->unique()->numerify('##'),
            'name' => 'Ruang '.fake()->words(2, true),
            'floor' => fake()->numberBetween(1, 3),
            'category' => fake()->randomElement(['kelas', 'praktik', 'lab', 'kantor', 'layanan', 'fasilitas', 'aula']),
            'department' => fake()->randomElement(['TSM', 'TBSM', 'RPL', 'UMUM']),
            'capacity' => fake()->numberBetween(20, 40),
            'area_sqm' => fake()->randomFloat(2, 24, 96),
            'status' => 'aktif',
            'description' => fake()->sentence(),
            'geometry' => [
                'x' => 0,
                'z' => 0,
                'w' => 8,
                'd' => 6,
                'h' => 2.9,
            ],
        ];
    }
}
