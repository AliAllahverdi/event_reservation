<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Xeyriyyə İşləri - Event Rezervasiya</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        .charity-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .hero-pattern {
            background-image:
                    radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .charity-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .charity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .event-card {
            transition: transform 0.2s ease;
        }

        .event-card:hover {
            transform: translateY(-3px);
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
<!-- Header -->
<header class="bg-white shadow-sm">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <h1 class="text-xl font-bold text-gray-900">Xeyriyyə İşləri</h1>
            </div>
            <div class="flex items-center space-x-4">
                @if(session('admin_logged_in'))
                    <a href="{{ route('admin.events.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                        Admin Panel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                        Admin Login
                    </a>
                @endif
            </div>
        </div>
    </nav>
</header>

<!-- Hero Section -->
<section class="charity-gradient hero-pattern text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4 text-black">Xeyriyyə İşlərinə Dəstək Ol</h1>
        <p class="text-xl mb-8 text-black">Xeyriyyə tədbirlərində iştirak edərək yaxşı işlərə töhfə ver</p>
    </div>
</section>

<!-- Main Content -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Charity Events Section -->
    <section class="mb-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Xeyriyyə Tədbirləri</h2>

        @if($charityEvents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($charityEvents as $event)
                    <div class="charity-card bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                        {{ $event->type->label() }}
                                    </span>
                                <span class="text-sm text-gray-500">
                                        {{ $event->event_date->format('d.m.Y') }}
                                    </span>
                            </div>

                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $event->name }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ $event->description }}</p>

                            <div class="flex items-center justify-between mb-4">
                                <div class="text-sm text-gray-500">
                                    <span class="font-medium">Məkan:</span> {{ $event->venue }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    <span class="font-medium">Qiymət:</span> ₼{{ $event->price }}
                                </div>
                            </div>

                            <div class="flex items-center justify-between mb-6">
                                <div class="text-sm">
                                    <span class="text-green-600 font-medium">{{ $event->available_seats }}</span>
                                    <span class="text-gray-500">/ {{ $event->max_capacity }} yer var</span>
                                </div>
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    @php
                                        $percentage = $event->max_capacity > 0 ? (($event->max_capacity - $event->available_seats) / $event->max_capacity) * 100 : 0;
                                    @endphp
                                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>

                            <a href="{{ route('event.details', $event->id) }}"
                               class="w-full bg-purple-600 text-white text-center py-3 rounded-md hover:bg-purple-700 transition-colors duration-200 block">
                                Rezervasiya Et
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 text-6xl mb-4">🎭</div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Hal-hazırda aktiv xeyriyyə tədbirləri yoxdur</h3>
                <p class="text-gray-500">Yeni tədbir əlavə ediləndə burada görəcəksiniz</p>
            </div>
        @endif
    </section>

    <!-- All Events Section -->
    @if($allEvents->count() > 0)
        <section>
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Digər Tədbirlər</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($allEvents->where('type', '!=', App\Enums\EventType::XEYRIYYE) as $event)
                    <div class="event-card bg-white rounded-lg shadow-md p-4">
                        <div class="flex items-center justify-between mb-2">
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded">
                                    {{ $event->type->label() }}
                                </span>
                            <span class="text-xs text-gray-500">
                                    {{ $event->event_date->format('d.m') }}
                                </span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2 text-sm">{{ $event->name }}</h3>
                        <p class="text-xs text-gray-600 mb-3">{{ $event->venue }}</p>
                        <a href="{{ route('event.details', $event->id) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Ətraflı →
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</main>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-8 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p>&copy; 2025 Xeyriyyə İşləri. Bütün hüquqlar qorunur.</p>
    </div>
</footer>
</body>
</html>