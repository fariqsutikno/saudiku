<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faculty>
 */
class FacultyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faculties = [
            'Fakultas Syariah',
            'Fakultas Dakwah dan Ushuluddin',
            'Fakultas Al-Qur\'an dan Studi Islam',
            'Fakultas Hadits dan Studi Islam',
            'Fakultas Bahasa Arab',
            'Fakultas Teknik',
            'Fakultas Ilmu Komputer dan Informasi',
            'Fakultas Kedokteran',
            'Fakultas Sains',
            'Fakultas Ekonomi dan Administrasi',
            'Fakultas Sastra dan Humaniora',
            'Fakultas Pendidikan',
            'Fakultas Kedokteran Gigi',
            'Fakultas Farmasi',
            'Fakultas Ilmu Terapan',
        ];

        return [
            'university_id' => University::factory(),
            'name' => fake()->randomElement($faculties),
            'description' => fake()->paragraph(),
        ];
    }
}
