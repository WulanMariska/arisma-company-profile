<?php

namespace App\Services;

use App\Models\FooterCategory;
use App\Models\FooterLink;
use App\Models\GlobalSetting;
use App\Models\NavigationLink;

class PublicLayoutService
{
    public function __construct(
        private PriceRequestSettingService $priceRequestSettingService
    ) {}

    public function getLayoutData(string $activePage): array
    {
        $settings = GlobalSetting::query()->first();

        // Pengaturan Card Permintaan Harga
        $priceRequest = $this->priceRequestSettingService->getSettings();

        $navigationLinks = NavigationLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (NavigationLink $link) use ($activePage) {
                return [
                    'label' => $link->label,
                    'url' => $link->url,
                    'active' => $this->isActivePage($link->url, $activePage),
                ];
            });

        if ($navigationLinks->isEmpty()) {
            $navigationLinks = collect([
                ['label' => 'Beranda', 'url' => '/', 'active' => $activePage === 'home'],
                ['label' => 'Tentang Kami', 'url' => '/tentang-kami', 'active' => $activePage === 'about'],
                ['label' => 'Layanan & Produk', 'url' => '/layanan', 'active' => $activePage === 'services'],
                ['label' => 'Galeri', 'url' => '/galeri', 'active' => $activePage === 'gallery'],
                ['label' => 'Kontak', 'url' => '/kontak', 'active' => $activePage === 'contact'],
            ]);
        }

        $footerLinks = FooterLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (FooterLink $link) {
                return [
                    'label' => $link->label,
                    'url' => $link->url,
                ];
            });

        $footerCategories = FooterCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return [
            'navigationLinks' => $navigationLinks,

            // CTA Global
            'cta' => [
                'title' => $settings?->cta_title,
                'description' => $settings?->cta_description,
                'button' => $settings?->cta_button,
                'url' => $settings?->cta_url,
                'image' => $settings?->cta_image
                    ? asset('storage/' . $settings->cta_image)
                    : null,
            ],

            // Card Permintaan Harga Global
            'priceRequest' => [
                'label' => $priceRequest->label,
                'title' => $priceRequest->title,
                'description' => $priceRequest->description,
                'primary_button_text' => $priceRequest->primary_button_text,
                'primary_button_link' => $priceRequest->primary_button_link,
                'secondary_button_text' => $priceRequest->secondary_button_text,
                'secondary_button_link' => $priceRequest->secondary_button_link,
            ],

            // Footer Global
            'footer' => [
                'brand' => [
                    'name' => $settings?->company_name,
                    'description' => $settings?->company_description,
                    'logo' => $settings?->logo
                        ? asset('storage/' . $settings->logo)
                        : null,
                ],

                'quickLinks' => $footerLinks,

                'productCategories' => $footerCategories
                    ->where('type', 'product')
                    ->values()
                    ->map(fn (FooterCategory $category) => [
                        'label' => $category->label,
                        'url' => $category->url,
                    ]),

                'serviceCategories' => $footerCategories
                    ->where('type', 'service')
                    ->values()
                    ->map(fn (FooterCategory $category) => [
                        'label' => $category->label,
                        'url' => $category->url,
                    ]),

                'contacts' => [
                    [
                        'type' => 'phone',
                        'icon' => 'images/ikon telepon.jpeg',
                        'label' => $settings?->phone,
                        'url' => $settings?->phone
                            ? 'tel:' . $settings->phone
                            : null,
                    ],
                    [
                        'type' => 'whatsapp',
                        'icon' => 'images/ikon telepon.jpeg',
                        'label' => $settings?->whatsapp,
                        'url' => $settings?->whatsapp
                            ? 'https://wa.me/' . preg_replace('/\D/', '', $settings->whatsapp)
                            : null,
                    ],
                    [
                        'type' => 'email',
                        'icon' => 'images/ikon gmail.jpeg',
                        'label' => $settings?->email,
                        'url' => $settings?->email
                            ? 'mailto:' . $settings->email
                            : null,
                    ],
                    [
                        'type' => 'address',
                        'icon' => 'images/ikon maps.jpeg',
                        'label' => $settings?->address,
                        'url' => $settings?->address_url,
                    ],
                ],
            ],
        ];
    }

    private function isActivePage(string $url, string $activePage): bool
    {
        $activePages = [
            '/' => 'home',
            '/tentang-kami' => 'about',
            '/layanan' => 'services',
            '/galeri' => 'gallery',
            '/kontak' => 'contact',
        ];

        return ($activePages[$url] ?? null) === $activePage;
    }
}
