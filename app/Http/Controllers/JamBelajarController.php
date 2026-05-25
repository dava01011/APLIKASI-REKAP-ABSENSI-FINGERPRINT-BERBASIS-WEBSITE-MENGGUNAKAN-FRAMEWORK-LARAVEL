<?php

namespace App\Http\Controllers;

use App\Models\JamBelajar;
use Illuminate\Http\Request;

class JamBelajarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data jam Belajar dan urutkan berdasarkan tanggal
    // Ambil semua data jam belajar
    $jam_belajar = JamBelajar::orderBy('id', 'asc')->get();

    // Kirim ke view
    return view('jam_belajar.index', compact('jam_belajar'));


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
