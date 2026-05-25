<?php

namespace App\Http\Controllers;

use Artisan;
use Exception;
use App\Models\HariLibur;
use App\Models\JamBelajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PengaturanController extends Controller
{
    /**
     * MENAMPILKAN HALAMAN PENGATURAN
     *
     * Fungsi: Menampilkan halaman utama pengaturan aplikasi
     * Dipanggil oleh: Admin ketika mengakses menu pengaturan
     *
     * Data yang ditampilkan:
     * - Daftar hari libur yang sudah terdaftar
     * - Form untuk menambah hari libur
     * - Tombol aksi untuk mengelola hari libur
     * - Tombol clear cache
     */
    public function index()
    {
    // Ambil semua data hari libur dan jam belajar
    $hariLibur = HariLibur::orderBy('tanggal_libur', 'asc')->get();
    $jam_belajar = JamBelajar::orderBy('id', 'asc')->get();

    // Kirim dua variabel ke view
    return view('admin.pengaturan', compact('hariLibur', 'jam_belajar'));
    }

    /**
     * MENAMBAH DATA HARI LIBUR BARU
     *
     * Fungsi: Menyimpan data hari libur baru ke database
     * Dipanggil oleh: Admin ketika submit form tambah hari libur
     *
     * Validasi:
     * - tanggal_libur: wajib, format date, harus unik
     * - keterangan: opsional, maksimal 100 karakter
     *
     * Exception Handling:
     * - Tangkap semua exception dan beri feedback ke user
     */
    public function tambahHariLibur(Request $request)
    {
        try {
            // Validasi input request
            $validator = Validator::make($request->all(), [
                'tanggal_libur' => 'required|date|unique:hari_libur,tagal_libur',
                'keterangan' => 'nullable|string|max:100',
            ]);

            // Jika validasi gagal, redirect kembali dengan error
            if ($validator->fails()) {
                return redirect('/admin/pengaturan')
                    ->withErrors($validator)
                    ->withInput();
            }

            // Simpan data hari libur ke database
            HariLibur::create([
                'tanggal_libur' => $request->tanggal_libur,
                'keterangan' => $request->keterangan
            ]);

            // Redirect dengan pesan sukses
            return redirect('/admin/pengaturan')->with('success', 'Hari libur berhasil ditambahkan!');

        } catch (Exception $e) {
            // Tangani error dan redirect dengan pesan error
            return redirect('/admin/pengaturan')
                ->with('error', 'Gagal menambah hari libur: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * MEMPERBARUI DATA HARI LIBUR
     *
     * Fungsi: Mengupdate data hari libur yang sudah ada
     * Dipanggil oleh: Admin ketika submit form edit hari libur
     *
     * Validasi Unique dengan Ignore:
     * - unique:hari_libur,tanggal_libur,' . $id
     * - Artinya: validasi unique tapi ignore record dengan id yang sedang diupdate
     */
    public function updateHariLibur(Request $request, $id)
    {
        try {
            // Cari data hari libur berdasarkan ID
            $hariLibur = HariLibur::findOrFail($id);

            // Validasi input dengan ignore ID yang sedang diupdate
            $validator = Validator::make($request->all(), [
                'tanggal_libur' => 'required|date|unique:hari_libur,tanggal_libur,' . $id,
                'keterangan' => 'nullable|string|max:100',
            ]);

            // Jika validasi gagal
            if ($validator->fails()) {
                return redirect('/admin/pengaturan')
                    ->withErrors($validator)
                    ->withInput();
            }

            // Update data hari libur
            $hariLibur->update([
                'tanggal_libur' => $request->tanggal_libur,
                'keterangan' => $request->keterangan
            ]);

            // Redirect dengan pesan sukses
            return redirect('/admin/pengaturan')->with('success', 'Hari libur berhasil diperbarui!');

        } catch (Exception $e) {
            // Tangani error
            return redirect('/admin/pengaturan')
                ->with('error', 'Gagal memperbarui hari libur: ' . $e->getMessage());
        }
    }

    /**
     * MENGHAPUS DATA HARI LIBUR
     *
     * Fungsi: Menghapus data hari libur dari database
     * Dipanggil oleh: Admin ketika klik tombol hapus hari libur
     *
     * findOrFail():
     * - Otomatis throw ModelNotFoundException jika data tidak ditemukan
     */
    public function hapusHariLibur($id)
    {
        try {
            // Cari dan hapus data hari libur
            $hariLibur = HariLibur::findOrFail($id);
            $hariLibur->delete();

            // Redirect dengan pesan sukses
            return redirect('/admin/pengaturan')->with('success', 'Hari libur berhasil dihapus!');

        } catch (Exception $e) {
            // Tangani error
            return redirect('/admin/pengaturan')
                ->with('error', 'Gagal menghapus hari libur: ' . $e->getMessage());
        }
    }


    public function tambahJamBelajar(Request $request)
    {
        try {
            // Validasi input request
            $validator = Validator::make($request->all(), [
                'hari' => 'nullable|string|max:20',
                'jam_masuk' => 'required|date_format:H:i',
                'jam_pulang' => 'required|date_format:H:i|after:jam_masuk',

            ]);

            // Jika validasi gagal, redirect kembali dengan error
            if ($validator->fails()) {
                return redirect('/admin/pengaturan')
                    ->withErrors($validator)
                    ->withInput();
            }

            // Simpan data hari libur ke database
            JamBelajar::create([
                'hari' => $request->hari,
                'jam_masuk' => $request->jam_masuk,
                'jam_pulang' => $request->jam_pulang
            ]);

            // Redirect dengan pesan sukses
            return redirect('/admin/pengaturan')->with('success', 'Jam Belajar berhasil ditambahkan!');

        } catch (Exception $e) {
            // Tangani error dan redirect dengan pesan error
            return redirect('/admin/pengaturan')
                ->with('error', 'Gagal menambah jam belajar: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * MEMBERSIHKAN CACHE APLIKASI
     *
     * Fungsi: Menjalankan Artisan command untuk membersihkan cache
     * Dipanggil oleh: Admin ketika klik tombol clear cache
     *
     * Artisan::call('optimize:clear'):
     * - Menghapus cache config, route, view, dan compiled class
     * - Berguna untuk refresh aplikasi setelah update
     */
    public function clearCache(Request $request)
    {
        try {
            // Jalankan Artisan command untuk clear cache
            Artisan::call('optimize:clear');

            // Redirect dengan pesan sukses
            return redirect('/admin/pengaturan')->with('success', 'Cache berhasil dibersihkan!');

        } catch (Exception $e) {
            // Tangani error
            return redirect('/admin/pengaturan')
                ->with('error', 'Gagal membersihkan cache: ' . $e->getMessage());
        }
    }
}
