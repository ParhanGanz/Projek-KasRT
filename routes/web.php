<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeluargaController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\IuranTypeController;
use App\Http\Controllers\TransaksiIuranController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (yang kita pakai)
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth'])->name('dashboard');

// Profile (default breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('keluarga', KeluargaController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('warga', WargaController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('iuran-types', IuranTypeController::class);
});

Route::resource('iuran-types', IuranTypeController::class)->middleware('auth');
Route::resource('transaksi', TransaksiIuranController::class)->middleware('auth');

Route::resource('pemasukan', PemasukanController::class)->middleware('auth');
Route::resource('pengeluaran', PengeluaranController::class)->middleware('auth');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});

require __DIR__ . '/auth.php';
