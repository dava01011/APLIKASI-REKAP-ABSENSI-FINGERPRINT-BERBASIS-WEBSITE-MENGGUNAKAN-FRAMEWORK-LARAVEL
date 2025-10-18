<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Presensi;
use App\Models\DetailPresensi;
use Illuminate\Console\Command;

class GeneratePresensiCommand extends Command
{
    protected $signature = 'presensi:generate';
    protected $description = 'Generate presensi otomatis setiap hari';

    public function handle()
    {
        $today = Carbon::today()->toDateString();

        // Buat record presensi untuk hari ini jika belum ada
        $presensi = Presensi::firstOrCreate(
            ['tanggal' => $today],
            ['keterangan' => 'Presensi otomatis']
        );

        // Ambil semua siswa
        $siswa = User::where('role', 'siswa')->get();

        $count = 0;
        foreach ($siswa as $s) {
            $created = DetailPresensi::firstOrCreate([
                'presensi_id' => $presensi->id,
                'user_id'     => $s->id,
            ], [
                'status'      => 'alpha', // default status
                'jam_masuk'   => null,
                'jam_pulang'  => null,
            ]);

            if ($created->wasRecentlyCreated) $count++;
        }

        $this->info("Presensi tanggal {$today} berhasil digenerate untuk {$count} siswa baru.");
    }
}
