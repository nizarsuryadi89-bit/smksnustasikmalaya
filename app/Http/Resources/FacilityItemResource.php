<?php

namespace App\Http\Resources;

use App\Models\FacilityItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin FacilityItem
 */
class FacilityItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'building_id' => $this->building_id,
            'building_code' => $this->whenLoaded('building', fn (): ?string => $this->building?->code),
            'building_name' => $this->whenLoaded('building', fn (): ?string => $this->building?->name),
            'room_id' => $this->room_id,
            'room_code' => $this->whenLoaded('room', fn (): ?string => $this->room?->code),
            'room_name' => $this->whenLoaded('room', fn (): ?string => $this->room?->name),
            'room_floor' => $this->whenLoaded('room', fn (): ?int => $this->room?->floor),
            'code' => $this->code,
            'name' => $this->name,
            'item_type' => $this->item_type,
            'category' => $this->category,
            'brand' => $this->brand,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'condition' => $this->condition,
            'acquisition_year' => $this->acquisition_year,
            'render_in_3d' => $this->render_in_3d,
            'placement' => $this->placement ?? [
                'zone' => 'auto',
                'offset_x' => 0,
                'offset_z' => 0,
                'rotation_y' => 0,
            ],
            'notes' => $this->notes,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
