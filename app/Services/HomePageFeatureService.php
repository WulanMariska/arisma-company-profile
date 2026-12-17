<?php

namespace App\Services;

use App\Models\HomePageFeature;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class HomePageFeatureService
{
    /**
     * Menampilkan daftar keunggulan dengan pagination.
     */
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return HomePageFeature::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    /**
     * Mengambil seluruh keunggulan yang aktif.
     */
    public function getActiveFeatures(): Collection
    {
        return HomePageFeature::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Mencari keunggulan berdasarkan ID.
     */
    public function find(int $id): ?HomePageFeature
    {
        return HomePageFeature::query()->find($id);
    }

    /**
     * Mencari keunggulan berdasarkan ID.
     * Menghasilkan 404 jika data tidak ditemukan.
     */
    public function findOrFail(int $id): HomePageFeature
    {
        return HomePageFeature::query()->findOrFail($id);
    }

    /**
     * Menambahkan keunggulan baru.
     */
    public function store(array $data): HomePageFeature
    {
        return HomePageFeature::query()->create($data);
    }

    /**
     * Memperbarui keunggulan.
     */
    public function update(
        HomePageFeature $feature,
        array $data
    ): HomePageFeature {
        $feature->update($data);

        return $feature;
    }

    /**
     * Menghapus keunggulan.
     */
    public function delete(HomePageFeature $feature): void
    {
        $feature->delete();
    }
}
