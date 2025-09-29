<?php

namespace App\Services;

use App\Interfaces\EventServiceInterface;
use App\Models\Event;
use App\Exceptions\EventException;
use App\Enums\EventType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EventService implements EventServiceInterface
{
	public function findById(int $id): Event
	{
		$event = Event::find($id);
		
		if (!$event) {
			throw new EventException("Event tapılmadı.");
		}
		
		return $event;
	}
	
	public function getActiveEvents(): Collection
	{
		return Event::where('status', 'active')
			->where('event_date', '>', now())
			->orderBy('event_date')
			->get();
	}

	public function getActiveEventsByType(EventType $type): Collection
	{
		return Event::where('status', 'active')
			->where('event_date', '>', now())
			->where('type', $type)
			->orderBy('event_date')
			->get();
	}
	
	public function createEvent(array $eventData): Event
	{
		$event = Event::create($eventData);
		
		$event->update(['available_seats' => $event->max_capacity]);
		
		return $event;
	}
	
	public function getAllEventsPaginated(int $perPage = 15): LengthAwarePaginator
	{
		return Event::orderBy('event_date', 'desc')->paginate($perPage);
	}
}