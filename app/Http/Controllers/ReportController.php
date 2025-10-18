<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Models\DetailPresensi;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    //laporan harian
    public function harian(Request $request)
    {
    $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
    $kelas_id = $request->input('kelas_id');

    $laporan = DetailPresensi::with(['user.kelas','presensi'])
        ->whereHas('presensi', function($q) use ($tanggal) {
            $q->whereDate('tanggal', $tanggal);
        })
        ->when($kelas_id, function($q) use ($kelas_id) {
            $q->whereHas('user', function($q2) use ($kelas_id) {
                $q2->where('kelas_id', $kelas_id);
            });
        })
        ->get();

    $kelas = Kelas::all();

    return view('admin.laporan_harian', compact('laporan','tanggal','kelas'));
    }
    //laporan bulanan
    public function bulanan(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $kelasId = $request->input('kelas_id');

        $laporan = DetailPresensi::with(['user.kelas', 'presensi'])
            ->whereHas('presensi', function ($q) use ($bulan) {
                $q->where('tanggal', 'like', $bulan.'%');
            })
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->whereHas('user', function ($q2) use ($kelasId) {
                    $q2->where('kelas_id', $kelasId);
                });
            })
            ->get()
            ->groupBy('user_id');

        $kelas = Kelas::all();

        return view('admin.laporan_bulanan', compact('laporan','bulan','kelas','kelasId'));
    }

        // 🔽 Print Harian ke PDF (langsung tampil di browser)
    public function harianPdf(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        $kelas_id = $request->input('kelas_id');

        $laporan = DetailPresensi::with(['user.kelas','presensi'])
            ->whereHas('presensi', function($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            })
            ->when($kelas_id, function($q) use ($kelas_id) {
                $q->whereHas('user', function($q2) use ($kelas_id) {
                    $q2->where('kelas_id', $kelas_id);
                });
            })
            ->get();

        $pdf = Pdf::loadView('admin.export.laporan_harian_pdf', compact('laporan','tanggal'))
            ->setPaper('A4', 'landscape');

        return $pdf->stream("laporan_harian_{$tanggal}.pdf");
    }

    // 🔽 Print Bulanan ke PDF (langsung tampil di browser)
    public function bulananPdf(Request $request)
    {

    $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
    $kelasId = $request->input('kelas_id');

    $laporan = DetailPresensi::with(['user.kelas', 'presensi'])
        ->whereHas('presensi', function ($q) use ($bulan) {
            $q->where('tanggal', 'like', $bulan.'%');
        })
        ->when($kelasId, function ($q) use ($kelasId) {
            $q->whereHas('user', function ($q2) use ($kelasId) {
                $q2->where('kelas_id', $kelasId);
            });
        })
        ->get()
        ->groupBy('user_id');

    $pdf = Pdf::loadView('admin.export.laporan_bulanan_pdf', compact('laporan','bulan','kelasId'))
        ->setPaper('A4', 'landscape');

    return $pdf->stream("laporan_bulanan_{$bulan}.pdf");
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
