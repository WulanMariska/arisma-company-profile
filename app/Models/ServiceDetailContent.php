<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceDetailContent extends Model
{
    protected $fillable = [
        'service_id',

        // Deskripsi layanan
        'content_title',
        'content_description',

        // Komitmen
        'commitment_title',
        'commitment_description',

        // Cakupan
        'coverage_title',
        'coverage_description',

        // Hero title
        'hero_title_size',
        'hero_title_alignment',
        'hero_title_color',
        'hero_title_accent_color',
        'hero_title_color_segments',

        // Hero description
        'hero_description_size',
        'hero_description_alignment',
        'hero_description_color',

        // Content title
        'content_title_size',
        'content_title_alignment',
        'content_title_color',

        // Content description
        'content_text_size',
        'content_text_alignment',
        'content_text_color',

        // Commitment title
        'commitment_title_size',
        'commitment_title_alignment',
        'commitment_title_color',

        // Commitment description
        'commitment_text_size',
        'commitment_text_alignment',
        'commitment_text_color',

        // Coverage title
        'coverage_title_size',
        'coverage_title_alignment',
        'coverage_title_color',

        // Coverage subtitle
        'coverage_subtitle_size',
        'coverage_subtitle_alignment',
        'coverage_subtitle_color',

        // Six cards
        'card_text_size',
        'card_text_alignment',
        'card_text_color',
    ];

    protected function casts(): array
    {
        return [
            'hero_title_size' => 'integer',
            'hero_title_color_segments' => 'array',

            'hero_description_size' => 'integer',
            'content_title_size' => 'integer',
            'content_text_size' => 'integer',
            'commitment_title_size' => 'integer',
            'commitment_text_size' => 'integer',
            'coverage_title_size' => 'integer',
            'coverage_subtitle_size' => 'integer',
            'card_text_size' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
