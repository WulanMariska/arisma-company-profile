<?php

namespace App\Services;

use App\Models\ContactFormSetting;

class ContactFormSettingService
{
    public function getSettings(): ContactFormSetting
    {
        return ContactFormSetting::query()->first()
            ?? new ContactFormSetting([
                'form_title' => 'Kirim Pesan',
                'form_description' => 'Isi formulir di bawah, kami akan segera menghubungi Anda.',
                'name_label' => 'Nama lengkap',
                'name_placeholder' => 'Nama Anda',
                'email_label' => 'Email',
                'email_placeholder' => 'nama@email.com',
                'whatsapp_label' => 'Nomor WhatsApp',
                'whatsapp_placeholder' => 'Nomor WhatsApp Anda',
                'service_label' => 'Bidang layanan',
                'service_placeholder' => 'Pilih bidang layanan',
                'message_label' => 'Pesan',
                'message_placeholder' => 'Jelaskan kebutuhan dan spesifikasi yang Anda perlukan',
                'submit_button_text' => 'Kirim Pesan',
            ]);
    }

    public function update(array $data): ContactFormSetting
    {
        $settings = ContactFormSetting::query()->firstOrNew();

        $settings->fill($data);
        $settings->save();

        return $settings;
    }
}
