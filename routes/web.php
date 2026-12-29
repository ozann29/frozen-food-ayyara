<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root sesuai status login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect(Auth::user()->dashboardRoute());
    }

    return redirect()->route('login');
})->name('home');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// PELANGGAN ROUTES
// ==========================================
Route::prefix('pelanggan')
    ->name('pelanggan.')
    ->middleware(['auth', 'role:pelanggan'])
    ->group(function () {
        Route::get('/', [PelangganController::class, 'index'])->name('dashboard');
        Route::get('/menu', [PelangganController::class, 'index'])->name('menu');
        Route::get('/pesanan', [PelangganController::class, 'pesanan'])->name('pesanan');
        Route::post('/favorit/{barang}', [PelangganController::class, 'toggleFavorit'])->name('favorit.toggle');
        Route::post('/checkout', [PelangganController::class, 'checkout'])->name('checkout');
        Route::post('/pesanan/{transaksi}/batal', [PelangganController::class, 'batalPesanan'])->name('pesanan.batal');
    });

// ==========================================
// KASIR (POS) ROUTES
// ==========================================
Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['auth', 'role:kasir'])
    ->group(function () {
        Route::get('/', [KasirController::class, 'index'])->name('dashboard');
        Route::get('/pesanan', [KasirController::class, 'pesanan'])->name('pesanan');
        Route::post('/transaksi-langsung', [KasirController::class, 'storeLangsung'])->name('transaksi.store');
        Route::post('/pesanan/{transaksi}/konfirmasi', [KasirController::class, 'konfirmasiAplikasi'])->name('pesanan.konfirmasi');
        Route::post('/pesanan/{transaksi}/batal', [KasirController::class, 'batalAplikasi'])->name('pesanan.batal');
        Route::get('/struk/{transaksi}', [KasirController::class, 'struk'])->name('struk');
    });

// ==========================================
// ADMIN ROUTES (5 Tab Navigasi)
// ==========================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // Barang CRUD
        Route::post('/barang', [AdminController::class, 'storeBarang'])->name('barang.store');
        Route::put('/barang/{barang}', [AdminController::class, 'updateBarang'])->name('barang.update');
        Route::delete('/barang/{barang}', [AdminController::class, 'destroyBarang'])->name('barang.destroy');

        // Pelanggan CRUD
        Route::post('/pelanggan', [AdminController::class, 'storePelanggan'])->name('pelanggan.store');
        Route::put('/pelanggan/{user}', [AdminController::class, 'updatePelanggan'])->name('pelanggan.update');
        Route::delete('/pelanggan/{user}', [AdminController::class, 'destroyPelanggan'])->name('pelanggan.destroy');

        // Keuangan CRUD
        Route::post('/keuangan', [AdminController::class, 'storeKeuangan'])->name('keuangan.store');
        Route::put('/keuangan/{laporan}', [AdminController::class, 'updateKeuangan'])->name('keuangan.update');
        Route::delete('/keuangan/{laporan}', [AdminController::class, 'destroyKeuangan'])->name('keuangan.destroy');

        // Akun Pegawai CRUD (Owner / Admin / Kasir)
        Route::post('/pegawai', [AdminController::class, 'storePegawai'])->name('pegawai.store');
        Route::put('/pegawai/{user}', [AdminController::class, 'updatePegawai'])->name('pegawai.update');
        Route::delete('/pegawai/{user}', [AdminController::class, 'destroyPegawai'])->name('pegawai.destroy');

        // Print
        Route::get('/keuangan/cetak', [AdminController::class, 'cetakKeuangan'])->name('keuangan.cetak');
    });

// ==========================================
// OWNER ROUTES
// ==========================================
Route::prefix('owner')
    ->name('owner.')
    ->middleware(['auth', 'role:owner'])
    ->group(function () {
        Route::get('/', [OwnerController::class, 'index'])->name('dashboard');
        Route::get('/cetak/pembelian', [OwnerController::class, 'cetakPembelian'])->name('cetak.pembelian');
        Route::get('/cetak/stok', [OwnerController::class, 'cetakStok'])->name('cetak.stok');
        Route::get('/cetak/keuangan', [OwnerController::class, 'cetakKeuangan'])->name('cetak.keuangan');
    });
