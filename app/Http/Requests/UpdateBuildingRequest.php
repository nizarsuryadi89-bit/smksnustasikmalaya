<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBuildingRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:140'],
            'category' => ['sometimes', 'string', Rule::in(['bangunan', 'layanan', 'akses', 'infrastruktur', 'area_terbuka'])],
            'floors_count' => ['sometimes', 'integer', 'min:1', 'max:5'],
            'status' => ['sometimes', 'string', Rule::in(['aktif', 'perlu_verifikasi', 'perbaikan', 'kosong'])],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
