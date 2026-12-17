<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceDetailItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ServiceDetailItemService
{
    public function paginate(
        Service $service,
        int $perPage = 10
    ): LengthAwarePaginator {
        return ServiceDetailItem::query()
            ->where('service_id', $service->id)
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveItems(Service $service): Collection
    {
        return ServiceDetailItem::query()
            ->where('service_id', $service->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getAllItems(Service $service): Collection
    {
        return ServiceDetailItem::query()
            ->where('service_id', $service->id)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?ServiceDetailItem
    {
        return ServiceDetailItem::query()->find($id);
    }

    public function store(
        Service $service,
        array $data
    ): ServiceDetailItem {
        $data['service_id'] = $service->id;

        return ServiceDetailItem::query()->create($data);
    }

    public function update(
        ServiceDetailItem $item,
        array $data
    ): ServiceDetailItem {
        $item->update($data);

        return $item;
    }

    public function syncItems(Service $service, array $items): void
    {
        foreach ($items as $itemData) {
            $service->detailItems()->updateOrCreate(
                [
                    'sort_order' => $itemData['sort_order'],
                ],
                [
                    'title' => $itemData['title'],
                    'description' => $itemData['description'] ?? null,
                    'is_active' => $itemData['is_active'],
                ]
            );
        }
    }

    public function delete(ServiceDetailItem $item): void
    {
        $item->delete();
    }
}
