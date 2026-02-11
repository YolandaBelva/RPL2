<?php

use App\Http\Controllers\Mahasiswa\LaporanController;
use App\Http\Controllers\Teknisi\LaporanController as TeknisiLaporanController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FotoBuktiController;
use App\Http\Controllers\NotifikasiController;

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth:sanctum', 'role:mahasiswa'])->group(function () {
    Route::post('/mahasiswa/laporan', [LaporanController::class, 'store']);
    Route::get('/mahasiswa/laporan', [LaporanController::class, 'index']);
    Route::get('/notifikasi', [NotifikasiController::class, 'index']);
    Route::put('/notifikasi/{id}/read', [NotifikasiController::class, 'read']);
});

Route::middleware(['auth:sanctum', 'role:teknisi'])->group(function () {
    Route::get('/teknisi/laporan', [TeknisiLaporanController::class, 'index']);
    Route::put('/teknisi/laporan/{id}', [TeknisiLaporanController::class, 'update']);
    Route::put('/teknisi/laporan/{id}/status', [TeknisiLaporanController::class, 'updateStatus']);
    Route::put('/teknisi/laporan/{id}/progres', [TeknisiLaporanController::class, 'updateProgres']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/laporan/{id}/bukti', [FotoBuktiController::class, 'store']);
}); 
