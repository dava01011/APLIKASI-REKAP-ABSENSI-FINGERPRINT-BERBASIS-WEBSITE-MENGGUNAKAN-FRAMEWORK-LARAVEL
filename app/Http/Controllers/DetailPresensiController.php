<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\DetailPresensi;
use App\Models\Presensi;
use App\Models\Kelas;
use Carbon\Carbon;

class DetailPresensiController extends Controller
{
        // Tampilkan halaman presensi (HANYA DATA HARI INI)
    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $kelasId = $request->input('kelas_id');

        // Ambil detail presensi hanya untuk hari ini
        $detail_presensi = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('user', function($query) {
                $query->where('role', 'siswa');
            })
            ->whereHas('presensi', function($query) use ($today) {
                $query->where('tanggal', $today);
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->whereHas('user', function ($q2) use ($kelasId) {
                    $q2->where('kelas_id', $kelasId);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $kelas = Kelas::all();
        $tanggal_presensi = Carbon::today()->isoFormat('dddd, D MMMM YYYY');

        return view('admin.detail_presensi', compact(
            'detail_presensi',
            'kelas',
            'kelasId',
            'tanggal_presensi'
        ));
    }


    // Generate otomatis detail presensi hari ini untuk semua siswa
    public function autoGenerate($guru_id)
    {
        try {
            $today = Carbon::today()->toDateString();

            // Cek apakah sudah ada presensi hari ini
            $existing_presensi = Presensi::where('tanggal', $today)->first();
            if ($existing_presensi) {
                // Jika sudah ada, tetap redirect tapi dengan warning
                return redirect()->route('admin.detail_presensi.index')
                    ->with('warning', 'Presensi hari ini sudah digenerate sebelumnya!');
            }

            // Buat presensi untuk guru/hari ini
            $presensi = Presensi::create([
                'tanggal' => $today,
                'user_id' => $guru_id,
                'created_at' => now()
            ]);

            // Ambil hanya user dengan role siswa
            $siswaList = User::where('role', 'siswa')->with('kelas')->get();

            if ($siswaList->count() == 0) {
                return redirect()->route('admin.detail_presensi.index')
                    ->with('error', 'Tidak ada data siswa yang ditemukan!');
            }

            // Buat detail presensi untuk setiap siswa
            foreach ($siswaList as $siswa) {
                DetailPresensi::create([
                    'presensi_id' => $presensi->id,
                    'user_id' => $siswa->id,
                    'status' => 'alpha', // Default status
                    'created_at' => now()
                ]);
            }

            return redirect()->route('admin.detail_presensi.index')
                ->with('success', 'Detail presensi hari ini berhasil dibuat untuk ' . $siswaList->count() . ' siswa!');

        } catch (\Exception $e) {
            return redirect()->route('admin.detail_presensi.index')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function CariKelas(Request $request)
    {
        $kelas_id = $request->input('kelas_id');

        // ambil semua kelas untuk isi combo box
        // $daftarKelas = Kelas::all();
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        // query laporan per kelas
        $kelas = DetailPresensi::with(['users.kelas', 'presensi'])
            ->when($kelas_id, function ($query) use ($kelas_id) {
                $query->whereHas('users.kelas', function ($q) use ($kelas_id) {
                    $q->where('id', $kelas_id);
                });
            })
            ->get()
            ->groupBy('user_id'); // dikelompokkan per siswa

        return view('admin.detail_presensi', compact('kelas', 'kelas_id', 'daftarKelas'));
    }




    // Update hanya status & dispensasi
    public function update(Request $request, $id)
    {
        $request->validate([
        'status' => 'required|in:hadir,izin,sakit,alpha',
        'dispensasi' => 'nullable|string|max:150',
    ]);

    $detail = DetailPresensi::findOrFail($id);
    $detail->update([
        'status' => $request->status,
        'dispensasi' => $request->dispensasi,
    ]);

    // simpan log aktivitas
    activity()
        ->performedOn($detail) // objek yg diubah
        ->causedBy(auth()->user()) // siapa yg ubah
        ->withProperties([
            'status' => $request->status,
            'dispensasi' => $request->dispensasi
        ])
        ->log('Update presensi siswa');

    return redirect()->route('admin.detail_presensi')
        ->with('success', 'Status presensi berhasil diupdate!');
    }

    // Tambahkan method untuk melihat histori presensi (jika diperlukan)
    public function history()
    {
        // Method untuk melihat histori presensi hari-hari sebelumnya
        // Bisa diimplementasikan jika diperlukan
        return redirect()->route('admin.detail_presensi.index')
            ->with('info', 'Fitur histori presensi akan segera tersedia.');
    }

    // Nonaktifkan method lainnya
    public function destroy($id)
    {
        return redirect()->route('admin.detail_presensi.index')
            ->with('error', 'Data presensi tidak bisa dihapus!');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.detail_presensi.index')
            ->with('error', 'Data presensi tidak bisa ditambah manual!');
    }
}
