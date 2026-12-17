<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\GlobalSetting;
use Illuminate\Http\UploadedFile;

class GlobalSettingService
{
    public function getSettings(): ?GlobalSetting
    {
        return GlobalSetting::query()->first();
    }

    public function update(array $data): GlobalSetting
    {
        $settings = GlobalSetting::query()->firstOrNew();

        $logo = $data['logo'] ?? null;
        $ctaImage = $data['cta_image'] ?? null;

        $oldLogo = $settings->logo;
        $oldCtaImage = $settings->cta_image;

        unset($data['logo'], $data['cta_image']);

        if ($logo instanceof UploadedFile) {
            $data['logo'] = UploadHelper::upload(
                $logo,
                'global-settings'
            );
        }

        if ($ctaImage instanceof UploadedFile) {
            $data['cta_image'] = UploadHelper::upload(
                $ctaImage,
                'global-settings'
            );
        }

        $settings->fill($data);
        $settings->save();

        if ($logo instanceof UploadedFile) {
            UploadHelper::delete($oldLogo);
        }

        if ($ctaImage instanceof UploadedFile) {
            UploadHelper::delete($oldCtaImage);
        }

        return $settings;
    }
}
