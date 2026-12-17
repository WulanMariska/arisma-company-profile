<?php

namespace App\Services;

use App\Models\AboutPageMission;
use App\Models\AboutPageSetting;
use App\Models\AboutPageStatistic;
use App\Models\AboutPageValue;
use App\Models\ProcurementStep;

class AboutPageService
{
    public function __construct(
        private PublicLayoutService $publicLayoutService
    ) {}

    public function getAboutPageData(): array
    {
        $settings = AboutPageSetting::query()->first();

        $statistics = AboutPageStatistic::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $missions = AboutPageMission::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $values = AboutPageValue::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $procurementSteps = ProcurementStep::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $vision = $missions->firstWhere('type', 'vision');

        $title = $settings?->hero_title ?? '';
        $titleColor = $settings?->hero_title_color ?? '#FFFFFF';
        $titleAccentColor = $settings?->hero_title_accent_color ?? '#18366F';
        $titleColorSegments = $settings?->hero_title_color_segments ?? [];

        return array_merge(
            $this->publicLayoutService->getLayoutData('about'),
            [
                'hero' => [
                    'image' => $settings?->hero_image
                        ? asset('storage/'.$settings->hero_image)
                        : null,

                    'title' => $title,
                    'description' => $settings?->hero_description,
                    'titleSize' => $settings?->hero_title_size ?? 48,
                    'titleAlignment' => $settings?->hero_title_alignment ?? 'left',
                    'titleColor' => $titleColor,
                    'titleAccentColor' => $titleAccentColor,
                    'titleColorSegments' => $titleColorSegments,

                    // Hasil pengolahan warna judul Hero untuk ditampilkan Blade.
                    'titleParts' => $this->buildTitleParts(
                        $title,
                        $titleColor,
                        $titleAccentColor,
                        $titleColorSegments
                    ),

                    'statistics' => $statistics->map(
                        fn (AboutPageStatistic $statistic) => [
                            'value' => $statistic->value,
                            'label' => $statistic->label,
                        ]
                    ),
                ],

                'visionMission' => [
                    'image' => 'images/jabat tangan.jpeg',
                    'vision' => $vision?->description,
                    'missions' => $missions
                        ->where('type', 'mission')
                        ->values()
                        ->map(fn (AboutPageMission $mission) => $mission->description),
                ],

                'values' => $values->map(
                    fn (AboutPageValue $value) => [
                        'title' => $value->title,
                        'description' => $value->description,
                        'icon' => $value->icon,
                    ]
                ),

                'procurementSteps' => $procurementSteps
                    ->values()
                    ->map(fn (ProcurementStep $step, int $index) => [
                        'number' => str_pad(
                            (string) ($index + 1),
                            2,
                            '0',
                            STR_PAD_LEFT
                        ),
                        'title' => $step->title,
                        'description' => $step->description,
                        'icon' => $step->icon,
                    ]),
            ]
        );
    }

    /**
     * Mengolah judul Hero menjadi beberapa bagian berdasarkan pengaturan warna.
     */
    private function buildTitleParts(
        string $title,
        string $titleColor,
        string $titleAccentColor,
        array $segments
    ): array {
        $parts = [];
        $position = 0;
        $titleLength = mb_strlen($title);

        foreach ($segments as $segment) {
            $start = $segment['start'];
            $end = $segment['end'];

            if ($start > $position) {
                $parts[] = [
                    'text' => mb_substr(
                        $title,
                        $position,
                        $start - $position
                    ),
                    'color' => $titleColor,
                ];
            }

            $parts[] = [
                'text' => mb_substr(
                    $title,
                    $start,
                    $end - $start
                ),
                'color' => $segment['color'] === 'second'
                    ? $titleAccentColor
                    : $titleColor,
            ];

            $position = $end;
        }

        if ($position < $titleLength) {
            $parts[] = [
                'text' => mb_substr($title, $position),
                'color' => $titleColor,
            ];
        }

        return $parts;
    }
}
