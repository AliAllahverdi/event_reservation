@extends('layouts.web')

@section('title', 'Rezervasiyalar')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Rezervasiyalar</h2>
        <a href="{{ route('admin.reservations.create') }}"
           class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition duration-200 shadow-lg">
            <i class="fas fa-plus mr-2"></i>Yeni Rezervasiya
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
        <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter və Axtarış</h3>

            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Event Filteri</label>
                    <select name="event_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Bütün eventlər</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }} - {{ $event->event_date->format('d.m.Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Axtarış</label>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Ad, telefon və ya ID nömrəsi..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-200">
                        <i class="fas fa-search mr-2"></i>Filtrele
                    </button>
                    <a href="{{ route('admin.reservations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                        <i class="fas fa-refresh"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-green-50 to-emerald-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">
                    @if($selectedEvent)
                        {{ $selectedEvent->name }} - Rezervasiyalar
                    @else
                        Bütün Rezervasiyalar
                    @endif
                </h3>
                <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                {{ $reservations->total() }} rezervasiya
            </span>
            </div>
        </div>

        @if($reservations->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Müştəri</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Oturacaq</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Əlaqə</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarix</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Əməliyyatlar</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($reservations as $reservation)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">
                                        {{ strtoupper(substr($reservation->first_name, 0, 1) . substr($reservation->last_name, 0, 1)) }}
                                    </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $reservation->full_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $reservation->id_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    <div class="font-medium">{{ $reservation->event->name }}</div>
                                    <div class="text-gray-500">{{ $reservation->event->event_date->format('d.m.Y H:i') }}</div>
                                    <div class="text-xs text-gray-400">{{ $reservation->event->venue }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $reservation->seat->seat_type === 'vip' ? 'bg-purple-100 text-purple-800' :
                                   ($reservation->seat->seat_type === 'premium' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $reservation->seat->full_seat_number }}
                            </span>
                                    @if($reservation->seat->seat_type !== 'regular')
                                        <span class="ml-2 text-xs text-gray-500 capitalize">{{ $reservation->seat->seat_type }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <i class="fas fa-phone text-gray-400 mr-2"></i>
                                        <a href="tel:{{ $reservation->phone }}" class="text-blue-600 hover:text-blue-800">
                                            {{ $reservation->phone }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $reservation->status === 'confirmed' ? 'bg-green-100 text-green-800' :
                               ($reservation->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            @if($reservation->status === 'confirmed')
                                <i class="fas fa-check mr-1"></i>Təsdiqlənib
                            @elseif($reservation->status === 'cancelled')
                                <i class="fas fa-times mr-1"></i>Ləğv edilib
                            @else
                                <i class="fas fa-clock mr-1"></i>Gözləyir
                            @endif
                        </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <div>{{ $reservation->reserved_at->format('d.m.Y') }}</div>
                                <div>{{ $reservation->reserved_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}"
                                       class="text-blue-600 hover:text-blue-900 transition duration-150">
                                        <i class="fas fa-eye mr-1"></i>Bax
                                    </a>
                                    @if($reservation->status === 'confirmed')
                                        <form action="{{ route('admin.reservations.cancel', $reservation) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-900 transition duration-150"
                                                    onclick="return confirm('Bu rezervasiyanı ləğv etmək istədiyinizə əminsiniz?')">
                                                <i class="fas fa-ban mr-1"></i>Ləğv Et
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $reservations->appends(request()->query())->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-ticket-alt text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">
                    @if($selectedEvent)
                        Bu event üçün rezervasiya yoxdur
                    @else
                        Hələ heç bir rezervasiya yoxdur
                    @endif
                </h3>
                <p class="text-gray-500 mb-6">İlk rezervasiyanı yaratmaq üçün aşağıdakı düyməni klikləyin</p>
                <a href="{{ route('admin.reservations.create', $selectedEvent ? ['event_id' => $selectedEvent->id] : []) }}"
                   class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>İlk Rezervasiyanı Yarat
                </a>
            </div>
        @endif
    </div>

    @if($selectedEvent)
        <div class="mt-8 bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Event Statistikaları</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-users text-blue-600 text-2xl mr-3"></i>
                            <div>
                                <div class="text-2xl font-bold text-blue-600">{{ $selectedEvent->reservations()->where('status', 'confirmed')->count() }}</div>
                                <div class="text-sm text-gray-600">Aktiv Rezervasiya</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-chair text-green-600 text-2xl mr-3"></i>
                            <div>
                                <div class="text-2xl font-bold text-green-600">{{ $selectedEvent->available_seats }}</div>
                                <div class="text-sm text-gray-600">Mövcud Yer</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-percentage text-yellow-600 text-2xl mr-3"></i>
                            <div>
                                @php
                                    $percentage = $selectedEvent->max_capacity > 0 ?
                                        round((($selectedEvent->max_capacity - $selectedEvent->available_seats) / $selectedEvent->max_capacity) * 100, 1) : 0;
                                @endphp
                                <div class="text-2xl font-bold text-yellow-600">{{ $percentage }}%</div>
                                <div class="text-sm text-gray-600">Doluluk</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-ban text-red-600 text-2xl mr-3"></i>
                            <div>
                                <div class="text-2xl font-bold text-red-600">{{ $selectedEvent->reservations()->where('status', 'cancelled')->count() }}</div>
                                <div class="text-sm text-gray-600">Ləğv Edilən</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection