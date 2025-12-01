<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SIM Perpustakaan - Sistem Informasi Manajemen Perpustakaan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            (function () {
                try {
                    const storedTheme = localStorage.getItem('theme');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    const theme = storedTheme ?? (prefersDark ? 'dark' : 'light');
                    if (theme === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                } catch (e) {
                    /* ignore */
                }
            })();
        </script>
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            /* Hide all robot assistants */
            #hero-bot, .assistant-wrap, #assistant-bot, .assistant-bubble { display: none !important; }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }
            
            @keyframes slideInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            
            @keyframes slideInRight {
                from {
                    opacity: 0;
                    transform: translateX(30px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            
            @keyframes scaleIn {
                from {
                    opacity: 0;
                    transform: scale(0.9);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
            
            @keyframes float {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-10px);
                }
            }
            
            .animate-fadeInUp {
                animation: fadeInUp 0.8s ease-out;
            }
            
            .animate-fadeIn {
                animation: fadeIn 0.8s ease-out;
            }
            
            .animate-slideInLeft {
                animation: slideInLeft 0.8s ease-out;
            }
            
            .animate-slideInRight {
                animation: slideInRight 0.8s ease-out;
            }
            
            .animate-scaleIn {
                animation: scaleIn 0.6s ease-out;
            }
            
            .animate-float {
                animation: float 3s ease-in-out infinite;
            }
            
            .animate-delay-100 {
                animation-delay: 0.1s;
            }
            
            .animate-delay-200 {
                animation-delay: 0.2s;
            }
            
            .animate-delay-300 {
                animation-delay: 0.3s;
            }
            
            .animate-delay-400 {
                animation-delay: 0.4s;
            }
            
            .animate-delay-500 {
                animation-delay: 0.5s;
            }
            
            .animate-delay-600 {
                animation-delay: 0.6s;
            }
            
            [class*="animate-"] {
                animation-fill-mode: both;
            }
            
            /* Animasi vertikal untuk kolom cover buku */
            @keyframes coversDown {
                0% {
                    transform: translateY(0);
                }
                100% {
                    transform: translateY(-50%);
                }
            }
            
            @keyframes coversUp {
                0% {
                    transform: translateY(-50%);
                }
                100% {
                    transform: translateY(0);
                }
            }
            
            .animate-covers-down {
                animation: coversDown 25s linear infinite;
            }
            
            .animate-covers-up {
                animation: coversUp 25s linear infinite;
            }
            
            /* Hide scrollbar untuk kolom cover */
            .covers-column {
                overflow: hidden;
                -ms-overflow-style: none;
                scrollbar-width: none;
                display: flex;
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .covers-column::-webkit-scrollbar {
                display: none;
            }

            /* Dark mode overrides */
            .dark body {
                background-color: #0f172a;
                color: #e5e7eb;
            }
            .dark .bg-white {
                background-color: #1f2937 !important;
                color: #e5e7eb;
            }
            .dark .text-gray-900 {
                color: #f3f4f6 !important;
            }
            .dark .text-gray-700,
            .dark .text-gray-600,
            .dark .text-gray-500 {
                color: #e5e7eb !important;
            }
            .dark .text-gray-400 {
                color: #cbd5e1 !important;
            }
            .dark .bg-gray-50 {
                background-color: #0f172a !important;
            }
            .dark .bg-gradient-to-br {
                filter: brightness(0.95);
            }
            .dark .border-gray-100 {
                border-color: #374151 !important;
            }
            .dark .feature-card {
                background: linear-gradient(135deg, rgba(17,24,39,0.9), rgba(30,41,59,0.9));
                border-color: #374151;
            }
            .dark .stat-card {
                background-color: #111827;
                border-color: #1f2937;
            }
            .dark .btn-secondary {
                background-color: #374151;
                color: #e5e7eb;
                border-color: #4b5563;
            }
            .dark .btn-secondary:hover {
                background-color: #4b5563;
            }
            .dark .shadow-lg,
            .dark .shadow-md {
                box-shadow: 0 10px 25px rgba(0,0,0,0.55) !important;
            }
        </style>
    </head>
    <body class="bg-gray-50 dark:bg-gray-900 dark:text-gray-100 overflow-x-hidden transition-colors duration-300">
        <!-- Navbar -->
        <nav class="bg-white dark:bg-gray-900 dark:border-b dark:border-gray-700 shadow-sm fixed w-full top-0 z-50 animate-fadeIn transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center animate-slideInLeft">
                        <svg class="h-8 w-8 text-primary-600 animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="ml-2 text-xl font-bold text-gray-900 dark:text-gray-100">SIM Perpustakaan</span>
                    </div>
                    
                    <div class="flex items-center gap-3 animate-slideInRight">
                        <button id="themeToggle" type="button" aria-label="Toggle theme"
                                class="p-2 rounded-full border border-gray-200 bg-white text-gray-600 shadow-sm hover:scale-105 transition dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100">
                            <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z" />
                            </svg>
                            <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-200 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                            </svg>
                        </button>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100">
                                    Login
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="pt-16 bg-gradient-to-br from-primary-600 to-purple-600 relative overflow-hidden">
            <!-- Cute Robot that looks at cursor -->
            <style>
                .bot-shadow { filter: drop-shadow(0 10px 20px rgba(0,0,0,.15)); }
                .bot-float { animation: float 4s ease-in-out infinite; }
            </style>
            <div class="hidden md:block pointer-events-none absolute right-8 lg:right-16 top-24 bot-shadow z-10">
                <svg id="hero-bot" width="160" height="160" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg" class="bot-float">
                    <!-- Body -->
                    <rect x="30" y="70" rx="18" ry="18" width="100" height="70" fill="#ffffff" stroke="#7C3AED" stroke-width="6" />
                    <!-- Antenna -->
                    <line x1="80" y1="30" x2="80" y2="50" stroke="#7C3AED" stroke-width="6" stroke-linecap="round" />
                    <circle cx="80" cy="24" r="8" fill="#ffffff" stroke="#7C3AED" stroke-width="6" />
                    <!-- Head base (for rotation) -->
                    <g id="bot-head" transform="translate(80,60)">
                        <!-- face plate -->
                        <rect x="-28" y="-24" width="56" height="48" rx="12" fill="#ffffff" stroke="#7C3AED" stroke-width="6" />
                        <!-- eyes -->
                        <circle cx="-10" cy="0" r="6" fill="#7C3AED" />
                        <circle cx="10" cy="0" r="6" fill="#7C3AED" />
                        <!-- mouth -->
                        <rect x="-12" y="12" width="24" height="6" rx="3" fill="#7C3AED" />
                    </g>
                    <!-- Arms -->
                    <circle cx="28" cy="102" r="10" fill="#ffffff" stroke="#7C3AED" stroke-width="6" />
                    <circle cx="132" cy="102" r="10" fill="#ffffff" stroke="#7C3AED" stroke-width="6" />
                </svg>
            </div>
            
            <!-- Animated Book Covers Background -->
            @if(!empty($covers) && count($covers) > 0)
            <div class="absolute inset-0 w-full h-full flex justify-around items-center pointer-events-none opacity-[0.12] z-0">
                <!-- Kolom 1 - Bergerak ke bawah -->
                <div class="animate-covers-down covers-column">
                    @foreach($covers as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach($covers as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach($covers as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                </div>
                
                <!-- Kolom 2 - Bergerak ke atas -->
                <div class="animate-covers-up covers-column">
                    @foreach(array_reverse($covers) as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach(array_reverse($covers) as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach(array_reverse($covers) as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                </div>
                
                <!-- Kolom 3 - Bergerak ke bawah -->
                <div class="animate-covers-down covers-column">
                    @php $shifted = array_slice($covers, 3); @endphp
                    @foreach($shifted as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach($shifted as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach($shifted as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                </div>
                
                <!-- Kolom 4 - Bergerak ke atas -->
                <div class="animate-covers-up covers-column hidden lg:flex">
                    @php $shifted2 = array_slice($covers, 5); @endphp
                    @foreach(array_reverse($shifted2) as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach(array_reverse($shifted2) as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach(array_reverse($shifted2) as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                </div>
                
                <!-- Kolom 5 - Bergerak ke bawah -->
                <div class="animate-covers-down covers-column hidden xl:flex">
                    @php $shifted3 = array_slice($covers, 7); @endphp
                    @foreach($shifted3 as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach($shifted3 as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                    @foreach($shifted3 as $cover)
                        <img src="{{ asset('storage/covers/' . $cover) }}" 
                             class="w-32 h-44 object-cover rounded-xl shadow-2xl" 
                             alt="Book Cover"
                             onerror="this.style.display='none'">
                    @endforeach
                </div>
            </div>
            @endif
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 relative z-10">
                <div class="text-center relative z-10">
                    <h1 class="text-4xl font-bold text-white sm:text-5xl md:text-6xl animate-fadeInUp">
                        Selamat Datang di
                        <span class="block mt-2">Sistem Informasi Manajemen Perpustakaan</span>
                    </h1>
                    <p class="mt-6 max-w-2xl mx-auto text-lg sm:text-xl text-white/90 animate-fadeIn animate-delay-200">
                        Kelola perpustakaan Anda dengan mudah, efisien, dan modern. Sistem terintegrasi untuk manajemen buku, peminjaman, dan pelaporan.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-fadeIn animate-delay-300">
                                Buka Dashboard
                                <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-fadeIn animate-delay-300">
                                Mulai Sekarang
                                <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a href="#fitur" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-base font-medium rounded-md text-white hover:bg-white/10 transition-all duration-300 transform hover:scale-105 animate-fadeIn animate-delay-400">
                                Pelajari Lebih Lanjut
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            
            <!-- Wave Divider -->
            <div class="relative">
                <svg class="w-full h-12 text-gray-50" preserveAspectRatio="none" viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 0v46.29c47.79 22.2 103.59 32.17 158 28 70.36-5.37 136.33-33.31 206.8-37.5 73.84-4.36 147.54 16.88 218.2 35.26 69.27 18 138.3 24.88 209.4 13.08 36.15-6 69.85-17.84 104.45-29.34C989.49 25 1113-14.29 1200 52.47V0z" fill="currentColor"></path>
                </svg>
            </div>
        </div>

        <!-- Floating Interactive Robot Assistant -->
        <style>
            .assistant-wrap { filter: drop-shadow(0 12px 22px rgba(0,0,0,.18)); }
            .assistant-breathe { animation: assistantBreathe 5s ease-in-out infinite; }
            .assistant-bubble { animation: assistantFloat 4s ease-in-out infinite; }
            @keyframes assistantBreathe { 0%,100%{ transform: translateY(0) scale(1);} 50%{ transform: translateY(-3px) scale(1.01);} }
            @keyframes assistantFloat { 0%,100%{ transform: translateY(0);} 50%{ transform: translateY(-6px);} }
            @keyframes assistantWave { 0%{ transform: rotate(0deg);} 25%{ transform: rotate(-18deg);} 50%{ transform: rotate(10deg);} 75%{ transform: rotate(-12deg);} 100%{ transform: rotate(0);} }
            .assistant-arm-wave { animation: assistantWave 1.2s ease-in-out 1; }
            .svg-origin { transform-box: fill-box; transform-origin: center; }
            .svg-origin-left { transform-box: fill-box; transform-origin: 20% 20%; }
            .svg-origin-right { transform-box: fill-box; transform-origin: 80% 20%; }
        </style>
        <div class="hidden sm:block fixed right-4 bottom-4 z-50 pointer-events-none select-none">
            <div class="assistant-wrap relative w-40 md:w-48 pointer-events-auto">
                <!-- Speech bubble -->
                <div class="assistant-bubble absolute -top-12 right-2 md:right-4 bg-white/95 text-primary-700 px-3 py-2 rounded-xl border border-purple-400 shadow-md text-xs md:text-sm">
                    Halo! Aku asisten perpustakaanmu 🤖📚
                </div>
                <!-- Robot SVG -->
                <svg id="assistant-bot" class="assistant-breathe" width="100%" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <!-- Body base -->
                    <g id="assistant-body" class="svg-origin">
                        <rect x="50" y="90" width="100" height="70" rx="18" fill="#ffffff" stroke="#7C3AED" stroke-width="6"/>
                        <!-- Antenna -->
                        <line x1="100" y1="40" x2="100" y2="64" stroke="#7C3AED" stroke-width="6" stroke-linecap="round"/>
                        <circle cx="100" cy="34" r="9" fill="#ffffff" stroke="#7C3AED" stroke-width="6"/>
                        <!-- Head (rotates) -->
                        <g id="assistant-head" transform="translate(100,80)" class="svg-origin">
                            <rect x="-30" y="-22" width="60" height="44" rx="12" fill="#ffffff" stroke="#7C3AED" stroke-width="6"/>
                            <!-- Eyes group will move slightly -->
                            <g id="assistant-eyes" class="svg-origin">
                                <circle id="eye-l" cx="-12" cy="0" r="6" fill="#7C3AED" class="svg-origin"/>
                                <circle id="eye-r" cx="12" cy="0" r="6" fill="#7C3AED" class="svg-origin"/>
                            </g>
                            <!-- Mouth -->
                            <rect x="-14" y="10" width="28" height="6" rx="3" fill="#7C3AED"/>
                        </g>
                        <!-- Arms -->
                        <g id="assistant-arm-left" class="svg-origin-left">
                            <circle cx="52" cy="118" r="10" fill="#ffffff" stroke="#7C3AED" stroke-width="6"/>
                        </g>
                        <g id="assistant-arm-right" class="svg-origin-right">
                            <circle cx="148" cy="118" r="10" fill="#ffffff" stroke="#7C3AED" stroke-width="6"/>
                        </g>
                    </g>
                </svg>
            </div>
        </div>

        <script>
        (function(){
            const bot = document.getElementById('assistant-bot');
            if(!bot) return;
            const head = bot.getElementById('assistant-head');
            const eyes = bot.getElementById('assistant-eyes');
            const armRight = bot.getElementById('assistant-arm-right');

            // Smooth follow (easing)
            let targetDeg = 0, currentDeg = 0;
            let eyesTx = 0, eyesTy = 0, eyesCx = 0, eyesCy = 0;
            const maxDeg = 20; const maxEye = 4; const ease = 0.08;

            function onMove(e){
                const rect = bot.getBoundingClientRect();
                const cx = rect.left + rect.width/2;
                const cy = rect.top + rect.height/2 + 5; // offset for nicer look
                const dx = e.clientX - cx; const dy = e.clientY - cy;
                targetDeg = Math.atan2(dy, dx) * 180 / Math.PI;
                targetDeg = Math.max(-maxDeg, Math.min(maxDeg, targetDeg));
                const len = Math.hypot(dx, dy);
                const norm = Math.min(1, len/200);
                eyesTx = (dx/rect.width) * maxEye * norm; eyesTy = (dy/rect.height) * maxEye * norm;
            }
            window.addEventListener('mousemove', onMove, {passive:true});

            function raf(){
                currentDeg += (targetDeg - currentDeg) * ease;
                eyesCx += (eyesTx - eyesCx) * ease; eyesCy += (eyesTy - eyesCy) * ease;
                head.setAttribute('transform', `translate(100,80) rotate(${currentDeg})`);
                eyes.setAttribute('transform', `translate(${eyesCx},${eyesCy})`);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

            // Blink naturally with random intervals
            const eyeL = bot.getElementById('eye-l');
            const eyeR = bot.getElementById('eye-r');
            function blink(){
                eyeL.setAttribute('r','0.8');
                eyeR.setAttribute('r','0.8');
                setTimeout(()=>{ eyeL.setAttribute('r','6'); eyeR.setAttribute('r','6'); scheduleBlink(); }, 120);
            }
            function scheduleBlink(){ setTimeout(blink, 2200 + Math.random()*2600); }
            scheduleBlink();

            // Wave on hover or click near robot
            const wrap = document.querySelector('.assistant-wrap');
            function wave(){
                armRight.classList.remove('assistant-arm-wave');
                // reflow
                void armRight.offsetWidth;
                armRight.classList.add('assistant-arm-wave');
            }
            wrap.addEventListener('mouseenter', wave);
            wrap.addEventListener('click', wave);
        })();
        </script>

        <!-- Features Section -->
        <div id="fitur" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Fitur Unggulan</h2>
                    <p class="mt-4 text-lg text-gray-600">Solusi lengkap untuk manajemen perpustakaan modern</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-scaleIn animate-delay-100">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Buku</h3>
                        <p class="text-gray-600">Kelola koleksi buku dengan mudah, termasuk kategori, ISBN, dan ketersediaan stok.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-scaleIn animate-delay-200">
                        <div class="w-12 h-12 bg-success-100 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Peminjaman Otomatis</h3>
                        <p class="text-gray-600">Sistem peminjaman terintegrasi dengan notifikasi otomatis untuk tanggal pengembalian.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-scaleIn animate-delay-300">
                        <div class="w-12 h-12 bg-warning-100 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-warning-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Laporan & Statistik</h3>
                        <p class="text-gray-600">Visualisasi data lengkap dengan grafik dan laporan yang dapat diekspor ke Excel.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-scaleIn animate-delay-400">
                        <div class="w-12 h-12 bg-info-100 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-info-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manajemen Pengguna</h3>
                        <p class="text-gray-600">Kelola anggota perpustakaan dengan sistem role dan permission yang fleksibel.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-scaleIn animate-delay-500">
                        <div class="w-12 h-12 bg-danger-100 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Keamanan Data</h3>
                        <p class="text-gray-600">Sistem keamanan berlapis dengan enkripsi data dan log aktivitas lengkap.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105 animate-scaleIn animate-delay-600">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Interface Modern</h3>
                        <p class="text-gray-600">Tampilan yang intuitif dan responsif untuk kemudahan penggunaan di berbagai perangkat.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-white py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 text-center">
                    <div class="animate-fadeInUp animate-delay-100">
                        <div class="text-3xl sm:text-4xl font-bold text-primary-600">{{ $totalBuku }}</div>
                        <div class="mt-2 text-sm sm:text-base text-gray-600">Koleksi Buku</div>
                    </div>
                    <div class="animate-fadeInUp animate-delay-200">
                        <div class="text-3xl sm:text-4xl font-bold text-success-600">{{ $totalStok }}</div>
                        <div class="mt-2 text-sm sm:text-base text-gray-600">Total Stok Buku</div>
                    </div>
                    <div class="animate-fadeInUp animate-delay-300">
                        <div class="text-3xl sm:text-4xl font-bold text-warning-600">{{ $totalAnggota }}</div>
                        <div class="mt-2 text-sm sm:text-base text-gray-600">Anggota Terdaftar</div>
                    </div>
                    <div class="animate-fadeInUp animate-delay-400">
                        <div class="text-3xl sm:text-4xl font-bold text-info-600">{{ $totalPeminjaman }}</div>
                        <div class="mt-2 text-sm sm:text-base text-gray-600">Total Peminjaman</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-primary-600 to-purple-600 py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4 animate-fadeIn">Siap Untuk Memulai?</h2>
                <p class="text-lg sm:text-xl text-white/90 mb-8 animate-fadeIn animate-delay-100">Bergabunglah dengan sistem perpustakaan modern kami sekarang juga!</p>
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl animate-fadeIn animate-delay-200">
                        Daftar Sekarang
                        <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @endguest
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="animate-fadeIn">
                        <div class="flex items-center mb-4">
                            <svg class="h-8 w-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span class="ml-2 text-xl font-bold">SIM Perpustakaan</span>
                        </div>
                        <p class="text-gray-400 text-sm">Sistem Informasi Manajemen Perpustakaan yang modern, efisien, dan mudah digunakan.</p>
                    </div>
                    <div class="animate-fadeIn animate-delay-100">
                        <h3 class="font-semibold mb-4">Link Cepat</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-white transition-colors">Tentang Kami</a></li>
                            <li><a href="#fitur" class="hover:text-white transition-colors">Fitur</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                        </ul>
                    </div>
                    <div class="animate-fadeIn animate-delay-200">
                        <h3 class="font-semibold mb-4">Hubungi Kami</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li>Email: info@simperpustakaan.com</li>
                            <li>Telp: (021) 1234-5678</li>
                            <li>Alamat: Jakarta, Indonesia</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-800 text-center text-sm text-gray-400 animate-fadeIn animate-delay-300">
                    <p>&copy; {{ date('Y') }} SIM Perpustakaan. All rights reserved.</p>
                </div>
            </div>
        </footer>
            <script>
            (function(){
              const bot = document.getElementById("hero-bot");
              if(!bot) return;
              const head = bot.querySelector("#bot-head");
              const maxDeg = 25;
              function onMove(e){
                const rect = bot.getBoundingClientRect();
                const cx = rect.left + rect.width/2;
                const cy = rect.top + rect.height/2 - 20;
                const dx = e.clientX - cx;
                const dy = e.clientY - cy;
                let deg = Math.atan2(dy, dx) * 180 / Math.PI;
                deg = Math.max(-maxDeg, Math.min(maxDeg, deg));
                head.setAttribute("transform", `translate(80,60) rotate(${deg})`);
              }
            window.addEventListener("mousemove", onMove);
            })();
            </script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('themeToggle');
            if (!toggleBtn) return;
            const sunIcon = document.getElementById('sunIcon');
            const moonIcon = document.getElementById('moonIcon');

            const applyTheme = (theme) => {
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                    sunIcon.classList.add('hidden');
                    moonIcon.classList.remove('hidden');
                } else {
                    document.documentElement.classList.remove('dark');
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                }
            };

            const initialTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            applyTheme(initialTheme);

            toggleBtn.addEventListener('click', () => {
                const newTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
                localStorage.setItem('theme', newTheme);
                applyTheme(newTheme);
            });
        });
        </script>
    </body>
</html>

