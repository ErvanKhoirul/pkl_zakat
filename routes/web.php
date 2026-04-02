<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeZakatController;
use App\Http\Controllers\JenisZakatController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RecipientController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WakafAssetController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ====================================================
// Auth routes
// ====================================================
Auth::routes();

// ====================================================
// Halaman depan publik
// ====================================================
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/beranda', [FrontController::class, 'index'])->name('beranda');

Route::get('/mustahik', [FrontController::class, 'mustahik'])->name('mustahik.index');
Route::get('/mustahik/{id}', [FrontController::class, 'mustahikShow'])->name('mustahik.show');

Route::get('/wakaf', [FrontController::class, 'wakaf'])->name('wakaf.index');
Route::get('/wakaf/{id}', [FrontController::class, 'wakafShow'])->name('wakaf.show');

// Berita
Route::get('/berita/{id}', [FrontController::class, 'beritaShow'])->name('berita.show');
Route::get('/berita', [FrontController::class, 'beritaIndex'])->name('berita.index');

// Program detail (front)
Route::get('/programs/{id}', [FrontController::class, 'programShow'])->name('program.show');

// Kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'kirim'])->name('kontak.kirim');

// ====================================================
// Donasi Umum
// ====================================================
Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');
Route::post('/donasi', [DonasiController::class, 'kirim'])->name('donasi.kirim');

// Form donasi user (opsional)
Route::get('/donasi/user/{id}', [DonasiController::class, 'userForm'])
    ->name('donasi.userForm');

Route::post('/donasi/user', [DonasiController::class, 'userStore'])
    ->name('donasi.userStore');


// ====================================================
// Donasi Program (User)
// ====================================================
Route::get('/program/{id}/donasi', [DonasiController::class, 'formProgram'])
    ->name('program.donasi');

Route::post('/program/{id}/donasi', [DonasiController::class, 'storeProgram'])
    ->name('program.donasi.store');

// ====================================================
// Home Zakat
// ====================================================
Route::get('/home-zakat', [HomeZakatController::class, 'index'])->name('zakat.home');

// ====================================================
// ROUTES ADMIN
// ====================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.exportPdf');

    Route::get('/dashboard/laporan/pdf', [DashboardController::class, 'exportPdf'])
        ->name('dashboard.laporan.pdf');

    Route::resource('donors', DonorController::class);
    Route::resource('recipients', RecipientController::class);
    Route::resource('jenis_zakat', JenisZakatController::class);
    Route::resource('transaksis', TransaksiController::class);
    Route::resource('programs', ProgramController::class);
    Route::resource('distributions', DistributionController::class);
    Route::resource('wakaf_assets', WakafAssetController::class);
    Route::resource('beritas', BeritaController::class);
   
    // admin kelola donasi
    Route::resource('donasis', DonasiController::class);
    
});

// ====================================================
// ROUTES USER BIASA
// ====================================================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

// ====================================================
// Unauthorized
// ====================================================
Route::get('/unauthorized', function () {
    return response()->view('errors.403', [], 403);
})->name('unauthorized');

// ====================================================
// Welcome (default)
// ====================================================
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
