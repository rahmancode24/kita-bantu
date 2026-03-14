<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\ProfileController;

// Public
use App\Http\Controllers\PublicBantuanController;

// Admin
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BantuanController as AdminBantuanController;
use App\Http\Controllers\Admin\DonasiController as AdminDonasiController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\PenyaluranDanaController;

// Penerima
use App\Http\Controllers\Penerima\BantuanController as PenerimaBantuanController;

// Donatur
use App\Http\Controllers\Donatur\BantuanController as DonaturBantuanController;
use App\Http\Controllers\Donatur\DonasiController;
use App\Http\Controllers\Donatur\VerificationController as DonaturVerificationController;


/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicBantuanController::class, 'index'])->name('public.home');

Route::get('/bantuan/{id}', [PublicBantuanController::class, 'show'])
    ->name('public.detail');
    
Route::get('/penyaluran/{id}/bukti', [PublicBantuanController::class, 'buktiPenyaluran'])
    ->name('public.penyaluran.bukti');



/*
|--------------------------------------------------------------------------
| Dashboard Redirect Berdasarkan Role
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    return match ($user->role) {
        'admin'    => redirect()->route('admin.dashboard'),
        'penerima' => redirect()->route('penerima.dashboard'),
        'donatur'  => redirect()->route('donatur.dashboard'),
        default    => abort(403),
    };
})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profil
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDonasiController::class, 'dashboard'])->name('dashboard');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/{id}/update-role', [UserController::class, 'updateRole'])->name('users.updateRole');

        // Bantuan (verifikasi bantuan)
        Route::get('/bantuan', [AdminBantuanController::class, 'index'])->name('bantuan.index');
        Route::post('/bantuan/{id}/approve', [AdminBantuanController::class, 'approve'])->name('bantuan.approve');
        Route::post('/bantuan/{id}/reject', [AdminBantuanController::class, 'reject'])->name('bantuan.reject');

        // Donasi (verifikasi donasi)
        Route::get('/donasi', [AdminDonasiController::class, 'index'])->name('donasi.index');
        Route::post('/donasi/{id}/approve', [AdminDonasiController::class, 'approve'])->name('donasi.approve');
        Route::post('/donasi/{id}/reject', [AdminDonasiController::class, 'reject'])->name('donasi.reject');

        Route::get('/donasi/filter', [AdminDonasiController::class, 'filter'])->name('donasi.filter');
        Route::get('/donasi/export/excel', [AdminDonasiController::class, 'exportExcel'])->name('donasi.export.excel');
        Route::get('/donasi/export/pdf', [AdminDonasiController::class, 'exportPdf'])->name('donasi.export.pdf');

        // Verifikasi Penerima
        Route::get('/verifikasi-penerima', [AdminVerificationController::class, 'index'])->name('verifikasi.index');
        Route::post('/verifikasi-penerima/{id}/approve', [AdminVerificationController::class, 'approve'])->name('verifikasi.approve');
        Route::post('/verifikasi-penerima/{id}/reject', [AdminVerificationController::class, 'reject'])->name('verifikasi.reject');

        // Dokumen verifikasi (admin only)
        Route::get('/verifikasi-penerima/{id}/dokumen', [AdminVerificationController::class, 'dokumen'])
            ->name('verifikasi.dokumen');

        /*
        |--------------------------------------------------------------------------
        | ✅ PENYALURAN DANA (FITUR BARU)
        |--------------------------------------------------------------------------
        */
        Route::get('/penyaluran', [PenyaluranDanaController::class, 'index'])->name('penyaluran.index');
        Route::get('/penyaluran/create', [PenyaluranDanaController::class, 'create'])->name('penyaluran.create');
        Route::post('/penyaluran', [PenyaluranDanaController::class, 'store'])->name('penyaluran.store');
        Route::get('/penyaluran/{bantuanId}', [PenyaluranDanaController::class, 'show'])->name('penyaluran.show');
    });


/*
|--------------------------------------------------------------------------
| PENERIMA (middleware: penerima)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'penerima'])
    ->prefix('penerima')
    ->name('penerima.')
    ->group(function () {

        Route::get('/dashboard', [PenerimaBantuanController::class, 'dashboard'])->name('dashboard');

        Route::get('/bantuan', [PenerimaBantuanController::class, 'index'])->name('bantuan.index');
        Route::get('/bantuan/create', [PenerimaBantuanController::class, 'create'])->name('bantuan.create');
        Route::post('/bantuan', [PenerimaBantuanController::class, 'store'])->name('bantuan.store');
        Route::get('/bantuan/{id}', [PenerimaBantuanController::class, 'show'])->name('bantuan.show');
        Route::get('/bantuan/{id}/edit', [PenerimaBantuanController::class, 'edit'])->name('bantuan.edit');
        Route::post('/bantuan/{id}/update', [PenerimaBantuanController::class, 'update'])->name('bantuan.update');
        Route::delete('/bantuan/{id}', [PenerimaBantuanController::class, 'destroy'])->name('bantuan.destroy');
    });


/*
|--------------------------------------------------------------------------
| DONATUR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:donatur'])
    ->prefix('donatur')
    ->name('donatur.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('donatur.dashboard');
        })->name('dashboard');

        // Bantuan
        Route::get('/bantuan', [DonaturBantuanController::class, 'index'])->name('bantuan.index');
        Route::get('/bantuan/{id}', [DonaturBantuanController::class, 'show'])->name('bantuan.show');

        // Donasi
        Route::get('/bantuan/{id}/donasi', [DonasiController::class, 'create'])->name('donasi.create');
        Route::post('/bantuan/{id}/donasi', [DonasiController::class, 'store'])->name('donasi.store');

        // Donasi Saya
        Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');

        // Ajukan verifikasi penerima
        Route::get('/ajukan-penerima', [DonaturVerificationController::class, 'index'])->name('verifikasi.index');
        Route::post('/ajukan-penerima', [DonaturVerificationController::class, 'store'])->name('verifikasi.store');
    });


/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
