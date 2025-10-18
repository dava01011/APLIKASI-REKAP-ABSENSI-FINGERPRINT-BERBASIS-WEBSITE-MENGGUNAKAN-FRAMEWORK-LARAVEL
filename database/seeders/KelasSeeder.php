<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kelas::create([
            'nama_kelas' => 'XII-RPL-B',
            'deskripsi' => '',
        ]);

        Kelas::create([
            'nama_kelas' => 'XII-TEI-A',
            'deskripsi' => '',
        ]);

        //     DB::table('kelas')->insert([
        //     [
        //         'nama_kelas' => 'XII-RPL-B',
        //         'deskripsi' => '',
        //     ],
        //     [
        //         'nama_kelas' => 'XII-TEI-A',
        //         'deskripsi' => '',
        //     ],
        // ]);
    }
}
