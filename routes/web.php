<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth Routes (Public)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Protected Routes (Admin Only)
Route::middleware('admin.auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', function (Request $request) {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    })->name('logout');

    // Routes untuk Data Kelas (parameter eksplisit: Laravel salah singularize "kelas" → "kela")
    Route::resource('kelas', KelasController::class)->parameters([
        'kelas' => 'kelas',
    ]);

    // Routes untuk Data Buku
    Route::resource('buku', BukuController::class);

    // Routes untuk Data Anggota (parameter eksplisit: Laravel salah singularize "anggota" → "anggotum")
    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota',
    ]);
    Route::get('kartu-anggota', [AnggotaController::class, 'kartu'])->name('anggota.kartu.index');
    Route::get('kartu-anggota/{anggota}', [AnggotaController::class, 'kartu'])->name('anggota.kartu.show');

    // Routes untuk Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);

    // Routes untuk Pengembalian
    Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::post('pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
    Route::get('denda', [PengembalianController::class, 'denda'])->name('denda.index');
    Route::get('pengembalian-akhir', [PengembalianController::class, 'pengembalianAkhir'])->name('pengembalian-akhir.index');

    // Routes untuk Riwayat
    Route::get('riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    // Routes untuk Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
});