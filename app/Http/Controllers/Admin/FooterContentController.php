<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FooterCategoryRequest;
use App\Http\Requests\FooterLinkRequest;
use App\Services\FooterContentService;
use Illuminate\Http\RedirectResponse;

class FooterContentController extends Controller
{
    public function __construct(
        private FooterContentService $footerContentService
    ) {}

    // =========================
    // QUICK LINKS
    // =========================

    public function storeLink(
        FooterLinkRequest $request
    ): RedirectResponse {
        $this->footerContentService->storeFooterLink(
            $request->validated()
        );

        return back()->with('success', 'Quick Link berhasil ditambahkan.');
    }

    public function updateLink(
        FooterLinkRequest $request,
        int $id
    ): RedirectResponse {
        $this->footerContentService->updateFooterLink(
            $id,
            $request->validated()
        );

        return back()->with('success', 'Quick Link berhasil diperbarui.');
    }

    public function toggleLink(int $id): RedirectResponse
    {
        $this->footerContentService->toggleFooterLink($id);

        return back()->with('success', 'Status Quick Link berhasil diubah.');
    }

    public function destroyLink(int $id): RedirectResponse
    {
        $this->footerContentService->deleteFooterLink($id);

        return back()->with('success', 'Quick Link berhasil dihapus.');
    }

    // =========================
    // FOOTER CATEGORIES
    // =========================

    public function storeCategory(
        FooterCategoryRequest $request,
        string $type
    ): RedirectResponse {
        abort_unless(
            in_array($type, ['product', 'service'], true),
            404
        );

        $this->footerContentService->storeFooterCategory(
            $type,
            $request->validated()
        );

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(
        FooterCategoryRequest $request,
        string $type,
        int $id
    ): RedirectResponse {
        abort_unless(
            in_array($type, ['product', 'service'], true),
            404
        );

        $this->footerContentService->updateFooterCategory(
            $id,
            $type,
            $request->validated()
        );

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggleCategory(
        string $type,
        int $id
    ): RedirectResponse {
        abort_unless(
            in_array($type, ['product', 'service'], true),
            404
        );

        $this->footerContentService->toggleFooterCategory(
            $id,
            $type
        );

        return back()->with('success', 'Status kategori berhasil diubah.');
    }

    public function destroyCategory(
        string $type,
        int $id
    ): RedirectResponse {
        abort_unless(
            in_array($type, ['product', 'service'], true),
            404
        );

        $this->footerContentService->deleteFooterCategory(
            $id,
            $type
        );

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
