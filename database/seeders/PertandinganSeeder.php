<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PertandinganSeeder extends Seeder
{
    //Menjalankan database seeder

    public function run(): void
    {
        $dataPertandingan = [
            [
                'nama_tim_tuan_rumah' => 'Persib Bandung',
                'nama_tim_tamu' => 'Persija Jakarta',
                'tanggal_waktu_pertandingan' => Carbon::now()->addDays(7)->setTime(19, 0, 0),
                'nama_stadion' => 'Stadion Gelora Bandung Lautan Api',
                'kota_stadion' => 'Bandung',
                'kapasitas_tiket' => 38000,
                'tiket_tersedia' => 38000,
                'harga_tiket' => 150000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tim_tuan_rumah' => 'Persib Bandung',
                'nama_tim_tamu' => 'Persebaya Surabaya',
                'tanggal_waktu_pertandingan' => Carbon::now()->addDays(10)->setTime(15, 30, 0),
                'nama_stadion' => 'Stadion Gelora Bandung Lautan Api',
                'kota_stadion' => 'Bandung',
                'kapasitas_tiket' => 38000,
                'tiket_tersedia' => 38000,
                'harga_tiket' => 120000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tim_tuan_rumah' => 'Persib Bandung',
                'nama_tim_tamu' => 'PSM Makassar',
                'tanggal_waktu_pertandingan' => Carbon::now()->addDays(14)->setTime(18, 0, 0),
                'nama_stadion' => 'Stadion Gelora Bandung Lautan Api',
                'kota_stadion' => 'Bandung',
                'kapasitas_tiket' => 38000,
                'tiket_tersedia' => 38000,
                'harga_tiket' => 100000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tim_tuan_rumah' => 'Persib Bandung',
                'nama_tim_tamu' => 'Bali United',
                'tanggal_waktu_pertandingan' => Carbon::now()->addDays(21)->setTime(19, 30, 0),
                'nama_stadion' => 'Stadion Gelora Bandung Lautan Api',
                'kota_stadion' => 'Bandung',
                'kapasitas_tiket' => 38000,
                'tiket_tersedia' => 38000,
                'harga_tiket' => 130000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tim_tuan_rumah' => 'Persib Bandung',
                'nama_tim_tamu' => 'Persita Tangerang',
                'tanggal_waktu_pertandingan' => Carbon::now()->addDays(28)->setTime(15, 0, 0),
                'nama_stadion' => 'Stadion Gelora Bandung Lautan Api',
                'kota_stadion' => 'Bandung',
                'kapasitas_tiket' => 38000,
                'tiket_tersedia' => 38000,
                'harga_tiket' => 90000,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('pertandingan')->insert($dataPertandingan);
    }
}