<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        // Ambil semua user yang rolenya 'user' (pelanggan), beserta relasi kendaraannya
        $pelanggans = User::where('role', 'user')
                          ->with('kendaraans') // Pastikan relasi ini ada di Model User
                          ->latest()
                          ->paginate(10);

        return view('pages.admin.pelanggan.index', compact('pelanggans'));
    }
}