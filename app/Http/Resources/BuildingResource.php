<?php

namespace App\Http\Resources;

use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Building
 */
class BuildingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'category' => $this->category,
            'wing' => $this->wing,
            'floors_count' => $this->floors_count,
            'description' => $this->description,
            'position' => [
                'x' => $this->position_x,
                'y' => $this->position_y,
                'z' => $this->position_z,
            ],
            'size' => [
                'w' => $this->size_w,
                'h' => $this->size_h,
                'd' => $this->size_d,
            ],
            'status' => $this->status,
            'meta' => $this->meta,
            'rooms_count' => $this->whenCounted('rooms'),
            'facility_items_count' => $this->whenCounted('facilityItems'),
            'rooms' => RoomResource::collection($this->whenLoaded('rooms')),
        ];
    }
}
