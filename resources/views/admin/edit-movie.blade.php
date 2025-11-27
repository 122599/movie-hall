<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie • MovieHall Admin</title>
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
                    <span class="text-transparent bg-clip-text bg-gray-700">Edit Movie</span>
                </h1>
                <p class="text-xl text-gray-300">Update movie information</p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-center font-medium max-w-2xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 p-4 bg-red-100 border border-red-300 text-red-800 rounded-xl max-w-2xl mx-auto">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Edit Movie Form -->
            <div class="glass rounded-3xl p-8 border border-gray-700">
                <form method="POST" action="{{ route('movies.update', $movie) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-film mr-2"></i>Movie Title *
                            </label>
                            <input type="text" name="title" value="{{ old('title', $movie->title) }}" required
                                   class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-image mr-2"></i>Poster Image URL *
                            </label>
                            <input type="url" name="image" value="{{ old('image', $movie->image) }}" required
                                   class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition"
                                   placeholder="https://example.com/movie-poster.jpg">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-dollar-sign mr-2"></i>Ticket Price (KSh) *
                            </label>
                            <input type="number" name="ticket_price" value="{{ old('ticket_price', $movie->ticket_price) }}" required min="0"
                                   class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-chair mr-2"></i>Total Seats *
                            </label>
                            <input type="number" name="total_seats" value="{{ old('total_seats', $movie->total_seats) }}" required min="0"
                                   class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-ticket-alt mr-2"></i>Available Seats *
                            </label>
                            <input type="number" name="available_seats" value="{{ old('available_seats', $movie->available_seats) }}" required min="0"
                                   class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-calendar-alt mr-2"></i>Show Time *
                            </label>
                            <input type="datetime-local" name="show_time" value="{{ old('show_time', $movie->show_time ? $movie->show_time->format('Y-m-d\TH:i') : '') }}" required
                                   class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $movie->is_active) ? 'checked' : '' }}
                               class="mr-3 w-5 h-5 text-green-600 bg-gray-900/70 border-gray-700 rounded focus:ring-green-500 focus:ring-2">
                        <label class="text-sm font-medium text-gray-300">
                            <i class="fas fa-eye mr-2"></i>Active (Show in "Now Showing")
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-align-left mr-2"></i>Movie Description *
                        </label>
                        <textarea name="description" required rows="4"
                                  class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition resize-none">{{ old('description', $movie->description) }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button type="submit" class="flex-1 bg-gray-700  transition font-bold py-4 rounded-2xl text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-save"></i>
                            Update Movie
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="flex-1 bg-gray-700  transition font-bold py-4 rounded-2xl text-center text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-arrow-left"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </form>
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