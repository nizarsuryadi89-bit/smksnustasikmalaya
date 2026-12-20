<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:120'],
            'category' => ['sometimes', Rule::in(['kelas', 'praktik', 'lab', 'kantor', 'layanan', 'fasilitas', 'aula'])],
            'department' => ['sometimes', 'nullable', 'string', 'max:20'],
            'capacity' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:500'],
            'area_sqm' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:2000'],
            'status' => ['sometimes', Rule::in(['aktif', 'perlu_verifikasi', 'perbaikan', 'kosong'])],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
