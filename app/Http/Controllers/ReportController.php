<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\DetailPresensi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * LAPORAN HARIAN
     *
     * Fungsi: Menampilkan laporan presensi harian dengan filter tanggal dan kelas.
     * Dapat diakses oleh: Admin dan Guru.
     */
    public function harian(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        $kelas_id = $request->input('kelas_id');

        $laporan = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('presensi', function ($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            })
            ->when($kelas_id, function ($q) use ($kelas_id) {
                $q->whereHas('user', function ($q2) use ($kelas_id) {
                    $q2->where('kelas_id', $kelas_id);
                });
            })
            ->get();

        $kelas = Kelas::all();

        // Gunakan view berbeda jika perlu, tapi default-nya pakai admin view
        $view = auth()->user()->role == 'guru'
            ? 'admin.laporan_harian'
            : 'admin.laporan_harian';

        return view($view, compact('laporan', 'tanggal', 'kelas'));
    }

    /**
     * LAPORAN BULANAN
     *
     * Fungsi: Menampilkan laporan presensi bulanan dengan filter bulan dan kelas.
     * Dapat diakses oleh: Admin dan Guru.
     */
    public function bulanan(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $kelasId = $request->input('kelas_id');

        $laporan = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('presensi', function ($q) use ($bulan) {
                $q->where('tanggal', 'like', $bulan . '%');
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->whereHas('user', function ($q2) use ($kelasId) {
                    $q2->where('kelas_id', $kelasId);
                });
            })
            ->get()
            ->groupBy('user_id');

        $kelas = Kelas::all();

        $view = auth()->user()->role == 'guru'
            ? 'admin.laporan_bulanan'
            : 'admin.laporan_bulanan';

        return view($view, compact('laporan', 'bulan', 'kelas', 'kelasId'));
    }

    /**
     * EXPORT LAPORAN HARIAN KE PDF
     *
     * Fungsi: Mengekspor laporan harian ke format PDF untuk dicetak/dilihat.
     */
    public function harianPdf(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        $kelas_id = $request->input('kelas_id');

        $laporan = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('presensi', function ($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            })
            ->when($kelas_id, function ($q) use ($kelas_id) {
                $q->whereHas('user', function ($q2) use ($kelas_id) {
                    $q2->where('kelas_id', $kelas_id);
                });
            })
            ->get();

        $kelas = $kelas_id ? Kelas::find($kelas_id) : null;

        $view = auth()->user()->role == 'guru'
            ? 'admin.export.laporan_harian_pdf'
            : 'admin.export.laporan_harian_pdf';

        $pdf = Pdf::loadView($view, compact('laporan', 'tanggal', 'kelas'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream("laporan_harian_{$tanggal}.pdf");
    }

    /**
     * EXPORT LAPORAN BULANAN KE PDF
     *
     * Fungsi: Mengekspor laporan bulanan ke format PDF untuk dicetak/dilihat.
     */
    public function bulananPdf(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $kelasId = $request->input('kelas_id');

        $laporan = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('presensi', function ($q) use ($bulan) {
                $q->where('tanggal', 'like', $bulan . '%');
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->whereHas('user', function ($q2) use ($kelasId) {
                    $q2->where('kelas_id', $kelasId);
                });
            })
            ->get()
            ->groupBy('user_id');

        $kelas = $kelasId ? Kelas::find($kelasId) : null;

        $view = auth()->user()->role == 'guru'
            ? 'admin.export.laporan_bulanan_pdf'
            : 'admin.export.laporan_bulanan_pdf';

        $pdf = Pdf::loadView($view, compact('laporan', 'bulan', 'kelas'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream("laporan_bulanan_{$bulan}.pdf");
    }
}
