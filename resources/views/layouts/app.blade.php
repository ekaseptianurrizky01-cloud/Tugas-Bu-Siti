<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tiles GTart System')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100;14..32,200;14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FullCalendar -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #fae8ff 100%);
            min-height: 100vh;
        }
        
        /* Navigation Premium */
        .nav-premium {
            position: relative;
            transition: all 0.2s ease;
            border-radius: 12px;
        }
        
        .nav-premium::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0%;
            height: 2px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .nav-premium:hover::after {
            width: 80%;
        }
        
        .nav-premium.active {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(124, 58, 237, 0.1));
            color: #2563eb;
        }
        
        .nav-premium.active::after {
            width: 80%;
        }
        
        /* Button Premium */
        .btn-premium {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-premium:hover::before {
            left: 100%;
        }
        
        .btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
        }
        
        /* Card Premium */
        .card-premium {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(226, 232, 240, 0.6);
        }
        
        .card-premium:hover {
            box-shadow: 0 25px 35px -12px rgba(0, 0, 0, 0.15);
            transform: translateY(-4px);
            border-color: rgba(139, 92, 246, 0.3);
        }
        
        /* Gradient Text */
        .gradient-text-premium {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 50%, #db2777 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Scroll Progress */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
            z-index: 10000;
            transition: width 0.1s ease;
        }
        
        /* Back to Top */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 25px;
            color: white;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        /* Badges */
        .badge-premium {
            padding: 5px 14px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        
        .badge-success-premium {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
        }
        
        .badge-warning-premium {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
        }
        
        .badge-danger-premium {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
        }
        
        .badge-info-premium {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
        }
        
        /* Input Premium */
        .input-premium {
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 16px;
            transition: all 0.2s ease;
            background: #ffffff;
            width: 100%;
        }
        
        .input-premium:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.4s ease-out forwards;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border-radius: 10px;
        }
    </style>
