<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FotoBuktiService;


class FotoBuktiController extends Controller
{
    protected FotoBuktiService $fotoBuktiService;

    public function __construct(FotoBuktiService $fotoBuktiService)
    {
        $this->fotoBuktiService = $fotoBuktiService;
    }

    public function store(Request $request, int $laporanId)
    {

        $request->validate([
            'file' => 'required|image|max:2048',
            'tipe' => 'required|in:kerusakan,perbaikan'
        ]);
        $uploaderId = $request->user()->id;

        return $this->fotoBuktiService->upload(
            $laporanId,
            $uploaderId,
            $request->file('file'),
            $request->tipe
        );
    }
}