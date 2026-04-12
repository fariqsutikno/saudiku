<?php

namespace Database\Factories;

use App\Models\Model;
use App\Models\Scholarship;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ScholarshipUniversityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'scholarship_id' => Scholarship::factory(),
            'university_id' => University::factory(),
        ];
    }
}
