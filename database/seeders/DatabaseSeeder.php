<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Panggil seeder lain jika ada
        $this->call([
            BarangSeeder::class,
            NormalisasiSeeder::class,
        ]);

        // Buat user admin jika belum ada
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('123456')
            ]
        );
    }
}