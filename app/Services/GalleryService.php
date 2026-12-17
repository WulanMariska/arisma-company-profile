<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\Gallery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class GalleryService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Gallery::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function countAll(): int
    {
        return Gallery::query()->count();
    }

    public function getActiveGalleries()
    {
        return Gallery::query()
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    public function find(int $id): ?Gallery
    {
        return Gallery::query()->find($id);
    }

    public function store(array $data): Gallery
    {
        $image = $data['image'] ?? null;

        unset($data['image'], $data['sort_order']);

        if ($image instanceof UploadedFile) {
            $data['image'] = UploadHelper::upload(
                $image,
                'galleries'
            );
        }

        return Gallery::query()->create($data);
    }

    public function update(Gallery $gallery, array $data): Gallery
    {
        $image = $data['image'] ?? null;

        unset($data['image'], $data['sort_order']);

        if ($image instanceof UploadedFile) {
            $oldImage = $gallery->image;

            $newImage = UploadHelper::upload(
                $image,
                'galleries'
            );

            $data['image'] = $newImage;

            $gallery->update($data);

            UploadHelper::delete($oldImage);

            return $gallery;
        }

        $gallery->update($data);

        return $gallery;
    }

    public function delete(Gallery $gallery): void
    {
        $image = $gallery->image;

        $gallery->delete();

        UploadHelper::delete($image);
    }
}
