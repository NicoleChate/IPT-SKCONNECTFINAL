<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SKConnect - SK Event Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span class="text-xl font-bold text-gray-800">SK<span class="text-blue-600">Connect</span></span>
            </div>
            <div class="space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2 text-gray-600 hover:text-blue-600 transition">Login</a>
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Register</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient pt-32 pb-20 px-6">
        <div class="container mx-auto text-center">
            <div class="animate-bounce mb-6">
                <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-white text-sm font-semibold">🇵🇭 SK Barangay Management System</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 leading-tight">
                Empowering SK Officials<br>
                <span class="text-yellow-300">& Youth Engagement</span>
            </h1>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Manage events, track attendance, handle inquiries, and streamline barangay activities — all in one platform.
            </p>
            <div class="space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-block px-8 py-3 bg-yellow-400 text-blue-900 font-semibold rounded-lg hover:bg-yellow-300 transform hover:scale-105 transition duration-200 shadow-lg">
                        Go to Dashboard →
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-yellow-400 text-blue-900 font-semibold rounded-lg hover:bg-yellow-300 transform hover:scale-105 transition duration-200 shadow-lg">
                        Get Started →
                    </a>
                    <a href="#features" class="inline-block px-8 py-3 bg-white/20 backdrop-blur-sm text-white font-semibold rounded-lg hover:bg-white/30 transition">
                        Learn More
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-6 bg-white">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">What SKConnect Offers</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Complete digital solution for SK event management and youth services</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-6 rounded-xl shadow-md card-hover transition">
                    <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Event Management</h3>
                    <p class="text-gray-600">Create and manage SK events, track registrations, and generate QR tickets for attendees.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl shadow-md card-hover transition">
                    <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Secure Registration</h3>
                    <p class="text-gray-600">Youth can easily register for events with QR code verification and email confirmations.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl shadow-md card-hover transition">
                    <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Inquiry System</h3>
                    <p class="text-gray-600">Youth can send inquiries to SK officials and receive timely responses via email.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-20 px-6 bg-gray-50">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">How It Works</h2>
                <p class="text-gray-600">Simple and efficient process for everyone</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">1</div>
                    <h3 class="text-xl font-bold mb-2">Register an Account</h3>
                    <p class="text-gray-600">Sign up as youth or SK official to access the platform.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">2</div>
                    <h3 class="text-xl font-bold mb-2">Explore Events</h3>
                    <p class="text-gray-600">Browse upcoming SK events and register with one click.</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">3</div>
                    <h3 class="text-xl font-bold mb-2">Get QR Ticket</h3>
                    <p class="text-gray-600">Receive QR code via email and present it on event day.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="hero-gradient py-16 px-6">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Get Started?</h2>
            <p class="text-xl text-blue-100 mb-8">Join SKConnect today and experience seamless event management.</p>
            @auth
                <a href="{{ url('/dashboard') }}" class="inline-block px-8 py-3 bg-yellow-400 text-blue-900 font-semibold rounded-lg hover:bg-yellow-300 transform hover:scale-105 transition duration-200 shadow-lg">
                    Go to Dashboard →
                </a>
            @else
                <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-yellow-400 text-blue-900 font-semibold rounded-lg hover:bg-yellow-300 transform hover:scale-105 transition duration-200 shadow-lg">
                    Create Free Account →
                </a>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8 px-6">
        <div class="container mx-auto text-center">
            <p>© {{ date('Y') }} SKConnect - Sangguniang Kabataan Management System. All rights reserved.</p>
            <p class="text-sm mt-2">Empowering Youth, Building Community 🇵🇭</p>
        </div>
    </footer>

</body>
</html>