</head>
<body class="antialiased">
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress"></div>
    
    <!-- Top Navigation -->
    <nav class="bg-white/90 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group cursor-pointer">
                    <div class="w-9 h-9 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center shadow-md group-hover:scale-105 transition">
                        <i class="fas fa-microphone-alt text-white text-sm"></i>
                    </div>
                    <div>
                        <span class="font-bold text-xl gradient-text-premium">Tiles GTart</span>
                        <p class="text-[10px] text-gray-400 -mt-1">Premium Event Services</p>
                    </div>
                </a>
                
                <!-- Navigation Menu -->
                <div class="hidden lg:flex items-center gap-1">
                    @auth
                        @if(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-chart-line mr-2"></i>Dashboard
                            </a>
                            <a href="{{ route('admin.bookings') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.bookings') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-shopping-cart mr-2"></i>Bookings
                            </a>
                            <a href="{{ route('admin.payments') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.payments') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-credit-card mr-2"></i>Payments
                            </a>
                            <a href="{{ route('admin.cancel-requests') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.cancel-requests') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-times-circle mr-2"></i>Cancel Requests
                                @php
                                    $pendingCancels = \App\Models\Booking::where('cancel_requested', true)
                                        ->where('status', '!=', 'cancelled')
                                        ->count();
                                @endphp
                                @if($pendingCancels > 0)
                                    <span class="ml-1 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $pendingCancels }}</span>
                                @endif
                            </a>
                            <a href="{{ route('admin.services.index') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.services.*') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-boxes mr-2"></i>Services
                            </a>
                            <a href="{{ route('admin.users') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.users') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-users mr-2"></i>Users
                            </a>
                            <a href="{{ route('admin.schedules') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.schedules') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-calendar mr-2"></i>Schedules
                            </a>
                        @else
                            <a href="{{ route('booking.index') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('booking.index') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-calendar-alt mr-2"></i>Booking
                            </a>
                            <a href="{{ route('mc.calendar') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('mc.calendar') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-calendar-week mr-2"></i>Schedule
                            </a>
                            <a href="{{ route('booking.my-bookings') }}" class="nav-premium px-4 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('booking.my-bookings') ? 'active' : 'text-gray-600 hover:text-gray-900' }}">
                                <i class="fas fa-shopping-bag mr-2"></i>My Orders
                            </a>
                        @endif
                    @endauth
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center gap-3">
                    @auth
                        <div class="relative">
                            <button onclick="toggleUserMenu()" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-gray-100 transition cursor-pointer">
                                <div class="w-9 h-9 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-sm font-semibold shadow-md">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200" id="userMenuIcon"></i>
                            </button>
                            
                            <div id="userDropdown" class="absolute right-0 w-56 bg-white rounded-xl shadow-xl border border-gray-100 mt-2 z-50 overflow-hidden hidden">
                                <div class="p-2">
                                    <div class="px-3 py-3 border-b border-gray-100">
                                        <p class="text-xs text-gray-500">Signed in as</p>
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-3 text-sm text-red-600 hover:bg-red-50 rounded-lg transition font-medium">
                                            <i class="fas fa-sign-out-alt text-lg"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">Login</a>
                        <a href="{{ route('register') }}" class="btn-premium text-white px-5 py-2.5 rounded-xl text-sm font-medium">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="py-10 px-6">
        <div class="max-w-7xl mx-auto">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 px-5 py-3 rounded-xl mb-6 fade-in-up shadow-sm">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-emerald-500"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-5 py-3 rounded-xl mb-6 fade-in-up shadow-sm">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-microphone-alt text-white text-xs"></i>
                        </div>
                        <span class="font-bold text-lg gradient-text-premium">Tiles GTart</span>
                    </div>
                    <p class="text-sm text-gray-400">Professional event services for your special moments.</p>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-3">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Contact</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-3">Services</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-microphone text-blue-500 w-5"></i> MC Professional</li>
                        <li><i class="fas fa-gift text-green-500 w-5"></i> Parcel Eksklusif</li>
                        <li><i class="fas fa-box text-purple-500 w-5"></i> Bucket Custom</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-3">Contact & Social Media</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-phone mr-2 text-green-500"></i> <a href="https://wa.me/6283159961715" class="hover:text-green-400">+62 831-5996-1715</a></li>
                        <li><i class="fas fa-envelope mr-2 text-blue-500"></i> cs@mcbooking.com</li>
                        <li><i class="fab fa-instagram mr-2 text-pink-500"></i> <a href="https://www.instagram.com/officialtiamc" target="_blank" class="hover:text-pink-400">@officialtiamc</a></li>
                        <li><i class="fab fa-instagram mr-2 text-pink-500"></i> <a href="https://www.instagram.com/goodtalentart" target="_blank" class="hover:text-pink-400">@goodtalentart</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 text-center text-sm text-gray-500">
                <p>&copy; 2025 Tiles GTart System. All rights reserved. | Follow us on <a href="https://www.instagram.com/officialtiamc" target="_blank" class="text-pink-400 hover:underline">Instagram</a></p>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/custom.js') }}"></script>
    
    <script>
        // Initialize AOS
        AOS.init({ duration: 800, once: true, offset: 50 });
        
        // Scroll Progress
        window.addEventListener('scroll', function() {
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            const progressBar = document.querySelector('.scroll-progress');
            if (progressBar) {
                progressBar.style.width = scrolled + '%';
            }
        });
        
        // Back to Top
        const backToTop = document.getElementById('backToTop');
        if (backToTop) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTop.classList.add('show');
                } else {
                    backToTop.classList.remove('show');
                }
            });
            backToTop.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
        
        // Toggle User Menu
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            const icon = document.getElementById('userMenuIcon');
            if (dropdown) {
                if (dropdown.classList.contains('hidden')) {
                    dropdown.classList.remove('hidden');
                    if (icon) icon.style.transform = 'rotate(180deg)';
                } else {
                    dropdown.classList.add('hidden');
                    if (icon) icon.style.transform = 'rotate(0deg)';
                }
            }
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown && !dropdown.classList.contains('hidden')) {
                const button = event.target.closest('button');
                if (!button || !button.onclick || button.onclick.toString().indexOf('toggleUserMenu') === -1) {
                    dropdown.classList.add('hidden');
                    const icon = document.getElementById('userMenuIcon');
                    if (icon) icon.style.transform = 'rotate(0deg)';
                }
            }
        });
        
        console.log('✨ Tiles GTart System Premium - Loaded!');
    </script>
    
    @stack('scripts')
</body>
</html>