<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $programs = [
            'Syariah & Hukum Islam',
            'Ushuluddin (Dasar-dasar Agama)',
            'Bahasa & Sastra Arab',
            'Dakwah & Ushuluddin',
            'Hadits & Studi Islam',
            'Ekonomi & Perbankan Syariah',
            'Teknik Informatika',
            'Teknik Mesin',
            'Ilmu Komputer',
            'Kedokteran & Bedah',
            'Farmasi Klinis',
            'Ilmu Keperawatan',
            'Arsitektur Islam',
            'Pendidikan Bahasa Arab',
            'Manajemen Publik',
        ];

        return [
            'faculty_id' => Faculty::factory(),
            'name' => fake()->randomElement($programs),
            'description' => fake()->paragraph(),
            'has_language_prep' => fake()->boolean(70),
            'degree_level' => fake()->randomElement(['S1', 'S2', 'S3']),
            'target_gender' => fake()->randomElement(['male', 'female', 'both']),
            'language' => fake()->randomElement(['arabic', 'english', 'both']),
        ];
    }
}
