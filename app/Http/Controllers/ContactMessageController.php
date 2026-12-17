<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Services\ContactMessageService;
use App\Services\GlobalSettingService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class ContactMessageController extends Controller
{
    public function __construct(
        private ContactMessageService $contactMessageService,
        private GlobalSettingService $globalSettingService
    ) {}

    public function store(
        StoreContactMessageRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        try {
            $this->contactMessageService->store($data);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pesan gagal disimpan. Silakan coba lagi.'
                );
        }

        $settings = $this->globalSettingService->getSettings();
        $whatsapp = preg_replace('/\D/', '', $settings?->whatsapp ?? '');

        if ($whatsapp === '') {
            return back()->with(
                'success',
                'Pesan berhasil disimpan. Namun nomor WhatsApp perusahaan belum tersedia.'
            );
        }

        $message = implode("\n", [
            'Halo PT. Arisma Smart Solution,',
            '',
            'Saya ingin menghubungi perusahaan.',
            '',
            'Nama: '.$data['name'],
            'Email: '.$data['email'],
            'Nomor WhatsApp: '.$data['whatsapp'],
            'Bidang Layanan: '.$data['service'],
            '',
            'Pesan:',
            $data['message'],
            '',
            'Terima kasih.',
        ]);

        $whatsappUrl = 'https://wa.me/'.$whatsapp
            .'?text='.urlencode($message);

        return redirect()->away($whatsappUrl);
    }
}
