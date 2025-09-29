<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Interfaces\EventServiceInterface;
use App\Interfaces\SeatServiceInterface;
use App\Enums\EventType;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private EventServiceInterface $eventService,
        private SeatServiceInterface $seatService
    ) {}

    public function index(): View
    {
        $charityEvents = $this->eventService->getActiveEventsByType(EventType::XEYRIYYE);
        $allEvents = $this->eventService->getActiveEvents();

        return view('web.home', compact('charityEvents', 'allEvents'));
    }

    public function show(Event $event): View
    {
        $event->load(['reservations.seat', 'seats']);
        $availableSeats = $this->seatService->getAvailableSeatsForEvent($event);

        return view('web.event-details', compact('event', 'availableSeats'));
    }
}