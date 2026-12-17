<?php

namespace App\Services;

use App\Models\PriceRequestSetting;

class PriceRequestSettingService
{
    public function getSettings(): PriceRequestSetting
    {
        return PriceRequestSetting::query()->firstOrCreate(
            [],
            [
                'label' => 'PERMINTAAN HARGA',
                'title' => 'Butuh Penawaran untuk Layanan Ini?',
                'description' => 'Konsultasikan volume dan spesifikasi unit yang dibutuhkan. Tim kami segera menyusun penawaran resmi.',
                'primary_button_text' => 'Hubungi Kami',
                'primary_button_link' => '/kontak',
                'secondary_button_text' => 'Isi Formulir Kontak',
                'secondary_button_link' => '/kontak',
            ]
        );
    }

    public function update(array $data): PriceRequestSetting
    {
        $settings = PriceRequestSetting::query()->firstOrCreate([]);

        $settings->fill($data);
        $settings->save();

        return $settings;
    }
}
