<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

// Halaman publik (bisa diakses tanpa login)
Route::get('/', [BukuController::class, 'beranda'])->name('home');
Route::get('/koleksi', [BukuController::class, 'katalog'])->name('koleksi');
Route::get('/koleksi/{buku}', [BukuController::class, 'showPublic'])->name('koleksi.show');
Route::get('/layanan', [BukuController::class, 'layanan'])->name('layanan');
Route::get('/profil-developer', [BukuController::class, 'profilDeveloper'])->name('profil');

// Auth (login pakai username & password)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman pengelolaan data CRUD & Export PDF (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [BukuController::class, 'dashboard'])->name('dashboard');
    Route::get('/buku/export-pdf', [BukuController::class, 'exportPdf'])->name('buku.exportPdf');
    Route::resource('buku', BukuController::class);
});