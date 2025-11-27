<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard • MovieHall</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); }
        .glass { background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(16px); }
        .stat-card { transition: all 0.4s ease; }
        .stat-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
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
        <div class="container mx-auto px-6 py-12 max-w-6xl">

            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-black mb-6">
                    <span class="text-transparent bg-clip-text bg-gray-700">Admin Dashboard</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300">Manage movies, bookings, and system settings</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div class="stat-card glass rounded-3xl p-8 border border-gray-700 text-center">
                    <div class="text-6xl mb-4 text-blue-400">
                        <i class="fas fa-film"></i>
                    </div>
                    <div class="text-3xl font-black text-white">{{ \App\Models\Movie::count() }}</div>
                    <div class="text-gray-400">Total Movies</div>
                </div>

                <div class="stat-card glass rounded-3xl p-8 border border-gray-700 text-center">
                    <div class="text-6xl mb-4 text-green-400">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="text-3xl font-black text-white">{{ \App\Models\User::count() }}</div>
                    <div class="text-gray-400">Total Users</div>
                </div>

                <div class="stat-card glass rounded-3xl p-8 border border-gray-700 text-center">
                    <div class="text-6xl mb-4 text-purple-400">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="text-3xl font-black text-white">{{ \App\Models\Booking::count() }}</div>
                    <div class="text-gray-400">Total Bookings</div>
                </div>

                <div class="stat-card glass rounded-3xl p-8 border border-gray-700 text-center">
                    <div class="text-6xl mb-4 text-yellow-400">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="text-3xl font-black text-white">KSh {{ number_format(\App\Models\Booking::where('status', 'Paid')->sum('total_amount')) }}</div>
                    <div class="text-gray-400">Revenue</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <div class="glass rounded-3xl p-8 border border-gray-700">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-plus-circle text-green-400"></i> Add Movie
                    </h3>
                    <a href="{{ route('admin.add-movie') }}" class="block bg-gray-700  transition font-bold py-4 rounded-2xl text-center text-lg flex items-center justify-center gap-3">
                        <i class="fas fa-plus"></i>
                        Add New Movie
                    </a>
                </div>

                <div class="glass rounded-3xl p-8 border border-gray-700">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-eye text-blue-400"></i> View Content
                    </h3>
                    <div class="space-y-4">
                        <a href="{{ route('home') }}" class="block bg-gray-600  transition font-bold py-3 rounded-2xl text-center text-sm flex items-center justify-center gap-3">
                            <i class="fas fa-film"></i>
                            View Movies
                        </a>
                        <a href="{{ route('bookings.index') }}" class="block bg-gray-700  transition font-bold py-3 rounded-2xl text-center text-sm flex items-center justify-center gap-3">
                            <i class="fas fa-list"></i>
                            View All Bookings
                        </a>
                    </div>
                </div>

                <div class="glass rounded-3xl p-8 border border-gray-700">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-cogs text-orange-400"></i> Manage Movies
                    </h3>
                    <a href="#manage-movies" onclick="document.getElementById('manage-movies-section').classList.toggle('hidden')" class="block bg-gray-700  transition font-bold py-4 rounded-2xl text-center text-lg flex items-center justify-center gap-3">
                        <i class="fas fa-edit"></i>
                        Edit/Delete Movies
                    </a>
                </div>
            </div>

                <div class="glass rounded-3xl p-8 border border-gray-700">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-chart-line text-blue-400"></i> Recent Activity
                    </h3>
                    <div class="space-y-4">
                        @php
                            $recentBookings = \App\Models\Booking::with('movie', 'user')->latest()->take(3)->get();
                        @endphp

                        @if($recentBookings->count() > 0)
                            @foreach($recentBookings as $booking)
                                <div class="border border-gray-700 rounded-xl p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <div class="font-semibold text-white">{{ $booking->movie->title }}</div>
                                            <div class="text-sm text-gray-400">by {{ $booking->user->name }}</div>
                                        </div>
                                        <span class="px-2 py-1 rounded text-xs font-medium
                                            @if($booking->status === 'Paid') bg-green-500/90 text-white
                                            @elseif($booking->status === 'Processing') bg-blue-500/90 text-white
                                            @else bg-yellow-500/90 text-white
                                            @endif">
                                            {{ $booking->status }}
                                        </span>
                                    </div>
                                    <div class="text-sm text-gray-400">{{ $booking->created_at->diffForHumans() }}</div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-gray-400 text-center py-4">No recent activity</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Add Movie Form -->
            <div id="add-movie-form" class="hidden glass rounded-3xl p-8 border border-gray-700 mb-12">
                <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <i class="fas fa-plus-circle text-green-400"></i> Add New Movie
                </h3>
                <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Title</label>
                        <input type="text" name="title" required class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Image URL</label>
                        <input type="url" name="image" required class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Ticket Price</label>
                        <input type="number" name="ticket_price" required min="0" class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Total Seats</label>
                        <input type="number" name="total_seats" required min="0" class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Available Seats</label>
                        <input type="number" name="available_seats" required min="0" class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Show Time</label>
                        <input type="datetime-local" name="show_time" required class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                        <textarea name="description" required class="w-full px-4 py-3 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition" rows="4"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full bg-gray-700  transition font-bold py-4 rounded-2xl text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-save"></i>
                            Add Movie
                        </button>
                    </div>
                </form>
            </div>

            <!-- Manage Movies Section -->
            <div id="manage-movies-section" class="hidden glass rounded-3xl p-8 border border-gray-700 mb-12">
                <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <i class="fas fa-edit text-orange-400"></i> Manage Existing Movies
                </h3>

                @php
                    $movies = \App\Models\Movie::orderBy('created_at', 'desc')->get();
                @endphp

                @if($movies->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($movies as $movie)
                            <div class="bg-gray-900/50 rounded-2xl p-6 border border-gray-700">
                                @if($movie->image)
                                    <img src="{{ $movie->image }}" alt="{{ $movie->title }}" class="w-full h-32 object-cover rounded-xl mb-4">
                                @endif
                                <h4 class="font-bold text-lg mb-2">{{ $movie->title }}</h4>
                                <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ $movie->description }}</p>
                                <div class="text-sm text-gray-300 mb-4">
                                    <div>Price: KSh {{ number_format($movie->ticket_price) }}</div>
                                    <div>Seats: {{ $movie->available_seats }}/{{ $movie->total_seats }}</div>
                                    <div>Show: {{ $movie->show_time ? $movie->show_time->format('M d, H:i') : 'Not set' }}</div>
                                </div>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('movies.update', $movie) }}" class="flex-1">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $movie->title }}">
                                        <input type="hidden" name="description" value="{{ $movie->description }}">
                                        <input type="hidden" name="image" value="{{ $movie->image }}">
                                        <input type="hidden" name="ticket_price" value="{{ $movie->ticket_price }}">
                                        <input type="hidden" name="total_seats" value="{{ $movie->total_seats }}">
                                        <input type="hidden" name="available_seats" value="{{ $movie->available_seats }}">
                                        <input type="hidden" name="show_time" value="{{ $movie->show_time }}">
                                        <input type="hidden" name="is_active" value="0">
                                        <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-2 rounded-xl text-sm font-medium transition">
                                            {{ $movie->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('movies.destroy', $movie) }}" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this movie?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-xl text-sm font-medium transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-film text-4xl mb-4"></i>
                        <p>No movies found. Add your first movie above!</p>
                    </div>
                @endif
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
