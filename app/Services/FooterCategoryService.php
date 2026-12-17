<?php

namespace App\Services;

use App\Models\FooterCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FooterCategoryService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return FooterCategory::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveCategories(): Collection
    {
        return FooterCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?FooterCategory
    {
        return FooterCategory::query()->find($id);
    }

    public function store(array $data): FooterCategory
    {
        return FooterCategory::query()->create($data);
    }

    public function update(
        FooterCategory $footerCategory,
        array $data
    ): FooterCategory {
        $footerCategory->update($data);

        return $footerCategory;
    }

    public function delete(FooterCategory $footerCategory): void
    {
        $footerCategory->delete();
    }
}
