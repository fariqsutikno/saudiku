<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Scholarship;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Resource>
 */
class ResourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Template CV Standar Arab Saudi',
            'Motivation Letter (Personal Statement) Bahasa Arab',
            'Checklist Berkas Beasiswa Sarjana (S1)',
            'Panduan Lengkap Registrasi Portal Study in Saudi',
            'Template Surat Rekomendasi Tokoh/Lembaga',
            'E-Book: Tanya Jawab Seputar Beasiswa Saudi',
            'Materi Persiapan Tes Muqabalah (Wawancara)',
            'Contoh Proposal Riset Pascasarjana',
            'Daftar Penerjemah Tersumpah Rekomendasi',
            'Panduan Legalisir Ijazah Kemenkumham & Kemlu',
        ];

        $title = fake()->unique()->randomElement($titles);
        $extension = fake()->randomElement(['pdf', 'docx', 'zip', 'pptx']);

        return [
            'resource_category_id' => ResourceCategory::factory(),
            'scholarship_id' => fake()->boolean(40) ? Scholarship::factory() : null,
            'title' => $title,
            'slug' => Str::slug($title . '-' . Str::random(4)),
            'file_path' => 'resources/files/' . Str::random(10) . '.' . $extension,
            'file_size' => fake()->numberBetween(1, 20) . ' MB',
            'file_extension' => $extension,
            'description' => 'Dokumen pendukung untuk membantu persiapan ' . $title . '. ' . fake()->sentence(),
            'download_count' => fake()->numberBetween(0, 3000),
            'is_active' => true,
            'is_featured' => fake()->boolean(20),
        ];
    }

    /**
     * Indicate that the resource is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate that the resource is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
