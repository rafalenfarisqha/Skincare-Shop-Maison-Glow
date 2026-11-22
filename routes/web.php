<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\AdminPenjualanController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardKasirController;
use App\Http\Controllers\LoginController;


// Ini route buat login dan logoutt dari maison glow yah
// Halaman utama diarahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Menampilkan halaman login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

// Memproses login
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');

// Logout pengguna
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('login.session')
    ->name('logout');


// ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['login.session', 'role.session:admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [
            DashboardAdminController::class,
        'index'
        ])->name('dashboard');

        // ROUTE BARANG
        // Menampilkan daftar barang
        Route::get('/barang', [BarangController::class, 'index'])
            ->name('barang.index');

        // Menampilkan form tambah barang
        Route::get('/barang/create', [BarangController::class, 'create'])
            ->name('barang.create');

        // Menyimpan barang baru
        Route::post('/barang', [BarangController::class, 'store'])
            ->name('barang.store');

        // Menampilkan form edit barang
        Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])
            ->name('barang.edit');

        // Memperbarui data barang
        Route::put('/barang/{id}', [BarangController::class, 'update'])
            ->name('barang.update');

        // Menghapus data barang
        Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
            ->name('barang.destroy');


        // ROUTE SATUAN
        // Menampilkan daftar satuan
        Route::get('/satuan', [SatuanController::class, 'index'])
            ->name('satuan.index');

        // Menampilkan form tambah satuan
        Route::get('/satuan/create', [SatuanController::class, 'create'])
            ->name('satuan.create');

        // Menyimpan satuan baru
        Route::post('/satuan', [SatuanController::class, 'store'])
            ->name('satuan.store');

        // Menampilkan form edit satuan
        Route::get('/satuan/{id}/edit', [SatuanController::class, 'edit'])
            ->name('satuan.edit');

        // Memperbarui data satuan
        Route::put('/satuan/{id}', [SatuanController::class, 'update'])
            ->name('satuan.update');

        // Menghapus data satuan
        Route::delete('/satuan/{id}', [SatuanController::class, 'destroy'])
            ->name('satuan.destroy');


        // ROUTE VENDOR
        // Menampilkan daftar vendor
        Route::get('/vendor', [VendorController::class, 'index'])
            ->name('vendor.index');

        // Menampilkan form tambah vendor
        Route::get('/vendor/create', [VendorController::class, 'create'])
            ->name('vendor.create');

        // Menyimpan vendor baru
        Route::post('/vendor', [VendorController::class, 'store'])
            ->name('vendor.store');

        // Menampilkan form edit vendor
        Route::get('/vendor/{id}/edit', [VendorController::class, 'edit'])
            ->name('vendor.edit');

        // Memperbarui data vendor
        Route::put('/vendor/{id}', [VendorController::class, 'update'])
            ->name('vendor.update');

        // Menghapus data vendor
        Route::delete('/vendor/{id}', [VendorController::class, 'destroy'])
            ->name('vendor.destroy');


        // ROUTE USER
        // Menampilkan daftar user
        Route::get('/user', [UserController::class, 'index'])
            ->name('user.index');

        // Menampilkan form tambah user
        Route::get('/user/create', [UserController::class, 'create'])
            ->name('user.create');

        // Menyimpan user baru
        Route::post('/user', [UserController::class, 'store'])
            ->name('user.store');

        // Menampilkan form edit user
        Route::get('/user/{id}/edit', [UserController::class, 'edit'])
            ->name('user.edit');

        // Memperbarui data user
        Route::put('/user/{id}', [UserController::class, 'update'])
            ->name('user.update');

        // Menghapus data user
        Route::delete('/user/{id}', [UserController::class, 'destroy'])
            ->name('user.destroy');


        // ROUTE ROLE
        // Menampilkan daftar role
        Route::get('/role', [RoleController::class, 'index'])
            ->name('role.index');

        // Menampilkan form tambah role
        Route::get('/role/create', [RoleController::class, 'create'])
            ->name('role.create');

        // Menyimpan role baru
        Route::post('/role', [RoleController::class, 'store'])
            ->name('role.store');

        // Menampilkan form edit role
        Route::get('/role/{id}/edit', [RoleController::class, 'edit'])
            ->name('role.edit');

        // Memperbarui data role
        Route::put('/role/{id}', [RoleController::class, 'update'])
            ->name('role.update');

        // Menghapus data role
        Route::delete('/role/{id}', [RoleController::class, 'destroy'])
            ->name('role.destroy');


        // ROUTE MARGIN PENJUALAN
        // Menampilkan daftar margin penjualan
        Route::get('/margin', [MarginPenjualanController::class, 'index'])
            ->name('margin.index');

        // Menampilkan form tambah margin
        Route::get('/margin/create', [MarginPenjualanController::class, 'create'])
            ->name('margin.create');

        // Menyimpan margin baru
        Route::post('/margin', [MarginPenjualanController::class, 'store'])
            ->name('margin.store');

        // Menampilkan form edit margin
        Route::get('/margin/{id}/edit', [MarginPenjualanController::class, 'edit'])
            ->name('margin.edit');

        // Memperbarui data margin
        Route::put('/margin/{id}', [MarginPenjualanController::class, 'update'])
            ->name('margin.update');

        // Menghapus data margin
        Route::delete('/margin/{id}', [MarginPenjualanController::class, 'destroy'])
            ->name('margin.destroy');


        // ROUTE PENERIMAAN BARANG
        // Menampilkan daftar penerimaan barang
        Route::get('/penerimaan', [PenerimaanController::class, 'index'])
            ->name('penerimaan.index');

        // Menampilkan form tambah penerimaan
        Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])
            ->name('penerimaan.create');

        // Menyimpan transaksi penerimaan
        Route::post('/penerimaan', [PenerimaanController::class, 'store'])
            ->name('penerimaan.store');

        // Mengambil detail barang pengadaan untuk form penerimaan
        Route::get(
            '/pengadaan/{id}/detail-barang',
            [PenerimaanController::class, 'getDetailPengadaan']
        )->name('pengadaan.detail-barang');


        // ROUTE PENGADAAN
        // Menampilkan daftar pengadaan
        Route::get('/pengadaan', [PengadaanController::class, 'index'])
            ->name('pengadaan.index');

        // Menampilkan form tambah pengadaan
        Route::get('/pengadaan/create', [PengadaanController::class, 'create'])
            ->name('pengadaan.create');

        // Menyimpan data pengadaan baru
        Route::post('/pengadaan', [PengadaanController::class, 'store'])
            ->name('pengadaan.store');

        // Menampilkan form edit pengadaan
        Route::get('/pengadaan/{id}/edit', [PengadaanController::class, 'edit'])
            ->name('pengadaan.edit');

        // Memperbarui data pengadaan
        Route::put('/pengadaan/{id}', [PengadaanController::class, 'update'])
            ->name('pengadaan.update');

        // Menghapus data pengadaan
        Route::delete('/pengadaan/{id}', [PengadaanController::class, 'destroy'])
            ->name('pengadaan.destroy');


        // ROUTE RETUR BARANG
        // Menampilkan daftar retur
        Route::get('/retur', [ReturController::class, 'index'])
            ->name('retur.index');

        // Menampilkan form tambah retur
        Route::get('/retur/create', [ReturController::class, 'create'])
            ->name('retur.create');

        // Menyimpan transaksi retur
        Route::post('/retur', [ReturController::class, 'store'])
            ->name('retur.store');

        // ROUTE KARTU STOK
        // Menampilkan kartu stok
        Route::get('/kartu-stok', [KartuStokController::class, 'index'])
        ->name('kartu-stok.index');



        // PENJUALAN ADMIN (Baca ajaaaa yaaaa)
        // Melihat seluruh transaksi penjualan
        Route::get('/penjualan', [AdminPenjualanController::class, 'index'])
            ->name('penjualan.index');

        // Melihat detail transaksi penjualan
        Route::get('/penjualan/{id}', [AdminPenjualanController::class, 'show'])
            ->whereNumber('id')
            ->name('penjualan.show');

});


// KASIR
Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['login.session', 'role.session:kasir'])
    ->group(function () {

    // DASHBOARD KASIR
    Route::get('/dashboard', [
        DashboardKasirController::class,
        'index'
    ])->name('dashboard');

    // Menampilkan daftar transaksi penjualan
    Route::get('/penjualan',
        [PenjualanController::class, 'index']
    )->name('penjualan.index');

    // Menampilkan form tambah penjualan
    Route::get('/penjualan/create',
        [PenjualanController::class, 'create']
    )->name('penjualan.create');

    // Menyimpan transaksi penjualan
    Route::post('/penjualan',
        [PenjualanController::class, 'store']
    )->name('penjualan.store');

    // DETAIL PENJUALAN KASIR
    Route::get('/penjualan/{id}', [
        PenjualanController::class,
        'show'
    ])
    ->whereNumber('id')
    ->name('penjualan.show');


});

