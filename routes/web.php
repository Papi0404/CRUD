<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;


    Route::get('/tambah', [MahasiswaController::class, 'index']);
    Route::post('/simpan-mahasiswa', [MahasiswaController::class, 'store']);

    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit']);
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']);
