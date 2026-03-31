<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Cara Mendapatkan Visa Pelajar ke Arab Saudi 2026',
            'Suka Duka Kuliah di Universitas Islam Madinah',
            'Panduan Lengkap Mengisi Portal Sajil (Study in Saudi)',
            'Tips Menyiapkan Berkas Terjemahan Tersumpah',
            'Mengenal Budaya dan Kehidupan Mahasiswa di Riyadh',
            'Daftar Universitas Terbaik di Saudi Versi QS Rankings',
            'Persiapan Tes Wawancara Beasiswa Kerajaan Saudi',
            'Fasilitas Menarik di King Abdullah University (KAUST)',
            'Cara Membawa Keluarga bagi Mahasiswa Pascasarjana',
            'Alur Kepulangan Mahasiswa Saat Libur Musim Panas',
        ];

        $title = fake()->boolean(70)
                ? fake()->randomElement($titles) 
                : fake()->sentence(fake()->numberBetween(6, 10));

        return [
            'author_id' => User::factory(),
            'post_category_id' => PostCategory::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . uniqid(),
            'thumbnail' => 'posts/thumbnails/post-' . fake()->numberBetween(1, 10) . '.jpg',
            'thumbnail_alt' => 'Gambar ilustrasi untuk ' . $title,
            'excerpt' => fake()->sentence(20),
            'content' => fake()->paragraphs(8, true),
            'status' => fake()->randomElement(['draft', 'published', 'scheduled', 'archived']),
            'is_featured' => fake()->boolean(15),
            'view_count' => fake()->numberBetween(0, 5000),
            'meta_title' => $title . ' - Info Beasiswa Saudi',
            'meta_description' => fake()->text(150),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Indicate that the post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    /**
     * Indicate that the post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    /**
     * Indicate that the post is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
