<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/mahasiswa', [MahasiswaController::class, 'findAll']);
// Route::resource('mahasiswa', MahasiswaController::class);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// proteksi halaman mahasiswa
Route::middleware('auth')->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
});
