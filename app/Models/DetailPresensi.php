<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPresensi extends Model
{
    use HasFactory;

    protected $table = 'detail_presensi';

    protected $fillable = [
        'presensi_id',
        'user_id',
        'status',
        'jam_masuk',
        'jam_pulang',
        'dispensasi',
    ];

    // Relasi ke User (siswa)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Presensi (absensi harian)
    public function presensi()
    {
        return $this->belongsTo(Presensi::class, 'presensi_id');
    }
}
