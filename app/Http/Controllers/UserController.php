<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //menampilkan halaman kategori
        // query memanggil data dari db
        $data['user'] = User::all();
        //mengirim data ke halaman kategori
        $kelas = Kelas::all();
        return view('admin.user',$data, compact('kelas'));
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
        $user = new User;
        // $user->nama_user sesuai dgn nama field di table
        // $request->user sesuai dengan nama pada form input
        $user->nama = $request->nama;
        $user->email= $request->email;
        $user->password= $request->password;
        $user->role= $request->role;
        $user->kelas_id = $request->kelas_id;
        $user->save();
        //kembali ke halaman user
        return redirect('/admin/user');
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
    public function update(Request $request, $id)
    {
        //mengambil data dari form edit
        $user = User::findOrFail($id);
        $user->nama = $request->nama;
        $user->email= $request->email;
        $user->role= $request->role;
        $user->kelas_id = $request->kelas_id;
        $user->save();
        //kembali ke halaman user
        return redirect('/admin/user');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         //menghapus data user berdasarkan id
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('/admin/user');
    }
}
