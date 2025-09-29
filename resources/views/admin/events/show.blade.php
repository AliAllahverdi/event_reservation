<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->name }} - Event Detalları</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.events.index') }}" class="text-blue-600 hover:text-blue-800">
                        ← Eventlər siyahısına qayıt
                    </a>
                    <h1 class="text-xl font-bold text-gray-900">Event Detalları</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.events.edit', $event) }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                        Redaktə et
                    </a>
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 text-sm">
                        Sayta bax
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Event Header -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($event->type === App\Enums\EventType::XEYRIYYE)
                                bg-purple-100 text-purple-800
                            @else
                                bg-blue-100 text-blue-800
                            @endif">
                            {{ $event->type->label() }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $event->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $event->status === 'active' ? 'Aktiv' : 'Qeyri-aktiv' }}
                        </span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $event->name }}</h1>
                    <p class="text-gray-600 mb-4">{{ $event->description }}</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500 font-medium">Tarix:</span>
                            <div class="text-gray-900">{{ $event->event_date->format('d.m.Y H:i') }}</div>
                        </div>
                        <div>
                            <span class="text-gray-500 font-medium">Məkan:</span>
                            <div class="text-gray-900">{{ $event->venue }}</div>
                        </div>
                        <div>
                            <span class="text-gray-500 font-medium">Qiymət:</span>
                            <div class="text-gray-900 font-semibold">₼{{ $event->price }}</div>
                        </div>
                        <div>
                            <span class="text-gray-500 font-medium">Tutum:</span>
                            <div class="text-gray-900">{{ $event->max_capacity }} yer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $statistics['total_reservations'] }}</h3>
                        <p class="text-sm text-gray-600">Təsdiqlənmiş rezervasiya</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $statistics['cancelled_reservations'] }}</h3>
                        <p class="text-sm text-gray-600">Ləğv edilmiş rezervasiya</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $statistics['occupied_seats'] }}</h3>
                        <p class="text-sm text-gray-600">Tutulmuş yer</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $statistics['available_seats'] }}</h3>
                        <p class="text-sm text-gray-600">Boş yer</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Occupancy Chart -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Doluluk Vəziyyəti</h3>
            <div class="flex items-center space-x-4">
                <div class="flex-1">
                    <div class="w-full bg-gray-200 rounded-full h-6">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-6 rounded-full flex items-center justify-center text-white text-sm font-medium"
                             style="width: {{ $statistics['occupation_percentage'] }}%">
                            {{ $statistics['occupation_percentage'] }}%
                        </div>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    {{ $statistics['occupied_seats'] }} / {{ $event->max_capacity }} yer
                </div>
            </div>
        </div>

        <!-- Reservations Table -->
        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Rezervasiyalar və Masa Təyinatları</h3>
                <p class="text-sm text-gray-600 mt-1">
                    Cəmi {{ $event->reservations->where('status', 'confirmed')->count() }} təsdiqlənmiş rezervasiya
                </p>
            </div>

            @if($event->reservations->where('status', 'confirmed')->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Müştəri
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Yer
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Telefon
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Şəxsiyyət
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rezervasiya Tarixi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($event->reservations->where('status', 'confirmed')->sortByDesc('reserved_at') as $reservation)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $reservation->full_name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $reservation->seat->full_seat_number }}
                                            </span>
                                            @if($reservation->seat->seat_type)
                                                <span class="ml-2 text-xs text-gray-500">{{ $reservation->seat->seat_type }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $reservation->phone }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $reservation->id_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $reservation->reserved_at->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Təsdiqlənib
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Rezervasiya yoxdur</h3>
                    <p class="mt-1 text-sm text-gray-500">Bu event üçün hələ heç bir rezervasiya edilməyib.</p>
                </div>
            @endif
        </div>

        <!-- Seat Map Visualization -->
        @if($event->seats->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border p-6 mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Yer Planı</h3>
                <div class="grid grid-cols-6 md:grid-cols-8 lg:grid-cols-12 gap-2">
                    @foreach($event->seats as $seat)
                        @php
                            $reservation = $event->reservations->where('seat_id', $seat->id)->where('status', 'confirmed')->first();
                            $isOccupied = $reservation !== null;
                        @endphp
                        <div class="seat-indicator p-2 text-center text-xs border rounded
                            {{ $isOccupied ? 'bg-red-100 border-red-300 text-red-800' : 'bg-green-100 border-green-300 text-green-800' }}"
                             title="{{ $isOccupied ? 'Tutulub: ' . $reservation->full_name : 'Boş' }}">
                            <div class="font-medium">{{ $seat->full_seat_number }}</div>
                            @if($isOccupied)
                                <div class="text-xs truncate">{{ $reservation->first_name }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-center space-x-6 mt-4 text-sm">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-100 border border-green-300 rounded mr-2"></div>
                        <span class="text-gray-600">Boş ({{ $statistics['available_seats'] }})</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-100 border border-red-300 rounded mr-2"></div>
                        <span class="text-gray-600">Tutulmuş ({{ $statistics['occupied_seats'] }})</span>
                    </div>
                </div>
            </div>
        @endif
    </main>

    @if(session('success'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('error') }}
        </div>
    @endif
</body>
</html>