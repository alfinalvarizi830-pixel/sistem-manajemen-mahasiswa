<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prodi')->updateOrInsert(['nama_prodi' => 'Teknik Informatika']);
        DB::table('prodi')->updateOrInsert(['nama_prodi' => 'Sistem Informasi']);
    }
}
