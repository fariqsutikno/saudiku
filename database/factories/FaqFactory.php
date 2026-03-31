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
            [
                'q' => 'Apa syarat batas usia untuk mendaftar S1 di Arab Saudi?',
                'a' => 'Umumnya, batas usia maksimal untuk pendaftaran jenjang Sarjana (S1) adalah 25 tahun pada saat pendaftaran dibuka.',
            ],
            [
                'q' => 'Apakah pendaftaran beasiswa ini dipungut biaya?',
                'a' => 'Tidak. Seluruh proses pendaftaran beasiswa pemerintah Arab Saudi melalui portal resmi (seperti Study in Saudi) adalah gratis.',
            ],
            [
                'q' => 'Apakah mahasiswi wajib membawa mahram?',
                'a' => 'Kebijakan mahram bergantung pada universitas masing-masing. Beberapa kampus seperti PNU mewajibkan, sementara yang lain mungkin memiliki kebijakan berbeda untuk asrama putri.',
            ],
            [
                'q' => 'Berapa besaran tunjangan bulanan (mukafaah) yang diterima?',
                'a' => 'Mahasiswa biasanya menerima sekitar 840 SAR hingga 1000 SAR per bulan, tergantung pada jenjang studi dan kebijakan universitas.',
            ],
            [
                'q' => 'Apakah saya bisa mendaftar jika belum memiliki paspor?',
                'a' => 'Sangat disarankan untuk memiliki paspor terlebih dahulu, karena nomor paspor biasanya menjadi identitas utama dalam pengisian formulir pendaftaran.',
            ],
            [
                'q' => 'Dokumen apa saja yang perlu diterjemahkan?',
                'a' => 'Dokumen utama seperti Ijazah dan Transkrip Nilai wajib diterjemahkan ke dalam Bahasa Arab atau Inggris oleh penerjemah tersumpah.',
            ],
        ];

        $faq = fake()->randomElement($faqs);

        return [
            'faq_category_id' => FaqCategory::factory(),
            'question' => $faq['q'],
            'answer' => $faq['a'],
            'is_active' => true,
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
