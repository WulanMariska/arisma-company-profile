<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateServicePageSettingRequest;
use App\Services\ServicePageSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ServicePageSettingController extends Controller
{
    public function __construct(
        private ServicePageSettingService $servicePageSettingService
    ) {}

    public function edit(): View
    {
        $settings = $this->servicePageSettingService->getSettings();

        return view('admin.service-page-settings.edit', compact('settings'));
    }

    public function update(
        UpdateServicePageSettingRequest $request
    ): RedirectResponse {
        try {
            $this->servicePageSettingService->update(
                $request->validated()
            );

            return redirect()
                ->route('admin.service-page-settings.edit')
                ->with('success', 'Pengaturan halaman layanan berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pengaturan halaman layanan gagal diperbarui. Silakan coba lagi.');
        }
    }
}
