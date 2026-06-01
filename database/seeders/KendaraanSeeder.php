<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use Illuminate\Database\Seeder;

class KendaraanSeeder extends Seeder
{
    public function run(): void
    {
        $kendaraans = [
            ['user_id' => 2, 'plat_nomor' => 'B 1234 ABC', 'merek' => 'Honda', 'tipe' => 'Vario 150'],
            ['user_id' => 2, 'plat_nomor' => 'B 5678 DEF', 'merek' => 'Yamaha', 'tipe' => 'NMAX 155'],
            ['user_id' => 3, 'plat_nomor' => 'B 9012 GHI', 'merek' => 'Toyota', 'tipe' => 'Avanza'],
            ['user_id' => 4, 'plat_nomor' => 'B 3456 JKL', 'merek' => 'Honda', 'tipe' => 'PCX 160'],
            ['user_id' => 5, 'plat_nomor' => 'B 7890 MNO', 'merek' => 'Suzuki', 'tipe' => 'Ertiga'],
            ['user_id' => 6, 'plat_nomor' => 'B 1357 PQR', 'merek' => 'Yamaha', 'tipe' => 'Aerox 155'],
            ['user_id' => 7, 'plat_nomor' => 'B 2468 STU', 'merek' => 'Honda', 'tipe' => 'Beat Street'],
            ['user_id' => 8, 'plat_nomor' => 'B 9753 VWX', 'merek' => 'Kawasaki', 'tipe' => 'Ninja 250'],
            ['user_id' => 9, 'plat_nomor' => 'B 8642 YZA', 'merek' => 'Toyota', 'tipe' => 'Innova'],
            ['user_id' => 10, 'plat_nomor' => 'B 3579 BCD', 'merek' => 'Honda', 'tipe' => 'Scoopy'],
        ];

        foreach ($kendaraans as $kendaraan) {
            Kendaraan::create($kendaraan);
        }
    }
}

