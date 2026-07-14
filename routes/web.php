<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin + Kasir
    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('pelanggan', PelangganController::class)->parameters(['pelanggan' => 'pelanggan']);
        Route::resource('kendaraan', KendaraanController::class)->parameters(['kendaraan' => 'kendaraan']);
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('mekanik', MekanikController::class)->parameters(['mekanik' => 'mekanik']);
        Route::resource('user', UserController::class)->parameters(['user' => 'user']);

        Route::get('laporan/servis', [LaporanController::class, 'servis'])->name('laporan.servis');
        Route::get('laporan/transaksi', [LaporanController::class, 'transaksi'])->name('laporan.transaksi');
        Route::get('laporan/pendapatan', [LaporanController::class, 'pendapatan'])->name('laporan.pendapatan');
    });

    // Admin + Mekanik (sparepart)
    Route::middleware('role:admin,mekanik')->group(function () {
        Route::resource('sparepart', SparepartController::class)->parameters(['sparepart' => 'sparepart']);
    });

    // Servis - listing & show for all logged in roles
    Route::get('servis', [ServisController::class, 'index'])->name('servis.index');
    Route::get('servis/{servis}', [ServisController::class, 'show'])->name('servis.show')->whereNumber('servis');

    // Servis - kasir/admin manage
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('servis-baru/create', [ServisController::class, 'create'])->name('servis.create');
        Route::post('servis', [ServisController::class, 'store'])->name('servis.store');
        Route::get('servis/{servis}/edit', [ServisController::class, 'edit'])->name('servis.edit');
        Route::put('servis/{servis}', [ServisController::class, 'update'])->name('servis.update');
        Route::delete('servis/{servis}', [ServisController::class, 'destroy'])->name('servis.destroy');
    });

    // Servis - mekanik/admin pengerjaan
    Route::middleware('role:admin,mekanik')->group(function () {
        Route::put('servis/{servis}/pemeriksaan', [ServisController::class, 'pemeriksaan'])->name('servis.pemeriksaan');
        Route::post('servis/{servis}/pekerjaan', [ServisController::class, 'tambahPekerjaan'])->name('servis.pekerjaan.add');
        Route::delete('servis/{servis}/pekerjaan/{detail}', [ServisController::class, 'hapusPekerjaan'])->name('servis.pekerjaan.delete');
        Route::post('servis/{servis}/sparepart', [ServisController::class, 'tambahSparepart'])->name('servis.sparepart.add');
        Route::delete('servis/{servis}/sparepart/{detail}', [ServisController::class, 'hapusSparepart'])->name('servis.sparepart.delete');
    });

    // Pembayaran - admin/kasir
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::get('pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::get('pembayaran/{pembayaran}/nota', [PembayaranController::class, 'nota'])->name('pembayaran.nota');
    });
});
