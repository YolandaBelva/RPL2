<?php

namespace App\Repositories;

use App\Models\Notifikasi;

class NotifikasiRepository
{
    public function create(array $data): Notifikasi
    {
        return Notifikasi::create($data);
    }

    public function getByUser(int $userId)
    {
        return Notifikasi::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function markAsRead(int $id): bool
    {
        return Notifikasi::where('id', $id)->update([
            'is_read' => true
        ]);
    }
}
