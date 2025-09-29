<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rezervasiya Təsdiq - {{ $reservation->event->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                        ← Ana səhifəyə qayıt
                    </a>
                    <h1 class="text-xl font-bold text-gray-900">Rezervasiya Təsdiqi</h1>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-green-800">{{ session('success') }}</h3>
                        <p class="text-sm text-green-600 mt-1">Rezervasiya məlumatlarını aşağıda görə bilərsiniz.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Reservation Details -->
        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6">
                <h1 class="text-2xl font-bold mb-2">Rezervasiya Təsdiqi</h1>
                <p class="text-blue-100">Rezervasiya ID: #{{ $reservation->id }}</p>
            </div>

            <!-- Event Information -->
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Event Məlumatları</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $reservation->event->name }}</h3>
                        <p class="text-gray-600 mb-3">{{ $reservation->event->description }}</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-20">Tarix:</span>
                                <span class="text-gray-900">{{ $reservation->event->event_date->format('d.m.Y H:i') }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-20">Məkan:</span>
                                <span class="text-gray-900">{{ $reservation->event->venue }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-20">Növ:</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($reservation->event->type === App\Enums\EventType::XEYRIYYE)
                                        bg-purple-100 text-purple-800
                                    @else
                                        bg-blue-100 text-blue-800
                                    @endif">
                                    {{ $reservation->event->type->label() }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center md:text-right">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-3">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold text-green-600">Rezervasiya Təsdiqləndi</p>
                        <p class="text-sm text-gray-500">{{ $reservation->reserved_at->format('d.m.Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Müştəri Məlumatları</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500 font-medium">Ad və Soyad:</span>
                            <div class="text-gray-900 font-medium">{{ $reservation->full_name }}</div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 font-medium">Telefon:</span>
                            <div class="text-gray-900">{{ $reservation->phone }}</div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500 font-medium">Şəxsiyyət sənədi:</span>
                            <div class="text-gray-900">{{ $reservation->id_number }}</div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 font-medium">Status:</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Təsdiqlənib
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seat Information -->
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Rezerv Edilmiş Yerlər</h2>

                @php
                    // Get all reservations for this customer at this event
                    $customerReservations = App\Models\Reservation::where('event_id', $reservation->event_id)
                        ->where('phone', $reservation->phone)
                        ->where('id_number', $reservation->id_number)
                        ->where('status', 'confirmed')
                        ->with('seat')
                        ->get();
                @endphp

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-6">
                    @foreach($customerReservations as $res)
                        <div class="bg-green-50 border-2 border-green-200 rounded-lg p-3 text-center">
                            <div class="text-sm font-medium text-green-800">{{ $res->seat->full_seat_number }}</div>
                            <div class="text-xs text-green-600">{{ $res->seat->seat_type ?? 'Standart' }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm text-gray-600">Cəmi bilet sayı:</span>
                            <span class="text-lg font-semibold text-gray-900">{{ $customerReservations->count() }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Hər bilet:</span>
                            <span class="text-lg font-semibold text-gray-900">₼{{ $reservation->event->price }}</span>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Ümumi məbləğ:</span>
                            <span class="text-xl font-bold text-green-600">₼{{ $customerReservations->count() * $reservation->event->price }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="p-6 bg-blue-50">
                <h3 class="text-md font-semibold text-blue-900 mb-3">📋 Vacib Məlumatlar</h3>
                <div class="space-y-2 text-sm text-blue-800">
                    <p>• Event günü şəxsiyyət sənədini və telefonu yanınızda gətirin</p>
                    <p>• Event başlamazdan ən azı 15 dəqiqə əvvəl gəlin</p>
                    <p>• Rezervasiyanı ləğv etmək üçün qabaqcadan əlaqə saxlayın</p>
                    <p>• Bu rezervasiya məlumatını ekran görüntüsü olaraq saxlayın</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="p-6 bg-gray-50 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('home') }}"
                   class="flex-1 bg-blue-600 text-white text-center py-3 px-4 rounded-md hover:bg-blue-700 transition-colors duration-200">
                    Ana səhifəyə qayıt
                </a>
                <a href="{{ route('event.details', $reservation->event) }}"
                   class="flex-1 bg-gray-600 text-white text-center py-3 px-4 rounded-md hover:bg-gray-700 transition-colors duration-200">
                    Eventə qayıt
                </a>
                <button onclick="window.print()"
                        class="flex-1 bg-green-600 text-white text-center py-3 px-4 rounded-md hover:bg-green-700 transition-colors duration-200">
                    Çap et
                </button>
            </div>
        </div>
    </main>

    <!-- Print Styles -->
    <style>
        @media print {
            body { background: white !important; }
            .bg-gray-50, .bg-blue-50, .bg-gray-50 { background: white !important; }
            .shadow-sm, .shadow { box-shadow: none !important; }
            .border { border-color: #ccc !important; }
            header, .action-buttons { display: none !important; }
        }
    </style>
</body>
</html>