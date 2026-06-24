<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->upsert([
            [
                'nim' => '202312345',
                'name' => 'Mahasiswa Demo',
                'password' => bcrypt('123456'),
                'role' => 'mahasiswa',
            ],
            [
                'nim' => '0001',
                'name' => 'Kelvin',
                'password' => bcrypt('12345'),
                'role' => 'mahasiswa',
            ],

            [
                'nim' => '00022',
                'name' => 'rian',
                'password' => bcrypt('admin123'),
                'role' => 'Admin',
            ],
        ], ['nim'], ['name', 'password', 'role']);
    }
}
