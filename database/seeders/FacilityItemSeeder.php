<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\FacilityItem;
use App\Models\Room;
use App\Support\DefaultRoomInterior;
use Illuminate\Database\Seeder;

class FacilityItemSeeder extends Seeder
{
    /**
     * Seed default Sarana & interior items for all campus rooms and rooftop water tanks.
     */
    public function run(): void
    {
        $rooms = Room::query()->with('building')->orderBy('id')->get();

        foreach ($rooms as $room) {
            if ($room->facilityItems()->doesntExist()) {
                DefaultRoomInterior::seedRoom($room, false);
            }
        }

        $rooftopTanks = [
            [
                'building_code' => 'BLD-WEST',
                'code' => 'SRP-BLDWEST-TOREN',
                'name' => 'Toren Air Atap Dak Tangga (2x 1500L)',
                'notes' => 'Terpasang di atas atap dak cor tangga sudut barat laut (dekat R.23 Perpustakaan), melayani kebutuhan air bersih Jamban Putri, Lt. 2, dan Guru/TU.',
            ],
            [
                'building_code' => 'BLD-EAST',
                'code' => 'SRP-BLDEAST-TOREN',
                'name' => 'Toren Air Atap Dak Tangga (2x 1500L)',
                'notes' => 'Terpasang di atas atap dak cor tangga sudut timur laut (dekat R.26 Instruktur RPL), melayani kebutuhan air bersih Jamban Putra dan Sayap Timur.',
            ],
        ];

        foreach ($rooftopTanks as $tank) {
            $building = Building::query()->where('code', $tank['building_code'])->first();

            if ($building === null) {
                continue;
            }

            FacilityItem::query()->updateOrCreate(
                ['code' => $tank['code']],
                [
                    'building_id' => $building->id,
                    'room_id' => null,
                    'name' => $tank['name'],
                    'item_type' => 'water_tank',
                    'category' => 'penunjang',
                    'brand' => 'Penguin 1500L',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'acquisition_year' => 2024,
                    'render_in_3d' => true,
                    'placement' => [
                        'zone' => 'auto',
                        'offset_x' => 0,
                        'offset_z' => 0,
                        'rotation_y' => 0,
                    ],
                    'notes' => $tank['notes'],
                ],
            );
        }
    }
}
