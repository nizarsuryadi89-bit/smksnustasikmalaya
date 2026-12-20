<?php

namespace App\Http\Resources;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Room
 */
class RoomResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'building_id' => $this->building_id,
            'building_code' => $this->whenLoaded('building', fn (): string => $this->building->code),
            'building_name' => $this->whenLoaded('building', fn (): string => $this->building->name),
            'code' => $this->code,
            'name' => $this->name,
            'floor' => $this->floor,
            'category' => $this->category,
            'department' => $this->department,
            'capacity' => $this->capacity,
            'area_sqm' => $this->area_sqm,
            'status' => $this->status,
            'description' => $this->description,
            'geometry' => $this->geometry,
            'facility_items_count' => $this->whenCounted('facilityItems'),
            'facility_items' => FacilityItemResource::collection($this->whenLoaded('facilityItems')),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
