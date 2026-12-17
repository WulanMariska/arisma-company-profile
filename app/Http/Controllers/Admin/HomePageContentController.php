<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomePageContentRequest;
use App\Services\HomePageFeatureService;
use App\Services\HomePageSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class HomePageContentController extends Controller
{
    public function __construct(
        private HomePageSettingService $homePageSettingService,
        private HomePageFeatureService $homePageFeatureService
    ) {
    }

  public function edit(): View
    {
        $settings = $this->homePageSettingService->getSettings();
        $features = $this->homePageFeatureService->paginate();

        return view('admin.home-page.index', compact(
            'settings',
            'features'
        ));
    }

    public function update(
        UpdateHomePageContentRequest $request
    ): RedirectResponse {
        try {
            $this->homePageSettingService->update(
                $request->validated()
            );

            return redirect()
                ->route('admin.home-page-content.edit')
                ->with('success', 'Pengaturan Beranda berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Pengaturan Beranda gagal diperbarui. Silakan coba lagi.');
        }
    }
}
