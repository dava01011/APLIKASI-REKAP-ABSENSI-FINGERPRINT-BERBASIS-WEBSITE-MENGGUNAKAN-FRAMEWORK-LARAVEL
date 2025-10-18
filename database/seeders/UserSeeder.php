<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'admin',
            'id_bot_tele' => '123456789', // opsional
        ]);

        // Petugas
        User::create([
            'nama' => 'Petugas Absensi',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'petugas',
            'id_bot_tele' => null,
        ]);

        // Guru
        User::create([
            'nama' => 'Guru',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'guru',
            'id_bot_tele' => null,
        ]);

        // Siswa
        User::create([
            'nama' => 'Siswa',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('123'),
            'kelas_id' => 'XII-RPL-B',
            'role' => 'siswa',
            'id_bot_tele' => null,
        ]);
    }
}
