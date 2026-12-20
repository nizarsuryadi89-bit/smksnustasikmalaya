<?php

use App\Models\Building;
use App\Models\Room;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the 3D digital twin campus page with summary metrics', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class]);

    $response = $this->get(route('campus.index'));

    $response->assertSuccessful()
        ->assertSee('SMKS NU TASIKMALAYA')
        ->assertSee('Inspeksi Gerbang');
});

it('returns campus buildings, rooms, and summary from the api', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class]);

    $response = $this->getJson(route('api.campus'));

    $response->assertSuccessful()
        ->assertJsonStructure([
            'school' => ['name', 'address', 'scale'],
            'summary' => ['buildings_count', 'rooms_count', 'total_capacity', 'by_floor', 'by_category'],
            'buildings',
            'rooms',
        ])
        ->assertJsonPath('summary.rooms_count', 32)
        ->assertJsonPath('summary.by_floor.3', 6);
});

it('filters rooms by floor, category, and search query', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class]);

    $floorThree = $this->getJson(route('api.rooms.index', ['floor' => 3]));
    $floorThree->assertSuccessful()
        ->assertJsonCount(6, 'data');

    $labkom = $this->getJson(route('api.rooms.index', ['search' => 'Labkom']));
    $labkom->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.code', 'R.14');

    $satpam = $this->getJson(route('api.rooms.index', ['search' => 'Satpam']));
    $satpam->assertSuccessful()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.code', 'R.04')
        ->assertJsonPath('data.0.building_code', 'BLD-FRONT-E')
        ->assertJsonPath('data.0.floor', 1);

    $tbsm = $this->getJson(route('api.rooms.index', ['search' => 'TBSM']));
    $tbsm->assertSuccessful()
        ->assertJsonCount(2, 'data');

    $labs = $this->getJson(route('api.rooms.index', ['category' => 'lab']));
    $labs->assertSuccessful()
        ->assertJsonCount(3, 'data');
});

it('shows and updates room metadata with validation', function (): void {
    $building = Building::factory()->create(['code' => 'BLD-TEST']);
    $room = Room::factory()->create([
        'building_id' => $building->id,
        'code' => 'R.99',
        'name' => 'Ruang Lama',
        'floor' => 2,
        'category' => 'kelas',
        'capacity' => 30,
        'status' => 'aktif',
    ]);

    $this->getJson(route('api.rooms.show', $room))
        ->assertSuccessful()
        ->assertJsonPath('data.code', 'R.99')
        ->assertJsonPath('data.building_code', 'BLD-TEST');

    $this->patchJson(route('api.rooms.update', $room), [
        'name' => 'Ruang Baru',
        'category' => 'lab',
        'capacity' => 36,
        'status' => 'perbaikan',
    ])->assertSuccessful()
        ->assertJsonPath('data.name', 'Ruang Baru')
        ->assertJsonPath('data.category', 'lab')
        ->assertJsonPath('data.capacity', 36)
        ->assertJsonPath('data.status', 'perbaikan');

    $this->assertDatabaseHas('rooms', [
        'id' => $room->id,
        'name' => 'Ruang Baru',
        'category' => 'lab',
        'capacity' => 36,
        'status' => 'perbaikan',
    ]);

    $this->patchJson(route('api.rooms.update', $room), [
        'category' => 'invalid-category',
        'capacity' => -5,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['category', 'capacity']);
});
