<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\JamBelajarController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\LogActivityController;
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

// Route Hari Libur (bisa diakses oleh admin dan guru)
Route::get('/libur', [HariLiburController::class, 'index'])->name('libur.index');
Route::post('/pengaturan/hari-libur', [PengaturanController::class, 'tambahHariLibur'])->name('pengaturan.hariLibur.tambah');
Route::put('/pengaturan/hari-libur/update/{id}', [PengaturanController::class, 'updateHariLibur'])->name('pengaturan.hariLibur.update');
Route::delete('/pengaturan/hari-libur/hapus/{id}', [PengaturanController::class, 'hapusHariLibur'])->name('pengaturan.hariLibur.hapus');
Route::post('/admin/clear-cache', [App\Http\Controllers\PengaturanController::class, 'clearCache'])->name('pengaturan.clearCache');

Route::get('/jam_belajar', [JamBelajarController::class, 'index'])->name('jam_belajar.index');
Route::post('/pengaturan/jam_belajar', [PengaturanController::class, 'tambahJamBelajar'])->name('pengaturan.jamBelajar.tambah');

// Combo kelas
Route::get('/kelas/Carikelas', [DetailPresensiController::class, 'CariKelas'])->name('kelas.CariKelas');



// Route Admin (HANYA untuk role admin)
Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Management User & Siswa
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/user', [UserController::class, 'index'])->name('admin.user');
    Route::post('/user/store', [UserController::class, 'store'])->name('admin.user.store');
    Route::put('/ubah_user/{id}', [UserController::class, 'update'])->name('ubah_user');
    Route::delete('/hapus_user/{id}', [UserController::class, 'destroy'])->name('hapus_user');

    // Management Siswa
    Route::get('/siswa', [UserController::class, 'indexSiswa'])->name('admin.siswa');
    Route::post('/siswa/store', [UserController::class, 'storeSiswa'])->name('admin.siswa.store');
    Route::put('/ubah_siswa/{id}', [UserController::class, 'updateSiswa'])->name('ubah_siswa');
    Route::delete('/hapus_siswa/{id}', [UserController::class, 'destroySiswa'])->name('hapus_siswa');
    Route::post('/siswa/enroll/{id}', [UserController::class, 'enrollSiswa'])->name('siswa.enroll');
    Route::post('/trigger-enroll', [UserController::class, 'triggerEnroll'])->name('siswa.enroll');

    // Management Kelas
    Route::get('/kelas', [KelasController::class, 'index'])->name('admin.kelas');
    Route::post('/kelas/store', [KelasController::class, 'store'])->name('admin.kelas.store');
    Route::delete('/hapus_kelas/{id}', [KelasController::class, 'destroy'])->name('hapus_kelas');
    Route::put('/ubah_kelas/{id}', [KelasController::class, 'update'])->name('ubah_kelas');

    // Presensi
    Route::get('/presensi', [PresensiController::class, 'index'])->name('admin.presensi.index');

    // Detail Presensi
    Route::get('/detail-presensi', [DetailPresensiController::class, 'index'])->name('admin.detail_presensi.index');
    Route::put('/detail-presensi/{id}', [DetailPresensiController::class, 'update'])->name('admin.detail_presensi.update');
    Route::get('/detail-presensi/auto/{user_id}', [DetailPresensiController::class, 'autoGenerate'])->name('admin.detail_presensi.auto');
    Route::get('/detail-presensi/history', [DetailPresensiController::class, 'history'])->name('admin.detail_presensi.history');

    // Laporan
    Route::get('/laporan/harian', [ReportController::class, 'harian'])->name('laporan.harian');
    Route::get('/laporan/bulanan', [ReportController::class, 'bulanan'])->name('laporan.bulanan');

    // Export PDF
    Route::get('/harian/pdf', [ReportController::class, 'HarianPdf'])->name('admin.laporan.harian.pdf');
    Route::get('/bulanan/pdf', [ReportController::class, 'BulananPdf'])->name('admin.laporan.bulanan.pdf');

    // Activity Log (hanya admin)
    Route::get('/activity-log', [LogActivityController::class, 'index'])->name('admin.activity-log.index');
    Route::get('/activity-log/{id}', [LogActivityController::class, 'show'])->name('admin.activity-log.show');
    Route::delete('/activity-log/{id}', [LogActivityController::class, 'destroy'])->name('admin.activity-log.destroy');
    Route::post('/activity-log/clear-old', [LogActivityController::class, 'clearOld'])->name('admin.activity-log.clear-old');
    Route::get('/activity-log/export', [LogActivityController::class, 'export'])->name('admin.activity-log.export');

    // Pengaturan
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('admin.pengaturan.index');

    // Route untuk soft delete
    Route::get('/user/trashed', [UserController::class, 'trashedUser'])->name('admin.user.trashed');
    Route::get('/siswa/trashed', [UserController::class, 'trashedSiswa'])->name('admin.siswa.trashed');
    Route::post('/user/{id}/restore', [UserController::class, 'restoreUser'])->name('admin.user.restore');
    Route::post('/siswa/{id}/restore', [UserController::class, 'restoreSiswa'])->name('admin.siswa.restore');

        // Route untuk restore
    Route::post('/user/{id}/restore', [UserController::class, 'restoreUser'])->name('admin.user.restore');
    Route::post('/siswa/{id}/restore', [UserController::class, 'restoreSiswa'])->name('admin.siswa.restore');
});

// Route Guru (HANYA untuk role guru)
Route::prefix('guru')->middleware(['auth', 'is_guru'])->group(function () {
    // Dashboard guru
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('guru.dashboard');

    // Presensi (guru hanya bisa melihat)
    Route::get('/presensi', [PresensiController::class, 'index'])->name('guru.presensi.index');

    // Detail Presensi (guru bisa mengelola)
    Route::get('/detail-presensi', [DetailPresensiController::class, 'index'])->name('guru.detail_presensi.index');
    Route::put('/detail-presensi/{id}', [DetailPresensiController::class, 'update'])->name('guru.detail_presensi.update');

    // Laporan (guru hanya bisa melihat)
    Route::get('/laporan/harian', [ReportController::class, 'harian'])->name('guru.laporan.harian');
    Route::get('/laporan/bulanan', [ReportController::class, 'bulanan'])->name('guru.laporan.bulanan');

    // Export PDF untuk guru
    Route::get('/harian/pdf', [ReportController::class, 'HarianPdf'])->name('guru.laporan.harian.pdf');
    Route::get('/bulanan/pdf', [ReportController::class, 'BulananPdf'])->name('guru.laporan.bulanan.pdf');

        Route::get('/detail-presensi/auto/{user_id}', [DetailPresensiController::class, 'autoGenerate'])->name('guru.detail_presensi.auto');

    // Pengaturan terbatas untuk guru
    // Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('guru.pengaturan.index');
});
