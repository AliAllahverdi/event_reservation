<?php

namespace App\Interfaces;

use App\Models\Reservation;
use Illuminate\Database\Eloquent\Collection;

interface ReservationServiceInterface
{
	public function createReservation(array $reservationData): Reservation;
	
	public function cancelReservation(int $reservationId): void;
	
	public function getReservationsForEvent(int $eventId): Collection;
}
