<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->upsert([
            [
                'nim' => '202312345',
                'nama' => 'Mahasiswa Demo',
                'prodi_id' => 1,
                'angkatan' => 2023,
                'alamat' => 'Pontianak',
            ],
            [
                'nim' => '0001',
                'nama' => 'Kelvin',
                'prodi_id' => 1,
                'angkatan' => 2024,
                'alamat' => 'Jakarta',
            ],
        ], ['nim'], ['nama', 'prodi_id', 'angkatan', 'alamat']);
    }
}
