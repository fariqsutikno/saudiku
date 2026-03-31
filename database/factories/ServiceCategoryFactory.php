<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ServiceCategory>
 */
class ServiceCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            ['name' => 'Terjemah Tersumpah', 'icon' => 'languages'],
            ['name' => 'Pengurusan Visa', 'icon' => 'passport'],
            ['name' => 'Legalisir Dokumen', 'icon' => 'file-check'],
            ['name' => 'Bimbingan Beasiswa', 'icon' => 'graduation-cap'],
            ['name' => 'Tiket & Akomodasi', 'icon' => 'plane-takeoff'],
        ];

        $category = fake()->unique()->randomElement($categories);

        return [
            'name' => $category['name'],
            'slug' => Str::slug($category['name']),
            'icon' => $category['icon'],
            'description' => 'Layanan bantuan profesional untuk kategori ' . $category['name'] . '. ' . fake()->sentence(),
        ];
    }
}
