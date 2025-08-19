<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateEventRequest;
use App\Interfaces\EventServiceInterface;
use App\Models\Event;
use App\Enums\EventType;
use App\Traits\WebResponder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
	use WebResponder;
	
	public function __construct(
		protected EventServiceInterface $eventService
	) {}
	
	public function index(): View
	{
		$events = $this->eventService->getAllEventsPaginated();
		
		return view('admin.events.index', compact('events'));
	}
	
	public function create(): View
	{
		$eventTypes = EventType::options();
		
		return view('admin.events.create', compact('eventTypes'));
	}
	
	public function store(CreateEventRequest $request): RedirectResponse
	{
		try {
			$event = $this->eventService->createEvent($request->validated());
			
			return redirect()
				->route('admin.events.show', $event)
				->with('success', 'Event uğurla yaradıldı!');
			
		} catch (\Exception $e) {
			return redirect()
				->back()
				->withInput()
				->with('error', 'Event yaradılarkən xəta baş verdi: ' . $e->getMessage());
		}
	}
	
	public function show(Event $event): View
	{
		$event->load(['reservations.seat', 'seats']);
		
		$statistics = [
			'total_reservations' => $event->reservations()->where('status', 'confirmed')->count(),
			'cancelled_reservations' => $event->reservations()->where('status', 'cancelled')->count(),
			'occupied_seats' => $event->max_capacity - $event->available_seats,
			'available_seats' => $event->available_seats,
			'occupation_percentage' => $event->max_capacity > 0 ?
				round((($event->max_capacity - $event->available_seats) / $event->max_capacity) * 100, 2) : 0
		];
		
		$recentReservations = $event->reservations()
			->with('seat')
			->where('status', 'confirmed')
			->orderBy('reserved_at', 'desc')
			->limit(10)
			->get();
		
		return view('admin.events.show', compact('event', 'statistics', 'recentReservations'));
	}
	
	public function edit(Event $event): View
	{
		$eventTypes = EventType::options();
		
		return view('admin.events.edit', compact('event', 'eventTypes'));
	}
	
	public function update(CreateEventRequest $request, Event $event): RedirectResponse
	{
		try {
			$data = $request->validated();
			
			if ($event->reservations()->where('status', 'confirmed')->count() > 0) {
				unset($data['max_capacity']);
			}
			
			$event->update($data);
			
			return redirect()
				->route('admin.events.show', $event)
				->with('success', 'Event uğurla yeniləndi!');
			
		} catch (\Exception $e) {
			return redirect()
				->back()
				->withInput()
				->with('error', 'Event yenilənərkən xəta baş verdi: ' . $e->getMessage());
		}
	}
	
	public function destroy(Event $event): RedirectResponse
	{
		try {
			if ($event->reservations()->where('status', 'confirmed')->count() > 0) {
				return redirect()
					->back()
					->with('error', 'Aktiv rezervasiyası olan event silinə bilməz!');
			}
			
			$event->delete();
			
			return redirect()
				->route('admin.events.index')
				->with('success', 'Event uğurla silindi!');
			
		} catch (\Exception $e) {
			return redirect()
				->back()
				->with('error', 'Event silinərkən xəta baş verdi: ' . $e->getMessage());
		}
	}
}