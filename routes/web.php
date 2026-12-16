<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController;

use App\Models\Peserta;
use App\Models\Kegiatan;
use App\Models\Sertifikat;

// Halaman utama
Route::get('/', function () {
    return view('umpri');
});

// Route Login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Route Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin dengan Statistik Otomatis
Route::get('/admin/dashboard', function () {

    $totalPeserta = Peserta::count();
    $totalKegiatan = Kegiatan::count();
    $totalSertifikat = Sertifikat::count();
    $sertifikatAktif = Sertifikat::where('status', 'Aktif')->count();

    return view('admin.dashboard', compact(
        'totalPeserta',
        'totalKegiatan',
        'totalSertifikat',
        'sertifikatAktif'
    ));

})->middleware(['auth', 'role:admin'])
  ->name('admin.dashboard');

// Route Laporan Sertifikat
Route::get('/admin/laporan', [ReportController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('laporan.index');

// Dashboard Peserta
Route::get('/peserta/dashboard', function () {

    $sertifikats = Sertifikat::with(['peserta', 'kegiatan'])
        ->whereHas('peserta', function ($query) {
            $query->where('email', auth()->user()->email);
        })
        ->latest()
        ->get();

    return view('peserta.dashboard', compact('sertifikats'));

})->middleware(['auth', 'role:peserta'])
  ->name('peserta.dashboard');

// Route Cetak Sertifikat Peserta
Route::get('/peserta/sertifikat/{sertifikat}/cetak', [
    SertifikatController::class,
    'cetak'
])
    ->middleware(['auth', 'role:peserta'])
    ->name('peserta.sertifikat.cetak');

// Route Data Peserta
Route::resource('admin/peserta', PesertaController::class)
    ->parameters(['peserta' => 'peserta'])
    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ])
    ->names('peserta')
    ->middleware(['auth', 'role:admin']);

// Route Data Kegiatan
Route::resource('admin/kegiatan', KegiatanController::class)
    ->parameters(['kegiatan' => 'kegiatan'])
    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ])
    ->names('kegiatan')
    ->middleware(['auth', 'role:admin']);

// Route Data Sertifikat
Route::resource('admin/sertifikat', SertifikatController::class)
    ->parameters(['sertifikat' => 'sertifikat'])
    ->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ])
    ->names('sertifikat')
    ->middleware(['auth', 'role:admin']);

// Route Data Pengguna (CRUD keempat)
Route::resource('admin/users', UserController::class)
    ->parameters(['users' => 'user'])
    ->except(['show'])
    ->names('users')
    ->middleware(['auth', 'role:admin']);

// Route Verifikasi Sertifikat melalui QR Code
Route::get('/verifikasi/{nomor}', [SertifikatController::class, 'verifikasi'])
    ->name('sertifikat.verifikasi');
