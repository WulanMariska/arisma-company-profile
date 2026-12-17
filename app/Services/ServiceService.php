<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class ServiceService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Service::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function countAll(): int
    {
        return Service::query()->count();
    }

    public function getActiveServices(): Collection
    {
        return Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?Service
    {
        return Service::query()->find($id);
    }

    public function findBySlug(string $slug): ?Service
    {
        return Service::query()
            ->where('slug', $slug)
            ->first();
    }

    public function store(array $data): Service
    {
        $image = $data['image'] ?? null;
        $contentData = $this->extractContentData($data);
        $items = $data['items'];

        unset($data['image'], $data['items']);

        $uploadedImage = $this->uploadImage($image, $data);

        try {
            return DB::transaction(function () use ($data, $contentData, $items) {
                $service = Service::query()->create($data);

                $service->detailContent()->create($contentData);

                $this->createItems($service, $items);

                return $service;
            });
        } catch (Throwable $exception) {
            if ($uploadedImage) {
                UploadHelper::delete($uploadedImage);
            }

            throw $exception;
        }
    }

    public function update(Service $service, array $data): Service
    {
        $image = $data['image'] ?? null;
        $contentData = $this->extractContentData($data);
        $items = $data['items'];

        unset($data['image'], $data['items']);

        $oldImage = $service->image;
        $newImage = $this->uploadImage($image, $data);

        try {
            DB::transaction(function () use ($service, $data, $contentData, $items) {
                $service->update($data);

                $service->detailContent()->updateOrCreate(
                    ['service_id' => $service->id],
                    $contentData
                );

                $this->syncItems($service, $items);
            });

            if ($newImage) {
                UploadHelper::delete($oldImage);
            }

            return $service->fresh(['detailContent', 'detailItems']);
        } catch (Throwable $exception) {
            if ($newImage) {
                UploadHelper::delete($newImage);
            }

            throw $exception;
        }
    }

    public function formatHeroTitleSegments(
        string $title,
        array $segments,
        string $firstColor,
        string $secondColor
    ): array {
        $titleLength = mb_strlen($title);
        $segments = $this->getValidSegments($segments, $titleLength);

        $formattedSegments = [];
        $position = 0;

        foreach ($segments as $segment) {
            $start = (int) $segment['start'];
            $end = (int) $segment['end'];

            if ($start < $position) {
                continue;
            }

            $this->appendTitleSegment(
                $formattedSegments,
                mb_substr($title, $position, $start - $position),
                null
            );

            $color = $segment['color'] === 'first'
                ? $firstColor
                : $secondColor;

            $this->appendTitleSegment(
                $formattedSegments,
                mb_substr($title, $start, $end - $start),
                $color
            );

            $position = $end;
        }

        $this->appendTitleSegment(
            $formattedSegments,
            mb_substr($title, $position),
            null
        );

        return $formattedSegments;
    }

    private function getValidSegments(array $segments, int $titleLength): array
    {
        $validSegments = array_filter($segments, function ($segment) use ($titleLength) {
            return is_array($segment)
                && isset($segment['start'], $segment['end'], $segment['color'])
                && is_numeric($segment['start'])
                && is_numeric($segment['end'])
                && (int) $segment['start'] >= 0
                && (int) $segment['end'] > (int) $segment['start']
                && (int) $segment['end'] <= $titleLength
                && in_array($segment['color'], ['first', 'second'], true);
        });

        usort(
            $validSegments,
            fn (array $first, array $second) =>
                (int) $first['start'] <=> (int) $second['start']
        );

        return $validSegments;
    }

    private function appendTitleSegment(
        array &$formattedSegments,
        string $text,
        ?string $color
    ): void {
        if ($text === '') {
            return;
        }

        $formattedSegments[] = [
            'text' => $text,
            'color' => $color,
        ];
    }

    private function uploadImage(
        mixed $image,
        array &$data
    ): ?string {
        if (!$image instanceof UploadedFile) {
            return null;
        }

        $uploadedImage = UploadHelper::upload($image, 'services');
        $data['image'] = $uploadedImage;

        return $uploadedImage;
    }

    private function createItems(Service $service, array $items): void
    {
        $service->detailItems()->createMany(
            array_map(fn ($item) => [
                'title' => '',
                'description' => $item['description'],
                'sort_order' => $item['sort_order'],
                'is_active' => $item['is_active'],
            ], $items)
        );
    }

    private function syncItems(Service $service, array $items): void
    {
        $savedIds = [];

        foreach ($items as $itemData) {
            $itemId = $itemData['id'] ?? null;

            if ($itemId) {
                $item = $service->detailItems()
                    ->whereKey($itemId)
                    ->firstOrFail();

                $item->update([
                    'title' => $item->title,
                    'description' => $itemData['description'],
                    'sort_order' => $itemData['sort_order'],
                    'is_active' => $itemData['is_active'],
                ]);
            } else {
                $item = $service->detailItems()->create([
                    'title' => '',
                    'description' => $itemData['description'],
                    'sort_order' => $itemData['sort_order'],
                    'is_active' => $itemData['is_active'],
                ]);
            }

            $savedIds[] = $item->id;
        }

        $service->detailItems()
            ->whereNotIn('id', $savedIds)
            ->delete();
    }

    private function extractContentData(array $data): array
    {
        return [
            'content_title' => $data['content_title'],
            'content_description' => $data['content_description'] ?? null,

            'commitment_title' => $data['commitment_title'] ?? null,
            'commitment_description' => $data['commitment_description'] ?? null,

            'coverage_title' => $data['coverage_title'],
            'coverage_description' => $data['coverage_description'] ?? null,

            'hero_title_size' => $data['hero_title_size'] ?? 48,
            'hero_title_alignment' => $data['hero_title_alignment'] ?? 'left',
            'hero_title_color' => $data['hero_title_color'] ?? '#FFFFFF',
            'hero_title_accent_color' => $data['hero_title_accent_color'] ?? '#18366F',
            'hero_title_color_segments' => $data['hero_title_color_segments'] ?? [],
        ];
    }

    public function delete(Service $service): void
    {
        $image = $service->image;

        $service->delete();

        if ($image) {
            UploadHelper::delete($image);
        }
    }
}
