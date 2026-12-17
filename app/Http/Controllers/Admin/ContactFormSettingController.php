<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContactFormServiceRequest;
use App\Http\Requests\Admin\UpdateContactFormServiceRequest;
use App\Http\Requests\Admin\UpdateContactFormSettingRequest;
use App\Models\ContactFormService;
use App\Services\ContactFormSettingService;
use App\Services\ContactFormService as ContactFormServiceManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ContactFormSettingController extends Controller
{
    public function __construct(
        private ContactFormSettingService $contactFormSettingService,
        private ContactFormServiceManager $contactFormService
    ) {}

    public function edit(): View
    {
        return view('admin.contact-form-settings.edit', [
            'settings' => $this->contactFormSettingService->getSettings(),
            'services' => $this->contactFormService->paginate(),
        ]);
    }

    public function update(
        UpdateContactFormSettingRequest $request
    ): RedirectResponse {
        try {
            $this->contactFormSettingService->update(
                $request->validated()
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pengaturan formulir gagal diperbarui.');
        }

        return redirect()
            ->route('admin.contact-form-settings.edit')
            ->with('success', 'Pengaturan formulir berhasil diperbarui.');
    }

    public function storeService(
        StoreContactFormServiceRequest $request
    ): RedirectResponse {
        try {
            $this->contactFormService->store($request->validated());
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Bidang layanan gagal ditambahkan.');
        }

        return back()->with('success', 'Bidang layanan berhasil ditambahkan.');
    }

    public function updateService(
        UpdateContactFormServiceRequest $request,
        ContactFormService $contactFormService
    ): RedirectResponse {
        try {
            $this->contactFormService->update(
                $contactFormService,
                $request->validated()
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Bidang layanan gagal diperbarui.');
        }

        return back()->with('success', 'Bidang layanan berhasil diperbarui.');
    }

    public function toggleServiceStatus(
        ContactFormService $contactFormService
    ): RedirectResponse {
        try {
            $this->contactFormService->toggleStatus($contactFormService);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Status bidang layanan gagal diubah.');
        }

        return back()->with('success', 'Status bidang layanan berhasil diubah.');
    }

    public function destroyService(
        ContactFormService $contactFormService
    ): RedirectResponse {
        try {
            $this->contactFormService->delete($contactFormService);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Bidang layanan gagal dihapus.');
        }

        return back()->with('success', 'Bidang layanan berhasil dihapus.');
    }
}
