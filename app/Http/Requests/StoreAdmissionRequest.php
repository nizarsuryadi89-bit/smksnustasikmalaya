<?php

namespace App\Http\Requests;

use App\Models\Admission;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdmissionRequest extends FormRequest
{
    /**
     * Anyone may submit a public SPMB registration.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'major' => ['required', 'string', Rule::in(array_keys(Admission::MAJORS))],
            'full_name' => ['required', 'string', 'max:150'],
            'nisn' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'gender' => ['required', 'string', Rule::in(['L', 'P'])],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before:today'],
            'origin_school' => ['required', 'string', 'max:150'],
            'parent_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'min:9', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:400'],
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
            'major.required' => 'Program keahlian wajib dipilih.',
            'major.in' => 'Program keahlian tidak valid.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'nisn.regex' => 'NISN hanya boleh berisi angka.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'birth_place.required' => 'Tempat lahir wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'origin_school.required' => 'Asal sekolah (SMP/MTs) wajib diisi.',
            'parent_name.required' => 'Nama orang tua/wali wajib diisi.',
            'phone.required' => 'Nomor HP/WhatsApp aktif wajib diisi.',
            'phone.regex' => 'Format nomor HP/WhatsApp tidak valid.',
            'address.required' => 'Alamat lengkap wajib diisi.',
        ];
    }
}
