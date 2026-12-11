<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MapelController;

// Halaman pengunjung dan admin (tetap sama)
Route::get('/', function () {
    return view('dashboard');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Data Guru: bisa dilihat semua orang
Route::get('/guru', [GuruController::class, 'index'])
    ->name('guru.index');

// Data Mapel: bisa dilihat semua orang
Route::get('/mapel', [MapelController::class, 'index'])
    ->name('mapel.index');

// Login Admin
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Khusus Admin
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // CRUD Guru
    Route::resource('guru', GuruController::class)
        ->except(['index', 'show']);

    // CRUD Mata Pelajaran
    Route::resource('mapel', MapelController::class)
        ->except(['index', 'show']);
});