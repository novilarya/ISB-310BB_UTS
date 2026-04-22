<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;

Route::get('/', function () { return view('login'); });
Route::get('/login', function() { return view('login'); })->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('dashboard')->group(function(){
    Route::get('/', function() { return view('dashboard'); })->name('dashboard');
    Route::get('/products', function() { return view('dashboard'); })->name('dashboard.index');

    Route::post('/', [ProductsController::class, 'store'])->name('dashboard.store');
    Route::put('/products/{kode_produk}', [ProductsController::class, 'update'])->name('dashboard.update');
    Route::get('/products/{kode_produk}/delete', [ProductsController::class, 'destroy'])->name('dashboard.delete');
});