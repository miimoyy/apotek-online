<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\JenisObatController;
use App\Http\Controllers\Admin\DistributorController;
use App\Http\Controllers\Admin\PembelianController;
use App\Http\Controllers\Admin\PenjualanController as AdminPenjualanController;
use App\Http\Controllers\Admin\PengirimanController;
use App\Http\Controllers\Admin\MetodeBayarController;
use App\Http\Controllers\Admin\JenisPengirimanController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\KeranjangController;
use App\Http\Controllers\Customer\ProfilController;

/*
|--------------------------------------------------------------------------
| Customer Routes (Frontend)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('customer.home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('customer.katalog');
Route::get('/obat/{obat}', [HomeController::class, 'detailObat'])->name('customer.obat.detail');

// Customer Auth
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.post');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register.post');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Customer Protected Routes
Route::middleware('pelanggan.auth')->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('customer.keranjang');
    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])->name('customer.keranjang.tambah');
    Route::patch('/keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('customer.keranjang.update');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'hapus'])->name('customer.keranjang.hapus');

    Route::get('/checkout', [KeranjangController::class, 'checkout'])->name('customer.checkout');
    Route::post('/checkout', [KeranjangController::class, 'prosesCheckout'])->name('customer.checkout.proses');

    Route::get('/pesanan', [ProfilController::class, 'pesanan'])->name('customer.pesanan');
    Route::get('/pesanan/{penjualan}', [ProfilController::class, 'detailPesanan'])->name('customer.pesanan.detail');
    Route::post('/pesanan/{penjualan}/upload-bukti', [ProfilController::class, 'uploadBuktiBayar'])->name('customer.pesanan.uploadBukti');

    Route::get('/profil', [ProfilController::class, 'index'])->name('customer.profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('customer.profil.update');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Backend) - Semua role login di /admin/login
|--------------------------------------------------------------------------
| Hak Akses Per Role:
| - pemilik & admin  : Akses penuh semua fitur
| - apoteker          : Obat, Jenis Obat, Pembelian, Pengiriman
| - kasir             : Penjualan, Metode Bayar, Pelanggan, Obat (lihat)
| - karyawan          : Distributor, Jenis Pengiriman, Obat (lihat)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

        // Dashboard - Semua role bisa akses
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // ============================================
        // OBAT - View: semua role | CRUD: pemilik, admin, apoteker
        // ============================================
        Route::get('/obat', [ObatController::class, 'index'])->name('admin.obat.index');
        Route::middleware('role:admin,pemilik,apoteker')->group(function () {
            Route::get('/obat/create', [ObatController::class, 'create'])->name('admin.obat.create');
            Route::post('/obat', [ObatController::class, 'store'])->name('admin.obat.store');
            Route::get('/obat/{obat}/edit', [ObatController::class, 'edit'])->name('admin.obat.edit');
            Route::put('/obat/{obat}', [ObatController::class, 'update'])->name('admin.obat.update');
            Route::delete('/obat/{obat}', [ObatController::class, 'destroy'])->name('admin.obat.destroy');
        });

        // ============================================
        // JENIS OBAT - pemilik, admin, apoteker
        // ============================================
        Route::middleware('role:admin,pemilik,apoteker')->group(function () {
            Route::get('/jenis-obat', [JenisObatController::class, 'index'])->name('admin.jenis-obat.index');
            Route::get('/jenis-obat/create', [JenisObatController::class, 'create'])->name('admin.jenis-obat.create');
            Route::post('/jenis-obat', [JenisObatController::class, 'store'])->name('admin.jenis-obat.store');
            Route::get('/jenis-obat/{jenisObat}/edit', [JenisObatController::class, 'edit'])->name('admin.jenis-obat.edit');
            Route::put('/jenis-obat/{jenisObat}', [JenisObatController::class, 'update'])->name('admin.jenis-obat.update');
            Route::delete('/jenis-obat/{jenisObat}', [JenisObatController::class, 'destroy'])->name('admin.jenis-obat.destroy');
        });

        // ============================================
        // DISTRIBUTOR - pemilik, admin, karyawan
        // ============================================
        Route::middleware('role:admin,pemilik,karyawan')->group(function () {
            Route::get('/distributor', [DistributorController::class, 'index'])->name('admin.distributor.index');
            Route::get('/distributor/create', [DistributorController::class, 'create'])->name('admin.distributor.create');
            Route::post('/distributor', [DistributorController::class, 'store'])->name('admin.distributor.store');
            Route::get('/distributor/{distributor}/edit', [DistributorController::class, 'edit'])->name('admin.distributor.edit');
            Route::put('/distributor/{distributor}', [DistributorController::class, 'update'])->name('admin.distributor.update');
            Route::delete('/distributor/{distributor}', [DistributorController::class, 'destroy'])->name('admin.distributor.destroy');
        });

        // ============================================
        // PEMBELIAN (Input Stok) - pemilik, admin, apoteker
        // ============================================
        Route::middleware('role:admin,pemilik,apoteker')->group(function () {
            Route::get('/pembelian', [PembelianController::class, 'index'])->name('admin.pembelian.index');
            Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('admin.pembelian.create');
            Route::post('/pembelian', [PembelianController::class, 'store'])->name('admin.pembelian.store');
            Route::get('/pembelian/{pembelian}', [PembelianController::class, 'show'])->name('admin.pembelian.show');
            Route::delete('/pembelian/{pembelian}', [PembelianController::class, 'destroy'])->name('admin.pembelian.destroy');
        });

        // ============================================
        // PENJUALAN (Update Status) - pemilik, admin, kasir
        // ============================================
        Route::middleware('role:admin,pemilik,kasir')->group(function () {
            Route::get('/penjualan', [AdminPenjualanController::class, 'index'])->name('admin.penjualan.index');
            Route::get('/penjualan/{penjualan}', [AdminPenjualanController::class, 'show'])->name('admin.penjualan.show');
            Route::patch('/penjualan/{penjualan}/status', [AdminPenjualanController::class, 'updateStatus'])->name('admin.penjualan.updateStatus');
        });

        // ============================================
        // PENGIRIMAN - pemilik, admin, apoteker
        // ============================================
        Route::middleware('role:admin,pemilik,apoteker')->group(function () {
            Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('admin.pengiriman.index');
            Route::get('/pengiriman/create/{penjualan}', [PengirimanController::class, 'create'])->name('admin.pengiriman.create');
            Route::post('/pengiriman', [PengirimanController::class, 'store'])->name('admin.pengiriman.store');
            Route::patch('/pengiriman/{pengiriman}/status', [PengirimanController::class, 'updateStatus'])->name('admin.pengiriman.updateStatus');
        });

        // ============================================
        // METODE BAYAR - pemilik, admin, kasir
        // ============================================
        Route::middleware('role:admin,pemilik,kasir')->group(function () {
            Route::get('/metode-bayar', [MetodeBayarController::class, 'index'])->name('admin.metode-bayar.index');
            Route::get('/metode-bayar/create', [MetodeBayarController::class, 'create'])->name('admin.metode-bayar.create');
            Route::post('/metode-bayar', [MetodeBayarController::class, 'store'])->name('admin.metode-bayar.store');
            Route::get('/metode-bayar/{metodeBayar}/edit', [MetodeBayarController::class, 'edit'])->name('admin.metode-bayar.edit');
            Route::put('/metode-bayar/{metodeBayar}', [MetodeBayarController::class, 'update'])->name('admin.metode-bayar.update');
            Route::delete('/metode-bayar/{metodeBayar}', [MetodeBayarController::class, 'destroy'])->name('admin.metode-bayar.destroy');
        });

        // ============================================
        // JENIS PENGIRIMAN - pemilik, admin, karyawan
        // ============================================
        Route::middleware('role:admin,pemilik,karyawan')->group(function () {
            Route::get('/jenis-pengiriman', [JenisPengirimanController::class, 'index'])->name('admin.jenis-pengiriman.index');
            Route::get('/jenis-pengiriman/create', [JenisPengirimanController::class, 'create'])->name('admin.jenis-pengiriman.create');
            Route::post('/jenis-pengiriman', [JenisPengirimanController::class, 'store'])->name('admin.jenis-pengiriman.store');
            Route::get('/jenis-pengiriman/{jenisPengiriman}/edit', [JenisPengirimanController::class, 'edit'])->name('admin.jenis-pengiriman.edit');
            Route::put('/jenis-pengiriman/{jenisPengiriman}', [JenisPengirimanController::class, 'update'])->name('admin.jenis-pengiriman.update');
            Route::delete('/jenis-pengiriman/{jenisPengiriman}', [JenisPengirimanController::class, 'destroy'])->name('admin.jenis-pengiriman.destroy');
        });

        // ============================================
        // PELANGGAN - pemilik, admin, kasir
        // ============================================
        Route::middleware('role:admin,pemilik,kasir')->group(function () {
            Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('admin.pelanggan.index');
            Route::get('/pelanggan/{pelanggan}', [AdminPelangganController::class, 'show'])->name('admin.pelanggan.show');
        });

        // ============================================
        // MANAJEMEN USER - pemilik, admin saja
        // ============================================
        Route::middleware('role:admin,pemilik')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
            Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
            Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        });
    });
});
