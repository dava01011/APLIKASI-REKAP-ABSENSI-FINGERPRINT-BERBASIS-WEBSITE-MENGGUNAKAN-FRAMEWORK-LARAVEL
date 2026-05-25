<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'kelas'; // sesuaikan nama tabel

    protected $dates = ['deleted_at'];
    protected $fillable = [
        'id',
        'nama_kelas',
        'deskripsi',
    ];

    // Relasi: 1 kelas punya banyak user (siswa)
    public function users()
    {
        return $this->hasMany(User::class, 'kelas_id', 'id');
    }

}
