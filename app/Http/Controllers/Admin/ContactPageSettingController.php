<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContactProcessStepRequest;
use App\Http\Requests\Admin\UpdateContactPageSettingRequest;
use App\Http\Requests\Admin\UpdateContactProcessStepRequest;
use App\Models\ContactProcessStep;
use App\Services\ContactPageSettingService;
use App\Services\ContactProcessStepService;
use App\Services\GlobalSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ContactPageSettingController extends Controller
{
    public function __construct(
        private ContactPageSettingService $contactPageSettingService,
        private ContactProcessStepService $contactProcessStepService,
        private GlobalSettingService $globalSettingService
    ) {}

    public function edit(): View
    {
        return view('admin.contact-page-settings.edit', [
            'settings' => $this->contactPageSettingService->getSettings(),
            'globalSettings' => $this->globalSettingService->getSettings(),
            'processSteps' => $this->contactProcessStepService->paginate(),
        ]);
    }

    // ==========================================
    // PENGATURAN HERO DAN INFORMASI KONTAK
    // ==========================================

    public function update(
        UpdateContactPageSettingRequest $request
    ): RedirectResponse {
        try {
            $data = $request->validated();

            // Pisahkan data informasi kontak
            $contactData = [
                'whatsapp' => $data['whatsapp'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'address_url' => $data['address_url'] ?? null,
            ];

            // Hapus data kontak agar tidak masuk ke tabel ContactPageSetting
            unset(
                $data['whatsapp'],
                $data['phone'],
                $data['address'],
                $data['address_url']
            );

            // Simpan pengaturan Hero
            $this->contactPageSettingService->update($data);

            // Simpan informasi kontak perusahaan
            $this->globalSettingService->update($contactData);

            return $this->success(
                'Pengaturan Informasi Kontak berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengaturan Informasi Kontak gagal diperbarui. Silakan coba lagi.'
                );
        }
    }

    // ==========================================
    // TAMBAH TAHAPAN PROSES
    // ==========================================

    public function storeStep(
        StoreContactProcessStepRequest $request
    ): RedirectResponse {
        try {
            $this->contactProcessStepService->store(
                $request->validated()
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Tahapan proses gagal ditambahkan.');
        }

        return back()->with('success', 'Tahapan proses berhasil ditambahkan.');
    }

    // ==========================================
    // PERBARUI TAHAPAN PROSES
    // ==========================================

    public function updateStep(
        UpdateContactProcessStepRequest $request,
        ContactProcessStep $step
    ): RedirectResponse {
        try {
            $this->contactProcessStepService->update(
                $step,
                $request->validated()
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Tahapan proses gagal diperbarui.');
        }

        return back()->with('success', 'Tahapan proses berhasil diperbarui.');
    }

    // ==========================================
    // AKTIF / NONAKTIF TAHAPAN
    // ==========================================

    public function toggleStepStatus(
        ContactProcessStep $step
    ): RedirectResponse {
        try {
            $this->contactProcessStepService->toggleStatus($step);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Status tahapan gagal diubah.');
        }

        return back()->with('success', 'Status tahapan berhasil diubah.');
    }

    // ==========================================
    // HAPUS TAHAPAN PROSES
    // ==========================================

    public function destroyStep(
        ContactProcessStep $step
    ): RedirectResponse {
        try {
            $this->contactProcessStepService->delete($step);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Tahapan proses gagal dihapus.');
        }

        return back()->with('success', 'Tahapan proses berhasil dihapus.');
    }

    // ==========================================
    // REDIRECT BERHASIL
    // ==========================================

    private function success(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.contact-page-settings.edit')
            ->with('success', $message);
    }
}
