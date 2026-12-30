<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\KatalogController;
use App\Models\Unit;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', function () {
    $jumlahUnitAktif = Unit::where('status', 'aktif')->count();
    $jumlahJenisUnit = Unit::where('status', 'aktif')->distinct('jenis')->count('jenis');

    return view('beranda', compact('jumlahUnitAktif', 'jumlahJenisUnit'));
});
Route::get('/unit', [KatalogController::class, 'index']);
Route::get('/unit/{unit}', [KatalogController::class, 'show']);

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// Pengunjung
Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index']);
    Route::get('/reservasi/create', [ReservasiController::class, 'create']);
    Route::post('/reservasi', [ReservasiController::class, 'store']);
    Route::get('/reservasi/{reservasi}', [ReservasiController::class, 'show']);
    Route::patch('/reservasi/{reservasi}/batal', [ReservasiController::class, 'batal']);
});

// Admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('unit', UnitController::class);
    Route::get('/reservasi', [AdminReservasiController::class, 'index']);
    Route::get('/reservasi/{reservasi}', [AdminReservasiController::class, 'show']);
    Route::patch('/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus']);
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak']);
});