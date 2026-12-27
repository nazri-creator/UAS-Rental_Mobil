<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.delete');

    Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
    Route::get('/mobil/create', [MobilController::class, 'create'])->name('mobil.create');
    Route::post('/mobil/store', [MobilController::class, 'store'])->name('mobil.store');
    Route::get('/mobil/edit/{id}', [MobilController::class, 'edit'])->name('mobil.edit');
    Route::put('/mobil/update/{id}', [MobilController::class, 'update'])->name('mobil.update');
    Route::delete('/mobil/delete/{id}', [MobilController::class, 'destroy'])->name('mobil.delete');

    Route::get('/rental', [RentalController::class, 'index'])->name('rental.index');
    Route::get('/rental/create', [RentalController::class, 'create'])->name('rental.create');
    Route::post('/rental/store', [RentalController::class, 'store'])->name('rental.store');
    Route::get('/rental/edit/{id}', [RentalController::class, 'edit'])->name('rental.edit');
    Route::put('/rental/update/{id}', [RentalController::class, 'update'])->name('rental.update');
    Route::delete('/rental/delete/{id}', [RentalController::class, 'destroy'])->name('rental.delete');
    Route::put('/rental/selesai/{id}', [RentalController::class, 'selesai'])->name('rental.selesai');
});
