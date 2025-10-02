@extends('layouts.admin')

@section('title', 'Event Redaktə Et')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.events.show', $event) }}"
                   class="text-gray-500 hover:text-gray-700 transition duration-150">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Event Redaktə Et</h2>
                    <p class="text-gray-600 mt-1">{{ $event->name }} - məlumatları yeniləyin</p>
                </div>
            </div>
        </div>

        @if($event->reservations()->where('status', 'confirmed')->count() > 0)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-400 mr-3"></i>
                    <div>
                        <h4 class="text-sm font-medium text-yellow-800">Diqqət!</h4>
                        <p class="text-sm text-yellow-700 mt-1">
                            Bu eventə aktiv rezervasiyalar olduğu üçün maksimum tutumu dəyişdirə bilməzsiniz.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.events.update', $event) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-yellow-50 to-orange-50 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Əsas Məlumatlar</h3>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Adı <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $event->name) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('name') border-red-300 @enderror"
                               required>
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Təsvir</label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('description') border-red-300 @enderror">{{ old('description', $event->description) }}</textarea>
                        @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Event Növü <span class="text-red-500">*</span>
                            </label>
                            <select name="type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('type') border-red-300 @enderror"
                                    required>
                                @foreach($eventTypes as $key => $value)
                                    <option value="{{ $key }}" {{ old('type', $event->type->value) == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Maksimum Tutum <span class="text-red-500">*</span>
                            </label>
                            @if($event->reservations()->where('status', 'confirmed')->count() > 0)
                                <!-- Disabled input göstərmək üçün -->
                                <input type="number"
                                       value="{{ $event->max_capacity }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                                       disabled>
                                <!-- Hidden input form göndərmək üçün -->
                                <input type="hidden" name="max_capacity" value="{{ $event->max_capacity }}">
                                <p class="mt-1 text-sm text-gray-500">Aktiv rezervasiyalar olduğu üçün dəyişdirilə bilməz</p>
                            @else
                                <input type="number"
                                       name="max_capacity"
                                       value="{{ old('max_capacity', $event->max_capacity) }}"
                                       min="1"
                                       max="10000"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('max_capacity') border-red-300 @enderror"
                                       required>
                                @error('max_capacity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Tarix və Məkan</h3>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Tarixi və Saatı <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local"
                               name="event_date"
                               value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('event_date') border-red-300 @enderror"
                               required>
                        @error('event_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Məkan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="venue"
                               value="{{ old('venue', $event->venue) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('venue') border-red-300 @enderror"
                               required>
                        @error('venue')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Qiymət (₼)</label>
                        <input type="number"
                               name="price"
                               value="{{ old('price', $event->price) }}"
                               step="0.01"
                               min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('price') border-red-300 @enderror">
                        @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-6">
                <a href="{{ route('admin.events.show', $event) }}"
                   class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition duration-200">
                    <i class="fas fa-times mr-2"></i>Ləğv Et
                </a>
                <button type="submit"
                        class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 transition duration-200 shadow-lg">
                    <i class="fas fa-save mr-2"></i>Dəyişiklikləri Yadda Saxla
                </button>
            </div>
        </form>
    </div>
@endsection