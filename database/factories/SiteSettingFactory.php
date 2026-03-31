<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'Saudiku.com',
                'group' => 'branding',
                'type' => 'text',
            ],
            [
                'key' => 'site_logo',
                'value' => 'settings/logo.png',
                'group' => 'branding',
                'type' => 'image',
            ],
            [
                'key' => 'hero_title',
                'value' => 'Wujudkan Mimpi Kuliah di Arab Saudi Bersama Kami',
                'group' => 'hero',
                'type' => 'text',
            ],
            [
                'key' => 'hero_description',
                'value' => 'Portal informasi terlengkap mengenai beasiswa, universitas, dan kehidupan mahasiswa di Kerajaan Arab Saudi.',
                'group' => 'hero',
                'type' => 'textarea',
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@saudiku.com',
                'group' => 'contact',
                'type' => 'text',
            ],
            [
                'key' => 'primary_color',
                'value' => '#006D32',
                'group' => 'branding',
                'type' => 'color',
            ],
            [
                'key' => 'maintenance_mode',
                'value' => 'false',
                'group' => 'general',
                'type' => 'text',
            ],
        ];

        $setting = fake()->unique()->randomElement($settings);

        return [
            'key' => $setting['key'],
            'value' => $setting['value'],
            'group' => $setting['group'],
            'type' => $setting['type'],
        ];
    }
}
