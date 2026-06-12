<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TransaksijualController;
use App\Http\Controllers\Users1Controller;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['cek.login', 'prevent.back'])->group(function () {
    Route::resource('users1', Users1Controller::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('mobil', MobilController::class);
    Route::resource('transaksijual', TransaksijualController::class);
    Route::resource('pembayaran', PembayaranController::class);
});
