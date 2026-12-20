<?php

namespace Database\Factories;

use App\Models\Building;
use App\Models\FacilityItem;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacilityItem>
 */
class FacilityItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'building_id' => function (array $attributes): ?int {
                if (empty($attributes['room_id'])) {
                    return null;
                }

                return Room::query()->find($attributes['room_id'])?->building_id;
            },
            'code' => 'SRP-TST-'.fake()->unique()->numerify('####'),
            'name' => 'Sarana '.fake()->words(2, true),
            'item_type' => fake()->randomElement(['student_desk', 'pc_workstation', 'office_desk', 'filing_cabinet', 'ac_unit', 'apar']),
            'category' => fake()->randomElement(FacilityItem::CATEGORIES),
            'brand' => fake()->randomElement(['Chitose', 'Olympic', 'Lenovo', 'Daikin', 'Yamato', null]),
            'quantity' => fake()->numberBetween(1, 12),
            'unit' => 'unit',
            'condition' => 'baik',
            'acquisition_year' => fake()->numberBetween(2020, 2026),
            'render_in_3d' => true,
            'placement' => [
                'zone' => 'auto',
                'offset_x' => 0,
                'offset_z' => 0,
                'rotation_y' => 0,
            ],
            'notes' => null,
        ];
    }

    /**
     * Mark the facility item as damaged.
     */
    public function damaged(string $level = 'rusak_ringan'): static
    {
        return $this->state(fn (): array => [
            'condition' => $level,
        ]);
    }

    /**
     * Attach the facility item directly to a building (without a room).
     */
    public function forBuilding(Building $building): static
    {
        return $this->state(fn (): array => [
            'building_id' => $building->id,
            'room_id' => null,
        ]);
    }
}
