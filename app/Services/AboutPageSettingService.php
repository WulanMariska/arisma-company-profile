<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\AboutPageSetting;
use Illuminate\Http\UploadedFile;
use Throwable;

class AboutPageSettingService
{
    public function getSettings(): ?AboutPageSetting
    {
        return AboutPageSetting::query()->first();
    }

    public function update(array $data): AboutPageSetting
    {
        $settings = AboutPageSetting::query()->firstOrNew();

        $imageFields = [
            'hero_image',
            'vision_mission_image',
        ];

        $oldImages = [];
        $newImages = [];

        foreach ($imageFields as $field) {
            $image = $data[$field] ?? null;

            unset($data[$field]);

            if (! $image instanceof UploadedFile) {
                continue;
            }

            $oldImages[$field] = $settings->{$field};

            $newImages[$field] = UploadHelper::upload(
                $image,
                'about-page'
            );
        }

        try {
            foreach ($newImages as $field => $path) {
                $data[$field] = $path;
            }

            $settings->fill($data);
            $settings->save();
        } catch (Throwable $e) {
            foreach ($newImages as $path) {
                UploadHelper::delete($path);
            }

            throw $e;
        }

        foreach ($oldImages as $path) {
            UploadHelper::delete($path);
        }

        return $settings;
    }
}
