<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * MENAMPILKAN DAFTAR USER (ADMIN/GURU)
     *
     * Fungsi: Menampilkan semua user dengan role admin dan guru yang aktif
     * Dipanggil oleh: Admin ketika mengakses halaman manajemen user
     *
     * Filter:
     * - Hanya user dengan role 'admin' atau 'guru'
     * - Hanya user yang tidak di-soft delete (deleted_at is NULL)
     */
    public function index()
    {
        // Ambil user dengan role admin/guru yang tidak di soft delete
        $user = User::whereIn('role', ['admin', 'guru'])
                    ->whereNull('deleted_at')
                    ->get();

        return view('admin.user', compact('user'));
    }

    /**
     * MENAMPILKAN DAFTAR SISWA
     *
     * Fungsi: Menampilkan semua siswa yang aktif dengan data kelas
     * Dipanggil oleh: Admin ketika mengakses halaman manajemen siswa
     *
     * Fitur:
     * - Hanya siswa (role = 'siswa') yang aktif
     * - Eager loading data kelas untuk performa
     * - Data kelas untuk dropdown form
     */
    public function indexSiswa()
    {
        // Ambil siswa yang tidak di soft delete dengan data kelas
        $user = User::where('role', 'siswa')
                    ->whereNull('deleted_at')
                    ->with('kelas')
                    ->get();

        // Data kelas untuk dropdown form
        $kelas = Kelas::all();

        return view('admin.siswa', compact('user', 'kelas'));
    }

    /**
     * MENYIMPAN USER BARU (ADMIN/GURU)
     *
     * Fungsi: Menyimpan data user baru untuk role admin, guru, atau petugas
     * Dipanggil oleh: Admin ketika submit form tambah user
     *
     * Validasi:
     * - nama: wajib
     * - email: wajib, format email, unique
     * - password: wajib
     * - role: wajib, harus admin/guru/petugas/siswa
     * - NIS: opsional, numeric
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'role' => 'required|in:admin,guru,petugas,siswa',
            'NIS' => 'nullable|numeric',
        ]);

        // Buat user baru
        $user = new User;
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;
        $user->NIS =  null;
        $user->kelas_id =  null;
        $user->fingerprint_id = null;
        $user->is_enrolled = 0; // Default belum enroll fingerprint
        $user->enroll_flag = 0; // Default tidak dalam proses enroll
        $user->save();

        // Catat activity log
        activity('user')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'create',
                'role' => $user->role,
                'attributes' => [
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role,
                ]
            ])
            ->log("Menambahkan user baru: {$user->nama} ({$user->role})");

        return redirect('/admin/user')->with('success', 'Data user berhasil ditambahkan!');
    }

    /**
     * MENYIMPAN SISWA BARU
     *
     * Fungsi: Menyimpan data siswa baru dengan fitur auto-add ke presensi hari ini
     * Dipanggil oleh: Admin ketika submit form tambah siswa
     *
     * Fitur Khusus:
     * - Auto-generate ke presensi hari ini (jika sudah ada)
     * - Set default fingerprint status
     * - Logging lengkap
     */
    public function storeSiswa(Request $request)
    {
        $request->validate([
            'NIS' => 'required|unique:users,NIS',
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        // Buat siswa baru
        $user = new User;
        $user->NIS = $request->NIS;
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->kelas_id = $request->kelas_id;
        $user->role = 'siswa';
        $user->fingerprint_id = null;
        $user->is_enrolled = false;
        $user->enroll_flag = false;
        $user->save();

        // Log pembuatan siswa
        Log::info('=== SISWA CREATED ===', [
            'user_id' => $user->id,
            'nama' => $user->nama,
            'NIS' => $user->NIS
        ]);

        // ✅ FITUR AUTO-ADD KE PRESENSI HARI INI
        $today = \Carbon\Carbon::today()->toDateString();
        $presensiHariIni = \App\Models\Presensi::where('tanggal', $today)->first();

        if ($presensiHariIni) {
            // Cek apakah siswa sudah ada di detail presensi hari ini
            $sudahAda = \App\Models\DetailPresensi::where('presensi_id', $presensiHariIni->id)
                ->where('user_id', $user->id)
                ->exists();

            if (!$sudahAda) {
                // Tambahkan siswa ke detail presensi hari ini
                \App\Models\DetailPresensi::create([
                    'presensi_id' => $presensiHariIni->id,
                    'user_id' => $user->id,
                    'status' => 'alpha', // Status default
                    'created_at' => now()
                ]);

                Log::info('=== SISWA AUTO ADDED TO PRESENSI ===', [
                    'user_id' => $user->id,
                    'presensi_id' => $presensiHariIni->id,
                    'tanggal' => $today
                ]);
            }
        }

        // Log activity (jika function logActivity tersedia)
        if (function_exists('logActivity')) {
            logActivity('siswa', "Menambahkan siswa: {$user->nama} (NIS: {$user->NIS})", [
                'user_id' => $user->id,
                'NIS' => $user->NIS,
                'kelas_id' => $user->kelas_id,
                'auto_added_to_presensi' => $presensiHariIni ? true : false
            ], $user);
        }

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * MENGUPDATE DATA USER (ADMIN/GURU)
     *
     * Fungsi: Mengupdate data user yang sudah ada
     * Dipanggil oleh: Admin ketika submit form edit user
     *
     * Fitur:
     * - Password hanya diupdate jika diisi
     * - Validasi email unique dengan ignore ID saat ini
     * - Audit log perubahan data
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldData = $user->toArray();

        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,guru,petugas',
        ]);

        // Update data user
        $user->nama = $request->nama;
        $user->email = $request->email;

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->role = $request->role;
        $user->save();

        // Catat activity log dengan data sebelum dan sesudah
        activity('user')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'update',
                'old' => [
                    'nama' => $oldData['nama'],
                    'email' => $oldData['email'],
                    'role' => $oldData['role']
                ],
                'new' => [
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role
                ]
            ])
            ->log("Mengubah data user: {$user->nama} ({$user->role})");

        return redirect('/admin/user')->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * MENGUPDATE DATA SISWA
     *
     * Fungsi: Mengupdate data siswa yang sudah ada
     * Dipanggil oleh: Admin ketika submit form edit siswa
     *
     * Fitur Khusus:
     * - Tracking perubahan kelas
     * - Validasi NIS unique dengan ignore ID saat ini
     */
    public function updateSiswa(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldData = $user->toArray();
        $oldKelas = $user->kelas;

        $request->validate([
            'NIS' => 'required|unique:users,NIS,' . $id,
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        // Update data siswa
        $user->NIS = $request->NIS;
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->kelas_id = $request->kelas_id;
        $user->save();

        $newKelas = $user->fresh()->kelas;

        // Catat activity log dengan detail perubahan
        activity('siswa')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'update',
                'old' => [
                    'NIS' => $oldData['NIS'],
                    'nama' => $oldData['nama'],
                    'email' => $oldData['email'],
                    'kelas' => $oldKelas->nama_kelas ?? '-'
                ],
                'new' => [
                    'NIS' => $user->NIS,
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'kelas' => $newKelas->nama_kelas ?? '-'
                ]
            ])
            ->log("Mengubah data siswa: {$user->nama} (NIS: {$user->NIS})");

        Log::info('=== SISWA UPDATED ===', [
            'user_id' => $user->id,
            'nama' => $user->nama
        ]);

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * MENONAKTIFKAN USER (SOFT DELETE)
     *
     * Fungsi: Melakukan soft delete pada user admin/guru
     * Dipanggil oleh: Admin ketika klik tombol nonaktifkan user
     *
     * Konsep Soft Delete:
     * - Data tidak dihapus permanen dari database
     * - Hanya di-set deleted_at timestamp
     * - Bisa di-restore kembali
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $userData = $user->toArray();

        // Soft delete user
        $user->delete();

        // Catat activity log
        activity('user')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'soft_delete',
                'deleted_data' => [
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role
                ]
            ])
            ->log("Menonaktifkan user: {$user->nama} ({$user->role})");

        Log::info('=== USER SOFT DELETED ===', [
            'user_id' => $user->id,
            'nama' => $user->nama,
            'role' => $user->role,
            'deleted_at' => $user->deleted_at
        ]);

        return redirect('/admin/user')->with('success', 'Data user berhasil dinonaktifkan!');
    }

    /**
     * MENONAKTIFKAN SISWA (SOFT DELETE)
     *
     * Fungsi: Melakukan soft delete pada siswa
     * Dipanggil oleh: Admin ketika klik tombol nonaktifkan siswa
     *
     * Data yang dicatat:
     * - Informasi fingerprint terkait
     * - Data kelas
     * - Status enroll
     */
    public function destroySiswa(string $id)
    {
        $user = User::findOrFail($id);
        $kelas = $user->kelas;

        // Soft delete siswa
        $user->delete();

        // Catat activity log dengan detail lengkap
        activity('siswa')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'soft_delete',
                'deleted_data' => [
                    'NIS' => $user->NIS,
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'kelas' => $kelas->nama_kelas ?? '-',
                    'fingerprint_id' => $user->fingerprint_id,
                    'is_enrolled' => $user->is_enrolled
                ]
            ])
            ->log("Menonaktifkan siswa: {$user->nama} (NIS: {$user->NIS}) - Kelas: " . ($kelas->nama_kelas ?? '-'));

        Log::info('=== SISWA SOFT DELETED ===', [
            'user_id' => $user->id,
            'nama' => $user->nama,
            'fingerprint_id' => $user->fingerprint_id,
            'deleted_at' => $user->deleted_at
        ]);

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil dinonaktifkan!');
    }

    /**
     * MENAMPILKAN USER YANG DINONAKTIFKAN
     *
     * Fungsi: Menampilkan data user admin/guru yang sudah di soft delete
     * Dipanggil oleh: Admin ketika mengakses halaman trash user
     */
    public function trashedUser()
    {
        $user = User::onlyTrashed()
                    ->whereIn('role', ['admin', 'guru'])
                    ->get();

        return view('admin.user_trashed', compact('user'));
    }

    /**
     * MENAMPILKAN SISWA YANG DINONAKTIFKAN
     *
     * Fungsi: Menampilkan data siswa yang sudah di soft delete
     * Dipanggil oleh: Admin ketika mengakses halaman trash siswa
     */
    public function trashedSiswa()
    {
        $user = User::onlyTrashed()
                    ->where('role', 'siswa')
                    ->with('kelas')
                    ->get();

        return view('admin.siswa_trashed', compact('user'));
    }

    /**
     * MENGAKTIFKAN KEMBALI USER
     *
     * Fungsi: Restore user admin/guru yang sebelumnya di soft delete
     * Dipanggil oleh: Admin ketika klik tombol restore di halaman trash
     */
    public function restoreUser($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        // Catat activity log
        activity('user')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'restore',
                'restored_data' => [
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role
                ]
            ])
            ->log("Mengaktifkan kembali user: {$user->nama} ({$user->role})");

        return redirect('/admin/user/trashed')->with('success', 'User berhasil diaktifkan kembali!');
    }

    /**
     * MENGAKTIFKAN KEMBALI SISWA
     *
     * Fungsi: Restore siswa yang sebelumnya di soft delete
     * Dipanggil oleh: Admin ketika klik tombol restore di halaman trash siswa
     */
    public function restoreSiswa($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        // Catat activity log
        activity('siswa')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'restore',
                'restored_data' => [
                    'NIS' => $user->NIS,
                    'nama' => $user->nama,
                    'email' => $user->email
                ]
            ])
            ->log("Mengaktifkan kembali siswa: {$user->nama} (NIS: {$user->NIS})");

        return redirect('/admin/siswa/trashed')->with('success', 'Siswa berhasil diaktifkan kembali!');
    }
}
