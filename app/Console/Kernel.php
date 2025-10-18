<?php

namespace App\Console;

use App\Models\User;
use App\Models\Presensi;
use App\Models\DetailPresensi;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        // Jalan tiap hari jam 00:01
        // $schedule->command('presensi:generate')->dailyAt('00:01');
        $schedule->command('presensi:generate')->everyMinute();
    }

    // protected function generatePresensiHarian()
    // {
    //     $tanggal = now()->toDateString();

    //     // Ambil semua siswa
    //     $users = User::where('role', 'siswa')->get();

    //     foreach ($users as $user) {
    //         // Cek apakah sudah ada record hari ini
    //         $presensi = Presensi::firstOrCreate(
    //             ['tanggal' => $tanggal],
    //             ['keterangan' => 'Presensi otomatis']
    //         );

    //         DetailPresensi::firstOrCreate(
    //             ['presensi_id' => $presensi->id, 'user_id' => $user->id],
    //             [
    //                 'status' => 'alpha',
    //                 'jam_masuk' => null,
    //                 'jam_pulang' => null
    //             ]
    //         );
    //     }
    // }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
