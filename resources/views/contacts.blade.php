<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us • MovieHall</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            <a href="{{ route('contacts') }}" class="flex items-center gap-4 py-4 px-6 rounded-xl bg-white/10 text-white transition">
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
        <div class="container mx-auto px-6 py-12 max-w-6xl">

            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-black mb-6">
                    Contact Us
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto">Get in touch with us for any questions or support</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">

                <!-- Contact Information -->
                <div class="space-y-8">
                    <div class="glass rounded-3xl border border-gray-700 shadow-2xl p-8">
                        <h2 class="text-3xl font-bold mb-6 flex items-center gap-3">
                            <i class="fas fa-info-circle text-blue-400"></i> Get In Touch
                        </h2>
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="bg-gray-700 p-3 rounded-xl">
                                    <i class="fas fa-map-marker-alt text-xl text-gray-300"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold mb-2">Location</h3>
                                    <p class="text-gray-300">123 Movie Street<br>Nairobi, Kenya</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="bg-gray-700 p-3 rounded-xl">
                                    <i class="fas fa-phone text-xl text-gray-300"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold mb-2">Phone</h3>
                                    <p class="text-gray-300">
                                        <a href="https://wa.me/254115428371" target="_blank" class="hover:text-green-400 transition flex items-center gap-2">
                                            0115428371
                                            <i class="fab fa-whatsapp text-green-400"></i>
                                        </a>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="bg-gray-700 p-3 rounded-xl">
                                    <i class="fas fa-envelope text-xl text-gray-300"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold mb-2">Email</h3>
                                    <p class="text-gray-300">muthomi everton</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="bg-gray-700 p-3 rounded-xl">
                                    <i class="fas fa-clock text-xl text-gray-300"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold mb-2">Business Hours</h3>
                                    <p class="text-gray-300">Mon - Sun: 9:00 AM - 11:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="glass rounded-3xl border border-gray-700 shadow-2xl p-8">
                        <h2 class="text-3xl font-bold mb-6 flex items-center gap-3">
                            <i class="fas fa-share-alt text-green-400"></i> Follow Us
                        </h2>
                        <div class="flex gap-4">
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 p-4 rounded-xl transition">
                                <i class="fab fa-facebook-f text-xl"></i>
                            </a>
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 p-4 rounded-xl transition">
                                <i class="fab fa-twitter text-xl"></i>
                            </a>
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 p-4 rounded-xl transition">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                            <a href="#" class="bg-gray-700 hover:bg-gray-600 p-4 rounded-xl transition">
                                <i class="fab fa-youtube text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="glass rounded-3xl border border-gray-700 shadow-2xl p-8">
                    <h2 class="text-3xl font-bold mb-6 flex items-center gap-3">
                        <i class="fas fa-envelope text-purple-400"></i> Send Message
                    </h2>
                    <form class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-user mr-2"></i>Full Name
                            </label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-5 py-4 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gray-500 focus:ring-4 focus:ring-gray-500/20 transition">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-envelope mr-2"></i>Email Address
                            </label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-5 py-4 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gray-500 focus:ring-4 focus:ring-gray-500/20 transition">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-tag mr-2"></i>Subject
                            </label>
                            <input type="text" id="subject" name="subject" required
                                   class="w-full px-5 py-4 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gray-500 focus:ring-4 focus:ring-gray-500/20 transition">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-comment mr-2"></i>Message
                            </label>
                            <textarea id="message" name="message" rows="5" required
                                      class="w-full px-5 py-4 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gray-500 focus:ring-4 focus:ring-gray-500/20 transition resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full py-5 bg-gray-700 text-white font-bold text-lg rounded-xl hover:bg-gray-600 transition duration-300 flex items-center justify-center gap-3">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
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