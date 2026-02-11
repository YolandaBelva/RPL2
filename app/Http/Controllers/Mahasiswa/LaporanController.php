<?php

namespace App\Http\Controllers\Mahasiswa;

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

    public function store(Request $request)
    {
        $request->validate([
            'lokasi'    => 'required|string',
            'deskripsi' => 'required|string'
        ]);

        return $this->laporanService->buatLaporan(
            $request->user(),
            $request->only('lokasi', 'deskripsi')
        );
    }

    public function index(Request $request)
    {
        return $this->laporanService->riwayatLaporan(
            $request->user()
        );
    }
}
