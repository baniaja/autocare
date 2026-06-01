<?php

namespace Database\Seeders;

use App\Models\Transaksi;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $transaksis = [
            ['kendaraan_id' => 1, 'tanggal' => '2025-01-10', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'menunggu'],
            ['kendaraan_id' => 2, 'tanggal' => '2025-01-11', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'menunggu'],
            ['kendaraan_id' => 3, 'tanggal' => '2025-01-12', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'diproses'],
            ['kendaraan_id' => 4, 'tanggal' => '2025-01-13', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'diproses'],
            ['kendaraan_id' => 5, 'tanggal' => '2025-01-14', 'total_biaya' => 270000, 'kilometer_sekarang' => 45000, 'status' => 'selesai'],
            ['kendaraan_id' => 6, 'tanggal' => '2025-01-15', 'total_biaya' => 380000, 'kilometer_sekarang' => 32000, 'status' => 'selesai'],
            ['kendaraan_id' => 7, 'tanggal' => '2025-01-16', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'menunggu'],
            ['kendaraan_id' => 8, 'tanggal' => '2025-01-17', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'menunggu'],
            ['kendaraan_id' => 9, 'tanggal' => '2025-01-18', 'total_biaya' => 500000, 'kilometer_sekarang' => 78000, 'status' => 'selesai'],
            ['kendaraan_id' => 10, 'tanggal' => '2025-01-19', 'total_biaya' => null, 'kilometer_sekarang' => null, 'status' => 'diproses'],
        ];

        foreach ($transaksis as $transaksi) {
            Transaksi::create($transaksi);
        }
    }
}

