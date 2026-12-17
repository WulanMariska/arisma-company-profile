<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomePageFeatureRequest;
use App\Services\HomePageFeatureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class HomePageFeatureController extends Controller
{
    public function __construct(
        private HomePageFeatureService $homePageFeatureService
    ) {}

    public function index(): RedirectResponse
    {
        return redirect()->route('admin.home-page-content.edit');
    }

    public function create(): View
    {
        return view('admin.home-page.create-feature');
    }

    public function store(
        UpdateHomePageFeatureRequest $request
    ): RedirectResponse {
        try {
            $this->homePageFeatureService->store(
                $request->validated()
            );

            return redirect()
                ->route('admin.home-page-content.edit')
                ->with('success', 'Keunggulan berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Keunggulan gagal ditambahkan.');
        }
    }

    public function edit(int $home_page_feature): View
    {
        $feature = $this->homePageFeatureService->findOrFail(
            $home_page_feature
        );

        return view('admin.home-page.edit-feature', compact('feature'));
    }

    public function update(
        UpdateHomePageFeatureRequest $request,
        int $home_page_feature
    ): RedirectResponse {
        $feature = $this->homePageFeatureService->findOrFail(
            $home_page_feature
        );

        try {
            $this->homePageFeatureService->update(
                $feature,
                $request->validated()
            );

            return redirect()
                ->route('admin.home-page-content.edit')
                ->with('success', 'Keunggulan berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Keunggulan gagal diperbarui.');
        }
    }

    public function destroy(int $home_page_feature): RedirectResponse
    {
        $feature = $this->homePageFeatureService->findOrFail(
            $home_page_feature
        );

        try {
            $this->homePageFeatureService->delete($feature);

            return redirect()
                ->route('admin.home-page-content.edit')
                ->with('success', 'Keunggulan berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Keunggulan gagal dihapus.');
        }
    }
}
