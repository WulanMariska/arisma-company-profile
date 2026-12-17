<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CtaSettingRequest;
use App\Http\Requests\FooterSettingRequest;
use App\Models\GlobalSetting;
use App\Services\GlobalSettingService;
use App\Services\FooterContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GlobalSettingController extends Controller
{
    public function __construct(
        private GlobalSettingService $globalSettingService,
        private FooterContentService $footerContentService
    ) {}

    public function editCta(): View
    {
        return view('admin.global-settings.cta', [
            'settings' => $this->globalSettingService->getSettings()
                ?? new GlobalSetting(),
        ]);
    }

    public function updateCta(
        CtaSettingRequest $request
    ): RedirectResponse {
        $this->globalSettingService->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.global-settings.cta.edit')
            ->with('success', 'Pengaturan CTA berhasil diperbarui.');
    }

    public function editFooter(): View
    {
        return view('admin.global-settings.footer', [
            'settings' => $this->globalSettingService->getSettings()
                ?? new GlobalSetting(),

            'footerLinks' => $this->footerContentService->getFooterLinks(),

            'productCategories' => $this->footerContentService
                ->getFooterCategories()
                ->where('type', 'product')
                ->values(),

            'serviceCategories' => $this->footerContentService
                ->getFooterCategories()
                ->where('type', 'service')
                ->values(),
        ]);
    }

    public function updateFooter(
        FooterSettingRequest $request
    ): RedirectResponse {
        $this->globalSettingService->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.global-settings.footer.edit')
            ->with('success', 'Pengaturan Footer berhasil diperbarui.');
    }
}
