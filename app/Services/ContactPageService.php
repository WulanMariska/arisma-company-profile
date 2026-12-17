<?php

namespace App\Services;

use App\Models\ContactPageSetting;
use App\Models\ContactProcessStep;
use App\Models\GlobalSetting;

class ContactPageService
{
    public function __construct(
        private PublicLayoutService $publicLayoutService,
        private ContactFormSettingService $contactFormSettingService,
        private ContactFormService $contactFormService
    ) {}

    public function getContactPageData(): array
    {
        $settings = ContactPageSetting::query()->first();
        $globalSettings = GlobalSetting::query()->first();

        $processSteps = ContactProcessStep::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $whatsappNumber = $globalSettings?->whatsapp;

        $whatsappUrl = $whatsappNumber
            ? 'https://wa.me/' . preg_replace('/\D/', '', $whatsappNumber)
            : null;

        return array_merge(
            $this->publicLayoutService->getLayoutData('contact'),
            [
                // HERO KONTAK
                'hero' => [
                    'title' => $settings?->hero_title,
                    'description' => $settings?->hero_description,
                    'image' => $settings?->hero_image
                        ? 'storage/' . $settings->hero_image
                        : null,

                    // STYLING JUDUL HERO
                    'title_size' => $settings?->hero_title_size ?? 48,
                    'title_alignment' => $settings?->hero_title_alignment ?? 'left',
                    'title_color' => $settings?->hero_title_color ?? '#FFFFFF',
                    'title_accent_color' => $settings?->hero_title_accent_color ?? '#18366F',
                    'title_color_segments' => $settings?->hero_title_color_segments ?? [],
                ],

                // KARTU INFORMASI KONTAK
                'contactCards' => [
                    [
                        'type' => 'whatsapp',
                        'title' => 'WHATSAPP',
                        'number' => $whatsappNumber,
                        'description' => 'Chat sekarang',
                        'url' => $whatsappUrl,
                    ],
                    [
                        'type' => 'phone',
                        'title' => 'TELEPON',
                        'number' => $globalSettings?->phone,
                        'description' => 'Hubungi kami',
                        'url' => $globalSettings?->phone
                            ? 'tel:' . $globalSettings->phone
                            : null,
                    ],
                    [
                        'type' => 'office',
                        'title' => 'KANTOR',
                        'number' => $globalSettings?->address,
                        'description' => 'Lihat lokasi',
                        'url' => $globalSettings?->address_url,
                    ],
                ],

                // ALUR KONTAK
                'contactProcess' => $processSteps->map(
                    fn (ContactProcessStep $step) => [
                        'title' => $step->title,
                        'description' => $step->description,
                        'icon' => $step->icon,
                    ]
                ),

                // PENGATURAN FORMULIR
                'formSettings' => $this->contactFormSettingService
                    ->getSettings(),

                // PILIHAN BIDANG LAYANAN AKTIF
                'formServices' => $this->contactFormService
                    ->getActiveServices(),
            ]
        );
    }
}
