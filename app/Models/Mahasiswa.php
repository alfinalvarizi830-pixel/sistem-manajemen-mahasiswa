<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Mahasiswa extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';
    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */
    protected $fillable = [

        'user_id',
        'prodi_id',

        'nim',
        'nama',
        'email',

        'angkatan',
        'status',
        'role',

        'password',

        'hp',
        'alamat',
        'pos',

        'foto',

        'google_id',
        'google_token',

    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */
    protected $hidden = [

        'password',
        'remember_token',

    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */
    protected $casts = [

        'email_verified_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE PRODI
    |--------------------------------------------------------------------------
    */
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE USER
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KHS
    |--------------------------------------------------------------------------
    */
    public function khs()
    {
        return $this->hasMany(Khs::class, 'mahasiswa_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI NILAI
    |--------------------------------------------------------------------------
    */
    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI JADWAL
    |--------------------------------------------------------------------------
    */
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'mahasiswa_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | FOTO MAHASISWA
    |--------------------------------------------------------------------------
    */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {

            return asset('storage/' . $this->foto);

        }

        return asset('images/default-user.png');
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO DELETE USER
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($mahasiswa) {

            optional($mahasiswa->user)->delete();

        });
    }
}