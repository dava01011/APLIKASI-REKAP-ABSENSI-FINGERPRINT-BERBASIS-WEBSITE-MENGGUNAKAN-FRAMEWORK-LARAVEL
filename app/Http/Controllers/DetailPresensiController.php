<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\HariLibur;
use Illuminate\Http\Request;
use App\Models\DetailPresensi;
use Illuminate\Support\Facades\Log;

class DetailPresensiController extends Controller
{
    /**
     * TAMPILKAN HALAMAN PRESENSI (HANYA DATA HARI INI)
     *
     * Fungsi: Menampilkan data presensi siswa untuk hari ini dengan filter kelas
     * Dipanggil oleh: Admin ketika mengakses halaman manajemen presensi
     *
     * Fitur:
     * - Hanya menampilkan data hari ini
     * - Filter berdasarkan kelas
     * - Cek hari libur
     * - Tampilan tanggal format Indonesia
     */
    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $kelasId = $request->input('kelas_id');

        // Cek Hari Libur
        $hariLibur = HariLibur::whereDate('tanggal_libur', $today)->first();

        // Query detail presensi dengan relasi user.kelas dan presensi
        $detail_presensi = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('user', function($query) {
                $query->where('role', 'siswa'); // Hanya ambil user dengan role siswa
            })
            ->whereHas('presensi', function($query) use ($today) {
                $query->where('tanggal', $today); // Hanya data hari ini
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                // Filter berdasarkan kelas jika dipilih
                $q->whereHas('user', function ($q2) use ($kelasId) {
                    $q2->where('kelas_id', $kelasId);
                });
            })
            ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
            ->get();

        // Data untuk dropdown filter kelas
        $kelas = Kelas::all();

        // Format tanggal untuk ditampilkan
        $tanggal_presensi = Carbon::today()->isoFormat('dddd, D MMMM YYYY');

