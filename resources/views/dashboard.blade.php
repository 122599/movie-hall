<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard • MovieHall</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); }
        .glass { background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(16px); }
    </style>
</head>
<body class="min-h-screen gradient-bg text-white">

    <!-- Fixed Sidebar -->
    <div class="fixed left-0 top-0 h-full w-64 bg-black/95 backdrop-blur-lg z-50 sidebar lg:translate-x-0">
        <div class="p-6 border-b border-gray-800">
            <h1 class="text-3xl font-bold text-white">
                MovieHall
            </h1>
        </div>
        <nav class="mt-8 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                <i class="fas fa-film"></i>
                <span class="font-medium">Now Showing</span>
            </a>
            <a href="{{ route('contacts') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                <i class="fas fa-phone"></i>
                <span class="font-medium">Contact Us</span>
            </a>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl bg-white/10 text-white transition">
                <i class="fas fa-tachometer-alt"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('bookings.index') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                <i class="fas fa-ticket-alt"></i>
                <span class="font-medium">My Tickets</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto px-6 pb-6">
                @csrf
                <button type="submit" class="flex items-center gap-4 w-full py-4 px-6 rounded-xl text-red-400 hover:bg-red-900/30 transition">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Mobile Menu Button -->
    <button id="menuBtn" class="fixed top-6 left-6 z-50 lg:hidden bg-black/80 backdrop-blur p-3 rounded-full">
        <i class="fas fa-bars text-2xl"></i>
    </button>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen">
        <div class="container mx-auto px-6 py-12 max-w-6xl">

            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-6xl font-black mb-4">
                    Welcome back, <span class="text-white">{{ auth()->user()->name }}</span>!
                </h1>
                <p class="text-xl text-gray-300">Ready for your next movie adventure?</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8 mb-12">

                <!-- Quick Actions -->
                <div class="glass rounded-3xl border border-gray-700 shadow-2xl p-8">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-bolt text-yellow-400"></i> Quick Actions
                    </h2>
                    <div class="space-y-4">
                        <a href="{{ route('home') }}" class="block bg-gray-700 hover:bg-gray-600 text-white font-bold py-4 rounded-xl text-center transition flex items-center justify-center gap-3">
                            <i class="fas fa-film"></i>
                            Browse Movies
                        </a>
                        <a href="{{ route('bookings.index') }}" class="block bg-gray-600 hover:bg-gray-500 text-white font-bold py-4 rounded-xl text-center transition flex items-center justify-center gap-3">
                            <i class="fas fa-ticket-alt"></i>
                            View My Bookings
                        </a>
                    </div>
                </div>

                <!-- Account Info -->
                <div class="glass rounded-3xl border border-gray-700 shadow-2xl p-8">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-user text-blue-400"></i> Account Info
                    </h2>
                    <div class="space-y-4 text-lg">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Name:</span>
                            <span class="font-semibold">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Email:</span>
                            <span class="font-semibold">{{ auth()->user()->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Member since:</span>
                            <span class="font-semibold">{{ auth()->user()->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="glass rounded-3xl border border-gray-700 shadow-2xl p-8">
                <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <i class="fas fa-history text-green-400"></i> Recent Bookings
                </h2>
                @php
                    $recentBookings = auth()->user()->bookings()->with('movie')->latest()->take(3)->get();
                @endphp

                @if($recentBookings->count() > 0)
                    <div class="space-y-6">
                        @foreach($recentBookings as $booking)
                            <div class="border border-gray-600 rounded-xl p-6">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold mb-2">{{ $booking->movie->title }}</h3>
                                        <p class="text-gray-300 mb-1">{{ $booking->seats_booked }} ticket(s) - KSh {{ number_format($booking->total_amount) }}</p>
                                        <p class="text-gray-400 text-sm">{{ $booking->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($booking->status === 'Paid') bg-green-500/20 text-green-400 border border-green-500/30
                                        @elseif($booking->status === 'Processing') bg-blue-500/20 text-blue-400 border border-blue-500/30
                                        @else bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                                        @endif">
                                        {{ $booking->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8 text-center">
                        <a href="{{ route('bookings.index') }}" class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl transition">
                            View all bookings →
                        </a>
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-ticket-alt text-6xl text-gray-500 mb-4"></i>
                        <p class="text-gray-400 text-lg mb-4">No recent bookings yet.</p>
                        <a href="{{ route('home') }}" class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl transition">
                            Browse Movies
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Overlay for Mobile -->
    <div id="overlay" class="fixed inset-0 bg-black/70 z-40 hidden lg:hidden"></div>

    <script>
        // Mobile menu toggle
        document.getElementById('menuBtn').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('hidden');
        });
        document.getElementById('overlay').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.remove('open');
            document.getElementById('overlay').classList.add('hidden');
        });
    </script>
</body>
</html>
