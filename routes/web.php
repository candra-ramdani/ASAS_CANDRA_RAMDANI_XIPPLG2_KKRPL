
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('dashboard');
})->name('home');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Data Guru
Route::get('/guru', [GuruController::class, 'index'])
    ->name('guru.index');

// About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Login Admin
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Logout Admin
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
