<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Presensi;
use App\Models\HariLibur;
use App\Models\DetailPresensi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GeneratePresensiCommand extends Command
{
    /**
     * NAMA DAN SIGNATURE COMMAND
     *
     * - signature: Nama command yang akan dipanggil di Artisan
     * - description: Deskripsi tujuan command untuk dokumentasi
     */
    protected $signature = 'presensi:generate';
    protected $description = 'Generate presensi otomatis setiap hari untuk semua siswa';

    /**
     * METHOD HANDLE - EKSEKUSI UTAMA COMMAND
     *
     * Fungsi: Menjalankan proses generate presensi harian secara otomatis
     * Dipanggil oleh: Laravel Scheduler setiap hari
     *
     * Alur Logika:
     * 1. Cek hari Sabtu/Minggu -> Skip generate
     * 2. Cek hari libur nasional -> Skip generate
     * 3. Cek apakah sudah ada presensi hari ini -> Skip generate ulang
     * 4. Buat record presensi utama
     * 5. Buat detail presensi untuk semua siswa dengan status default 'alpha'
     * 6. Log hasil eksekusi
     */
    public function handle()
    {
        // Tanggal hari ini dalam berbagai format
        $today = Carbon::today();
        $tanggal = $today->toDateString(); // Format: YYYY-MM-DD
        $dayName = $today->format('l'); // Nama hari dalam bahasa Inggris (Monday, Tuesday, dst)

        // ========== VALIDASI 1: CEK HARI AKHIR PEKAN ==========
        if ($dayName === 'Saturday' || $dayName === 'Sunday') {
            $this->warn("Hari ini {$dayName}, tidak dilakukan generate presensi otomatis.");
            Log::info("Presensi otomatis dilewati karena hari akhir pekan ({$dayName}) - {$tanggal}");
            return Command::SUCCESS;
        }

        // ========== VALIDASI 2: CEK HARI LIBUR NASIONAL ==========
        $cekLibur = HariLibur::whereDate('tanggal_libur', $tanggal)->first();
        if ($cekLibur) {
            $this->warn("Hari ini libur: {$cekLibur->keterangan}");
            Log::info("Presensi otomatis dilewati karena hari libur ({$cekLibur->keterangan}) - {$tanggal}");
            return Command::SUCCESS;
        }

        // ========== VALIDASI 3: CEK PRESENSI SUDAH ADA ==========
        $presensi = Presensi::whereDate('tanggal', $tanggal)->first();
        if ($presensi) {
            $this->warn("Presensi tanggal {$tanggal} sudah ada sebelumnya, lewati generate ulang.");
            Log::info("Presensi otomatis dilewati (sudah ada) - {$tanggal}");
            return Command::SUCCESS;
        }

        // ========== EKSEKUSI: BUAT PRESENSI BARU ==========

        // Buat record presensi utama untuk hari ini
        $presensi = Presensi::create([
            'tanggal' => $tanggal,
            'keterangan' => 'Presensi otomatis harian',
            'created_at' => now(),
        ]);

        // Ambil semua user dengan role siswa
        $siswaList = User::where('role', 'siswa')->get();

        // Validasi: Pastikan ada data siswa
        if ($siswaList->isEmpty()) {
            $this->error("Tidak ada data siswa ditemukan.");
            Log::warning("Presensi otomatis gagal - tidak ada siswa terdaftar ({$tanggal})");
            return Command::FAILURE;
        }

        // ========== GENERATE DETAIL PRESENSI PER SISWA ==========
        $count = 0;
        foreach ($siswaList as $siswa) {
            DetailPresensi::create([
                'presensi_id' => $presensi->id, // Relasi ke presensi utama
                'user_id' => $siswa->id,        // Relasi ke user/siswa
                'status' => 'alpha',            // Status default: alpha (tidak hadir)
                'jam_masuk' => null,            // Akan diupdate saat absen fingerprint
                'jam_pulang' => null,           // Akan diupdate saat absen pulang
                'created_at' => now(),
            ]);
            $count++;
        }

        // ========== LOG HASIL SUKSES ==========
        $this->info("Presensi tanggal {$tanggal} berhasil digenerate untuk {$count} siswa.");
        Log::info("Presensi otomatis berhasil ({$tanggal}) - total {$count} siswa.");

        return Command::SUCCESS;
    }
}
