<?php
namespace App\Services;

use App\Interfaces\SeatServiceInterface;
use App\Models\Seat;
use App\Models\Event;
use App\Exceptions\SeatException;
use Illuminate\Database\Eloquent\Collection;

class SeatService implements SeatServiceInterface
{
	public function findById(int $id): Seat
	{
		$seat = Seat::find($id);
		
		if (!$seat) {
			throw new SeatException("Oturacaq tapılmadı.");
		}
		
		return $seat;
	}
	
	public function isSeatAvailableForEvent(Seat $seat, Event $event): bool
	{
		return $event->seats()
			->wherePivot('seat_id', $seat->id)
			->wherePivot('status', 'available')
			->exists();
	}
	
	public function reserveSeatForEvent(Seat $seat, Event $event): void
	{
		$event->seats()
			->wherePivot('seat_id', $seat->id)
			->updateExistingPivot($seat->id, ['status' => 'reserved']);
	}
	
	public function getAvailableSeatsForEvent(Event $event): Collection
	{
		return $event->availableSeats()
			->orderBy('row_number')
			->orderBy('seat_number')
			->get();
	}
}