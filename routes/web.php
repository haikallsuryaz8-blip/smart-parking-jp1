<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\OwnerController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    Route::get('/tarif', [AdminController::class, 'tarif'])->name('tarif');
    Route::post('/tarif', [AdminController::class, 'storeTarif'])->name('tarif.store');
    Route::put('/tarif/{tarif}', [AdminController::class, 'updateTarif'])->name('tarif.update');
    Route::delete('/tarif/{tarif}', [AdminController::class, 'destroyTarif'])->name('tarif.destroy');

    Route::get('/area', [AdminController::class, 'area'])->name('area');
    Route::post('/area', [AdminController::class, 'storeArea'])->name('area.store');
    Route::put('/area/{area}', [AdminController::class, 'updateArea'])->name('area.update');
    Route::delete('/area/{area}', [AdminController::class, 'destroyArea'])->name('area.destroy');

    Route::get('/kendaraan', [AdminController::class, 'kendaraan'])->name('kendaraan');
    Route::post('/kendaraan', [AdminController::class, 'storeKendaraan'])->name('kendaraan.store');
    Route::put('/kendaraan/{kendaraan}', [AdminController::class, 'updateKendaraan'])->name('kendaraan.update');
    Route::delete('/kendaraan/{kendaraan}', [AdminController::class, 'destroyKendaraan'])->name('kendaraan.destroy');

    Route::get('/log', [AdminController::class, 'logAktivitas'])->name('log');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/', [PetugasController::class, 'transaksi'])->name('transaksi');
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/slot', [PetugasController::class, 'slot'])->name('slot');
    Route::post('/gate-in', [PetugasController::class, 'gateIn'])->name('gate_in');
    Route::post('/gate-out/{transaksi}', [PetugasController::class, 'gateOut'])->name('gate_out');
    Route::get('/struk/{transaksi}', [PetugasController::class, 'struk'])->name('struk');
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerController::class, 'rekap'])->name('rekap');
});
