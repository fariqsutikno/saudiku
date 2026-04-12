<?php

namespace Database\Factories;

use App\Models\Model;
use App\Models\University;
use App\Models\UniversityFacility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class FacilityUniversityFactory extends Factory
{
/**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $descriptions = [
            'Tersedia 24 jam untuk mahasiswa asrama.',
            'Fasilitas standar internasional dengan peralatan terbaru.',
            'Kapasitas hingga 500 mahasiswa sekaligus.',
            'Akses gratis bagi seluruh mahasiswa aktif.',
            'Terletak di pusat area kampus (Main Campus).',
            'Hanya dapat diakses menggunakan kartu mahasiswa.',
            'Dilengkapi dengan sistem keamanan CCTV 24 jam.',
            'Tersedia instruktur berpengalaman di jam tertentu.',
            'Koleksi buku mencakup lebih dari 10.000 judul.',
            'Layanan antar-jemput rutin setiap 15 menit.',
        ];

        return [
            'university_id' => University::factory(),
            'facility_id' => UniversityFacility::factory(),
            'description' => fake()->randomElement($descriptions),
        ];
    }
}
