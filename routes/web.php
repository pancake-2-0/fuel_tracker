<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/veicoli/crea', [VehicleController::class, 'create'])->name('vehicles.create');
Route::post('/veicoli/salva', [VehicleController::class, 'store'])->name('vehicles.store');
Route::get('/veicoli', [VehicleController::class, 'index'])->name('vehicles.index');
