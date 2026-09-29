<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Peserta\Auth\PesertaAuthController;
use App\Http\Controllers\Peserta\PesertaDashboardController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPesertaController;
use App\Http\Controllers\Admin\AdminNilaiController;
use App\Http\Controllers\Admin\AdminPembahasanController;

/*
|--------------------------------------------------------------------------
| Web Routes - SMA UII TO TKA SMP/MTs
|--------------------------------------------------------------------------
*/

// Redirect root ke login peserta
Route::get('/', function () {
    return redirect()->route('peserta.login');
});

// ==========================================
// RUTE MODUL PESERTA
// ==========================================
Route::prefix('peserta')->name('peserta.')->group(function () {
    // 2-Step Authentication
    Route::get('/login', [PesertaAuthController::class, 'showLogin'])->name('login');
    Route::post('/login/step1', [PesertaAuthController::class, 'checkUsername'])->name('login.step1');
    Route::get('/login/confirm', [PesertaAuthController::class, 'showConfirm'])->name('login.confirm');
    Route::post('/login/verify', [PesertaAuthController::class, 'verifyBirthDate'])->name('login.verify');
    Route::post('/logout', [PesertaAuthController::class, 'logout'])->name('logout');

    // Protected Peserta Area
    Route::middleware('auth.peserta')->group(function () {
        Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/kartu/print', [PesertaDashboardController::class, 'printKartu'])->name('kartu.print');
        Route::get('/pembahasan/download', [PesertaDashboardController::class, 'downloadPembahasan'])->name('pembahasan.download');
    });
});

// Alias login umum ke peserta
Route::get('/login', function() {
    return redirect()->route('peserta.login');
});

// ==========================================
// RUTE MODUL ADMIN
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Auth
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Area
    Route::middleware('auth.admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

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

        // Manajemen Nilai
        Route::get('/nilai', [AdminNilaiController::class, 'index'])->name('nilai.index');
        Route::post('/nilai/import', [AdminNilaiController::class, 'import'])->name('nilai.import');
        Route::get('/nilai/template/download', [AdminNilaiController::class, 'downloadTemplate'])->name('nilai.template');

        // Manajemen Pembahasan PDF
        Route::get('/pembahasan', [AdminPembahasanController::class, 'index'])->name('pembahasan.index');
        Route::post('/pembahasan/upload', [AdminPembahasanController::class, 'upload'])->name('pembahasan.upload');
        Route::post('/pembahasan/toggle', [AdminPembahasanController::class, 'toggle'])->name('pembahasan.toggle');
        Route::get('/pembahasan/test-download', [AdminPembahasanController::class, 'downloadTest'])->name('pembahasan.test-download');
    });
});
