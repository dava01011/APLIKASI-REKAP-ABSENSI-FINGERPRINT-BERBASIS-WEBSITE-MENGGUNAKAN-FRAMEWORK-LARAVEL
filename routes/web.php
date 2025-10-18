<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\DetailPresensiController;
use App\Http\Controllers\Admin\DispensasiController;
use App\Http\Controllers\Admin\ManagementController;

Route::get('/', function () {
    return view('welcome');
});

// Route login & logout
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'cek_login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//menampilkan halaman user
Route::get('/admin/user', [UserController::class, 'index']);
Route::post('/tambah_user', [UserController::class, 'store']);
Route::put('/ubah_user/{id}', [UserController::class, 'update'])->name('ubah_user');
Route::delete('/hapus_user/{id}', [UserController::class, 'destroy'])->name('hapus_user');

//menampilkan halaman Presensi
Route::get('/admin/detail_presensi', [DetailPresensiController::class, 'index']);

Route::prefix('admin')->group(function () {
    // Detail Presensi Routes
    Route::get('/detail-presensi', [DetailPresensiController::class, 'index'])->name('admin.detail_presensi.index');
    Route::put('/detail-presensi/{id}', [DetailPresensiController::class, 'update'])->name('admin.detail_presensi.update');
    Route::get('/detail-presensi/auto/{guru_id}', [DetailPresensiController::class, 'autoGenerate'])->name('admin.detail_presensi.auto');
    Route::get('/detail-presensi/history', [DetailPresensiController::class, 'history'])->name('admin.detail_presensi.history');
});


Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/laporan/harian', [ReportController::class, 'harian'])->name('laporan.harian');
    Route::get('/laporan/bulanan', [ReportController::class, 'bulanan'])->name('laporan.bulanan');

    // untuk export PDF
    Route::get('/harian/pdf', [ReportController::class, 'HarianPdf'])->name('laporan.harian.pdf');
    Route::get('/bulanan/pdf', [ReportController::class, 'BulananPdf'])->name('laporan.bulanan.pdf');
});
//combo kelas

Route::get('/kelas/Carikelas', [DetailPresensiController::class, 'CariKelas'])->name('kelas.CariKelas');


// Route admin (hanya untuk role admin)
Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/presensi', [PresensiController::class, 'index'])->name('admin.presensi.index');
    Route::get('/dispensasi', [DispensasiController::class, 'index'])->name('admin.dispensasi.index');
    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('admin.reports.daily');
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('admin.reports.monthly');
    Route::get('/export', [ExportController::class, 'index'])->name('admin.export.index');
    Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
    Route::get('/management', [ManagementController::class, 'index'])->name('admin.management.index');
});

// Tambahkan route untuk guru dan siswa jika diperlukan
// Route::prefix('guru')->middleware(['auth', 'is_guru'])->group(function () { ... });
// Route::prefix('siswa')->middleware(['auth', 'is_siswa'])->group(function () { ... });
