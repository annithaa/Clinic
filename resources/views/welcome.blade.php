<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Smart Clinic') }} - Modern Healthcare Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|poppins:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-white to-teal-50 min-h-screen">
    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-20 bg-white/70 backdrop-blur-md border-b border-gray-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-teal-400 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                        <i class="bi bi-heart-pulse-fill text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent font-poppins">Smart Clinic</span>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition-all">Log in</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 hover:from-blue-600 hover:to-teal-500 px-5 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 font-semibold">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-16">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center space-x-2 bg-blue-100/80 backdrop-blur-sm text-blue-700 px-4 py-2 rounded-full text-sm font-medium">
                        <i class="bi bi-shield-check text-blue-500"></i>
                        <span>Trusted Healthcare Platform</span>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold font-poppins leading-tight">
                        <span class="text-gray-900">Modern</span>
                        <br>
                        <span class="bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent">Clinic Management</span>
                    </h1>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Streamline your clinic operations with our comprehensive appointment scheduling, patient records management, and reporting system.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3.5 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-teal-500 transition-all duration-200">
                                Go to Dashboard <i class="bi bi-arrow-right ml-2"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3.5 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-teal-500 transition-all duration-200">
                                Get Started Free <i class="bi bi-arrow-right ml-2"></i>
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3.5 bg-white text-gray-700 font-semibold rounded-xl shadow-md hover:shadow-lg hover:bg-gray-50 border border-gray-200 transition-all duration-200">
                                Sign In <i class="bi bi-box-arrow-in-right ml-2"></i>
                            </a>
                        @endauth
                    </div>
                    <div class="flex items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle-fill text-green-500"></i>
                            <span>Secure & HIPAA Compliant</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle-fill text-green-500"></i>
                            <span>99.9% Uptime</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle-fill text-green-500"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-teal-500/10 rounded-3xl"></div>
                    <img src="https://placehold.co/600x500/2563EB/FFFFFF?text=Smart+Clinic+Management&font=poppins" alt="Healthcare Dashboard" class="rounded-3xl shadow-2xl border border-gray-200/50 w-full">
                    <!-- Floating Cards -->
                    <div class="absolute -top-4 -left-4 bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-4 border border-gray-100 animate-float">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-check-circle-fill text-green-500 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Appointments</p>
                                <p class="text-lg font-bold text-gray-900">1,234</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-4 border border-gray-100 animate-float animation-delay-2000">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-people-fill text-blue-500 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Patients</p>
                                <p class="text-lg font-bold text-gray-900">5,678</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-white/50 backdrop-blur-sm py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold font-poppins text-gray-900 mb-4">Everything You Need</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">Complete clinic management solution designed for modern healthcare providers.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-blue-200 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <i class="bi bi-calendar-check text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 font-poppins">Appointment Management</h3>
                        <p class="text-gray-600">Smart scheduling with real-time availability checks, automated reminders, and calendar integration.</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-teal-200 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-teal-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <i class="bi bi-people text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 font-poppins">Patient Records</h3>
                        <p class="text-gray-600">Secure digital records with complete medical history, prescriptions, and treatment notes.</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-purple-200 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <i class="bi bi-graph-up-arrow text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 font-poppins">Analytics & Reports</h3>
                        <p class="text-gray-600">Comprehensive reports and analytics to track performance, patient flow, and clinic operations.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-blue-400 bg-clip-text text-transparent font-poppins">500+</div>
                        <div class="text-gray-600 mt-2">Clinics</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold bg-gradient-to-r from-teal-500 to-teal-400 bg-clip-text text-transparent font-poppins">50K+</div>
                        <div class="text-gray-600 mt-2">Patients</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold bg-gradient-to-r from-purple-500 to-purple-400 bg-clip-text text-transparent font-poppins">100K+</div>
                        <div class="text-gray-600 mt-2">Appointments</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold bg-gradient-to-r from-amber-500 to-amber-400 bg-clip-text text-transparent font-poppins">99%</div>
                        <div class="text-gray-600 mt-2">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white/60 backdrop-blur-sm border-t border-gray-200/50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} Smart Clinic Management System. All rights reserved.
            </div>
        </footer>
    </main>

    <style>
        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -30px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.9); }
            75% { transform: translate(30px, 10px) scale(1.05); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>
</body>
</html>
