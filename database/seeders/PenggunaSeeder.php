<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
     //Menjalankan database seeder

    public function run(): void
    {
        $dataPengguna = [
            [
                'nama_lengkap' => 'Administrator',
                'email' => 'admin@tiketbola.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_telepon' => '081234567890',
                'peran' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_telepon' => '081298765432',
                'peran' => 'pengguna',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza',
                'email' => 'siti@gmail.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_telepon' => '081277778888',
                'peran' => 'pengguna',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Andi Pratama',
                'email' => 'andi@gmail.com',
                'kata_sandi' => Hash::make('password123'),
                'nomor_telepon' => '081266665555',
                'peran' => 'pengguna',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('pengguna')->insert($dataPengguna);
    }
}