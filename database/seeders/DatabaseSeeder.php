<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Faculty;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Program;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Scholarship;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use App\Models\University;
use App\Models\UniversityFacility;
use App\Models\UniversityGallery;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Master Data (Foundation)
        $users = User::factory()->count(15)->create();
        User::factory()->count(3)->googleAuth()->create();
        
        SiteSetting::factory()->count(7)->create();
        $faqCategories = FaqCategory::factory()->count(8)->create();
        $postCategories = PostCategory::factory()->count(8)->create();
        $resourceCategories = ResourceCategory::factory()->count(6)->create();
        $serviceCategories = ServiceCategory::factory()->count(5)->create();
        $facilitiesMaster = UniversityFacility::factory()->count(12)->create();

        // 2. Main Entities
        $universities = University::factory()->count(10)->create();
        $scholarships = Scholarship::factory()->count(6)->create();

        // 3. Hierarchical Data: Universities
        $universities->each(function ($university) use ($facilitiesMaster) {
            // Faculties & Programs
            Faculty::factory()
                ->count(fake()->numberBetween(2, 4))
                ->for($university)
                ->create()
                ->each(function ($faculty) {
                    Program::factory()
                        ->count(fake()->numberBetween(3, 8))
                        ->for($faculty)
                        ->create();
                });

            // Gallery
            UniversityGallery::factory()->main()->for($university)->create();
            UniversityGallery::factory()->count(4)->for($university)->create();

            // University Facilities (Pivot Many-to-Many)
            $university->facilities()->attach(
                $facilitiesMaster->random(fake()->numberBetween(4, 8))->pluck('id'),
                ['description' => fake()->sentence()]
            );
        });

        // 4. Hierarchical Data: Scholarships & Relationships
        $scholarships->each(function ($scholarship) use ($universities) {
            // Scholarship - University (Pivot Many-to-Many)
            $scholarship->universities()->attach(
                $universities->random(fake()->numberBetween(1, 4))->pluck('id')
            );
        });

        // 5. Content Data (FAQs, Posts, Resources)
        Faq::factory()
            ->count(40)
            ->recycle($faqCategories)
            ->create();

        $posts = Post::factory()
            ->count(30)
            ->recycle($users)
            ->recycle($postCategories)
            ->create();

        Resource::factory()
            ->count(20)
            ->recycle($resourceCategories)
            ->recycle($scholarships)
            ->create();

        Service::factory()
            ->count(10)
            ->recycle($serviceCategories)
            ->create();

        Service::factory()
            ->count(4)
            ->bundle()
            ->recycle($serviceCategories)
            ->create();

        // 6. User Interactions (Favorites)
        $users->each(function ($user) use ($universities, $posts) {
            // Favorite Universities
            $user->favoriteUniversities()->attach(
                $universities->random(fake()->numberBetween(1, 3))->pluck('id')
            );

            // Favorite Posts
            $user->favoritePosts()->attach(
                $posts->random(fake()->numberBetween(2, 5))->pluck('id')
            );
        });
    }
}
