<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceDetailContent;

class ServiceDetailContentService
{
    public function getByService(Service $service): ?ServiceDetailContent
    {
        return ServiceDetailContent::query()
            ->where('service_id', $service->id)
            ->first();
    }

    public function save(
        Service $service,
        array $data
    ): ServiceDetailContent {
        return ServiceDetailContent::query()->updateOrCreate(
            [
                'service_id' => $service->id,
            ],
            $data
        );
    }

    public function update(
        Service $service,
        array $data
    ): ServiceDetailContent {
        return $this->save($service, $data);
    }
}
