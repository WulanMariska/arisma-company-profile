<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ActivityLogService
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $query = ActivityLog::query()
            ->with('user')
            ->latest();

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        return $query->paginate(10);
    }

    public function getCounts(): array
    {
        return [
            'all' => ActivityLog::query()->count(),
            'created' => ActivityLog::query()->where('action', 'created')->count(),
            'updated' => ActivityLog::query()->where('action', 'updated')->count(),
            'deleted' => ActivityLog::query()->where('action', 'deleted')->count(),
            'login' => ActivityLog::query()->where('action', 'login')->count(),
            'logout' => ActivityLog::query()->where('action', 'logout')->count(),
        ];
    }
}
