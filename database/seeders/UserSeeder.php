<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user')->insert([
            [
                'name' => 'Admin Gudang',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'Manajemen Gudang',
                'nama_user' => 'Bayu', // <--- TAMBAHKAN BARIS INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'User Biasa',
                'username' => 'user',
                'password' => Hash::make('password'),
                'role' => 'user',
                'nama_user' => 'Udin', // <--- TAMBAHKAN BARIS INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kepala Gudang',
                'username' => 'kepala',
                'password' => Hash::make('password'),
                'role' => 'Kepala Gudang',
                'nama_user' => 'Andi', // <--- TAMBAHKAN BARIS INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Staf Gudang',
                'username' => 'staf',
                'password' => Hash::make('password'),
                'role' => 'Admin Gudang',
                'nama_user' => 'Citra', // <--- TAMBAHKAN BARIS INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}