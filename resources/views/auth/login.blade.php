<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login • MovieHall</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%); }
    </style>
</head>
<body class="h-full gradient-bg flex items-center justify-center px-4 py-12">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-10">
            <h1 class="text-5xl font-black text-white">
                MovieHall
            </h1>
            <p class="text-gray-400 mt-3 text-lg">Welcome back! Log in to book your tickets</p>
        </div>

        <!-- Login Card -->
        <div class="bg-black/60 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-800 p-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email Address
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full px-5 py-4 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition"
                           placeholder="you@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full px-5 py-4 bg-gray-900/70 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-500/20 transition"
                           placeholder="••••••••">
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me + Forgot Password -->
                <div class="flex items-center justify-between mb-8">
                    <label class="flex items-center text-sm text-gray-300">
                        <input type="checkbox" name="remember" class="w-5 h-5 text-green-500 bg-gray-800 border-gray-700 rounded focus:ring-green-500">
                        <span class="ml-3">Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="text-sm text-green-400 hover:text-green-300 transition">
                        Forgot your password?
                    </a>
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full py-5 bg-gray-700 text-white font-bold text-lg rounded-xl  transition duration-300 flex items-center justify-center gap-3">
                    <i class="fas fa-sign-in-alt"></i>
                    Log in
                </button>
            </form>

            <!-- Divider -->
            <div class="my-8 flex items-center">
                <div class="flex-1 border-t border-gray-700"></div>
                <span class="px-4 text-gray-500 text-sm">or</span>
                <div class="flex-1 border-t border-gray-700"></div>
            </div>

            <!-- Register Link -->
            <div class="text-center">
                <p class="text-gray-400">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-green-400 font-medium hover:text-green-300 transition">
                        Sign up
                    </a>
                </p>
            </div>

        </div>

        <!-- Back to Home -->
        <div class="text-center mt-8">
            <a href="{{ url('/') }}" class="text-gray-400 hover:text-white transition text-sm">
                ← Back to Now Showing
            </a>
        </div>
    </div>

</body>
</html>
