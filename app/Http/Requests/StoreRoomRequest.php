<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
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
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'code' => ['required', 'string', 'max:24', Rule::unique('rooms', 'code')],
            'name' => ['required', 'string', 'max:120'],
            'floor' => ['required', 'integer', 'min:1', 'max:3'],
            'category' => ['required', 'string', Rule::in(['kelas', 'praktik', 'lab', 'kantor', 'layanan', 'fasilitas', 'aula'])],
            'department' => ['nullable', 'string', 'max:20'],
            'capacity' => ['nullable', 'integer', 'min:0', 'max:500'],
            'area_sqm' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'status' => ['required', 'string', Rule::in(['aktif', 'perlu_verifikasi', 'perbaikan', 'kosong'])],
            'description' => ['nullable', 'string', 'max:1000'],
            'geometry' => ['nullable', 'array'],
            'geometry.x' => ['nullable', 'numeric', 'min:-40', 'max:40'],
            'geometry.z' => ['nullable', 'numeric', 'min:-40', 'max:40'],
            'geometry.w' => ['nullable', 'numeric', 'min:1', 'max:30'],
            'geometry.d' => ['nullable', 'numeric', 'min:1', 'max:30'],
            'geometry.h' => ['nullable', 'numeric', 'min:1.5', 'max:5'],
            'auto_furnish' => ['sometimes', 'boolean'],
        ];
    }
}
