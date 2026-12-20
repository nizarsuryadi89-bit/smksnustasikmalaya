<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'hero_eyebrow' => ['required', 'string', 'max:160'],
            'hero_title' => ['required', 'string', 'max:160'],
            'hero_highlight' => ['nullable', 'string', 'max:80'],
            'hero_description' => ['required', 'string', 'max:600'],
            'hero_badge_title' => ['required', 'string', 'max:120'],
            'hero_badge_subtitle' => ['required', 'string', 'max:200'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'reset_image' => ['nullable', 'boolean'],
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
            'hero_eyebrow.required' => 'Label atas (eyebrow) wajib diisi.',
            'hero_title.required' => 'Judul utama hero wajib diisi.',
            'hero_description.required' => 'Deskripsi hero wajib diisi.',
            'hero_badge_title.required' => 'Judul badge lokasi wajib diisi.',
            'hero_badge_subtitle.required' => 'Subjudul badge lokasi wajib diisi.',
            'hero_image.image' => 'File gambar hero harus berupa gambar.',
            'hero_image.mimes' => 'Format gambar hero harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran gambar hero maksimal 3 MB.',
        ];
    }
}
