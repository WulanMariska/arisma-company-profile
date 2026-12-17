<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\ServicePageSetting;
use Illuminate\Http\UploadedFile;

class ServicePageSettingService
{
    public function getSettings(): ?ServicePageSetting
    {
        return ServicePageSetting::query()->first();
    }

    public function update(array $data): ServicePageSetting
    {
        $settings = ServicePageSetting::query()->firstOrNew();

        $heroImage = $data['hero_image'] ?? null;

        unset($data['hero_image']);

        if ($heroImage instanceof UploadedFile) {
            $oldImage = $settings->hero_image;

            $data['hero_image'] = UploadHelper::upload(
                $heroImage,
                'service-page'
            );

            $settings->fill($data);
            $settings->save();

            UploadHelper::delete($oldImage);

            return $settings;
        }

        $settings->fill($data);
        $settings->save();

        return $settings;
    }
}
