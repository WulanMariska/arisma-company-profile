<?php

namespace App\Services;

use App\Models\FooterCategory;
use App\Models\FooterLink;

class FooterContentService
{
    // =========================
    // QUICK LINKS
    // =========================

    public function getFooterLinks()
    {
        return FooterLink::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function storeFooterLink(array $data): FooterLink
    {
        $data['sort_order'] = (FooterLink::query()->max('sort_order') ?? 0) + 1;

        return FooterLink::query()->create($data);
    }

    public function updateFooterLink(int $id, array $data): FooterLink
    {
        $link = FooterLink::query()->findOrFail($id);
        $link->update($data);

        return $link;
    }

    public function toggleFooterLink(int $id): void
    {
        $link = FooterLink::query()->findOrFail($id);
        $link->update([
            'is_active' => ! $link->is_active,
        ]);
    }

    public function deleteFooterLink(int $id): void
    {
        FooterLink::query()->findOrFail($id)->delete();
    }

    // =========================
    // FOOTER CATEGORIES
    // =========================

    public function getFooterCategories()
    {
        return FooterCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function storeFooterCategory(string $type, array $data): FooterCategory
    {
        $lastOrder = FooterCategory::query()
            ->where('type', $type)
            ->max('sort_order');

        $data['type'] = $type;
        $data['sort_order'] = ($lastOrder ?? 0) + 1;

        return FooterCategory::query()->create($data);
    }

    public function updateFooterCategory(
        int $id,
        string $type,
        array $data
    ): FooterCategory {
        $category = FooterCategory::query()
            ->where('type', $type)
            ->findOrFail($id);

        $category->update($data);

        return $category;
    }

    public function toggleFooterCategory(int $id, string $type): void
    {
        $category = FooterCategory::query()
            ->where('type', $type)
            ->findOrFail($id);

        $category->update([
            'is_active' => ! $category->is_active,
        ]);
    }

    public function deleteFooterCategory(int $id, string $type): void
    {
        FooterCategory::query()
            ->where('type', $type)
            ->findOrFail($id)
            ->delete();
    }
}
