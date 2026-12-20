<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateBuildingRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\BuildingResource;
use App\Http\Resources\RoomResource;
use App\Models\Building;
use App\Models\FacilityItem;
use App\Models\Room;
use App\Support\DefaultRoomInterior;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampusController extends Controller
{
    /**
     * Render the interactive 3D Digital Twin campus page.
     */
    public function index(): View
    {
        $summary = [
            'buildings_count' => Building::query()->whereIn('category', ['bangunan', 'layanan'])->count(),
            'rooms_count' => Room::query()->count(),
            'total_capacity' => (int) Room::query()->sum('capacity'),
            'facility_items_count' => FacilityItem::query()->count(),
            'facility_units_total' => (int) FacilityItem::query()->sum('quantity'),
        ];

        return view('campus3d', [
            'summary' => $summary,
        ]);
    }

    /**
     * Return full campus payload (buildings, rooms, facility items, and summary metrics).
     */
    public function campus(Request $request): JsonResponse
    {
        $floor = $request->integer('floor') ?: null;
        $search = trim((string) $request->query('search', ''));

        $buildings = Building::query()
            ->withCount(['rooms', 'facilityItems'])
            ->orderBy('id')
            ->get();

        $roomsQuery = Room::query()
            ->with(['building', 'facilityItems'])
            ->withCount('facilityItems')
            ->orderBy('floor')
            ->orderBy('code');

        if ($floor !== null && in_array($floor, [1, 2, 3], true)) {
            $roomsQuery->where('floor', $floor);
        }

        if ($search !== '') {
            $roomsQuery->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $rooms = $roomsQuery->get();

        $allRooms = Room::query()->get(['floor', 'capacity', 'category']);
        $allFacilityItems = FacilityItem::query()->get(['quantity', 'condition']);

        return response()->json([
            'school' => [
                'name' => 'SMKS NU Tasikmalaya',
                'npsn' => '20253319',
                'accreditation' => 'B (BAN-SM 2024)',
                'address' => 'Jl. Argasari No. 31, Kel. Argasari, Kec. Cihideung, Kota Tasikmalaya',
                'phone' => '0265 313275',
                'whatsapp' => '+62 822-1445-0808',
                'email' => 'smknu.tasikmalayakota@gmail.com',
                'website' => 'smknutasikmalaya.sch.id',
                'scale' => '1:150',
            ],
            'summary' => [
                'buildings_count' => $buildings->whereIn('category', ['bangunan', 'layanan'])->count(),
                'rooms_count' => $allRooms->count(),
                'total_capacity' => (int) $allRooms->sum('capacity'),
                'facility_items_count' => $allFacilityItems->count(),
                'facility_units_total' => (int) $allFacilityItems->sum('quantity'),
                'by_condition' => [
                    'baik' => (int) $allFacilityItems->where('condition', 'baik')->sum('quantity'),
                    'rusak_ringan' => (int) $allFacilityItems->where('condition', 'rusak_ringan')->sum('quantity'),
                    'rusak_berat' => (int) $allFacilityItems->where('condition', 'rusak_berat')->sum('quantity'),
                ],
                'by_floor' => [
                    '1' => $allRooms->where('floor', 1)->count(),
                    '2' => $allRooms->where('floor', 2)->count(),
                    '3' => $allRooms->where('floor', 3)->count(),
                ],
                'by_category' => $allRooms->groupBy('category')->map->count(),
            ],
            'buildings' => BuildingResource::collection($buildings)->resolve(),
            'rooms' => RoomResource::collection($rooms)->resolve(),
        ]);
    }

    /**
     * List rooms with optional filters.
     */
    public function rooms(Request $request): JsonResponse
    {
        $roomsQuery = Room::query()
            ->with(['building', 'facilityItems'])
            ->withCount('facilityItems')
            ->orderBy('floor')
            ->orderBy('code');

        if ($request->filled('floor')) {
            $roomsQuery->where('floor', $request->integer('floor'));
        }

        if ($request->filled('category')) {
            $roomsQuery->where('category', (string) $request->query('category'));
        }

        if ($request->filled('department')) {
            $roomsQuery->where('department', (string) $request->query('department'));
        }

        if ($request->filled('status')) {
            $roomsQuery->where('status', (string) $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $roomsQuery->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'data' => RoomResource::collection($roomsQuery->get())->resolve(),
        ]);
    }

    /**
     * Show details for a single room.
     */
    public function showRoom(Room $room): JsonResponse
    {
        $room->load(['building', 'facilityItems'])->loadCount('facilityItems');

        return response()->json([
            'data' => (new RoomResource($room))->resolve(),
        ]);
    }

    /**
     * Store a new room (Prasarana Ruang) with optional starter interior items.
     */
    public function storeRoom(StoreRoomRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $autoFurnish = $request->has('auto_furnish') ? $request->boolean('auto_furnish') : true;
        unset($validated['auto_furnish']);

        $building = Building::query()->findOrFail($validated['building_id']);

        if (empty($validated['geometry'])) {
            $validated['geometry'] = $this->defaultGeometryForBuilding($building);
        }

        $room = Room::query()->create($validated);

        if ($autoFurnish) {
            DefaultRoomInterior::seedRoom($room, false);
        }

        $room->load(['building', 'facilityItems'])->loadCount('facilityItems');

        return response()->json([
            'message' => 'Prasarana ruang baru berhasil ditambahkan.',
            'data' => (new RoomResource($room))->resolve(),
        ], 201);
    }

    /**
     * Update metadata for a single room and persist it to the database.
     */
    public function updateRoom(UpdateRoomRequest $request, Room $room): JsonResponse
    {
        $room->update($request->validated());
        $room->load(['building', 'facilityItems'])->loadCount('facilityItems');

        return response()->json([
            'message' => 'Data ruang berhasil diperbarui.',
            'data' => (new RoomResource($room))->resolve(),
        ]);
    }

    /**
     * Update metadata for a building/infrastructure asset.
     */
    public function updateBuilding(UpdateBuildingRequest $request, Building $building): JsonResponse
    {
        $building->update($request->validated());
        $building->loadCount(['rooms', 'facilityItems']);

        return response()->json([
            'message' => 'Data prasarana gedung berhasil diperbarui.',
            'data' => (new BuildingResource($building))->resolve(),
        ]);
    }

    /**
     * Compute a sensible default 3D room bounding box within the parent building.
     *
     * @return array{x: float, z: float, w: float, d: float, h: float}
     */
    private function defaultGeometryForBuilding(Building $building): array
    {
        $horizontal = in_array($building->wing, ['west', 'east'], true);

        return [
            'x' => (float) $building->position_x,
            'z' => (float) $building->position_z,
            'w' => $horizontal ? 8.0 : 8.0,
            'd' => $horizontal ? 7.2 : 6.0,
            'h' => 2.8,
        ];
    }
}
