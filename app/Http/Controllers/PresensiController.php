<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Presensi;
use App\Models\Dispensasi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data['presensi'] = Presensi::all();
        // $user = User::all();
        // $dispensasi = Dispensasi::all();
        // return view('admin.presensi',$data, compact('user', 'dispensasi'));
    $presensi = Presensi::with(['user','dispensasi'])->get();
    $users = User::all();
    // $dispensasi = Dispensasi::all();

    return view('admin.presensi', compact('users'));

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
        // $user diisi dengan objek dari model user
        $presensi = new Presensi;
        // $user->nama_user sesuai dgn nama field di table
        // $request->user sesuai dengan nama pada form input
        $presensi->user_id = $request->user_id;
        $presensi->status= $request->status;
        $presensi->jam_masuk= $request->jam_masuk;
        $presensi->jam_pulang= $request->jam_pulang;
        $presensi->dispensasi_id = $request->dispensasi_id;
        $presensi->save();
        //kembali ke halaman user
        return redirect('/admin/presensi');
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
