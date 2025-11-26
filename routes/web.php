<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

Route::get('/daftar', function () {
    return view('register');
})->name('register');

Route::post('/daftar', [RegisterController::class, 'store']);


Route::get('/', function () {
    return redirect('/login');
});


// Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses login
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

// Route yang butuh login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/resep', [ResepController::class, 'index'])->name('resep.index');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::delete('/resep/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');
});