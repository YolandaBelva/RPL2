<?php

namespace App\Services;

use App\Repositories\FotoBuktiRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FotoBuktiService
{
    protected FotoBuktiRepository $fotoBuktiRepository;

    public function __construct(FotoBuktiRepository $fotoBuktiRepository)
    {
        $this->fotoBuktiRepository = $fotoBuktiRepository;
    }

    /**
     * Upload foto bukti (kerusakan / perbaikan)
     *
     * @param int $laporanId
     * @param int $uploaderId
     * @param UploadedFile $file
     * @param string $tipe
     * @return JsonResponse
     */
    public function upload(
        int $laporanId,
        int $uploaderId,
        UploadedFile $file,
        string $tipe
    ): JsonResponse {

        $path = $file->store('bukti', 'public');
        $fotoBukti = $this->fotoBuktiRepository->create([
            'laporan_id'  => $laporanId,
            'uploader_id' => $uploaderId,
            'file_path'   => $path,
            'tipe'        => $tipe
        ]);

        return response()->json([
            'message' => 'Foto bukti berhasil diunggah',
            'data'    => $fotoBukti
        ], 201);
    }

    public function delete(int $id): JsonResponse
    {
        $fotoBukti = $this->fotoBuktiRepository->findById($id);

        if (!$fotoBukti) {
            return response()->json([
                'message' => 'Foto bukti tidak ditemukan'
            ], 404);
        }

        if (Storage::disk('public')->exists($fotoBukti->file_path)) {
            Storage::disk('public')->delete($fotoBukti->file_path);
        }

        $this->fotoBuktiRepository->delete($fotoBukti);

        return response()->json([
            'message' => 'Foto bukti berhasil dihapus'
        ]);
    }
}
