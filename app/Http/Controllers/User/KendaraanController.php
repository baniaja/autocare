<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Auth::user()->kendaraans()->latest()->get();
        return view('pages.user.kendaraan', compact('kendaraans'));
    }

    public function create()
    {
        return view('pages.user.kendaraan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:kendaraans,plat_nomor',
            'merek' => 'required|string|max:255',
            'tipe' => 'required|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        Kendaraan::create($validated);

        return redirect()->route('user.kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        if ($kendaraan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        return view('pages.user.kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        if ($kendaraan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:kendaraans,plat_nomor,' . $kendaraan->id,
            'merek' => 'required|string|max:255',
            'tipe' => 'required|string|max:255',
        ]);

        $kendaraan->update($validated);

        return redirect()->route('user.kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kendaraan ini.');
        }

        $kendaraan->delete();

        return redirect()->route('user.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}

