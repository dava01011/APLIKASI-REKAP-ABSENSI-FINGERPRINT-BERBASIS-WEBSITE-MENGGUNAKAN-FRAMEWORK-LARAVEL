<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi'; // sesuaikan nama tabel

    protected $fillable = [
        'user_id',
        'tanggal',

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
