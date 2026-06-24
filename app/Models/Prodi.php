<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Mahasiswa; // 🔥 WAJIB ditambahkan

class Prodi extends Model
{
    protected $table = 'prodi';

    protected $fillable = [
        'nama_prodi'
    ];

    /**
     * Relasi One-to-Many: Satu Prodi memiliki banyak Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'prodi_id', 'id');
    }
}