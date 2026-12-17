<?php

namespace App\Services;

use App\Models\ContactProcessStep;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ContactProcessStepService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return ContactProcessStep::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveSteps(): Collection
    {
        return ContactProcessStep::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?ContactProcessStep
    {
        return ContactProcessStep::query()->find($id);
    }

    public function store(array $data): ContactProcessStep
    {
        return ContactProcessStep::query()->create($data);
    }

    public function update(
        ContactProcessStep $step,
        array $data
    ): ContactProcessStep {
        $step->update($data);

        return $step;
    }

    public function toggleStatus(
        ContactProcessStep $step
    ): ContactProcessStep {
        $step->update([
            'is_active' => ! $step->is_active,
        ]);

        return $step;
    }

    public function delete(ContactProcessStep $step): void
    {
        $step->delete();
    }
}
