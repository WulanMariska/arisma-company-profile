<?php

namespace App\Services;

use App\Models\AboutPageStatistic;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AboutPageStatisticService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return AboutPageStatistic::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveStatistics(): Collection
    {
        return AboutPageStatistic::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?AboutPageStatistic
    {
        return AboutPageStatistic::query()->find($id);
    }

    public function store(array $data): AboutPageStatistic
    {
        return AboutPageStatistic::query()->create($data);
    }

    public function update(
        AboutPageStatistic $statistic,
        array $data
    ): AboutPageStatistic {
        $statistic->update($data);

        return $statistic;
    }

    public function delete(AboutPageStatistic $statistic): void
    {
        $statistic->delete();
    }
}
