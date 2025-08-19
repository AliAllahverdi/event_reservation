<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Seat;
use App\Models\Reservation;
use App\Exceptions\ReservationException;
use App\Interfaces\ReservationServiceInterface;
use App\Interfaces\EventServiceInterface;
use App\Interfaces\SeatServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationService implements ReservationServiceInterface
{
	public function __construct(
		protected EventServiceInterface $eventService,
		protected SeatServiceInterface $seatService
	) {}
	
	public function createReservation(array $reservationData): Reservation
	{
		return DB::transaction(function () use ($reservationData) {
			$event = $this->eventService->findById($reservationData['event_id']);
			$seat = $this->seatService->findById($reservationData['seat_id']);
			
			$this->validateReservation($event, $seat);
			
			if (!$this->seatService->isSeatAvailableForEvent($seat, $event)) {
				throw new ReservationException("Bu oturacaq artıq rezerv edilib və ya bu event üçün mövcud deyil.");
			}
			
			if ($this->hasExistingReservation($reservationData)) {
				throw new ReservationException("Bu şəxs artıq həmin event üçün rezervasiya etmiş.");
			}
			
			$reservation = $this->createReservationRecord($reservationData);
			
			$event->decreaseAvailableSeats();
			
			$this->seatService->reserveSeatForEvent($seat, $event);
			
			Log::info('Rezervasiya uğurla yaradıldı', [
				'reservation_id' => $reservation->id,
				'event_id' => $event->id,
				'seat_id' => $seat->id
			]);
			
			return $reservation;
		});
	}
	

	public function cancelReservation(int $reservationId): void
	{
		DB::transaction(function () use ($reservationId) {
			$reservation = Reservation::findOrFail($reservationId);
			
			if ($reservation->status === 'cancelled') {
				throw new ReservationException("Bu rezervasiya artıq ləğv edilib.");
			}
			
			$reservation->cancel();
			
			Log::info('Rezervasiya ləğv edildi', [
				'reservation_id' => $reservationId
			]);
		});
	}
	
	private function validateReservation(Event $event, Seat $seat): void
	{
		if ($event->status !== 'active') {
			throw new ReservationException("Bu event aktiv deyil.");
		}
		
		if ($event->isFullyBooked()) {
			throw new ReservationException("Bu event üçün bütün yerlər dolub.");
		}
		
		if ($event->event_date->isPast()) {
			throw new ReservationException("Keçmiş event üçün rezervasiya edilə bilməz.");
		}
	}
	
	private function hasExistingReservation(array $data): bool
	{
		return Reservation::where('event_id', $data['event_id'])
			->where('phone', $data['phone'])
			->where('id_number', $data['id_number'])
			->where('status', 'confirmed')
			->exists();
	}
	
	private function createReservationRecord(array $data): Reservation
	{
		return Reservation::create([
			'event_id' => $data['event_id'],
			'seat_id' => $data['seat_id'],
			'first_name' => $data['first_name'],
			'last_name' => $data['last_name'],
			'phone' => $data['phone'],
			'id_number' => $data['id_number'],
			'reserved_at' => now(),
		]);
	}

	public function getReservationsForEvent(int $eventId): Collection
	{
		return Reservation::with(['seat', 'event'])
			->where('event_id', $eventId)
			->where('status', 'confirmed')
			->orderBy('reserved_at', 'desc')
			->get();
	}
}