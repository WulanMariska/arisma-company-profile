<?php

namespace App\Services;

use App\Models\AboutPageMission;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AboutPageMissionService
{
    public function getMissions(): array
    {
        $missions = AboutPageMission::query()
            ->where('type', 'mission')
            ->orderBy('sort_order')
            ->get();

        // Memisahkan data lama yang masih tergabung dalam satu baris.
        if ($missions->count() === 1) {
            $descriptions = $this->splitLegacyMissions(
                $missions->first()->description ?? ''
            );

            return $this->prepareMissionInputs($descriptions);
        }

        $descriptions = $missions
            ->take(4)
            ->pluck('description')
            ->values()
            ->all();

        return $this->prepareMissionInputs($descriptions);
    }

    public function getActiveMissions(): Collection
    {
        return AboutPageMission::query()
            ->where('type', 'mission')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();
    }

    public function getVision(): ?AboutPageMission
    {
        return AboutPageMission::query()
            ->where('type', 'vision')
            ->first();
    }

    public function updateVision(array $data): AboutPageMission
    {
        $vision = AboutPageMission::query()
            ->firstOrNew(['type' => 'vision']);

        $vision->fill([
            'title' => 'Visi',
            'description' => $data['description'],
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $vision->save();

        return $vision;
    }

    public function updateMissions(array $descriptions): void
    {
        DB::transaction(function () use ($descriptions) {
            $missions = AboutPageMission::query()
                ->where('type', 'mission')
                ->orderBy('sort_order')
                ->lockForUpdate()
                ->get();

            foreach (array_values($descriptions) as $index => $description) {
                $mission = $missions->get($index);

                if ($mission === null) {
                    $mission = new AboutPageMission();
                    $mission->type = 'mission';
                }

                $mission->fill([
                    'title' => 'Misi ' . ($index + 1),
                    'description' => $description,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);

                $mission->save();
            }

            // Menonaktifkan data misi tambahan jika sebelumnya ada.
            $missions->slice(4)->each(function ($mission) {
                $mission->update(['is_active' => false]);
            });
        });
    }

    private function splitLegacyMissions(string $description): array
    {
        $parts = preg_split(
            '/(?:^|\R)\s*[1-4]\.\s*/u',
            trim($description),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        return array_slice(
            array_map('trim', $parts ?: []),
            0,
            4
        );
    }

    private function prepareMissionInputs(array $descriptions): array
    {
        $inputs = [];

        for ($index = 0; $index < 4; $index++) {
            $mission = new AboutPageMission();

            $mission->title = 'Misi ' . ($index + 1);
            $mission->description = $descriptions[$index] ?? '';
            $mission->sort_order = $index + 1;
            $mission->is_active = true;

            $inputs[] = $mission;
        }

        return $inputs;
    }
}
