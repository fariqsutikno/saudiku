<?php

namespace Database\Factories;

use App\Models\University;
use App\Models\UniversityGallery;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<UniversityGallery>
 */
class UniversityGalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $galleryItems = [
            'Gedung Rektorat Utama',
            'Gerbang Masuk Kampus',
            'Perpustakaan Digital',
            'Masjid Universitas',
            'Asrama Mahasiswa Internasional',
            'Laboratorium Riset Terpadu',
            'Auditorium Utama',
            'Fasilitas Olahraga Indoor',
            'Area Taman Hijau Kampus',
            'Fakultas Kedokteran',
        ];

        $title = fake()->randomElement($galleryItems);

        return [
            'university_id' => University::factory(),
            'photo_path' => 'universities/galleries/photo-' . Str::random(8) . '.jpg',
            'alt_text' => 'Foto ' . $title,
            'slug' => Str::slug($title . '-' . Str::random(4)),
            'caption' => 'Suasana ' . $title . ' yang nyaman untuk menunjang kegiatan akademik mahasiswa.',
            'is_main' => fake()->boolean(10),
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    /**
     * Indicate that the gallery item is the main cover photo.
     */
    public function main(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_main' => true,
            'sort_order' => 0,
        ]);
    }
}
