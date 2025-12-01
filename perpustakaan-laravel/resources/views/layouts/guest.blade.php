<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Auth</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Early theme apply to avoid flash on auth pages -->
        <script>
            (function() {
                try {
                    var theme = localStorage.getItem('theme');
                    if (theme === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else if (theme === 'light') {
                        document.documentElement.classList.remove('dark');
                    }
                } catch(e) { /* ignore */ }
            })();
        </script>
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            
            @keyframes float {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-15px);
                }
            }
            
            @keyframes pulse-glow {
                0%, 100% {
                    box-shadow: 0 0 20px rgba(67, 94, 190, 0.3);
                }
                50% {
                    box-shadow: 0 0 40px rgba(115, 103, 240, 0.5);
                }
            }
            
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            
            .animate-pulse-glow {
                animation: pulse-glow 3s ease-in-out infinite;
            }
            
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
            
            .animate-fadeInUp {
                animation: fadeInUp 0.8s ease-out;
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
            
            .animate-slideInRight {
                animation: slideInRight 0.8s ease-out;
            }
            
            .gradient-border {
                position: relative;
                background: white;
            }
            
            .gradient-border::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                border-radius: 1rem;
                padding: 2px;
                background: linear-gradient(135deg, #435EBE, #7367F0);
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                opacity: 0.3;
                pointer-events: none;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-950">
        <div class="min-h-screen flex">
            <!-- Left Side - Form -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 lg:px-16 xl:px-20">
                <div class="mx-auto w-full max-w-lg animate-fadeInUp">
                    <!-- Back Button & Logo -->
                    <div class="mb-12">
                        <a href="/" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-primary-600 transition-all duration-300 group mb-10">
                            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Beranda
                        </a>
                        
                        <div class="flex items-center space-x-4">
                            <!-- Professional Book Logo -->
                            <div class="relative flex-shrink-0">
                                <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg transform transition-transform hover:scale-105">
                                    <svg class="w-9 h-9 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M21 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zm-1 13H7V6h13v11z"/>
                                        <path d="M12 7h7v2h-7zm0 4h7v2h-7z"/>
                                        <path d="M3 8v11c0 1.1.9 2 2 2h13v-2H5V8H3z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex flex-col justify-center">
                                <h1 class="text-2xl font-bold text-gray-900 tracking-tight leading-none">Manajemen Perpustakaan</h1>
                                <p class="text-sm text-gray-500 mt-1.5 font-medium">Sistem Informasi Terpadu</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Content -->
                    <div class="bg-white rounded-2xl shadow-xl p-8 lg:p-10 gradient-border">
                        {{ $slot }}
                    </div>
                    
                    <!-- Footer Info -->
                    <div class="mt-8 text-center">
                        <p class="text-xs text-gray-500">
                            © {{ date('Y') }} Manajemen Perpustakaan. Sistem informasi terpadu yang modern dan efisien.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Gradient Background with Stats -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-primary-600 via-purple-600 to-purple-700 relative overflow-hidden">
                <!-- Animated Background Shapes -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-float"></div>
                    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
                    <div class="absolute top-1/2 right-1/3 w-72 h-72 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
                </div>
                
                <!-- Content -->
                <div class="relative z-10 flex flex-col justify-center items-center text-white px-12 w-full animate-slideInRight">
                    <div class="max-w-md text-center">
                        <!-- Main Icon - Professional Book Stack -->
                        <div class="relative mb-8">
                            <div class="absolute inset-0 bg-white/20 rounded-full blur-3xl"></div>
                            <div class="relative z-10 w-48 h-48 mx-auto flex items-center justify-center">
                                <svg class="w-40 h-40 animate-float" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zm-1 13H7V6h13v11z" opacity="0.9"/>
                                    <path d="M12 7h7v2h-7zm0 4h7v2h-7z" opacity="0.9"/>
                                    <path d="M3 8v11c0 1.1.9 2 2 2h13v-2H5V8H3z" opacity="0.7"/>
                                </svg>
                            </div>
                        </div>
                        
                        <h2 class="text-4xl font-bold mb-4 leading-tight">
                            Kelola Perpustakaan dengan Mudah
                        </h2>
                        <p class="text-lg text-white/90 mb-10 leading-relaxed">
                            Sistem terintegrasi untuk manajemen buku, peminjaman, dan pelaporan yang efisien dan modern.
                        </p>
                        
                        <!-- Real-time Statistics -->
                        <div class="grid grid-cols-2 gap-6 mt-12">
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                                <div class="text-4xl font-bold mb-2">{{ $statTotalBuku ?? 0 }}</div>
                                <div class="text-sm text-white/80 font-medium">Koleksi Buku</div>
                                <div class="text-xs text-white/60 mt-1">Judul Tersedia</div>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                                <div class="text-4xl font-bold mb-2">{{ $statTotalStok ?? 0 }}</div>
                                <div class="text-sm text-white/80 font-medium">Total Stok</div>
                                <div class="text-xs text-white/60 mt-1">Eksemplar Buku</div>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                                <div class="text-4xl font-bold mb-2">{{ $statTotalAnggota ?? 0 }}</div>
                                <div class="text-sm text-white/80 font-medium">Anggota Aktif</div>
                                <div class="text-xs text-white/60 mt-1">Pengguna Terdaftar</div>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                                <div class="text-4xl font-bold mb-2">{{ $statTotalPeminjaman ?? 0 }}</div>
                                <div class="text-sm text-white/80 font-medium">Peminjaman</div>
                                <div class="text-xs text-white/60 mt-1">Total Transaksi</div>
                            </div>
                        </div>
                        
                        <!-- Features List -->
                        <div class="mt-12 space-y-4 text-left">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <span class="text-white/90">Manajemen buku yang efisien</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <span class="text-white/90">Peminjaman otomatis & tracking</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <span class="text-white/90">Laporan & statistik lengkap</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
