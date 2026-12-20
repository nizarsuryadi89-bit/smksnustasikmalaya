<?php

namespace App\Http\Requests;

use App\Models\FacilityItem;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacilityItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $item = $this->route('facilityItem');

        return [
            'room_id' => ['sometimes', 'nullable', 'integer', 'exists:rooms,id'],
            'building_id' => ['sometimes', 'nullable', 'integer', 'exists:buildings,id'],
            'code' => ['sometimes', 'string', 'max:40', Rule::unique('facility_items', 'code')->ignore($item)],
            'name' => ['sometimes', 'string', 'max:140'],
            'item_type' => ['sometimes', 'string', Rule::in(FacilityItem::ITEM_TYPES)],
            'category' => ['sometimes', 'string', Rule::in(FacilityItem::CATEGORIES)],
            'brand' => ['sometimes', 'nullable', 'string', 'max:80'],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:500'],
            'unit' => ['sometimes', 'string', 'max:24'],
            'condition' => ['sometimes', 'string', Rule::in(FacilityItem::CONDITIONS)],
            'acquisition_year' => ['sometimes', 'nullable', 'integer', 'min:1990', 'max:2035'],
            'render_in_3d' => ['sometimes', 'boolean'],
            'placement' => ['sometimes', 'nullable', 'array'],
            'placement.zone' => ['nullable', 'string', Rule::in(FacilityItem::ZONES)],
            'placement.offset_x' => ['nullable', 'numeric', 'min:-15', 'max:15'],
            'placement.offset_z' => ['nullable', 'numeric', 'min:-15', 'max:15'],
            'placement.rotation_y' => ['nullable', 'numeric', 'min:-360', 'max:360'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
