<?php

namespace App\Services;

use App\Models\NavigationLink;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class NavigationLinkService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return NavigationLink::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveLinks(): Collection
    {
        return NavigationLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?NavigationLink
    {
        return NavigationLink::query()->find($id);
    }

    public function store(array $data): NavigationLink
    {
        return NavigationLink::query()->create($data);
    }

    public function update(
        NavigationLink $navigationLink,
        array $data
    ): NavigationLink {
        $navigationLink->update($data);

        return $navigationLink;
    }

    public function delete(NavigationLink $navigationLink): void
    {
        $navigationLink->delete();
    }
}
