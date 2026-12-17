<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryRequest;
use App\Http\Requests\Admin\UpdateGalleryRequest;
use App\Http\Requests\Admin\UpdateGalleryPageSettingRequest;
use App\Models\Gallery;
use App\Services\GalleryPageSettingService;
use App\Services\GalleryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private GalleryService $galleryService,
        private GalleryPageSettingService $galleryPageSettingService
    ) {}

    /**
     * Halaman pengelolaan foto galeri.
     */
    public function index(): View
    {
        return view('admin.galleries.index', [
            'galleries' => $this->galleryService->paginate(),
        ]);
    }

    /**
     * Halaman tambah foto galeri.
     */
    public function create(): View
    {
        return view('admin.galleries.create');
    }

    /**
     * Halaman edit foto galeri.
     */
    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', [
            'gallery' => $gallery,
        ]);
    }

    /**
     * Halaman pengaturan Hero Galeri.
     */
    public function settings(): View
    {
        return view('admin.galleries.settings', [
            'settings' => $this->galleryPageSettingService->getSettings(),
        ]);
    }

    /**
     * Memperbarui pengaturan Hero Galeri.
     */
    public function updateSettings(
        UpdateGalleryPageSettingRequest $request
    ): RedirectResponse {
        $this->galleryPageSettingService->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.galleries.settings.edit')
            ->with('success', 'Pengaturan Hero Galeri berhasil diperbarui.');
    }

    /**
     * Menambahkan foto galeri.
     */
    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        $this->galleryService->store($request->validated());

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Memperbarui foto galeri.
     */
    public function update(
        UpdateGalleryRequest $request,
        Gallery $gallery
    ): RedirectResponse {
        $this->galleryService->update(
            $gallery,
            $request->validated()
        );

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Menghapus foto galeri.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->galleryService->delete($gallery);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
