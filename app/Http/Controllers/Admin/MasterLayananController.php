<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterLayanan;
use Illuminate\Http\Request;

class MasterLayananController extends Controller
{
    public function index()
    {
        $layanans = MasterLayanan::latest()->paginate(10);
        return view('pages.admin.master_layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('pages.admin.master_layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
        ]);

        MasterLayanan::create($validated);

        return redirect()->route('admin.master-layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(MasterLayanan $master_layanan)
    {
        return view('pages.admin.master_layanan.edit', compact('master_layanan'));
    }

    public function update(Request $request, MasterLayanan $master_layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
        ]);

        $master_layanan->update($validated);

        return redirect()->route('admin.master-layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(MasterLayanan $master_layanan)
    {
        $master_layanan->delete();
        return redirect()->route('admin.master-layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
