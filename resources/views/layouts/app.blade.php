<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body class="font-sans antialiased bg-gray-100">

<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
        <div class="flex items-center justify-center h-16 bg-gray-800">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl">M</div>
                <span class="text-white text-2xl font-bold">MovieHall</span>
            </div>
        </div>

        <nav class="mt-8">
            <a href="{{ route('home') }}" class="flex items-center px-6 py-4 text-white hover:bg-gray-700 transition {{ request()->routeIs('home') ? 'bg-gray-700 border-l-4 border-green-500' : '' }}">
                Now Showing
            </a>

            @auth
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-4 text-white hover:bg-gray-700 transition {{ request()->routeIs('dashboard') ? 'bg-gray-700 border-l-4 border-green-500' : '' }}">
                    My Tickets
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-4 text-white hover:bg-gray-700 transition {{ request()->is('admin*') ? 'bg-gray-700 border-l-4 border-green-500' : '' }}">
                        Admin Panel
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="mt-8">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-6 py-4 text-white hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center px-6 py-4 text-white hover:bg-gray-700 transition">
                    Login
                </a>
            @endauth
        </nav>
    </div>

    <!-- Mobile menu button -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button onclick="toggleSidebar()" class="text-gray-700 focus:outline-none text-2xl font-bold">
            ☰
        </button>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
            <div class="container mx-auto px-6 py-8">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-6">
    <div class="container mx-auto px-6 text-center">
        <p>&copy; {{ date('Y') }} MovieHall. All rights reserved.</p>
        <p class="mt-2 text-sm text-gray-400">Book your favorite movies with ease!</p>
    </div>
</footer>

<script>
function toggleSidebar() {
 document.getElementById('sidebar').classList.toggle('-translate-x-full');
}
</script>

@vite(['resources/js/app.jsx'])
</body>
</html>
