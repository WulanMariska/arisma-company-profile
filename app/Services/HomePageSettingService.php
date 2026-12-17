<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\HomePageSetting;
use Illuminate\Http\UploadedFile;

class HomePageSettingService
{
    public function getSettings(): HomePageSetting
    {
        return HomePageSetting::query()->firstOrNew();
    }

    public function update(array $data): HomePageSetting
    {
        $settings = HomePageSetting::query()->firstOrNew();

        $heroImage = $data['hero_image'] ?? null;

        unset($data['hero_image']);

        $oldImage = $settings->hero_image;
        $newImage = null;

        if ($heroImage instanceof UploadedFile) {
            $newImage = UploadHelper::upload(
                $heroImage,
                'home-page'
            );

            $data['hero_image'] = $newImage;
        }

        try {
            $settings->fill($data);
            $settings->save();

            if ($newImage !== null && $oldImage !== null) {
                UploadHelper::delete($oldImage);
            }

            return $settings;
        } catch (\Throwable $exception) {
            if ($newImage !== null) {
                UploadHelper::delete($newImage);
            }

            throw $exception;
        }
    }
}
