<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PriceRequestSettingRequest;
use App\Services\PriceRequestSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PriceRequestSettingController extends Controller
{
    public function __construct(
        private PriceRequestSettingService $priceRequestSettingService
    ) {}

    public function edit(): View
    {
        return view('admin.price-request-settings.edit', [
            'settings' => $this->priceRequestSettingService->getSettings(),
        ]);
    }

    public function update(
        PriceRequestSettingRequest $request
    ): RedirectResponse {
        $this->priceRequestSettingService->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.price-request-settings.edit')
            ->with('success', 'Pengaturan Card Permintaan Harga berhasil diperbarui.');
    }
}
