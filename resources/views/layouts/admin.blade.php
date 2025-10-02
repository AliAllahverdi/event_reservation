<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - Event Rezervasiya</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .sidebar-link:hover {
            background-color: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
        }

        .sidebar-link.active {
            background-color: rgba(59, 130, 246, 0.15);
            border-left: 4px solid #3b82f6;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-calendar-check text-blue-600"></i>
                Admin Panel
            </h1>
        </div>

        <nav class="mt-6">
{{--            <a href="/"--}}
{{--               class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">--}}
{{--                <i class="fas fa-home w-5"></i>--}}
{{--                <span class="ml-3">Ana Səhifə</span>--}}
{{--            </a>--}}

            <a href="{{ route('admin.events.index') }}"
               class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 transition {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt w-5"></i>
                <span class="ml-3">Eventlər</span>
            </a>

{{--            <a href="/"--}}
{{--               class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 transition {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">--}}
{{--                <i class="fas fa-ticket-alt w-5"></i>--}}
{{--                <span class="ml-3">Rezervasiyalar</span>--}}
{{--            </a>--}}

{{--            <a href="/"--}}
{{--               class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 transition {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}">--}}
{{--                <i class="fas fa-chair w-5"></i>--}}
{{--                <span class="ml-3">Yerlər</span>--}}
{{--            </a>--}}

            <div class="border-t my-4"></div>

            <a href="{{ route('home') }}"
               class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 transition">
                <i class="fas fa-globe w-5"></i>
                <span class="ml-3">Sayta Keç</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 transition w-full text-left">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3">Çıxış</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-600">{{ now()->format('d F Y, l') }}</p>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">Admin</p>
                        <p class="text-xs text-gray-600">admin@example.com</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                        A
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <p class="font-semibold">Xətalar:</p>
                    </div>
                    <ul class="list-disc list-inside ml-6">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>