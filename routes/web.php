<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RekapPdfController;
use App\Http\Controllers\SikasMainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [SikasMainController::class, 'dashboard'])->name('dashboard');

    Route::get('/kelas', [SikasMainController::class, 'kelasIndex'])->name('kelas.index');
    Route::post('/kelas', [SikasMainController::class, 'kelasStore'])->name('kelas.store');
    Route::delete('/kelas/{id}', [SikasMainController::class, 'kelasDestroy'])->name('kelas.destroy');

    Route::get('/siswa', [SikasMainController::class, 'siswaIndex'])->name('siswa.index');
    Route::post('/siswa', [SikasMainController::class, 'siswaStore'])->name('siswa.store');
    Route::delete('/siswa/{id}', [SikasMainController::class, 'siswaDestroy'])->name('siswa.destroy');

    Route::get('/kehadiran', [SikasMainController::class, 'kehadiranIndex'])->name('kehadiran.index');
    Route::post('/kehadiran', [SikasMainController::class, 'kehadiranStore'])->name('kehadiran.store');

    Route::get('/rekap', [RekapPdfController::class, 'index'])->name('rekap.index');
    Route::get('/rekap/pdf', [RekapPdfController::class, 'exportPdf'])->name('rekap.pdf');
});