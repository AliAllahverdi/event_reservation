<?php

namespace App\Interfaces;

use App\Models\Event;
use App\Enums\EventType;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface EventServiceInterface
{
	public function findById(int $id): Event;
	
	public function getActiveEvents(): Collection;

	public function getActiveEventsByType(EventType $type): Collection;

	public function createEvent(array $eventData): Event;

	public function getAllEventsPaginated(int $perPage = 15): LengthAwarePaginator;
}
