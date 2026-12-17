<?php

namespace App\Services;

use App\Models\Gallery;
use App\Models\HomePageFeature;
use App\Models\HomePageSetting;
use App\Models\Service;

class HomePageService
{
    public function __construct(
        private PublicLayoutService $publicLayoutService
    ) {}

    public function getHomePageData(): array
    {
        $settings = HomePageSetting::query()->first();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $features = HomePageFeature::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $galleryCount = $settings?->gallery_count ?? 8;
        $serviceCount = $settings?->service_count ?? 4;

        $galleries = Gallery::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take($galleryCount)
            ->get();

        $visibleServices = $services->take($serviceCount);
        $additionalServices = $services->skip($serviceCount);

        $layoutData = $this->publicLayoutService->getLayoutData('home');

        return array_merge($layoutData, [

            // ==========================================
            // HERO
            // ==========================================

            'hero' => [
                'category' => $settings?->hero_category,
                'title' => $settings?->hero_title,
                'description' => $settings?->hero_description,

                'image' => $settings?->hero_image
                    ? asset('storage/' . $settings->hero_image)
                    : null,

                'title_size' => $settings?->hero_title_size ?? 64,
                'title_alignment' => $settings?->hero_title_alignment ?? 'left',
                'title_color' => $settings?->hero_title_color ?? '#FFFFFF',
                'title_accent_color' => $settings?->hero_title_accent_color ?? '#F5C518',
                'title_color_segments' => $settings?->hero_title_color_segments ?? [],

                'logo' => $layoutData['footer']['brand']['logo'],
                'button' => $settings?->hero_button,
                'url' => $settings?->hero_link,
                'secondButton' => $settings?->hero_second_button,
                'secondUrl' => $settings?->hero_second_link,
            ],

            // ==========================================
            // KEUNGGULAN
            // ==========================================

            'features' => $features->map(
                fn (HomePageFeature $feature) => [
                    'title' => $feature->title,
                    'description' => $feature->description,
                    'icon' => $feature->icon,
                ]
            ),

            // ==========================================
            // LAYANAN
            // ==========================================

            'services' => $visibleServices
                ->values()
                ->map(fn (Service $service, int $index) => [
                    'number' => str_pad(
                        (string) ($index + 1),
                        2,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'title' => $service->title,
                    'description' => $service->description,
                    'url' => '/layanan/' . $service->slug,
                    'image' => $service->image
                        ? asset('storage/' . $service->image)
                        : null,
                ]),

            'servicesIntro' => [
                'title' => '',
                'description' => '',
                'button' => '',
                'url' => '/layanan',
            ],

            'additionalServices' => $additionalServices
                ->pluck('title')
                ->values(),

            // ==========================================
            // GALERI
            // ==========================================

            'gallery' => $galleries->map(
                fn (Gallery $gallery) => [
                    'title' => $gallery->title,
                    'image' => $gallery->image
                        ? asset('storage/' . $gallery->image)
                        : null,
                    'description' => $gallery->description,
                    'category' => $gallery->category,
                    'url' => '/galeri',
                ]
            ),

            // ==========================================
            // TENTANG KAMI
            // ==========================================

            'about' => [
                'title' => $settings?->about_title ?? '',

                'heading' => $settings?->about_heading ?? '',

                'description' => $settings?->about_summary ?? '',

                'business_count' => $settings?->about_business_count ?? 8,

                'business_summary' => $settings?->about_business_summary ?? '',

                'advantages' => [
                    [
                        'title' => $settings?->about_advantage_one_title ?? 'Terpercaya',
                        'description' => $settings?->about_advantage_one_description ?? '',
                        'type' => 'light',
                    ],
                    [
                        'title' => $settings?->about_advantage_two_title ?? 'Berorientasi Digital',
                        'description' => $settings?->about_advantage_two_description ?? '',
                        'type' => 'gold',
                    ],
                ],

                'url' => '/tentang-kami',
            ],

            // ==========================================
            // VISIBILITY
            // ==========================================

            'visibility' => [
                'about' => $settings?->about_visible ?? true,
                'services' => $settings?->services_visible ?? true,
                'gallery' => $settings?->gallery_visible ?? true,
            ],
        ]);
    }
}
