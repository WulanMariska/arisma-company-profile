<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\ContactPageSetting;
use Illuminate\Http\UploadedFile;

class ContactPageSettingService
{
    public function getSettings(): ?ContactPageSetting
    {
        return ContactPageSetting::query()->first();
    }

    public function update(array $data): ContactPageSetting
    {
        $settings = ContactPageSetting::query()->firstOrNew();

        $heroImage = $data['hero_image'] ?? null;
        $oldHeroImage = $settings->hero_image;

        unset($data['hero_image']);

        if ($heroImage instanceof UploadedFile) {
            $data['hero_image'] = UploadHelper::upload(
                $heroImage,
                'contact'
            );
        }

        $settings->fill($data);
        $settings->save();

        if ($heroImage instanceof UploadedFile) {
            UploadHelper::delete($oldHeroImage);
        }

        return $settings;
    }
}
