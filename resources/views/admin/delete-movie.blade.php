<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Movie • MovieHall Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); }
        .glass { background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(16px); }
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
            <a href="{{ route('bookings.index') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                <i class="fas fa-ticket-alt"></i>
                <span class="font-medium">All Bookings</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl bg-white/10 text-white transition">
                <i class="fas fa-cog"></i>
                <span class="font-medium">Admin Panel</span>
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
        <div class="container mx-auto px-6 py-12 max-w-4xl">

            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-6xl font-black mb-4">
                    <span class="text-transparent bg-clip-text bg-red-500">Delete Movie</span>
                </h1>
                <p class="text-xl text-gray-300">Confirm movie deletion</p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-center font-medium max-w-2xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Movie Details -->
            <div class="glass rounded-3xl p-8 border border-gray-700 mb-8">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold mb-4">{{ $movie->title }}</h2>
                    @if($movie->image)
                        <img src="{{ $movie->image }}" alt="{{ $movie->title }}" class="w-48 h-72 object-cover rounded-xl mx-auto mb-6 shadow-2xl">
                    @endif
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Ticket Price:</span>
                            <span class="font-semibold text-green-400">KSh {{ number_format($movie->ticket_price) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Total Seats:</span>
                            <span class="font-semibold">{{ $movie->total_seats }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Available Seats:</span>
                            <span class="font-semibold">{{ $movie->available_seats }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Show Time:</span>
                            <span class="font-semibold">{{ $movie->show_time ? $movie->show_time->format('D, d M Y • h:i A') : 'Not set' }}</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Description:</h3>
                        <p class="text-gray-300 text-sm leading-relaxed">{{ $movie->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation -->
            <div class="glass rounded-3xl p-8 border border-red-700 bg-red-900/20">
                <div class="text-center">
                    <div class="text-6xl text-red-400 mb-4">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-red-400 mb-4">Are you sure you want to delete this movie?</h3>
                    <p class="text-gray-300 mb-8">This action cannot be undone. All associated bookings will be affected.</p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <form method="POST" action="{{ route('movies.destroy', $movie) }}" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 transition font-bold py-4 rounded-2xl text-lg flex items-center justify-center gap-3">
                                <i class="fas fa-trash"></i>
                                Yes, Delete Movie
                            </button>
                        </form>
                        <a href="{{ route('admin.dashboard') }}" class="flex-1 bg-gray-700 hover:bg-gray-600 transition font-bold py-4 rounded-2xl text-center text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-arrow-left"></i>
                            Cancel
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-20 text-gray-500">
                <p>&copy; {{ date('Y') }} MovieHall. All rights reserved.</p>
                <p class="text-sm mt-2">Admin Panel</p>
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