<?php

namespace Database\Factories;

use App\Models\FaqCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FaqCategory>
 */
class FaqCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Prosedur Pendaftaran',
            'Visa & Dokumen',
            'Kehidupan di Saudi',
            'Persyaratan Akademik',
            'Fasilitas & Tunjangan',
            'Tiket & Kepulangan',
            'Mahram & Keluarga',
            'Persiapan Bahasa (I\'dad)',
        ];

        $name = fake()->unique()->randomElement($categories);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'sort_order' => fake()->unique()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the category is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
