<?php

use App\Http\Controllers\Admin\DonasiController;
use App\Http\Controllers\Admin\HewanController;
use App\Http\Controllers\Admin\JadwalKunjunganController;
use App\Http\Controllers\Admin\JenisHewanController;
use App\Http\Controllers\Admin\KandangController;
use App\Http\Controllers\Admin\PenempatanKandangController;
use App\Http\Controllers\Admin\PengadopsiController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\RasController;
use App\Http\Controllers\Admin\RiwayatKesehatanController;
use App\Http\Controllers\Admin\TransaksiAdopsiController;
use App\Http\Controllers\Admin\VaksinController;
use App\Http\Controllers\AdoptionFlowController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PawBotController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// ==================== HALAMAN PUBLIK ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/hewan/{hewan}', [HomeController::class, 'detailHewan'])->name('hewan.detail');
Route::get('/donasi', [HomeController::class, 'donasi'])->name('donasi');
Route::post('/donasi', [HomeController::class, 'submitDonasi'])->name('donasi.submit');
Route::get('/petunjuk-adopsi', [AdoptionFlowController::class, 'petunjuk'])->name('petunjuk');

// ==================== AUTENTIKASI ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== PEMBAYARAN (SIMULATOR) ====================
Route::get('/pembayaran/{pembayaran}', [PaymentController::class, 'show'])->name('pembayaran.show');
Route::post('/pembayaran/{pembayaran}/simulate', [PaymentController::class, 'simulateCallback'])->name('pembayaran.simulate');

