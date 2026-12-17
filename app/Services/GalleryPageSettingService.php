<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\GalleryPageSetting;
use Illuminate\Http\UploadedFile;

class GalleryPageSettingService
{
    public function getSettings(): ?GalleryPageSetting
    {
        return GalleryPageSetting::query()->first();
    }

    public function update(array $data): GalleryPageSetting
    {
        $settings = GalleryPageSetting::query()->firstOrNew();

        $heroImage = $data['hero_image'] ?? null;

        unset($data['hero_image']);

        // Mengubah data JSON warna per kata menjadi array.
        if (isset($data['hero_title_color_segments'])) {
            $data['hero_title_color_segments'] = json_decode(
                $data['hero_title_color_segments'],
                true
            ) ?? [];
        }

        // Upload gambar Hero baru jika tersedia.
        if ($heroImage instanceof UploadedFile) {
            $oldImage = $settings->hero_image;

            $data['hero_image'] = UploadHelper::upload(
                $heroImage,
                'gallery-page'
            );

            $settings->fill($data);
            $settings->save();

            // Hapus gambar lama setelah gambar baru tersimpan.
            UploadHelper::delete($oldImage);

            return $settings;
        }

        // Simpan pengaturan tanpa mengganti gambar.
        $settings->fill($data);
        $settings->save();

        return $settings;
    }
}
