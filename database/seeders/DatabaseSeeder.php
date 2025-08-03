<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder-seeder Anda di sini
        $this->call([
            UserSeeder::class,
            // Anda tidak perlu membuat LogMasukSeeder atau LogLoginSeeder
            // karena log biasanya dibuat dari interaksi aplikasi, bukan seeded.
        ]);
    }
}