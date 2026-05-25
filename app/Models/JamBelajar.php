<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JamBelajar extends Model
{
    use HasFactory;

    protected $table = 'jam_belajar'; // sesuaikan nama tabel


    protected $fillable = [
        'id',
        'hari',
        'jam_masuk',
        'jam_pulang',
    ];
}
