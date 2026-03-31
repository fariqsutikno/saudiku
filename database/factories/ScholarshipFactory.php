<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Model>
 */
class ScholarshipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $scholarships = [
            'Beasiswa Penuh Sarjana (S1) Kerajaan Arab Saudi',
            'Beasiswa Pascasarjana (S2/S3) King Saud University',
            'Program I\'dad Lughowi (Persiapan Bahasa) Universitas Islam Madinah',
            'KAUST Fellowship for Graduate Students',
            'Beasiswa Jalur Mandiri (Sajil) Universitas Umm Al-Qura',
            'Beasiswa Unggulan Putri Princess Nourah University',
            'Beasiswa Riset King Abdulaziz University',
            'Program Beasiswa Kemitraan PPMI Arab Saudi',
        ];

        $name = fake()->unique()->randomElement($scholarships);
        $openedAt = fake()->dateTimeBetween('-2 months', 'now');

        return [
            'name' => $name,
            'description' => "Beasiswa ini mencakup biaya kuliah penuh, tunjangan bulanan, asuransi kesehatan, dan tiket pesawat tahunan. " . fake()->paragraph(),
            'slug' => Str::slug($name),
            'opened_at' => $openedAt,
            'deadline' => fake()->dateTimeBetween($openedAt->format('Y-m-d') . ' +1 month', '+6 months'),
            'is_archived' => false,
            'registration_url' => fake()->randomElement([
                'https://studyinsaudi.moe.gov.sa',
                'https://admission.iu.edu.sa',
                'https://scholarship.kku.edu.sa',
            ]),
        ];
    }

    /**
     * Indicate that the scholarship is currently archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_archived' => true,
        ]);
    }

    /**
     * Indicate that the scholarship deadline has passed.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'deadline' => now()->subDays(1),
            'is_archived' => true,
        ]);
    }
}
