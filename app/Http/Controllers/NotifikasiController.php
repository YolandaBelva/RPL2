<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NotifikasiService;

class NotifikasiController extends Controller
{
    protected NotifikasiService $notifikasiService;

    public function __construct(NotifikasiService $notifikasiService)
    {
        $this->notifikasiService = $notifikasiService;
    }

    public function index(Request $request)
    {
        return $this->notifikasiService->getUserNotifikasi($request->user());
    }

    public function read($id)
    {
        return $this->notifikasiService->read($id);
    }
}
