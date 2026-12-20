<?php

use App\Models\Building;
use App\Models\FacilityItem;
use App\Models\Room;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\FacilityItemSeeder;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds default interior facility items for all 32 rooms and exposes them via api campus', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class, FacilityItemSeeder::class]);

    $response = $this->getJson(route('api.campus'));

    $response->assertSuccessful()
        ->assertJsonPath('summary.rooms_count', 32)
        ->assertJsonStructure([
            'summary' => [
                'facility_items_count',
                'facility_units_total',
                'by_condition' => ['baik', 'rusak_ringan', 'rusak_berat'],
            ],
        ]);

    expect($response->json('summary.facility_items_count'))->toBeGreaterThanOrEqual(32);
    expect($response->json('summary.facility_units_total'))->toBeGreaterThan(0);

    $labkom = collect($response->json('rooms'))->firstWhere('code', 'R.14');
    expect($labkom)->not->toBeNull();
    expect($labkom['facility_items'])->toBeArray()->not->toBeEmpty();
});

it('filters facility items by room, category, condition, and search query', function (): void {
    $roomA = Room::factory()->create(['code' => 'R.10', 'floor' => 1]);
    $roomB = Room::factory()->create(['code' => 'R.14', 'floor' => 2]);

    FacilityItem::factory()->recycle($roomA)->create([
        'code' => 'SRP-R10-001',
        'name' => 'Meja Siswa Kayu',
        'category' => 'meubelair',
        'condition' => 'baik',
        'quantity' => 10,
    ]);
    FacilityItem::factory()->recycle($roomB)->damaged('rusak_berat')->create([
        'code' => 'SRP-R14-001',
        'name' => 'PC Workstation Core i5',
        'brand' => 'Lenovo',
        'category' => 'elektronik',
        'quantity' => 2,
    ]);

    $response = $this->getJson(route('api.facility-items.index', [
        'room_id' => $roomB->id,
        'category' => 'elektronik',
        'condition' => 'rusak_berat',
        'search' => 'Lenovo',
    ]));

    $response->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.code', 'SRP-R14-001')
        ->assertJsonPath('summary.units_total', 2)
        ->assertJsonPath('summary.by_condition.rusak_berat', 2);
});

it('creates, validates, updates, and deletes room facility items with auto code and synced building', function (): void {
    $building = Building::factory()->create(['code' => 'BLD-NORTH']);
    $room = Room::factory()->for($building)->create(['code' => 'R.14', 'floor' => 2]);

    $invalid = $this->postJson(route('api.facility-items.store'), [
        'name' => '',
        'item_type' => 'unknown_type',
        'category' => 'invalid_cat',
        'quantity' => 0,
        'condition' => 'hilang',
    ]);

    $invalid->assertUnprocessable()
        ->assertJsonValidationErrors(['room_id', 'building_id', 'name', 'item_type', 'category', 'quantity', 'condition']);

    $created = $this->postJson(route('api.facility-items.store'), [
        'room_id' => $room->id,
        'name' => 'Unit AC Daikin Labkom',
        'item_type' => 'ac_unit',
        'category' => 'elektronik',
        'brand' => 'Daikin',
        'quantity' => 2,
        'unit' => 'unit',
        'condition' => 'baik',
        'acquisition_year' => 2025,
        'render_in_3d' => true,
        'placement' => [
            'zone' => 'right',
            'offset_x' => 0,
            'offset_z' => 0.4,
            'rotation_y' => 0,
        ],
    ]);

    $created->assertCreated()
        ->assertJsonPath('data.building_id', $building->id)
        ->assertJsonPath('data.room_id', $room->id)
        ->assertJsonPath('data.code', 'SRP-R14-001')
        ->assertJsonPath('data.placement.zone', 'right')
        ->assertJsonPath('data.render_in_3d', true);

    $itemId = $created->json('data.id');

    $updated = $this->patchJson(route('api.facility-items.update', $itemId), [
        'quantity' => 3,
        'condition' => 'rusak_ringan',
        'render_in_3d' => false,
        'placement' => [
            'zone' => 'left',
            'offset_x' => 0.2,
            'offset_z' => -0.2,
            'rotation_y' => 90,
        ],
    ]);

    $updated->assertSuccessful()
        ->assertJsonPath('data.quantity', 3)
        ->assertJsonPath('data.condition', 'rusak_ringan')
        ->assertJsonPath('data.render_in_3d', false)
        ->assertJsonPath('data.placement.zone', 'left');

    $this->assertDatabaseHas('facility_items', [
        'id' => $itemId,
        'quantity' => 3,
        'condition' => 'rusak_ringan',
        'render_in_3d' => false,
    ]);

    $this->deleteJson(route('api.facility-items.destroy', $itemId))
        ->assertSuccessful()
        ->assertJsonPath('deleted_id', $itemId)
        ->assertJsonPath('room_id', $room->id);

    $this->assertDatabaseMissing('facility_items', ['id' => $itemId]);
});

