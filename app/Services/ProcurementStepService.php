<?php

namespace App\Services;

use App\Models\ProcurementStep;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProcurementStepService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return ProcurementStep::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveSteps(): Collection
    {
        return ProcurementStep::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?ProcurementStep
    {
        return ProcurementStep::query()->find($id);
    }

    public function store(array $data): ProcurementStep
    {
        $lastOrder = ProcurementStep::query()->max('sort_order');

        $data['sort_order'] = ($lastOrder ?? -1) + 1;

        return ProcurementStep::query()->create($data);
    }

    public function update(
        ProcurementStep $step,
        array $data
    ): ProcurementStep {
        unset($data['sort_order']);

        $step->update($data);

        return $step;
    }

    public function updateAll(array $steps): void
    {
        DB::transaction(function () use ($steps) {
            foreach ($steps as $data) {
                $step = ProcurementStep::query()
                    ->findOrFail($data['id']);

                $step->update([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'is_active' => $data['is_active'],
                ]);
            }
        });
    }

    public function delete(ProcurementStep $step): void
    {
        $step->delete();
    }
}
