<?php

namespace App\Services;

use App\Repositories\LaporanRepository;
use Illuminate\Http\JsonResponse;
use App\Models\User;
USE App\Services\NotifikasiService;


class LaporanService
{
    protected LaporanRepository $laporanRepository;
    protected NotifikasiService $notifikasiService;

    public function __construct(
        LaporanRepository $laporanRepository,
        NotifikasiService $notifikasiService
    ) {
        $this->laporanRepository = $laporanRepository;
        $this->notifikasiService = $notifikasiService;
    }

    public function buatLaporan(User $user, array $data): JsonResponse
    {
        $laporan = $this->laporanRepository->create([
            'user_id'   => $user->id,
            'lokasi'    => $data['lokasi'],
            'deskripsi' => $data['deskripsi'],
            'status'    => 'pending'
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dibuat',
            'data'    => $laporan
        ], 201);
    }

    public function riwayatLaporan(User $user): JsonResponse
    {
        $laporan = $this->laporanRepository->getByUser($user->id);

        return response()->json([
            'data' => $laporan
        ]);
    }

    public function laporanMasuk(): JsonResponse
    {
        $laporan = $this->laporanRepository->getPending();

        return response()->json([
            'data' => $laporan
        ]);
    }

    public function validasiLaporan(int $id, array $data): JsonResponse
    {
        $laporan = $this->laporanRepository->findById($id);

        if (!$laporan) {
            return response()->json([
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        if (!in_array($data['status'], ['diterima', 'ditolak'])) {
            return response()->json([
                'message' => 'Status validasi tidak valid'
            ], 422);
        }

        if ($data['status'] === 'ditolak' && empty($data['alasan_penolakan'])) {
            return response()->json([
                'message' => 'Alasan penolakan wajib diisi'
            ], 422);
        }

        $laporan = $this->laporanRepository->updateStatus($laporan, [
            'status' => $data['status'],
            'alasan_penolakan' => $data['alasan_penolakan'] ?? null
        ]);

        $this->notifikasiService->kirim(
            $laporan->user,
            $laporan->id,
            'Status Laporan',
            $data['status'] === 'diterima'
                ? 'Laporan Anda diterima oleh teknisi'
                : 'Laporan Anda ditolak: ' . $data['alasan_penolakan']
        );

        return response()->json([
            'message' => 'Laporan berhasil divalidasi',
            'data'    => $laporan
        ]);
    }

    public function updateProgres(int $id, string $status): JsonResponse
    {
        $laporan = $this->laporanRepository->findById($id);

        if (!$laporan) {
            return response()->json([
                'message' => 'Laporan tidak ditemukan'
            ], 404);
        }

        if (!in_array($status, ['dikerjakan', 'selesai'])) {
            return response()->json([
                'message' => 'Status progres tidak valid'
            ], 422);
        }

        $laporan = $this->laporanRepository->updateStatus($laporan, [
            'status' => $status
        ]);

        $this->notifikasiService->kirim(
            $laporan->user,
            $laporan->id,
            'Progres Laporan',
            $status === 'dikerjakan'
                ? 'Laporan Anda sedang dikerjakan'
                : 'Laporan Anda telah selesai'
        );

        return response()->json([
            'message' => 'Progres laporan berhasil diperbarui',
            'data'    => $laporan
        ]);
    }

}

