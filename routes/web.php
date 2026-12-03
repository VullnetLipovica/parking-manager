<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkingController;

Route::get('/', [ParkingController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ParkingController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservations/new', [ParkingController::class, 'createReservation'])->name('reservations.create');
    Route::post('/reservations', [ParkingController::class, 'storeReservation'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ParkingController::class, 'showReservation'])->name('reservations.show');
    Route::delete('/reservations/{reservation}', [ParkingController::class, 'cancelReservation'])->name('reservations.cancel');
    Route::get('/staff/scanner', [ParkingController::class, 'scanner'])->name('staff.scanner');
    Route::post('/staff/scan', [ParkingController::class, 'scan'])->name('staff.scan');
    Route::post('/admin/lots', [ParkingController::class, 'storeLot'])->name('admin.lots.store');
    Route::post('/admin/lots/{parkingLot}/spaces', [ParkingController::class, 'storeSpace'])->name('admin.spaces.store');
});
