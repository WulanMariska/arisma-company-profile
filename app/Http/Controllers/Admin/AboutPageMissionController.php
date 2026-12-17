<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAboutPageMissionRequest;
use App\Http\Requests\Admin\UpdateAboutPageMissionRequest;
use App\Http\Requests\Admin\UpdateAboutPageVisionRequest;
use App\Models\AboutPageMission;
use App\Services\AboutPageMissionService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class AboutPageMissionController extends Controller
{
    public function __construct(
        private AboutPageMissionService $aboutPageMissionService
    ) {}

    public function updateVision(
        UpdateAboutPageVisionRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageMissionService->updateVision(
                $request->validated()
            );

            return redirect()
                ->route('admin.about-page-settings.edit')
                ->with('success', 'Visi berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Visi gagal diperbarui. Silakan coba lagi.');
        }
    }

    public function store(
        StoreAboutPageMissionRequest $request
    ): RedirectResponse {
        try {
            $this->aboutPageMissionService->store(
                $request->validated()
            );

            return redirect()
                ->route('admin.about-page-settings.edit')
                ->with('success', 'Misi berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Misi gagal ditambahkan. Silakan coba lagi.');
        }
    }

    public function update(
        UpdateAboutPageMissionRequest $request,
        AboutPageMission $mission
    ): RedirectResponse {
        try {
            $this->aboutPageMissionService->update(
                $mission,
                $request->validated()
            );

            return redirect()
                ->route('admin.about-page-settings.edit')
                ->with('success', 'Misi berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Misi gagal diperbarui. Silakan coba lagi.');
        }
    }

    public function destroy(
        AboutPageMission $mission
    ): RedirectResponse {
        try {
            $this->aboutPageMissionService->delete($mission);

            return redirect()
                ->route('admin.about-page-settings.edit')
                ->with('success', 'Misi berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Misi gagal dihapus. Silakan coba lagi.');
        }
    }
}
