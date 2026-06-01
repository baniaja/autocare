<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use Illuminate\Database\Seeder;

class DetailTransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $details = [
            ['transaksi_id' => 1, 'layanan_id' => 1, 'harga_satuan' => 150000],
            ['transaksi_id' => 2, 'layanan_id' => 2, 'harga_satuan' => 250000],
            ['transaksi_id' => 3, 'layanan_id' => 3, 'harga_satuan' => 120000],
            ['transaksi_id' => 4, 'layanan_id' => 4, 'harga_satuan' => 300000],
            ['transaksi_id' => 5, 'layanan_id' => 1, 'harga_satuan' => 150000],
            ['transaksi_id' => 5, 'layanan_id' => 5, 'harga_satuan' => 80000],
            ['transaksi_id' => 5, 'layanan_id' => 7, 'harga_satuan' => 90000],
            ['transaksi_id' => 6, 'layanan_id' => 2, 'harga_satuan' => 250000],
            ['transaksi_id' => 6, 'layanan_id' => 6, 'harga_satuan' => 100000],
            ['transaksi_id' => 6, 'layanan_id' => 8, 'harga_satuan' => 200000],
            ['transaksi_id' => 7, 'layanan_id' => 9, 'harga_satuan' => 130000],
            ['transaksi_id' => 8, 'layanan_id' => 10, 'harga_satuan' => 350000],
            ['transaksi_id' => 9, 'layanan_id' => 4, 'harga_satuan' => 300000],
            ['transaksi_id' => 9, 'layanan_id' => 1, 'harga_satuan' => 150000],
            ['transaksi_id' => 9, 'layanan_id' => 5, 'harga_satuan' => 80000],
            ['transaksi_id' => 10, 'layanan_id' => 3, 'harga_satuan' => 120000],
            ['transaksi_id' => 10, 'layanan_id' => 7, 'harga_satuan' => 90000],
        ];

        foreach ($details as $detail) {
            DetailTransaksi::create($detail);
        }
    }
}

