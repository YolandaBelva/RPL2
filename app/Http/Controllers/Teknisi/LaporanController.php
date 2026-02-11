<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    protected LaporanService $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function index()
    {
        return $this->laporanService->laporanMasuk();
    }

    public function validasi(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak,dikerjakan,selesai',
            'alasan_penolakan' => 'nullable|string'
        ]);

        return $this->laporanService->validasiLaporan(
            $id,
            $request->only('status', 'alasan_penolakan')
        );
    }

    public function updateProgres(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:dikerjakan,selesai'
        ]);

        return $this->laporanService->updateProgres(
            $id,$request->status
        );
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'alasan_penolakan' => 'nullable|string'
        ]);

        return $this->laporanService->validasiLaporan($id, $request->all());
    }

}
