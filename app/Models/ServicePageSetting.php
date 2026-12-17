<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePageSetting extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
        
        'hero_button',
        'hero_link',
        'hero_second_button',
        'hero_second_link',
        'hero_title_size',
        'hero_title_alignment',
        'hero_title_color',
        'hero_title_accent_color',
        'hero_title_color_segments',
    ];

    protected function casts(): array
    {
        return [
            'hero_title_color_segments' => 'array',
        ];
    }
}