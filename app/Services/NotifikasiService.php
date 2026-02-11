<?php

namespace App\Services;

use App\Repositories\NotifikasiRepository;
use Illuminate\Http\JsonResponse;
use App\Models\User;

class NotifikasiService
{
    protected NotifikasiRepository $notifikasiRepository;

    public function __construct(NotifikasiRepository $notifikasiRepository)
    {
        $this->notifikasiRepository = $notifikasiRepository;
    }

    public function kirim(User $user, int $laporanId, string $judul, string $pesan): void
    {
        $this->notifikasiRepository->create([
            'user_id' => $user->id,
            'laporan_id' => $laporanId,
            'judul'   => $judul,
            'pesan'   => $pesan,
            'is_read' => false
        ]);
    }

    public function getUserNotifikasi(User $user): JsonResponse
    {
        $data = $this->notifikasiRepository->getByUser($user->id);

        return response()->json([
            'data' => $data
        ]);
    }

    public function read(int $id): JsonResponse
    {
        $this->notifikasiRepository->markAsRead($id);

        return response()->json([
            'message' => 'Notifikasi ditandai sudah dibaca'
        ]);
    }
}
