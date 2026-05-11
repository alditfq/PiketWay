<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AuthController;

// 🔑 AUTH (LOGIN / LOGOUT)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/kelas', [DashboardController::class, 'dashboardKelas'])->name('dashboard.kelas');
    Route::get('/dashboard/hari', [DashboardController::class, 'dashboardHari'])->name('dashboard.hari');

    Route::resource('siswa', SiswaController::class);
});

// Ketua Kelas
Route::middleware(['auth', 'role:ketua_kelas'])->group(function () {
    Route::resource('jadwal', JadwalController::class)->except(['show']); // khusus kelola
});

// Ketua Hari & Ketua Kelas
Route::get('/jadwal/mingguan', [JadwalController::class, 'lihatMingguan'])
    ->name('jadwal.mingguan')
    ->middleware('role:ketua_kelas,ketua_hari');



// Laporan Piket Harian
Route::middleware(['auth'])->group(function () {
    Route::get('/laporan-harian', [LaporanController::class, 'index'])->name('laporan.harian');
    Route::post('/laporan-harian', [LaporanController::class, 'store'])->name('laporan.store');
});
Route::get('/laporan/rekap', [LaporanController::class, 'rekap'])->name('laporan.rekap');
Route::get('/laporan/today', [LaporanController::class, 'today'])->name('laporan.today');