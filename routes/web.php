<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

/* AUTH */
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);

Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register']);

// 🔥 FIX LOGOUT
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

/* REDIRECT */
Route::get('/', function () {
    return redirect('/login');
});

/* PROTEKSI */
Route::middleware(['auth'])->group(function(){

    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

    Route::resource('siswa',SiswaController::class);

    Route::get('/absensi',[AbsensiController::class,'index'])->name('absensi.index');
    Route::post('/absensi',[AbsensiController::class,'store'])->name('absensi.store');

    Route::post('/export',[AbsensiController::class,'export'])->name('export');

});