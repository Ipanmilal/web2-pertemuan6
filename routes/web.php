<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/mahasiswa', [MahasiswaController::class, 'findAll']);
Route::resource('mahasiswa', MahasiswaController::class);
