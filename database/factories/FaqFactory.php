<?php

namespace Database\Factories;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faqs = [
            ['q' => 'Apa syarat batas usia untuk mendaftar S1 di Arab Saudi?', 'a' => 'Umumnya, batas usia maksimal...'],
            ['q' => 'Apakah pendaftaran beasiswa ini dipungut biaya?', 'a' => 'Tidak. Seluruh proses pendaftaran...'],
            ['q' => 'Apakah mahasiswi wajib membawa mahram?', 'a' => 'Kebijakan mahram bergantung pada...'],
            ['q' => 'Berapa besaran tunjangan bulanan (mukafaah)?', 'a' => 'Mahasiswa menerima sekitar 840 SAR...'],
            ['q' => 'Mendaftar jika belum memiliki paspor?', 'a' => 'Sangat disarankan memiliki paspor...'],
            ['q' => 'Dokumen apa saja yang perlu diterjemahkan?', 'a' => 'Ijazah dan Transkrip Nilai wajib...'],
        ];

        $isCustom = fake()->boolean(30);
        $selected = $isCustom ? fake()->randomElement($faqs) : null;

        return [
            'faq_category_id' => FaqCategory::factory(),
            'question' => $selected ? $selected['q'] : (fake()->sentence(8) . '?'),
            'answer' => $selected ? $selected['a'] : fake()->paragraph(3),
            'is_active' => true,
            'sort_order' => fake()->unique()->numberBetween(0, 50),
        ];
    }

    /**
     * Indicate that the FAQ is hidden/inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
