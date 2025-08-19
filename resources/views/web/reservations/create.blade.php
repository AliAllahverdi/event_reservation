@extends('layouts.web')

@section('title', 'Yeni Rezervasiya')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.reservations.index') }}"
                   class="text-gray-500 hover:text-gray-700 transition duration-150">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Yeni Rezervasiya</h2>
                    <p class="text-gray-600 mt-1">Müştəri məlumatlarını doldurub rezervasiya yaradın</p>
                </div>
            </div>
        </div>

        <div x-data="reservationForm()" class="space-y-8">
            <form action="{{ route('admin.reservations.store') }}" method="POST" @submit="loading = true">
                @csrf

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">Event və Oturacaq Seçimi</h3>
                    </div>

                    <div class="p-6 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Event <span class="text-red-500">*</span>
                            </label>
                            <select name="event_id"
                                    id="event_id"
                                    @change="eventChanged()"
                                    x-model="selectedEvent"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('event_id') border-red-300 @enderror"
                                    required>
                                <option value="">Event seçin</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}"
                                            data-max-capacity="{{ $event->max_capacity }}"
                                            data-available-seats="{{ $event->available_seats }}"
                                            data-event-date="{{ $event->event_date->format('d.m.Y H:i') }}"
                                            data-venue="{{ $event->venue }}"
                                            data-price="{{ $event->price }}"
                                            {{ old('event_id', $selectedEvent?->id) == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }} - {{ $event->event_date->format('d.m.Y H:i') }}
                                        ({{ $event->available_seats }}/{{ $event->max_capacity }} mövcud)
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-show="selectedEvent" x-transition class="bg-blue-50 rounded-lg p-4">
                            <h4 class="font-medium text-blue-800 mb-2">Seçilən Event Məlumatları</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <span class="text-blue-600 font-medium">Tarix:</span>
                                    <div x-text="eventDetails.date"></div>
                                </div>
                                <div>
                                    <span class="text-blue-600 font-medium">Məkan:</span>
                                    <div x-text="eventDetails.venue"></div>
                                </div>
                                <div>
                                    <span class="text-blue-600 font-medium">Qiymət:</span>
                                    <div x-text="eventDetails.price"></div>
                                </div>
                                <div>
                                    <span class="text-blue-600 font-medium">Mövcud Yer:</span>
                                    <div x-text="eventDetails.availableSeats + '/' + eventDetails.maxCapacity"></div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Oturacaq <span class="text-red-500">*</span>
                            </label>
                            <select name="seat_id"
                                    id="seat_id"
                                    x-model="selectedSeat"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('seat_id') border-red-300 @enderror"
                                    required>
                                <option value="">Əvvəl event seçin</option>
                            </select>
                            <div x-show="loadingSeats" class="mt-2 flex items-center text-sm text-gray-500">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Oturacaqlar yüklənir...
                            </div>
                            @error('seat_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">Müştəri Məlumatları</h3>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Ad <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="first_name"
                                       value="{{ old('first_name') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('first_name') border-red-300 @enderror"
                                       placeholder="Müştərinin adı"
                                       required>
                                @error('first_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Soyad <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="last_name"
                                       value="{{ old('last_name') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('last_name') border-red-300 @enderror"
                                       placeholder="Müştərinin soyadı"
                                       required>
                                @error('last_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Telefon Nömrəsi <span class="text-red-500">*</span>
                            </label>
                            <input type="tel"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('phone') border-red-300 @enderror"
                                   placeholder="+994501234567"
                                   required>
                            <p class="mt-1 text-sm text-gray-500">Format: +994501234567</p>
                            @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Şəxsiyyət Sənədi Nömrəsi <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="id_number"
                                   value="{{ old('id_number') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('id_number') border-red-300 @enderror"
                                   placeholder="AZE123456"
                                   required>
                            <p class="mt-1 text-sm text-gray-500">Format: AZE123456 və ya 1234567AA</p>
                            @error('id_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-6">
                    <a href="{{ route('admin.reservations.index') }}"
                       class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition duration-200">
                        <i class="fas fa-times mr-2"></i>Ləğv Et
                    </a>
                    <button type="submit"
                            :disabled="loading"
                            class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition duration-200 shadow-lg">
                    <span x-show="!loading">
                        <i class="fas fa-save mr-2"></i>Rezervasiyanı Təsdiqlə
                    </span>
                        <span x-show="loading">
                        <i class="fas fa-spinner fa-spin mr-2"></i>Yüklənir...
                    </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function reservationForm() {
            return {
                selectedEvent: '{{ old('event_id', $selectedEvent?->id ?? '') }}',
                selectedSeat: '{{ old('seat_id', '') }}',
                loadingSeats: false,
                loading: false,
                eventDetails: {
                    date: '',
                    venue: '',
                    price: '',
                    maxCapacity: '',
                    availableSeats: ''
                },

                init() {
                    if (this.selectedEvent) {
                        this.eventChanged();
                    }
                },

                async eventChanged() {
                    if (!this.selectedEvent) {
                        document.getElementById('seat_id').innerHTML = '<option value="">Əvvəl event seçin</option>';
                        return;
                    }

                    const selectedOption = document.querySelector(`#event_id option[value="${this.selectedEvent}"]`);
                    if (selectedOption) {
                        this.eventDetails = {
                            date: selectedOption.dataset.eventDate || '',
                            venue: selectedOption.dataset.venue || '',
                            price: selectedOption.dataset.price ? selectedOption.dataset.price + ' ₼' : 'Pulsuz',
                            maxCapacity: selectedOption.dataset.maxCapacity || '',
                            availableSeats: selectedOption.dataset.availableSeats || ''
                        };
                    }

                    this.loadingSeats = true;
                    const seatSelect = document.getElementById('seat_id');
                    seatSelect.innerHTML = '<option value="">Yüklənir...</option>';

                    try {
                        const response = await fetch(`{{ route('admin.api.available-seats') }}?event_id=${this.selectedEvent}`);
                        const data = await response.json();

                        seatSelect.innerHTML = '<option value="">Oturacaq seçin</option>';

                        if (data.seats && data.seats.length > 0) {
                            data.seats.forEach(seat => {
                                const option = document.createElement('option');
                                option.value = seat.id;
                                option.textContent = `${seat.display_name} (${seat.seat_type})`;
                                seatSelect.appendChild(option);
                            });
                        } else {
                            seatSelect.innerHTML = '<option value="">Bu event üçün mövcud oturacaq yoxdur</option>';
                        }
                    } catch (error) {
                        seatSelect.innerHTML = '<option value="">Xəta baş verdi</option>';
                        console.error('Oturacaqlar yüklənərkən xəta:', error);
                    } finally {
                        this.loadingSeats = false;
                    }
                }
            }
        }
    </script>
@endsection