<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalKendaraan = $user->kendaraans()->count();
        $totalServis = $user->kendaraans()->withCount('transaksis')->get()->sum('transaksis_count');
        
        $servisAktif = $user->kendaraans()
            ->with(['transaksis' => function($query) {
                $query->whereIn('status', ['menunggu', 'diproses'])
                      ->with('detailTransaksis.layanan')
                      ->latest();
            }])
            ->get()
            ->pluck('transaksis')
            ->flatten();

        return view('pages.user.dashboard', compact('user', 'totalKendaraan', 'totalServis', 'servisAktif'));
    }
}

