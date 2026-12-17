<?php

namespace App\Services;

use App\Models\AboutPageValue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AboutPageValueService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return AboutPageValue::query()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getActiveValues(): Collection
    {
        return AboutPageValue::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function find(int $id): ?AboutPageValue
    {
        return AboutPageValue::query()->find($id);
    }

    public function store(array $data): AboutPageValue
    {
        $lastOrder = AboutPageValue::query()->max('sort_order');

        $data['sort_order'] = ($lastOrder ?? -1) + 1;

        return AboutPageValue::query()->create($data);
    }

    public function update(
        AboutPageValue $value,
        array $data
    ): AboutPageValue {
        unset($data['sort_order']);

        $value->update($data);

        return $value;
    }

    public function updateAll(array $values): void
    {
        DB::transaction(function () use ($values) {
            foreach ($values as $data) {
                $value = AboutPageValue::query()
                    ->findOrFail($data['id']);

                $value->update([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'is_active' => $data['is_active'],
                ]);
            }
        });
    }

    public function delete(AboutPageValue $value): void
    {
        $value->delete();
    }
}
