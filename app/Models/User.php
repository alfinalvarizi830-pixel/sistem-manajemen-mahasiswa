<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Pastikan ini diset jika tabelnya bukan bernama 'users' (jika default, biarkan saja)
    protected $table = 'users'; 

    protected $fillable = [
        'nim',
        'name',
        'email',
        'password',
        'role',
        'google_id',
        'google_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // TAMBAHKAN FUNGSI INI:
    // Supaya User bisa tahu data Mahasiswa-nya lewat relasi NIM
    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'nim', 'nim');
    }
}