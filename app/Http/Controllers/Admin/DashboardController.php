<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\MasterLayanan;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = User::where('role', 'user')->count();
        $totalKendaraan = Kendaraan::count();
        $totalLayanan = MasterLayanan::count();
        $totalTransaksi = Transaksi::count();
        $transaksiTerbaru = Transaksi::with('kendaraan')->latest()->take(5)->get();

        return view('pages.admin.dashboard', compact(
            'totalPelanggan',
            'totalKendaraan',
            'totalLayanan',
            'totalTransaksi',
            'transaksiTerbaru'
        ));
    }
}
