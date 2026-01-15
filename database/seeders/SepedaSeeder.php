<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SepedaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sepeda')->insert([
            [
                'kode_sepeda' => 'SPD001',
                'jenis_id' => 1,
                'merk' => 'Polygon',
                'warna' => 'Hitam',
                'status' => 'tersedia',
                'stok' => 5
            ],
            [
                'kode_sepeda' => 'SPD002',
                'jenis_id' => 1,
                'merk' => 'United',
                'warna' => 'Merah',
                'status' => 'tersedia',
                'stok' => 3
            ],
            [
                'kode_sepeda' => 'SPD003',
                'jenis_id' => 2,
                'merk' => 'Phoenix',
                'warna' => 'Biru',
                'status' => 'tersedia',
                'stok' => 8
            ],
            [
                'kode_sepeda' => 'SPD004',
                'jenis_id' => 3,
                'merk' => 'Gesits',
                'warna' => 'Putih',
                'status' => 'tersedia',
                'stok' => 2
            ],
            [
                'kode_sepeda' => 'SPD005',
                'jenis_id' => 4,
                'merk' => 'Wimcycle',
                'warna' => 'Kuning',
                'status' => 'tersedia',
                'stok' => 4
            ]
        ]);
    }
}
