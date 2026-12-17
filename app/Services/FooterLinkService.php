<?php

namespace App\Services;

use App\Models\FooterLink;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FooterLinkService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return FooterLink::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveLinks(): Collection
    {
        return FooterLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?FooterLink
    {
        return FooterLink::query()->find($id);
    }

    public function store(array $data): FooterLink
    {
        return FooterLink::query()->create($data);
    }

    public function update(FooterLink $footerLink, array $data): FooterLink
    {
        $footerLink->update($data);

        return $footerLink;
    }

    public function delete(FooterLink $footerLink): void
    {
        $footerLink->delete();
    }
}
