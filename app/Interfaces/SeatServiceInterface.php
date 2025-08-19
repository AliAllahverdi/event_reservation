<?php

namespace App\Interfaces;

use App\Models\Seat;
use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;

interface SeatServiceInterface
{
	public function findById(int $id): Seat;
	
	public function isSeatAvailableForEvent(Seat $seat, Event $event): bool;
	
	public function reserveSeatForEvent(Seat $seat, Event $event): void;
	
	public function getAvailableSeatsForEvent(Event $event): Collection;
}
