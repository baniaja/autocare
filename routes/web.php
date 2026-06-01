<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MasterLayananController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\KendaraanController;
use App\Http\Controllers\User\RiwayatServisController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login'); // Memanggil showAdminLogin
Route::get('/register', [AuthController::class, 'showUserRegister'])->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('master-layanan', MasterLayananController::class);
    Route::resource('pelanggan', PelangganController::class)->only(['index']);
    Route::resource('transaksi', TransaksiController::class)->only(['index', 'show', 'destroy']);
    Route::get('transaksi/{transaksi}/invoice', [TransaksiController::class, 'invoice'])->name('transaksi.invoice');
    Route::post('transaksi/{transaksi}/proses', [TransaksiController::class, 'proses'])->name('transaksi.proses');
    Route::get('transaksi/{transaksi}/selesai', [TransaksiController::class, 'showSelesai'])->name('transaksi.selesai');
    Route::post('transaksi/{transaksi}/selesai', [TransaksiController::class, 'selesai'])->name('transaksi.selesai.post');
    Route::post('transaksi/{transaksi}/batal', [TransaksiController::class, 'batal'])->name('transaksi.batal');
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'isUser'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::resource('kendaraan', KendaraanController::class);
    Route::get('/riwayat-servis', [RiwayatServisController::class, 'index'])->name('riwayat-servis');
    Route::get('/riwayat-servis/{kendaraan}', [RiwayatServisController::class, 'show'])->name('riwayat-servis.show');
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');