it('applies default interior preset to an empty room', function (): void {
    $room = Room::factory()->create([
        'code' => 'R.24',
        'name' => 'Lab IPA',
        'category' => 'lab',
        'floor' => 3,
    ]);

    $response = $this->postJson(route('api.rooms.facility-preset', $room), [
        'replace' => true,
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('data.code', 'R.24');

    expect($response->json('data.facility_items'))->toBeArray()->not->toBeEmpty();
    expect(collect($response->json('data.facility_items'))->pluck('item_type')->all())
        ->toContain('lab_bench', 'glass_cabinet', 'whiteboard');
});

it('creates a new room with fallback geometry and starter interior and updates building metadata', function (): void {
    $building = Building::factory()->create([
        'code' => 'BLD-NORTH',
        'wing' => 'north',
        'category' => 'bangunan',
        'position_x' => 0,
        'position_z' => -16.5,
    ]);

    $roomResponse = $this->postJson(route('api.rooms.store'), [
        'building_id' => $building->id,
        'code' => 'R.29',
        'name' => 'Ruang Lab Jaringan',
        'floor' => 2,
        'category' => 'lab',
        'department' => 'RPL',
        'capacity' => 30,
        'area_sqm' => 64.5,
        'status' => 'aktif',
        'auto_furnish' => true,
    ]);

    $roomResponse->assertCreated()
        ->assertJsonPath('data.code', 'R.29')
        ->assertJsonPath('data.building_code', 'BLD-NORTH')
        ->assertJsonPath('data.geometry.x', 0)
        ->assertJsonPath('data.geometry.z', -16.5);

    expect($roomResponse->json('data.facility_items'))->toBeArray()->not->toBeEmpty();

    $buildingResponse = $this->patchJson(route('api.buildings.update', $building), [
        'name' => 'Gedung Utama Renovasi',
        'status' => 'perbaikan',
        'floors_count' => 2,
    ]);

    $buildingResponse->assertSuccessful()
        ->assertJsonPath('data.name', 'Gedung Utama Renovasi')
        ->assertJsonPath('data.status', 'perbaikan');

    $this->assertDatabaseHas('buildings', [
        'id' => $building->id,
        'name' => 'Gedung Utama Renovasi',
        'status' => 'perbaikan',
    ]);
});

it('seeds and accepts building-level water_tank toren air items', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class, FacilityItemSeeder::class]);

    $seeded = $this->getJson(route('api.facility-items.index', ['item_type' => 'water_tank']));
    $seeded->assertSuccessful()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('summary.units_total', 4);

    $west = Building::query()->where('code', 'BLD-WEST')->firstOrFail();

    $created = $this->postJson(route('api.facility-items.store'), [
        'building_id' => $west->id,
        'room_id' => null,
        'name' => 'Toren Air Cadangan 1000L',
        'item_type' => 'water_tank',
        'category' => 'penunjang',
        'quantity' => 1,
        'unit' => 'unit',
        'condition' => 'baik',
    ]);

    $created->assertCreated()
        ->assertJsonPath('data.item_type', 'water_tank')
        ->assertJsonPath('data.building_id', $west->id)
        ->assertJsonPath('data.room_id', null);
});
