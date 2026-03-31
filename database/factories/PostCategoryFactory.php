<?php

namespace Database\Factories;

use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PostCategory>
 */
class PostCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Berita & Pengumuman',
            'Tips & Trik Beasiswa',
            'Cerita & Pengalaman Alumni',
            'Tutorial Pendaftaran',
            'Kehidupan di Arab Saudi',
            'Persiapan Dokumen',
            'Wawasan Akademik',
            'Opini & Artikel',
        ];

        $name = fake()->unique()->randomElement($categories);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => 'Kumpulan artikel mengenai ' . $name . '. ' . fake()->sentence(),
        ];
    }
}
