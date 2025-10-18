<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
    // Total semua user
    $totalUser = User::count();

    // Total guru
    $totalGuru = User::where('role', 'guru')->count();

    // Total siswa
    $totalSiswa = User::where('role', 'siswa')->count();

    // Presensi hari ini (jumlah siswa hadir)
    $today = Carbon::today()->toDateString();
    $presensiHariIni = \App\Models\DetailPresensi::whereDate('created_at', $today)
        ->where('status', 'hadir')
        ->count();

    // Presensi terbaru (5 siswa terakhir)
    $presensi = \App\Models\DetailPresensi::with('user')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    return view('admin.dashboard', compact(
        'totalUser',
        'totalGuru',
        'totalSiswa',
        'presensiHariIni',
        'presensi'
    ));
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
