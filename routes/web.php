<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DudiController as AdminDudiController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\JurnalController as AdminJurnalController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\PembimbingController as AdminPembimbingController;
use App\Http\Controllers\Admin\PenempatanController as AdminPenempatanController;
use App\Http\Controllers\Admin\PenilaianController as AdminPenilaianController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\ExportController as PembimbingExportController;
use App\Http\Controllers\Pembimbing\JurnalController as PembimbingJurnalController;
use App\Http\Controllers\Pembimbing\KunjunganController as PembimbingKunjunganController;
use App\Http\Controllers\Pembimbing\PenilaianController as PembimbingPenilaianController;
use App\Http\Controllers\Pembimbing\SiswaController as PembimbingSiswaController;
use App\Http\Controllers\Siswa\AbsenController as SiswaAbsenController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\JurnalController as SiswaJurnalController;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\PenempatanController as SiswaPenempatanController;
use Illuminate\Support\Facades\Route;

// Route publik untuk halaman awal, login, daftar siswa, dan logout
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'tampilRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route panel admin Hubin dengan proteksi role admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('jurusans', AdminJurusanController::class)->except(['show']);
        Route::resource('dudis', AdminDudiController::class)->except(['show']);
        Route::get('dudis/{dudi}/qr', [AdminDudiController::class, 'qr'])->name('dudis.qr');

        Route::resource('siswas', AdminSiswaController::class)->except(['show']);
        Route::resource('pembimbings', AdminPembimbingController::class)->except(['show']);

        Route::get('penempatans', [AdminPenempatanController::class, 'index'])->name('penempatans.index');
        Route::post('penempatans/{penempatan}/setujui', [AdminPenempatanController::class, 'setujui'])->name('penempatans.setujui');
        Route::post('penempatans/{penempatan}/tolak', [AdminPenempatanController::class, 'tolak'])->name('penempatans.tolak');

        Route::get('absensis', [AdminAbsensiController::class, 'index'])->name('absensis.index');
        Route::get('jurnals', [AdminJurnalController::class, 'index'])->name('jurnals.index');
        Route::get('jurnals/{jurnal}', [AdminJurnalController::class, 'show'])->name('jurnals.show');
        Route::get('penilaians', [AdminPenilaianController::class, 'index'])->name('penilaians.index');

        Route::get('export/absensi', [AdminExportController::class, 'absensiExcel'])->name('export.absensi');
        Route::get('export/jurnal/{siswa}', [AdminExportController::class, 'jurnalPdf'])->name('export.jurnal');
    });

// Route panel guru pembimbing dengan proteksi role pembimbing
Route::middleware(['auth', 'role:pembimbing'])
    ->prefix('pembimbing')
    ->name('pembimbing.')
    ->group(function () {
        Route::get('/', [PembimbingDashboardController::class, 'index'])->name('dashboard');
        Route::get('siswa', [PembimbingSiswaController::class, 'index'])->name('siswa.index');

        Route::get('jurnals', [PembimbingJurnalController::class, 'index'])->name('jurnals.index');
        Route::post('jurnals/{jurnal}/verifikasi', [PembimbingJurnalController::class, 'verifikasi'])->name('jurnals.verifikasi');

        Route::resource('kunjungans', PembimbingKunjunganController::class)->except(['show']);

        Route::get('penilaians/{penempatan}', [PembimbingPenilaianController::class, 'edit'])->name('penilaians.edit');
        Route::post('penilaians/{penempatan}', [PembimbingPenilaianController::class, 'store'])->name('penilaians.store');

        Route::get('export/jurnal/{siswa}', [PembimbingExportController::class, 'jurnalPdf'])->name('export.jurnal');
    });

// Route panel siswa dengan proteksi role siswa dan middleware penempatan aktif
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/', [SiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('penempatan', [SiswaPenempatanController::class, 'index'])->name('penempatan.index');
        Route::post('penempatan', [SiswaPenempatanController::class, 'store'])->name('penempatan.store');

        Route::middleware('penempatan.aktif')->group(function () {
            Route::get('absen', [SiswaAbsenController::class, 'index'])->name('absen.index');
            Route::post('absen/scan', [SiswaAbsenController::class, 'scan'])->name('absen.scan');
            Route::post('absen/izin', [SiswaAbsenController::class, 'izin'])->name('absen.izin');

            Route::resource('jurnals', SiswaJurnalController::class);
        });

        // Nilai tetap bisa dilihat saat penempatan sudah berstatus selesai
        Route::middleware('penempatan.aktif:disetujui,selesai')->group(function () {
            Route::get('nilai', [SiswaNilaiController::class, 'index'])->name('nilai.index');
        });
    });
