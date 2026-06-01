<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Support\Facades\Auth;

class RiwayatServisController extends Controller
{
    public function index()
    {
        $kendaraans = Auth::user()->kendaraans()->withCount('transaksis')->latest()->get();
        return view('pages.user.riwayat_servis', compact('kendaraans'));
    }

    public function show(Kendaraan $kendaraan)
    {
        if ($kendaraan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        $kendaraan->load(['transaksis.detailTransaksis.layanan']);
        return view('pages.user.riwayat_servis', compact('kendaraan'));
    }
}
