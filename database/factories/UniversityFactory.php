<?php

namespace Database\Factories;

use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<University>
 */
class UniversityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $universities = [
            'King Saud University',
            'King Abdulaziz University',
            'King Abdullah University of Science and Technology',
            'Islamic University of Madinah',
            'Umm Al-Qura University',
            'Princess Nourah bint Abdulrahman University',
            'King Fahd University of Petroleum and Minerals',
            'Imam Mohammad Ibn Saud Islamic University',
            'Taibah University',
            'King Khalid University',
            'Qassim University',
            'Taif University',
            'Jazan University',
            'Hail University',
            'Al-Jouf University',
            'Tabuk University',
            'Najran University',
            'Shaqra University',
            'Majmaah University',
            'Northern Border University'
        ];

        $name = fake()->unique()->randomElement($universities);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'city' => fake()->randomElement(['Riyadh', 'Jeddah', 'Medina', 'Mecca', 'Dhahran', 'Dammam', 'Abha', 'Tabuk', 'Buraydah']),
            'link_map' => 'https://maps.app.goo.gl/' . Str::random(10),
            'logo' => 'universities/logos/' . Str::slug($name) . '.png',
            'description' => fake()->paragraphs(3, true),
            'website_url' => 'https://' . Str::slug($name) . '.edu.sa',
            'instagram_url' => 'https://instagram.com/' . Str::slug($name),
            'twitter_url' => 'https://x.com/' . Str::slug($name),
            'ppmi_instagram_url' => 'https://instagram.com/ppmi_' . Str::slug(str_replace(['University', 'King', 'Al-'], '', $name)),
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
            'global_rank' => fake()->numberBetween(100, 1500),
            'country_rank' => fake()->numberBetween(1, 50),
            'rank_source' => 'QS World University Rankings 2026',
            'category' => fake()->randomElement(['umum', 'agama', 'campuran']),
            'requires_mahram' => fake()->boolean(20),
            'has_language_program' => fake()->boolean(80),
            'meta_title' => 'Kuliah di ' . $name . ' | Info Beasiswa Saudi',
            'meta_description' => 'Panduan lengkap cara daftar, syarat, dan fasilitas di ' . $name . '. Cek info selengkapnya di sini.',
        ];
    }

    /**
     * Indicate that the university is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate that the university is for religious studies.
     */
    public function religious(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'agama',
        ]);
    }

    /**
     * Indicate that the university requires a mahram for female students.
     */
    public function requiresMahram(): static
    {
        return $this->state(fn (array $attributes) => [
            'requires_mahram' => true,
        ]);
    }
}
