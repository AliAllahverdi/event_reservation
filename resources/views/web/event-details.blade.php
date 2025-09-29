<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->name }} - Event Rezervasiya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                        ← Geri
                    </a>
                    <h1 class="text-xl font-bold text-gray-900">Event Rezervasiya</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/admin/events" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                        Admin Panel
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Event Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-8">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-white bg-opacity-20 text-white text-sm font-medium px-3 py-1 rounded-full">
                        {{ $event->type->label() }}
                    </span>
                    <span class="text-lg font-medium">
                        {{ $event->event_date->format('d.m.Y H:i') }}
                    </span>
                </div>
                <h1 class="text-4xl font-bold mb-4">{{ $event->name }}</h1>
                <p class="text-xl opacity-90">{{ $event->description }}</p>
            </div>

            <!-- Event Details -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Event Məlumatları</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-20">Məkan:</span>
                                <span class="text-gray-900">{{ $event->venue }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-20">Qiymət:</span>
                                <span class="text-gray-900 font-semibold">₼{{ $event->price }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-20">Status:</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $event->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $event->status === 'active' ? 'Aktiv' : 'Qeyri-aktiv' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Məcmu Məlumat</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-24">Cəmi yer:</span>
                                <span class="text-gray-900">{{ $event->max_capacity }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-24">Boş yer:</span>
                                <span class="text-green-600 font-semibold">{{ $event->available_seats }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-gray-500 font-medium w-24">Tutulmuş:</span>
                                <span class="text-red-600 font-semibold">{{ $event->max_capacity - $event->available_seats }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Doluluk Vəziyyəti</h3>
                        <div class="space-y-3">
                            @php
                                $percentage = $event->max_capacity > 0 ? (($event->max_capacity - $event->available_seats) / $event->max_capacity) * 100 : 0;
                            @endphp
                            <div class="w-full bg-gray-200 rounded-full h-4">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-4 rounded-full flex items-center justify-center text-white text-xs font-medium" style="width: {{ $percentage }}%">
                                    {{ round($percentage) }}%
                                </div>
                            </div>
                            <p class="text-sm text-gray-600">
                                Event {{ round($percentage) }}% dolu
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Seats Selection -->
                @if($event->available_seats > 0)
                    <div class="border-t pt-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Yer Seçimi və Rezervasiya</h3>

                        <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $event->id }}">

                            <!-- Seat Selection -->
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <label class="block text-sm font-medium text-gray-700">
                                        Boş yerlərdən seçin (çoxlu seçim mümkündür):
                                    </label>
                                    <div class="text-sm text-gray-600">
                                        Seçilmiş: <span id="selected-count" class="font-medium text-purple-600">0</span> yer
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                                    @foreach($availableSeats as $seat)
                                        <label class="seat-option cursor-pointer">
                                            <input type="checkbox" name="seat_ids[]" value="{{ $seat->id }}" class="sr-only seat-checkbox">
                                            <div class="seat-card p-3 border-2 border-gray-200 rounded-lg text-center hover:border-blue-500 hover:bg-blue-50 transition-all duration-200">
                                                <div class="text-sm font-medium text-gray-900">{{ $seat->full_seat_number }}</div>
                                                <div class="text-xs text-gray-500">{{ $seat->seat_type ?? 'Standart' }}</div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-3 text-xs text-gray-500">
                                    💡 Bir neçə yer seçmək üçün yerlərin üzərinə klik edin. Seçimi ləğv etmək üçün yenidən klik edin.
                                </div>
                            </div>

                            <!-- Customer Information -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">Ad *</label>
                                    <input type="text" name="first_name" id="first_name" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Soyad *</label>
                                    <input type="text" name="last_name" id="last_name" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telefon *</label>
                                    <input type="tel" name="phone" id="phone" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="+994 XX XXX XX XX">
                                </div>
                                <div>
                                    <label for="id_number" class="block text-sm font-medium text-gray-700 mb-2">Şəxsiyyət vəsiqəsi *</label>
                                    <input type="text" name="id_number" id="id_number" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="AZE1234567">
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex items-center justify-between pt-6 border-t">
                                <div class="text-lg font-semibold">
                                    <div class="text-sm text-gray-600 mb-1">
                                        Hər bilet: ₼{{ $event->price }}
                                    </div>
                                    <div>
                                        Ümumi məbləğ: <span id="total-price" class="text-purple-600">₼0</span>
                                    </div>
                                </div>
                                <button type="submit" id="submit-button" disabled
                                        class="bg-gradient-to-r from-gray-400 to-gray-500 text-white px-8 py-3 rounded-md font-medium transition-all duration-200 disabled:cursor-not-allowed">
                                    Yer seçin
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="border-t pt-8 text-center">
                        <div class="text-gray-400 text-6xl mb-4">🎫</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Bu event üçün boş yer yoxdur</h3>
                        <p class="text-gray-600 mb-6">Təəssüf ki, bütün yerlər rezerv edilib</p>
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
                            Digər eventlərə bax
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script>
        // Enhanced multiple seat selection handling
        document.addEventListener('DOMContentLoaded', function() {
            const seatCheckboxes = document.querySelectorAll('.seat-checkbox');
            const seatCards = document.querySelectorAll('.seat-card');
            const selectedCountElement = document.getElementById('selected-count');
            const totalPriceElement = document.getElementById('total-price');
            const submitButton = document.getElementById('submit-button');
            const ticketPrice = {{ $event->price }};

            let selectedSeats = [];

            seatCheckboxes.forEach((checkbox, index) => {
                checkbox.addEventListener('change', function() {
                    const seatCard = seatCards[index];

                    if (this.checked) {
                        // Add to selected seats
                        selectedSeats.push({
                            id: this.value,
                            index: index
                        });

                        // Style the selected seat
                        seatCard.classList.remove('border-gray-200');
                        seatCard.classList.add('border-purple-500', 'bg-purple-50', 'ring-2', 'ring-purple-200', 'selected');
                    } else {
                        // Remove from selected seats
                        selectedSeats = selectedSeats.filter(seat => seat.id !== this.value);

                        // Remove styling
                        seatCard.classList.remove('border-purple-500', 'bg-purple-50', 'ring-2', 'ring-purple-200', 'selected');
                        seatCard.classList.add('border-gray-200');
                    }

                    updateUI();
                });
            });

            function updateUI() {
                const count = selectedSeats.length;
                const totalPrice = count * ticketPrice;

                // Update counter
                selectedCountElement.textContent = count;

                // Update total price
                totalPriceElement.textContent = '₼' + totalPrice;

                // Update submit button
                if (count > 0) {
                    submitButton.disabled = false;
                    submitButton.textContent = `${count} bilet rezerv et`;
                    submitButton.className = 'bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-md font-medium hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all duration-200';
                } else {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Yer seçin';
                    submitButton.className = 'bg-gradient-to-r from-gray-400 to-gray-500 text-white px-8 py-3 rounded-md font-medium transition-all duration-200 disabled:cursor-not-allowed';
                }
            }

            // Add hover effects
            seatCards.forEach((card, index) => {
                card.addEventListener('mouseenter', function() {
                    if (!this.classList.contains('border-purple-500')) {
                        this.classList.add('border-blue-300', 'bg-blue-50');
                    }
                });

                card.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('border-purple-500')) {
                        this.classList.remove('border-blue-300', 'bg-blue-50');
                    }
                });
            });
        });
    </script>
</body>
</html>