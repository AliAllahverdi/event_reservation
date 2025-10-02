@extends('layouts.admin')

@section('title', 'Eventlər')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Eventlər</h2>
        <div class="flex space-x-3">
           {{-- <a href="{{ route('admin.events.trashed') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                <i class="fas fa-trash mr-2"></i>Silinənlər
            </a>--}}
            <a href="{{ route('admin.events.create') }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-200 shadow-lg">
                <i class="fas fa-plus mr-2"></i>Yeni Event
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Bütün Eventlər</h3>
                <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                {{ $events->total() }} event
            </span>
            </div>
        </div>

        @if($events->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Növ</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarix & Məkan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tutum</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Əməliyyatlar</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($events as $event)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $event->name }}</div>
                                    @if($event->description)
                                        <div class="text-sm text-gray-500 truncate max-w-xs">{{ Str::limit($event->description, 50) }}</div>
                                    @endif
                                    @if($event->price)
                                        <div class="text-sm font-medium text-green-600">{{ $event->price }} ₼</div>
                                    @else
                                        <div class="text-sm text-gray-400">Pulsuz</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($event->type->value === 'konsert') bg-purple-100 text-purple-800
                            @elseif($event->type->value === 'teatr') bg-pink-100 text-pink-800
                            @elseif($event->type->value === 'konferens') bg-blue-100 text-blue-800
                            @elseif($event->type->value === 'seminar') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $event->type->label() }}
                        </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    <div class="font-medium">{{ $event->event_date->format('d.m.Y') }}</div>
                                    <div class="text-gray-500">{{ $event->event_date->format('H:i') }}</div>
                                    <div class="text-xs text-gray-400 mt-1">{{ $event->venue }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $event->available_seats }}/{{ $event->max_capacity }}
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                            @php
                                                $percentage = $event->max_capacity > 0 ? (($event->max_capacity - $event->available_seats) / $event->max_capacity) * 100 : 0;
                                            @endphp
                                            <div class="h-2 rounded-full {{ $percentage > 80 ? 'bg-red-500' : ($percentage > 50 ? 'bg-yellow-500' : 'bg-green-500') }}"
                                                 style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $event->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($event->status) }}
                        </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium space-x-2">
                                <a href="{{ route('admin.events.show', $event) }}"
                                   class="text-blue-600 hover:text-blue-900 transition duration-150">
                                    <i class="fas fa-eye mr-1"></i>Bax
                                </a>
                                <a href="{{ route('admin.events.edit', $event) }}"
                                   class="text-yellow-600 hover:text-yellow-900 transition duration-150">
                                    <i class="fas fa-edit mr-1"></i>Redaktə
                                </a>
{{--                                <a href="{{ route('admin.reservations.create', ['event_id' => $event->id]) }}"--}}
{{--                                   class="text-green-600 hover:text-green-900 transition duration-150">--}}
{{--                                    <i class="fas fa-plus mr-1"></i>Rezervasiya--}}
{{--                                </a>--}}
                                @if($event->reservations()->where('status', 'confirmed')->count() === 0)
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-900 transition duration-150"
                                                onclick="return confirm('Bu eventi silmək istədiyinizə əminsiniz?')">
                                            <i class="fas fa-trash mr-1"></i>Sil
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $events->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-calendar-alt text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Hələ heç bir event yoxdur</h3>
                <p class="text-gray-500 mb-6">İlk eventinizi yaratmaq üçün aşağıdakı düyməni klikləyin</p>
                <a href="{{ route('admin.events.create') }}"
                   class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>İlk Eventi Yarat
                </a>
            </div>
        @endif
    </div>
@endsection