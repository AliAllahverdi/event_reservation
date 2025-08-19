<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Web\ReservationController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
	
	Route::resource('events', EventController::class);
});

Route::resource('reservations', ReservationController::class)->except(['edit', 'update']);
Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
Route::get('api/available-seats', [ReservationController::class, 'getAvailableSeats'])->name('api.available-seats');