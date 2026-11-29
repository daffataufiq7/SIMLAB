<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\OasController;
use App\Http\Controllers\KmsController;
use App\Http\Controllers\MisController;
use App\Http\Controllers\AdminController;

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Guest / Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Terpusat (otomatis mengarahkan tampilan berdasarkan role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil & Notifikasi Semua Role
    Route::get('/profil', [AuthController::class, 'profil'])->name('profil');
    Route::put('/profil', [AuthController::class, 'updateProfil'])->name('profil.update');
    Route::get('/notifikasi', [AuthController::class, 'notifikasi'])->name('notifikasi');

    // =====================================================================
    // 1. MODUL TPS - KATALOG & INVENTARIS PERANGKAT
    // =====================================================================
    // Katalog Perangkat untuk Mahasiswa
    Route::get('/katalog-perangkat', [InventarisController::class, 'katalogMahasiswa'])
        ->middleware('role:mahasiswa,petugas,kepala_lab,admin')
        ->name('katalog.index');

    // Pengelolaan Inventaris untuk Petugas (dan monitoring read-only Kepala Lab)
    Route::get('/inventaris', [InventarisController::class, 'index'])
        ->middleware('role:petugas,kepala_lab')
        ->name('inventaris.index');

    Route::middleware('role:petugas')->group(function () {
        Route::get('/inventaris/tambah', [InventarisController::class, 'create'])->name('inventaris.create');
        Route::post('/inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
        Route::get('/inventaris/{id}/edit', [InventarisController::class, 'edit'])->name('inventaris.edit');
        Route::put('/inventaris/{id}', [InventarisController::class, 'update'])->name('inventaris.update');
        Route::delete('/inventaris/{id}', [InventarisController::class, 'destroy'])->name('inventaris.destroy');
    });

    Route::get('/inventaris/{id}', [InventarisController::class, 'show'])
        ->middleware('role:mahasiswa,petugas,kepala_lab,admin')
        ->name('inventaris.show');

    // =====================================================================
    // 2. MODUL TPS - PENGAJUAN, VERIFIKASI & TRANSAKSI PEMINJAMAN
    // =====================================================================
    // Mahasiswa & Petugas: Form Pengajuan / Pencatatan Peminjaman & Update Transaksi
    Route::middleware('role:mahasiswa,petugas')->group(function () {
        Route::get('/peminjaman/ajukan', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{id}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
        Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
    });

    // Mahasiswa: Transaksi Saya & Riwayat Peminjaman
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/transaksi-saya', [PeminjamanController::class, 'transaksiSaya'])->name('peminjaman.my');
        Route::get('/riwayat-peminjaman', [PeminjamanController::class, 'riwayatMahasiswa'])->name('peminjaman.riwayat');
    });

    // Petugas: Verifikasi Pengajuan & Daftar Transaksi Operasional
    Route::middleware('role:petugas')->group(function () {
        Route::get('/peminjaman/verifikasi', [PeminjamanController::class, 'verifikasiList'])->name('peminjaman.verifikasi');
        Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{id}/tolak', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    });

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->middleware('role:petugas,kepala_lab')
        ->name('peminjaman.index');

    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show'])
        ->middleware('role:mahasiswa,petugas,kepala_lab,admin')
        ->name('peminjaman.show');

    // =====================================================================
    // 3. MODUL TPS - PENGEMBALIAN PERANGKAT
    // =====================================================================
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/pengembalian-saya', [PengembalianController::class, 'mahasiswaIndex'])->name('pengembalian.mahasiswa');
        Route::post('/pengembalian-saya/{id}/ajukan', [PengembalianController::class, 'ajukanPengembalianMahasiswa'])->name('pengembalian.ajukan');
    });

    Route::middleware('role:petugas')->group(function () {
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
    });

    // =====================================================================
    // 4. MODUL TPS - KERUSAKAN & PEMELIHARAAN PERANGKAT
    // =====================================================================
    Route::get('/pemeliharaan', [PemeliharaanController::class, 'index'])
        ->middleware('role:petugas,kepala_lab')
        ->name('pemeliharaan.index');

    Route::middleware('role:petugas')->group(function () {
        Route::post('/pemeliharaan', [PemeliharaanController::class, 'store'])->name('pemeliharaan.store');
        Route::put('/pemeliharaan/{id}', [PemeliharaanController::class, 'update'])->name('pemeliharaan.update');
        Route::post('/pemeliharaan/{id}/dokumen-oas', [PemeliharaanController::class, 'generateDokumenOas'])->name('pemeliharaan.dokumen');
    });

    // =====================================================================
    // 5. MODUL OAS - OFFICE AUTOMATION SYSTEM (DOKUMEN ADMINISTRASI)
    // =====================================================================
    Route::get('/oas/dokumen', [OasController::class, 'index'])
        ->middleware('role:petugas,kepala_lab,admin')
        ->name('oas.index');

    Route::middleware('role:petugas,admin')->group(function () {
        Route::post('/oas/dokumen', [OasController::class, 'store'])->name('oas.store');
        Route::put('/oas/dokumen/{id}', [OasController::class, 'update'])->name('oas.update');
        Route::delete('/oas/dokumen/{id}', [OasController::class, 'destroy'])->name('oas.destroy');
    });

    // Preview & Unduh Dokumen (Mahasiswa diizinkan mengakses bukti transaksi miliknya sendiri & SOP)
    Route::get('/oas/dokumen/{id}', [OasController::class, 'show'])->name('oas.show');
    Route::get('/oas/dokumen/{id}/unduh', [OasController::class, 'download'])->name('oas.download');

    // =====================================================================
    // 6. MODUL KMS - KNOWLEDGE MANAGEMENT SYSTEM
    // =====================================================================
    Route::get('/kms', [KmsController::class, 'index'])->name('kms.index');

    Route::middleware('role:petugas,admin')->group(function () {
        Route::get('/kms/tambah', [KmsController::class, 'create'])->name('kms.create');
        Route::post('/kms', [KmsController::class, 'store'])->name('kms.store');
        Route::get('/kms/{id}/edit', [KmsController::class, 'edit'])->name('kms.edit');
        Route::put('/kms/{id}', [KmsController::class, 'update'])->name('kms.update');
        Route::delete('/kms/{id}', [KmsController::class, 'destroy'])->name('kms.destroy');
    });

    Route::get('/kms/{id}', [KmsController::class, 'show'])->name('kms.show');

    // =====================================================================
    // 7. MODUL MIS - MANAGEMENT INFORMATION SYSTEM (KEPALA LABORATORIUM)
    // =====================================================================
    Route::middleware('role:kepala_lab')->group(function () {
        Route::get('/mis/dashboard', [MisController::class, 'dashboard'])->name('mis.dashboard');
        Route::get('/mis/monitoring-inventaris', [MisController::class, 'monitoringInventaris'])->name('mis.inventaris');
        Route::get('/mis/monitoring-transaksi', [MisController::class, 'monitoringTransaksi'])->name('mis.transaksi');
        Route::get('/mis/monitoring-pemeliharaan', [MisController::class, 'monitoringPemeliharaan'])->name('mis.pemeliharaan');
        Route::get('/mis/laporan', [MisController::class, 'laporan'])->name('mis.laporan');
        Route::get('/mis/laporan/export-pdf', [MisController::class, 'exportPdf'])->name('mis.laporan.pdf');
        Route::get('/mis/laporan/export-csv', [MisController::class, 'exportCsv'])->name('mis.laporan.csv');
    });

    // =====================================================================
    // 8. ADMINISTRASI SISTEM (ADMIN SISTEM)
    // =====================================================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/pengguna', [AdminController::class, 'usersIndex'])->name('users.index');
        Route::post('/pengguna', [AdminController::class, 'usersStore'])->name('users.store');
        Route::put('/pengguna/{id}', [AdminController::class, 'usersUpdate'])->name('users.update');
        Route::post('/pengguna/{id}/toggle-status', [AdminController::class, 'usersToggleStatus'])->name('users.toggle');
        Route::post('/pengguna/{id}/reset-password', [AdminController::class, 'usersResetPassword'])->name('users.reset_password');

        Route::get('/hak-akses', [AdminController::class, 'rbacMatrix'])->name('rbac');

        Route::get('/data-master/kategori', [AdminController::class, 'kategoriIndex'])->name('kategori.index');
        Route::post('/data-master/kategori', [AdminController::class, 'kategoriStore'])->name('kategori.store');
        Route::put('/data-master/kategori/{id}', [AdminController::class, 'kategoriUpdate'])->name('kategori.update');
        Route::delete('/data-master/kategori/{id}', [AdminController::class, 'kategoriDestroy'])->name('kategori.destroy');

        Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan');
    });
});