// ==================== PROTECTED ROUTES ====================
Route::middleware('auth.pawcare')->group(function () {
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran.index');
    Route::post('/pawbot/chat', [PawBotController::class, 'chat'])->name('pawbot.chat');
    Route::get('/kontrak/{transaksi}', [AdoptionFlowController::class, 'showKontrak'])->name('adopter.kontrak');

    // Dashboard & Alur Pengadopsi
    Route::middleware('role:Pengadopsi')->group(function () {
        Route::get('/dashboard/pengadopsi', [DashboardController::class, 'pengadopsi'])->name('dashboard.pengadopsi');
        Route::get('/verifikasi', [AdoptionFlowController::class, 'showVerifikasi'])->name('adopter.verifikasi');
        Route::post('/verifikasi', [AdoptionFlowController::class, 'submitVerifikasi'])->name('adopter.verifikasi.submit');
        Route::get('/adopsi/{hewan}/proses', [AdoptionFlowController::class, 'showProsesAdopsi'])->name('adopter.proses');
        Route::post('/adopsi/{hewan}/proses', [AdoptionFlowController::class, 'submitProsesAdopsi'])->name('adopter.proses.submit');
        Route::get('/adopsi/{transaksi}/tanda-tangan', [AdoptionFlowController::class, 'showTandaTangan'])->name('adopter.tanda-tangan');
        Route::post('/adopsi/{transaksi}/tanda-tangan', [AdoptionFlowController::class, 'submitTandaTangan'])->name('adopter.tanda-tangan.submit');
        Route::post('/adopsi/{transaksi}/batal', [AdoptionFlowController::class, 'cancelAdopsi'])->name('adopter.batal');
    });

    // Dashboard Staff
    Route::get('/dashboard/superadmin', [DashboardController::class, 'superAdmin'])
        ->middleware('role:SuperAdmin')->name('dashboard.superadmin');
    Route::get('/dashboard/koordinator', [DashboardController::class, 'koordinator'])
        ->middleware('role:Koordinator,SuperAdmin')->name('dashboard.koordinator');
    Route::get('/dashboard/perawat', [DashboardController::class, 'perawat'])
        ->middleware('role:Perawat Hewan,SuperAdmin')->name('dashboard.perawat');

    // Modul Admin & Operasional Shelter
    Route::prefix('admin')->name('admin.')->group(function () {
        // SuperAdmin Only: Pengguna & Donasi & Verifikasi Pengadopsi
        Route::middleware('role:SuperAdmin')->group(function () {
            Route::resource('pengguna', PenggunaController::class)->except(['show']);
            Route::resource('donasi', DonasiController::class)->only(['index', 'create', 'store', 'destroy']);
            Route::post('donasi/{donasi}/confirm', [DonasiController::class, 'confirm'])->name('donasi.confirm');
            Route::post('donasi/{donasi}/reject', [DonasiController::class, 'reject'])->name('donasi.reject');
            Route::post('pengadopsi/{pengadopsi}/verify', [PengadopsiController::class, 'verify'])->name('pengadopsi.verify');
            Route::delete('pengadopsi/{pengadopsi}', [PengadopsiController::class, 'destroy'])->name('pengadopsi.destroy');
        });

        // SuperAdmin & Koordinator: Pengadopsi Read, Jadwal Kunjungan, Transaksi Adopsi, Laporan Donasi
        Route::middleware('role:SuperAdmin,Koordinator')->group(function () {
            Route::get('pengadopsi', [PengadopsiController::class, 'index'])->name('pengadopsi.index');
            Route::get('jadwal-kunjungan', [JadwalKunjunganController::class, 'index'])->name('jadwal-kunjungan.index');
            Route::patch('jadwal-kunjungan/{jadwalKunjungan}/status', [JadwalKunjunganController::class, 'updateStatus'])->name('jadwal-kunjungan.status');

            Route::get('transaksi-adopsi', [TransaksiAdopsiController::class, 'index'])->name('transaksi-adopsi.index');
            Route::post('transaksi-adopsi/{transaksiAdopsi}/sign', [TransaksiAdopsiController::class, 'signAdmin'])->name('transaksi-adopsi.sign');
            Route::post('transaksi-adopsi/{transaksiAdopsi}/activate', [TransaksiAdopsiController::class, 'activate'])->name('transaksi-adopsi.activate');
            Route::post('transaksi-adopsi/{transaksiAdopsi}/reject', [TransaksiAdopsiController::class, 'reject'])->name('transaksi-adopsi.reject');

            Route::post('hewan/{hewan}/release', [HewanController::class, 'release'])->name('hewan.release');

            Route::get('laporan/donasi/pdf', [ReportController::class, 'laporanDonasiPdf'])->name('laporan.donasi.pdf');
            Route::get('laporan/donasi-pemasukan/pdf', [ReportController::class, 'laporanPemasukanPdf'])->name('laporan.pemasukan.pdf');
            Route::get('laporan/donasi/excel', [ReportController::class, 'laporanDonasiExcel'])->name('laporan.donasi.excel');
        });

        // Semua Staff (SuperAdmin, Koordinator, Perawat Hewan): Master Hewan, Jenis, Ras, Kandang, Vaksin, Riwayat Kesehatan, Penempatan Kandang
        Route::middleware('role:SuperAdmin,Koordinator,Perawat Hewan')->group(function () {
            Route::get('hewan', [HewanController::class, 'index'])->name('hewan.index');
            Route::get('jenis', [JenisHewanController::class, 'index'])->name('jenis.index');
            Route::get('ras', [RasController::class, 'index'])->name('ras.index');
            Route::get('kandang', [KandangController::class, 'index'])->name('kandang.index');
            Route::get('vaksin', [VaksinController::class, 'index'])->name('vaksin.index');
            Route::get('riwayat-kesehatan', [RiwayatKesehatanController::class, 'index'])->name('riwayat-kesehatan.index');
            Route::get('penempatan-kandang', [PenempatanKandangController::class, 'index'])->name('penempatan-kandang.index');
        });

        // Hewan Create/Edit/Delete (SuperAdmin, Koordinator, Perawat Hewan untuk update medis)
        Route::middleware('role:SuperAdmin,Koordinator,Perawat Hewan')->group(function () {
            Route::resource('hewan', HewanController::class)->except(['index', 'show']);
        });

        // Jenis & Ras & Kandang & Vaksin Mutations (SuperAdmin only untuk delete, Koordinator untuk kandang)
        Route::middleware('role:SuperAdmin')->group(function () {
            Route::resource('jenis', JenisHewanController::class)->except(['index', 'show']);
            Route::resource('ras', RasController::class)->except(['index', 'show']);
            Route::resource('vaksin', VaksinController::class)->except(['index', 'show']);
        });

        Route::middleware('role:SuperAdmin,Koordinator')->group(function () {
            Route::resource('kandang', KandangController::class)->except(['index', 'show']);
            Route::post('penempatan-kandang', [PenempatanKandangController::class, 'store'])->name('penempatan-kandang.store');
            Route::post('penempatan-kandang/{penempatanKandang}/release', [PenempatanKandangController::class, 'release'])->name('penempatan-kandang.release');
        });

        // Perawat Hewan & SuperAdmin: Riwayat Kesehatan & Rekomendasi Layak Adopsi
        Route::middleware('role:SuperAdmin,Perawat Hewan')->group(function () {
            Route::resource('riwayat-kesehatan', RiwayatKesehatanController::class)->except(['index', 'show']);
            Route::post('hewan/{hewan}/recommend', [HewanController::class, 'recommend'])->name('hewan.recommend');
        });
    });
});
