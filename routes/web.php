<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\PengaduanController as UserPengaduanController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PengaduanController as PetugasPengaduanController;
use App\Http\Controllers\Petugas\TanggapanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Auth Routes
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ======================= USER ROUTES ==========================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    });

    Route::prefix('user')->group(function () {
        Route::get('/pengaduan', [UserPengaduanController::class, 'index'])->name('user.pengaduan.index');
        Route::get('/pengaduan/create', [UserPengaduanController::class, 'create'])->name('user.pengaduan.create');
        Route::post('/pengaduan', [UserPengaduanController::class, 'store'])->name('user.pengaduan.store');
        Route::get('/pengaduan/{id}', [UserPengaduanController::class, 'show'])->name('user.pengaduan.show');
        Route::post('/pengaduan/{id}/nonactive', [UserPengaduanController::class, 'nonActive'])->name('user.pengaduan.nonactive');
    });
});

// ======================= PETUGAS ROUTES ==========================
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::prefix('petugas')->group(function () {
        // Dashboard
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');
        // ====================== ROUTE CHART ======================
        Route::get('/chart/pengaduan-tanggapan',[PetugasDashboardController::class, 'dataChartPengaduanTanggapan']) ->name('petugas.pengaduan.tanggapan.chart');
        // =========================================================
        // Pengaduan
        Route::get('/pengaduan', [PetugasPengaduanController::class, 'index'])->name('petugas.pengaduan.index');
        Route::get('/pengaduan/{id}', [PetugasPengaduanController::class, 'show'])->name('petugas.pengaduan.show');
        Route::post('/pengaduan/{id}/tanggapan',[PetugasPengaduanController::class, 'tanggapanStore'])->name('petugas.pengaduan.tanggapan');
        // ====================== TANGGAPAN ======================
        Route::get('/tanggapan/trash', [TanggapanController::class, 'trash'])->name('petugas.tanggapan.trash');
        Route::get('/tanggapan', [TanggapanController::class, 'index'])->name('petugas.tanggapan.index');
        Route::get('/tanggapan/create', [TanggapanController::class, 'create'])->name('petugas.tanggapan.create');
        Route::post('/tanggapan', [TanggapanController::class, 'store'])->name('petugas.tanggapan.store');
        Route::get('/tanggapan/{id}/edit', [TanggapanController::class, 'edit'])->name('petugas.tanggapan.edit');
        Route::put('/tanggapan/{id}', [TanggapanController::class, 'update'])->name('petugas.tanggapan.update');
        Route::delete('/tanggapan/{id}', [TanggapanController::class, 'destroy'])->name('petugas.tanggapan.destroy');
        Route::post('/tanggapan/{id}/restore', [TanggapanController::class, 'restore'])->name('petugas.tanggapan.restore');
        Route::delete('/tanggapan/{id}/force-delete', [TanggapanController::class, 'forceDelete'])->name('petugas.tanggapan.forceDelete');
        Route::get('/tanggapan/export/{format}', [TanggapanController::class, 'export'])->name('petugas.tanggapan.export');
        Route::get('/tanggapan/{id}/export-pdf', [TanggapanController::class, 'exportPdf']) ->name('petugas.tanggapan.export-pdf');
    });
});
