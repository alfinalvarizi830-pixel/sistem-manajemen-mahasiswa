<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */
    protected $table = 'pengumumen';

    /*
    |--------------------------------------------------------------------------
    | FIELD YANG BOLEH DIISI
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'status'
    ];
}