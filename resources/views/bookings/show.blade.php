<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details • MovieHall</title>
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
        <div class="container mx-auto px-6 py-12 max-w-4xl">

            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-6xl font-black mb-4">
                    <span class="text-transparent bg-clip-text bg-gray-700">Booking Details</span>
                </h1>
                <p class="text-xl text-gray-300">Complete information about your movie ticket booking</p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-center font-medium max-w-2xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid lg:grid-cols-3 gap-8">

                <!-- Movie Poster & Info -->
                <div class="lg:col-span-1">
                    <div class="glass rounded-3xl overflow-hidden border border-gray-700 shadow-2xl">
                        @if($booking->movie->image)
                            <img src="{{ $booking->movie->image }}" alt="{{ $booking->movie->title }}" class="w-full h-80 object-cover">
                        @else
                            <div class="bg-gray-800 border-2 border-dashed border-gray-600 w-full h-80 flex items-center justify-center">
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                            </div>
                        @endif
                        <div class="p-6">
                            <h2 class="text-2xl font-bold mb-4">{{ $booking->movie->title }}</h2>
                            <p class="text-gray-300 mb-4">{{ $booking->movie->description }}</p>
                            <div class="space-y-2 text-sm">
                                <div class="flex items-center text-gray-400">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    {{ $booking->movie->show_time ? $booking->movie->show_time->format('D, d M Y • h:i A') : 'Show time not set' }}
                                </div>
                                <div class="flex items-center text-gray-400">
                                    <i class="fas fa-chair mr-2"></i>
                                    {{ $booking->movie->available_seats }} seats available
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Details -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Status Card -->
                    <div class="glass p-8 rounded-3xl border border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold">Booking Status</h3>
                            <span class="px-4 py-2 rounded-full text-sm font-medium
                                @if($booking->status === 'Paid') bg-green-500/90 text-white
                                @elseif($booking->status === 'Processing') bg-blue-500/90 text-white
                                @elseif($booking->status === 'Pending') bg-yellow-500/90 text-white
                                @else bg-red-500/90 text-white
                                @endif">
                                {{ $booking->status }}
                            </span>
                        </div>

                        @if($booking->status === 'Processing')
                            <div class="bg-blue-500/20 border border-blue-500/30 p-6 rounded-2xl">
                                <div class="flex items-center mb-4">
                                    <i class="fas fa-clock text-blue-400 text-2xl mr-3"></i>
                                    <h4 class="text-xl font-semibold text-blue-400">Payment Processing</h4>
                                </div>
                                <p class="text-blue-300 mb-2">A payment request has been sent to: <strong>{{ $booking->phone_number }}</strong></p>
                                <p class="text-blue-300">Please check your phone and enter your M-Pesa PIN to complete the payment.</p>
                            </div>
                        @elseif($booking->status === 'Paid')
                            <div class="bg-green-500/20 border border-green-500/30 p-6 rounded-2xl">
                                <div class="flex items-center mb-4">
                                    <i class="fas fa-check-circle text-green-400 text-2xl mr-3"></i>
                                    <h4 class="text-xl font-semibold text-green-400">Payment Successful!</h4>
                                </div>
                                <p class="text-green-300">Your booking has been confirmed. You will receive your tickets shortly.</p>
                            </div>
                        @elseif($booking->status === 'Failed')
                            <div class="bg-red-500/20 border border-red-500/30 p-6 rounded-2xl">
                                <div class="flex items-center mb-4">
                                    <i class="fas fa-times-circle text-red-400 text-2xl mr-3"></i>
                                    <h4 class="text-xl font-semibold text-red-400">Payment Failed</h4>
                                </div>
                                <p class="text-red-300 mb-4">The payment was not successful. Please try booking again.</p>
                                <a href="{{ route('book.create', $booking->movie) }}" class="inline-block bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-bold transition">
                                    Try Again
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Booking Information -->
                    <div class="glass p-8 rounded-3xl border border-gray-700">
                        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                            <i class="fas fa-receipt"></i> Booking Information
                        </h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Booking ID</label>
                                    <p class="text-lg font-semibold">#{{ $booking->id }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Number of Tickets</label>
                                    <p class="text-lg font-semibold">{{ $booking->seats_booked }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Total Amount</label>
                                    <p class="text-2xl font-black text-green-400">KSh {{ number_format($booking->total_amount) }}</p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Phone Number</label>
                                    <p class="text-lg font-semibold">{{ $booking->phone_number }}</p>
                                </div>
                                @if($booking->mpesa_receipt_number)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400">M-Pesa Receipt</label>
                                        <p class="text-lg font-semibold text-green-400">{{ $booking->mpesa_receipt_number }}</p>
                                    </div>
                                @endif
                                <div>
                                    <label class="block text-sm font-medium text-gray-400">Booking Date</label>
                                    <p class="text-lg font-semibold">{{ $booking->created_at->format('D, d M Y • h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('bookings.index') }}" class="flex-1 bg-gray-600  transition font-bold py-4 rounded-2xl text-center text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-list"></i>
                            View All Bookings
                        </a>
                        <a href="{{ route('home') }}" class="flex-1 bg-gray-700  transition font-bold py-4 rounded-2xl text-center text-lg flex items-center justify-center gap-3">
                            <i class="fas fa-film"></i>
                            Back to Movies
                        </a>
                    </div>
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
