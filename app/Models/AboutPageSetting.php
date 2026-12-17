<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageSetting extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
        'vision_mission_image',
        'hero_title_size',
        'hero_title_alignment',
        'hero_title_color',
        'hero_title_accent_color',
        'hero_title_color_segments',
    ];

    protected function casts(): array
    {
        return [
            'hero_title_size' => 'integer',
            'hero_title_color_segments' => 'array',
        ];
    }
}
