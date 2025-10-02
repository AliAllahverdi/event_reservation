<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Web\ReservationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{event}', [HomeController::class, 'show'])->name('event.details');

Route::prefix('admin')->name('admin.')->group(function () {

	Route::resource('events', EventController::class);
});

Route::resource('reservations', ReservationController::class)->except(['edit', 'update']);
Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
Route::get('api/available-seats', [ReservationController::class, 'getAvailableSeats'])->name('api.available-seats');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');