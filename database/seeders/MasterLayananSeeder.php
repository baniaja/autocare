<?php

namespace Database\Seeders;

use App\Models\MasterLayanan;
use Illuminate\Database\Seeder;

class MasterLayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            ['nama_layanan' => 'Ganti Oli Mesin', 'harga' => 150000],
            ['nama_layanan' => 'Servis CVT', 'harga' => 250000],
            ['nama_layanan' => 'Ganti Kampas Rem', 'harga' => 120000],
            ['nama_layanan' => 'Tune Up Mesin', 'harga' => 300000],
            ['nama_layanan' => 'Ganti Busi', 'harga' => 80000],
            ['nama_layanan' => 'Cuci Mesin', 'harga' => 100000],
            ['nama_layanan' => 'Ganti Filter Udara', 'harga' => 90000],
            ['nama_layanan' => 'Servis Injeksi', 'harga' => 200000],
            ['nama_layanan' => 'Ganti Oli Gardan', 'harga' => 130000],
            ['nama_layanan' => 'Poles Body', 'harga' => 350000],
        ];

        foreach ($layanans as $layanan) {
            MasterLayanan::create($layanan);
        }
    }
}

