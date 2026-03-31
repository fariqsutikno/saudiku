<?php

namespace Database\Factories;

use App\Models\UniversityFacility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UniversityFacility>
 */
class UniversityFacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $facilities = [
            ['name' => 'Perpustakaan Pusat', 'icon' => 'library'],
            ['name' => 'Masjid Kampus', 'icon' => 'mosque'],
            ['name' => 'Gym & Pusat Kebugaran', 'icon' => 'dumbbell'],
            ['name' => 'Kolam Renang', 'icon' => 'waves'],
            ['name' => 'Laboratorium Komputer', 'icon' => 'monitor'],
            ['name' => 'Asrama Mahasiswa', 'icon' => 'building'],
            ['name' => 'Restoran & Kantin', 'icon' => 'utensils'],
            ['name' => 'Klinik Kesehatan', 'icon' => 'hospital'],
            ['name' => 'Stadion Olahraga', 'icon' => 'trophy'],
            ['name' => 'Bus Transportasi Kampus', 'icon' => 'bus'],
            ['name' => 'Area Wi-Fi Gratis', 'icon' => 'wifi'],
            ['name' => 'Layanan Laundry', 'icon' => 'shirt'],
        ];

        $facility = fake()->unique(true)->randomElement($facilities);

        return [
            'name' => $facility['name'],
            'icon' => $facility['icon'],
        ];
    }
}
