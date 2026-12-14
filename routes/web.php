<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KartuAnggotaController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke sirkulasi peminjaman
Route::get('/', function () {
    return redirect()->route('peminjaman.index');
});

// 1. Routing Manual CRUD Anggota + Riwayat Many-to-Many
Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
Route::get('/anggota/create', [AnggotaController::class, 'create'])->name('anggota.create');
Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
Route::get('/anggota/{anggota}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
Route::put('/anggota/{anggota}', [AnggotaController::class, 'update'])->name('anggota.update');
Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');
Route::get('/anggota/{anggota}/riwayat', [AnggotaController::class, 'riwayat'])->name('anggota.riwayat');

// 2. Routing Manual CRUD Kartu Anggota (Relasi 1-to-1)
Route::get('/kartu-anggota', [KartuAnggotaController::class, 'index'])->name('kartu-anggota.index');
Route::get('/kartu-anggota/create', [KartuAnggotaController::class, 'create'])->name('kartu-anggota.create');
Route::post('/kartu-anggota', [KartuAnggotaController::class, 'store'])->name('kartu-anggota.store');
Route::get('/kartu-anggota/{kartuAnggota}/edit', [KartuAnggotaController::class, 'edit'])->name('kartu-anggota.edit');
Route::put('/kartu-anggota/{kartuAnggota}', [KartuAnggotaController::class, 'update'])->name('kartu-anggota.update');
Route::delete('/kartu-anggota/{kartuAnggota}', [KartuAnggotaController::class, 'destroy'])->name('kartu-anggota.destroy');

// 3. Routing Manual CRUD Buku
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

// 4. Routing Manual CRUD Peminjaman (Relasi 1-to-N & Pivot M-to-N)
Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/{peminjaman}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
Route::put('/peminjaman/{peminjaman}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');