<?php

namespace App\Services;

use App\Models\ContactMessage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactMessageService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return ContactMessage::query()
            ->latest()
            ->paginate($perPage);
    }

    public function find(int $id): ?ContactMessage
    {
        return ContactMessage::query()->find($id);
    }

    public function store(array $data): ContactMessage
    {
        return ContactMessage::query()->create($data);
    }

    public function markAsRead(ContactMessage $contactMessage): ContactMessage
    {
        if (! $contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return $contactMessage;
    }

    public function delete(ContactMessage $contactMessage): void
    {
        $contactMessage->delete();
    }

    public function countUnread(): int
    {
        return ContactMessage::query()
            ->where('is_read', false)
            ->count();
    }
}
