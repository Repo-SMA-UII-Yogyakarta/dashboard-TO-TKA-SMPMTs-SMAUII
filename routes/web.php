<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Peserta\Auth\PesertaAuthController;
use App\Http\Controllers\Peserta\PesertaDashboardController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPesertaController;
use App\Http\Controllers\Admin\AdminNilaiController;
use App\Http\Controllers\Admin\AdminPembahasanController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\JadwalToController;

/*
|--------------------------------------------------------------------------
| Web Routes - SMA UII TO TKA SMP/MTs
|--------------------------------------------------------------------------
*/

// ==========================================
// RUTE MODUL PESERTA (Root Domain / Tanpa Prefix)
// ==========================================

// Autentikasi Peserta (2-Step Verification)
Route::get('/', [PesertaAuthController::class, 'showLogin'])->name('login');
Route::post('/login/step1', [PesertaAuthController::class, 'checkUsername'])->name('login.step1');
Route::get('/login/confirm', [PesertaAuthController::class, 'showConfirm'])->name('login.confirm');
Route::post('/login/verify', [PesertaAuthController::class, 'verifyBirthDate'])->name('login.verify');
Route::post('/logout', [PesertaAuthController::class, 'logout'])->name('logout');

// Protected Area Peserta
Route::middleware('auth.peserta')->group(function () {
    Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kartu/print', [PesertaDashboardController::class, 'printKartu'])->name('kartu.print');
    Route::get('/pembahasan/download', [PesertaDashboardController::class, 'downloadPembahasan'])->name('pembahasan.download');
    Route::get('/brosur/download', [PesertaDashboardController::class, 'downloadBrosur'])->name('brosur.download');
});

// Backward compatibility redirect untuk url lama /peserta/*
Route::prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', fn() => redirect()->route('login'))->name('login');
    Route::post('/login/step1', [PesertaAuthController::class, 'checkUsername'])->name('login.step1');
    Route::get('/login/confirm', fn() => redirect()->route('login.confirm'))->name('login.confirm');
    Route::post('/login/verify', [PesertaAuthController::class, 'verifyBirthDate'])->name('login.verify');
    Route::post('/logout', [PesertaAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn() => redirect()->route('dashboard'))->name('dashboard');
    Route::get('/kartu/print', fn() => redirect()->route('kartu.print'))->name('kartu.print');
    Route::get('/pembahasan/download', fn() => redirect()->route('pembahasan.download'))->name('pembahasan.download');
    Route::get('/brosur/download', fn() => redirect()->route('brosur.download'))->name('brosur.download');
});


// ==========================================
// RUTE MODUL ADMIN (Tetap Prefix /admin/..)
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Auth
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Area
    Route::middleware('auth.admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Master Jadwal TO
        Route::resource('jadwal', JadwalToController::class);

        // Manajemen Peserta & CBT
        Route::get('/peserta', [AdminPesertaController::class, 'index'])->name('peserta.index');
        Route::get('/peserta/create', [AdminPesertaController::class, 'create'])->name('peserta.create');
        Route::post('/peserta', [AdminPesertaController::class, 'store'])->name('peserta.store');
        Route::get('/peserta/{peserta}/edit', [AdminPesertaController::class, 'edit'])->name('peserta.edit');
        Route::put('/peserta/{peserta}', [AdminPesertaController::class, 'update'])->name('peserta.update');
        Route::delete('/peserta/{peserta}', [AdminPesertaController::class, 'destroy'])->name('peserta.destroy');
        Route::delete('/peserta-bulk-delete', [AdminPesertaController::class, 'bulkDestroy'])->name('peserta.bulk-delete');
        Route::post('/peserta/import', [AdminPesertaController::class, 'import'])->name('peserta.import');
        Route::get('/peserta/template/download', [AdminPesertaController::class, 'downloadTemplate'])->name('peserta.template');
        Route::get('/peserta/api/batches', [AdminPesertaController::class, 'getBatchByTahun'])->name('peserta.api-batches');
        Route::get('/peserta/api/sekolah', [AdminPesertaController::class, 'getSekolahByJadwal'])->name('peserta.api-sekolah');

        // Manajemen Nilai
        Route::get('/nilai', [AdminNilaiController::class, 'index'])->name('nilai.index');
        Route::post('/nilai/import', [AdminNilaiController::class, 'import'])->name('nilai.import');
        Route::get('/nilai/template/download', [AdminNilaiController::class, 'downloadTemplate'])->name('nilai.template');

        // Manajemen Pembahasan PDF Global
        Route::get('/pembahasan', [AdminPembahasanController::class, 'index'])->name('pembahasan.index');
        Route::post('/pembahasan/upload', [AdminPembahasanController::class, 'upload'])->name('pembahasan.upload');
        Route::post('/pembahasan/toggle', [AdminPembahasanController::class, 'toggle'])->name('pembahasan.toggle');
        Route::get('/pembahasan/test-download', [AdminPembahasanController::class, 'downloadTest'])->name('pembahasan.test-download');

        // Pengaturan Sistem (Toggle Nilai, Tanggal Lahir, Sakelar Pembahasan, Brosur SPMB)
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/toggle-birthdate', [AdminSettingController::class, 'toggleBirthdate'])->name('settings.toggle-birthdate');
        Route::post('/settings/toggle-pembahasan-score', [AdminSettingController::class, 'togglePembahasanScore'])->name('settings.toggle-pembahasan-score');
        Route::post('/settings/toggle-brosur', [AdminSettingController::class, 'toggleBrosurSpmb'])->name('settings.toggle-brosur');
        Route::post('/settings/upload-brosur', [AdminSettingController::class, 'uploadBrosurSpmb'])->name('settings.upload-brosur');
    });
});
