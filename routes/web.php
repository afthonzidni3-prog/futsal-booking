<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PelangganPortalController;

// ===== ROUTE PUBLIK (tidak perlu login) =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== ROUTE KHUSUS PELANGGAN (Wajib Login & Role: pelanggan) =====
Route::middleware(['auth', 'role:pelanggan'])->prefix('portal')->name('pelanggan.')->group(function () {
    // Beranda & Jadwal Pelanggan
    Route::get('/', [PelangganPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal', [PelangganPortalController::class, 'jadwal'])->name('jadwal');

    // Manajemen Booking Mandiri
    Route::get('/booking', [PelangganPortalController::class, 'indexBooking'])->name('booking.index');
    Route::get('/booking/baru', [PelangganPortalController::class, 'createBooking'])->name('booking.create');
    Route::post('/booking', [PelangganPortalController::class, 'storeBooking'])->name('booking.store');
    Route::get('/booking/{booking}', [PelangganPortalController::class, 'showBooking'])->name('booking.show');
    Route::patch('/booking/{booking}/batal', [PelangganPortalController::class, 'batalBooking'])->name('booking.batal');
    Route::get('/booking/{booking}/invoice', [PelangganPortalController::class, 'invoiceBooking'])->name('booking.invoice');

    // Pembayaran oleh Pelanggan
    Route::get('/booking/{booking}/bayar', [PelangganPortalController::class, 'bayarBooking'])->name('booking.bayar');
    Route::post('/booking/{booking}/bayar', [PelangganPortalController::class, 'storeBayar'])->name('booking.bayar.store');
});

// ===== ROUTE KHUSUS ADMINISTRATOR (Wajib Login & Role: admin) =====
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Cabang
    Route::resource('cabang', CabangController::class)->except(['show']);

    // CRUD Lapangan
    Route::resource('lapangan', LapanganController::class)->except(['show']);

    // CRUD Pelanggan
    Route::resource('pelanggan', PelangganController::class)->except(['show']);

    // Booking: index, create, store, show
    Route::resource('booking', BookingController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('booking/{booking}/batal', [BookingController::class, 'batal'])->name('booking.batal');
    Route::get('booking/{booking}/invoice', [BookingController::class, 'invoice'])->name('booking.invoice');

    // Jadwal ketersediaan lapangan
    Route::get('jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

    // CRUD Pegawai, Produk, Peralatan
    Route::resource('pegawai', PegawaiController::class)->except(['show']);
    Route::resource('produk', ProdukController::class)->except(['show']);
    Route::resource('peralatan', PeralatanController::class)->except(['show']);

    // Penjualan produk
    Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store']);

    // Pembayaran: input pembayaran per booking
    Route::get('booking/{booking}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('booking/{booking}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');

    // Laporan pendapatan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
