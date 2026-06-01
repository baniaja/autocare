<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Kendaraan;
use App\Models\MasterLayanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('kendaraan.user')->latest()->paginate(10);
        return view('pages.admin.transaksi.index', compact('transaksis'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['kendaraan.user', 'detailTransaksis.layanan']);
        return view('pages.admin.transaksi.show', compact('transaksi'));
    }

    public function invoice(Transaksi $transaksi)
    {
        $transaksi->load(['kendaraan.user', 'detailTransaksis.layanan']);
        return view('pages.admin.transaksi.show', compact('transaksi'));
    }

    public function proses(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Transaksi ini tidak dapat diproses.');
        }

        $transaksi->update(['status' => 'diproses']);

        return back()->with('success', 'Transaksi berhasil diterima dan sedang diproses.');
    }

    // FUNGSI BARU: Untuk membatalkan/menolak transaksi
    public function batal(Transaksi $transaksi)
    {
        if (in_array($transaksi->status, ['menunggu', 'diproses'])) {
            $transaksi->update(['status' => 'dibatalkan']);
            return back()->with('success', 'Booking/Transaksi berhasil dibatalkan.');
        }

        return back()->with('error', 'Transaksi yang sudah selesai tidak dapat dibatalkan.');
    }

    public function showSelesai(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'diproses') {
            return back()->with('error', 'Transaksi ini belum dalam status diproses.');
        }

        $transaksi->load(['kendaraan.user', 'detailTransaksis.layanan']);
        $layanans = MasterLayanan::all();

        return view('pages.admin.transaksi.selesai', compact('transaksi', 'layanans'));
    }

    public function selesai(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'diproses') {
            return back()->with('error', 'Transaksi ini belum dalam status diproses.');
        }

        $validated = $request->validate([
            'kilometer_sekarang' => 'required|integer|min:0',
            'layanan_tambahan_ids' => 'nullable|array',
            'layanan_tambahan_ids.*' => 'exists:master_layanans,id',
        ]);

        DB::transaction(function () use ($transaksi, $validated) {
            $totalBiaya = 0;

            // Hitung total dari layanan yang sudah ada
            foreach ($transaksi->detailTransaksis as $detail) {
                $totalBiaya += $detail->harga_satuan;
            }

            // Tambah layanan tambahan jika ada
            if (!empty($validated['layanan_tambahan_ids'])) {
                $layanans = MasterLayanan::whereIn('id', $validated['layanan_tambahan_ids'])->get();
                foreach ($layanans as $layanan) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'layanan_id' => $layanan->id,
                        'harga_satuan' => $layanan->harga,
                    ]);
                    $totalBiaya += $layanan->harga;
                }
            }

            $transaksi->update([
                'status' => 'selesai',
                'kilometer_sekarang' => $validated['kilometer_sekarang'],
                'total_biaya' => $totalBiaya,
            ]);
        });

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil diselesaikan. Invoice siap dicetak.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Data Transaksi berhasil dihapus permanen dari sistem.');
    }
}