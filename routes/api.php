<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroqChatController;
use App\Http\Controllers\LogAktifitasController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/chat', [GroqChatController::class, 'chat']);

Route::middleware('api.token')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index']);
    Route::get('/log-aktifitas', [\App\Http\Controllers\LogAktifitasController::class, 'index']);
    
    // Resource Routes
    Route::apiResource('users', \App\Http\Controllers\UserController::class);
    Route::apiResource('kategori', \App\Http\Controllers\KategoriController::class);
    Route::apiResource('alat', \App\Http\Controllers\AlatController::class);
    Route::apiResource('peminjaman', \App\Http\Controllers\PeminjamanController::class);
    Route::apiResource('detail-peminjaman', \App\Http\Controllers\DetailPeminjamanController::class);
    Route::apiResource('pengembalian', \App\Http\Controllers\PengembalianController::class);
});

