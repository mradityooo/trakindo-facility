<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\LaporanAdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard'); // 🔥 langsung ke dashboard
});


/*
|--------------------------------------------------------------------------
| AREA ADMIN (AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    =========================
    DASHBOARD
    =========================
    */
    Route::get('/dashboard', [LaporanAdminController::class, 'index'])
        ->name('dashboard');


    /*
    =========================
    LAPORAN (ADMIN)
    =========================
    */
    Route::get('/laporan', [LaporanAdminController::class, 'laporan'])
        ->name('laporan.index');

    Route::put('/laporan/update/{id}', [LaporanAdminController::class, 'updateStatus'])
        ->name('laporan.update');

    Route::delete('/laporan/delete/{id}', [LaporanAdminController::class, 'delete'])
        ->name('laporan.delete');


    /*
    =========================
    LAPORAN BIAYA
    =========================
    */
    Route::get('/laporan-biaya', [LaporanController::class, 'biaya'])
        ->name('laporan.biaya');


    /*
    =========================
    EXPORT BIAYA (PDF & EXCEL)
    =========================
    */
    Route::get('/laporan/export', [LaporanController::class, 'export'])
        ->name('laporan.export');


    /*
    =========================
    USER MANAGEMENT
    =========================
    */
    Route::resource('users', UserController::class);


    /*
    =========================
    PROFILE
    =========================
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    =========================
    SETTINGS
    =========================
    */
    Route::view('/settings', 'settings')->name('settings');

});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';