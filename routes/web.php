<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KMeansController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\HomeController; // ← Tambahkan ini

// Halaman utama (landing page)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    // Home (dashboard setelah login) - PAKAI CONTROLLER
    Route::get('/home', [HomeController::class, 'index'])->name('home'); // ← PERUBAHAN DI SINI

    // CRUD Barang
    Route::resource('barang', BarangController::class);

    // Import data barang dari Excel
    Route::post('/barang/import', [BarangController::class, 'import'])->name('barang.import');

    // K-Means
    Route::get('/kmeans', [KMeansController::class, 'index'])->name('kmeans.index');
    Route::post('/pilih-centroid', [KMeansController::class, 'pilihCentroid'])->name('pilih.centroid');
    Route::get('/proses-clustering', [KMeansController::class, 'prosesClustering'])->name('proses.clustering');
    Route::get('/hasil-clustering', [KMeansController::class, 'hasilClustering'])->name('kmeans.hasil');
    Route::delete('/reset-centroid', [KMeansController::class, 'resetCentroid'])->name('reset.centroid');

    // Cetak laporan (PDF)
    Route::get('/cetak-laporan', [LaporanController::class, 'cetak'])->name('cetak.laporan');
});