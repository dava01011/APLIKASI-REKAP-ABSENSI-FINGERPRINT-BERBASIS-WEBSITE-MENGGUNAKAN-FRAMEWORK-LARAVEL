<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\HariLibur;
use Illuminate\Http\Request;
use App\Models\DetailPresensi;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = date('Y-m-d');
        $now = Carbon::now();

        // ============================================
        // 1. STATISTIK UTAMA (Disesuaikan berdasarkan role)
        // ============================================

        if ($user->role === 'admin') {
            // Total Siswa (untuk admin)
            $totalSiswa = User::where('role', 'siswa')->count();
            $siswaEnrolled = User::where('role', 'siswa')->where('is_enrolled', true)->count();
            $siswaBelumEnrolled = $totalSiswa - $siswaEnrolled;
            $persenEnrolled = $totalSiswa > 0 ? round(($siswaEnrolled / $totalSiswa) * 100, 1) : 0;
        } else {
            // Untuk guru, hanya data yang relevan
            $totalSiswa = User::where('role', 'siswa')->count();
            $siswaEnrolled = null;
            $siswaBelumEnrolled = null;
            $persenEnrolled = null;
        }

        // ============================================
        // 2. PRESENSI HARI INI (Semua role)
        // ============================================

        $presensiHariIni = Presensi::where('tanggal', $today)->first();

        if ($presensiHariIni) {
            // Hadir (ada jam_masuk)
            $hadirHariIni = DetailPresensi::where('presensi_id', $presensiHariIni->id)
                ->whereNotNull('jam_masuk')
                ->count();

            // Tidak Hadir (alpha + jam_masuk NULL)
            $tidakHadirHariIni = DetailPresensi::where('presensi_id', $presensiHariIni->id)
                ->where('status', 'alpha')
                ->whereNull('jam_masuk')
                ->count();

            // Terlambat (jam_masuk > 07:30:00)
            $terlambatHariIni = DetailPresensi::where('presensi_id', $presensiHariIni->id)
                ->whereNotNull('jam_masuk')
                ->where('jam_masuk', '>', '07:30:00')
                ->count();

            // Izin + Sakit
            $izinHariIni = DetailPresensi::where('presensi_id', $presensiHariIni->id)
                ->whereIn('status', ['izin', 'sakit'])
                ->count();

            // Detail siswa hadir hari ini (untuk table)
            $siswaHadirHariIni = DetailPresensi::where('presensi_id', $presensiHariIni->id)
                ->whereNotNull('jam_masuk')
                ->with(['user.kelas'])
                ->orderBy('jam_masuk', 'asc')
                ->limit(10)
                ->get();

            $presensiDibuat = true;
        } else {
            $hadirHariIni = 0;
            $tidakHadirHariIni = 0;
            $terlambatHariIni = 0;
            $izinHariIni = 0;
            $siswaHadirHariIni = collect();
            $presensiDibuat = false;
        }

        // ============================================
        // 3. SISWA BELUM ENROLLED (Hanya untuk admin)
        // ============================================

        if ($user->role === 'admin') {
            $siswaBelumEnrolledDetail = User::where('role', 'siswa')
                ->where('is_enrolled', false)
                ->with('kelas')
                ->orderBy('nama', 'asc')
                ->limit(10)
                ->get();
        } else {
            $siswaBelumEnrolledDetail = collect();
        }

        // ============================================
        // 4. ACTIVITY LOG TERBARU (Hanya untuk admin)
        // ============================================

        if ($user->role === 'admin') {
            $recentActivities = Activity::with(['causer', 'subject'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } else {
            $recentActivities = collect();
        }

        // ============================================
        // 5. HARI LIBUR & TANGGAL PENTING (Semua role)
        // ============================================

        $hariLibur = $this->getHolidays();
        $nextHoliday = $this->getNextHoliday();

        // ============================================
        // 6. STATISTIK MINGGUAN (7 Hari Terakhir)
        // ============================================

        $statistikMingguan = $this->getWeeklyStats();

        // ============================================
        // 7. TOP 5 SISWA RAJIN (Semua role)
        // ============================================

        $siswaRajin = $this->getTopStudents();

        // ============================================
        // 8. KELAS DENGAN KEHADIRAN TERTINGGI (Semua role)
        // ============================================

        $kelasStats = $this->getClassStats($today);

        // ============================================
        // 9. FINGERPRINT SENSOR STATUS (Hanya admin)
        // ============================================

        if ($user->role === 'admin') {
            $sensorStatus = [
                'total_templates' => $siswaEnrolled,
                'capacity' => 200,
                'percentage' => round(($siswaEnrolled / 200) * 100, 1)
            ];
        } else {
            $sensorStatus = [
                'total_templates' => 0,
                'capacity' => 0,
                'percentage' => 0
            ];
        }

        // ============================================
        // 10. QUICK STATS (Disesuaikan berdasarkan role)
        // ============================================

        if ($user->role === 'admin') {
            $quickStats = [
                'total_presensi_bulan_ini' => Presensi::whereMonth('tanggal', $now->month)
                    ->whereYear('tanggal', $now->year)
                    ->count(),
                'rata_rata_kehadiran' => $this->getAverageAttendance(),
                'total_scan_hari_ini' => Activity::where('log_name', 'attendance')
                    ->whereDate('created_at', $today)
                    ->count(),
            ];
        } else {
            // Untuk guru, hanya statistik yang relevan
            $quickStats = [
                'total_presensi_bulan_ini' => Presensi::whereMonth('tanggal', $now->month)
                    ->whereYear('tanggal', $now->year)
                    ->count(),
                'rata_rata_kehadiran' => $this->getAverageAttendance(),
                'total_scan_hari_ini' => 0, // Guru tidak perlu akses ke activity log
            ];
        }

        return view('admin.dashboard', compact(
            'totalSiswa',
            'siswaEnrolled',
            'siswaBelumEnrolled',
            'persenEnrolled',
            'hadirHariIni',
            'tidakHadirHariIni',
            'terlambatHariIni',
            'izinHariIni',
            'presensiDibuat',
            'siswaHadirHariIni',
            'siswaBelumEnrolledDetail',
            'recentActivities',
            'hariLibur',
            'nextHoliday',
            'statistikMingguan',
            'siswaRajin',
            'kelasStats',
            'sensorStatus',
            'quickStats',
            'user'
        ));
    }

    /**
     * Get Holidays & Important Dates
     */
    private function getHolidays()
    {
        return HariLibur::orderBy('tanggal_libur', 'asc')->get();
    }

    private function getNextHoliday()
    {
        $today = Carbon::today();

        return HariLibur::where('tanggal_libur', '>=', $today)
            ->orderBy('tanggal_libur', 'asc')
            ->first();
    }

    /**
     * Get Weekly Statistics (7 Days)
     */
    private function getWeeklyStats()
    {
        $stats = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dayName = Carbon::parse($date)->locale('id')->isoFormat('ddd');

            $presensi = Presensi::where('tanggal', $date)->first();

            if ($presensi) {
                $hadir = DetailPresensi::where('presensi_id', $presensi->id)
                    ->whereNotNull('jam_masuk')
                    ->count();

                $alpha = DetailPresensi::where('presensi_id', $presensi->id)
                    ->where('status', 'alpha')
                    ->whereNull('jam_masuk')
                    ->count();
            } else {
                $hadir = 0;
                $alpha = 0;
            }

            $stats[] = [
                'tanggal' => $date,
                'hari' => $dayName,
                'hadir' => $hadir,
                'alpha' => $alpha
            ];
        }

        return $stats;
    }

    /**
     * Get Top 5 Students (Most Punctual)
     */
    private function getTopStudents()
    {
        $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::now()->endOfMonth()->format('Y-m-d');

        return DetailPresensi::select('user_id', DB::raw('COUNT(*) as total_hadir'))
            ->whereNotNull('jam_masuk')
            ->where('jam_masuk', '<=', '07:30:00')
            ->whereHas('presensi', function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);
            })
            ->groupBy('user_id')
            ->orderBy('total_hadir', 'desc')
            ->limit(5)
            ->with(['user.kelas'])
            ->get();
    }

    /**
     * Get Class Statistics
     */
    private function getClassStats($today)
    {
        $presensi = Presensi::where('tanggal', $today)->first();

        if (!$presensi) {
            return collect();
        }

        return Kelas::withCount([
            'users as total_siswa' => function($q) {
                $q->where('role', 'siswa');
            },
            'users as hadir' => function($q) use ($presensi) {
                $q->whereHas('detailPresensi', function($q2) use ($presensi) {
                    $q2->where('presensi_id', $presensi->id)
                       ->whereNotNull('jam_masuk');
                });
            }
        ])->get()->map(function($kelas) {
            $kelas->persentase = $kelas->total_siswa > 0
                ? round(($kelas->hadir / $kelas->total_siswa) * 100, 1)
                : 0;
            return $kelas;
        })->sortByDesc('persentase');
    }

    /**
     * Get Average Attendance (This Month)
     */
    private function getAverageAttendance()
    {
        $now = Carbon::now();

        $totalPresensi = Presensi::whereMonth('tanggal', $now->month)
            ->whereYear('tanggal', $now->year)
            ->count();

        if ($totalPresensi == 0) {
            return 0;
        }

        $totalSiswa = User::where('role', 'siswa')->count();

        $totalHadir = DetailPresensi::whereHas('presensi', function($q) use ($now) {
            $q->whereMonth('tanggal', $now->month)
              ->whereYear('tanggal', $now->year);
        })->whereNotNull('jam_masuk')->count();

        $expectedTotal = $totalPresensi * $totalSiswa;

        return $expectedTotal > 0 ? round(($totalHadir / $expectedTotal) * 100, 1) : 0;
    }
}
