<?php

namespace App\Services;

use App\Models\ContactFormService as ContactFormServiceModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactFormService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return ContactFormServiceModel::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function getActiveServices()
    {
        return ContactFormServiceModel::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function find(int $id): ?ContactFormServiceModel
    {
        return ContactFormServiceModel::query()->find($id);
    }

    public function store(array $data): ContactFormServiceModel
    {
        return ContactFormServiceModel::query()->create($data);
    }

    public function update(
        ContactFormServiceModel $service,
        array $data
    ): ContactFormServiceModel {
        $service->update($data);

        return $service;
    }

    public function toggleStatus(
        ContactFormServiceModel $service
    ): ContactFormServiceModel {
        $service->update([
            'is_active' => ! $service->is_active,
        ]);

        return $service;
    }

    public function delete(ContactFormServiceModel $service): void
    {
        $service->delete();
    }
}
