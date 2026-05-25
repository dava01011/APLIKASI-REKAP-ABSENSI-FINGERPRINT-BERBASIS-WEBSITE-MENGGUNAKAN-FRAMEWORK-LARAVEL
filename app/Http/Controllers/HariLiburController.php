<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HariLibur;

class HariLiburController extends Controller
{
    /**
     * MENAMPILKAN DAFTAR HARI LIBUR
     *
     * Fungsi: Menampilkan semua data hari libur yang tersimpan di database
     * Dipanggil oleh: Web admin ketika mengakses halaman manajemen hari libur
     *
     * Alur:
     * 1. Ambil semua data hari libur dari database
     * 2. Urutkan berdasarkan tanggal (dari yang paling awal)
     * 3. Tampilkan view index dengan data hari libur
     */
    public function index()
    {
        // Ambil semua data hari libur dan urutkan berdasarkan tanggal
        $libur = HariLibur::orderBy('tanggal_libur', 'asc')->get();

        // Return view index dengan data hari libur
        return view('libur.index', compact('libur'));
    }

    /**
     * MENAMPILKAN FORM TAMBAH HARI LIBUR
     *
     * Fungsi: Menampilkan form untuk menambahkan hari libur baru
     * Dipanggil oleh: Web admin ketika klik tombol "Tambah Hari Libur"
     */
    public function create()
    {
        // Tampilkan view form create
        return view('libur.create');
    }

    /**
     * MENYIMPAN DATA HARI LIBUR BARU
     *
     * Fungsi: Menyimpan data hari libur baru ke database
     * Dipanggil oleh: Web admin ketika submit form tambah hari libur
     *
     * Validasi:
     * - tanggal_libur: wajib diisi, format date, dan harus unik
     * - keterangan: opsional, maksimal 100 karakter
     *
     * Dukungan Dual Mode:
     * 1. AJAX Request: Mengembalikan response JSON
     * 2. Form Submit: Redirect ke halaman index dengan flash message
     */
    public function store(Request $request)
    {
        // STEP 1: Validasi input dari request
        $request->validate([
            'tanggal_libur' => 'required|date|unique:hari_libur,tanggal_libur',
            'keterangan' => 'nullable|string|max:100',
        ]);

        // STEP 2: Simpan data ke database
        // only() digunakan untuk mengambil hanya field yang diinginkan dari request
        $libur = HariLibur::create($request->only('tanggal_libur', 'keterangan'));

        // STEP 3: Handle response berdasarkan tipe request
        // Jika request AJAX (biasanya dari modal atau form dinamis)
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Hari libur berhasil ditambahkan!',
                'data' => $libur
            ]);
        }

        // Jika request biasa (submit form tradisional)
        return redirect()->route('pengaturan.hariLibur.index')
                         ->with('success', 'Hari libur berhasil ditambahkan!');
    }

    /**
     * MENGHAPUS DATA HARI LIBUR
     *
     * Fungsi: Menghapus data hari libur dari database berdasarkan ID
     * Dipanggil oleh: Web admin ketika klik tombol hapus
     *
     * Alur:
     * 1. Cari data hari libur berdasarkan ID
     * 2. Jika tidak ditemukan, otomatis throw 404 error
     * 3. Hapus data dari database
     * 4. Redirect ke halaman index dengan pesan sukses
     */
    public function destroy($id)
    {
        // Cari data berdasarkan ID, jika tidak ditemukan akan otomatis throw ModelNotFoundException
        HariLibur::findOrFail($id)->delete();

        // Redirect ke halaman index dengan flash message sukses
        return redirect()->route('libur.index')->with('success', 'Hari libur berhasil dihapus.');
    }
}
