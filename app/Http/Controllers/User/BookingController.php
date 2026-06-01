<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\MasterLayanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create()
    {
        $kendaraans = Auth::user()->kendaraans()->latest()->get();
        $layanans = MasterLayanan::all();
        return view('pages.user.booking.create', compact('kendaraans', 'layanans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'layanan_ids' => 'required|array|min:1',
            'layanan_ids.*' => 'exists:master_layanans,id',
        ]);

        $kendaraan = Auth::user()->kendaraans()->findOrFail($validated['kendaraan_id']);

        $transaksi = Transaksi::create([
            'kendaraan_id' => $validated['kendaraan_id'],
            'tanggal' => $validated['tanggal'],
            'status' => 'menunggu',
            'total_biaya' => null,
            'kilometer_sekarang' => null,
        ]);

        foreach ($validated['layanan_ids'] as $layananId) {
            $layanan = MasterLayanan::find($layananId);
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'layanan_id' => $layananId,
                'harga_satuan' => $layanan->harga,
            ]);
        }

        return redirect()->route('user.dashboard')->with('success', 'Booking servis berhasil dikirim. Menunggu konfirmasi admin.');
    }
}

