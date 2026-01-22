<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\PlaystationController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('types', TypeController::class);
Route::resource('playstations', PlaystationController::class);
Route::resource('rentals', RentalController::class);
Route::post('rentals/{id}/finish', [RentalController::class, 'finish'])->name('rentals.finish');
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('rentals-history', [App\Http\Controllers\RentalController::class, 'history'])->name('rentals.history');
// Route Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// Proteksi Dashboard & Rental
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('rentals', RentalController::class);});
// Route untuk Registrasi 
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);