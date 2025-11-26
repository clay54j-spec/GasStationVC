<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParklineController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\FuelController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/parkline', [ParklineController::class, 'index']);
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/reservations/data', [ReservationController::class, 'data'])->name('reservations.data');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

// Stations & Fuels API
Route::get('/stations/data', [StationController::class, 'data'])->name('stations.data');
Route::post('/stations', [StationController::class, 'store'])->name('stations.store');
Route::put('/stations/{station}', [StationController::class, 'update'])->name('stations.update');
Route::delete('/stations/{station}', [StationController::class, 'destroy'])->name('stations.destroy');

Route::get('/fuels/data', [FuelController::class, 'data'])->name('fuels.data');
Route::post('/fuels', [FuelController::class, 'store'])->name('fuels.store');
Route::put('/fuels/{fuel}', [FuelController::class, 'update'])->name('fuels.update');
Route::delete('/fuels/{fuel}', [FuelController::class, 'destroy'])->name('fuels.destroy');
