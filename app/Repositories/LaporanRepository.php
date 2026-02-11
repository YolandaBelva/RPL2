<?php

namespace App\Repositories;

use App\Models\Laporan;

class LaporanRepository
{
    public function create(array $data): Laporan
    {
        return Laporan::create($data);
    }

    public function getByUser(int $userId)
    {
        return Laporan::where('user_id', $userId)->get();
    }

    public function getPending()
    {
        return Laporan::where('status', 'pending')->get();
    }

    public function findById(int $id): ?Laporan
    {
        return Laporan::with('user')->find($id);
    }

    public function updateStatus(Laporan $laporan, array $data): Laporan
    {
        $laporan->update($data);
        return $laporan;
    }
}
