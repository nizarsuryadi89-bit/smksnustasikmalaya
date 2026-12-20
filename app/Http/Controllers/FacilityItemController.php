<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFacilityItemRequest;
use App\Http\Requests\UpdateFacilityItemRequest;
use App\Http\Resources\FacilityItemResource;
use App\Http\Resources\RoomResource;
use App\Models\Building;
use App\Models\FacilityItem;
use App\Models\Room;
use App\Support\DefaultRoomInterior;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacilityItemController extends Controller
{
    /**
     * List facility items with optional filters and summary aggregates.
     */
    public function index(Request $request): JsonResponse
    {
        $query = FacilityItem::query()
            ->with(['room', 'building'])
            ->orderBy('room_id')
            ->orderBy('id');

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        if ($request->filled('building_id')) {
            $query->where('building_id', $request->integer('building_id'));
        }

        if ($request->filled('category')) {
            $query->where('category', (string) $request->query('category'));
        }

        if ($request->filled('condition')) {
            $query->where('condition', (string) $request->query('condition'));
        }

        if ($request->filled('item_type')) {
            $query->where('item_type', (string) $request->query('item_type'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('item_type', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $items = $query->get();

        return response()->json([
            'data' => FacilityItemResource::collection($items)->resolve(),
            'summary' => [
                'items_count' => $items->count(),
                'units_total' => (int) $items->sum('quantity'),
                'by_condition' => [
                    'baik' => (int) $items->where('condition', 'baik')->sum('quantity'),
                    'rusak_ringan' => (int) $items->where('condition', 'rusak_ringan')->sum('quantity'),
                    'rusak_berat' => (int) $items->where('condition', 'rusak_berat')->sum('quantity'),
                ],
                'by_category' => $items->groupBy('category')->map(fn ($group): int => (int) $group->sum('quantity')),
            ],
        ]);
    }

    /**
     * Store a new facility/interior item and sync it to its room/building.
     */
    public function store(StoreFacilityItemRequest $request): JsonResponse
    {
        $data = $request->validated();

        $room = ! empty($data['room_id'])
            ? Room::query()->find($data['room_id'])
            : null;

        if ($room !== null) {
            $data['building_id'] = $room->building_id;
        }

        $building = ! empty($data['building_id'])
            ? Building::query()->find($data['building_id'])
            : null;

        if (empty($data['code'])) {
            $data['code'] = FacilityItem::generateCode($room, $building);
        }

        $data['unit'] = $data['unit'] ?? 'unit';
        $data['render_in_3d'] = array_key_exists('render_in_3d', $data) ? (bool) $data['render_in_3d'] : true;
        $data['placement'] = $this->normalizePlacement($data['placement'] ?? null);

        $item = FacilityItem::query()->create($data);
        $item->load(['room', 'building']);

        return response()->json([
            'message' => 'Data sarana & interior berhasil ditambahkan.',
            'data' => (new FacilityItemResource($item))->resolve(),
        ], 201);
    }

    /**
     * Update an existing facility/interior item.
     */
    public function update(UpdateFacilityItemRequest $request, FacilityItem $facilityItem): JsonResponse
    {
        $data = $request->validated();

        if (array_key_exists('room_id', $data)) {
            if ($data['room_id'] !== null) {
                $room = Room::query()->find($data['room_id']);
                $data['building_id'] = $room?->building_id;
            }
        }

        if (array_key_exists('placement', $data)) {
            $data['placement'] = $this->normalizePlacement($data['placement']);
        }

        $facilityItem->update($data);
        $facilityItem->load(['room', 'building']);

        return response()->json([
            'message' => 'Data sarana & interior berhasil diperbarui.',
            'data' => (new FacilityItemResource($facilityItem))->resolve(),
        ]);
    }

    /**
     * Delete a facility/interior item.
     */
    public function destroy(FacilityItem $facilityItem): JsonResponse
    {
        $deletedId = $facilityItem->id;
        $roomId = $facilityItem->room_id;

        $facilityItem->delete();

        return response()->json([
            'message' => 'Data sarana & interior berhasil dihapus.',
            'deleted_id' => $deletedId,
            'room_id' => $roomId,
        ]);
    }

    /**
     * Apply the default interior preset matching the room's category and function.
     */
    public function applyRoomPreset(Request $request, Room $room): JsonResponse
    {
        $replace = $request->has('replace') ? $request->boolean('replace') : true;

        DefaultRoomInterior::seedRoom($room, replace: $replace);

        $room->load(['building', 'facilityItems'])->loadCount('facilityItems');

        return response()->json([
            'message' => 'Isi interior default ruang berhasil diterapkan.',
            'data' => (new RoomResource($room))->resolve(),
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $placement
     * @return array{zone: string, offset_x: float, offset_z: float, rotation_y: float}
     */
    private function normalizePlacement(?array $placement): array
    {
        return [
            'zone' => (string) ($placement['zone'] ?? 'auto'),
            'offset_x' => (float) ($placement['offset_x'] ?? 0),
            'offset_z' => (float) ($placement['offset_z'] ?? 0),
            'rotation_y' => (float) ($placement['rotation_y'] ?? 0),
        ];
    }
}
