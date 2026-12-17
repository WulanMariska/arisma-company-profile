<?php

namespace App\Services;

use App\Models\Gallery;
use App\Models\GalleryPageSetting;

class GalleryPageService
{
    public function __construct(
        private PublicLayoutService $publicLayoutService
    ) {}

    public function getGalleryPageData(): array
    {
        $settings = GalleryPageSetting::query()->first();

        $galleries = Gallery::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return array_merge(
            $this->publicLayoutService->getLayoutData('gallery'),
            [
                'hero' => [
                    'title' => $settings?->hero_title,
                    'description' => $settings?->hero_description,
                    'image' => $settings?->hero_image
                        ? asset('storage/' . $settings->hero_image)
                        : null,

                    // Pengaturan styling judul Hero
                    'title_size' => $settings?->hero_title_size ?? 48,
                    'title_alignment' => $settings?->hero_title_alignment ?? 'left',
                    'title_color' => $settings?->hero_title_color ?? '#FFFFFF',
                    'title_accent_color' => $settings?->hero_title_accent_color ?? '#18366F',
                    'title_color_segments' => $settings?->hero_title_color_segments ?? [],
                ],

                'gallery' => $galleries->map(
                    fn (Gallery $gallery) => [
                        'id' => $gallery->id,
                        'image' => $gallery->image
                            ? asset('storage/' . $gallery->image)
                            : null,
                        'title' => $gallery->title,
                        'description' => $gallery->description,
                        'category' => $gallery->category,
                    ]
                )->values()->all(),
            ]
        );
    }
}
