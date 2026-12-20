<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello', [
        'nama' => 'yoko',
        'goal' => 'membuat aplikasi inventory go live'
    ]);
});

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::get('/inventory/{sku}', [InventoryController::class, 'show'])->name('inventory.show');

Route::get('/hello', function () {
    return view('hello', ['nama' => 'Peserta PakJhonLabs']);
});
