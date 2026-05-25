<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Kelas;
use App\Models\DetailPresensi;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    //mendaftarkan nama tabel yang ada di database
    protected $table = 'users';


    protected $dates = ['deleted_at']; // ✅ TAMBAH INI
    protected $fillable = [
        'NIS',
        'fingerprint_id',
        'nama',
        'email',
        'password',
        'role',
        'kelas_id',
        'enroll_flag',
        'is_enrolled',
    ];

 // Spatie Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama', 'email', 'role', 'NIS', 'kelas_id', 'fingerprint_id', 'is_enrolled'])
            ->logOnlyDirty() // Hanya log field yang berubah
            ->dontSubmitEmptyLogs() // Jangan log jika tidak ada perubahan
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => "Siswa baru ditambahkan: {$this->nama}",
                'updated' => "Data siswa diperbarui: {$this->nama}",
                'deleted' => "Siswa dihapus: {$this->nama}",
                default => "{$eventName} pada {$this->nama}"
            });
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Kategori adalah nama model
    //kategori-id adalah nama foreignkey
    //id adalah primary key dari tabel kategori
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }

    public function detailPresensi()
{
    return $this->hasMany(DetailPresensi::class, 'user_id', 'id');
}

}
