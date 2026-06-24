<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Khs;

class KhsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | SEMESTER 1
        |--------------------------------------------------------------------------
        */

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '101',
            'mata_kuliah' => 'Pendidikan Pancasila',
            'sks' => 2,
            'nilai' => 'A',
            'mutu' => 8,
            'semester' => 1,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '104',
            'mata_kuliah' => 'Bahasa Inggris I',
            'sks' => 2,
            'nilai' => 'A',
            'mutu' => 8,
            'semester' => 1,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '894',
            'mata_kuliah' => 'Dasar Pemrograman',
            'sks' => 4,
            'nilai' => 'A',
            'mutu' => 16,
            'semester' => 1,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '207',
            'mata_kuliah' => 'Logika dan Algoritma',
            'sks' => 3,
            'nilai' => 'B',
            'mutu' => 9,
            'semester' => 1,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEMESTER 2
        |--------------------------------------------------------------------------
        */

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '0515',
            'mata_kuliah' => 'Konsep Basis Data',
            'sks' => 3,
            'nilai' => 'A',
            'mutu' => 12,
            'semester' => 2,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '0610',
            'mata_kuliah' => 'Web Programming I',
            'sks' => 3,
            'nilai' => 'A',
            'mutu' => 12,
            'semester' => 2,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '694',
            'mata_kuliah' => 'Aplikasi Basis Data',
            'sks' => 3,
            'nilai' => 'A',
            'mutu' => 12,
            'semester' => 2,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '240',
            'mata_kuliah' => 'Sistem Informasi Manajemen',
            'sks' => 3,
            'nilai' => 'B',
            'mutu' => 9,
            'semester' => 2,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEMESTER 3
        |--------------------------------------------------------------------------
        */

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '0367',
            'mata_kuliah' => 'Metodologi Penelitian',
            'sks' => 3,
            'nilai' => 'A',
            'mutu' => 12,
            'semester' => 3,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '0405',
            'mata_kuliah' => 'Keamanan Basis Data',
            'sks' => 3,
            'nilai' => 'A',
            'mutu' => 12,
            'semester' => 3,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '0407',
            'mata_kuliah' => 'Web Programming II',
            'sks' => 3,
            'nilai' => 'A',
            'mutu' => 12,
            'semester' => 3,
        ]);

        Khs::create([
            'mahasiswa_id' => 7,
            'kode_matkul' => '0624',
            'mata_kuliah' => 'Statistika dan Probabilitas',
            'sks' => 3,
            'nilai' => 'B',
            'mutu' => 9,
            'semester' => 3,
        ]);
    }
}