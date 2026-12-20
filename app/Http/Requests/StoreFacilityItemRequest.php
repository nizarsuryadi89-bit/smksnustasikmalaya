<?php

namespace App\Http\Requests;

use App\Models\FacilityItem;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFacilityItemRequest extends FormRequest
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
        return [
            'room_id' => ['nullable', 'integer', 'exists:rooms,id', 'required_without:building_id'],
            'building_id' => ['nullable', 'integer', 'exists:buildings,id', 'required_without:room_id'],
            'code' => ['nullable', 'string', 'max:40', Rule::unique('facility_items', 'code')],
            'name' => ['required', 'string', 'max:140'],
            'item_type' => ['required', 'string', Rule::in(FacilityItem::ITEM_TYPES)],
            'category' => ['required', 'string', Rule::in(FacilityItem::CATEGORIES)],
            'brand' => ['nullable', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'unit' => ['sometimes', 'string', 'max:24'],
            'condition' => ['required', 'string', Rule::in(FacilityItem::CONDITIONS)],
            'acquisition_year' => ['nullable', 'integer', 'min:1990', 'max:2035'],
            'render_in_3d' => ['sometimes', 'boolean'],
            'placement' => ['nullable', 'array'],
            'placement.zone' => ['nullable', 'string', Rule::in(FacilityItem::ZONES)],
            'placement.offset_x' => ['nullable', 'numeric', 'min:-15', 'max:15'],
            'placement.offset_z' => ['nullable', 'numeric', 'min:-15', 'max:15'],
            'placement.rotation_y' => ['nullable', 'numeric', 'min:-360', 'max:360'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
