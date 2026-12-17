<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomePageSettingRequest;
use App\Services\HomePageSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class HomePageController extends Controller
{
    public function __construct(
        private HomePageSettingService $homePageSettingService
    ) {}

    public function edit(): View
    {
        $settings = $this->homePageSettingService->getSettings();

        return view('admin.home-page-settings.edit', compact('settings'));
    }

    public function update(
        UpdateHomePageSettingRequest $request
    ): RedirectResponse {
        try {
            $this->homePageSettingService->update(
                $request->validated()
            );

            return redirect()
                ->route('admin.home-page-settings.edit')
                ->with('success', 'Pengaturan halaman Beranda berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pengaturan halaman Beranda gagal diperbarui. Silakan coba lagi.');
        }
    }
}
