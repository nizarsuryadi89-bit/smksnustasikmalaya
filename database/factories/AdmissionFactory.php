<?php

namespace Database\Factories;

use App\Models\Admission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Admission>
 */
class AdmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'registration_number' => 'SPMB-2026-'.fake()->unique()->numerify('####'),
            'academic_year' => Admission::DEFAULT_ACADEMIC_YEAR,
            'major' => fake()->randomElement(array_keys(Admission::MAJORS)),
            'full_name' => fake()->name(),
            'nisn' => fake()->numerify('00########'),
            'gender' => fake()->randomElement(['L', 'P']),
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-17 years', '-14 years')->format('Y-m-d'),
            'origin_school' => 'SMPN '.fake()->numberBetween(1, 20).' Tasikmalaya',
            'parent_name' => fake()->name(),
            'phone' => '08'.fake()->numerify('##########'),
            'address' => fake()->address(),
            'notes' => null,
            'status' => 'menunggu',
            'admin_notes' => null,
        ];
    }
}