        return view('admin.detail_presensi', compact(
            'detail_presensi',
            'kelas',
            'kelasId',
            'tanggal_presensi',
            'hariLibur'
        ));
    }

    /**
     * GENERATE OTOMATIS DETAIL PRESENSI HARI INI UNTUK SEMUA SISWA
     *
     * Fungsi: Membuat record presensi untuk semua siswa secara otomatis
     * Dipanggil oleh: Admin ketika klik tombol "Generate Presensi"
     *
     * Alur:
     * 1. Cek apakah hari ini libur (dalam kondisi dikomentari)
     * 2. Cek apakah presensi hari ini sudah ada
     * 3. Buat record presensi utama
     * 4. Ambil semua siswa
     * 5. Buat detail presensi untuk setiap siswa dengan status default 'alpha'
     * 6. Log activity dan beri response
     */
    public function autoGenerate($user_id)
    {
        try {
            $today = Carbon::today()->toDateString();

            // CEK APAKAH HARI INI LIBUR (FITUR INI SEMENTARA DINONAKTIFKAN)
            // $cekLibur = HariLibur::whereDate('tanggal_libur', $today)->first();
            // if ($cekLibur) {
            //     Log::warning("Generate presensi dibatalkan - Hari libur: {$cekLibur->keterangan} ({$today})");
            //     return redirect()->route('admin.detail_presensi.index')
            //         ->with('warning', ' Hari ini libur: ' . $cekLibur->keterangan . '. Presensi tidak perlu dibuat!');
            // }

            // Cek apakah sudah ada presensi hari ini
            $existing_presensi = Presensi::where('tanggal', $today)->first();
            if ($existing_presensi) {
                Log::info("Generate presensi dilewati - Presensi {$today} sudah ada");
                return redirect()->route('admin.detail_presensi.index')
                    ->with('warning', ' Presensi hari ini sudah digenerate sebelumnya!');
            }

            // Buat presensi utama untuk hari ini
            $presensi = Presensi::create([
                'tanggal' => $today,
                'created_at' => now()
            ]);

            // Ambil semua user dengan role siswa
            $siswaList = User::where('role', 'siswa')->with('kelas')->get();

            // Validasi: Pastikan ada data siswa
            if ($siswaList->count() == 0) {
                Log::error("Generate presensi gagal - Tidak ada siswa terdaftar");
                return redirect()->route('admin.detail_presensi.index')
                    ->with('error', ' Tidak ada data siswa yang ditemukan!');
            }

            // Buat detail presensi untuk setiap siswa
            foreach ($siswaList as $siswa) {
                DetailPresensi::create([
                    'presensi_id' => $presensi->id,
                    'user_id' => $siswa->id,
                    'status' => 'alpha', // Status default
                    'jam_masuk' => null,
                    'jam_pulang' => null,
                    'created_at' => now()
                ]);
            }

            // Catat activity log untuk audit trail
            activity('presensi')
                ->performedOn($presensi)
                ->causedBy(auth()->user())
                ->withProperties([
                    'tanggal' => $today,
                    'total_siswa' => $siswaList->count()
                ])
                ->log("Generate presensi {$today} untuk {$siswaList->count()} siswa");

            Log::info("Generate presensi berhasil - {$today} ({$siswaList->count()} siswa)");

            if (auth()->user()->role == 'guru') {
            return redirect()->route('guru.detail_presensi.index')
                ->with('success', 'Detail presensi hari ini berhasil dibuat untuk ' . $siswaList->count() . ' siswa!');
        } else {
            return redirect()->route('admin.detail_presensi.index')
                ->with('success', 'Detail presensi hari ini berhasil dibuat untuk ' . $siswaList->count() . ' siswa!');
        }

        } catch (\Exception $e) {
            // Handle error dengan logging
            Log::error("Generate presensi error: " . $e->getMessage());

            return redirect()->route('admin.detail_presensi.index')
                ->with('error', ' Error: ' . $e->getMessage());
        }

    }

    /**
     * FILTER PRESENSI BERDASARKAN KELAS
     *
     * Fungsi: Menampilkan data presensi berdasarkan filter kelas yang dipilih
     * Dipanggil oleh: Admin ketika memilih kelas dari dropdown filter
     *
     * Catatan: Method ini tampaknya duplikat dengan index() dan mungkin perlu direfactor
     */
    public function CariKelas(Request $request)
    {
        $kelas_id = $request->input('kelas_id');

        // Ambil semua kelas untuk dropdown filter (diurutkan berdasarkan nama)
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        // Query data presensi dengan filter kelas
        $kelas = DetailPresensi::with(['users.kelas', 'presensi'])
            ->when($kelas_id, function ($query) use ($kelas_id) {
                $query->whereHas('users.kelas', function ($q) use ($kelas_id) {
                    $q->where('id', $kelas_id);
                });
            })
            ->get()
            ->groupBy('user_id'); // Kelompokkan data berdasarkan user_id

        return view('admin.detail_presensi', compact('kelas', 'kelas_id', 'daftarKelas'));
    }

    /**
     * UPDATE STATUS DAN DISPENSASI PRESENSI
     *
     * Fungsi: Mengupdate status presensi dan catatan dispensasi untuk siswa
     * Dipanggil oleh: Admin ketika mengubah status presensi di form
     *
     * Validasi:
     * - status: wajib, harus salah dari: hadir, izin, sakit, alpha
     * - dispensasi: opsional, maksimal 150 karakter
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'dispensasi' => 'nullable|string|max:150',
        ]);

        // Cari detail presensi berdasarkan ID
        $detail = DetailPresensi::findOrFail($id);

        // Update data
        $detail->update([
            'status' => $request->status,
            'dispensasi' => $request->dispensasi,
        ]);

        // Catat activity log
        activity()
            ->performedOn($detail) // Objek yang diubah
            ->causedBy(auth()->user()) // User yang melakukan perubahan
            ->withProperties([
                'status' => $request->status,
                'dispensasi' => $request->dispensasi
            ])
            ->log('Update presensi siswa');

                if (auth()->user()->role == 'guru') {
            return redirect()->route('guru.detail_presensi.index')
                ->with('success', 'Status presensi berhasil diupdate!');
        } else {
            return redirect()->route('admin.detail_presensi.index')
                ->with('success', 'Status presensi berhasil diupdate!');
        }


        // Catatan: Kode berikut tidak akan pernah dieksekusi karena sudah return di atas
        // logActivity('presensi', "Update presensi {$user->nama}: {$oldData['status']} → {$request->status}", [
        //     'user_id' => $user->id,
        //     'old_status' => $oldData['status'],
        //     'new_status' => $request->status
        // ], $detail);
    }

    /**
     * TAMPILKAN HISTORI PRESENSI
     *
     * Fungsi: Untuk melihat data presensi hari-hari sebelumnya
     * Dipanggil oleh: Admin (fitur dalam pengembangan)
     */
    public function history()
    {
        // Method untuk melihat histori presensi hari-hari sebelumnya
        // Bisa diimplementasikan jika diperlukan
        return redirect()->route('admin.detail_presensi.index')
            ->with('info', 'Fitur histori presensi akan segera tersedia.');
    }

    /**
     * NONAKTIFKAN PENGHAPUSAN DATA PRESENSI
     *
     * Fungsi: Mencegah penghapusan data presensi untuk menjaga integritas data
     */
    public function destroy($id)
    {
        return redirect()->route('admin.detail_presensi.index')
            ->with('error', 'Data presensi tidak bisa dihapus!');
    }

    /**
     * NONAKTIFKAN PENAMBAHAN MANUAL DATA PRESENSI
     *
     * Fungsi: Mencegah penambahan manual data presensi, hanya melalui auto-generate
     */
    public function store(Request $request)
    {
        return redirect()->route('admin.detail_presensi.index')
            ->with('error', 'Data presensi tidak bisa ditambah manual!');
    }
}
