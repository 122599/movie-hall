<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book {{ $movie->title }} • MovieHall</title>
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
        <div class="container mx-auto px-6 py-12 max-w-5xl">

            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-6xl font-black mb-4">
                    Book Tickets for <span class="text-white">{{ $movie->title }}</span>
                </h1>
                <p class="text-xl text-gray-300">Secure instant booking</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-10">

                <!-- Movie Details Card -->
                <div class="lg:col-span-1">
                    <div class="glass rounded-3xl overflow-hidden border border-gray-700 shadow-2xl">
                        <img src="{{ $movie->image }}" alt="{{ $movie->title }}" class="w-full h-96 object-cover">
                        <div class="p-8">
                            <h2 class="text-3xl font-bold mb-6">Movie Details</h2>
                            <div class="space-y-4 text-lg">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Title:</span>
                                    <span class="font-semibold">{{ $movie->title }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Description:</span>
                                    <span class="font-semibold">{{ $movie->description }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Show Time:</span>
                                    <span class="font-semibold">{{ $movie->show_time ? $movie->show_time->format('D, d M Y • h:i A') : 'Not set' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Ticket Price:</span>
                                    <span class="text-2xl font-bold text-green-400">KSh {{ number_format($movie->ticket_price) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Available Seats:</span>
                                    <span class="font-bold text-emerald-400">{{ $movie->available_seats }} left</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="lg:col-span-2">
                    <form method="POST" action="{{ route('book.store', $movie) }}" class="space-y-8">
                        @csrf

                        <!-- Number of Tickets -->
                        <div class="glass p-8 rounded-3xl border border-gray-700">
                            <label class="block text-xl font-semibold mb-4">
                                Number of Tickets
                            </label>
                            <select name="seats_booked" required
                                    class="w-full px-6 py-5 bg-gray-900/70 border border-gray-700 rounded-xl text-white text-lg focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition">
                                @for($i = 1; $i <= min(10, $movie->available_seats); $i++)
                                    <option value="{{ $i }}">{{ $i }} Ticket{{ $i > 1 ? 's' : '' }} — KSh {{ number_format($i * $movie->ticket_price) }}</option>
                                @endfor
                            </select>
                        </div>

                        <!-- M-Pesa Phone Number -->
                        <div class="glass p-8 rounded-3xl border border-gray-700">
                            <label class="block text-xl font-semibold mb-4 flex items-center gap-3">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fe/M-PESA_LOGO.svg/2560px-M-PESA_LOGO.svg.png" alt="M-Pesa" class="h-8">
                                M-Pesa Phone Number
                            </label>
                            <p class="text-gray-400 mb-4">Enter your M-Pesa registered phone number (any format accepted)</p>
                            <input type="text" name="phone_number" required placeholder="e.g. 0712 345 678 or +254712345678"
                                   class="w-full px-6 py-5 bg-gray-900/70 border border-gray-700 rounded-xl text-white text-lg placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition"
                                   value="{{ old('phone_number') }}">
                            @error('phone_number')
                                <p class="mt-3 text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Summary -->
                        <div class="glass p-8 rounded-3xl border border-gray-700">
                            <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                                <i class="fas fa-receipt"></i> Payment Summary
                            </h3>
                            <div class="flex justify-between text-2xl font-bold">
                                <span>Total Amount:</span>
                                <span class="text-green-400">KSh <span id="totalAmount">{{ number_format($movie->ticket_price) }}</span></span>
                            </div>
                            <div class="mt-6 flex gap-4">
                                <a href="{{ route('home') }}" class="flex-1 py-5 bg-gray-800 hover:bg-gray-700 text-center rounded-xl font-bold transition">
                                    Cancel
                                </a>
                                <button type="submit" class="flex-1 py-5 bg-gray-700 hover:bg-gray-600 transition font-bold text-lg rounded-xl flex items-center justify-center gap-3">
                                    <i class="fas fa-mobile-alt"></i>
                                    Proceed to Payment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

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
        // Update total amount dynamically
        document.querySelector('[name="seats_booked"]').addEventListener('change', function() {
            const tickets = this.value;
            const price = {{ $movie->ticket_price }};
            document.getElementById('totalAmount').textContent = new Intl.NumberFormat().format(tickets * price);
        });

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
