<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisSepedaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenis_sepeda')->insert([
            [
                'nama_jenis' => 'Sepeda Gunung',
                'tarif_per_jam' => 5000,
                'deskripsi' => 'Sepeda untuk medan berat'
            ],
            [
                'nama_jenis' => 'Sepeda Kota',
                'tarif_per_jam' => 3000,
                'deskripsi' => 'Sepeda untuk jalanan kota'
            ],
            [
                'nama_jenis' => 'Sepeda Listrik',
                'tarif_per_jam' => 10000,
                'deskripsi' => 'Sepeda dengan tenaga listrik'
            ],
            [
                'nama_jenis' => 'Sepeda Anak',
                'tarif_per_jam' => 2000,
                'deskripsi' => 'Sepeda untuk anak-anak'
            ]
        ]);
    }
}
