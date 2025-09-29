<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateReservationRequest;
use App\Interfaces\ReservationServiceInterface;
use App\Interfaces\EventServiceInterface;
use App\Interfaces\SeatServiceInterface;
use App\Exceptions\ReservationException;
use App\Models\Reservation;
use App\Traits\WebResponder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
	use WebResponder;
	
	public function __construct(
		private ReservationServiceInterface $reservationService,
		private EventServiceInterface $eventService,
		private SeatServiceInterface $seatService
	) {}
	
	public function index(Request $request): View
	{
		$eventId = $request->get('event_id');
		
		$query = Reservation::with(['event', 'seat'])
			->where('status', 'confirmed')
			->orderBy('reserved_at', 'desc');
		
		if ($eventId) {
			$query->where('event_id', $eventId);
			$selectedEvent = $this->eventService->findById($eventId);
		} else {
			$selectedEvent = null;
		}
		
		$reservations = $query->paginate(20);
		$events = $this->eventService->getActiveEvents();
		
		return view('web.reservations.index', compact('reservations', 'events', 'selectedEvent'));
	}
	
	public function create(Request $request): View
	{
		$eventId = $request->get('event_id');
		$events = $this->eventService->getActiveEvents();
		
		$seats = collect();
		$selectedEvent = null;
		
		if ($eventId) {
			$selectedEvent = $this->eventService->findById($eventId);
			$seats = $this->seatService->getAvailableSeatsForEvent($selectedEvent);
		}
		
		return view('web.reservations.create', compact('events', 'seats', 'selectedEvent'));
	}
	
	public function store(CreateReservationRequest $request): RedirectResponse
	{
		try {
			$validatedData = $request->validated();
			$reservation = $this->reservationService->createReservation($validatedData);

			$seatCount = count($validatedData['seat_ids']);
			$successMessage = $seatCount > 1
				? "Rezervasiya uğurla yaradıldı! {$seatCount} bilet rezerv edildi."
				: "Rezervasiya uğurla yaradıldı!";

			return redirect()
				->route('reservations.show', $reservation)
				->with('success', $successMessage);

		} catch (ReservationException $e) {
			return redirect()
				->back()
				->withInput()
				->with('error', $e->getMessage());
		}
	}
	
	public function show(Reservation $reservation): View
	{
		$reservation->load(['event', 'seat']);
		
		return view('web.reservations.show', compact('reservation'));
	}
	
	public function cancel(Reservation $reservation): RedirectResponse
	{
		try {
			$this->reservationService->cancelReservation($reservation->id);
			
			return redirect()
				->route('admin.reservations.index')
				->with('success', 'Rezervasiya uğurla ləğv edildi!');
			
		} catch (ReservationException $e) {
			return redirect()
				->back()
				->with('error', $e->getMessage());
		}
	}
	
	public function getAvailableSeats(Request $request): JsonResponse
	{
		$eventId = $request->get('event_id');
		
		if (!$eventId) {
			return response()->json(['seats' => []]);
		}
		
		try {
			$event = $this->eventService->findById($eventId);
			$seats = $this->seatService->getAvailableSeatsForEvent($event);
			
			return response()->json([
				'seats' => $seats->map(function ($seat) {
					return [
						'id' => $seat->id,
						'display_name' => $seat->full_seat_number,
						'seat_number' => $seat->seat_number,
						'row_number' => $seat->row_number,
						'section' => $seat->section,
						'seat_type' => $seat->seat_type
					];
				})
			]);
			
		} catch (\Exception $e) {
			return response()->json(['error' => 'Xəta baş verdi'], 500);
		}
	}
	
	public function destroy(Reservation $reservation): RedirectResponse
	{
		try {
			if ($reservation->status === 'confirmed') {
				$this->reservationService->cancelReservation($reservation->id);
			}
			
			$reservation->delete();
			
			return redirect()
				->route('admin.reservations.index')
				->with('success', 'Rezervasiya uğurla silindi!');
			
		} catch (\Exception $e) {
			return redirect()
				->back()
				->with('error', 'Rezervasiya silinərkən xəta baş verdi: ' . $e->getMessage());
		}
	}
}