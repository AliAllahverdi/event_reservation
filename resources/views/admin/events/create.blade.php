@extends('layouts.admin')

@section('title', 'Yeni Event')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.events.index') }}"
                   class="text-gray-500 hover:text-gray-700 transition duration-150">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Yeni Event Yaradın</h2>
                    <p class="text-gray-600 mt-1">Event məlumatlarını doldurub yeni event yaradın</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-8">
            @csrf

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Əsas Məlumatlar</h3>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Adı <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('name') border-red-300 @enderror"
                               placeholder="Məsələn: Klassik Musiqi Konserti"
                               required>
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Təsvir</label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('description') border-red-300 @enderror"
                                  placeholder="Event haqqında qısa təsvir yazın...">{{ old('description') }}</textarea>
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
                                <option value="">Növ seçin</option>
                                @foreach($eventTypes as $key => $value)
                                    <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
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
                            <input type="number"
                                   name="max_capacity"
                                   value="{{ old('max_capacity') }}"
                                   min="1"
                                   max="10000"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('max_capacity') border-red-300 @enderror"
                                   placeholder="50"
                                   required>
                            @error('max_capacity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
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
                               value="{{ old('event_date') }}"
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
                               value="{{ old('venue') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('venue') border-red-300 @enderror"
                               placeholder="Məsələn: Filarmoniya, Milli Teatr"
                               required>
                        @error('venue')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Qiymət (₼)</label>
                        <input type="number"
                               name="price"
                               value="{{ old('price') }}"
                               step="0.01"
                               min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-150 @error('price') border-red-300 @enderror"
                               placeholder="25.00">
                        <p class="mt-1 text-sm text-gray-500">Boş buraxsanız pulsuz hesab olunacaq</p>
                        @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-6">
                <a href="{{ route('admin.events.index') }}"
                   class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition duration-200">
                    <i class="fas fa-times mr-2"></i>Ləğv Et
                </a>
                <button type="submit"
                        class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-200 shadow-lg">
                    <i class="fas fa-save mr-2"></i>Eventi Yarat
                </button>
            </div>
        </form>
    </div>
@endsection