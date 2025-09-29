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
			$seatIds = $reservationData['seat_ids'];

			// Validate event first
			$this->validateEventForReservation($event);

			// Check if user already has reservation for this event
			if ($this->hasExistingReservation($reservationData)) {
				throw new ReservationException("Bu şəxs artıq həmin event üçün rezervasiya etmiş.");
			}

			// Validate all seats
			$seats = $this->validateAndGetSeats($seatIds, $event);

			// Check if enough seats available
			if (count($seatIds) > $event->available_seats) {
				throw new ReservationException("Kifayət qədər boş yer yoxdur. Mövcud: {$event->available_seats} yer");
			}

			$reservations = collect();

			// Create reservation for each seat
			foreach ($seatIds as $seatId) {
				$seat = $seats->firstWhere('id', $seatId);

				$reservation = $this->createReservationRecord($reservationData, $seatId);
				$reservations->push($reservation);

				$this->seatService->reserveSeatForEvent($seat, $event);
			}

			// Update available seats count
			$event->decrement('available_seats', count($seatIds));

			Log::info('Çoxlu rezervasiya uğurla yaradıldı', [
				'reservation_count' => count($seatIds),
				'event_id' => $event->id,
				'seat_ids' => $seatIds,
				'customer' => $reservationData['first_name'] . ' ' . $reservationData['last_name']
			]);

			// Return first reservation (they all have same customer info)
			return $reservations->first();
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
	
	private function validateEventForReservation(Event $event): void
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

	private function validateAndGetSeats(array $seatIds, Event $event): Collection
	{
		$seats = Seat::whereIn('id', $seatIds)->get();

		if ($seats->count() !== count($seatIds)) {
			throw new ReservationException("Seçilən yerlərdən bəziləri mövcud deyil.");
		}

		// Check if all seats are available for this event
		foreach ($seats as $seat) {
			if (!$this->seatService->isSeatAvailableForEvent($seat, $event)) {
				throw new ReservationException("'{$seat->full_seat_number}' nömrəli yer artıq rezerv edilib və ya bu event üçün mövcud deyil.");
			}
		}

		return $seats;
	}
	
	private function hasExistingReservation(array $data): bool
	{
		return Reservation::where('event_id', $data['event_id'])
			->where('phone', $data['phone'])
			->where('id_number', $data['id_number'])
			->where('status', 'confirmed')
			->exists();
	}
	
	private function createReservationRecord(array $data, int $seatId): Reservation
	{
		return Reservation::create([
			'event_id' => $data['event_id'],
			'seat_id' => $seatId,
			'first_name' => $data['first_name'],
			'last_name' => $data['last_name'],
			'phone' => $data['phone'],
			'id_number' => $data['id_number'],
			'status' => 'confirmed',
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