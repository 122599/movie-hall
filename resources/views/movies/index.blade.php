<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Now Showing • MovieHall</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); }
        .glass { background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(16px); }
        .movie-card { transition: all 0.4s ease; }
        .movie-card:hover { transform: translateY(-12px) scale(1.03); box-shadow: 0 25px 50px rgba(0,0,0,0.6); }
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
            <a href="{{ route('home') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl bg-white/10 text-white transition">
                <i class="fas fa-film"></i>
                <span class="font-medium">Now Showing</span>
            </a>
            <a href="{{ route('contacts') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                <i class="fas fa-phone"></i>
                <span class="font-medium">Contact Us</span>
            </a>
            @auth
                <a href="{{ route('bookings.index') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                    <i class="fas fa-ticket-alt"></i>
                    <span class="font-medium">My Tickets</span>
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                        <i class="fas fa-cog"></i>
                        <span class="font-medium">Admin Panel</span>
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-auto px-6 pb-6">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 w-full py-4 px-6 rounded-xl text-red-400 hover:bg-red-900/30 transition">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl text-gray-400 hover:bg-white/10 hover:text-white transition">
                    <i class="fas fa-sign-in-alt"></i>
                    <span class="font-medium">Login</span>
                </a>
            @endauth
        </nav>
    </div>

    <!-- Mobile Menu Button -->
    <button id="menuBtn" class="fixed top-6 left-6 z-50 lg:hidden bg-black/80 backdrop-blur p-3 rounded-full">
        <i class="fas fa-bars text-2xl"></i>
    </button>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen">
        <div class="container mx-auto px-6 py-12 max-w-7xl">

            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-black mb-6">
                    <span class="text-transparent bg-clip-text bg-red-500">Now Showing</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto">Book your favorite movies instantly</p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-center font-medium max-w-2xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search Bar -->
            <div class="mb-12 max-w-2xl mx-auto">
                <div class="relative">
                    <input type="text" id="movieSearch" placeholder="Search movies by title, genre, or description..."
                           class="w-full px-6 py-4 pr-12 text-lg border-2 border-gray-600 rounded-2xl bg-gray-800/50 backdrop-blur-sm text-white placeholder-gray-400 focus:outline-none focus:border-green-400 focus:bg-gray-700/50 transition-all duration-300">
                    <i class="fas fa-search absolute right-4 top-5 text-gray-400 text-xl"></i>
                </div>
                <p class="text-center text-gray-400 text-sm mt-2">Find your favorite movies instantly</p>
            </div>

            @if($movies->count() === 0)
                <div class="text-center py-20">
                    <div class="glass rounded-3xl p-12 max-w-2xl mx-auto border border-gray-700">
                        <i class="fas fa-film text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-3xl font-bold mb-4">No Movies Showing</h2>
                        <p class="text-xl text-gray-300 mb-8">Check back soon for new releases!</p>
                    </div>
                </div>
            @else
                <!-- Movies Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($movies as $movie)
                        <div class="movie-card glass rounded-3xl overflow-hidden border border-gray-700 shadow-2xl group">
                            <div class="relative overflow-hidden">
                                @if($movie->image)
                                    <img src="{{ $movie->image }}"
                                         alt="{{ $movie->title }}"
                                         class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="bg-gray-800 border-2 border-dashed border-gray-600 w-full h-80 flex items-center justify-center">
                                        <i class="fas fa-image text-4xl text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>

                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-2 line-clamp-2 group-hover:text-green-400 transition-colors">{{ $movie->title }}</h3>
                                <p class="text-sm text-gray-300 mb-4 line-clamp-3">
                                    {{ $movie->description }}
                                </p>

                                <div class="flex items-center text-sm text-gray-400 mb-4">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    {{ $movie->show_time ? $movie->show_time->format('D, d M Y • h:i A') : 'Show time not set' }}
                                </div>

                                <div class="flex items-center justify-between mb-6">
                                    <div class="text-2xl font-black text-green-400">
                                        KSh {{ number_format($movie->ticket_price) }}
                                    </div>
                                    <div class="text-sm text-gray-400">
                                        <i class="fas fa-chair mr-1"></i>{{ $movie->available_seats }} seats left
                                    </div>
                                </div>

                                @auth
                                    @if(!$movie->hasPassed())
                                        <a href="{{ route('book.create', $movie) }}"
                                           class="block text-center bg-gray-700  transition font-bold py-4 rounded-2xl text-lg flex items-center justify-center gap-3">
                                            <i class="fas fa-ticket-alt"></i>
                                            Book Now
                                        </a>
                                    @else
                                        <button disabled class="w-full bg-gray-600 text-white font-bold py-4 rounded-2xl cursor-not-allowed opacity-50 flex items-center justify-center gap-3">
                                            <i class="fas fa-clock"></i>
                                            Show Ended
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="block text-center bg-gray-600  transition font-bold py-4 rounded-2xl text-lg flex items-center justify-center gap-3">
                                        <i class="fas fa-ticket-alt"></i>
                                        Book
                                    </a>
                                @endauth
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

        // Movie search functionality
        document.getElementById('movieSearch').addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const movieCards = document.querySelectorAll('.movie-card');

            movieCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('p').textContent.toLowerCase();

                const matches = title.includes(query) || description.includes(query);
                card.style.display = matches || query === '' ? 'block' : 'none';
            });
        });
    </script>
</body>
</html>
