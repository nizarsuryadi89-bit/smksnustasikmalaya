<?php

namespace App\Http\Requests;

use App\Models\Admission;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdmissionStatusRequest extends FormRequest
{
    /**
     * Only authenticated administrators may update admission statuses.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(array_keys(Admission::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pendaftaran wajib dipilih.',
            'status.in' => 'Status pendaftaran tidak valid.',
        ];
    }
}
