<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //menampilkan halaman kelas
        // query memanggil data dari db
        $data['kelas'] = Kelas::all();
        //mengirim data ke halaman kategori
        return view('admin.kelas',$data);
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
         // Validasi input
        $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        // Simpan data kelas ke database
        $kelas = new Kelas();
        $kelas->nama_kelas = $request->nama_kelas;
        $kelas->deskripsi = null;
        $kelas->save();

        // Catat aktivitas
        activity('kelas')
            ->performedOn($kelas)
            ->causedBy(auth()->user())
            ->withProperties([
                'action' => 'create',
                'attributes' => [
                    'nama_kelas' => $kelas->nama_kelas,
                    'deskripsi' => $kelas->deskripsi,
                ]
            ])
            ->log("Menambahkan kelas baru: {$kelas->nama_kelas}");

        // Redirect dengan pesan sukses
        return redirect('/admin/kelas')->with('success', 'Data kelas berhasil ditambahkan!');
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
    // Ambil data lama kelas
    $kelas = Kelas::findOrFail($id);
    $oldData = $kelas->toArray();

    // Validasi input
    $request->validate([
        'nama_kelas' => 'required|string|max:100',
        'deskripsi' => 'nullable|string|max:255',
    ]);

    // Update data kelas
    $kelas->nama_kelas = $request->nama_kelas;
    $kelas->deskripsi = null;
    $kelas->save();

    // LOG: Kelas updated
    activity('kelas')
        ->performedOn($kelas)
        ->causedBy(auth()->user())
        ->withProperties([
            'action' => 'update',
            'old' => [
                'nama_kelas' => $oldData['nama_kelas'],
                'deskripsi' => $oldData['deskripsi'] ?? null,
            ],
            'new' => [
                'nama_kelas' => $kelas->nama_kelas,
                'deskripsi' => $kelas->deskripsi ?? null,
            ],
        ])
        ->log("Mengubah data kelas: {$oldData['nama_kelas']} → {$kelas->nama_kelas}");

    // Redirect dengan pesan sukses
    return redirect('/admin/kelas')->with('success', 'Data kelas berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    // Cari data kelas berdasarkan ID
    $kelas = Kelas::findOrFail($id);
    $kelasData = $kelas->toArray();

    // LOG: Kelas akan dihapus
    activity('kelas')
        ->performedOn($kelas)
        ->causedBy(auth()->user())
        ->withProperties([
            'action' => 'delete',
            'deleted_data' => [
                'nama_kelas' => $kelas->nama_kelas,
                'deskripsi' => $kelas->deskripsi,
            ]
        ])
        ->log("Menghapus data kelas: {$kelas->nama_kelas}");

    // Simpan juga ke Laravel log
    \Log::info('=== KELAS DELETED ===', [
        'kelas_id' => $kelas->id,
        'nama_kelas' => $kelas->nama_kelas,
        'deleted_by' => auth()->user()->name ?? 'System',
    ]);

    // Hapus data kelas
    $kelas->delete();

    // Redirect kembali dengan pesan sukses
    return redirect('/admin/kelas')->with('success', 'Data kelas berhasil dihapus!');
}

}
