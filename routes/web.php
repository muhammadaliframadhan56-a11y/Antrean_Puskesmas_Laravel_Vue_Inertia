<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\NakesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/ambil-antrean', [PublicController::class, 'ambilForm'])->name('ambil');
Route::post('/ambil-antrean', [PublicController::class, 'ambilSimpan'])->middleware('throttle:10,1')->name('ambil.simpan');
Route::get('/cek-tiket', [PublicController::class, 'cekTiket'])->name('cek-tiket');
Route::get('/tiket/{token}', [PublicController::class, 'tiket'])->name('tiket');
Route::post('/tiket/{token}/batal', [PublicController::class, 'batalkanTiket'])->name('tiket.batal');
Route::get('/display', [PublicController::class, 'display'])->name('display');

// ---------- Auth ----------
Route::get('/login', [AuthController::class, 'form'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:6,1']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Profil & Kata Sandi Staf ----------
Route::middleware('auth')->prefix('profil')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

// ---------- Petugas Loket ----------
Route::middleware(['auth', 'role:petugas,admin'])->prefix('loket')->group(function () {
    Route::get('/', [LoketController::class, 'index'])->name('loket');
    Route::post('/', [LoketController::class, 'simpan'])->name('loket.simpan');
    Route::post('/checkin-kode', [LoketController::class, 'checkinKode'])->name('loket.checkin-kode');
    Route::put('/{antrean}', [LoketController::class, 'update'])->name('loket.update');
    Route::patch('/{antrean}/checkin', [LoketController::class, 'checkin'])->name('loket.checkin');
    Route::patch('/{antrean}/batal', [LoketController::class, 'batal'])->name('loket.batal');
});

// ---------- Dokter / Nakes ----------
Route::middleware(['auth', 'role:nakes,admin'])->prefix('nakes')->group(function () {
    Route::get('/', [NakesController::class, 'index'])->name('nakes');
    Route::post('/poli/{poli}/panggil', [NakesController::class, 'panggilBerikutnya'])->name('nakes.panggil');
    Route::patch('/{antrean}/ulang', [NakesController::class, 'panggilUlang'])->name('nakes.ulang');
    Route::patch('/{antrean}/panggil-lewati', [NakesController::class, 'panggilLewati'])->name('nakes.panggil-lewati');
    Route::patch('/{antrean}/lewati', [NakesController::class, 'lewati'])->name('nakes.lewati');
    Route::patch('/{antrean}/selesai', [NakesController::class, 'selesai'])->name('nakes.selesai');
});

// ---------- Administrator ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('admin');
    Route::get('/poli', [Admin\PoliController::class, 'index'])->name('admin.poli');
    Route::post('/poli', [Admin\PoliController::class, 'store']);
    Route::put('/poli/{poli}', [Admin\PoliController::class, 'update']);
    Route::delete('/poli/{poli}', [Admin\PoliController::class, 'destroy']);
    Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('admin.pengguna');
    Route::post('/pengguna', [Admin\UserController::class, 'store']);
    Route::put('/pengguna/{user}', [Admin\UserController::class, 'update']);
    Route::delete('/pengguna/{user}', [Admin\UserController::class, 'destroy']);
    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan/csv', [Admin\LaporanController::class, 'csv'])->name('admin.laporan.csv');
    Route::get('/pengaturan', [Admin\PengaturanController::class, 'index'])->name('admin.pengaturan');
    Route::put('/pengaturan', [Admin\PengaturanController::class, 'update']);
});
