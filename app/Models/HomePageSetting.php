<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageSetting extends Model
{
    protected $fillable = [
        // Hero Content
        'hero_category',
        'hero_title',
        'hero_description',
        'hero_image',

        // Hero Button
        'hero_button',
        'hero_link',
        'hero_second_button',
        'hero_second_link',

        // Hero Title Styling
        'hero_title_size',
        'hero_title_alignment',
        'hero_title_color',
        'hero_title_accent_color',
        'hero_title_color_segments',

        // About Content
        'about_summary',
        'about_title',
        'about_heading',

        // About Business Statistic
        'about_business_count',
        'about_business_summary',

        // About Advantages
        'about_advantage_one_title',
        'about_advantage_one_description',
        'about_advantage_two_title',
        'about_advantage_two_description',

        // Visibility
        'about_visible',
        'services_visible',
        'gallery_visible',

        // Display Count
        'service_count',
        'gallery_count',
    ];

    protected function casts(): array
    {
        return [
            'hero_title_size' => 'integer',
            'hero_title_color_segments' => 'array',

            'about_business_count' => 'integer',

            'about_visible' => 'boolean',
            'services_visible' => 'boolean',
            'gallery_visible' => 'boolean',

            'service_count' => 'integer',
            'gallery_count' => 'integer',
        ];
    }
}
