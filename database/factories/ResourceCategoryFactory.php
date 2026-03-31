<?php

namespace Database\Factories;

use App\Models\ResourceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ResourceCategory>
 */
class ResourceCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Template Dokumen',
            'Panduan Pendaftaran',
            'Contoh CV & Motivation Letter',
            'Terjemahan Dokumen',
            'E-Book & Jurnal',
            'Materi Persiapan Tes',
            'Formulir Resmi Universitas',
            'Infografis Alur Beasiswa',
        ];

        $name = fake()->unique()->randomElement($categories);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => 'Koleksi sumber daya berkualitas untuk kategori ' . $name . '. ' . fake()->sentence(),
        ];
    }
}
