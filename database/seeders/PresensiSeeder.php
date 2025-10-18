<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PresensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('presensi')->insert([
            [
                'user_id' => 4, // ID siswa dari tabel users
                'tanggal' => Carbon::now()->toDateString(),
                'jam_masuk' => Carbon::now()->toTimeString(),
                'jam_pulang' => Carbon::now()->toTimeString(),
                'status' => 'Hadir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3, // ID guru dari tabel users
                'tanggal' => Carbon::now()->toDateString(),
                'jam' => Carbon::now()->toTimeString(),
                'status' => 'Hadir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
