<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceDetailContent;
use App\Models\ServiceDetailItem;
use App\Models\ServicePageSetting;

class ServicePageService
{
    public function __construct(
        private PublicLayoutService $publicLayoutService,
        private ServiceService $serviceService
    ) {}

    public function getServicePageData(): array
    {
        $settings = ServicePageSetting::query()->first();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Pengaturan warna judul Hero
        $firstColor = $settings?->hero_title_color ?? '#FFFFFF';
        $secondColor = $settings?->hero_title_accent_color ?? '#18366F';

        $heroTitle = $settings?->hero_title ?? 'Produk & Layanan Kami';

        $heroTitleSegments = $this->serviceService->formatHeroTitleSegments(
            $heroTitle,
            $settings?->hero_title_color_segments ?? [],
            $firstColor,
            $secondColor
        );

        return array_merge(
            $this->publicLayoutService->getLayoutData('services'),
            [
                'hero' => [
                    'image' => $settings?->hero_image
                        ? asset('storage/'.$settings->hero_image)
                        : null,

                    'title' => $heroTitle,
                    'description' => $settings?->hero_description,
                    'button' => $settings?->hero_button,
                    'url' => $settings?->hero_link,
                    'secondButton' => $settings?->hero_second_button,
                    'secondUrl' => $settings?->hero_second_link,

                    // Pengaturan Judul Hero
                    'titleSize' => $settings?->hero_title_size ?? 48,
                    'titleAlignment' => $settings?->hero_title_alignment ?? 'left',
                    'titleColor' => $firstColor,
                    'titleAccentColor' => $secondColor,
                    'titleColorSegments' => $heroTitleSegments,
                ],

                'services' => $services->map(
                    fn (Service $service) => [
                        'id' => $service->id,
                        'slug' => $service->slug,
                        'title' => $service->title,
                        'type' => $service->type,
                        'image' => $service->image
                            ? asset('storage/'.$service->image)
                            : null,
                        'description' => $service->description,
                    ]
                ),
            ]
        );
    }

    public function getServiceDetailData(string $slug): ?array
    {
        $service = Service::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $service) {
            return null;
        }

        $detailContent = ServiceDetailContent::query()
            ->where('service_id', $service->id)
            ->first();

        $detailItems = ServiceDetailItem::query()
            ->where('service_id', $service->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $firstColor = $detailContent?->hero_title_color ?? '#FFFFFF';
        $secondColor = $detailContent?->hero_title_accent_color ?? '#18366F';

        $heroTitleSegments = $this->serviceService->formatHeroTitleSegments(
            $service->title,
            $detailContent?->hero_title_color_segments ?? [],
            $firstColor,
            $secondColor
        );

        return array_merge(
            $this->publicLayoutService->getLayoutData('services'),
            [
                'service' => [
                    'id' => $service->id,
                    'slug' => $service->slug,
                    'title' => $service->title,
                    'type' => $service->type,
                    'image' => $service->image
                        ? asset('storage/'.$service->image)
                        : null,
                    'description' => $service->description,
                ],

                'detailContent' => $detailContent ? [
                    'content_title' => $detailContent->content_title,
                    'content_description' => $detailContent->content_description,
                    'commitment_title' => $detailContent->commitment_title,
                    'commitment_description' => $detailContent->commitment_description,
                    'coverage_title' => $detailContent->coverage_title,
                    'coverage_description' => $detailContent->coverage_description,

                    // Pengaturan Judul Hero
                    'hero_title_size' => $detailContent->hero_title_size,
                    'hero_title_alignment' => $detailContent->hero_title_alignment,
                    'hero_title_color' => $firstColor,
                    'hero_title_accent_color' => $secondColor,
                    'hero_title_color_segments' => $heroTitleSegments,
                ] : null,

                'detailItems' => $detailItems->map(
                    fn (ServiceDetailItem $item) => [
                        'title' => $item->title,
                        'description' => $item->description,
                    ]
                ),
            ]
        );
    }
}
