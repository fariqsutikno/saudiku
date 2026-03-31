<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $services = [
            'Terjemah Ijazah & Transkrip',
            'Penerjemahan Motivation Letter',
            'Paket Visa Mahasiswa (Sajil)',
            'Legalisir Kemenkumham & Kemlu',
            'Medical Check-up Assistance',
            'Bimbingan TOEFL/IELTS Prep',
            'Simulasi Wawancara Beasiswa',
            'Penjemputan Bandara King Khalid',
        ];

        $isCustom = fake()->boolean(80);
        $title = $isCustom 
            ? fake()->randomElement($services) 
            : (fake()->randomElement(['Layanan ', 'Jasa ', 'Bantuan ']) . fake()->words(3, true));

        return [
            'service_category_id' => ServiceCategory::factory(),
            'title' => $title,
            'slug' => Str::slug($title . '-' . Str::lower(Str::random(5))),
            'excerpt' => fake()->sentence(12),
            'description' => fake()->paragraphs(5, true),
            'price' => fake()->randomElement([50000, 100000, 250000, 500000, 1500000, 2500000]),
            'is_starting_price' => fake()->boolean(40),
            'price_note' => fake()->randomElement(['per halaman', 'per dokumen', 'per paket', 'per sesi']),
            'thumbnail' => 'services/thumbnails/svc-' . Str::random(6) . '.jpg',
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    public function bundle(): static
    {
        return $this->state(function (array $attributes) {
            $bundleTitle = fake()->randomElement([
                'Paket Lengkap S1 Universitas Islam Madinah',
                'Bundling Terjemah + Legalisir Ijazah',
                'Paket Persiapan Beasiswa King Saud University',
                'Bundling Visa Mahasiswa + Penjemputan Bandara',
            ]);

            return [
                'title' => $bundleTitle,
                'slug' => Str::slug($bundleTitle . '-' . Str::lower(Str::random(5))),
                'is_starting_price' => true,
                'price' => fake()->randomElement([3500000, 5000000, 7500000]),
                'price_note' => 'per paket',
                'is_featured' => true,
            ];
        });
    }

    /**
     * Indicate that the service is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate that the service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
