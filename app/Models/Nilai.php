<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */
    protected $table = 'nilais';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */
    protected $fillable = [

        'mahasiswa_id',

        'kode_matkul',

        'mata_kuliah',

        'sks',

        'nilai',

        'mutu',

        'semester',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE MAHASISWA
    |--------------------------------------------------------------------------
    */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | GET BOBOT NILAI
    |--------------------------------------------------------------------------
    */
    public function getBobotAttribute()
    {
        return match ($this->nilai) {

            'A' => 4,
            'B' => 3,
            'C' => 2,
            'D' => 1,
            default => 0,

        };
    }
}