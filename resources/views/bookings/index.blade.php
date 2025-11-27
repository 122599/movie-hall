<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets • MovieHall</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); }
        .glass { background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(16px); }
        .ticket-card { transition: all 0.4s ease; }
        .ticket-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .sidebar { transition: all 0.3s ease; }
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="min-h-screen gradient-bg text-white">

    <!-- Fixed Sidebar -->
    <div class="fixed left-0 top-0 h-full w-64 bg-black/95 backdrop-blur-lg z-50 sidebar lg:translate-x-0">
        <div class="p-6 border-b border-gray-800">
            <h1 class="text-3xl font-bold bg-gray-700 bg-clip-text text-transparent">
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
            <a href="{{ route('bookings.index') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl bg-white/10 text-white transition">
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
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-black mb-6">
                    <span class="text-transparent bg-clip-text bg-gray-700">My Tickets</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300">View and manage your movie ticket bookings</p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-center font-medium max-w-2xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif

            @if($bookings->count() === 0)
                <div class="text-center py-20">
                    <div class="glass rounded-3xl p-12 max-w-2xl mx-auto border border-gray-700">
                        <i class="fas fa-ticket-alt text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-3xl font-bold mb-4">No Tickets Yet</h2>
                        <p class="text-xl text-gray-300 mb-8">You haven't booked any tickets yet. Start your movie adventure!</p>
                        <a href="{{ route('home') }}" class="inline-block bg-gray-700  transition font-bold py-4 px-8 rounded-2xl text-lg">
                            Browse Movies
                        </a>
                    </div>
                </div>
            @else
                <!-- Tickets Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($bookings as $booking)
                        <div class="ticket-card glass rounded-3xl overflow-hidden border border-gray-700 shadow-2xl group">
                            <div class="relative overflow-hidden">
                                @if($booking->movie->image)
                                    <img src="{{ $booking->movie->image }}"
                                         alt="{{ $booking->movie->title }}"
                                         class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="bg-gray-800 border-2 border-dashed border-gray-600 w-full h-48 flex items-center justify-center">
                                        <i class="fas fa-image text-3xl text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="absolute top-4 right-4">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($booking->status === 'Paid') bg-green-500/90 text-white
                                        @elseif($booking->status === 'Processing') bg-blue-500/90 text-white
                                        @else bg-red-500/90 text-white
                                        @endif">
                                        {{ $booking->status }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-2 line-clamp-2 group-hover:text-blue-400 transition-colors">{{ $booking->movie->title }}</h3>
                                <p class="text-sm text-gray-300 mb-4 line-clamp-2">
                                    {{ $booking->movie->description }}
                                </p>

                                <div class="space-y-3 mb-6">
                                    <div class="flex items-center text-sm text-gray-400">
                                        <i class="fas fa-calendar-alt mr-2"></i>
                                        {{ $booking->movie->show_time ? $booking->movie->show_time->format('D, d M Y • h:i A') : 'Show time not set' }}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-400">
                                        <i class="fas fa-chair mr-2"></i>
                                        {{ $booking->seats_booked }} ticket{{ $booking->seats_booked > 1 ? 's' : '' }}
                                    </div>
                                    <div class="flex items-center text-sm text-gray-400">
                                        <i class="fas fa-mobile-alt mr-2"></i>
                                        {{ $booking->phone_number }}
                                    </div>
                                    @if($booking->mpesa_receipt_number)
                                        <div class="flex items-center text-sm text-green-400">
                                            <i class="fas fa-receipt mr-2"></i>
                                            Receipt: {{ $booking->mpesa_receipt_number }}
                                        </div>
                                    @endif
                                </div>

                                <div class="text-center mb-4">
                                    <div class="text-2xl font-black text-green-400">
                                        KSh {{ number_format($booking->total_amount) }}
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="block text-center bg-gray-600  transition font-bold py-3 rounded-2xl text-sm flex items-center justify-center gap-3">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>

                                    @if($booking->status === 'Paid')
                                        <button class="w-full bg-green-600 text-white font-bold py-3 rounded-2xl cursor-not-allowed opacity-50 flex items-center justify-center gap-3">
                                            <i class="fas fa-check-circle"></i>
                                            Confirmed
                                        </button>
                                    @elseif($booking->status === 'Processing')
                                        <span class="text-center block text-blue-400 font-medium py-3 flex items-center justify-center gap-3">
                                            <i class="fas fa-clock"></i>
                                            Processing Payment...
                                        </span>
                                    @elseif($booking->status === 'Failed')
                                        <a href="{{ route('book.create', $booking->movie) }}"
                                           class="block text-center bg-gray-700  transition font-bold py-3 rounded-2xl text-sm flex items-center justify-center gap-3">
                                            <i class="fas fa-redo"></i>
                                            Retry Payment
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Footer -->
            <div class="text-center mt-20 text-gray-500">
                <p>&copy; {{ date('Y') }} MovieHall. All rights reserved.</p>
                <p class="text-sm mt-2">Book your favorite movies with ease!</p>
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
